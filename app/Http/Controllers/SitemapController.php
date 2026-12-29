<?php

namespace App\Http\Controllers;

use App\Models\Article;
use Illuminate\Http\Response;
use Illuminate\Support\Facades\Schema;

class SitemapController extends Controller
{
    /**
     * Static pages and tutoring landing pages carry no <lastmod>: their content lives in
     * config/views, and stamping now() on every request made <lastmod> meaningless to
     * search engines. Articles keep their real updated_at / published_at date.
     */
    public function index(): Response
    {
        $urls = [
            [
                'loc' => route('home'),
                'changefreq' => 'weekly',
                'priority' => '1.0',
            ],
            [
                'loc' => route('blog.index'),
                'changefreq' => 'weekly',
                'priority' => '0.9',
            ],
            [
                'loc' => route('terms'),
                'changefreq' => 'yearly',
                'priority' => '0.3',
            ],
            [
                'loc' => route('privacy'),
                'changefreq' => 'yearly',
                'priority' => '0.3',
            ],
            [
                'loc' => route('refund'),
                'changefreq' => 'yearly',
                'priority' => '0.3',
            ],
        ];

        $urls[] = [
            'loc' => route('platform'),
            'changefreq' => 'weekly',
            'priority' => '0.85',
        ];

        foreach (array_keys(config('seo_pages', [])) as $slug) {
            $urls[] = [
                'loc' => route('seo.show', $slug),
                'changefreq' => 'weekly',
                'priority' => '0.85',
            ];
        }

        if (Schema::hasTable('articles')) {
            $articles = Article::published()->ordered()->get(['slug', 'updated_at', 'published_at']);

            foreach ($articles as $article) {
                $urls[] = [
                    'loc' => route('blog.show', $article->slug),
                    'lastmod' => optional($article->updated_at ?? $article->published_at)->toAtomString(),
                    'changefreq' => 'monthly',
                    'priority' => '0.8',
                ];
            }
        }

        $xml = view('sitemap', compact('urls'))->render();

        return response($xml, 200)->header('Content-Type', 'application/xml');
    }
}
