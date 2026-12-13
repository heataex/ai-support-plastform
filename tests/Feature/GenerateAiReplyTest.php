<?php

namespace Tests\Feature;

use App\Events\MessageCreated;
use App\Jobs\GenerateAiReply;
use App\Models\Conversation;
use App\Models\Faq;
use App\Models\Message;
use App\Models\User;
use App\Models\Visitor;
use App\Models\Website;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\Client\Request;
use Illuminate\Support\Facades\Event;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Str;
use Tests\TestCase;

class GenerateAiReplyTest extends TestCase
{
    use RefreshDatabase;

    public function test_ai_replies_using_only_active_faqs_from_the_conversations_website(): void
    {
        $conversation = $this->createConversation();
        $activeFaq = Faq::factory()->create([
            'website_id' => $conversation->website_id,
            'question' => 'How can I reset my password?',
            'answer' => 'Use the password reset link on the sign-in page.',
            'keywords' => 'password reset',
            'is_active' => true,
        ]);
        Faq::factory()->create([
            'website_id' => $conversation->website_id,
            'question' => 'Inactive question',
            'is_active' => false,
        ]);
        Faq::factory()->create([
            'website_id' => $this->createWebsite()->id,
            'question' => 'FAQ from another website',
        ]);
        $visitorMessage = $this->createVisitorMessage($conversation, 'How do I reset my password?');

        config([
            'services.gemini.key' => 'test-key',
            'services.gemini.model' => 'test-model',
        ]);
        Http::preventStrayRequests();
        Http::fake([
            'generativelanguage.googleapis.com/v1beta/models/test-model:generateContent' => Http::response(
                $this->geminiResponse([
                    'answer' => 'Use the password reset link on the sign-in page.',
                    'handoff' => false,
                ]),
            ),
        ]);
        Event::fake([MessageCreated::class]);

        (new GenerateAiReply($visitorMessage->id))->handle();

        $this->assertDatabaseHas('messages', [
            'conversation_id' => $conversation->id,
            'sender_type' => 'ai',
            'content' => 'Use the password reset link on the sign-in page.',
        ]);
        $this->assertSame('open', $conversation->fresh()->status);
        Event::assertDispatched(MessageCreated::class);
        Http::assertSent(function (Request $request) use ($activeFaq): bool {
            $requestData = $request->data();
            $input = json_decode($requestData['contents'][0]['parts'][0]['text'], true);

            return $request->hasHeader('x-goog-api-key', 'test-key')
                && $request->url() === 'https://generativelanguage.googleapis.com/v1beta/models/test-model:generateContent'
                && $input['available_faqs'] === [[
                    'question' => $activeFaq->question,
                    'answer' => $activeFaq->answer,
                    'keywords' => $activeFaq->keywords,
                ]];
        });
    }

    public function test_ai_hands_off_without_calling_gemini_when_no_active_faq_exists(): void
    {
        $conversation = $this->createConversation();
        $visitorMessage = $this->createVisitorMessage($conversation, 'What is your return policy?');
        Http::preventStrayRequests();
        Event::fake([MessageCreated::class]);

        (new GenerateAiReply($visitorMessage->id))->handle();

        $this->assertDatabaseHas('messages', [
            'conversation_id' => $conversation->id,
            'sender_type' => 'ai',
            'content' => 'Mình chưa tìm thấy thông tin chính xác trong tài liệu hỗ trợ. Mình chuyển cuộc trò chuyện cho nhân viên để hỗ trợ bạn nhé.',
        ]);
        $this->assertSame('pending', $conversation->fresh()->status);
        $this->assertFalse($conversation->fresh()->ai_enabled);
        Event::assertDispatched(MessageCreated::class);
        Http::assertNothingSent();
    }

