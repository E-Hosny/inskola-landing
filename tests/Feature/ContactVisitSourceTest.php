<?php

namespace Tests\Feature;

use App\Models\Contact;
use App\Models\User;
use App\Services\VisitSource;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Mail;
use Tests\TestCase;

class ContactVisitSourceTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        Mail::fake();
    }

    private function payload(array $overrides = []): array
    {
        return array_merge([
            'phone' => '0551234567',
            'grade' => 'elementary-4',
            'subject' => 'math',
            'form_page' => '/tutoring/math',
        ], $overrides);
    }

    public function test_first_touch_with_utms_click_ids_and_external_referrer_survives_navigation(): void
    {
        $this->withHeader('Referer', 'https://www.google.com/search?q=inskola')
            ->get('/tutoring/math?utm_source=google&utm_medium=cpc&utm_campaign=math-jan&utm_term=math+tutor&utm_content=ad1&gclid=Cj0abc&fbclid=fb123&ttclid=tt456')
            ->assertOk()
            ->assertCookie(VisitSource::COOKIE);

        // Internal navigation: different page, same-site referrer, no campaign params.
        $this->withHeader('Referer', 'https://inskola.net/tutoring/math')
            ->get('/blog')
            ->assertOk();

        // Internal navigation that carries other campaign params must not overwrite either.
        $this->withHeader('Referer', 'https://inskola.net/blog')
            ->get('/?utm_source=newsletter')
            ->assertOk();

        $this->withHeader('Referer', 'https://inskola.net/')
            ->postJson(route('contact.store'), $this->payload())
            ->assertOk()
            ->assertJson(['saved' => true]);

        $contact = Contact::firstOrFail();
        $this->assertSame('google', $contact->utm_source);
        $this->assertSame('cpc', $contact->utm_medium);
        $this->assertSame('math-jan', $contact->utm_campaign);
        $this->assertSame('math tutor', $contact->utm_term);
        $this->assertSame('ad1', $contact->utm_content);
        $this->assertSame('Cj0abc', $contact->gclid);
        $this->assertSame('fb123', $contact->fbclid);
        $this->assertSame('tt456', $contact->ttclid);
        $this->assertSame('https://www.google.com/search?q=inskola', $contact->referrer);
    }

    public function test_direct_visit_is_saved_as_direct_and_internal_navigation_does_not_overwrite_it(): void
    {
        $this->get('/')->assertOk();

        $this->withHeader('Referer', 'https://inskola.net/')->get('/tutoring/secondary')->assertOk();
        $this->withHeader('Referer', 'https://www.inskola.net/tutoring/secondary')->get('/blog')->assertOk();

        $this->withHeader('Referer', 'https://inskola.net/blog')
            ->postJson(route('contact.store'), $this->payload())
            ->assertOk();

        $contact = Contact::firstOrFail();
        $this->assertSame('direct', $contact->referrer);
        $this->assertNull($contact->utm_source);
    }

    public function test_external_referrer_without_utms_is_saved(): void
    {
        $this->withHeader('Referer', 'https://www.tiktok.com/@inskola')->get('/tutoring/secondary')->assertOk();
        $this->withHeader('Referer', 'https://inskola.net/tutoring/secondary')->get('/')->assertOk();

        $this->postJson(route('contact.store'), $this->payload())->assertOk();

        $contact = Contact::firstOrFail();
        $this->assertSame('https://www.tiktok.com/@inskola', $contact->referrer);
        $this->assertSame('tiktok.com', $contact->referrerHost());
    }

    public function test_first_touch_cookie_restores_the_source_when_the_session_is_gone(): void
    {
        $first = $this->withHeader('Referer', 'https://l.facebook.com/')
            ->get('/?utm_source=facebook&utm_medium=paid&fbclid=fbXYZ')
            ->assertOk();

        $cookie = $first->getCookie(VisitSource::COOKIE, false);
        $this->assertNotNull($cookie);

        // Simulate an expired session: nothing in the session, only the cookie.
        $this->flushSession();
        $this->withUnencryptedCookie(VisitSource::COOKIE, $cookie->getValue());
        $this->withHeader('Referer', 'https://inskola.net/')->get('/blog')->assertOk();

        $this->postJson(route('contact.store'), $this->payload())->assertOk();

        $contact = Contact::firstOrFail();
        $this->assertSame('facebook', $contact->utm_source);
        $this->assertSame('paid', $contact->utm_medium);
        $this->assertSame('fbXYZ', $contact->fbclid);
        $this->assertSame('https://l.facebook.com/', $contact->referrer);
    }

    public function test_direct_post_without_prior_page_falls_back_to_the_submitted_landing_url(): void
    {
        $this->withHeader('Referer', 'https://inskola.net/tutoring/math')
            ->postJson(route('contact.store'), $this->payload([
                'source_page' => 'https://inskola.net/tutoring/math?utm_source=snapchat&utm_campaign=snap1&ScCid=xx',
            ]))
            ->assertOk();

        $contact = Contact::firstOrFail();
        $this->assertSame('snapchat', $contact->utm_source);
        $this->assertSame('snap1', $contact->utm_campaign);
        $this->assertSame('direct', $contact->referrer);
    }

    public function test_long_values_are_trimmed_and_capped_to_column_sizes(): void
    {
        $long = str_repeat('a', 400);
        $this->get('/?utm_source=%20' . $long . '%20&gclid=' . $long)->assertOk();
        $this->postJson(route('contact.store'), $this->payload())->assertOk();

        $contact = Contact::firstOrFail();
        $this->assertSame(150, mb_strlen($contact->utm_source));
        $this->assertSame(255, mb_strlen($contact->gclid));
    }

    public function test_admin_pages_do_not_record_a_first_touch(): void
    {
        $this->withHeader('Referer', 'https://www.google.com/')->get('/admin/login')->assertOk()
            ->assertCookieMissing(VisitSource::COOKIE);

        $this->assertNull(session(VisitSource::SESSION_KEY));
    }

    public function test_honeypot_hit_still_does_not_save_a_contact(): void
    {
        $this->get('/?utm_source=google&gclid=abc')->assertOk();

        $this->postJson(route('contact.store'), $this->payload(['website' => 'http://spam.example']))
            ->assertOk()
            ->assertJson(['success' => true, 'saved' => false, 'lead_id' => null]);

        $this->assertDatabaseCount('contacts', 0);
    }

    public function test_admin_contacts_shows_the_saved_visit_source(): void
    {
        $this->get('/?utm_source=tiktok&utm_medium=paid&utm_campaign=ramadan&ttclid=tt1')->assertOk();
        $this->postJson(route('contact.store'), $this->payload())->assertOk();

        Contact::create(['name' => 'External', 'phone' => '0551234568', 'referrer' => 'https://www.google.com/search?q=x']);
        Contact::create(['name' => 'Direct', 'phone' => '0551234569', 'referrer' => 'direct']);

        $html = $this->actingAs(User::factory()->create())
            ->get(route('admin.contacts'))
            ->assertOk()
            ->assertSee('مصدر الزيارة')
            ->assertSee('tiktok')
            ->assertSee('paid / ramadan')
            ->assertSee('TikTok Ads')
            ->assertSee('google.com')
            ->assertSee('مباشر (direct)')
            ->assertSee('utm_campaign')
            ->getContent();

        $this->assertStringContainsString('title="https://www.google.com/search?q=x"', $html);
    }

    public function test_admin_contacts_shows_a_dash_for_legacy_contacts_without_visit_source(): void
    {
        Contact::create(['name' => 'Legacy', 'phone' => '0551234567', 'source_page' => 'https://inskola.net/']);

        $html = $this->actingAs(User::factory()->create())
            ->get(route('admin.contacts'))
            ->assertOk()
            ->assertSee('مصدر الزيارة')
            ->getContent();

        $this->assertMatchesRegularExpression('/<td class="visit-source">\s*—\s*<\/td>/u', $html);
        $this->assertStringNotContainsString('مباشر (direct)', $html);
    }

    public function test_snap1_and_ga4_tracking_are_untouched(): void
    {
        $analytics = file_get_contents(resource_path('views/partials/analytics.blade.php'));
        $this->assertStringContainsString("ik_src", $analytics);
        $this->assertStringContainsString('SNAP1', $analytics);
        foreach (['click_whatsapp', 'click_booking', 'booking_submit', 'generate_lead'] as $event) {
            $this->assertStringContainsString($event, $analytics);
        }

        $html = $this->get('/tutoring/math-elementary?utm_source=snapchat')->assertOk()->getContent();
        $this->assertStringContainsString('SNAP1', $html);
        $this->assertStringContainsString('الحصة الأولى تجريبية مجانية', $html);
    }
}
