<?php

namespace Tests\Feature;

use Tests\TestCase;

class MathPageExpansionTest extends TestCase
{
    private function jsonLdBlocks(string $html): array
    {
        preg_match_all('#<script type="application/ld\+json">(.*?)</script>#s', $html, $m);

        return array_map(fn ($json) => json_decode($json, true, 512, JSON_THROW_ON_ERROR), $m[1]);
    }

    public function test_math_page_has_the_stage_section_with_links(): void
    {
        $html = $this->get('/tutoring/math')->assertOk()->getContent();

        $this->assertStringContainsString('<h2>مدرس رياضيات للمرحلة الابتدائية والمتوسطة والثانوية</h2>', $html);
        $this->assertStringContainsString('تأسيس في العمليات الحسابية والكسور وحل المسائل الكلامية، ومتابعة دروس كتاب الوزارة صف بصف.', $html);
        $this->assertStringContainsString('المعادلات والأعداد السالبة والنسب، ومراجعة قبل اختبارات المدرسة.', $html);
        $this->assertStringContainsString('<a href="' . route('seo.show', 'math-elementary') . '">رياضيات ابتدائي</a>', $html);
        $this->assertStringContainsString('<a href="' . route('seo.show', 'math-intermediate') . '">رياضيات متوسط</a>', $html);
    }

    public function test_math_page_has_the_five_faq_questions_and_one_faqpage_schema(): void
    {
        config(['inskola.session_price' => 35]);

        $html = $this->get('/tutoring/math')->assertOk()->getContent();

        $this->assertStringContainsString('<h2>أسئلة يسألها أولياء الأمور عن حصص الرياضيات</h2>', $html);

        $faqs = array_values(array_filter(
            $this->jsonLdBlocks($html),
            fn ($block) => ($block['@type'] ?? null) === 'FAQPage'
        ));
        $this->assertCount(1, $faqs, 'exactly one FAQPage schema');

        $entities = $faqs[0]['mainEntity'];
        $this->assertCount(5, $entities);

        $expected = [
            'هل الشرح وفق منهج وزارة التعليم؟' => 'نعم. الحصص موجّهة لطلاب المرحلة الابتدائية والمتوسطة والثانوية وفق منهج وزارة التعليم، حتى يرتبط الشرح بما يدرسه ابنك في المدرسة.',
            'ابني ضعيف في الأساسيات، نبدأ من درس الفصل أم من التأسيس؟' => 'إذا كان الضعف في مفاهيم سابقة تعيق فهم الدرس الحالي، يحدد المعلم موضع الخلل أولًا ثم يؤسس عليه، مع ربطه بما يحتاجه الطالب في منهجه.',
            'هل تساعد الحصص في المراجعة قبل الاختبار أو في نافس؟' => 'يمكن تخصيص الحصة لمراجعة وحدة مدرسية. وإذا كان ابنك في صف يُطبَّق فيه نافس (الثالث أو السادس الابتدائي أو الثالث المتوسط)، يمكن العمل على مهارات الرياضيات الأساسية، دون برنامج منفصل للاختبار.',
            'كم سعر حصة الرياضيات؟' => 'سعر الحصة الواحدة 35 ريالًا سعوديًا، لحصة مباشرة أونلاين مع معلم أو معلمة، وتشمل الشرح والتمارين والمتابعة.',
            'كيف أحجز؟' => 'عبر واتساب، أو اترك رقم جوالك والصف في النموذج الموجود في الصفحة وسنعاود التواصل معك.',
        ];

        $i = 0;
        foreach ($expected as $q => $a) {
            $this->assertSame('Question', $entities[$i]['@type']);
            $this->assertSame($q, $entities[$i]['name']);
            $this->assertSame($a, $entities[$i]['acceptedAnswer']['text']);
            // Same text is visible on the page.
            $this->assertStringContainsString('<summary>' . $q . '</summary>', $html);
            $this->assertStringContainsString('<p>' . $a . '</p>', $html);
            $i++;
        }

        $this->assertStringNotContainsString('{price}', $html);
    }

    public function test_faq_price_comes_from_the_session_price_placeholder(): void
    {
        // The stored config text uses the {price} placeholder...
        $raw = file_get_contents(config_path('seo_pages.php'));
        $this->assertStringContainsString('سعر الحصة الواحدة {price} ريالًا سعوديًا', $raw);

        // ...and the provider replaces it with config('inskola.session_price') at boot.
        $answer = config('seo_pages.math.ar.faq.items.3.answer');
        $this->assertSame(
            'سعر الحصة الواحدة ' . config('inskola.session_price') . ' ريالًا سعوديًا، لحصة مباشرة أونلاين مع معلم أو معلمة، وتشمل الشرح والتمارين والمتابعة.',
            $answer
        );
    }
    public function test_math_page_links_to_the_math_blog_article(): void
    {
        $html = $this->get('/tutoring/math')->assertOk()->getContent();

        $this->assertStringContainsString('اقرأ أيضًا:', $html);
        $this->assertStringContainsString(
            '<a href="' . route('blog.show', 'online-math-tutor-saudi-arabia') . '">مدرس رياضيات أونلاين في السعودية: كيف تساعد ابنك على تحسين مستواه؟</a>',
            $html
        );
    }

    public function test_math_page_title_is_unchanged_and_meta_description_includes_secondary(): void
    {
        $html = $this->get('/tutoring/math')->assertOk()->getContent();

        $this->assertStringContainsString('<title>مدرس رياضيات أونلاين للمنهج السعودي | إنسكولا</title>', $html);
        // Meta description updated by the Dec 22 SEO update to include the secondary stage; title unchanged.
        $this->assertStringContainsString(
            '<meta name="description" content="احجز مدرس رياضيات أونلاين للمراحل الابتدائية والمتوسطة والثانوية وفق منهج وزارة التعليم السعودية. حصة مباشرة بـ 35 ريال مع شرح وتمارين ومتابعة.">',
            $html
        );
    }

    public function test_stage_section_mentions_secondary_stage_with_general_subjects_wording(): void
    {
        $html = $this->get('/tutoring/math')->assertOk()->getContent();
        $this->assertStringContainsString('<strong>الثانوي:</strong>', $html);
        $this->assertStringContainsString('كل مواد الثانوي في المنهج السعودي.', $html);
        $this->assertStringNotContainsString('/tutoring/secondary', $html);
    }

    public function test_other_tutoring_pages_do_not_get_the_new_sections(): void
    {
        foreach (array_keys(config('seo_pages')) as $slug) {
            if ($slug === 'math') {
                continue;
            }
            $html = $this->get('/tutoring/' . $slug)->assertOk()->getContent();
            $this->assertStringNotContainsString('class="content-section stage-breakdown"', $html, $slug);
            $this->assertStringNotContainsString('class="read-also"', $html, $slug);
            if ($slug !== 'secondary') {
                // /tutoring/secondary (Dec 22 SEO update) has its own FAQ with FAQPage schema.
                $this->assertStringNotContainsString('class="content-section seo-faq"', $html, $slug);
                $this->assertStringNotContainsString('"FAQPage"', $html, $slug);
            }
        }
    }
}