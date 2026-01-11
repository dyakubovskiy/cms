<?php

declare(strict_types=1);

use DI\ContainerBuilder;
use Doctrine\DBAL\Connection;
use Doctrine\DBAL\DriverManager;
use Modules\Page\PageProvider;
use Modules\Shared\Infrastructure\TimeService;

$builder = new ContainerBuilder();

$builder->addDefinitions([
    'db.connection' => function () {
        return DriverManager::getConnection([
            'driver' => 'pdo_pgsql',
            'host' => getenv('DB_HOST') ?: throw new RuntimeException('Missing DB_HOST'),
            'port' => (int) getenv('DB_PORT') ?: throw new RuntimeException('Database port cannot be empty'),
            'dbname' => getenv('DB_NAME') ?: throw new RuntimeException('Database name cannot be empty'),
            'user' => getenv('DB_USER') ?: throw new RuntimeException('Database user cannot be empty'),
            'password' => getenv('DB_PASSWORD') ?: throw new RuntimeException('Database password cannot be empty'),
        ]);
    },
    Connection::class => DI\get('db.connection'),
    TimeService::class => DI\autowire(),
]);

$modules = [
    PageProvider::class,
];

foreach ($modules as $module) {
    $module::register($builder);
}

return $builder->build();