    public function test_ai_hands_off_and_marks_conversation_pending_when_gemini_fails(): void
    {
        $conversation = $this->createConversation();
        Faq::factory()->create(['website_id' => $conversation->website_id]);
        $visitorMessage = $this->createVisitorMessage($conversation, 'Can you help me?');
        config([
            'services.gemini.key' => 'test-key',
            'services.gemini.model' => 'test-model',
        ]);
        Http::preventStrayRequests();
        Http::fake([
            'generativelanguage.googleapis.com/v1beta/models/test-model:generateContent' => Http::response([], 503),
        ]);
        Event::fake([MessageCreated::class]);

        (new GenerateAiReply($visitorMessage->id))->handle();

        $this->assertDatabaseHas('messages', [
            'conversation_id' => $conversation->id,
            'sender_type' => 'ai',
            'content' => 'Mình chưa tìm thấy thông tin chính xác trong tài liệu hỗ trợ. Mình chuyển cuộc trò chuyện cho nhân viên để hỗ trợ bạn nhé.',
        ]);
        $this->assertSame('pending', $conversation->fresh()->status);
        $this->assertFalse($conversation->fresh()->ai_enabled);
        Event::assertDispatched(MessageCreated::class);
        Http::assertSentCount(1);
    }

    public function test_ai_does_not_reply_when_a_staff_member_is_assigned(): void
    {
        $conversation = $this->createConversation();
        $staff = User::factory()->create([
            'role' => 'staff',
            'website_id' => $conversation->website_id,
        ]);
        $conversation->update([
            'assigned_to' => $staff->id,
            'ai_enabled' => true,
        ]);
        Faq::factory()->create(['website_id' => $conversation->website_id]);
        $visitorMessage = $this->createVisitorMessage($conversation, 'Please help.');
        Http::preventStrayRequests();
        Event::fake([MessageCreated::class]);

        (new GenerateAiReply($visitorMessage->id))->handle();

        $this->assertDatabaseMissing('messages', [
            'conversation_id' => $conversation->id,
            'sender_type' => 'ai',
        ]);
        Event::assertNotDispatched(MessageCreated::class);
        Http::assertNothingSent();
    }

    public function test_ai_does_not_reply_when_disabled_for_the_conversation(): void
    {
        $conversation = $this->createConversation();
        $conversation->update(['ai_enabled' => false]);
        Faq::factory()->create(['website_id' => $conversation->website_id]);
        $visitorMessage = $this->createVisitorMessage($conversation, 'Please help.');
        Http::preventStrayRequests();
        Event::fake([MessageCreated::class]);

        (new GenerateAiReply($visitorMessage->id))->handle();

        $this->assertDatabaseMissing('messages', [
            'conversation_id' => $conversation->id,
            'sender_type' => 'ai',
        ]);
        Event::assertNotDispatched(MessageCreated::class);
        Http::assertNothingSent();
    }

    private function createConversation(): Conversation
    {
        $website = $this->createWebsite();
        $visitor = Visitor::create([
            'website_id' => $website->id,
            'token_hash' => hash('sha256', Str::uuid()->toString()),
        ]);

        return Conversation::create([
            'uuid' => (string) Str::uuid(),
            'website_id' => $website->id,
            'visitor_id' => $visitor->id,
            'customer_id' => null,
            'assigned_to' => null,
            'title' => null,
            'status' => 'open',
            'priority' => 'normal',
            'ai_enabled' => true,
            'last_message' => null,
            'last_message_at' => null,
        ]);
    }

    private function createVisitorMessage(Conversation $conversation, string $content): Message
    {
        return $conversation->messages()->create([
            'sender_id' => null,
            'sender_type' => 'visitor',
            'message_type' => 'text',
            'content' => $content,
        ]);
    }

    private function createWebsite(): Website
    {
        return Website::create([
            'name' => 'Support website',
            'domain' => Str::uuid().'.example.test',
            'public_key' => Str::random(64),
            'is_active' => true,
        ]);
    }

    /**
     * @param  array{answer: string, handoff: bool}  $reply
     * @return array{candidates: array<int, array{content: array{parts: array<int, array{text: string}>}}>}
     */
    private function geminiResponse(array $reply): array
    {
        return [
            'candidates' => [[
                'content' => [
                    'parts' => [[
                        'text' => json_encode($reply, JSON_THROW_ON_ERROR | JSON_UNESCAPED_UNICODE),
                    ]],
                ],
            ]],
        ];
    }
}
