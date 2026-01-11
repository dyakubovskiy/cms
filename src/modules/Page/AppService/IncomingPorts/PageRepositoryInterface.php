<?php

declare(strict_types=1);

namespace Modules\Page\AppService\IncomingPorts;

use Modules\Page\Domain\Entity\Page;
use Modules\Page\Domain\VO\Id;

interface PageRepositoryInterface
{
    public function get(Id $pageId): ?Page;

    public function create(Page $page): void;

    public function update(Page $page): void;
}
