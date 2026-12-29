<?php

namespace Tests\Feature;

use DOMDocument;
use DOMXPath;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Mail;
use Tests\TestCase;

class PlatformPageTest extends TestCase
{
    use RefreshDatabase;

    private const TITLE = 'منصة تعليمية أونلاين لطلاب السعودية | حصص خصوصية مباشرة | إنسكولا';
    private const META = 'إنسكولا منصة تعليمية أونلاين لطلاب المنهج السعودي: حصص خصوصية مباشرة لكل المواد للابتدائي والمتوسط والثانوي، 35 ريال للحصة، وحصة تجريبية مجانية.';
    private const H1 = 'إنسكولا — منصة تعليمية أونلاين للمنهج السعودي';

    private function xpath(string $html): DOMXPath
    {
        $doc = new DOMDocument();
        $previous = libxml_use_internal_errors(true);
        $doc->loadHTML('<?xml encoding="UTF-8">'.$html);
        libxml_clear_errors();
        libxml_use_internal_errors($previous);

        return new DOMXPath($doc);
    }

    private function schemas(DOMXPath $x): array
    {
        $schemas = [];
        foreach ($x->query('//script[@type="application/ld+json"]') as $node) {
            $data = json_decode($node->textContent, true, 512, JSON_THROW_ON_ERROR);
            $schemas[$data['@type']][] = $data;
        }

        return $schemas;
    }

    public function test_platform_page_has_the_arabic_title_meta_h1_and_canonical(): void
    {
        $response = $this->get('https://inskola.net/platform')->assertOk();
        $html = $response->getContent();
        $x = $this->xpath($html);

        $this->assertSame('ar', $x->query('//html')->item(0)->getAttribute('lang'));
        $this->assertSame(self::TITLE, $x->query('//title')->item(0)->textContent);
        $this->assertSame(self::META, $x->query('//meta[@name="description"]')->item(0)->getAttribute('content'));
        $this->assertSame(1, $x->query('//h1')->count());
        $this->assertSame(self::H1, trim($x->query('//h1')->item(0)->textContent));
        $this->assertSame('https://inskola.net/platform', $x->query('//link[@rel="canonical"]')->item(0)->getAttribute('href'));

        $content = config('platform_page.ar');
        $this->assertSame($content['keywords'], $x->query('//meta[@name="keywords"]')->item(0)->getAttribute('content'));
        $response->assertSee($content['intro']);
        $response->assertSee($content['cta']);
        foreach ($content['body'] as $block) {
            $response->assertSee('<h2>'.$block['heading'].'</h2>', false);
            if ($block['text'] !== '') {
                $response->assertSee($block['text']);
            }
        }
        foreach ($content['bullets'] as $bullet) {
            $response->assertSee($bullet);
        }
        $this->assertSame(3, $x->query('//section[contains(@class,"content-section")]/ol/li')->count());
        $response->assertSee('أسئلة شائعة عن منصة إنسكولا');
    }

    public function test_platform_faq_schema_matches_visible_questions_and_answers(): void
    {
        foreach (['ar', 'en'] as $locale) {
            $this->get('/language/'.$locale);
            $x = $this->xpath($this->get('https://inskola.net/platform')->assertOk()->getContent());
            $schemas = $this->schemas($x);

            $this->assertCount(1, $schemas['FAQPage'] ?? []);
            $entities = $schemas['FAQPage'][0]['mainEntity'];
            $details = $x->query('//*[@id="faq"]//details');
            $this->assertCount(6, $entities);
            $this->assertSame(6, $details->count());

            foreach ($entities as $i => $entity) {
                $expected = config('platform_page.'.$locale.'.faq.items.'.$i);
                $this->assertSame('Question', $entity['@type']);
                $this->assertSame($expected['question'], $entity['name']);
                $this->assertSame($expected['answer'], $entity['acceptedAnswer']['text']);
                $this->assertSame(trim($x->query('.//summary', $details->item($i))->item(0)->textContent), $entity['name']);
                $this->assertSame(trim($x->query('.//p', $details->item($i))->item(0)->textContent), $entity['acceptedAnswer']['text']);
            }

            $this->assertSame('https://inskola.net/platform', $schemas['BreadcrumbList'][0]['itemListElement'][1]['item']);
            $this->assertSame('EducationalOrganization', $schemas['Service'][0]['provider']['@type']);
            $this->assertSame('35', (string) $schemas['Service'][0]['offers']['price']);
            $this->assertSame('SAR', $schemas['Service'][0]['offers']['priceCurrency']);
        }
    }

