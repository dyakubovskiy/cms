<?php

declare(strict_types=1);

namespace Modules\Page;

use DI;
use DI\ContainerBuilder;
use Modules\Page\AppService\IncomingPorts\PageBlockTemplateRepositoryInterface;
use Modules\Page\AppService\IncomingPorts\PageFinderInterface;
use Modules\Page\AppService\IncomingPorts\PageRepositoryInterface;
use Modules\Page\Infrastructure\PageBlockTemplateRepository;
use Modules\Page\Infrastructure\PageFinder;
use Modules\Page\Infrastructure\PageMapper;
use Modules\Page\Infrastructure\PageRepository;
use Modules\Shared\Infrastructure\ModuleProviderInterface;

class PageProvider implements ModuleProviderInterface
{
    public static function register(ContainerBuilder $builder): void
    {
        $builder->addDefinitions([
            PageMapper::class => DI\autowire(PageMapper::class),

            PageRepositoryInterface::class => DI\autowire(PageRepository::class),
            PageBlockTemplateRepositoryInterface::class => DI\autowire(PageBlockTemplateRepository::class),
            PageFinderInterface::class => DI\autowire(PageFinder::class),
        ]);
    }
}
