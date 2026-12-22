<?php

namespace Tests\Feature;

use App\Models\Contact;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Mail;
use Tests\TestCase;

class SecondaryStageTest extends TestCase
{
    use RefreshDatabase;

    private const SECONDARY_GRADES = [
        'secondary-1' => 'الصف الأول الثانوي',
        'secondary-2' => 'الصف الثاني الثانوي',
        'secondary-3' => 'الصف الثالث الثانوي',
    ];

    public function test_home_page_says_elementary_intermediate_and_secondary(): void
    {
        $html = $this->get('/')->assertOk()->getContent();

        $this->assertStringContainsString('معلمون ومعلمات للمرحلة الابتدائية والمتوسطة والثانوية،', $html);
        $this->assertStringContainsString('<em>ابتدائي ومتوسط وثانوي</em>', $html);
        $this->assertStringContainsString('<li>ابتدائي ومتوسط وثانوي</li>', $html);
        $this->assertStringContainsString('فريق متخصص في الابتدائي والمتوسط والثانوي،', $html);
        $this->assertStringContainsString('مواد منهج وزارة التعليم للمرحلة الابتدائية والمتوسطة، وكل مواد الثانوي في المنهج السعودي', $html);
        $this->assertStringContainsString('إنسكولا منصة حصص خصوصية أونلاين للمرحلة الابتدائية والمتوسطة والثانوية وفق منهج وزارة التعليم السعودية.', $html);

        // Old "elementary and intermediate only" wording is gone from the home page body.
        $this->assertStringNotContainsString('ابتدائي ومتوسط<', $html);
        // (The default meta description now also names the secondary stage; see SeoUpdatesDec22Test.)
    }

    public function test_general_tutoring_pages_mention_secondary_stage(): void
    {
        $expected = [
            'math' => ['طلاب الابتدائي والمتوسط والثانوي', 'نغطي المرحلة الابتدائية والمتوسطة والثانوية.', 'المرحلة الابتدائية والمتوسطة والثانوية وفق منهج وزارة التعليم'],
            'science' => ['المرحلة الابتدائية والمتوسطة والثانوية.', 'للمرحلة الابتدائية والمتوسطة والثانوية'],
            'arabic' => ['مناسب للابتدائي والمتوسط والثانوي', 'نغطي احتياجات المرحلة الابتدائية والمتوسطة والثانوية،'],
            'quran' => ['المرحلة الابتدائية والمتوسطة والثانوية.'],
        ];

        foreach ($expected as $slug => $needles) {
            $html = $this->get('/tutoring/' . $slug)->assertOk()->getContent();
            foreach ($needles as $needle) {
                $this->assertStringContainsString($needle, $html, $slug . ': ' . $needle);
            }
            $this->assertStringNotContainsString('فقط. حدّد', $html, $slug);
            $this->assertStringNotContainsString('والمتوسطة فقط', $html, $slug);
            // Hero stage label on general pages.
            $this->assertStringContainsString('ابتدائي ومتوسط وثانوي', $html, $slug);
        }

        $english = $this->get('/tutoring/english')->assertOk()->getContent();
        $this->assertStringContainsString('ابتدائي ومتوسط وثانوي', $english);
    }

    public function test_stage_specific_pages_keep_their_own_stage_and_grades(): void
    {
        foreach (['elementary', 'math-elementary', 'science-elementary'] as $slug) {
            $html = $this->get('/tutoring/' . $slug)->assertOk()->getContent();
            $this->assertStringContainsString('value="elementary-3"', $html, $slug);
            $this->assertStringNotContainsString('value="secondary-1"', $html, $slug);
            $this->assertStringNotContainsString('value="intermediate-1"', $html, $slug);
        }

        foreach (['intermediate', 'math-intermediate'] as $slug) {
            $html = $this->get('/tutoring/' . $slug)->assertOk()->getContent();
            $this->assertStringContainsString('value="intermediate-1"', $html, $slug);
            $this->assertStringNotContainsString('value="secondary-1"', $html, $slug);
        }
    }

