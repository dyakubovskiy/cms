<?php

declare(strict_types=1);

namespace Modules\Page\Infrastructure;

use DateMalformedStringException;
use Doctrine\DBAL\Connection;
use Doctrine\DBAL\Exception;
use Modules\Page\AppService\IncomingPorts\PageRepositoryInterface;
use Modules\Page\Domain\Entity\Page;
use Modules\Page\Domain\VO\Id;
use Modules\Shared\Exception\ConcurrencyException;
use ReflectionException;
use Throwable;

readonly class PageRepository implements PageRepositoryInterface
{
    public function __construct(
        private Connection $connection,
        private PageMapper $mapper,
    ) {
    }

    /**
     * @throws DateMalformedStringException
     * @throws ReflectionException
     * @throws Exception
     */
    public function get(Id $pageId): ?Page
    {
        $page = $this->connection->fetchAssociative(
            'SELECT * FROM pg_pages WHERE id = :id',
            ['id' => $pageId->toString()]
        );

        if ($page === false) {
            return null;
        }

        /** @var array{
         *   id: string,
         *   slug: string,
         *   title: string,
         *   status: string,
         *   data_version: int,
         *   created_at: string,
         *   updated_at: string,
         *   status_at: string
         * } $pageData
         */
        $pageData = $page;

        $blocks = $this->connection->fetchAllAssociative(
            'SELECT * FROM pg_blocks WHERE page_id = :page_id ORDER BY created_at',
            ['page_id' => $pageId->toString()]
        );

        /** @var array<array{id: string, template_id: string, field_values: string, created_at: string}> $blocksData */
        $blocksData = $blocks;

        return $this->mapper->fromArray($pageData, $blocksData);
    }

    /**
     * @throws ReflectionException
     * @throws Throwable
     */
    public function create(Page $page): void
    {
        $page->exposeEvents();
        $data = $this->mapper->toArray($page);

        $this->connection->insert('pg_pages', [
            'id' => $data['id'],
            'slug' => $data['slug'],
            'title' => $data['title'],
            'status' => $data['status'],
            'data_version' => $data['data_version'],
            'created_at' => $data['created_at'],
            'updated_at' => $data['updated_at'],
            'status_at' => $data['status_at'],
        ]);

        foreach ($data['blocks'] as $block) {
            $this->connection->insert('pg_blocks', [
                'id' => $block['id'],
                'page_id' => $data['id'],
                'template_id' => $block['template_id'],
                'field_values' => json_encode($block['field_values']),
                'created_at' => $block['created_at'],
            ]);
        }
    }

    /**
     * @throws ReflectionException
     * @throws Throwable
     */
    public function update(Page $page): void
    {
        $page->exposeEvents();
        $data = $this->mapper->toArray($page);

        $pageId = $data['id'];
        $currentVersion = $data['data_version'];
        $newVersion = $currentVersion + 1;

        $updated = $this->connection->executeStatement(
            'UPDATE pg_pages 
             SET slug = :slug,
                 title = :title,
                 status = :status,
                 data_version = :new_version,
                 updated_at = :updated_at,
                 status_at = :status_at
             WHERE id = :id AND data_version = :current_version',
            [
                'id' => $pageId,
                'slug' => $data['slug'],
                'title' => $data['title'],
                'status' => $data['status'],
                'new_version' => $newVersion,
                'current_version' => $currentVersion,
                'updated_at' => $data['updated_at'],
                'status_at' => $data['status_at'],
            ]
        );

        if ($updated === 0) {
            throw new ConcurrencyException(
                'Data version conflict while updating ' . Page::class
            );
        }

        $this->connection->executeStatement(
            'DELETE FROM pg_blocks WHERE page_id = :page_id',
            ['page_id' => $pageId]
        );

        foreach ($data['blocks'] as $block) {
            $this->connection->insert('pg_blocks', [
                'id' => $block['id'],
                'page_id' => $pageId,
                'template_id' => $block['template_id'],
                'field_values' => json_encode($block['field_values']),
                'created_at' => $block['created_at'],
            ]);
        }
    }
}
