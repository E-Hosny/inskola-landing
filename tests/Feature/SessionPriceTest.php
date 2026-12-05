<?php

namespace Tests\Feature;

use App\Models\Article;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class SessionPriceTest extends TestCase
{
    use RefreshDatabase;

    public function test_the_session_price_defaults_to_35_and_drives_the_amount_string(): void
    {
        $this->assertSame(35, config('inskola.session_price'));
        $this->assertSame('35', __('messages.pricing.amount'));
        $this->assertSame('35 ريال للحصة', __('messages.trust.price'));
    }

    public function test_the_amount_string_follows_the_config_value(): void
    {
        config(['inskola.session_price' => 42]);

        $this->assertSame('42', __('messages.pricing.amount'));
        $this->assertSame('42 ريال للحصة', __('messages.trust.price'));
    }

    public function test_home_and_tutoring_pages_advertise_35_and_not_40_as_the_price(): void
    {
        $urls = array_merge(['/'], array_map(
            fn ($slug) => '/tutoring/'.$slug,
            array_keys(config('seo_pages'))
        ));

        foreach ($urls as $url) {
            $html = $this->get($url)->assertOk()->getContent();

            $this->assertMatchesRegularExpression('/35\s*ريال/u', $html, "missing 35 ريال on $url");
            $this->assertDoesNotMatchRegularExpression('/(?<![\d])40\s*ريال/u', $html, "stale 40 ريال on $url");
            $this->assertDoesNotMatchRegularExpression('/(?<![\d])40\s*SAR/', $html, "stale 40 SAR on $url");
            $this->assertDoesNotMatchRegularExpression('/٤٠\s*ريال/u', $html, "stale ٤٠ ريال on $url");
        }
    }

    public function test_whatsapp_links_include_the_session_price(): void
    {
        $home = $this->get('/')->assertOk()->getContent();
        $this->assertStringContainsString(rawurlencode('الحصة 35 ريال'), $home);

        $math = $this->get('/tutoring/math')->assertOk()->getContent();
        $this->assertStringContainsString(rawurlencode('الحصة 35 ريال'), $math);
    }
}
