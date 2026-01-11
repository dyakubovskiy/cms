<?php

declare(strict_types=1);

use Endpoints\Private\Docs\SwaggerController;
use Psr\Container\ContainerInterface;
use Slim\App;

/** @var App<ContainerInterface> $app */

$app->get('/api/v1/private/docs', SwaggerController::class);
