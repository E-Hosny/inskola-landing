<?php

namespace Tests\Feature;

use App\Mail\NewContactAlert;
use App\Models\Contact;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Mail;
use Tests\TestCase;

class NewContactAlertTest extends TestCase
{
    use RefreshDatabase;

    private function payload(array $overrides = []): array
    {
        return array_merge([
            'name' => 'ولي أمر',
            'phone' => '0551234567',
            'grade' => 'elementary-4',
            'subject' => 'math',
            'source_page' => 'https://inskola.net/tutoring/math?utm_source=google&gclid=abc123',
            'form_page' => '/tutoring/math',
            'website' => '',
        ], $overrides);
    }

    public function test_a_successful_submission_sends_the_alert_to_the_configured_address(): void
    {
        Mail::fake();

        $this->postJson(route('contact.store'), $this->payload())
            ->assertOk()
            ->assertJson(['success' => true]);

        $contact = Contact::firstOrFail();

        Mail::assertSent(NewContactAlert::class, function (NewContactAlert $mail) use ($contact) {
            return $mail->contact->is($contact)
                && $mail->hasTo(config('contact.notify_email'))
                && str_contains($mail->envelope()->subject, $contact->phone);
        });
        Mail::assertSentCount(1);
    }

    public function test_the_alert_includes_every_required_field_and_the_admin_link(): void
    {
        Mail::fake();

        $this->postJson(route('contact.store'), $this->payload())->assertOk();

        Mail::assertSent(NewContactAlert::class, function (NewContactAlert $mail) {
            $html = $mail->render();
            $text = $mail->render(); // html render is enough; also build text via view
            $data = $mail->viewData();

            $this->assertSame('ولي أمر', $data['displayName']);
            $this->assertSame('0551234567', $data['displayPhone']);
            $this->assertSame('الرابع الابتدائي', $data['displayGrade']);
            $this->assertSame('الرياضيات', $data['displaySubject']);
            $this->assertSame('https://inskola.net/tutoring/math?utm_source=google&gclid=abc123', $data['displaySource']);
            $this->assertSame('/tutoring/math', $data['displayFormPage']);
            $this->assertStringContainsString('توقيت الرياض', $data['displayCreated']);
            $this->assertSame('https://inskola.net/admin/contacts', $data['adminUrl']);

            $this->assertStringContainsString('ولي أمر', $html);
            $this->assertStringContainsString('0551234567', $html);
            $this->assertStringContainsString('الرابع الابتدائي', $html);
            $this->assertStringContainsString('الرياضيات', $html);
            $this->assertStringContainsString('utm_source=google&amp;gclid=abc123', $html);
            $this->assertStringContainsString('/tutoring/math', $html);
            $this->assertStringContainsString('https://inskola.net/admin/contacts', $html);
            $this->assertStringContainsString('توقيت الرياض', $html);

            return true;
        });
    }

    public function test_a_honeypot_submission_does_not_send_mail(): void
    {
        Mail::fake();

        $this->postJson(route('contact.store'), $this->payload(['website' => 'http://spam.example']))
            ->assertOk();

        $this->assertDatabaseCount('contacts', 0);
        Mail::assertNothingSent();
    }

    public function test_a_mail_failure_does_not_lose_the_lead_or_break_the_response(): void
    {
        config(['mail.default' => 'not-a-real-mailer']);

        $this->postJson(route('contact.store'), $this->payload())
            ->assertOk()
            ->assertJson(['success' => true]);

        $this->assertDatabaseHas('contacts', [
            'phone' => '0551234567',
            'grade' => 'elementary-4',
        ]);
    }

    public function test_no_mail_is_sent_when_the_notify_address_is_empty(): void
    {
        Mail::fake();
        config(['contact.notify_email' => null]);

        $this->postJson(route('contact.store'), $this->payload())->assertOk();

        $this->assertDatabaseCount('contacts', 1);
        Mail::assertNothingSent();
    }
}
