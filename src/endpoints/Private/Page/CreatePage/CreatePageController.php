<?php

declare(strict_types=1);

namespace Endpoints\Private\Page\CreatePage;

use Modules\Page\AppService\IncomingPorts\CreatePage\CreatePageCommand;
use Modules\Page\AppService\IncomingPorts\CreatePage\CreatePageHandler;
use Modules\Shared\AppService\Controller;
use Modules\Shared\Infrastructure\TimeService;
use OpenApi\Attributes as OA;
use Psr\Http\Message\ResponseInterface;
use Psr\Http\Message\ServerRequestInterface;
use Throwable;

#[OA\Post(
    path: '/private/page',
    summary: 'Create a new page',
    requestBody: new OA\RequestBody(
        required: true,
        content: new OA\JsonContent(ref: '#/components/schemas/CreatePageRequest')
    ),
    tags: ['Pages'],
    responses: [
        new OA\Response(
            response: 201,
            description: 'Page created successfully'
        ),
        new OA\Response(
            response: 422,
            description: 'Validation error',
            content: new OA\JsonContent(
                properties: [
                    new OA\Property(property: 'error', type: 'string', example: 'Validation failed')
                ]
            )
        )
    ]
)]
final class CreatePageController extends Controller
{
    public function __construct(
        private readonly CreatePageHandler $handler,
        private readonly TimeService $timeService,
    ) {
    }

    /** @throws Throwable */
    public function __invoke(
        ServerRequestInterface $request,
        ResponseInterface $response,
    ): ResponseInterface {
        /** @var CreatePageRequest $dto */
        $dto = $request->getAttribute(CreatePageRequest::class);

        $this->handler->handle(new CreatePageCommand(
            $dto->title,
            $dto->slug,
            $this->timeService->getCurrent(),
        ));

        return $response->withStatus(201);
    }
}
