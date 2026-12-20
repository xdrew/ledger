<?php

declare(strict_types=1);

namespace App\Showcase;

use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;

/**
 * The picture a chat or a social network shows when the showcase link is shared.
 * The app serves no static files (RoadRunner runs PHP only), so the one image
 * the page needs is an action, like the page itself.
 */
final readonly class OgImageAction
{
    #[Route('/og.png', name: 'showcase_og_image', methods: ['GET'])]
    public function __invoke(): Response
    {
        $png = file_get_contents(__DIR__ . '/og.png');
        if ($png === false) {
            throw new \RuntimeException('Showcase preview image is missing.');
        }

        return new Response($png, Response::HTTP_OK, ['Content-Type' => 'image/png', 'Cache-Control' => 'public, max-age=86400']);
    }
}
