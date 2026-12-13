<?php

namespace Tests\Feature\Api;

use App\Jobs\GenerateAiReply;
use App\Models\Conversation;
use App\Models\Visitor;
use App\Models\Website;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Queue;
use Illuminate\Support\Str;
use Tests\TestCase;

class WidgetControllerTest extends TestCase
{
    use RefreshDatabase;

    public function test_active_website_can_initialize_widget(): void
    {
        $website = $this->createWebsite();

        $response = $this->postJson('/api/widget/initialize', [
            'website_key' => $website->public_key,
        ]);

        $response->assertOk()
            ->assertJsonPath('success', true)
            ->assertJsonStructure(['visitor_token', 'visitor_id']);
    }

    public function test_deactivated_website_cannot_initialize_widget(): void
    {
        $website = $this->createWebsite(['is_active' => false]);

        $response = $this->postJson('/api/widget/initialize', [
            'website_key' => $website->public_key,
        ]);

        $response->assertNotFound();
    }

    public function test_visitor_cannot_send_a_message_to_a_closed_conversation(): void
    {
        $conversation = $this->createConversation();
        $conversation['model']->update(['status' => 'closed']);

        $response = $this->withToken($conversation['token'])->postJson(
            '/api/widget/conversations/'.$conversation['model']->id.'/messages',
            ['content' => 'Can I still reply?'],
        );

        $response->assertConflict()
            ->assertJsonPath('message', 'Hội thoại đã đóng. Tin nhắn này cần được gửi trong một cuộc trò chuyện mới.');
        $this->assertDatabaseMissing('messages', [
            'conversation_id' => $conversation['model']->id,
            'content' => 'Can I still reply?',
        ]);
    }

    public function test_visitor_message_queues_an_ai_reply(): void
    {
        $conversation = $this->createConversation(true);
        Queue::fake([GenerateAiReply::class]);

        $response = $this->withToken($conversation['token'])->postJson(
            '/api/widget/conversations/'.$conversation['model']->id.'/messages',
            ['content' => 'How can I get support?'],
        );

        $response->assertCreated()
            ->assertJsonPath('success', true);
        $this->assertDatabaseHas('messages', [
            'id' => $response->json('message.id'),
            'sender_type' => 'visitor',
            'content' => 'How can I get support?',
        ]);
        Queue::assertPushed(GenerateAiReply::class, function (GenerateAiReply $job) use ($response): bool {
            return $job->visitorMessageId === $response->json('message.id');
        });
    }

    public function test_visitor_message_does_not_queue_an_ai_reply_when_ai_is_disabled(): void
    {
        $conversation = $this->createConversation();
        $conversation['model']->update(['ai_enabled' => false]);
        Queue::fake([GenerateAiReply::class]);

        $response = $this->withToken($conversation['token'])->postJson(
            '/api/widget/conversations/'.$conversation['model']->id.'/messages',
            ['content' => 'How can I get support?'],
        );

        $response->assertCreated();
        Queue::assertNotPushed(GenerateAiReply::class);
    }

    public function test_visitor_starts_a_new_conversation_after_the_previous_one_is_closed(): void
    {
        $conversation = $this->createConversation();
        $conversation['model']->update(['status' => 'closed']);

        $response = $this->withToken($conversation['token'])->postJson('/api/widget/conversations/start');

        $response->assertOk()
            ->assertJsonPath('success', true)
            ->assertJsonPath('conversation.status', 'open');
        $this->assertDatabaseCount('conversations', 2);
        $this->assertDatabaseHas('conversations', [
            'id' => $response->json('conversation.id'),
            'ai_enabled' => true,
        ]);
        $this->assertNotSame(
            $conversation['model']->id,
            $response->json('conversation.id'),
        );
    }

    public function test_visitor_can_authorize_its_private_conversation_channel(): void
    {
        $conversation = $this->createConversation();
        $this->useTestBroadcastCredentials();

        $response = $this->withToken($conversation['token'])->postJson('/api/widget/broadcasting/auth', [
            'socket_id' => '123.456',
            'channel_name' => 'private-visitor-conversation.'.$conversation['model']->uuid,
        ]);

        $response->assertOk()->assertJsonStructure(['auth']);
    }

    public function test_visitor_cannot_authorize_another_visitors_private_channel(): void
    {
        $visitor = $this->createConversation();
        $otherConversation = $this->createConversation();
        $this->useTestBroadcastCredentials();

        $response = $this->withToken($visitor['token'])->postJson('/api/widget/broadcasting/auth', [
            'socket_id' => '123.456',
            'channel_name' => 'private-visitor-conversation.'.$otherConversation['model']->uuid,
        ]);

        $response->assertForbidden();
    }

    public function test_invalid_visitor_token_returns_401_for_private_channel_auth(): void
    {
        $conversation = $this->createConversation();

        $response = $this->withToken('invalid-token')->postJson('/api/widget/broadcasting/auth', [
            'socket_id' => '123.456',
            'channel_name' => 'private-visitor-conversation.'.$conversation['model']->uuid,
        ]);

        $response->assertUnauthorized();
    }

    /**
     * @return array{model: Conversation, token: string}
     */
    private function createConversation(bool $aiEnabled = false): array
    {
        $website = Website::create([
            'name' => 'Support website',
            'domain' => Str::uuid().'.example.test',
            'public_key' => Str::random(64),
            'is_active' => true,
        ]);

        $token = Str::random(64);
        $visitor = Visitor::create([
            'website_id' => $website->id,
            'token_hash' => hash('sha256', $token),
        ]);

        $conversation = Conversation::create([
            'uuid' => (string) Str::uuid(),
            'website_id' => $website->id,
            'visitor_id' => $visitor->id,
            'customer_id' => null,
            'assigned_to' => null,
            'title' => null,
            'status' => 'open',
            'priority' => 'normal',
            'ai_enabled' => $aiEnabled,
            'last_message' => null,
            'last_message_at' => null,
        ]);

        return [
            'model' => $conversation,
            'token' => $token,
        ];
    }

    private function useTestBroadcastCredentials(): void
    {
        config([
            'broadcasting.default' => 'reverb',
            'broadcasting.connections.reverb.key' => 'test-key',
            'broadcasting.connections.reverb.secret' => 'test-secret',
            'broadcasting.connections.reverb.app_id' => 'test-app',
            'broadcasting.connections.reverb.options' => [
                'host' => '127.0.0.1',
                'port' => 8080,
                'scheme' => 'http',
                'useTLS' => false,
            ],
        ]);

        require base_path('routes/channels.php');
    }

    /**
     * @param  array{name?: string, domain?: string, is_active?: bool}  $attributes
     */
    private function createWebsite(array $attributes = []): Website
    {
        return Website::create(array_merge([
            'name' => 'Support website',
            'domain' => Str::uuid().'.example.test',
            'public_key' => Str::random(64),
            'is_active' => true,
        ], $attributes));
    }
}
