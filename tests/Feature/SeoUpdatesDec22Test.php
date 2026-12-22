<?php

namespace Tests\Feature;

use App\Http\Middleware\RedirectTrailingSlash;
use App\Models\Article;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;
use Tests\TestCase;

/**
 * The 5 SEO updates approved on 2026-12-17 (brief of 2026-12-22):
 * 1. /tutoring/secondary page, 2. /tutoring/math-elementary title + meta,
 * 3. secondary stage in meta descriptions, 4. homepage stage links,
 * 5. technical fixes (sitemap lastmod, sameAs, logo filename, trailing-slash 301).
 */
class SeoUpdatesDec22Test extends TestCase
{
    use RefreshDatabase;

    private function switchToEnglish(): void
    {
        $this->get('/language/en');
    }

    // ---- 1. /tutoring/secondary -------------------------------------------------

    public function test_secondary_page_renders_with_35_sar_form_whatsapp_and_faq_schema(): void
    {
        config(['inskola.session_price' => 35]);

        $response = $this->get('/tutoring/secondary')->assertOk();
        $html = $response->getContent();

        $response->assertSee('<title>مدرس ثانوي أونلاين | كل مواد الثانوي في المنهج السعودي | إنسكولا</title>', false);
        $response->assertSee('<h1>مدرس ثانوي أونلاين لكل مواد المنهج السعودي</h1>', false);
        $this->assertStringContainsString('<em>المرحلة الثانوية</em>', $html);
        $this->assertStringContainsString('الحصة 35 ريال', $html);
        $this->assertStringContainsString('35 ريالًا سعوديًا', $html);
        $this->assertDoesNotMatchRegularExpression('/(?<!\d)(?!35)\d{2,3}\s*(ريال|SAR)/u', $html, 'price other than 35');
        $this->assertStringNotContainsString('{price}', $html);

        // Booking form limited to the three secondary grades.
        foreach (['secondary-1', 'secondary-2', 'secondary-3'] as $grade) {
            $this->assertStringContainsString('value="'.$grade.'"', $html, $grade);
        }
        $this->assertStringNotContainsString('value="elementary-1"', $html);
        $this->assertStringNotContainsString('value="intermediate-1"', $html);

        // WhatsApp link with the prefilled secondary text.
        $this->assertStringContainsString('wa.me/'.config('seo.whatsapp'), $html);
        $this->assertStringContainsString(rawurlencode('أرغب بحجز حصة خصوصية للمرحلة الثانوية'), $html);

        // FAQ + exactly one FAQPage schema.
        $this->assertStringContainsString('أسئلة شائعة عن حصص الثانوي', $html);
        $this->assertSame(1, substr_count($html, '"FAQPage"'));
        foreach (['كم سعر حصة الثانوي؟', 'هل تغطون كل مواد الثانوي؟', 'هل الحصص مباشرة أم مسجلة؟', 'هل يمكن المراجعة قبل الاختبار؟', 'كيف أحجز؟'] as $q) {
            $this->assertStringContainsString($q, $html, $q);
        }

        foreach (['المواد المتاحة لطلاب الثانوي', 'كيف تتم الحصة؟', 'مذاكرة أولًا بأول ومراجعة قبل الاختبارات', 'لماذا إنسكولا؟'] as $h) {
            $this->assertStringContainsString('<h2>'.$h.'</h2>', $html, $h);
        }
    }

    public function test_secondary_page_has_no_female_teachers_claim_no_qudurat_tahsili_and_no_owner_name(): void
    {
        $ar = $this->get('/tutoring/secondary')->assertOk()->getContent();
        $this->assertStringNotContainsString('معلمات', $ar);
        // (The shared pricing note says "معلم أو معلمة" on every page; only the plural claim is checked.)
        $this->assertDoesNotMatchRegularExpression('/قدرات|تحصيلي/u', $ar);

        $this->switchToEnglish();
        $en = $this->get('/tutoring/secondary')->assertOk()->getContent();
        $this->assertStringContainsString('<html lang="en"', $en);
        $this->assertStringContainsString('<title>Online Secondary Tutor | All Secondary Subjects in the Saudi Curriculum | Inskola</title>', $en);
        $this->assertStringContainsString('<em>Secondary stage</em>', $en);
        $this->assertSame(1, substr_count($en, '"FAQPage"'));
        $this->assertDoesNotMatchRegularExpression('/female|qudurat|qiyas|tahsili|achievement test/iu', $en);

        foreach ([$ar, $en] as $html) {
            $this->assertDoesNotMatchRegularExpression('/ebrahim|hosny|إبراهيم|ابراهيم|حسني|\bEH\b/iu', $html);
        }
    }