    public function test_platform_shows_35_and_never_40_in_both_languages(): void
    {
        foreach (['ar', 'en'] as $locale) {
            $this->get('/language/'.$locale);
            $html = $this->get('/platform')->assertOk()->getContent();
            $x = $this->xpath($html);
            $unit = $locale === 'ar' ? 'ريال' : 'SAR';

            $this->assertMatchesRegularExpression('/35\s*'.$unit.'/u', $html);
            $this->assertStringContainsString('35', $x->query('//meta[@name="description"]')->item(0)->getAttribute('content'));

            $visible = '';
            foreach ($x->query('//body//text()[not(ancestor::script) and not(ancestor::style)]') as $node) {
                $visible .= $node->textContent."\n";
            }
            $metadata = $x->query('//title')->item(0)->textContent;
            foreach ($x->query('//head/meta[@content]') as $meta) {
                $metadata .= "\n".$meta->getAttribute('content');
            }
            $schema = '';
            foreach ($x->query('//script[@type="application/ld+json"]') as $node) {
                $schema .= $node->textContent;
            }
            $whatsapp = '';
            foreach ($x->query('//a[contains(@href,"wa.me/")]') as $a) {
                $whatsapp .= rawurldecode($a->getAttribute('href'));
            }

            $checked = $visible.$metadata.$schema.$whatsapp;
            $this->assertDoesNotMatchRegularExpression('/40|٤٠|۴۰|أربعين|أربعون|forty/iu', $checked, $locale);
            $this->assertStringNotContainsString('{price}', $html);
        }
    }

    public function test_platform_price_is_read_from_configuration(): void
    {
        $raw = (string) file_get_contents(config_path('platform_page.php'));
        $this->assertStringContainsString('{price}', $raw);
        $this->assertDoesNotMatchRegularExpression('/(?<!\d)(35|40|٣٥|٤٠)(?!\d)/u', $raw);
        $this->assertStringNotContainsString('أربعين', $raw);

        config(['inskola.session_price' => 42, 'platform_page' => require config_path('platform_page.php')]);
        $method = new \ReflectionMethod(\App\Providers\AppServiceProvider::class, 'expandSessionPricePlaceholders');
        $method->invoke($this->app->getProvider(\App\Providers\AppServiceProvider::class));

        $this->get('/platform')
            ->assertOk()
            ->assertSee('42 ريال للحصة')
            ->assertDontSee('35 ريال للحصة');
    }

    public function test_platform_contains_no_forbidden_words(): void
    {
        foreach (['ar', 'en'] as $locale) {
            $this->get('/language/'.$locale);
            $html = rawurldecode($this->get('/platform')->assertOk()->getContent());

            $this->assertDoesNotMatchRegularExpression(
                '/معلمات|معلمة|مدرسات|مدرسة خصوصية|قدرات|تحصيلي|female|women teachers|ladies|qudurat|qiyas|tahsili|achievement test/iu',
                $html
            );
            $this->assertDoesNotMatchRegularExpression('/ebrahim|ibrahim|hosny|husny|e-hosny|إبراهيم|ابراهيم|إبرهيم|حسني/iu', $html);
        }
    }

