<?php

namespace App\Mail;

use App\Models\Contact;
use Carbon\Carbon;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Queue\SerializesModels;

class NewContactAlert extends Mailable
{
    use SerializesModels;

    public function __construct(public Contact $contact)
    {
    }

    public function envelope(): Envelope
    {
        $phone = $this->contact->phone ?: 'بدون رقم';

        return new Envelope(
            subject: 'طلب تواصل جديد — إنسكولا — '.$phone,
        );
    }

    public function content(): Content
    {
        return new Content(
            html: 'mail.new-contact-alert',
            text: 'mail.new-contact-alert-text',
            with: $this->viewData(),
        );
    }

    /**
     * @return array<string, mixed>
     */
    public function viewData(): array
    {
        $contact = $this->contact;
        $locale = 'ar';
        $created = $contact->created_at
            ? Carbon::parse($contact->created_at)->timezone('Asia/Riyadh')
            : now('Asia/Riyadh');

        return [
            'contact' => $contact,
            'displayName' => $contact->name ?: 'غير محدد',
            'displayPhone' => $contact->phone ?: 'غير محدد',
            'displayGrade' => $this->label(config('contact.grades'), $contact->grade, $locale),
            'displaySubject' => $this->label(config('contact.subjects'), $contact->subject, $locale),
            'displaySource' => $contact->source_page ?: '—',
            'displayFormPage' => $contact->form_page ?: '—',
            'displayCreated' => $created->format('Y-m-d H:i').' (توقيت الرياض)',
            'adminUrl' => 'https://inskola.net/admin/contacts',
        ];
    }

    private function label(?array $map, ?string $key, string $locale): string
    {
        if (!$key) {
            return 'غير محدد';
        }

        return $map[$key][$locale] ?? $map[$key]['ar'] ?? $key;
    }
}
