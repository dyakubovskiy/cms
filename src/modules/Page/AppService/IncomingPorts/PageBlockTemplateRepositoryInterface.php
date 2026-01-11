<?php

declare(strict_types=1);

namespace Modules\Page\AppService\IncomingPorts;

use Modules\Page\Domain\Entity\PageBlockTemplate;

interface PageBlockTemplateRepositoryInterface
{
    public function create(PageBlockTemplate $template): void;
}
