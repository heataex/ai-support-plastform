<?php

namespace Tests\Feature\Admin;

use App\Models\Faq;
use App\Models\User;
use App\Models\Website;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Str;
use Tests\TestCase;

class FaqControllerTest extends TestCase
{
    use RefreshDatabase;

    public function test_guest_is_redirected_from_faq_management(): void
    {
        $response = $this->get(route('admin.faqs.index'));

        $response->assertRedirectToRoute('login');
    }

    public function test_staff_account_is_forbidden_from_faq_management(): void
    {
        $staff = User::factory()->create(['role' => 'staff']);

        $response = $this->actingAs($staff)->get(route('admin.faqs.index'));

        $response->assertForbidden();
    }

    public function test_admin_can_render_faq_creation_form(): void
    {
        $admin = User::factory()->create(['role' => 'admin']);

        $response = $this->actingAs($admin)->get(route('admin.faqs.create'));

        $response->assertOk()
            ->assertViewIs('admin.faqs.form')
            ->assertSee('Thêm câu hỏi thường gặp');
    }

    public function test_admin_can_create_a_global_faq(): void
    {
        $admin = User::factory()->create(['role' => 'admin']);

        $response = $this->actingAs($admin)->post(route('admin.faqs.store'), [
            'website_id' => '',
            'question' => 'How can I contact support?',
            'answer' => 'Send us a message using the support chat.',
            'keywords' => 'contact, support',
            'is_active' => '1',
        ]);

        $response->assertRedirectToRoute('admin.faqs.index');
        $faq = Faq::query()->where('question', 'How can I contact support?')->firstOrFail();
        $this->assertModelExists($faq);
        $this->assertNull($faq->website_id);
        $this->assertTrue($faq->is_active);
    }

    public function test_admin_can_update_faq_content_and_website_scope(): void
    {
        $admin = User::factory()->create(['role' => 'admin']);
        $website = Website::create([
            'name' => 'Support site',
            'domain' => 'support.example.test',
            'public_key' => Str::random(64),
            'is_active' => true,
        ]);
        $faq = Faq::factory()->create();

        $response = $this->actingAs($admin)->put(route('admin.faqs.update', $faq), [
            'website_id' => (string) $website->id,
            'question' => 'Updated question',
            'answer' => 'Updated answer',
            'keywords' => 'updated, help',
            'is_active' => '0',
        ]);

        $response->assertRedirectToRoute('admin.faqs.index');
        $faq->refresh();
        $this->assertSame($website->id, $faq->website_id);
        $this->assertSame('Updated question', $faq->question);
        $this->assertSame('Updated answer', $faq->answer);
        $this->assertFalse($faq->is_active);
    }

    public function test_admin_can_delete_a_faq(): void
    {
        $admin = User::factory()->create(['role' => 'admin']);
        $faq = Faq::factory()->create();

        $response = $this->actingAs($admin)->delete(route('admin.faqs.destroy', $faq));

        $response->assertRedirectToRoute('admin.faqs.index');
        $this->assertModelMissing($faq);
    }

    public function test_faq_rejects_an_unknown_website_id(): void
    {
        $admin = User::factory()->create(['role' => 'admin']);

        $response = $this->actingAs($admin)->from(route('admin.faqs.create'))
            ->post(route('admin.faqs.store'), [
                'website_id' => 999,
                'question' => 'Question',
                'answer' => 'Answer',
                'keywords' => '',
                'is_active' => '1',
            ]);

        $response->assertSessionHasErrors('website_id');
        $this->assertSame(0, Faq::query()->count());
    }

    public function test_faq_content_is_escaped_in_the_admin_list(): void
    {
        $admin = User::factory()->create(['role' => 'admin']);
        Faq::factory()->create([
            'question' => '<script>alert(1)</script>',
            'answer' => 'Safe answer',
        ]);

        $response = $this->actingAs($admin)->get(route('admin.faqs.index'));

        $response->assertOk()
            ->assertSee('&lt;script&gt;', false)
            ->assertDontSee('<script>', false);
    }
}
