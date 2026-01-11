<?php

declare(strict_types=1);

namespace Endpoints\Private\Docs;

use Psr\Http\Message\ResponseInterface;
use Psr\Http\Message\ServerRequestInterface;
use RuntimeException;

final readonly class SwaggerController
{
    public function __invoke(
        ServerRequestInterface $request,
        ResponseInterface $response,
    ): ResponseInterface {
        $htmlPath = __DIR__ . '../../../../../public/swagger-ui/index.html';

        $html = file_get_contents($htmlPath);

        if (false === $html) {
            throw new RuntimeException('Unable to load swagger UI.');
        }

        $response->getBody()->write($html);
        return $response->withHeader('Content-Type', 'text/html');
    }
}
