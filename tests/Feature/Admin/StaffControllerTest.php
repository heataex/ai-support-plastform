<?php

namespace Tests\Feature\Admin;

use App\Models\Conversation;
use App\Models\User;
use App\Models\Visitor;
use App\Models\Website;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Str;
use Tests\TestCase;

class StaffControllerTest extends TestCase
{
    use RefreshDatabase;

    public function test_guest_is_redirected_from_admin_staff_pages(): void
    {
        $response = $this->get(route('admin.staff.index'));

        $response->assertRedirectToRoute('login');
    }

    public function test_staff_account_is_forbidden_from_admin_pages(): void
    {
        $staff = User::factory()->create(['role' => 'staff']);

        $response = $this->actingAs($staff)->get(route('admin.index'));

        $response->assertForbidden();
    }

    public function test_admin_can_render_staff_creation_form(): void
    {
        $admin = User::factory()->create(['role' => 'admin']);
        $website = $this->createWebsite();

        $response = $this->actingAs($admin)->get(route('admin.staff.create'));

        $response->assertOk()
            ->assertViewIs('admin.staff.form')
            ->assertSee('Thêm nhân viên')
            ->assertSee($website->name);
    }

    public function test_admin_can_render_staff_edit_form_with_websites(): void
    {
        $admin = User::factory()->create(['role' => 'admin']);
        $website = $this->createWebsite();
        $staff = User::factory()->create([
            'role' => 'staff',
            'website_id' => $website->id,
        ]);

        $response = $this->actingAs($admin)->get(route('admin.staff.edit', $staff));

        $response->assertOk()
            ->assertViewIs('admin.staff.form')
            ->assertSee($website->name);
    }

    public function test_admin_list_does_not_offer_to_delete_the_current_account(): void
    {
        $admin = User::factory()->create(['role' => 'admin']);

        $response = $this->actingAs($admin)->get(route('admin.staff.index'));

        $response->assertOk()
            ->assertSee('Chỉnh sửa')
            ->assertDontSee('Xóa');
    }

    public function test_admin_can_render_management_dashboard(): void
    {
        $admin = User::factory()->create(['role' => 'admin']);

        $response = $this->actingAs($admin)->get(route('admin.index'));

        $response->assertOk()
            ->assertViewIs('admin.index')
            ->assertSee('Trung tâm quản trị')
            ->assertSee('Câu hỏi thường gặp');
    }

    public function test_admin_can_create_a_verified_staff_account(): void
    {
        $admin = User::factory()->create(['role' => 'admin']);
        $website = $this->createWebsite();

        $response = $this->actingAs($admin)->post(route('admin.staff.store'), [
            'name' => 'Lan Nguyen',
            'email' => 'lan@example.test',
            'website_id' => (string) $website->id,
            'role' => 'staff',
            'password' => 'password',
            'password_confirmation' => 'password',
        ]);

        $response->assertRedirectToRoute('admin.staff.index');
        $staff = User::query()->where('email', 'lan@example.test')->firstOrFail();
        $this->assertModelExists($staff);
        $this->assertSame('staff', $staff->role);
        $this->assertSame($website->id, $staff->website_id);
        $this->assertNotNull($staff->email_verified_at);
        $this->assertTrue(password_verify('password', $staff->password));
    }

    public function test_admin_can_update_staff_details_and_role(): void
    {
        $admin = User::factory()->create(['role' => 'admin']);
        $staff = User::factory()->create(['role' => 'staff']);
        $website = $this->createWebsite();

        $response = $this->actingAs($admin)->put(route('admin.staff.update', $staff), [
            'name' => 'Updated Staff',
            'email' => 'updated@example.test',
            'website_id' => (string) $website->id,
            'role' => 'admin',
        ]);

        $response->assertRedirectToRoute('admin.staff.index');
        $staff->refresh();
        $this->assertSame('Updated Staff', $staff->name);
        $this->assertSame('updated@example.test', $staff->email);
        $this->assertSame('admin', $staff->role);
        $this->assertSame($website->id, $staff->website_id);
    }

    public function test_admin_cannot_assign_a_nonexistent_website_to_staff(): void
    {
        $admin = User::factory()->create(['role' => 'admin']);

        $response = $this->actingAs($admin)->post(route('admin.staff.store'), [
            'name' => 'Lan Nguyen',
            'email' => 'lan@example.test',
            'website_id' => 999,
            'role' => 'staff',
            'password' => 'password',
            'password_confirmation' => 'password',
        ]);

        $response->assertSessionHasErrors('website_id');
        $this->assertDatabaseMissing('users', ['email' => 'lan@example.test']);
    }

    public function test_admin_can_delete_an_unreferenced_staff_account(): void
    {
        $admin = User::factory()->create(['role' => 'admin']);
        $staff = User::factory()->create(['role' => 'staff']);

        $response = $this->actingAs($admin)->delete(route('admin.staff.destroy', $staff));

        $response->assertRedirectToRoute('admin.staff.index');
        $this->assertModelMissing($staff);
    }

    public function test_admin_cannot_delete_their_own_account(): void
    {
        $admin = User::factory()->create(['role' => 'admin']);

        $response = $this->actingAs($admin)->delete(route('admin.staff.destroy', $admin));

        $response->assertSessionHasErrors('staff');
        $this->assertModelExists($admin);
    }

    public function test_last_admin_cannot_be_demoted(): void
    {
        $admin = User::factory()->create(['role' => 'admin']);

        $demoteResponse = $this->actingAs($admin)->put(route('admin.staff.update', $admin), [
            'name' => $admin->name,
            'email' => $admin->email,
            'role' => 'staff',
        ]);

        $demoteResponse->assertSessionHasErrors('role');
        $this->assertSame('admin', $admin->fresh()->role);
    }

    public function test_staff_with_customer_conversation_history_cannot_be_deleted(): void
    {
        $admin = User::factory()->create(['role' => 'admin']);
        $staff = User::factory()->create(['role' => 'staff']);
        Conversation::create([
            'uuid' => (string) Str::uuid(),
            'customer_id' => $staff->id,
            'assigned_to' => null,
            'title' => 'Existing history',
            'status' => 'open',
            'priority' => 'normal',
        ]);

        $response = $this->actingAs($admin)->delete(route('admin.staff.destroy', $staff));

        $response->assertSessionHasErrors('staff');
        $this->assertModelExists($staff);
    }

    public function test_staff_with_archived_customer_conversation_cannot_be_deleted(): void
    {
        $admin = User::factory()->create(['role' => 'admin']);
        $staff = User::factory()->create(['role' => 'staff']);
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
        $conversation = Conversation::create([
            'uuid' => (string) Str::uuid(),
            'website_id' => $website->id,
            'visitor_id' => $visitor->id,
            'customer_id' => $staff->id,
            'assigned_to' => null,
            'title' => null,
            'status' => 'closed',
            'priority' => 'normal',
            'last_message' => null,
            'last_message_at' => null,
        ]);
        $conversation->delete();

        $response = $this->actingAs($admin)->delete(route('admin.staff.destroy', $staff));

        $response->assertSessionHasErrors('staff');
        $this->assertModelExists($staff);
    }

    private function createWebsite(): Website
    {
        return Website::create([
            'name' => 'Website for test',
            'domain' => Str::uuid().'.example.test',
            'public_key' => Str::random(64),
            'is_active' => true,
        ]);
    }
}
