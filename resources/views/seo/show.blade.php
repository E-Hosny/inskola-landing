@extends('layouts.seo')

@section('seo')
    @php
        $seoTitle = $content['title'];
        $seoDescription = $content['meta_description'];
        $seoKeywords = $content['keywords'];
        $seoCanonical = isset($page['canonical_route']) ? route($page['canonical_route']) : route('seo.show', $slug);
        $seoType = 'website';
        $seoImage = asset(config('seo.og_image'));
        $price = __('messages.pricing.amount');
        $currency = $locale === 'ar' ? 'SAR' : 'SAR';
        $whatsappText = $content['whatsapp_text'];
        // Context for GA4 click_* / booking_submit events (read by partials.analytics).
        $analyticsSubject = $page['subject'] ?? 'general';
        $analyticsPageType = 'tutoring_' . ($page['type'] ?? 'page');
        $seoJsonLd = [
            [
                '@context' => 'https://schema.org',
                '@type' => 'Service',
                'name' => $content['h1'],
                'description' => $seoDescription,
                'provider' => [
                    '@type' => 'EducationalOrganization',
                    'name' => config('seo.organization.name'),
                    'url' => route('home'),
                    'telephone' => config('seo.phone'),
                ],
                'areaServed' => [
                    '@type' => 'Country',
                    'name' => 'Saudi Arabia',
                ],
                'offers' => [
                    '@type' => 'Offer',
                    'price' => $price,
                    'priceCurrency' => $currency,
                    'availability' => 'https://schema.org/InStock',
                    'url' => $seoCanonical,
                ],
            ],
            [
                '@context' => 'https://schema.org',
                '@type' => 'BreadcrumbList',
                'itemListElement' => [
                    [
                        '@type' => 'ListItem',
                        'position' => 1,
                        'name' => __('messages.nav.home'),
                        'item' => route('home'),
                    ],
                    [
                        '@type' => 'ListItem',
                        'position' => 2,
                        'name' => $content['nav_label'],
                        'item' => $seoCanonical,
                    ],
                ],
            ],
        ];
        // FAQPage schema for the visible FAQ (only pages that define content.faq, e.g. /tutoring/math).
        if (!empty($content['faq']['items'])) {
            $seoJsonLd[] = [
                '@context' => 'https://schema.org',
                '@type' => 'FAQPage',
                'mainEntity' => array_map(fn ($item) => [
                    '@type' => 'Question',
                    'name' => $item['question'],
                    'acceptedAnswer' => [
                        '@type' => 'Answer',
                        'text' => $item['answer'],
                    ],
                ], array_values($content['faq']['items'])),
            ];
        }
    @endphp
    @include('partials.seo', [
        'locale' => $locale,
        'seoTitle' => $seoTitle,
        'seoDescription' => $seoDescription,
        'seoKeywords' => $seoKeywords,
        'seoCanonical' => $seoCanonical,
        'seoType' => $seoType,
        'seoImage' => $seoImage,
        'seoJsonLd' => $seoJsonLd,
    ])
@endsection

