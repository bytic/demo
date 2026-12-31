<?php

declare(strict_types=1);

namespace App\Tests;

final class AdminTest extends WebTestCase
{
    protected function setUp(): void
    {
        parent::setUp();
        $this->signIn('jane@example.com');
    }

    public function testPagesOpen(): void
    {
        foreach (['/admin', '/admin/posts', '/admin/posts?page=2', '/admin/posts/add', '/admin/comments', '/admin/users'] as $path) {
            $crawler = $this->get($path);
            $this->assertStatus(200);
            self::assertStringNotContainsString('.labels.', $crawler->filter('body')->text());
        }
    }

    public function testFilter(): void
    {
        self::assertCount(1, $this->get('/admin/posts?title=phinx')->filter('tbody tr'));
        self::assertStringContainsString('No posts found.', $this->get('/admin/posts?title=%25')->filter('body')->text());
    }

    public function testWriteEditAndDeleteAPost(): void
    {
        $title = 'Cats & "dogs" in App\\Models';
        $this->get('/admin/posts/add');
        $crawler = $this->browser->submitForm('Save', [
            'title' => $title,
            'summary' => 'A <b>summary</b>',
            'content' => 'Some *text*.',
            'published_at' => '2026-01-02T03:04',
            'tags' => 'Pets, orm, pets',
        ]);
        self::assertStringContainsString('The post is created.', $crawler->filter('body')->text());

        $slug = 'cats-dogs-in-app-models';
        $post = $this->get('/blog/posts/' . $slug);
        self::assertSame($title, $post->filter('h1')->text());
        self::assertSame(['orm', 'pets'], $post->filter('.tags a')->each(static fn ($link) => $link->text()));

        $this->browser->clickLink('Edit');
        $crawler = $this->browser->submitForm('Save', ['tags' => 'pets', 'content' => 'Other text.']);
        self::assertStringContainsString('The post is saved.', $crawler->filter('body')->text());
        $post = $this->get('/blog/posts/' . $slug);
        self::assertCount(1, $post->filter('.tags a'));
        self::assertStringContainsString('Other text.', $post->filter('.post-content')->text());

        $this->browser->clickLink('Edit');
        $crawler = $this->browser->submitForm('Delete for good');
        self::assertStringContainsString('The post is deleted.', $crawler->filter('body')->text());
        $this->get('/blog/posts/' . $slug);
        $this->assertStatus(404);
    }

    public function testRequiredFields(): void
    {
        $this->get('/admin/posts/add');
        $crawler = $this->browser->submitForm('Save', ['title' => '']);
        self::assertStringContainsString('Title is required.', $crawler->filter('body')->text());
    }

    public function testFuturePostIsHidden(): void
    {
        $this->get('/admin/posts/add');
        $this->browser->submitForm('Save', [
            'title' => 'From the future', 'summary' => 'x', 'content' => 'x', 'published_at' => '2099-01-01T00:00',
        ]);
        $this->get('/blog/posts/from-the-future');
        $this->assertStatus(200);
        $this->browser->restart();
        $this->get('/blog/posts/from-the-future');
        $this->assertStatus(404);
    }

    public function testOnlyTheAuthorChangesAPost(): void
    {
        $edit = $this->get('/blog/posts/finding-records-with-the-orm')->selectLink('Edit')->attr('href');
        $this->browser->restart();
        $this->signIn('tom@example.com');
        $this->browser->request('GET', str_starts_with($edit, 'http') ? $edit : TEST_URL . $edit);
        $this->assertStatus(403);
        $this->browser->request('POST', str_replace('/edit', '/delete', str_starts_with($edit, 'http') ? $edit : TEST_URL . $edit));
        $this->assertStatus(403);
    }

    public function testTagSuggestionsAreForAdministrators(): void
    {
        $url = $this->get('/admin/posts/add')->filter('input[name=tags]')->attr('data-symfony--ux-autocomplete--autocomplete-url-value');
        $this->get($url . '?query=sym');
        $data = json_decode($this->browser->getInternalResponse()->getContent(), true, flags: \JSON_THROW_ON_ERROR);
        self::assertSame([['value' => 'symfony', 'text' => 'symfony']], $data['results']);

        $this->browser->restart();
        $this->signIn('john@example.com');
        $this->get($url . '?query=sym');
        $this->assertStatus(403);
    }

    public function testDashboardChart(): void
    {
        $chart = $this->get('/admin')->filter('canvas[data-controller="symfony--ux-chartjs--chart"]');
        self::assertCount(1, $chart);
        self::assertStringContainsString('Finding records with the ORM: ', (string) $chart->attr('aria-label'));
    }

    public function testDeleteNeedsPostAndToken(): void
    {
        $url = $this->get('/admin/comments')->filter('tbody form')->form()->getUri();
        $count = $this->countComments();
        $this->browser->request('GET', $url);
        $this->assertStatus(403);
        $this->browser->request('POST', $url);
        $this->assertStatus(403);
        self::assertSame($count, $this->countComments());

        $this->get('/admin/comments');
        $this->browser->submitForm('Delete for good');
        self::assertSame($count - 1, $this->countComments());
    }

    public function testHelpersOfControllersAreNotPages(): void
    {
        foreach (['load-view', 'new-model', 'get-view', 'get-model'] as $action) {
            $this->get('/admin/posts/' . $action);
            $this->assertStatus(404);
        }
    }

    private function countComments(): int
    {
        return (int) $this->get('/admin')->filter('.card-stats h3')->eq(1)->text();
    }
}
