<?php

namespace Tests\Feature\Dashboard;

use App\Models\Conversation;
use App\Models\User;
use App\Models\Visitor;
use App\Models\Website;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Pagination\LengthAwarePaginator;
use Illuminate\Support\Str;
use Tests\TestCase;

class ConversationControllerTest extends TestCase
{
    use RefreshDatabase;

    public function test_guest_is_redirected_from_the_conversation_list(): void
    {
        $response = $this->get(route('dashboard.conversations.index'));

        $response->assertRedirectToRoute('login');
    }

    public function test_conversation_list_can_be_searched_and_filtered_by_status(): void
    {
        $user = User::factory()->create();
        $this->createConversation('Mai Nguyen', 'Cần hỗ trợ thanh toán', 'open');
        $this->createConversation('An Tran', 'Câu hỏi về tài khoản', 'pending');

        $response = $this->actingAs($user)->get(route('dashboard.conversations.index', [
            'q' => 'thanh toán',
            'status' => 'open',
        ]));

        $response
            ->assertOk()
            ->assertViewIs('dashboard.conversations.index')
            ->assertSee('Mai Nguyen')
            ->assertSee('Cần hỗ trợ thanh toán')
            ->assertDontSee('An Tran');
    }

    public function test_conversation_inbox_shows_the_latest_conversation_beside_the_list(): void
    {
        $user = User::factory()->create();
        $conversation = $this->createConversation('Mai Nguyen', 'Cần hỗ trợ thanh toán', 'open');
        $olderConversation = $this->createConversation('An Tran', 'Câu hỏi về tài khoản', 'pending');
        $olderConversation->update(['last_message_at' => now()->subMinute()]);

        $response = $this->actingAs($user)->get(route('dashboard.conversations.index'));

        $response
            ->assertOk()
            ->assertViewIs('dashboard.conversations.index')
            ->assertSee('Mai Nguyen')
            ->assertSee('An Tran')
            ->assertSee('conversation-reply-form', false)
            ->assertViewHas('selectedConversation', function (Conversation $selectedConversation) use ($conversation): bool {
                return $selectedConversation->is($conversation);
            });
    }

    public function test_admin_can_manage_conversations_and_assign_staff_for_the_same_website(): void
    {
        $admin = User::factory()->create(['role' => 'admin']);
        $conversation = $this->createConversation('Mai Nguyen', 'Cần hỗ trợ thanh toán', 'open');
        $staff = User::factory()->create([
            'role' => 'staff',
            'website_id' => $conversation->website_id,
        ]);

        $response = $this->actingAs($admin)->get(route('dashboard.conversations.show', $conversation));

        $response->assertOk()
            ->assertSee('Trạng thái')
            ->assertSee('Nhân viên phụ trách')
            ->assertSee($staff->name)
            ->assertSee('Lưu trữ hội thoại');
    }

    public function test_archived_conversations_are_hidden_from_the_default_inbox_and_available_in_the_archive_filter(): void
    {
        $user = User::factory()->create(['role' => 'admin']);
        $conversation = $this->createConversation('Archived visitor', 'Old request', 'open');
        $conversation->delete();

        $inboxResponse = $this->actingAs($user)->get(route('dashboard.conversations.index'));
        $archiveResponse = $this->actingAs($user)->get(route('dashboard.conversations.index', ['status' => 'archived']));

        $inboxResponse->assertOk()->assertDontSee('Archived visitor');
        $archiveResponse->assertOk()
            ->assertSee('Archived visitor')
            ->assertSee('Đã lưu trữ');
    }

    public function test_closed_conversation_does_not_render_a_reply_form(): void
    {
        $user = User::factory()->create();
        $conversation = $this->createConversation('Closed visitor', 'Resolved request', 'closed');

        $response = $this->actingAs($user)->get(route('dashboard.conversations.show', $conversation));

        $response->assertOk()
            ->assertDontSee('conversation-reply-form', false)
            ->assertSee('Hội thoại đã đóng.');
    }

    public function test_invalid_status_filter_returns_a_visible_validation_error(): void
    {
        $user = User::factory()->create();
        $listUrl = route('dashboard.conversations.index');

        $response = $this->actingAs($user)
            ->from($listUrl)
            ->get(route('dashboard.conversations.index', ['status' => 'unknown']));

        $response
            ->assertRedirect($listUrl)
            ->assertSessionHasErrors('status');
    }

    public function test_search_text_is_escaped_in_the_conversation_list(): void
    {
        $user = User::factory()->create();
        $search = '<script>alert(1)</script>';

        $response = $this->actingAs($user)->get(route('dashboard.conversations.index', ['q' => $search]));

        $response->assertOk()->assertDontSee($search, false);
    }

    public function test_conversation_detail_displays_latest_messages_in_chronological_order(): void
    {
        $this->travelTo('2026-01-01 12:00:00');
        $user = User::factory()->create();
        $conversation = $this->createConversation('Linh Nguyen', 'Message 41', 'open');

        $conversation->update(['assigned_to' => $user->id]);

        for ($number = 1; $number <= 41; $number++) {
            $conversation->messages()->create([
                'sender_id' => $number % 2 === 0 ? $user->id : null,
                'sender_type' => $number % 2 === 0 ? 'staff' : 'visitor',
                'message_type' => 'text',
                'content' => sprintf('Message %02d', $number),
                'created_at' => now()->addSeconds($number),
            ]);
        }

        $response = $this->actingAs($user)->get(route('dashboard.conversations.show', $conversation));

        $response
            ->assertOk()
            ->assertViewIs('dashboard.conversations.show')
            ->assertSee('Linh Nguyen')
            ->assertSee('Hộp thư')
            ->assertSee('Lịch sử trò chuyện')
            ->assertSee('Trả lời khách hàng')
            ->assertSee('conversation-reply-form', false)
            ->assertSee('Message 02')
            ->assertSee('Message 41')
            ->assertDontSee('Message 01')
            ->assertViewHas('messages', function (LengthAwarePaginator $messages): bool {
                return $messages->count() === 40
                    && $messages->getCollection()->first()->content === 'Message 02'
                    && $messages->getCollection()->last()->content === 'Message 41';
            });

        $olderMessagesResponse = $this->actingAs($user)->get(route('dashboard.conversations.show', [
            'conversation' => $conversation,
            'page' => 2,
        ]));

        $olderMessagesResponse
            ->assertOk()
            ->assertSee('Message 01')
            ->assertViewHas('messages', function (LengthAwarePaginator $messages): bool {
                return $messages->count() === 1
                    && $messages->getCollection()->first()->content === 'Message 01';
            });
    }

    private function createConversation(string $visitorName, string $lastMessage, string $status): Conversation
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
            'name' => $visitorName,
            'email' => Str::slug($visitorName).'@example.test',
        ]);

        return Conversation::create([
            'uuid' => (string) Str::uuid(),
            'website_id' => $website->id,
            'visitor_id' => $visitor->id,
            'customer_id' => null,
            'assigned_to' => null,
            'title' => null,
            'status' => $status,
            'priority' => 'normal',
            'last_message' => $lastMessage,
            'last_message_at' => now(),
        ]);
    }
}
