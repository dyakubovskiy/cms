<?php

declare(strict_types=1);

namespace Modules\Shared\Infrastructure;

use DI\Container;
use DI\ContainerBuilder;

interface ModuleProviderInterface
{
    /** @param ContainerBuilder<Container> $builder */
    public static function register(ContainerBuilder $builder): void;
}
