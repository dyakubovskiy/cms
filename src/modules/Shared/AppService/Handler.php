<?php

declare(strict_types=1);

namespace Modules\Shared\AppService;

use Doctrine\DBAL\Connection;
use Throwable;

/** @template TCommand of Command */
abstract readonly class Handler
{
    public function __construct(
        protected Connection $connection
    ) {
    }

    /**
     * @param TCommand $command
     * @throws Throwable
     */
    abstract protected function doHandle(Command $command): void;

    /**
     * @param TCommand $command
     * @throws Throwable
     */
    public function handle(Command $command): void
    {
        $this->connection->transactional(function () use ($command) {
            $this->doHandle($command);
        });
    }
}
