{{--
    Shared contact / booking form (mobile-first, short).

    Usage:
      <x-contact-form />
      <x-contact-form variant="compact" selected-subject="math" source="/tutoring/math" location="seo_form" />

    Props:
      selectedSubject  stable subject key from config('contact.subjects') (optional)
      selectedGrade    stable grade key from config('contact.grades') (optional)
      stage            'elementary' | 'intermediate' | 'secondary' to limit the grade list (optional)
      source           path of the page the form lives on, stored as form_page (defaults to the current path)
      formId           DOM id of the <form> (default: contact-form); input ids are prefixed with it
      variant          'full' (name, phone, grade, subject, note) or 'compact' (phone + grade only)
      location         analytics location label for booking_submit

    Required: phone + grade. Everything else is optional.
    source_page (the first landing URL incl. UTM / gclid) is filled in by JS from
    window.InskolaAnalytics.landingUrl(); the server-rendered value is the fallback.
--}}
@props([
    'selectedSubject' => null,
    'selectedGrade' => null,
    'stage' => null,
    'source' => null,
    'formId' => 'contact-form',
    'variant' => 'full',
    'location' => null,
    'showSubjectSelect' => false,
])

@php
    $cfLocale = app()->getLocale();
    $cfIsRtl = $cfLocale === 'ar';
    $cfCompact = $variant === 'compact';
    $cfGrades = collect(config('contact.grades', []))
        ->when($stage, fn ($grades) => $grades->filter(fn ($labels, $key) => str_starts_with($key, $stage . '-')))
        ->all();
    $cfSubjects = config('contact.subjects', []);
    $cfFormPage = \Illuminate\Support\Str::limit($source ?: ('/' . ltrim(request()->path(), '/')), 250, '');
    $cfLanding = \Illuminate\Support\Str::limit(request()->fullUrl(), 1500, '');
    $cfGradeValue = old('grade', $selectedGrade);
    $cfSubjectValue = old('subject', $selectedSubject);
    $cfLocation = $location ?: $formId;
    $cfSubjectLabel = $cfSubjectValue && isset($cfSubjects[$cfSubjectValue])
        ? ($cfSubjects[$cfSubjectValue][$cfLocale] ?? $cfSubjects[$cfSubjectValue]['ar'])
        : null;
    $cfPriceSuffix = __('messages.contact.wa_price_suffix');
    $cfWaText = ($cfSubjectLabel
        ? ($cfIsRtl
            ? 'السلام عليكم، أرغب بحجز حصة ' . $cfSubjectLabel . ' أونلاين عبر إنسكولا'
            : 'Hello, I want to book an online ' . $cfSubjectLabel . ' lesson with Inskola')
        : ($cfIsRtl
            ? 'السلام عليكم، أرغب بحجز حصة خصوصية أونلاين عبر إنسكولا'
            : 'Hello, I want to book an online private lesson with Inskola')
    ) . $cfPriceSuffix;
    $cfWaUrl = 'https://wa.me/' . config('seo.whatsapp') . '?text=' . rawurlencode($cfWaText);
    $cfServerSuccess = session('success');
    // Set by the server only when the lead was actually stored (not for honeypot hits).
    $cfSavedLeadId = session('saved_lead_id');
@endphp

