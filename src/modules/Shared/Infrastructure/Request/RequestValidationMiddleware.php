<?php

declare(strict_types=1);

namespace Modules\Shared\Infrastructure\Request;

use InvalidArgumentException;
use Laminas\Diactoros\Response\JsonResponse;
use Psr\Http\Message\ResponseInterface;
use Psr\Http\Message\ServerRequestInterface;
use Psr\Http\Server\MiddlewareInterface;
use Psr\Http\Server\RequestHandlerInterface;

final readonly class RequestValidationMiddleware implements MiddlewareInterface
{
    public function __construct(
        private string $dtoClass
    ) {
    }

    public function process(
        ServerRequestInterface $request,
        RequestHandlerInterface $handler
    ): ResponseInterface {
        if (!is_subclass_of($this->dtoClass, ValidatedRequest::class)) {
            return $handler->handle($request);
        }

        try {
            $dto = $this->dtoClass::fromArray(
                (array) $request->getParsedBody()
            );

            $request = $request->withAttribute($this->dtoClass, $dto);

        } catch (InvalidArgumentException $e) {
            return new JsonResponse(
                ['error' => $e->getMessage()],
                422
            );
        }

        return $handler->handle($request);
    }
}
