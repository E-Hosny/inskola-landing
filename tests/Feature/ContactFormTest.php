<?php

namespace Tests\Feature;

use App\Models\Contact;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ContactFormTest extends TestCase
{
    use RefreshDatabase;

    private function validPayload(array $overrides = []): array
    {
        return array_merge([
            'name' => 'Parent',
            'phone' => '0551234567',
            'grade' => 'elementary-4',
            'subject' => 'math',
            'message' => 'Evenings please',
            'source_page' => '/tutoring/math',
            'website' => '',
        ], $overrides);
    }

    public function test_phone_is_still_required(): void
    {
        $this->postJson(route('contact.store'), $this->validPayload(['phone' => '']))
            ->assertStatus(422)
            ->assertJsonValidationErrors('phone');

        $this->assertDatabaseCount('contacts', 0);
    }

    public function test_phone_must_be_a_saudi_mobile(): void
    {
        foreach (['0112345678', '12345', '0651234567', 'abc'] as $bad) {
            $this->postJson(route('contact.store'), $this->validPayload(['phone' => $bad]))
                ->assertStatus(422)
                ->assertJsonValidationErrors('phone');
        }

        $this->assertDatabaseCount('contacts', 0);
    }

    public function test_grade_and_subject_are_required_and_secondary_is_rejected(): void
    {
        $this->postJson(route('contact.store'), $this->validPayload(['grade' => '', 'subject' => '']))
            ->assertStatus(422)
            ->assertJsonValidationErrors(['grade', 'subject']);

        $this->postJson(route('contact.store'), $this->validPayload(['grade' => 'secondary-1']))
            ->assertStatus(422)
            ->assertJsonValidationErrors('grade');

        $this->assertDatabaseCount('contacts', 0);
    }

    public function test_valid_submission_is_stored_with_source_page(): void
    {
        $this->postJson(route('contact.store'), $this->validPayload())
            ->assertOk()
            ->assertJson(['success' => true]);

        $this->assertDatabaseHas('contacts', [
            'name' => 'Parent',
            'phone' => '0551234567',
            'grade' => 'elementary-4',
            'subject' => 'math',
            'message' => 'Evenings please',
            'source_page' => '/tutoring/math',
        ]);
    }

    public function test_optional_name_and_message_may_be_omitted(): void
    {
        $this->postJson(route('contact.store'), [
            'phone' => '+966 55 123 4567',
            'grade' => 'intermediate-2',
            'subject' => 'scratch',
        ])->assertOk();

        $contact = Contact::firstOrFail();
        $this->assertSame('+966551234567', $contact->phone);
        $this->assertNull($contact->name);
        $this->assertNull($contact->message);
    }

    public function test_honeypot_submission_is_not_stored_but_looks_successful(): void
    {
        $this->postJson(route('contact.store'), $this->validPayload(['website' => 'http://spam.example']))
            ->assertOk()
            ->assertJson(['success' => true]);

        $this->assertDatabaseCount('contacts', 0);
    }

    public function test_contact_endpoint_is_rate_limited(): void
    {
        $limit = (int) config('contact.rate_limit_per_minute');

        for ($i = 0; $i < $limit; $i++) {
            $this->postJson(route('contact.store'), $this->validPayload())->assertOk();
        }

        $this->postJson(route('contact.store'), $this->validPayload())
            ->assertStatus(429)
            ->assertJson(['success' => false]);

        $this->assertDatabaseCount('contacts', $limit);
    }

    public function test_get_contact_redirects_to_homepage_contact_section(): void
    {
        $response = $this->get('/contact');

        $response->assertRedirect('/#contact');
        $this->assertContains($response->getStatusCode(), [301, 302]);
    }

    public function test_form_renders_on_home_tutoring_and_blog_with_ids_and_honeypot(): void
    {
        $article = \App\Models\Article::create([
            'title' => 'Test article',
            'slug' => 'test-article',
            'content' => '<p>Body</p>',
            'locale' => 'ar',
            'status' => 'published',
            'published_at' => now()->subDay(),
            'reading_time' => 1,
        ]);

        $this->get('/')
            ->assertOk()
            ->assertSee('data-ik-contact-form', false)
            ->assertSee('name="website"', false)
            ->assertSee('name="source_page" value="/"', false)
            ->assertDontSee('secondary-', false);

        $this->get('/tutoring/math')
            ->assertOk()
            ->assertSee('id="contact"', false)
            ->assertSee('name="source_page" value="/tutoring/math"', false)
            ->assertSee('<option value="math" selected>', false);

        $this->get(route('blog.show', $article->slug))
            ->assertOk()
            ->assertSee('id="contact"', false)
            ->assertSee('name="source_page" value="/blog/test-article"', false);
    }

    public function test_admin_contacts_list_shows_grade_subject_and_source_page(): void
    {
        Contact::create([
            'phone' => '0551234567',
            'grade' => 'elementary-4',
            'subject' => 'math',
            'source_page' => '/tutoring/math',
        ]);

        $this->actingAs(\App\Models\User::factory()->create())
            ->get('/admin/contacts')
            ->assertOk()
            ->assertSee('الرابع الابتدائي')
            ->assertSee('الرياضيات')
            ->assertSee('/tutoring/math');
    }

    public function test_admin_contacts_and_articles_require_auth(): void
    {
        // Unauthenticated users are sent to /login, which redirects to admin.login.
        $this->get('/admin/contacts')->assertRedirect(route('login'));
        $this->get('/admin/articles')->assertRedirect(route('login'));
        $this->get('/admin/articles/create')->assertRedirect(route('login'));
        $this->post('/admin/articles', [])->assertRedirect(route('login'));
        $this->delete('/admin/articles/1')->assertRedirect(route('login'));
    }
}
