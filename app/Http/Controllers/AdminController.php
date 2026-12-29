<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Contact;
use Illuminate\Support\Facades\App;
use Illuminate\Support\Facades\Session;
use Illuminate\Support\Facades\Auth;

class AdminController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth')->except(['showLoginForm', 'login']);
    }

    public function showLoginForm()
    {
        // If already logged in, redirect to admin dashboard
        if (Auth::check()) {
            return redirect()->route('admin.contacts');
        }

        $locale = Session::get('locale', 'ar');
        
        if (!Session::has('locale')) {
            Session::put('locale', 'ar');
        }
        
        App::setLocale($locale);
        
        return view('admin.login', compact('locale'));
    }

    public function login(Request $request)
    {
        $locale = Session::get('locale', 'ar');
        App::setLocale($locale);

        $credentials = $request->validate([
            'email' => 'required|email',
            'password' => 'required|string|min:6',
        ]);

        if (Auth::attempt($credentials, $request->filled('remember'))) {
            $request->session()->regenerate();
            
            return redirect()->intended(route('admin.contacts'));
        }

        return back()->withErrors([
            'email' => $locale === 'ar' 
                ? 'بيانات الدخول غير صحيحة.' 
                : 'The provided credentials do not match our records.',
        ])->withInput($request->only('email'));
    }

    public function logout(Request $request)
    {
        Auth::logout();
        
        $request->session()->invalidate();
        $request->session()->regenerateToken();
        
        return redirect()->route('admin.login');
    }

    public function index()
    {
        // Set locale from session or use default (Arabic)
        $locale = Session::get('locale', 'ar');
        
        if (!Session::has('locale')) {
            Session::put('locale', 'ar');
        }
        
        App::setLocale($locale);
        
        // 20 per page, same page size as the admin articles list.
        $contacts = Contact::orderBy('created_at', 'desc')
            ->orderBy('id', 'desc')
            ->paginate(20)
            ->withQueryString();

        // Summary counters cover the whole table, not only the current page.
        $stats = [
            'total' => Contact::count(),
            'unmarked' => Contact::where('is_marked', false)->count(),
            'marked' => Contact::where('is_marked', true)->count(),
        ];
        
        return view('admin.contacts', compact('contacts', 'stats', 'locale'));
    }

    public function update(Request $request, Contact $contact)
    {
        $validated = $request->validate([
            'admin_note' => 'nullable|string|max:2000',
            'is_marked' => 'nullable|boolean',
        ]);

        $contact->update([
            'admin_note' => $validated['admin_note'] ?? null,
            'is_marked' => $request->boolean('is_marked'),
        ]);

        $locale = Session::get('locale', 'ar');

        return back()->with('success', $locale === 'ar'
            ? 'تم تحديث الرسالة بنجاح.'
            : 'Message updated successfully.');
    }

    public function destroy(Contact $contact)
    {
        $contact->delete();

        $locale = Session::get('locale', 'ar');

        return back()->with('success', $locale === 'ar'
            ? 'تم حذف الرسالة بنجاح.'
            : 'Message deleted successfully.');
    }
}
