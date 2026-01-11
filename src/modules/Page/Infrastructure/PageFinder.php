<?php

declare(strict_types=1);

namespace Modules\Page\Infrastructure;

use Doctrine\DBAL\Connection;
use Doctrine\DBAL\Exception;
use Modules\Page\AppService\IncomingPorts\PageFinderInterface;
use Modules\Page\Domain\DTO\PageBlockRead;
use Modules\Page\Domain\DTO\PageRead;
use Modules\Page\Domain\Exception\PageNotFoundException;

final readonly class PageFinder implements PageFinderInterface
{
    public function __construct(
        private Connection $connection
    ) {
    }

    /**
     * @throws PageNotFoundException
     * @throws Exception
     */
    public function findBySlug(string $slug): PageRead
    {
        $pageData = $this->connection->fetchAssociative(
            'SELECT 
                id,
                slug,
                title,
                status,
                created_at,
                updated_at
             FROM pg_pages 
             WHERE slug = :slug',
            ['slug' => $slug]
        );

        if ($pageData === false) {
            throw PageNotFoundException::withSlug($slug);
        }

        $blocks = $this->fetchBlocks($pageData['id']);

        return new PageRead(
            $pageData['id'],
            $pageData['slug'],
            $pageData['title'],
            $pageData['status'],
            $blocks,
            $pageData['created_at'],
            $pageData['updated_at'],
        );
    }

    /**
     * @throws PageNotFoundException
     * @throws Exception
     */
    public function findById(string $id): PageRead
    {
        $pageData = $this->connection->fetchAssociative(
            'SELECT 
                id,
                slug,
                title,
                status,
                created_at,
                updated_at
             FROM pg_pages 
             WHERE id = :id',
            ['id' => $id]
        );

        if ($pageData === false) {
            throw PageNotFoundException::withId($id);
        }

        $blocks = $this->fetchBlocks($id);

        return new PageRead(
            $pageData['id'],
            $pageData['slug'],
            $pageData['title'],
            $pageData['status'],
            $blocks,
            $pageData['created_at'],
            $pageData['updated_at'],
        );
    }

    /**
     * @return array<PageBlockRead>
     * @throws Exception
     */
    private function fetchBlocks(string $pageId): array
    {
        $blocksData = $this->connection->fetchAllAssociative(
            'SELECT 
                b.id,
                b.template_id,
                b.field_values,
                bt.name AS template_name
             FROM pg_blocks b
             INNER JOIN pg_block_templates bt ON b.template_id = bt.id
             WHERE b.page_id = :page_id
             ORDER BY b.created_at ASC',
            ['page_id' => $pageId]
        );

        return array_map(
            fn (array $blockData) => new PageBlockRead(
                $blockData['id'],
                $blockData['template_id'],
                $blockData['template_name'],
                json_decode($blockData['field_values'], true)
            ),
            $blocksData
        );
    }
}