    public function test_platform_has_booking_form_whatsapp_and_stage_and_subject_links(): void
    {
        $html = $this->get('/platform')->assertOk()->getContent();
        $x = $this->xpath($html);

        $this->assertSame(1, $x->query('//form[@action="'.route('contact.store').'"]')->count());
        foreach (['phone', 'grade', 'subject', 'source_page', 'form_page'] as $name) {
            $this->assertGreaterThan(0, $x->query('//form//*[@name="'.$name.'"]')->count(), $name);
        }
        $this->assertSame('/platform', $x->query('//input[@name="form_page"]')->item(0)->getAttribute('value'));
        foreach (array_keys(config('contact.grades')) as $grade) {
            $this->assertSame(1, $x->query('//form//option[@value="'.$grade.'"]')->count(), $grade);
        }

        $this->assertStringContainsString(
            'https://wa.me/'.config('seo.whatsapp').'?text='.rawurlencode('السلام عليكم، أرغب بحجز حصة تجريبية في منصة إنسكولا (الحصة 35 ريال)'),
            $html
        );
        $this->assertSame(1, $x->query('//*[@data-ik-bar]')->count());

        $links = [
            'elementary' => 'المرحلة الابتدائية',
            'intermediate' => 'المرحلة المتوسطة',
            'secondary' => 'المرحلة الثانوية',
            'math' => 'الرياضيات',
            'science' => 'العلوم',
            'arabic' => 'اللغة العربية (لغتي)',
            'english' => 'اللغة الإنجليزية',
            'quran' => 'القرآن الكريم',
            'math-elementary' => 'رياضيات ابتدائي',
        ];
        foreach ($links as $slug => $label) {
            $nodes = $x->query('//section[contains(@class,"content-section")]//a[@href="'.route('seo.show', $slug).'"]');
            $this->assertSame(1, $nodes->count(), $slug);
            $this->assertSame($label, trim($nodes->item(0)->textContent));
            $this->get('/tutoring/'.$slug)->assertOk();
        }

        Mail::fake();
        $this->postJson(route('contact.store'), [
            'phone' => '0551234567',
            'grade' => 'secondary-1',
            'subject' => 'math',
            'form_page' => '/platform',
        ])->assertOk();
        $this->assertDatabaseHas('contacts', ['phone' => '0551234567', 'grade' => 'secondary-1', 'subject' => 'math', 'form_page' => '/platform']);
    }

    public function test_platform_is_in_sitemap_without_lastmod_and_has_no_duplicate_url(): void
    {
        $xml = $this->get('https://inskola.net/sitemap.xml')->assertOk()->getContent();
        $sitemap = simplexml_load_string($xml);
        $this->assertNotFalse($sitemap);

        $found = 0;
        $locations = [];
        foreach ($sitemap->url as $url) {
            $locations[] = (string) $url->loc;
            if ((string) $url->loc === 'https://inskola.net/platform') {
                $found++;
                $this->assertFalse(isset($url->lastmod));
            }
        }
        $this->assertSame(1, $found);
        $this->assertNotContains('https://inskola.net/tutoring/platform', $locations);
        foreach (array_keys(config('seo_pages')) as $slug) {
            $this->assertContains('https://inskola.net/tutoring/'.$slug, $locations);
        }

        $this->get('/tutoring/platform')->assertNotFound();
        // Laravel's test client strips trailing slashes, so exercise the middleware directly.
        $request = \Illuminate\Http\Request::create('/platform/');
        $this->app->instance('request', $request);
        $redirect = (new \App\Http\Middleware\RedirectTrailingSlash)->handle(
            $request,
            fn () => new \Symfony\Component\HttpFoundation\Response('next', 200)
        );
        $this->assertSame(301, $redirect->getStatusCode());
        $this->assertSame('https://inskola.net/platform', $redirect->headers->get('Location'));
    }

