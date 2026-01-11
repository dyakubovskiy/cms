<?php

declare(strict_types=1);

namespace Modules\Page\Infrastructure;

use Doctrine\DBAL\Connection;
use Doctrine\DBAL\Exception;
use Modules\Page\AppService\IncomingPorts\PageBlockTemplateRepositoryInterface;
use Modules\Page\Domain\Entity\PageBlockTemplate;
use ReflectionException;

final readonly class PageBlockTemplateRepository implements PageBlockTemplateRepositoryInterface
{
    public function __construct(
        private Connection $connection,
        private PageBlockTemplateMapper $mapper,
    ) {
    }

    /**
     * @throws ReflectionException
     * @throws Exception
     */
    public function create(PageBlockTemplate $template): void
    {
        $data = $this->mapper->toArray($template);

        $this->connection->insert('pg_block_templates', $data);
    }
}
