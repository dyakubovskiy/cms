<?php

declare(strict_types=1);

namespace Modules\Page\AppService\IncomingPorts;

use Modules\Page\Domain\DTO\PageRead;
use Modules\Page\Domain\Exception\PageNotFoundException;

interface PageFinderInterface
{
    /** @throws PageNotFoundException */
    public function findBySlug(string $slug): PageRead;

    /** @throws PageNotFoundException */
    public function findById(string $id): PageRead;
}