    public function test_elementary_and_intermediate_pages_link_to_secondary(): void
    {
        $this->assertContains('secondary', config('seo_pages.elementary.related'));
        $this->assertContains('secondary', config('seo_pages.intermediate.related'));

        foreach (['/tutoring/elementary', '/tutoring/intermediate'] as $path) {
            $this->get($path)->assertOk()->assertSee(route('seo.show', 'secondary'), false);
        }
    }

    // ---- 2. /tutoring/math-elementary --------------------------------------------

    public function test_math_elementary_has_the_new_arabic_title_and_meta_description(): void
    {
        config(['inskola.session_price' => 35]);

        $html = $this->get('/tutoring/math-elementary')->assertOk()->getContent();

        $this->assertStringContainsString('<title>مدرس رياضيات ابتدائي أونلاين للمنهج السعودي | إنسكولا</title>', $html);
        $this->assertStringContainsString(
            '<meta name="description" content="مدرس رياضيات ابتدائي أونلاين في حصة مباشرة: تأسيس وشرح وتمارين وفق المنهج السعودي، من الأول إلى السادس. الحصة 35 ريال. احجز الآن.">',
            $html
        );
    }

    // ---- 3. Secondary stage in meta descriptions ---------------------------------

    public function test_meta_descriptions_include_the_secondary_stage_in_arabic_and_english(): void
    {
        config(['inskola.session_price' => 35]);

        $expected = [
            'ar' => [
                '/' => 'إنسكولا حصص خصوصية أونلاين للمراحل الابتدائية والمتوسطة والثانوية في السعودية.',
                '/tutoring/math' => 'احجز مدرس رياضيات أونلاين للمراحل الابتدائية والمتوسطة والثانوية وفق',
                '/tutoring/science' => 'مدرس علوم أونلاين لطلاب الابتدائي والمتوسط والثانوي في السعودية.',
                '/tutoring/english' => 'مدرس لغة إنجليزية أونلاين لطلاب الابتدائي والمتوسط والثانوي وفق',
                '/tutoring/arabic' => 'شرح لغتي أونلاين لطلاب الابتدائي والمتوسط والثانوي وفق',
                '/tutoring/quran' => 'حصص قرآن كريم أونلاين لطلاب الابتدائي والمتوسط والثانوي مع',
            ],
            'en' => [
                '/' => 'online private lessons for elementary, intermediate and secondary students in Saudi Arabia',
                '/tutoring/math' => 'Book an online math tutor for elementary, intermediate and secondary students',
                '/tutoring/science' => 'Online science tutoring for elementary, intermediate and secondary students',
                '/tutoring/english' => 'Online English tutoring for elementary, intermediate and secondary Saudi students',
                '/tutoring/arabic' => 'Online Arabic (Lughati) lessons for elementary, intermediate and secondary students',
                '/tutoring/quran' => 'Online Quran lessons for elementary, intermediate and secondary students',
            ],
        ];

        foreach ($expected as $locale => $pages) {
            if ($locale === 'en') {
                $this->switchToEnglish();
            }
            foreach ($pages as $path => $needle) {
                $html = $this->get($path)->assertOk()->getContent();
                preg_match('/<meta name="description" content="([^"]*)">/', $html, $m);
                $this->assertNotEmpty($m, $locale.' '.$path);
                $this->assertStringContainsString($needle, $m[1], $locale.' '.$path);
                $this->assertStringNotContainsString('{price}', $m[1]);
            }
        }
    }

