<?php

namespace Tests\Feature\Dashboard;

use App\Events\MessageCreated;
use App\Models\Conversation;
use App\Models\User;
use App\Models\Visitor;
use App\Models\Website;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Event;
use Illuminate\Support\Str;
use Tests\TestCase;

class ConversationMessageControllerTest extends TestCase
{
    use RefreshDatabase;

    public function test_authenticated_staff_can_reply_to_an_unassigned_conversation(): void
    {
        $staff = User::factory()->create();
        $conversation = $this->createConversation();
        Event::fake([MessageCreated::class]);

        $response = $this->actingAs($staff)->postJson(
            route('dashboard.conversations.messages.store', $conversation),
            ['content' => 'Tôi có thể giúp gì cho bạn?'],
        );

        $response
            ->assertCreated()
            ->assertJsonPath('success', true)
            ->assertJsonPath('message.content', 'Tôi có thể giúp gì cho bạn?')
            ->assertJsonPath('message.sender_name', $staff->name);

        $this->assertDatabaseHas('messages', [
            'conversation_id' => $conversation->id,
            'sender_id' => $staff->id,
            'sender_type' => 'staff',
            'content' => 'Tôi có thể giúp gì cho bạn?',
        ]);
        $this->assertDatabaseHas('conversations', [
            'id' => $conversation->id,
            'assigned_to' => $staff->id,
            'last_message' => 'Tôi có thể giúp gì cho bạn?',
            'ai_enabled' => false,
        ]);

        Event::assertDispatched(MessageCreated::class, function (MessageCreated $event) use ($conversation, $staff): bool {
            $payload = $event->broadcastWith();

            return $payload['conversation_uuid'] === $conversation->uuid
                && $payload['sender_name'] === $staff->name
                && count($event->broadcastOn()) === 2;
        });
    }

    public function test_staff_cannot_reply_to_a_conversation_assigned_to_another_staff_member(): void
    {
        $assignee = User::factory()->create();
        $otherStaff = User::factory()->create();
        $conversation = $this->createConversation($assignee->id);
        Event::fake([MessageCreated::class]);

        $response = $this->actingAs($otherStaff)->postJson(
            route('dashboard.conversations.messages.store', $conversation),
            ['content' => 'Tôi có thể giúp gì cho bạn?'],
        );

        $response->assertForbidden();
        $this->assertDatabaseMissing('messages', [
            'conversation_id' => $conversation->id,
            'sender_id' => $otherStaff->id,
        ]);
        Event::assertNotDispatched(MessageCreated::class);
    }

    public function test_staff_cannot_reply_to_a_closed_conversation(): void
    {
        $staff = User::factory()->create();
        $conversation = $this->createConversation();
        $conversation->update(['status' => 'closed']);
        Event::fake([MessageCreated::class]);

        $response = $this->actingAs($staff)->postJson(
            route('dashboard.conversations.messages.store', $conversation),
            ['content' => 'Is anyone there?'],
        );

        $response->assertConflict()
            ->assertJsonPath('message', 'Hội thoại đã đóng và không nhận thêm phản hồi.');
        $this->assertDatabaseMissing('messages', [
            'conversation_id' => $conversation->id,
            'sender_id' => $staff->id,
        ]);
        Event::assertNotDispatched(MessageCreated::class);
    }

    public function test_empty_reply_returns_a_validation_error_without_creating_a_message(): void
    {
        $staff = User::factory()->create();
        $conversation = $this->createConversation();

        $response = $this->actingAs($staff)->postJson(
            route('dashboard.conversations.messages.store', $conversation),
            ['content' => ''],
        );

        $response->assertInvalid([
            'content' => 'Vui lòng nhập nội dung tin nhắn.',
        ]);
        $this->assertDatabaseMissing('messages', [
            'conversation_id' => $conversation->id,
            'sender_id' => $staff->id,
        ]);
    }

    public function test_guest_is_redirected_from_sending_a_reply(): void
    {
        $conversation = $this->createConversation();

        $response = $this->post(
            route('dashboard.conversations.messages.store', $conversation),
            ['content' => 'Tôi có thể giúp gì cho bạn?'],
        );

        $response->assertRedirectToRoute('login');
        $this->assertDatabaseMissing('messages', [
            'conversation_id' => $conversation->id,
        ]);
    }

    public function test_staff_can_subscribe_to_an_unassigned_conversation_channel(): void
    {
        $staff = User::factory()->create();
        $conversation = $this->createConversation();
        $this->useTestBroadcastCredentials();

        $response = $this->actingAs($staff)->postJson('/broadcasting/auth', [
            'socket_id' => '123.456',
            'channel_name' => 'private-conversation.'.$conversation->id,
        ]);

        $response->assertOk()->assertJsonStructure(['auth']);
    }

    public function test_staff_cannot_subscribe_to_a_conversation_assigned_to_another_staff_member(): void
    {
        $assignee = User::factory()->create();
        $otherStaff = User::factory()->create();
        $conversation = $this->createConversation($assignee->id);
        $this->useTestBroadcastCredentials();

        $response = $this->actingAs($otherStaff)->postJson('/broadcasting/auth', [
            'socket_id' => '123.456',
            'channel_name' => 'private-conversation.'.$conversation->id,
        ]);

        $response->assertForbidden();
    }

    private function createConversation(?int $assignedTo = null): Conversation
    {
        $website = Website::create([
            'name' => 'Support website',
            'domain' => Str::uuid().'.example.test',
            'public_key' => Str::random(64),
            'is_active' => true,
        ]);

        $visitor = Visitor::create([
            'website_id' => $website->id,
            'token_hash' => hash('sha256', Str::uuid()->toString()),
        ]);

        return Conversation::create([
            'uuid' => (string) Str::uuid(),
            'website_id' => $website->id,
            'visitor_id' => $visitor->id,
            'customer_id' => null,
            'assigned_to' => $assignedTo,
            'title' => null,
            'status' => 'open',
            'priority' => 'normal',
            'last_message' => null,
            'last_message_at' => null,
        ]);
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
}
