@php
    $analyticsEnabled = config('analytics.enabled') && filled(config('analytics.ga4_measurement_id'));
    $ga4Id = config('analytics.ga4_measurement_id');
    $adsId = config('analytics.google_ads_id');

    // Context sent with click_whatsapp / click_booking / booking_submit.
    // Views may set $analyticsSubject / $analyticsPageType before including this partial
    // (the seo layout does); otherwise the page is reported as a general page.
    $ctxPage = '/' . ltrim(request()->path(), '/');
    $ctxSubject = $analyticsSubject ?? 'general';
    $ctxPageType = $analyticsPageType ?? (request()->routeIs('home') ? 'home' : (request()->routeIs('blog.*') ? 'blog' : 'other'));
@endphp

@if($analyticsEnabled)
<script async src="https://www.googletagmanager.com/gtag/js?id={{ $ga4Id }}"></script>
<script>
    window.dataLayer = window.dataLayer || [];
    function gtag(){dataLayer.push(arguments);}
    gtag('js', new Date());
    gtag('config', @json($ga4Id), {
        anonymize_ip: true,
        send_page_view: true
    });
    @if(filled($adsId))
    gtag('config', @json($adsId));
    @endif
</script>
@endif

<script>
window.INSKOLA_CONTEXT = @json(['page' => $ctxPage, 'subject' => $ctxSubject, 'page_type' => $ctxPageType]);

/*
 * Events (GA4):
 *   click_whatsapp   {location, page, subject, page_type}   any WhatsApp link
 *   click_booking    {location, page, subject, page_type}   any "book a lesson" button
 *   click_call       {location, page, subject, page_type}   tel: links
 *   booking_submit   {location, page, subject, page_type, grade}  ONLY after the server confirms the lead
 *   generate_lead    same params as booking_submit (GA4 recommended event, for Google Ads import)
 */
window.InskolaAnalytics = (function () {
    var fired = Object.create(null);
    var LANDING_KEY = 'ik_landing_url';

    function canSend() {
        return typeof window.gtag === 'function';
    }

    function context() {
        var c = window.INSKOLA_CONTEXT || {};
        return { page: c.page || location.pathname, subject: c.subject || 'general', page_type: c.page_type || 'other' };
    }

    function track(eventName, params, onceKey) {
        if (!eventName) return;
        if (onceKey) {
            if (fired[onceKey]) return;
            fired[onceKey] = true;
        }

        var payload = {};
        var base = context();
        Object.keys(base).forEach(function (k) { payload[k] = base[k]; });
        Object.keys(params || {}).forEach(function (k) {
            if (params[k] !== undefined && params[k] !== null && params[k] !== '') payload[k] = params[k];
        });
        // Never send personal data (names, phones, messages)
        delete payload.name;
        delete payload.phone;
        delete payload.email;
        delete payload.message;
        delete payload.user_data;

        if (!canSend()) {
            if (window.INSKOLA_ANALYTICS_DEBUG) {
                console.debug('[analytics:queued]', eventName, payload);
            }
            return;
        }

        gtag('event', eventName, payload);
    }

    // ---- Landing URL (full URL incl. UTM / gclid): first landing of the visit, or the latest ad click ----
    function currentUrl() {
        return location.origin + location.pathname + location.search;
    }

    function hasAdParams(url) {
        return /[?&](gclid|gbraid|wbraid|utm_[a-z]+|sccid|fbclid|ttclid|msclkid)=/i.test(url || '');
    }

    function readLanding() {
        try {
            var v = window.sessionStorage.getItem(LANDING_KEY);
            if (v) return v;
        } catch (e) {}
        try {
            var m = document.cookie.match(/(?:^|;\s*)ik_landing=([^;]*)/);
            if (m) return decodeURIComponent(m[1]);
        } catch (e) {}
        return null;
    }

    function writeLanding(url) {
        try { window.sessionStorage.setItem(LANDING_KEY, url); } catch (e) {}
        try {
            document.cookie = 'ik_landing=' + encodeURIComponent(url.slice(0, 1500)) +
                '; path=/; SameSite=Lax' + (location.protocol === 'https:' ? '; Secure' : '');
        } catch (e) {}
    }

    (function rememberLanding() {
        var stored = readLanding();
        var now = currentUrl();
        // Keep the first landing of the visit; a landing that carries campaign params
        // (a new ad click) always replaces it, plain internal navigation never does.
        if (!stored || hasAdParams(now)) {
            writeLanding(now);
        }
    })();

    function landingUrl() {
        return readLanding() || currentUrl();
    }

    // ---- Click tracking: explicit data-analytics-* attributes, plus automatic fallbacks ----
    function bindClicks() {
        document.addEventListener('click', function (event) {
            if (!event.target || !event.target.closest) return;

            var target = event.target.closest('[data-analytics-event]');
            var eventName = null;
            var params = {};
            var onceKey = null;

            if (target) {
                eventName = target.getAttribute('data-analytics-event');
                onceKey = target.getAttribute('data-analytics-once') || null;
                try {
                    var raw = target.getAttribute('data-analytics-params');
                    if (raw) params = JSON.parse(raw);
                } catch (e) {}
                if (!params.location) {
                    params.location = target.getAttribute('data-analytics-location') || 'unknown';
                }
                var subj = target.getAttribute('data-analytics-subject');
                if (subj) params.subject = subj;
            } else {
                // Any other WhatsApp / call / booking link still counts (blog, legal, future pages).
                var link = event.target.closest('a[href]');
                if (!link) return;
                var href = link.getAttribute('href') || '';
                if (/^https?:\/\/(wa\.me|api\.whatsapp\.com|chat\.whatsapp\.com)\//i.test(href)) {
                    eventName = 'click_whatsapp';
                } else if (/^tel:/i.test(href)) {
                    eventName = 'click_call';
                } else if (/#(contact|booking)$/.test(href)) {
                    eventName = 'click_booking';
                }
                if (!eventName) return;
                params.location = link.getAttribute('data-analytics-location') || 'auto';
            }

            track(eventName, params, onceKey ? (eventName + ':' + onceKey) : null);
        }, { passive: true });
    }

    if (document.readyState === 'loading') {
        document.addEventListener('DOMContentLoaded', bindClicks);
    } else {
        bindClicks();
    }

    return {
        track: track,
        landingUrl: landingUrl,
        clickWhatsapp: function (location) {
            track('click_whatsapp', { location: location || 'unknown' });
        },
        clickBooking: function (location) {
            track('click_booking', { location: location || 'unknown' });
        },
        // Call only after the server confirmed the lead (HTTP 2xx + success:true).
        bookingSubmit: function (location, extra) {
            var params = { location: location || 'contact_form' };
            Object.keys(extra || {}).forEach(function (k) { params[k] = extra[k]; });
            track('booking_submit', params, 'booking_submit:' + params.location);
            track('generate_lead', params, 'generate_lead:' + params.location);
        },
        signUp: function (method) {
            track('sign_up', { method: method || 'website' }, 'sign_up');
        },
        purchase: function (payload) {
            // Call only after confirmed successful payment (no PII).
            track('purchase', payload || {}, payload && payload.transaction_id
                ? ('purchase:' + payload.transaction_id)
                : null);
        }
    };
})();
</script>
