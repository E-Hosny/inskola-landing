<?php

namespace Tests\Feature;

use Symfony\Component\Process\Process;
use Tests\TestCase;

class SnapchatSourceAndTrialNoteTest extends TestCase
{
    private const TRIAL_NOTE = 'الحصة الأولى تجريبية مجانية';

    public function test_math_elementary_hero_shows_the_free_trial_line_under_the_booking_buttons(): void
    {
        $html = $this->get('/tutoring/math-elementary')->assertOk()->getContent();

        $this->assertSame(1, substr_count($html, self::TRIAL_NOTE));
        $this->assertStringContainsString('<p class="hero-trial-note">' . self::TRIAL_NOTE . '</p>', $html);

        // It sits inside the hero, after the hero CTA row.
        $heroStart = strpos($html, '<section class="hero-block">');
        $heroEnd = strpos($html, '</section>', $heroStart);
        $note = strpos($html, 'class="hero-trial-note"');
        $cta = strpos($html, 'data-analytics-location="seo_hero_math-elementary"');
        $this->assertTrue($heroStart < $cta && $cta < $note && $note < $heroEnd);
    }

    public function test_other_pages_do_not_show_the_free_trial_line(): void
    {
        foreach (array_keys(config('seo_pages')) as $slug) {
            if ($slug === 'math-elementary') {
                continue;
            }
            $html = $this->get('/tutoring/' . $slug)->assertOk()->getContent();
            $this->assertStringNotContainsString(self::TRIAL_NOTE, $html, $slug);
            $this->assertStringNotContainsString('class="hero-trial-note"', $html, $slug);
        }

        $home = $this->get('/')->assertOk()->getContent();
        $this->assertStringNotContainsString(self::TRIAL_NOTE, $home);
    }

    public function test_math_elementary_title_meta_and_price(): void
    {
        $html = $this->get('/tutoring/math-elementary')->assertOk()->getContent();

        $this->assertStringContainsString('<title>مدرس رياضيات ابتدائي أونلاين للمنهج السعودي | إنسكولا</title>', $html);
        $this->assertStringContainsString('مدرس رياضيات ابتدائي أونلاين في حصة مباشرة: تأسيس وشرح وتمارين وفق المنهج السعودي، من الأول إلى السادس. الحصة ' . config('inskola.session_price') . ' ريال. احجز الآن.', $html);
        $this->assertSame(35, (int) config('inskola.session_price'));
        $this->assertStringContainsString('35', $html);
    }

    public function test_shared_analytics_partial_carries_the_snapchat_source_script_on_every_layout(): void
    {
        foreach (['/', '/tutoring/math-elementary', '/tutoring/math', '/terms', '/privacy'] as $path) {
            $response = $this->get($path);
            if ($response->status() === 404) {
                continue;
            }
            $html = $response->assertOk()->getContent();
            $this->assertStringContainsString('ik-snap-source:start', $html, $path);
            $this->assertStringContainsString("var SRC_KEY = 'ik_src';", $html, $path);
            $this->assertStringContainsString("(SNAP1)", $html, $path);
        }
    }

    public function test_snapchat_source_javascript_logic(): void
    {
        $node = trim((string) shell_exec(PHP_OS_FAMILY === 'Windows' ? 'where node 2>NUL' : 'command -v node 2>/dev/null'));
        if ($node === '') {
            $this->markTestSkipped('node is not installed');
        }

        $process = new Process(['node', base_path('tests/js/snap-source.test.cjs')]);
        $process->run();

        $this->assertTrue($process->isSuccessful(), $process->getOutput() . $process->getErrorOutput());
        $this->assertStringContainsString('JS checks passed', $process->getOutput());
    }
}