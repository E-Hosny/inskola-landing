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
            'source_page' => 'https://inskola.net/tutoring/math?utm_source=google&gclid=abc123',
            'form_page' => '/tutoring/math',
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

    public function test_only_phone_and_grade_are_required_and_unknown_grade_is_rejected(): void
    {
        $this->postJson(route('contact.store'), $this->validPayload(['grade' => '']))
            ->assertStatus(422)
            ->assertJsonValidationErrors(['grade'])
            ->assertJsonMissingValidationErrors(['subject', 'name', 'message']);

        $this->postJson(route('contact.store'), $this->validPayload(['grade' => 'secondary-4']))
            ->assertStatus(422)
            ->assertJsonValidationErrors('grade');

        // Secondary grades are accepted since the platform also teaches الثانوي.
        $this->postJson(route('contact.store'), $this->validPayload(['grade' => 'secondary-1']))
            ->assertOk()
            ->assertJson(['success' => true]);
        $this->assertDatabaseHas('contacts', ['grade' => 'secondary-1']);
        Contact::query()->delete();

        $this->postJson(route('contact.store'), $this->validPayload(['subject' => 'physics-secondary']))
            ->assertStatus(422)
            ->assertJsonValidationErrors('subject');

        $this->assertDatabaseCount('contacts', 0);

        // The short form: phone + grade only.
        $this->postJson(route('contact.store'), ['phone' => '0551234567', 'grade' => 'elementary-2'])
            ->assertOk()
            ->assertJson(['success' => true]);

        $contact = Contact::firstOrFail();
        $this->assertNull($contact->subject);
        $this->assertNull($contact->name);
    }

    public function test_phone_accepts_common_saudi_formats_and_arabic_digits(): void
    {
        $good = [
            '0551234567' => '0551234567',
            '551234567' => '551234567',
            '966551234567' => '966551234567',
            '+966 55 123 4567' => '+966551234567',
            '00966551234567' => '00966551234567',
            '٠٥٥١٢٣٤٥٦٧' => '0551234567',   // Arabic-Indic digits
            '۰۵۵۱۲۳۴۵۶۷' => '0551234567',   // Persian digits
            '+20 100 123 4567' => '+201001234567', // explicit international number
        ];

        foreach ($good as $input => $stored) {
            $this->postJson(route('contact.store'), $this->validPayload(['phone' => (string) $input, 'form_page' => null]))
                ->assertOk();
            $this->assertDatabaseHas('contacts', ['phone' => $stored]);
        }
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
            'source_page' => 'https://inskola.net/tutoring/math?utm_source=google&gclid=abc123',
            'form_page' => '/tutoring/math',
        ]);
    }

    public function test_full_landing_url_with_long_query_string_is_stored(): void
    {
        $landing = 'https://inskola.net/?utm_campaign=' . str_repeat('c6ef99a8-af72-41e8-', 8)
            . '&utm_medium=paid&utm_source=snapchat&gclid=' . str_repeat('Cj0KCQiA', 20);
        $this->assertGreaterThan(255, strlen($landing));

        $this->postJson(route('contact.store'), $this->validPayload(['source_page' => $landing]))->assertOk();

        $this->assertSame($landing, Contact::firstOrFail()->source_page);
    }

    public function test_source_page_falls_back_to_referer_and_rejects_junk(): void
    {
        $this->postJson(route('contact.store'), $this->validPayload(['source_page' => 'javascript:alert(1)']), [
            'Referer' => 'https://inskola.net/tutoring/math?gclid=zzz',
        ])->assertOk();

        $this->assertSame('https://inskola.net/tutoring/math?gclid=zzz', Contact::firstOrFail()->source_page);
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
            ->assertSee('name="source_page" value="http://localhost"', false)
            ->assertSee('name="form_page" value="/"', false)
            ->assertSee('value="secondary-1"', false);

        $this->get('/tutoring/math')
            ->assertOk()
            ->assertSee('id="contact"', false)
            ->assertSee('name="form_page" value="/tutoring/math"', false)
            ->assertSee('name="subject" value="math"', false);

        $this->get(route('blog.show', $article->slug))
            ->assertOk()
            ->assertSee('id="contact"', false)
            ->assertSee('name="form_page" value="/blog/test-article"', false);
    }

    public function test_server_rendered_source_page_keeps_the_full_url_with_query_string(): void
    {
        $this->get('/tutoring/math?utm_source=google&utm_medium=cpc&gclid=abc123')
            ->assertOk()
            ->assertSee('name="source_page" value="http://localhost/tutoring/math?gclid=abc123&amp;utm_medium=cpc&amp;utm_source=google"', false);
    }

    public function test_form_markup_requires_only_phone_and_grade(): void
    {
        $html = $this->get('/')->getContent();

        $this->assertMatchesRegularExpression('/<input type="tel"[^>]*name="phone"[^>]*required/', $html);
        $this->assertMatchesRegularExpression('/<select id="contact-form-grade" name="grade" required>/', $html);
        $this->assertStringNotContainsString('name="subject" required', $html);
        $this->assertDoesNotMatchRegularExpression('/name="name"[^>]*required/', $html);
        // Short quick form near the top + the full form further down.
        $this->assertStringContainsString('id="quick-form"', $html);
        $this->assertStringContainsString('id="contact-form"', $html);
        $this->assertLessThan(strpos($html, 'id="about"'), strpos($html, 'id="quick-form"'));
    }

    public function test_honeypot_is_not_positioned_off_screen(): void
    {
        // An element at left:-10000px widened the layout viewport on RTL mobile browsers.
        $html = $this->get('/')->getContent();

        $this->assertStringNotContainsString('-10000px', $html);
        $this->assertStringNotContainsString('left: -9999', $html);
        $this->assertStringContainsString('.ik-cf-hp', $html);
    }

    public function test_pages_have_sticky_mobile_bar_and_prefilled_whatsapp_message(): void
    {
        $home = $this->get('/')->assertOk()->assertSee('data-ik-bar', false);
        $home->assertSee('https://wa.me/' . config('seo.whatsapp') . '?text=', false);

        $math = $this->get('/tutoring/math')->assertOk()->assertSee('data-ik-bar', false);
        $math->assertSee(rawurlencode('حصة رياضيات'), false);
        $math->assertSee(config('inskola.session_price').' ريال', false);

        foreach (array_keys(config('seo_pages')) as $slug) {
            $this->get(route('seo.show', $slug))
                ->assertOk()
                ->assertSee('data-ik-bar', false)
                ->assertSee('data-analytics-event="click_whatsapp"', false)
                ->assertSee('data-analytics-event="click_booking"', false)
                ->assertSee('name="phone"', false);
        }
    }

    public function test_tutoring_form_comes_before_the_long_content(): void
    {
        $html = $this->get('/tutoring/math')->getContent();

        $this->assertLessThan(strpos($html, 'class="content-section"'), strpos($html, 'id="contact"'));
    }

    public function test_stage_pages_only_offer_their_own_grades(): void
    {
        $html = $this->get('/tutoring/math-elementary')->getContent();

        $this->assertStringContainsString('value="elementary-3"', $html);
        $this->assertStringNotContainsString('value="intermediate-1"', $html);
    }

    public function test_analytics_context_and_events_are_present(): void
    {
        $this->get('/tutoring/math')
            ->assertOk()
            ->assertSee('"subject":"math"', false)
            ->assertSee('"page":"\/tutoring\/math"', false)
            ->assertSee('click_whatsapp', false)
            ->assertSee('booking_submit', false)
            ->assertSee('landingUrl', false)
            ->assertSee('if (!stored || hasAdParams(now))', false);

        $this->get('/')
            ->assertOk()
            ->assertSee('"page_type":"home"', false);
    }

    public function test_admin_contacts_list_shows_grade_subject_and_source_page(): void
    {
        Contact::create([
            'phone' => '0551234567',
            'grade' => 'elementary-4',
            'subject' => 'math',
            'source_page' => 'https://inskola.net/tutoring/math?utm_source=google&gclid=abc123',
            'form_page' => '/tutoring/math',
        ]);

        $this->actingAs(\App\Models\User::factory()->create())
            ->get('/admin/contacts')
            ->assertOk()
            ->assertSee('الرابع الابتدائي')
            ->assertSee('الرياضيات')
            ->assertSee('utm_source=google&amp;gclid=abc123', false)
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