@section('content')
    @php
        $waUrl = 'https://wa.me/' . config('seo.whatsapp') . '?text=' . rawurlencode($content['whatsapp_text']);
        $isRTL = $locale === 'ar';
    @endphp

    <nav class="breadcrumb" aria-label="breadcrumb">
        <a href="{{ route('home') }}">{{ __('messages.nav.home') }}</a>
        <span>/</span>
        <span>{{ $content['nav_label'] }}</span>
    </nav>

    @php
        $stages = $page['stages'] ?? [];
        $stage = count($stages) === 1 ? $stages[0] : null;
        $stageLabels = [
            'elementary' => $isRTL ? 'المرحلة الابتدائية' : 'Elementary stage',
            'intermediate' => $isRTL ? 'المرحلة المتوسطة' : 'Intermediate stage',
            'secondary' => $isRTL ? 'المرحلة الثانوية' : 'Secondary stage',
        ];
        $stageText = $stage ? ($stageLabels[$stage] ?? '') : __('messages.trust.stages');
    @endphp

    <section class="hero-block">
        <h1>{{ $content['h1'] }}</h1>
        <p class="intro">{{ $content['intro'] }}</p>
        <p class="price-row">
            <strong>{{ __('messages.pricing.amount') }} {{ __('messages.pricing.currency') }}</strong>
            <span>{{ __('messages.pricing.unit') }}</span>
            <em>{{ $stageText }}</em>
        </p>
        <div class="cta-row">
            <a href="{{ $waUrl }}"
               class="btn btn-whatsapp"
               target="_blank"
               rel="noopener noreferrer"
               data-analytics-event="click_whatsapp"
               data-analytics-location="seo_hero_{{ $slug }}">
                {{ $isRTL ? 'احجز عبر واتساب' : 'Book on WhatsApp' }}
            </a>
            <a href="#contact"
               class="btn btn-primary"
               data-analytics-event="click_booking"
               data-analytics-location="seo_hero_{{ $slug }}">
                {{ $content['cta'] }}
            </a>
        </div>
        @if(!empty($page['hero_trial_note']))
            <p class="hero-trial-note">{{ $isRTL ? 'الحصة الأولى تجريبية مجانية' : 'The first lesson is a free trial' }}</p>
        @endif
    </section>

    <section id="contact" class="contact-section" style="margin-bottom:2rem;scroll-margin-top:90px;">
        <h2 style="font-size:1.3rem;color:var(--primary-dark);margin-bottom:0.3rem;">{{ $content['cta'] }}</h2>
        <p style="color:var(--text-light);margin-bottom:0.9rem;">{{ __('messages.contact.subtitle') }}</p>
        <x-contact-form
            variant="compact"
            :selected-subject="$page['subject'] ?? null"
            :stage="$stage"
            :source="$page['form_page'] ?? ('/tutoring/' . $slug)"
            :show-subject-select="!empty($page['show_subject_select'])"
            :location="'seo_form_' . $slug" />
    </section>

    @foreach($content['body'] as $block)
        <section class="content-section">
            <h2>{{ $block['heading'] }}</h2>
            @if($block['text'] !== '')
                <p>{{ $block['text'] }}</p>
            @endif
            @if(!empty($block['steps']))
                <ol style="padding-inline-start:1.5rem;">
                    @foreach($block['steps'] as $step)
                        <li>{{ $step }}</li>
                    @endforeach
                </ol>
            @endif
            @if(!empty($block['links']))
                <div class="related-grid" style="margin-top:0.9rem;">
                    @foreach($block['links'] as $link)
                        <a href="{{ route('seo.show', $link['slug']) }}">{{ $link['label'] }}</a>
                    @endforeach
                </div>
            @endif
        </section>
    @endforeach

    <ul class="bullets">
        @foreach($content['bullets'] as $bullet)
            <li>{{ $bullet }}</li>
        @endforeach
    </ul>

    @if(!empty($content['stage_breakdown']['items']))
        <section class="content-section stage-breakdown">
            <h2>{{ $content['stage_breakdown']['heading'] }}</h2>
            <ul class="stage-list">
                @foreach($content['stage_breakdown']['items'] as $item)
                    <li>
                        <strong>{{ $item['label'] }}</strong>
                        {{ $item['text'] }}
                        @if(!empty($item['link_slug']))
                            <a href="{{ route('seo.show', $item['link_slug']) }}">{{ $item['link_label'] }}</a>
                        @endif
                    </li>
                @endforeach
            </ul>
        </section>
    @endif

    @if(!empty($content['faq']['items']))
        <section class="content-section seo-faq" id="faq">
            <h2>{{ $content['faq']['heading'] }}</h2>
            <div class="seo-faq-list">
                @foreach($content['faq']['items'] as $item)
                    <details class="seo-faq-item">
                        <summary>{{ $item['question'] }}</summary>
                        <p>{{ $item['answer'] }}</p>
                    </details>
                @endforeach
            </div>
        </section>
    @endif

    <div class="price-note">
        <p>
            @if($isRTL)
                سعر الحصة الواحدة: <strong>{{ __('messages.pricing.amount') }} {{ __('messages.pricing.currency') }}</strong>
            @else
                Lesson price: <strong>{{ __('messages.pricing.amount') }} {{ __('messages.pricing.currency') }}</strong>
            @endif
        </p>
        <p style="opacity:0.95;margin-top:0.35rem;">{{ $content['pricing_note'] ?? __('messages.pricing.note') }}</p>
    </div>

    @if(!empty($related))
        <section class="related">
            <h2>{{ $isRTL ? 'صفحات ذات صلة' : 'Related pages' }}</h2>
            <div class="related-grid">
                @foreach($related as $item)
                    <a href="{{ route('seo.show', $item['slug']) }}">{{ $item['label'] }}</a>
                @endforeach
            </div>
        </section>
    @endif

    @if(!empty($content['read_also']['blog_slug']))
        <p class="read-also">
            <strong>{{ $isRTL ? 'اقرأ أيضًا:' : 'Read also:' }}</strong>
            <a href="{{ route('blog.show', $content['read_also']['blog_slug']) }}">{{ $content['read_also']['label'] }}</a>
        </p>
    @endif

    <div class="bottom-cta">
        <p>{{ $isRTL ? 'جاهز تبدأ؟ احجز حصة مباشرة خلال دقائق.' : 'Ready to start? Book a live lesson in minutes.' }}</p>
        <div class="cta-row" style="justify-content:center;">
            <a href="#contact"
               class="btn btn-primary"
               data-analytics-event="click_booking"
               data-analytics-location="seo_bottom_{{ $slug }}">
                {{ $content['cta'] }}
            </a>
            <a href="{{ $waUrl }}"
               class="btn btn-secondary"
               target="_blank"
               rel="noopener noreferrer"
               data-analytics-event="click_whatsapp"
               data-analytics-location="seo_bottom_{{ $slug }}">
                {{ $isRTL ? 'واتساب' : 'WhatsApp' }}
            </a>
        </div>
    </div>

@endsection

@section('has_contact_form', '1')
