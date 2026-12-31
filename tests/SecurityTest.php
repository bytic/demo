<?php

declare(strict_types=1);

namespace App\Tests;

use PHPUnit\Framework\Attributes\DataProvider;

final class SecurityTest extends WebTestCase
{
    public function testWrongPassword(): void
    {
        $this->signIn('jane@example.com', 'dog');
        $this->assertStatus(422);
        $this->get('/admin');
        $this->assertPath('/login?target=/admin');
    }

    public function testUnknownUser(): void
    {
        $this->signIn('nobody@example.com');
        $this->assertStatus(422);
    }

    public function testLoginGoesBackToThePageAndChangesTheSessionId(): void
    {
        $this->get('/admin/posts');
        $before = $this->browser->getCookieJar()->get('BYTICDEMO')?->getValue();
        $this->browser->submitForm('Sign in', ['email' => 'jane@example.com', 'password' => 'kitten']);
        $this->assertPath('/admin/posts');
        self::assertNotSame($before, $this->browser->getCookieJar()->get('BYTICDEMO')->getValue());
    }

    #[DataProvider('foreignTargets')]
    public function testLoginDoesNotLeaveTheSite(string $target): void
    {
        $this->get('/login?target=' . urlencode($target));
        $this->browser->followRedirects(false);
        $this->browser->submitForm('Sign in', ['email' => 'john@example.com', 'password' => 'kitten']);
        self::assertSame('/blog', $this->browser->getInternalResponse()->getHeader('Location'));
    }

    /**
     * @return array<array<mixed>>
     */
    public static function foreignTargets(): array
    {
        return [['https://example.com/'], ['//example.com'], ['/\\example.com'], ["/\t/example.com"]];
    }

    public function testSignOut(): void
    {
        $this->signIn('jane@example.com');
        // Another site can make the browser open a link, so a link must not sign anyone out
        $this->get('/logout');
        $this->assertStatus(403);
        $this->get('/blog');
        $this->browser->submitForm('Sign out');
        $this->get('/admin');
        $this->assertPath('/login?target=/admin');
    }

    public function testUserCannotOpenTheAdmin(): void
    {
        $this->signIn('john@example.com');
        foreach (['/admin', '/admin/posts', '/admin/posts/add', '/admin/comments', '/admin/users'] as $path) {
            $this->get($path);
            $this->assertStatus(403);
        }
    }

    public function testProfile(): void
    {
        $this->signIn('john@example.com');
        $this->get('/profile');
        $crawler = $this->browser->submitForm('Save', ['email' => 'jane@example.com']);
        self::assertStringContainsString('Another account uses this', $crawler->filter('main')->text());
        $crawler = $this->browser->submitForm('Save', ['last_name' => "O'Doe", 'email' => 'john@example.com']);
        self::assertStringContainsString('Your profile is saved.', $crawler->filter('main')->text());
        self::assertSame("O'Doe", $crawler->filter('[name=last_name]')->attr('value'));
    }
}
