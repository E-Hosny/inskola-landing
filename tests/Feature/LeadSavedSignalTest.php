<?php

namespace Tests\Feature;

use App\Models\Contact;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Mail;
use Tests\TestCase;

class LeadSavedSignalTest extends TestCase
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

    public function test_saved_ajax_submission_returns_the_stored_lead_id(): void
    {
        $response = $this->postJson(route('contact.store'), $this->payload())->assertOk();

        $contact = Contact::firstOrFail();
        $response->assertJson([
            'success' => true,
            'saved' => true,
            'lead_id' => $contact->id,
        ]);
    }

    public function test_honeypot_ajax_submission_is_not_saved_and_carries_no_lead_id(): void
    {
        $this->postJson(route('contact.store'), $this->payload(['website' => 'http://spam.example']))
            ->assertOk()
            ->assertJson([
                'success' => true,
                'saved' => false,
                'lead_id' => null,
            ]);

        $this->assertDatabaseCount('contacts', 0);
    }

    public function test_validation_failure_returns_no_lead_id(): void
    {
        $this->postJson(route('contact.store'), $this->payload(['phone' => '123']))
            ->assertStatus(422)
            ->assertJsonMissingPath('lead_id');

        $this->assertDatabaseCount('contacts', 0);
    }

    public function test_saved_non_js_submission_flashes_the_lead_id_for_analytics(): void
    {
        $response = $this->post(route('contact.store'), $this->payload());

        $contact = Contact::firstOrFail();
        $response->assertRedirect();
        $response->assertSessionHas('success');
        $response->assertSessionHas('saved_lead_id', $contact->id);

        $this->get('/tutoring/math')
            ->assertOk()
            ->assertSee('leadId: ' . $contact->id, false);
    }

    public function test_honeypot_non_js_submission_does_not_flash_a_lead_id(): void
    {
        $response = $this->from('/tutoring/math')->post(route('contact.store'), $this->payload(['website' => 'bot']));

        $response->assertRedirect();
        $response->assertSessionMissing('saved_lead_id');
        $this->assertDatabaseCount('contacts', 0);

        $this->get('/tutoring/math')
            ->assertOk()
            ->assertSee('leadId: null', false);
    }

    public function test_front_end_counts_a_lead_only_when_the_lead_id_is_present(): void
    {
        $html = $this->get('/tutoring/math')->assertOk()->getContent();

        $this->assertStringContainsString('function isSavedLead(id)', $html);
        $this->assertStringContainsString('if (isSavedLead(result.data.lead_id)) {', $html);
        $this->assertStringContainsString('analytics().bookingSubmit(pending.location)', $html);
        $this->assertStringContainsString('isSavedLead(pending.leadId)', $html);
        // The old unconditional trigger must be gone.
        $this->assertStringNotContainsString("if (pending && analytics()) analytics().bookingSubmit(pending.location);", $html);
    }
}