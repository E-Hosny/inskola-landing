<?php

namespace Tests\Feature;

use Tests\TestCase;

class CanonicalHostTest extends TestCase
{
    public function test_www_host_is_301_redirected_to_https_apex_preserving_path_and_query(): void
    {
        $response = $this->get('http://www.inskola.net/tutoring/math?utm_source=x&a=b');

        $response->assertStatus(301);
        $response->assertRedirect('https://inskola.net/tutoring/math?utm_source=x&a=b');
    }

    public function test_www_host_is_matched_case_insensitively_and_root_is_redirected(): void
    {
        $response = $this->get('http://WWW.Inskola.Net/');

        $response->assertStatus(301);
        $response->assertRedirect('https://inskola.net/');
    }

    public function test_www_host_redirect_applies_to_other_paths_too(): void
    {
        $this->get('http://www.inskola.net/contact')
            ->assertStatus(301)
            ->assertRedirect('https://inskola.net/contact');
    }

    public function test_local_and_dev_hosts_are_not_redirected(): void
    {
        foreach (['localhost', '127.0.0.1', 'inskola.test', 'inskola.local', 'xampp', 'inskola.net'] as $host) {
            $this->get("http://{$host}/")->assertOk();
        }
    }

    public function test_apex_host_generates_https_apex_urls(): void
    {
        $this->get('http://inskola.net/tutoring/math')
            ->assertOk()
            ->assertSee('<link rel="canonical" href="https://inskola.net/tutoring/math">', false);
    }

    public function test_sitemap_uses_the_request_origin_locally(): void
    {
        $this->get('http://localhost/sitemap.xml')
            ->assertOk()
            ->assertSee('http://localhost/tutoring/math', false);
    }
}
