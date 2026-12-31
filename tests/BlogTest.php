<?php

declare(strict_types=1);

namespace App\Tests;

use PHPUnit\Framework\Attributes\DataProvider;
use Symfony\Component\DomCrawler\Crawler;
use Symfony\Component\Process\Process;

final class BlogTest extends WebTestCase
{
    private const POST = '/blog/posts/finding-records-with-the-orm';

    #[DataProvider('publicPages')]
    public function testPublicPages(string $path): void
    {
        $this->get($path);
        $this->assertStatus(200);
    }

    /**
     * @return array<array<mixed>>
     */
    public static function publicPages(): array
    {
        return array_map(static fn ($path) => [$path], ['/', '/blog', self::POST, '/login', '/blog/rss.xml', '/api/posts', '/health']);
    }

    #[DataProvider('missingPages')]
    public function testMissingPages(string $path): void
    {
        $this->get($path);
        $this->assertStatus(404);
    }

    /**
     * @return array<array<mixed>>
     */
    public static function missingPages(): array
    {
        return array_map(static fn ($path) => [$path], ['/nope', '/blog/posts/nope', '/blog?tag=nope', '/api/posts/nope', '/api/nope']);
    }

    public function testPagination(): void
    {
        self::assertCount(5, $this->get('/blog')->filter('.post-item'));
        $crawler = $this->browser->clickLink('Older posts');
        self::assertCount(5, $crawler->filter('.post-item'));
        self::assertStringContainsString('Page 2 of', $crawler->filter('.pages')->text());
    }

    public function testTagAndSearch(): void
    {
        self::assertStringContainsString('3 posts', $this->get('/blog?tag=orm')->filter('main')->text());
        self::assertCount(1, $this->get('/blog?q=phinx')->filter('.post-item'));
        // Wildcards of LIKE are plain text
        self::assertCount(0, $this->get('/blog?q=%25%25')->filter('.post-item'));
    }

    public function testSearchIsEscaped(): void
    {
        $this->get('/blog?q=' . urlencode('"><script>alert(1)</script>'));
        self::assertStringNotContainsString('<script>alert(1)', $this->browser->getInternalResponse()->getContent());
    }

    public function testLiveSearch(): void
    {
        $component = $this->get('/blog?tag=orm&page=1')->filter('[data-live-name-value=PostSearch]');
        $crawler = $this->updateComponent($component, ['search' => 'forms']);
        $this->assertStatus(200);
        self::assertSame(['Forms that fill in your models'], $crawler->filter('.post-item h2')->each(static fn ($title) => $title->text()));

        // The filters that the browser may not change are signed
        $props = json_decode((string) $component->attr('data-live-props-value'), true, flags: \JSON_THROW_ON_ERROR);
        $this->requestComponent((string) $component->attr('data-live-url-value'), ['props' => ['tag' => 'http'] + $props]);
        $this->assertStatus(400);
    }

    public function testCommentPreviewIsSafe(): void
    {
        $this->signIn('john@example.com');
        $component = $this->get(self::POST)->filter('[data-live-name-value=CommentForm]');
        $crawler = $this->updateComponent($component, ['content' => 'Some **bold** <script>alert(1)</script>']);
        self::assertSame('bold', $crawler->filter('.comment-preview strong')->text());
        self::assertCount(0, $crawler->filter('.comment-preview script'));
    }

    public function testVisitorCannotComment(): void
    {
        self::assertCount(0, $this->get(self::POST)->filter('textarea'));
        $this->browser->request('POST', TEST_URL . self::POST . '/comment', ['content' => 'Hello there']);
        $this->assertPath('/login');
    }

    public function testCommentIsStoredAsTypedAndShownSafely(): void
    {
        $this->signIn('john@example.com');
        $this->get(self::POST);
        $crawler = $this->browser->submitForm('Publish comment', [
            'content' => 'Use App\\Models & "quotes" <script>alert(1)</script> [x](javascript:alert(1))',
        ]);

        $this->assertStatus(200);
        self::assertStringContainsString('Your comment is published.', $crawler->filter('main')->text());
        self::assertStringContainsString('Use App\\Models & "quotes" <script>alert(1)</script>', $crawler->filter('.comment')->last()->text());
        self::assertCount(0, $crawler->filter('.comment script, .comment a[href^=javascript]'));

        $log = file_get_contents(\dirname(__DIR__) . '/storage/logs/test-' . date('Y-m-d') . '.log');
        self::assertStringContainsString('Comment notification not sent: MAIL_MAILER is none.', $log);
    }

    public function testShortCommentIsRefusedAndKept(): void
    {
        $this->signIn('john@example.com');
        $this->get(self::POST);
        $crawler = $this->browser->submitForm('Publish comment', ['content' => 'a<b']);
        $this->assertStatus(422);
        self::assertStringContainsString('at least 5 characters', $crawler->filter('.alert')->text());
        self::assertSame('a<b', $crawler->filter('textarea')->text());
    }

    public function testCommentNeedsCsrfToken(): void
    {
        $this->signIn('john@example.com');
        $this->browser->request('POST', TEST_URL . self::POST . '/comment', ['content' => 'Forged comment']);
        $this->assertStatus(422);
        self::assertStringNotContainsString('Forged comment', $this->get(self::POST)->filter('main')->text());
    }

    public function testApi(): void
    {
        $this->get('/api/posts?limit=2');
        $data = json_decode($this->browser->getInternalResponse()->getContent(), true, flags: \JSON_THROW_ON_ERROR);
        self::assertCount(2, $data['posts']);
        self::assertSame(['bytic', 'symfony'], $data['posts'][0]['tags']);
    }

    public function testDigestCommand(): void
    {
        $process = new Process([\PHP_BINARY, '-d', 'variables_order=EGPCS', 'vendor/bin/bytic', 'demo:digest'], \dirname(__DIR__), TEST_ENV);
        self::assertMatchesRegularExpression('/^\d+ new comments? in the last day\.$/m', $process->mustRun()->getOutput());
    }

    public function testDigestIsScheduled(): void
    {
        $process = new Process([\PHP_BINARY, '-d', 'variables_order=EGPCS', 'vendor/bin/bytic', 'debug:scheduler'], \dirname(__DIR__), TEST_ENV);
        self::assertStringContainsString('0 7 * * *', $process->mustRun()->getOutput());
    }

    /**
     * What the browser does when the visitor types in a live component.
     *
     * @param array<string, string> $updated
     */
    private function updateComponent(Crawler $component, array $updated): Crawler
    {
        return $this->requestComponent((string) $component->attr('data-live-url-value'), [
            'props' => json_decode((string) $component->attr('data-live-props-value'), true, flags: \JSON_THROW_ON_ERROR),
            'updated' => $updated,
        ]);
    }

    /**
     * @param array<string, mixed> $data
     */
    private function requestComponent(string $url, array $data): Crawler
    {
        return $this->browser->request('POST', TEST_URL . $url, ['data' => json_encode($data, \JSON_THROW_ON_ERROR)], [], [
            'HTTP_ACCEPT' => 'application/vnd.live-component+html',
            'HTTP_X_REQUESTED_WITH' => 'XMLHttpRequest',
        ]);
    }
}
