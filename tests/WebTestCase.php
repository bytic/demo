<?php

declare(strict_types=1);

namespace App\Tests;

use PHPUnit\Framework\TestCase;
use Symfony\Component\BrowserKit\HttpBrowser;
use Symfony\Component\DomCrawler\Crawler;
use Symfony\Component\HttpClient\HttpClient;

abstract class WebTestCase extends TestCase
{
    protected HttpBrowser $browser;

    protected function setUp(): void
    {
        $this->browser = new HttpBrowser(HttpClient::create());
    }

    protected function get(string $path): Crawler
    {
        return $this->browser->request('GET', TEST_URL . $path);
    }

    protected function signIn(string $email, string $password = 'kitten'): Crawler
    {
        $this->get('/login');

        return $this->browser->submitForm('Sign in', ['email' => $email, 'password' => $password]);
    }

    protected function assertStatus(int $status): void
    {
        $response = $this->browser->getInternalResponse();
        self::assertSame($status, $response->getStatusCode(), $this->browser->getInternalRequest()->getUri() . ' ' . (new Crawler($response->getContent()))->filter('title')->text(''));
    }

    protected function assertPath(string $path): void
    {
        self::assertSame(TEST_URL . $path, $this->browser->getInternalRequest()->getUri());
    }
}
