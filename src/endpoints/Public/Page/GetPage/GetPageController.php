<?php

declare(strict_types=1);

namespace Endpoints\Public\Page\GetPage;

use JsonException;
use Modules\Page\AppService\IncomingPorts\PageFinderInterface;
use Modules\Shared\AppService\Controller;
use OpenApi\Attributes as OA;
use Psr\Http\Message\ResponseInterface;
use Psr\Http\Message\ServerRequestInterface;

#[OA\Get(
    path: '/page/{slug}',
    summary: 'Get page by slug (public)',
    tags: ['Pages'],
    parameters: [
        new OA\Parameter(
            name: 'slug',
            in: 'path',
            required: true,
            schema: new OA\Schema(type: 'string', example: 'main-page')
        )
    ],
    responses: [
        new OA\Response(
            response: 200,
            description: 'Page found',
            content: new OA\JsonContent(
                properties: [
                    new OA\Property(property: 'slug', type: 'string', example: 'main-page'),
                    new OA\Property(property: 'title', type: 'string', example: 'Main Page'),
                    new OA\Property(
                        property: 'blocks',
                        type: 'array',
                        items: new OA\Items(
                            properties: [
                                new OA\Property(property: 'name', type: 'string', example: 'hero'),
                                new OA\Property(
                                    property: 'fields',
                                    type: 'object',
                                    example: [
                                        'title' => 'Welcome',
                                        'description' => 'Best CMS'
                                    ]
                                )
                            ]
                        )
                    )
                ]
            )
        ),
        new OA\Response(
            response: 404,
            description: 'Page not found',
            content: new OA\JsonContent(
                properties: [
                    new OA\Property(property: 'error', type: 'string', example: 'Page not found')
                ]
            )
        )
    ]
)]
final class GetPageController extends Controller
{
    public function __construct(
        private readonly PageFinderInterface $finder
    ) {
    }

    /** @throws JsonException */
    public function __invoke(
        ServerRequestInterface $request,
        ResponseInterface $response,
    ): ResponseInterface {
        $slug = (string) $request->getAttribute('slug');

        $pageRead = $this->finder->findBySlug($slug);
        $pageResponse = GetPageResource::fromPageRead($pageRead);

        $response->getBody()->write(
            json_encode($pageResponse->toArray(), JSON_THROW_ON_ERROR)
        );

        return $response
            ->withHeader('Content-Type', 'application/json')
            ->withStatus(200);
    }
}
