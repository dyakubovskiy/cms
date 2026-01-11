<?php

declare(strict_types=1);

use Endpoints\Public\Page\GetPage\GetPageController;
use Psr\Container\ContainerInterface;
use Slim\App;

/** @var App<ContainerInterface> $app */

$app->group('/api/v1/page', function ($group) {
    $group->get('/{slug}', GetPageController::class);
});
