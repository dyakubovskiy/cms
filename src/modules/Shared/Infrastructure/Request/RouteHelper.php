<?php

declare(strict_types=1);

namespace Modules\Shared\Infrastructure\Request;

use Slim\Interfaces\RouteInterface;

final class RouteHelper
{
    /**  @param class-string<ValidatedRequest> $requestClass */
    public static function withValidation(
        RouteInterface $route,
        string $requestClass
    ): RouteInterface {
        return $route->add(new RequestValidationMiddleware($requestClass));
    }
}
