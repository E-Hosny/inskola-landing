{{--
    Shared contact / booking form.

    Usage:
      <x-contact-form />
      <x-contact-form selected-subject="math" selected-grade="elementary-4" source="/tutoring/math" />

    Props:
      selectedSubject  stable subject key from config('contact.subjects') (optional)
      selectedGrade    stable grade key from config('contact.grades') (optional)
      source           value stored as source_page (defaults to the current request path)
      formId           DOM id of the <form> (default: contact-form); input ids are prefixed with it
--}}
@props([
    'selectedSubject' => null,
    'selectedGrade' => null,
    'source' => null,
    'formId' => 'contact-form',
])

@php
    $cfLocale = app()->getLocale();
    $cfIsRtl = $cfLocale === 'ar';
    $cfGrades = config('contact.grades', []);
    $cfSubjects = config('contact.subjects', []);
    $cfSource = $source ?: ('/' . ltrim(request()->path(), '/'));
    $cfSource = \Illuminate\Support\Str::limit($cfSource, 250, '');
    $cfGradeValue = old('grade', $selectedGrade);
    $cfSubjectValue = old('subject', $selectedSubject);
@endphp

@once
<style>
    .ik-cf { padding: 1.5rem; border: 1px solid rgba(20, 48, 42, 0.1); background: linear-gradient(180deg, #ffffff 0%, #f7fbfa 100%); border-radius: 18px; text-align: start; }
    .ik-cf *, .ik-cf *::before, .ik-cf *::after { box-sizing: border-box; }
    .ik-cf-note { font-size: 0.92rem; font-weight: 700; color: var(--brand-dark, var(--primary-dark, #149479)); margin-bottom: 1rem; }
    .ik-cf-group { margin-bottom: 0.95rem; }
    .ik-cf-group label { display: block; margin-bottom: 0.35rem; font-weight: 700; font-size: 0.9rem; color: var(--ink, var(--text-dark, #2c3e50)); }
    .ik-cf-group input[type="text"],
    .ik-cf-group input[type="tel"],
    .ik-cf-group select,
    .ik-cf-group textarea {
        width: 100%; padding: 0.85rem 1rem; border: 1.5px solid #d7e4e0; border-radius: 12px;
        background: #fff; color: var(--ink, var(--text-dark, #2c3e50)); font: inherit; font-size: 1rem;
        transition: border-color 0.2s ease, box-shadow 0.2s ease;
    }
    .ik-cf-group input:focus,
    .ik-cf-group select:focus,
    .ik-cf-group textarea:focus { outline: none; border-color: var(--brand, var(--primary-color, #18b596)); box-shadow: 0 0 0 3px rgba(24, 181, 150, 0.12); }
    .ik-cf-group textarea { min-height: 96px; resize: vertical; }
    .ik-cf-row { display: grid; grid-template-columns: 1fr 1fr; gap: 0.95rem; }
    .ik-cf-hp { position: absolute !important; left: -10000px !important; top: auto !important; width: 1px !important; height: 1px !important; overflow: hidden !important; opacity: 0; }
    .ik-cf-submit {
        display: inline-flex; align-items: center; justify-content: center; width: 100%; min-height: 48px;
        padding: 0.75rem 1.35rem; border: 0; border-radius: 999px; cursor: pointer; font: inherit; font-weight: 700; font-size: 0.95rem; color: #fff;
        background: linear-gradient(135deg, #18b596 0%, #0f7669 100%); box-shadow: 0 12px 28px rgba(24, 181, 150, 0.28);
    }
    .ik-cf-submit:disabled { opacity: 0.7; cursor: wait; }
    .ik-cf-error { margin-top: 0.35rem; color: #b42318; font-size: 0.85rem; font-weight: 600; }
    .ik-cf-success { margin-top: 1rem; padding: 0.95rem 1rem; border-radius: 12px; background: #ecfdf3; color: #067647; font-weight: 700; border: 1px solid #abefc6; }
    @media (max-width: 640px) { .ik-cf { padding: 1.15rem; } .ik-cf-row { grid-template-columns: 1fr; } }
</style>
@endonce

<div class="ik-cf-wrap">
    <form id="{{ $formId }}"
          class="ik-cf"
          action="{{ route('contact.store') }}"
          method="POST"
          novalidate
          data-ik-contact-form
          data-sending-text="{{ __('messages.contact.sending') }}"
          data-failed-text="{{ __('messages.contact.send_failed') }}"
          data-success-text="{{ __('messages.contact.success') }}">
        @csrf
        <p class="ik-cf-note">{{ __('messages.contact.or_form') }}</p>

        <input type="hidden" name="source_page" value="{{ $cfSource }}">

        <div class="ik-cf-group">
            <label for="{{ $formId }}-name">{{ __('messages.contact.name') }}</label>
            <input type="text" id="{{ $formId }}-name" name="name" value="{{ old('name') }}" autocomplete="name" maxlength="255">
            @error('name')
                <div class="ik-cf-error">{{ $message }}</div>
            @enderror
        </div>

        <div class="ik-cf-group">
            <label for="{{ $formId }}-phone">{{ __('messages.contact.phone') }}</label>
            <input type="tel" id="{{ $formId }}-phone" name="phone" value="{{ old('phone') }}" required
                   autocomplete="tel" inputmode="tel" placeholder="{{ __('messages.contact.phone_hint') }}" dir="ltr"
                   style="text-align: {{ $cfIsRtl ? 'right' : 'left' }};">
            @error('phone')
                <div class="ik-cf-error">{{ $message }}</div>
            @enderror
        </div>

        <div class="ik-cf-row">
            <div class="ik-cf-group">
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

            <div class="ik-cf-group">
                <label for="{{ $formId }}-subject">{{ __('messages.contact.subject') }}</label>
                <select id="{{ $formId }}-subject" name="subject" required>
                    <option value="">{{ __('messages.contact.subject_placeholder') }}</option>
                    @foreach($cfSubjects as $value => $labels)
                        <option value="{{ $value }}" @selected($cfSubjectValue === $value)>{{ $labels[$cfLocale] ?? $labels['ar'] }}</option>
                    @endforeach
                </select>
                @error('subject')
                    <div class="ik-cf-error">{{ $message }}</div>
                @enderror
            </div>
        </div>

        <div class="ik-cf-group">
            <label for="{{ $formId }}-message">{{ __('messages.contact.message') }}</label>
            <textarea id="{{ $formId }}-message" name="message" maxlength="1000" placeholder="{{ __('messages.contact.message_placeholder') }}">{{ old('message') }}</textarea>
            @error('message')
                <div class="ik-cf-error">{{ $message }}</div>
            @enderror
        </div>

        {{-- Honeypot: real users never see or fill this field. --}}
        <div class="ik-cf-hp" aria-hidden="true">
            <label for="{{ $formId }}-website">Website</label>
            <input type="text" id="{{ $formId }}-website" name="website" value="" tabindex="-1" autocomplete="off">
        </div>

        <button type="submit" class="ik-cf-submit">{{ __('messages.contact.send') }}</button>
    </form>

    @if(session('success'))
        <div class="ik-cf-success">{{ session('success') }}</div>
    @endif
</div>

@once
<script>
(function () {
    function clearMessages(form) {
        form.querySelectorAll('.ik-cf-error').forEach(function (el) { el.remove(); });
        var wrap = form.closest('.ik-cf-wrap');
        if (wrap) wrap.querySelectorAll('.ik-cf-success').forEach(function (el) { el.remove(); });
    }

    function showError(container, text) {
        var el = document.createElement('div');
        el.className = 'ik-cf-error';
        el.textContent = text;
        container.appendChild(el);
    }

    function bind(form) {
        if (form.dataset.ikBound) return;
        form.dataset.ikBound = '1';

        form.addEventListener('submit', function (e) {
            e.preventDefault();

            var button = form.querySelector('.ik-cf-submit');
            var originalText = button.textContent;
            var failedText = form.dataset.failedText;

            button.disabled = true;
            button.textContent = form.dataset.sendingText;
            clearMessages(form);

            fetch(form.action, {
                method: 'POST',
                body: new FormData(form),
                headers: {
                    'X-Requested-With': 'XMLHttpRequest',
                    'Accept': 'application/json'
                }
            })
            .then(function (response) {
                return response.json().catch(function () { return {}; }).then(function (data) {
                    if (response.ok) return data;
                    if (response.status === 422 && data.errors) {
                        Object.keys(data.errors).forEach(function (field) {
                            var input = form.querySelector('[name="' + field + '"]');
                            showError(input ? input.parentElement : form, data.errors[field][0]);
                        });
                        throw new Error('validation');
                    }
                    var err = new Error('request');
                    err.serverMessage = (response.status === 429 && data && data.message) ? data.message : null;
                    throw err;
                });
            })
            .then(function (data) {
                if (window.InskolaAnalytics) {
                    window.InskolaAnalytics.bookingSubmit('contact_form');
                }
                var success = document.createElement('div');
                success.className = 'ik-cf-success';
                success.textContent = (data && data.message) ? data.message : form.dataset.successText;
                form.insertAdjacentElement('afterend', success);
                success.scrollIntoView({ behavior: 'smooth', block: 'nearest' });
                form.reset();
            })
            .catch(function (error) {
                if (error.message === 'validation') return;
                showError(form, error.serverMessage || failedText);
            })
            .then(function () {
                button.disabled = false;
                button.textContent = originalText;
            });
        });
    }

    function init() {
        document.querySelectorAll('form[data-ik-contact-form]').forEach(bind);
    }

    if (document.readyState === 'loading') {
        document.addEventListener('DOMContentLoaded', init);
    } else {
        init();
    }
})();
</script>
@endonce