    public function test_grade_lists_on_general_pages_include_secondary_grades(): void
    {
        foreach (['/', '/tutoring/math', '/tutoring/science', '/tutoring/english', '/tutoring/arabic', '/tutoring/quran'] as $path) {
            $html = $this->get($path)->assertOk()->getContent();
            foreach (self::SECONDARY_GRADES as $key => $label) {
                $this->assertStringContainsString('value="' . $key . '"', $html, $path);
                $this->assertStringContainsString($label, $html, $path);
            }
            // Existing grades are still offered.
            $this->assertStringContainsString('value="elementary-1"', $html, $path);
            $this->assertStringContainsString('value="intermediate-3"', $html, $path);
        }
    }

    public function test_secondary_grades_are_accepted_and_stored(): void
    {
        Mail::fake();

        foreach (array_keys(self::SECONDARY_GRADES) as $i => $grade) {
            $this->postJson(route('contact.store'), ['phone' => '055123456' . $i, 'grade' => $grade])
                ->assertOk()
                ->assertJson(['success' => true]);

            $this->assertDatabaseHas('contacts', ['grade' => $grade]);
        }

        $this->assertSame(3, Contact::count());

        $this->postJson(route('contact.store'), ['phone' => '0551234567', 'grade' => 'secondary-4'])
            ->assertStatus(422)
            ->assertJsonValidationErrors('grade');
    }

    public function test_secondary_grade_label_is_shown_in_admin(): void
    {
        $this->assertSame('الصف الثاني الثانوي', config('contact.grades.secondary-2.ar'));
    }

    public function test_titles_are_unchanged_and_meta_descriptions_include_secondary(): void
    {
        config(['inskola.session_price' => 35]);

        $expected = [
            '/' => [
                'إنسكولا | حصص خصوصية أونلاين لأولياء الأمور وفق منهج وزارة التعليم السعودية',
                'إنسكولا حصص خصوصية أونلاين للمراحل الابتدائية والمتوسطة والثانوية في السعودية. معلمون ومعلمات وفق منهج وزارة التعليم، حصة مباشرة بـ 35 ريال مع تمارين ومتابعة. احجز الآن.',
            ],
            '/tutoring/math' => [
                'مدرس رياضيات أونلاين للمنهج السعودي | إنسكولا',
                'احجز مدرس رياضيات أونلاين للمراحل الابتدائية والمتوسطة والثانوية وفق منهج وزارة التعليم السعودية. حصة مباشرة بـ 35 ريال مع شرح وتمارين ومتابعة.',
            ],
            '/tutoring/science' => [
                'مدرس علوم أونلاين للمنهج السعودي | إنسكولا',
                'مدرس علوم أونلاين لطلاب الابتدائي والمتوسط والثانوي في السعودية. حصص مباشرة وفق منهج وزارة التعليم بسعر 35 ريال للحصة.',
            ],
            '/tutoring/quran' => [
                'معلم قرآن أونلاين للأطفال | إنسكولا',
                'حصص قرآن كريم أونلاين لطلاب الابتدائي والمتوسط والثانوي مع معلمين ومعلمات مؤهلين. حصة مباشرة بـ 35 ريال عبر إنسكولا.',
            ],
        ];

        foreach ($expected as $path => [$title, $description]) {
            $html = $this->get($path)->assertOk()->getContent();
            $this->assertStringContainsString('<title>' . $title . '</title>', $html, $path);
            $this->assertStringContainsString('<meta name="description" content="' . $description . '">', $html, $path);
        }
    }

    public function test_price_stays_35_and_snap_script_and_trial_line_are_kept(): void
    {
        config(['inskola.session_price' => 35]);

        foreach (array_merge(['/'], array_map(fn ($s) => '/tutoring/' . $s, array_keys(config('seo_pages')))) as $path) {
            $html = $this->get($path)->assertOk()->getContent();
            $this->assertStringContainsString('ik_src', $html, $path);
            $this->assertDoesNotMatchRegularExpression('/(?<!\d)(?!35)\d{2,3}\s*(ريال|SAR)/u', $html, $path . ' shows a price other than 35');
        }

        $mathElementary = $this->get('/tutoring/math-elementary')->assertOk()->getContent();
        $this->assertStringContainsString('الحصة الأولى تجريبية مجانية', $mathElementary);
        $this->assertStringNotContainsString('الحصة الأولى تجريبية مجانية', $this->get('/tutoring/math')->getContent());
    }
}
