<?php

declare(strict_types=1);

use Endpoints\Private\Page\CreatePage\CreatePageController;
use Endpoints\Private\Page\CreatePage\CreatePageRequest;
use Modules\Shared\Infrastructure\Request\RouteHelper;
use Psr\Container\ContainerInterface;
use Slim\App;

/** @var App<ContainerInterface> $app */

$app->group('/api/v1/private/page', function ($group) {
    RouteHelper::withValidation($group->post('', CreatePageController::class), CreatePageRequest::class);
});
