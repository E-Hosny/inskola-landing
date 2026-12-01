<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Contact;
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
            return $this->contactSuccessResponse($request, $successMessage);
        }

        // Normalise the phone (strip spaces, dashes, brackets) before validating.
        if (is_string($request->input('phone'))) {
            $request->merge([
                'phone' => preg_replace('/[\s\-().]/', '', $request->input('phone')),
            ]);
        }

        $validated = $request->validate([
            'name' => 'nullable|string|max:255',
            // Saudi mobile: 05xxxxxxxx, +9665xxxxxxxx, 009665xxxxxxxx or 9665xxxxxxxx
            'phone' => ['required', 'string', 'regex:/^(?:\+?966|00966|0)5\d{8}$/'],
            'grade' => ['required', 'string', Rule::in(array_keys(config('contact.grades')))],
            'subject' => ['required', 'string', Rule::in(array_keys(config('contact.subjects')))],
            'message' => 'nullable|string|max:1000',
            'source_page' => 'nullable|string|max:255',
        ], [
            'phone.required' => __('messages.contact.phone_required'),
            'phone.regex' => __('messages.contact.phone_invalid'),
            'grade.required' => __('messages.contact.grade_required'),
            'grade.in' => __('messages.contact.grade_required'),
            'subject.required' => __('messages.contact.subject_required'),
            'subject.in' => __('messages.contact.subject_required'),
        ]);

        Contact::create(Arr::only($validated, [
            'name', 'phone', 'grade', 'subject', 'message', 'source_page',
        ]));

        return $this->contactSuccessResponse($request, $successMessage);
    }

    public function contactRedirect()
    {
        return redirect('/#contact', 302);
    }

    private function contactSuccessResponse(Request $request, string $successMessage)
    {
        // Check if request is AJAX
        if ($request->ajax() || $request->wantsJson()) {
            return response()->json([
                'success' => true,
                'message' => $successMessage
            ]);
        }

        return redirect()->back()->with('success', $successMessage);
    }
}

