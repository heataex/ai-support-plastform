<?php

namespace Tests\Feature\Admin;

use App\Models\Conversation;
use App\Models\User;
use App\Models\Visitor;
use App\Models\Website;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Str;
use Tests\TestCase;

class ConversationManagementControllerTest extends TestCase
{
    use RefreshDatabase;

    public function test_admin_can_close_a_conversation(): void
    {
        $admin = User::factory()->create(['role' => 'admin']);
        $conversation = $this->createConversation();

        $response = $this->actingAs($admin)
            ->from(route('dashboard.conversations.show', $conversation))
            ->patch(route('admin.conversations.status', $conversation), [
                'status' => 'closed',
            ]);

        $response->assertRedirect(route('dashboard.conversations.show', $conversation));
        $this->assertSame('closed', $conversation->fresh()->status);
    }

    public function test_staff_cannot_change_conversation_status(): void
    {
        $staff = User::factory()->create(['role' => 'staff']);
        $conversation = $this->createConversation();

        $response = $this->actingAs($staff)->patch(route('admin.conversations.status', $conversation), [
            'status' => 'closed',
        ]);

        $response->assertForbidden();
        $this->assertSame('open', $conversation->fresh()->status);
    }

    public function test_admin_can_assign_a_conversation_to_staff_for_the_same_website(): void
    {
        $admin = User::factory()->create(['role' => 'admin']);
        $conversation = $this->createConversation();
        $staff = User::factory()->create([
            'role' => 'staff',
            'website_id' => $conversation->website_id,
        ]);

        $response = $this->actingAs($admin)
            ->from(route('dashboard.conversations.show', $conversation))
            ->patch(route('admin.conversations.assignment', $conversation), [
                'assigned_to' => (string) $staff->id,
            ]);

        $response->assertRedirect(route('dashboard.conversations.show', $conversation));
        $this->assertSame($staff->id, $conversation->fresh()->assigned_to);
        $this->assertFalse($conversation->fresh()->ai_enabled);
    }

    public function test_admin_cannot_assign_a_conversation_to_staff_for_another_website(): void
    {
        $admin = User::factory()->create(['role' => 'admin']);
        $conversation = $this->createConversation();
        $otherWebsite = $this->createWebsite();
        $staff = User::factory()->create([
            'role' => 'staff',
            'website_id' => $otherWebsite->id,
        ]);

        $response = $this->actingAs($admin)
            ->from(route('dashboard.conversations.show', $conversation))
            ->patch(route('admin.conversations.assignment', $conversation), [
                'assigned_to' => (string) $staff->id,
            ]);

        $response->assertRedirect(route('dashboard.conversations.show', $conversation))
            ->assertSessionHasErrors('assigned_to');
        $this->assertNull($conversation->fresh()->assigned_to);
    }

    public function test_admin_can_disable_ai_for_an_unassigned_conversation(): void
    {
        $admin = User::factory()->create(['role' => 'admin']);
        $conversation = $this->createConversation();

        $response = $this->actingAs($admin)
            ->from(route('dashboard.conversations.show', $conversation))
            ->patch(route('admin.conversations.ai', $conversation), [
                'ai_enabled' => '0',
            ]);

        $response->assertRedirect(route('dashboard.conversations.show', $conversation));
        $this->assertFalse($conversation->fresh()->ai_enabled);

        $response = $this->actingAs($admin)
            ->from(route('dashboard.conversations.show', $conversation))
            ->patch(route('admin.conversations.ai', $conversation), [
                'ai_enabled' => '1',
            ]);

        $response->assertRedirect(route('dashboard.conversations.show', $conversation));
        $this->assertTrue($conversation->fresh()->ai_enabled);
    }

    public function test_admin_cannot_enable_ai_while_a_staff_member_is_assigned(): void
    {
        $admin = User::factory()->create(['role' => 'admin']);
        $conversation = $this->createConversation();
        $staff = User::factory()->create([
            'role' => 'staff',
            'website_id' => $conversation->website_id,
        ]);
        $conversation->update([
            'assigned_to' => $staff->id,
            'ai_enabled' => false,
        ]);

        $response = $this->actingAs($admin)
            ->from(route('dashboard.conversations.show', $conversation))
            ->patch(route('admin.conversations.ai', $conversation), [
                'ai_enabled' => '1',
            ]);

        $response->assertRedirect(route('dashboard.conversations.show', $conversation))
            ->assertSessionHasErrors('ai_enabled');
        $this->assertFalse($conversation->fresh()->ai_enabled);
    }

    public function test_admin_can_archive_a_conversation_without_deleting_its_messages(): void
    {
        $admin = User::factory()->create(['role' => 'admin']);
        $conversation = $this->createConversation();
        $message = $conversation->messages()->create([
            'sender_id' => null,
            'sender_type' => 'visitor',
            'message_type' => 'text',
            'content' => 'I need help.',
        ]);

        $response = $this->actingAs($admin)->post(route('admin.conversations.archive', $conversation));

        $response->assertRedirect(route('dashboard.conversations.index', ['status' => 'archived']));
        $this->assertSoftDeleted($conversation);
        $this->assertSame('closed', Conversation::withTrashed()->findOrFail($conversation->id)->status);
        $this->assertModelExists($message);
    }

    public function test_admin_can_restore_an_archived_conversation(): void
    {
        $admin = User::factory()->create(['role' => 'admin']);
        $conversation = $this->createConversation();
        $conversation->delete();

        $response = $this->actingAs($admin)->patch(route('admin.conversations.restore', $conversation));

        $response->assertRedirect(route('dashboard.conversations.index'));
        $restoredConversation = Conversation::query()->findOrFail($conversation->id);
        $this->assertNotSoftDeleted($restoredConversation);
        $this->assertSame('closed', $restoredConversation->status);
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
            'last_message' => null,
            'last_message_at' => null,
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
}
