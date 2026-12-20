<?php

declare(strict_types=1);

namespace App\Tests\Functional\Api;

use App\Tests\Functional\ApiTestCase;
use PHPUnit\Framework\Attributes\Test;

final class ShowcasePagesTest extends ApiTestCase
{
    #[Test]
    public function thePlaygroundIsServedWithoutAKey(): void
    {
        $this->get('/', withKey: false);

        self::assertSame(200, $this->statusCode());
        self::assertStringContainsString('text/html', (string) $this->client->getResponse()->headers->get('Content-Type'));
        $html = (string) $this->client->getResponse()->getContent();
        self::assertStringContainsString('ledger-core', $html);
        self::assertStringContainsString('Double-spend race', $html);
        self::assertStringContainsString('the journal', $html);
        // a reader with no engineering background is told what this is and what happened, in plain words
        self::assertStringContainsString('keeps track of who has how much', $html);
        self::assertStringContainsString('what just happened', $html);
        self::assertStringContainsString('For engineers', $html);
        // the interactive diagram of one request's path, with the engineering diagram as a second view
        self::assertStringContainsString('Simple view', $html);
        self::assertStringContainsString('The record book', $html);
        self::assertStringContainsString('Engineer view', $html);
    }

    #[Test]
    public function theDocsPageIsServedWithoutAKey(): void
    {
        $this->get('/api/docs', withKey: false);

        self::assertSame(200, $this->statusCode());
        self::assertStringContainsString('text/html', (string) $this->client->getResponse()->headers->get('Content-Type'));
        self::assertStringContainsString('/api/openapi.json', (string) $this->client->getResponse()->getContent());
    }

    #[Test]
    public function theOpenApiDocumentCoversTheEventEndpoints(): void
    {
        $this->get('/api/openapi.json', withKey: false);

        self::assertSame(200, $this->statusCode());
        $paths = $this->json()['paths'] ?? null;
        self::assertIsArray($paths);
        self::assertArrayHasKey('/api/accounts/{id}/events', $paths);
        self::assertArrayHasKey('/api/transfers/{id}/events', $paths);
    }

    #[Test]
    public function thePageSaysWhoseWorkItIsAndOffersTheOnePressTour(): void
    {
        $this->client->request('GET', '/');

        $html = (string) $this->client->getResponse()->getContent();
        self::assertStringContainsString('Built by', $html);
        self::assertStringContainsString('https://avelent.work', $html);
        self::assertStringContainsString('Play the whole story', $html);
        self::assertStringContainsString('never spent twice', $html);
        self::assertStringContainsString('property="og:image" content="https://ledger.avelent.work/og.png"', $html);
    }

    #[Test]
    public function theLinkPreviewPictureIsServedWithoutAKey(): void
    {
        $this->client->request('GET', '/og.png');

        $response = $this->client->getResponse();
        self::assertSame(200, $response->getStatusCode());
        self::assertSame('image/png', $response->headers->get('Content-Type'));
        self::assertStringStartsWith("\x89PNG", (string) $response->getContent());
    }
}