    public function test_titles_of_existing_pages_are_unchanged(): void
    {
        $titles = [
            '/' => 'إنسكولا | حصص خصوصية أونلاين لأولياء الأمور وفق منهج وزارة التعليم السعودية',
            '/tutoring/math' => 'مدرس رياضيات أونلاين للمنهج السعودي | إنسكولا',
            '/tutoring/science' => 'مدرس علوم أونلاين للمنهج السعودي | إنسكولا',
            '/tutoring/quran' => 'معلم قرآن أونلاين للأطفال | إنسكولا',
        ];

        foreach ($titles as $path => $title) {
            $this->get($path)->assertOk()->assertSee('<title>'.$title.'</title>', false);
        }
    }

    // ---- 4. Homepage stage links ---------------------------------------------------

    public function test_homepage_links_to_stage_pages_in_arabic_and_english(): void
    {
        $links = [
            'elementary' => ['حصص المرحلة الابتدائية', 'Elementary stage lessons'],
            'intermediate' => ['حصص المرحلة المتوسطة', 'Intermediate stage lessons'],
            'secondary' => ['حصص المرحلة الثانوية', 'Secondary stage lessons'],
            'math-elementary' => ['مدرس رياضيات ابتدائي', 'Elementary math tutor'],
        ];

        $ar = $this->get('/')->assertOk()->getContent();
        $this->assertStringContainsString('حصص حسب المرحلة', $ar);
        $this->assertGreaterThan(strpos($ar, 'class="subject-grid"'), strpos($ar, 'class="stage-links"'), 'stage links come after the subject grid');
        foreach ($links as $slug => [$arLabel]) {
            $this->assertStringContainsString('<a href="'.route('seo.show', $slug).'">'.$arLabel.'</a>', $ar, $slug);
            $this->get('/tutoring/'.$slug)->assertOk();
        }

        $this->switchToEnglish();
        $en = $this->get('/')->assertOk()->getContent();
        $this->assertStringContainsString('Lessons by stage', $en);
        foreach ($links as $slug => [, $enLabel]) {
            $this->assertStringContainsString('<a href="'.route('seo.show', $slug).'">'.$enLabel.'</a>', $en, $slug);
        }
    }

    // ---- 5. Technical fixes ----------------------------------------------------------

    public function test_sitemap_lists_secondary_and_does_not_stamp_now_as_lastmod(): void
    {
        $article = Article::create([
            'title' => 'Test article',
            'slug' => 'test-article',
            'content' => '<p>Body</p>',
            'locale' => 'ar',
            'status' => 'published',
            'published_at' => now()->subDays(3),
            'reading_time' => 1,
        ]);

        $first = $this->get('/sitemap.xml')->assertOk()->getContent();
        $this->assertStringContainsString('/tutoring/secondary</loc>', $first);

        // Static + tutoring entries have no lastmod; only the article keeps its real date.
        $this->assertSame(1, substr_count($first, '<lastmod>'));
        $this->assertStringContainsString('<lastmod>'.$article->fresh()->updated_at->toAtomString().'</lastmod>', $first);

        $this->travel(2)->days();
        $second = $this->get('/sitemap.xml')->assertOk()->getContent();
        $this->assertSame($first, $second, 'sitemap must not change between requests');
        $this->assertStringNotContainsString('<lastmod>'.now()->toAtomString().'</lastmod>', $second);
    }

    public function test_same_as_lists_the_three_social_profiles_in_home_schema(): void
    {
        $this->assertSame([
            'https://www.instagram.com/inskolaacademy',
            'https://www.tiktok.com/@inskola.academy',
            'https://x.com/inskola_academy',
        ], config('seo.organization.same_as'));

        $html = $this->get('/')->assertOk()->getContent();
        preg_match_all('/<script type="application\/ld\+json">(.*?)<\/script>/s', $html, $blocks);
        $org = null;
        foreach ($blocks[1] as $json) {
            $data = json_decode($json, true);
            if (($data['@type'] ?? null) === 'EducationalOrganization') {
                $org = $data;
                break;
            }
        }
        $this->assertNotNull($org);
        $this->assertSame(config('seo.organization.same_as'), $org['sameAs']);
    }

