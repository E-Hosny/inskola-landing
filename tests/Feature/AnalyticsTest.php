<?php

namespace Tests\Feature;

use App\Models\Article;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class AnalyticsTest extends TestCase
{
    use RefreshDatabase;

    public function test_default_measurement_id_is_configured(): void
    {
        $this->assertSame('G-E9DYQX8D3L', config('analytics.ga4_measurement_id'));
    }

    public function test_gtag_snippet_renders_site_wide(): void
    {
        Article::create([
            'title' => 'Test article',
            'slug' => 'test-article',
            'content' => '<p>Body</p>',
            'locale' => 'ar',
            'status' => 'published',
            'published_at' => now()->subDay(),
            'reading_time' => 1,
        ]);

        $urls = ['/', '/tutoring/math', '/blog', '/blog/test-article', '/terms', '/privacy', '/refund-policy'];

        foreach ($urls as $url) {
            $this->get($url)
                ->assertOk()
                ->assertSee('googletagmanager.com/gtag/js?id=G-E9DYQX8D3L', false)
                ->assertSee('G-E9DYQX8D3L', false);
        }
    }
}