@once
<style>
    .ik-cf-wrap { position: relative; max-width: 100%; }
    .ik-cf { position: relative; padding: 1.5rem; border: 1px solid rgba(20, 48, 42, 0.1); background: linear-gradient(180deg, #ffffff 0%, #f7fbfa 100%); border-radius: 18px; text-align: start; }
    .ik-cf *, .ik-cf *::before, .ik-cf *::after { box-sizing: border-box; }
    .ik-cf-note { font-size: 0.92rem; font-weight: 700; color: var(--brand-dark, var(--primary-dark, #149479)); margin-bottom: 1rem; }
    .ik-cf-group { margin-bottom: 0.95rem; min-width: 0; }
    .ik-cf-group label { display: block; margin-bottom: 0.35rem; font-weight: 700; font-size: 0.9rem; color: var(--ink, var(--text-dark, #2c3e50)); }
    .ik-cf-group label small { font-weight: 500; color: #6b7a76; }
    .ik-cf-group input[type="text"],
    .ik-cf-group input[type="tel"],
    .ik-cf-group select,
    .ik-cf-group textarea {
        width: 100%; min-height: 50px; padding: 0.85rem 1rem; border: 1.5px solid #d7e4e0; border-radius: 12px;
        background: #fff; color: var(--ink, var(--text-dark, #2c3e50)); font: inherit; font-size: 16px; /* 16px: stops iOS zoom-on-focus */
        transition: border-color 0.2s ease, box-shadow 0.2s ease;
    }
    .ik-cf-group input:focus,
    .ik-cf-group select:focus,
    .ik-cf-group textarea:focus { outline: none; border-color: var(--brand, var(--primary-color, #18b596)); box-shadow: 0 0 0 3px rgba(24, 181, 150, 0.12); }
    .ik-cf-group.has-error input, .ik-cf-group.has-error select { border-color: #b42318; }
    .ik-cf-group textarea { min-height: 96px; resize: vertical; }
    .ik-cf-row { display: grid; grid-template-columns: 1fr 1fr; gap: 0.95rem; }
    .ik-cf-more { margin-bottom: 0.95rem; }
    .ik-cf-more summary { cursor: pointer; font-weight: 700; font-size: 0.9rem; color: var(--brand-dark, var(--primary-dark, #149479)); padding: 0.4rem 0; }
    .ik-cf-more textarea { margin-top: 0.5rem; }
    /* Honeypot: invisible to people, but kept INSIDE the form box. A far negative
       offset (e.g. left of -9999px) made RTL mobile browsers widen the layout viewport to
       ~1500px and shrink the whole page, so never position it outside the box. */
    .ik-cf-hp { position: absolute !important; inset-inline-start: 0 !important; top: 0 !important; width: 1px !important; height: 1px !important; margin: 0 !important; padding: 0 !important; overflow: hidden !important; opacity: 0 !important; pointer-events: none !important; clip-path: inset(50%) !important; }
    .ik-cf-submit {
        display: inline-flex; align-items: center; justify-content: center; width: 100%; min-height: 52px;
        padding: 0.75rem 1.35rem; border: 0; border-radius: 999px; cursor: pointer; font: inherit; font-weight: 800; font-size: 1.02rem; color: #fff;
        background: linear-gradient(135deg, #18b596 0%, #0f7669 100%); box-shadow: 0 12px 28px rgba(24, 181, 150, 0.28);
    }
    .ik-cf-submit:disabled { opacity: 0.7; cursor: wait; }
    .ik-cf-error { margin-top: 0.35rem; color: #b42318; font-size: 0.88rem; font-weight: 600; }
    .ik-cf-error a { color: inherit; text-decoration: underline; }
    .ik-cf-success { margin-top: 1rem; padding: 0.95rem 1rem; border-radius: 12px; background: #ecfdf3; color: #067647; font-weight: 700; border: 1px solid #abefc6; }
    .ik-cf-or { text-align: center; margin-top: 0.85rem; font-size: 0.9rem; color: #6b7a76; }
    .ik-cf-or a { color: #0f7669; font-weight: 800; text-decoration: underline; }
    .ik-cf-thanks { padding: 1.6rem 1.25rem; border: 1px solid #abefc6; background: linear-gradient(180deg, #f3fdf7 0%, #ffffff 100%); border-radius: 18px; text-align: center; }
    .ik-cf-thanks[hidden] { display: none; }
    .ik-cf-thanks .ik-cf-check { width: 56px; height: 56px; margin: 0 auto 0.8rem; border-radius: 50%; background: #18b596; color: #fff; display: flex; align-items: center; justify-content: center; font-size: 1.9rem; line-height: 1; }
    .ik-cf-thanks h3 { font-size: 1.3rem; color: #0b5c52; margin-bottom: 0.4rem; }
    .ik-cf-thanks p { color: #35504a; margin-bottom: 1.1rem; }
    .ik-cf-thanks .ik-cf-wa { display: inline-flex; align-items: center; justify-content: center; min-height: 50px; padding: 0.7rem 1.5rem; border-radius: 999px; background: #25d366; color: #fff; font-weight: 800; text-decoration: none; }
    @media (max-width: 640px) { .ik-cf { padding: 1.15rem; } .ik-cf-row { grid-template-columns: 1fr; } }
</style>
@endonce

<div class="ik-cf-wrap" data-ik-wrap>
    <form id="{{ $formId }}"
          class="ik-cf"
          action="{{ route('contact.store') }}"
          method="POST"
          novalidate
          data-ik-contact-form
          data-location="{{ $cfLocation }}"
          data-sending-text="{{ __('messages.contact.sending') }}"
          data-failed-text="{{ __('messages.contact.send_failed') }}"
          data-phone-required-text="{{ __('messages.contact.phone_required') }}"
          data-phone-invalid-text="{{ __('messages.contact.phone_invalid') }}"
          data-grade-required-text="{{ __('messages.contact.grade_required') }}"
          data-success-text="{{ __('messages.contact.success') }}"
          data-wa-url="{{ $cfWaUrl }}"
          @if($cfServerSuccess) hidden @endif>
        @csrf
        <input type="hidden" name="source_page" value="{{ $cfLanding }}">
        <input type="hidden" name="form_page" value="{{ $cfFormPage }}">

        <p class="ik-cf-note">{{ __('messages.contact.price_hint') }}</p>

        @if(!$cfCompact)
            <div class="ik-cf-group">
                <label for="{{ $formId }}-name">{{ __('messages.contact.name') }} <small>({{ __('messages.contact.optional') }})</small></label>
                <input type="text" id="{{ $formId }}-name" name="name" value="{{ old('name') }}" autocomplete="name" maxlength="255">
                @error('name')
                    <div class="ik-cf-error">{{ $message }}</div>
                @enderror
            </div>
        @endif

        <div class="ik-cf-group @error('phone') has-error @enderror">
            <label for="{{ $formId }}-phone">{{ __('messages.contact.phone') }}</label>
            <input type="tel" id="{{ $formId }}-phone" name="phone" value="{{ old('phone') }}" required
                   autocomplete="tel" inputmode="tel" placeholder="{{ __('messages.contact.phone_hint') }}" dir="ltr"
                   style="text-align: {{ $cfIsRtl ? 'right' : 'left' }};">
            @error('phone')
                <div class="ik-cf-error">{{ $message }}</div>
            @enderror
        </div>

        <div class="{{ $cfCompact ? '' : 'ik-cf-row' }}">
            <div class="ik-cf-group @error('grade') has-error @enderror">
                <label for="{{ $formId }}-grade">{{ __('messages.contact.grade') }}</label>
                <select id="{{ $formId }}-grade" name="grade" required>
                    <option value="">{{ __('messages.contact.grade_placeholder') }}</option>
                    @foreach($cfGrades as $value => $labels)
                        <option value="{{ $value }}" @selected($cfGradeValue === $value)>{{ $labels[$cfLocale] ?? $labels['ar'] }}</option>
                    @endforeach
                </select>
                @error('grade')
                    <div class="ik-cf-error">{{ $message }}</div>
                @enderror
            </div>

            @if($cfCompact && !$showSubjectSelect)
                @if($cfSubjectValue)
                    <input type="hidden" name="subject" value="{{ $cfSubjectValue }}">
                @endif
            @else
                <div class="ik-cf-group">
                    <label for="{{ $formId }}-subject">{{ __('messages.contact.subject') }} <small>({{ __('messages.contact.optional') }})</small></label>
                    <select id="{{ $formId }}-subject" name="subject">
                        <option value="">{{ __('messages.contact.subject_placeholder') }}</option>
                        @foreach($cfSubjects as $value => $labels)
                            <option value="{{ $value }}" @selected($cfSubjectValue === $value)>{{ $labels[$cfLocale] ?? $labels['ar'] }}</option>
                        @endforeach
                    </select>
                    @error('subject')
                        <div class="ik-cf-error">{{ $message }}</div>
                    @enderror
                </div>
            @endif
        </div>

        @if(!$cfCompact)
            <details class="ik-cf-more" @if(old('message')) open @endif>
                <summary>{{ __('messages.contact.add_note') }}</summary>
                <textarea id="{{ $formId }}-message" name="message" maxlength="1000" placeholder="{{ __('messages.contact.message_placeholder') }}" aria-label="{{ __('messages.contact.message') }}">{{ old('message') }}</textarea>
                @error('message')
                    <div class="ik-cf-error">{{ $message }}</div>
                @enderror
            </details>
        @endif

        {{-- Honeypot: real users never see or fill this field. --}}
        <div class="ik-cf-hp" aria-hidden="true">
            <label for="{{ $formId }}-website">Website</label>
            <input type="text" id="{{ $formId }}-website" name="website" value="" tabindex="-1" autocomplete="off">
        </div>

        <button type="submit" class="ik-cf-submit">{{ __('messages.contact.send') }}</button>
        <p class="ik-cf-or">{{ __('messages.contact.or_whatsapp') }}
            <a href="{{ $cfWaUrl }}" target="_blank" rel="noopener noreferrer"
               data-analytics-event="click_whatsapp" data-analytics-location="{{ $cfLocation }}_whatsapp">{{ __('messages.contact.whatsapp') }}</a>
        </p>
    </form>

    {{-- Thank-you state: shown by JS after a confirmed server success, or server-side after a non-JS submit. --}}
    <div class="ik-cf-thanks" data-ik-thanks role="status" aria-live="polite" @if(!$cfServerSuccess) hidden @endif>
        <div class="ik-cf-check" aria-hidden="true">✓</div>
        <h3>{{ __('messages.contact.thanks_title') }}</h3>
        <p>{{ __('messages.contact.thanks_body') }}</p>
        <a class="ik-cf-wa" href="{{ $cfWaUrl }}" target="_blank" rel="noopener noreferrer"
           data-analytics-event="click_whatsapp" data-analytics-location="{{ $cfLocation }}_thanks">{{ __('messages.contact.thanks_whatsapp') }}</a>
    </div>

    @if($cfServerSuccess)
        <script>
            window.__ikServerSuccess = window.__ikServerSuccess || [];
            window.__ikServerSuccess.push({ location: @json($cfLocation), leadId: @json($cfSavedLeadId) });
        </script>
    @endif
</div>

@once
<script>
(function () {
    function analytics() { return window.InskolaAnalytics || null; }

    function clearMessages(form) {
        form.querySelectorAll('.ik-cf-error').forEach(function (el) { el.remove(); });
        form.querySelectorAll('.has-error').forEach(function (el) { el.classList.remove('has-error'); });
    }

    function showError(form, field, text, html) {
        var el = document.createElement('div');
        el.className = 'ik-cf-error';
        if (html) { el.innerHTML = html; } else { el.textContent = text; }
        var input = field ? form.querySelector('[name="' + field + '"]') : null;
        var group = input ? input.closest('.ik-cf-group') : null;
        if (group) { group.classList.add('has-error'); group.appendChild(el); } else {
            var submit = form.querySelector('.ik-cf-submit');
            submit.insertAdjacentElement('beforebegin', el);
        }
    }

    // Arabic-Indic / Persian digits -> ASCII, so the client check matches the server.
    function asciiDigits(value) {
        return String(value || '')
            .replace(/[\u0660-\u0669]/g, function (d) { return d.charCodeAt(0) - 0x0660; })
            .replace(/[\u06F0-\u06F9]/g, function (d) { return d.charCodeAt(0) - 0x06F0; });
    }

    function phoneLooksValid(value) {
        var v = asciiDigits(value).replace(/[\s\-().]/g, '');
        return /^(?:(?:\+|00)?966|0)?5\d{8}$/.test(v) || /^(?:\+|00)\d{9,15}$/.test(v);
    }

    function showThanks(form) {
        var wrap = form.closest('[data-ik-wrap]');
        var thanks = wrap && wrap.querySelector('[data-ik-thanks]');
        form.hidden = true;
        if (thanks) {
            thanks.hidden = false;
            try { thanks.scrollIntoView({ behavior: 'smooth', block: 'center' }); } catch (e) { thanks.scrollIntoView(); }
        }
    }

    // A lead counts only when the server returned the id of the stored row.
    function isSavedLead(id) {
        if (typeof id === 'number') return id > 0;
        return typeof id === 'string' && /^[1-9]\d*$/.test(id);
    }

    function reportSuccess(location, subject, grade) {
        var a = analytics();
        if (!a) return;
        a.bookingSubmit(location, { subject: subject || undefined, grade: grade || undefined });
    }

    function bind(form) {
        if (form.dataset.ikBound) return;
        form.dataset.ikBound = '1';

        if (typeof window.fetch !== 'function' || typeof window.FormData !== 'function') {
            return; // very old browser: fall back to a normal POST (server redirects back with a thank-you)
        }

        form.addEventListener('submit', function (e) {
            e.preventDefault();
            if (form.dataset.ikBusy) return;

            var button = form.querySelector('.ik-cf-submit');
            var originalText = button.textContent;
            var location = form.dataset.location || 'contact_form';
            var waUrl = form.dataset.waUrl;
            var waLink = waUrl ? ' <a href="' + waUrl + '" target="_blank" rel="noopener noreferrer">WhatsApp</a>' : '';

            clearMessages(form);

            // Quick client-side checks (the server is still the authority).
            var phone = form.elements.phone.value.trim();
            var grade = form.elements.grade.value;
            var invalid = false;
            if (!phone) { showError(form, 'phone', form.dataset.phoneRequiredText); invalid = true; }
            else if (!phoneLooksValid(phone)) { showError(form, 'phone', form.dataset.phoneInvalidText); invalid = true; }
            if (!grade) { showError(form, 'grade', form.dataset.gradeRequiredText); invalid = true; }
            if (invalid) {
                var firstBad = form.querySelector('.has-error input, .has-error select');
                if (firstBad) firstBad.focus();
                return;
            }

            // Attribution: the FIRST landing URL of the visit (full URL incl. UTM / gclid).
            var a = analytics();
            if (a && a.landingUrl && form.elements.source_page) {
                var landing = a.landingUrl();
                if (landing) form.elements.source_page.value = landing.slice(0, 1900);
            }

            form.dataset.ikBusy = '1';
            button.disabled = true;
            button.textContent = form.dataset.sendingText;

            var controller = typeof AbortController === 'function' ? new AbortController() : null;
            var timer = controller ? setTimeout(function () { controller.abort(); }, 25000) : null;

            fetch(form.action, {
                method: 'POST',
                body: new FormData(form),
                credentials: 'same-origin',
                signal: controller ? controller.signal : undefined,
                headers: {
                    'X-Requested-With': 'XMLHttpRequest',
                    'Accept': 'application/json'
                }
            })
            .then(function (response) {
                return response.json().catch(function () { return {}; }).then(function (data) {
                    return { status: response.status, ok: response.ok, data: data || {} };
                });
            })
            .then(function (result) {
                if (result.ok && result.data.success === true) {
                    // Count the lead only when the server confirmed a DB save (lead_id).
                    // Honeypot hits get success:true for the visitor, but no lead_id.
                    if (isSavedLead(result.data.lead_id)) {
                        reportSuccess(location, form.elements.subject && form.elements.subject.value, form.elements.grade.value);
                    }
                    showThanks(form);
                    form.reset();
                    return;
                }
                if (result.status === 422 && result.data.errors) {
                    Object.keys(result.data.errors).forEach(function (field) {
                        showError(form, field, result.data.errors[field][0]);
                    });
                    return;
                }
                var message = (result.status === 429 && result.data.message) ? result.data.message : form.dataset.failedText;
                showError(form, null, message, null);
            })
            .catch(function () {
                showError(form, null, form.dataset.failedText);
            })
            .then(function () {
                if (timer) clearTimeout(timer);
                delete form.dataset.ikBusy;
                button.disabled = false;
                button.textContent = originalText;
            });
        });
    }

    function init() {
        document.querySelectorAll('form[data-ik-contact-form]').forEach(bind);

        // Non-JS fallback path: the server redirected back with a success flash.
        // Count it once, and only if the flash carries the stored lead id.
        var pending = (window.__ikServerSuccess || [])[0];
        if (pending && analytics() && isSavedLead(pending.leadId)) analytics().bookingSubmit(pending.location);
        window.__ikServerSuccess = [];
    }

    if (document.readyState === 'loading') {
        document.addEventListener('DOMContentLoaded', init);
    } else {
        init();
    }
})();
</script>
@endonce
