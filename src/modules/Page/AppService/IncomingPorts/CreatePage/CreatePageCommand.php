<?php

declare(strict_types=1);

namespace Modules\Page\AppService\IncomingPorts\CreatePage;

use DateTimeImmutable;
use Modules\Shared\AppService\Command;

readonly class CreatePageCommand extends Command
{
    public function __construct(
        public string $title,
        public string $slug,
        public DateTimeImmutable $createdAt,
    ) {
    }
}