    public function test_homepage_and_seo_footers_link_to_platform_once(): void
    {
        $home = $this->xpath($this->get('/')->assertOk()->getContent());
        $links = $home->query('//a[@href="'.route('platform').'"]');
        $this->assertSame(1, $links->count());
        $this->assertSame('عن منصة إنسكولا', trim($links->item(0)->textContent));
        $this->assertSame(0, $home->query('//nav[contains(@class,"navbar")]//a[@href="'.route('platform').'"]')->count());

        foreach (array_keys(config('seo_pages')) as $slug) {
            $x = $this->xpath($this->get('/tutoring/'.$slug)->assertOk()->getContent());
            $this->assertSame(1, $x->query('//footer//a[@href="'.route('platform').'"]')->count(), $slug);
            $this->assertSame(0, $x->query('//nav[contains(@class,"navbar")]//a[@href="'.route('platform').'"]')->count(), $slug);
        }
    }

    public function test_english_platform_page_uses_the_same_canonical_url(): void
    {
        $this->get('/language/en');
        $x = $this->xpath($this->get('https://inskola.net/platform')->assertOk()->getContent());

        $this->assertSame('en', $x->query('//html')->item(0)->getAttribute('lang'));
        $this->assertSame(config('platform_page.en.title'), $x->query('//title')->item(0)->textContent);
        $this->assertSame('Inskola — An Online Education Platform for the Saudi Curriculum', trim($x->query('//h1')->item(0)->textContent));
        $this->assertSame('https://inskola.net/platform', $x->query('//link[@rel="canonical"]')->item(0)->getAttribute('href'));
    }

    public function test_snap1_tracking_and_trial_line_remain_unchanged(): void
    {
        // Git blob hashes of the protected tracking files before /platform was added.
        $protected = [
            'resources/views/partials/analytics.blade.php' => 'aa71a1edd50f0fc1d213b46c3015b5de27262334',
            'app/Http/Middleware/CaptureFirstTouch.php' => 'a246407d539c2191e28203eceb88447448775f10',
            'app/Services/VisitSource.php' => '5de114ad07cbc5fa663e4799ae2f237baf4b94a2',
            'config/analytics.php' => 'c0fc4f6ae0f00e52542cfabbf6a3d345bcc80138',
        ];
        foreach ($protected as $file => $hash) {
            $bytes = (string) file_get_contents(base_path($file));
            $bytes = str_replace("\r\n", "\n", $bytes);
            $this->assertSame($hash, sha1('blob '.strlen($bytes)."\0".$bytes), $file);
        }

        $platform = $this->get('/platform?utm_source=snapchat')->assertOk()->getContent();
        $this->assertStringContainsString('ik-snap-source:start', $platform);
        $this->assertStringContainsString('(SNAP1)', $platform);
        foreach (['booking_submit', 'click_whatsapp', 'click_booking', 'generate_lead'] as $event) {
            $this->assertStringContainsString($event, $platform);
        }
        $this->assertSame(1, substr_count($platform, 'ik-snap-source:start'));

        $this->assertStringNotContainsString('class="hero-trial-note"', $platform);
        $this->assertStringNotContainsString('الحصة الأولى تجريبية مجانية', $platform);
        $this->assertSame(
            1,
            substr_count($this->get('/tutoring/math-elementary')->assertOk()->getContent(), '<p class="hero-trial-note">الحصة الأولى تجريبية مجانية</p>')
        );
    }

    public function test_platform_landing_preserves_first_touch_source(): void
    {
        Mail::fake();
        $this->get('http://localhost/platform?utm_source=google&utm_medium=cpc&utm_campaign=platform')->assertOk();
        $this->get('http://localhost/tutoring/math')->assertOk();

        $this->postJson(route('contact.store'), [
            'phone' => '0551234567',
            'grade' => 'elementary-4',
            'form_page' => '/platform',
        ])->assertOk();

        $this->assertDatabaseHas('contacts', [
            'phone' => '0551234567',
            'utm_source' => 'google',
            'utm_medium' => 'cpc',
            'utm_campaign' => 'platform',
        ]);
    }
}
