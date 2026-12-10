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

<script>
/* ik-snap-source:start */
/*
 * Snapchat ads source tag (SNAP1).
 * A landing URL with utm_source=snapchat (any case) stores ik_src=snapchat in sessionStorage.
 * While that is stored (same tab session, any page), every WhatsApp link's prefilled text
 * ends with " (SNAP1)". Visitors without the source are left untouched.
 */
(function () {
    var SRC_KEY = 'ik_src';
    var TAG_SUFFIX = ' (SNAP1)';
    var memorySrc = null;

    function landingIsSnap() {
        try {
            var found = false;
            new URLSearchParams(window.location.search || '').forEach(function (value, key) {
                if (key.toLowerCase() === 'utm_source' && String(value).trim().toLowerCase() === 'snapchat') found = true;
            });
            return found;
        } catch (e) {
            return /[?&]utm_source=snapchat(?:[&#]|$)/i.test(window.location.search || '');
        }
    }

    function readSrc() {
        try {
            var v = window.sessionStorage.getItem(SRC_KEY);
            if (v) return v;
        } catch (e) {}
        return memorySrc;
    }

    if (landingIsSnap()) {
        memorySrc = 'snapchat';
        try { window.sessionStorage.setItem(SRC_KEY, 'snapchat'); } catch (e) {}
    }

    function isSnap() {
        return String(readSrc() || '').toLowerCase() === 'snapchat';
    }

    // Same output as PHP rawurlencode(): encodeURIComponent plus ! ' ( ) *
    function rawurlencode(str) {
        return encodeURIComponent(str).replace(/[!'()*]/g, function (c) {
            return '%' + c.charCodeAt(0).toString(16).toUpperCase();
        });
    }

    function safeDecode(raw) {
        try {
            return decodeURIComponent(String(raw).replace(/\+/g, '%20'));
        } catch (e) {
            return null;
        }
    }

    function isWhatsAppUrl(url) {
        return /^https?:\/\/(?:www\.)?(?:wa\.me|(?:api\.)?whatsapp\.com)\//i.test(url || '');
    }

    function tagWhatsAppUrl(url) {
        if (!isWhatsAppUrl(url)) return url;

        var hash = '';
        var hashIndex = url.indexOf('#');
        if (hashIndex !== -1) {
            hash = url.slice(hashIndex);
            url = url.slice(0, hashIndex);
        }

        var qIndex = url.indexOf('?');
        var base = qIndex === -1 ? url : url.slice(0, qIndex);
        var query = qIndex === -1 ? '' : url.slice(qIndex + 1);
        var parts = query === '' ? [] : query.split('&');
        var found = false;

        for (var i = 0; i < parts.length; i++) {
            var eq = parts[i].indexOf('=');
            var rawKey = eq === -1 ? parts[i] : parts[i].slice(0, eq);
            if (safeDecode(rawKey) !== 'text') continue;
            found = true;

            var decoded = safeDecode(eq === -1 ? '' : parts[i].slice(eq + 1));
            if (decoded === null) break; // malformed encoding: leave as is
            if (/\(SNAP1\)\s*$/.test(decoded)) break; // never tag twice
            var tagged = decoded === '' ? '(SNAP1)' : decoded + TAG_SUFFIX;
            parts[i] = rawKey + '=' + rawurlencode(tagged);
            break;
        }

        if (!found) {
            parts.push('text=' + rawurlencode('(SNAP1)'));
        }

        return base + '?' + parts.join('&') + hash;
    }

    function tagElement(el) {
        if (!el || el.nodeType !== 1 || !el.hasAttribute) return;
        var names = ['href', 'data-wa-url'];
        for (var i = 0; i < names.length; i++) {
            if (!el.hasAttribute(names[i])) continue;
            var current = el.getAttribute(names[i]);
            var next = tagWhatsAppUrl(current);
            if (next !== current) el.setAttribute(names[i], next);
        }
    }

    function scan(root) {
        if (!root) return;
        tagElement(root);
        if (!root.querySelectorAll) return;
        var nodes = root.querySelectorAll('a[href*="wa.me"], a[href*="whatsapp.com"], [data-wa-url]');
        for (var i = 0; i < nodes.length; i++) tagElement(nodes[i]);
    }

    function apply() {
        if (isSnap()) scan(document);
    }

    if (isSnap()) {
        if (typeof MutationObserver === 'function' && document.documentElement) {
            new MutationObserver(function (mutations) {
                if (!isSnap()) return;
                for (var i = 0; i < mutations.length; i++) {
                    var m = mutations[i];
                    if (m.type === 'attributes') {
                        tagElement(m.target);
                    } else {
                        for (var j = 0; j < m.addedNodes.length; j++) scan(m.addedNodes[j]);
                    }
                }
            }).observe(document.documentElement, {
                childList: true,
                subtree: true,
                attributes: true,
                attributeFilter: ['href', 'data-wa-url']
            });
        }

        // Last-resort safety net: tag the clicked link before the browser follows it.
        document.addEventListener('click', function (event) {
            if (!isSnap() || !event.target || !event.target.closest) return;
            tagElement(event.target.closest('a[href], [data-wa-url]'));
        }, true);

        if (document.readyState === 'loading') {
            document.addEventListener('DOMContentLoaded', apply);
        } else {
            apply();
        }
    }

    window.InskolaSnapSource = {
        isSnap: isSnap,
        tagWhatsAppUrl: tagWhatsAppUrl,
        apply: apply
    };
})();
/* ik-snap-source:end */
</script>