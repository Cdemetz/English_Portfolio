<?php

namespace Tests\Feature;

use PHPUnit\Framework\Attributes\DataProvider;
use Tests\TestCase;

class PagesTest extends TestCase
{
    public static function pages(): array
    {
        $pages = (require __DIR__.'/../../config/site.php')['pages'];

        return array_map(fn ($name, $page) => [$name, $page['url']], array_keys($pages), $pages);
    }

    #[DataProvider('pages')]
    public function test_page_is_displayed(string $name, string $url): void
    {
        $response = $this->get($url)->assertOk()->assertViewIs("pages.$name");
        $html = $response->getContent();

        // the menu marks the current page, and only this one
        $this->assertSame(1, substr_count($html, 'aria-current="page"'));
        $this->assertSame(1, substr_count($html, '<h1'));

        // no cookie: no consent banner and no APP_KEY needed
        $this->assertEmpty($response->headers->getCookies());
    }

    #[DataProvider('pages')]
    public function test_every_file_and_link_of_the_page_exists(string $name, string $url): void
    {
        $html = $this->get($url)->getContent();

        preg_match_all('#/assets/[\w./-]+#', $html, $files);
        $this->assertNotEmpty($files[0]);
        foreach (array_unique($files[0]) as $file) {
            $this->assertFileExists(public_path($file));
        }

        preg_match_all('#href="(/[^"\#?]*)#', $html, $links);
        foreach (array_unique($links[1]) as $link) {
            if (! str_starts_with($link, '/assets/')) {
                $this->get($link)->assertOk();
            }
        }
    }

    #[DataProvider('pages')]
    public function test_old_html_address_redirects(string $name, string $url): void
    {
        $old = $name === 'home' ? '/index.html' : "/$name.html";

        $this->get($old)->assertStatus(301)->assertRedirect($url);
    }

    public function test_unknown_page_shows_the_404_page(): void
    {
        $this->get('/does-not-exist')->assertNotFound()->assertSee('not found.');
    }

    public function test_works_without_app_key(): void
    {
        config(['app.key' => null]);

        $this->get('/')->assertOk();
    }

    // Like on the hosting: the .htaccess of the project sends /about to
    // public/index.php, but "public" must never appear in an address
    public function test_works_when_the_hosting_adds_the_public_folder(): void
    {
        $server = ['SCRIPT_NAME' => '/public/index.php', 'PHP_SELF' => '/public/index.php', 'SCRIPT_FILENAME' => public_path('index.php')];

        $this->call('GET', '/', server: $server)->assertViewIs('pages.home');
        $this->call('GET', '/about', server: $server)->assertViewIs('pages.about')->assertDontSee('/public');
        $redirect = $this->call('GET', '/about.html', server: $server)->headers->get('Location');
        $this->assertSame('/about', parse_url($redirect, PHP_URL_PATH));
    }
}
