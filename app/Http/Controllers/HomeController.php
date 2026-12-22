<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Contact;
use App\Services\NewContactNotifier;
use App\Services\VisitSource;
use Illuminate\Support\Arr;
use Illuminate\Support\Facades\App;
use Illuminate\Support\Facades\Session;
use Illuminate\Validation\Rule;

class HomeController extends Controller
{
    public function index()
    {
        $this->setLocale();

        return view('home');
    }

    public function terms()
    {
        $this->setLocale();

        return view('legal.terms', ['activePage' => 'terms']);
    }

    public function privacy()
    {
        $this->setLocale();

        return view('legal.privacy', ['activePage' => 'privacy']);
    }

    public function refundPolicy()
    {
        $this->setLocale();

        return view('legal.refund-policy', ['activePage' => 'refund']);
    }

    private function setLocale(): void
    {
        $locale = Session::get('locale', 'ar');

        if (!Session::has('locale')) {
            Session::put('locale', 'ar');
        }

        App::setLocale($locale);
    }

    public function switchLanguage($locale)
    {
        if (in_array($locale, ['ar', 'en'])) {
            Session::put('locale', $locale);
            App::setLocale($locale);
        }
        
        return redirect()->back();
    }

    public function storeContact(Request $request)
    {
        $this->setLocale();

        $locale = Session::get('locale', config('app.locale'));
        $successMessage = $locale === 'ar'
            ? 'تم إرسال رسالتك بنجاح! شكراً لتواصلك معنا، سنرد عليك في أقرب وقت ممكن.'
            : 'Your message has been sent successfully! Thank you for contacting us, we will get back to you as soon as possible.';

        // Honeypot: real users never see this field. Bots that fill it get a
        // normal-looking success response, but nothing is stored.
        if ($request->filled('website')) {
            // No lead id: the browser must not count this as a lead.
            return $this->contactSuccessResponse($request, $successMessage, null);
        }

        // Normalise the phone (Arabic-Indic / Persian digits -> ASCII, strip spaces,
        // dashes, dots and brackets) before validating.
        if (is_string($request->input('phone')) || is_int($request->input('phone'))) {
            $request->merge([
                'phone' => $this->normalizePhone((string) $request->input('phone')),
            ]);
        }

        $validated = $request->validate([
            'name' => 'nullable|string|max:255',
            // Saudi mobile in any common form: 05xxxxxxxx, 5xxxxxxxx, 9665xxxxxxxx,
            // +9665xxxxxxxx, 009665xxxxxxxx; or an explicit international number (+ / 00 prefix).
            'phone' => ['required', 'string', 'regex:/^(?:(?:\+|00)?966|0)?5\d{8}$|^(?:\+|00)\d{9,15}$/'],
            'grade' => ['required', 'string', Rule::in(array_keys(config('contact.grades')))],
            'subject' => ['nullable', 'string', Rule::in(array_keys(config('contact.subjects')))],
            'message' => 'nullable|string|max:1000',
            // Full landing URL of the visit (incl. utm_* / gclid), can be long.
            'source_page' => 'nullable|string|max:2000',
            // Path of the page the form was submitted from.
            'form_page' => 'nullable|string|max:255',
        ], [
            'phone.required' => __('messages.contact.phone_required'),
            'phone.regex' => __('messages.contact.phone_invalid'),
            'grade.required' => __('messages.contact.grade_required'),
            'grade.in' => __('messages.contact.grade_required'),
            'subject.in' => __('messages.contact.subject_required'),
        ]);

        $data = Arr::only($validated, ['name', 'phone', 'grade', 'subject', 'message', 'form_page']);
        $data['source_page'] = $this->cleanSourcePage($validated['source_page'] ?? null, $request);

        // First-touch visit source (utm_*, click ids, external referrer / direct).
        // Never let attribution bookkeeping lose a lead.
        try {
            $data = array_merge($data, app(VisitSource::class)->forContact($request));
        } catch (\Throwable $e) {
            report($e);
        }

        $contact = Contact::create($data);

        // The lead is already saved. A mail failure must not undo that
        // or change the success response the parent just saw.
        app(NewContactNotifier::class)->notify($contact);

        return $this->contactSuccessResponse($request, $successMessage, $contact->id);
    }

    /**
     * Keep a landing URL only if it looks like one (absolute http(s) URL or a path),
     * drop control characters, and fall back to the Referer header.
     */
    private function cleanSourcePage(?string $value, Request $request): ?string
    {
        $candidates = [$value, $request->headers->get('referer')];

        foreach ($candidates as $candidate) {
            if (!is_string($candidate)) {
                continue;
            }

            $candidate = trim(preg_replace('/[\x00-\x1F\x7F]/u', '', $candidate) ?? '');

            if ($candidate !== '' && preg_match('#^(https?://|/)#i', $candidate)) {
                return \Illuminate\Support\Str::limit($candidate, 2000, '');
            }
        }

        return null;
    }

    private function normalizePhone(string $phone): string
    {
        $phone = strtr($phone, [
            '٠' => '0', '١' => '1', '٢' => '2', '٣' => '3', '٤' => '4',
            '٥' => '5', '٦' => '6', '٧' => '7', '٨' => '8', '٩' => '9',
            '۰' => '0', '۱' => '1', '۲' => '2', '۳' => '3', '۴' => '4',
            '۵' => '5', '۶' => '6', '۷' => '7', '۸' => '8', '۹' => '9',
        ]);

        return preg_replace('/[\s\-().\x{200E}\x{200F}\x{202A}-\x{202E}\x{066C}\x{066B}]/u', '', $phone) ?? $phone;
    }

    public function contactRedirect()
    {
        return redirect('/#contact', 302);
    }

    /**
     * $savedId is the id of the stored lead, or null when nothing was stored
     * (honeypot). The front-end fires booking_submit / generate_lead only when
     * a lead id is present, so a fake success never counts as a lead.
     */
    private function contactSuccessResponse(Request $request, string $successMessage, ?int $savedId)
    {
        // Check if request is AJAX
        if ($request->ajax() || $request->wantsJson()) {
            return response()->json([
                'success' => true,
                'saved' => $savedId !== null,
                'lead_id' => $savedId,
                'message' => $successMessage,
            ]);
        }

        $redirect = redirect()->back()->with('success', $successMessage);

        if ($savedId !== null) {
            $redirect->with('saved_lead_id', $savedId);
        }

        return $redirect;
    }
}

