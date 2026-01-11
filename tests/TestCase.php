<?php

declare(strict_types=1);

namespace Tests;

use Dotenv\Dotenv;
use PHPUnit\Framework\TestCase as BaseTestCase;
use Psr\Container\ContainerInterface;
use Tests\Helpers\AggregateReflectionTrait;
use Tests\Helpers\HttpTestTrait;

abstract class TestCase extends BaseTestCase
{
    use AggregateReflectionTrait;
    use HttpTestTrait;

    protected ContainerInterface $container;

    protected function setUp(): void
    {
        parent::setUp();

        if (file_exists(__DIR__ . '/../.env')) {
            Dotenv::createImmutable(dirname(__DIR__))->load();
        }

        $this->container = (require __DIR__ . '/../src/config/container.php');
    }
}
