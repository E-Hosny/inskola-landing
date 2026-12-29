<?php

namespace Tests\Feature;

use App\Models\Contact;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class AdminContactsPaginationTest extends TestCase
{
    use RefreshDatabase;

    /** 41 contacts, newest first: "Contact 41" ... "Contact 01". 20 marked (even numbers). */
    private function seedContacts(int $count = 41): void
    {
        for ($i = 1; $i <= $count; $i++) {
            $contact = new Contact([
                'name' => sprintf('Contact %02d', $i),
                'phone' => '05512345' . str_pad((string) $i, 2, '0', STR_PAD_LEFT),
                'referrer' => 'direct',
            ]);
            $contact->is_marked = $i % 2 === 0;
            $contact->created_at = now()->subMinutes($count - $i + 1);
            $contact->updated_at = $contact->created_at;
            $contact->save();
        }
    }

    private function admin()
    {
        return $this->actingAs(User::factory()->create());
    }

    public function test_guest_is_redirected_to_login(): void
    {
        $this->get('/admin/contacts?page=2')->assertRedirect();
    }

    public function test_page_one_shows_the_newest_twenty_contacts(): void
    {
        $this->seedContacts();

        $response = $this->admin()->get('/admin/contacts')->assertOk();
        $contacts = $response->viewData('contacts');

        $this->assertSame(20, $contacts->perPage());
        $this->assertSame(1, $contacts->currentPage());
        $this->assertCount(20, $contacts->items());
        $this->assertSame(41, $contacts->total());
        $this->assertSame('Contact 41', $contacts->first()->name);
        $this->assertSame('Contact 22', $contacts->last()->name);

        $response->assertSee('Contact 41')
            ->assertSee('Contact 22')
            ->assertDontSee('Contact 21')
            ->assertSee('مصدر الزيارة')
            ->assertSee('عرض 1 إلى 20 من أصل 41');
    }

    public function test_page_two_shows_the_next_twenty_contacts_and_continues_numbering(): void
    {
        $this->seedContacts();

        $response = $this->admin()->get('/admin/contacts?page=2')->assertOk();
        $contacts = $response->viewData('contacts');

        $this->assertSame(2, $contacts->currentPage());
        $this->assertCount(20, $contacts->items());
        $this->assertSame('Contact 21', $contacts->first()->name);
        $this->assertSame('Contact 02', $contacts->last()->name);

        $html = $response->assertSee('Contact 21')
            ->assertDontSee('Contact 22')
            ->assertDontSee('Contact 01<')
            ->assertSee('مصدر الزيارة')
            ->assertSee('عرض 21 إلى 40 من أصل 41')
            ->getContent();

        // First row on page 2 is numbered 21 (41 total - 20 on page 1).
        $this->assertMatchesRegularExpression('/<tr[^>]*>\s*<td>21<\/td>/u', $html);
    }

    public function test_last_page_shows_the_remaining_contact(): void
    {
        $this->seedContacts();

        $response = $this->admin()->get('/admin/contacts?page=3')->assertOk();
        $this->assertCount(1, $response->viewData('contacts')->items());
        $response->assertSee('Contact 01')->assertSee('عرض 41 إلى 41 من أصل 41');
    }

    public function test_summary_counters_cover_the_whole_table_on_every_page(): void
    {
        $this->seedContacts();

        foreach (['/admin/contacts', '/admin/contacts?page=2', '/admin/contacts?page=3'] as $url) {
            $response = $this->admin()->get($url)->assertOk();
            $this->assertSame(['total' => 41, 'unmarked' => 21, 'marked' => 20], $response->viewData('stats'), $url);

            $html = $response->getContent();
            preg_match_all('/<div class="stat-card">\s*<strong>(\d+)<\/strong>/u', $html, $m);
            $this->assertSame(['41', '21', '20'], $m[1], $url);
        }
    }

    public function test_pagination_links_are_rendered_and_keep_query_parameters(): void
    {
        $this->seedContacts();

        $page1 = $this->admin()->get('/admin/contacts')->assertOk()->getContent();
        $this->assertStringContainsString('class="pagination-wrap"', $page1);
        $this->assertStringContainsString('aria-label="Pagination"', $page1);
        $this->assertMatchesRegularExpression('/href="[^"]*admin\/contacts\?page=2"/u', $page1);
        $this->assertMatchesRegularExpression('/href="[^"]*admin\/contacts\?page=3"/u', $page1);

        $page2 = $this->admin()->get('/admin/contacts?page=2&utm_test=keep')->assertOk()->getContent();
        $this->assertMatchesRegularExpression('/rel="prev"/u', $page2);
        $this->assertMatchesRegularExpression('/href="[^"]*admin\/contacts\?utm_test=keep(&amp;|$)[^"]*"/u', $page2);
        $this->assertMatchesRegularExpression('/href="[^"]*admin\/contacts\?utm_test=keep(&amp;|&)page=3"/u', $page2);
        $this->assertMatchesRegularExpression('/<span class="active"><span>2<\/span><\/span>/u', $page2);
    }

    public function test_single_page_shows_the_summary_without_page_links(): void
    {
        $this->seedContacts(5);

        $html = $this->admin()->get('/admin/contacts')->assertOk()
            ->assertSee('عرض 1 إلى 5 من أصل 5')
            ->getContent();

        $this->assertStringNotContainsString('aria-label="Pagination"', $html);
    }

    public function test_empty_table_still_shows_the_empty_state(): void
    {
        $this->admin()->get('/admin/contacts')->assertOk()
            ->assertSee('لا توجد طلبات')
            ->assertDontSee('<p class="pagination-summary">', false);
    }
}
