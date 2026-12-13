<?php

namespace Tests\Feature\Admin;

use App\Models\Conversation;
use App\Models\Faq;
use App\Models\User;
use App\Models\Visitor;
use App\Models\Website;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Str;
use Tests\TestCase;

class WebsiteControllerTest extends TestCase
{
    use RefreshDatabase;

    public function test_guest_is_redirected_from_website_management(): void
    {
        $response = $this->get(route('admin.websites.index'));

        $response->assertRedirectToRoute('login');
    }

    public function test_staff_account_is_forbidden_from_website_management(): void
    {
        $staff = User::factory()->create(['role' => 'staff']);

        $response = $this->actingAs($staff)->get(route('admin.websites.index'));

        $response->assertForbidden();
    }

    public function test_admin_can_render_website_creation_form(): void
    {
        $admin = User::factory()->create(['role' => 'admin']);

        $response = $this->actingAs($admin)->get(route('admin.websites.create'));

        $response->assertOk()
            ->assertViewIs('admin.websites.form')
            ->assertSee('Thêm website chat');
    }

    public function test_admin_can_view_website_list(): void
    {
        $admin = User::factory()->create(['role' => 'admin']);

        $response = $this->actingAs($admin)->get(route('admin.websites.index'));

        $response->assertOk()
            ->assertViewIs('admin.websites.index')
            ->assertSee('Các website đã kết nối');
    }

    public function test_admin_can_create_website_with_a_generated_public_key(): void
    {
        $admin = User::factory()->create(['role' => 'admin']);

        $response = $this->actingAs($admin)->post(route('admin.websites.store'), [
            'name' => 'Support site',
            'domain' => 'support.example.test',
            'is_active' => '1',
            'public_key' => 'attacker-chosen-key',
        ]);

        $response->assertRedirectToRoute('admin.websites.index');
        $website = Website::query()->where('domain', 'support.example.test')->firstOrFail();
        $this->assertModelExists($website);
        $this->assertSame(64, Str::length($website->public_key));
        $this->assertNotSame('attacker-chosen-key', $website->public_key);
        $this->assertTrue($website->is_active);
    }

    public function test_admin_can_edit_website_without_rotating_public_key(): void
    {
        $admin = User::factory()->create(['role' => 'admin']);
        $website = $this->createWebsite();
        $publicKey = $website->public_key;

        $response = $this->actingAs($admin)->put(route('admin.websites.update', $website), [
            'name' => 'New display name',
            'domain' => $website->domain,
            'is_active' => '0',
        ]);

        $response->assertRedirectToRoute('admin.websites.index');
        $website->refresh();
        $this->assertSame('New display name', $website->name);
        $this->assertFalse($website->is_active);
        $this->assertSame($publicKey, $website->public_key);
    }

    public function test_admin_can_delete_website_without_associated_data(): void
    {
        $admin = User::factory()->create(['role' => 'admin']);
        $website = $this->createWebsite();

        $response = $this->actingAs($admin)->delete(route('admin.websites.destroy', $website));

        $response->assertRedirectToRoute('admin.websites.index');
        $this->assertModelMissing($website);
    }

    public function test_website_with_visitors_cannot_be_deleted(): void
    {
        $admin = User::factory()->create(['role' => 'admin']);
        $website = $this->createWebsite();
        Visitor::create([
            'website_id' => $website->id,
            'token_hash' => hash('sha256', Str::random(64)),
        ]);

        $response = $this->actingAs($admin)->delete(route('admin.websites.destroy', $website));

        $response->assertSessionHasErrors('website');
        $this->assertModelExists($website);
    }

    public function test_website_with_faqs_cannot_be_deleted(): void
    {
        $admin = User::factory()->create(['role' => 'admin']);
        $website = $this->createWebsite();
        Faq::factory()->create(['website_id' => $website->id]);

        $response = $this->actingAs($admin)->delete(route('admin.websites.destroy', $website));

        $response->assertSessionHasErrors('website');
        $this->assertModelExists($website);
    }

    public function test_website_with_an_archived_conversation_cannot_be_deleted(): void
    {
        $admin = User::factory()->create(['role' => 'admin']);
        $website = $this->createWebsite();
        $conversation = Conversation::create([
            'uuid' => (string) Str::uuid(),
            'website_id' => $website->id,
            'visitor_id' => null,
            'customer_id' => null,
            'assigned_to' => null,
            'title' => null,
            'status' => 'closed',
            'priority' => 'normal',
            'last_message' => null,
            'last_message_at' => null,
        ]);
        $conversation->delete();

        $response = $this->actingAs($admin)->delete(route('admin.websites.destroy', $website));

        $response->assertSessionHasErrors('website');
        $this->assertModelExists($website);
    }

    public function test_duplicate_website_domain_is_rejected(): void
    {
        $admin = User::factory()->create(['role' => 'admin']);
        $website = $this->createWebsite();

        $response = $this->actingAs($admin)->from(route('admin.websites.create'))
            ->post(route('admin.websites.store'), [
                'name' => 'Duplicate',
                'domain' => $website->domain,
                'is_active' => '1',
            ]);

        $response->assertSessionHasErrors('domain');
        $this->assertSame(1, Website::query()->where('domain', $website->domain)->count());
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
