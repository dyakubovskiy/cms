<?php

declare(strict_types=1);

use Slim\App;

/** @var App $app */

require __DIR__ . '/../endpoints/Private/Page/routes.php';
require __DIR__ . '/../endpoints/Public/Page/routes.php';
require __DIR__ . '/../endpoints/Private/Docs/routes.php';
