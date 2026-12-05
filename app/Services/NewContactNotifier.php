<?php

namespace App\Services;

use App\Mail\NewContactAlert;
use App\Models\Contact;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Mail;
use Throwable;

/**
 * Emails the academy when a new contact is stored.
 *
 * The lead is always saved first by the caller. This class must never
 * throw: a mail failure is logged and otherwise ignored.
 *
 * Delivery runs after the HTTP response (no queue worker required).
 */
class NewContactNotifier
{
    public function notify(Contact $contact): void
    {
        $email = config('contact.notify_email');

        if (!filled($email)) {
            return;
        }

        $send = function () use ($contact, $email) {
            try {
                Mail::to($email)->send(new NewContactAlert($contact));
            } catch (Throwable $e) {
                report($e);
                Log::error('Failed to send new-contact alert', [
                    'contact_id' => $contact->id,
                    'exception' => $e::class,
                    'message' => $e->getMessage(),
                ]);
            }
        };

        dispatch($send)->afterResponse();
    }
}