    public function test_logo_uses_a_clean_filename_and_the_old_file_is_kept(): void
    {
        $this->assertFileExists(public_path('inskola-logo-icon.png'));
        $this->assertFileExists(public_path('200-600 out icon gr -- EH.png'));
        $this->assertSame(
            md5_file(public_path('200-600 out icon gr -- EH.png')),
            md5_file(public_path('inskola-logo-icon.png'))
        );

        Article::create([
            'title' => 'Test article',
            'slug' => 'test-article',
            'content' => '<p>Body</p>',
            'locale' => 'ar',
            'status' => 'published',
            'published_at' => now()->subDay(),
            'reading_time' => 1,
        ]);

        foreach (['/', '/blog', '/blog/test-article', '/terms', '/privacy'] as $path) {
            $html = $this->get($path)->assertOk()->getContent();
            $this->assertStringNotContainsString('EH.png', $html, $path);
            $this->assertStringNotContainsString('EH%20', $html, $path);
            $this->assertStringContainsString('inskola-logo-icon.png', $html, $path);
        }
    }

    /**
     * Laravel's test client strips trailing slashes from the URI before the request reaches
     * the middleware, so the middleware is exercised with real Request objects here, and the
     * end-to-end behaviour is checked over HTTP (php artisan serve / production curl).
     */
    private function runTrailingSlashMiddleware(string $uri, string $method = 'GET'): Response
    {
        $request = Request::create($uri, $method);
        $this->app->instance('request', $request);

        return (new RedirectTrailingSlash)->handle(
            $request,
            fn () => new Response('next', 200)
        );
    }

    public function test_trailing_slash_urls_301_to_the_no_slash_url(): void
    {
        foreach ([
            '/blog/' => 'http://localhost/blog',
            '/tutoring/math/' => 'http://localhost/tutoring/math',
            '/tutoring/secondary/' => 'http://localhost/tutoring/secondary',
            '/blog/?utm_source=x&a=1' => 'http://localhost/blog?utm_source=x&a=1',
        ] as $uri => $target) {
            $response = $this->runTrailingSlashMiddleware($uri);
            $this->assertSame(301, $response->getStatusCode(), $uri);
            $this->assertSame($target, $response->headers->get('Location'), $uri);
        }

        $head = $this->runTrailingSlashMiddleware('/blog/', 'HEAD');
        $this->assertSame(301, $head->getStatusCode());
        $this->assertSame('http://localhost/blog', $head->headers->get('Location'));
    }

    public function test_trailing_slash_redirect_leaves_root_directories_posts_and_plain_urls_alone(): void
    {
        foreach (['/', '/blog', '/tutoring/math'] as $uri) {
            $this->assertSame(200, $this->runTrailingSlashMiddleware($uri)->getStatusCode(), $uri);
        }

        $dir = public_path('zz-test-dir-'.uniqid());
        mkdir($dir);
        try {
            $this->assertSame(200, $this->runTrailingSlashMiddleware('/'.basename($dir).'/')->getStatusCode(), 'real directories must not be redirected');
        } finally {
            rmdir($dir);
        }

        $this->assertSame(200, $this->runTrailingSlashMiddleware('/contact/', 'POST')->getStatusCode(), 'POST must not be redirected');

        // The real POST endpoint still stores the lead.
        $this->post('/contact', ['phone' => '0551234567', 'grade' => 'secondary-1']);
        $this->assertDatabaseHas('contacts', ['grade' => 'secondary-1']);
    }

    public function test_trailing_slash_middleware_is_registered_for_web_requests(): void
    {
        $bootstrap = file_get_contents(base_path('bootstrap/app.php'));
        $this->assertMatchesRegularExpression(
            '/web\(prepend:\s*\[[^\\]]*RedirectWwwToApex::class,[^\\]]*RedirectTrailingSlash::class/s',
            $bootstrap
        );
    }

    public function test_snap1_script_and_trial_line_are_intact(): void
    {
        foreach (['/', '/tutoring/secondary', '/tutoring/math-elementary'] as $path) {
            $this->get($path)->assertOk()->assertSee('ik_src', false);
        }

        $this->get('/tutoring/math-elementary')->assertSee('الحصة الأولى تجريبية مجانية');
        $this->get('/tutoring/secondary')->assertDontSee('الحصة الأولى تجريبية مجانية');
    }
}
