<?php

declare(strict_types=1);

namespace Modules\Page\AppService\IncomingPorts\CreatePage;

use Doctrine\DBAL\Connection;
use Modules\Page\AppService\IncomingPorts\PageRepositoryInterface;
use Modules\Page\Domain\Entity\Page;
use Modules\Page\Domain\VO\Id;
use Modules\Page\Domain\VO\Slug;
use Modules\Shared\AppService\Command;
use Modules\Shared\AppService\Handler;

/** @extends Handler<CreatePageCommand> */
readonly class CreatePageHandler extends Handler
{
    public function __construct(
        Connection $connection,
        private PageRepositoryInterface $repository,
    ) {
        parent::__construct($connection);
    }

    protected function doHandle(Command $command): void
    {
        $this->repository->create(new Page(
            Id::generate(),
            new Slug($command->slug),
            $command->title,
            $command->createdAt,
        ));
    }
}
