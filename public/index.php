<?php

declare(strict_types=1);

require __DIR__ . '/../vendor/autoload.php';

$container = require __DIR__ . '/../src/config/container.php';
$appFactory = require __DIR__ . '/../src/config/app.php';

$app = $appFactory($container);
$app->run();
