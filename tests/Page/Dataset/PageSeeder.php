<?php

declare(strict_types=1);

namespace Tests\Page\Dataset;

use DateTimeImmutable;
use Doctrine\DBAL\Connection;
use LogicException;
use Modules\Page\AppService\IncomingPorts\PageBlockTemplateRepositoryInterface;
use Modules\Page\AppService\IncomingPorts\PageRepositoryInterface;
use Modules\Page\Domain\Entity\Page;
use Modules\Page\Domain\Entity\PageBlock;
use Modules\Page\Domain\Entity\PageBlockTemplate;
use Modules\Page\Domain\VO\Id;

final class PageSeeder
{
    private ?PageBuilder $pageBuilder = null;

    /** @var array<string, true> */
    private array $createdTemplateIds = [];

    public function __construct(
        private readonly Connection $connection,
        private readonly PageRepositoryInterface $pageRepository,
        private readonly PageBlockTemplateRepositoryInterface $templateRepository,
    ) {
    }

    public function page(): self
    {
        $this->pageBuilder = PageBuilder::make();
        return $this;
    }

    public function withId(string $id): self
    {
        $this->ensurePageBuilder();
        $this->pageBuilder->withId(Id::fromString($id));
        return $this;
    }

    public function withSlug(string $slug): self
    {
        $this->ensurePageBuilder();
        $this->pageBuilder->withSlug($slug);
        return $this;
    }

    public function withTitle(string $title): self
    {
        $this->ensurePageBuilder();
        $this->pageBuilder->withTitle($title);
        return $this;
    }

    public function withCreatedAt(DateTimeImmutable $createdAt): self
    {
        $this->ensurePageBuilder();
        $this->pageBuilder->withCreatedAt($createdAt);
        return $this;
    }

    /**
     * @param array<int, array{
     *   template: array{
     *     id: string,
     *     name: string,
     *     fields: array<int, array{key: string, type: string}>
     *   },
     *   block: array{
     *     id: string,
     *     templateId: string,
     *     fields: array<string, mixed>
     *   }
     * }> $definitions
     */
    public function withBlocks(array $definitions): self
    {
        $this->ensurePageBuilder();

        foreach ($definitions as $definition) {
            $this->createTemplateIfNeeded($definition['template']);
            $block = $this->createBlock($definition['block']);

            $this->pageBuilder->withPageBlock($block);
        }

        return $this;
    }

    public function save(): Page
    {
        $this->ensurePageBuilder();

        $page = $this->pageBuilder->build();
        $this->pageRepository->create($page);

        $this->pageBuilder = null;
        $this->createdTemplateIds = [];

        return $page;
    }

    /**
     * @param array{
     *   id: string,
     *   name: string,
     *   fields: array<int, array{key: string, type: string}>
     * } $data
     */
    private function createTemplateIfNeeded(array $data): void
    {
        if (isset($this->createdTemplateIds[$data['id']])) {
            return;
        }

        $template = new PageBlockTemplate(
            Id::fromString($data['id']),
            $data['name'],
            $data['fields'],
            new DateTimeImmutable(),
            new DateTimeImmutable(),
        );

        $this->templateRepository->create($template);

        $this->createdTemplateIds[$data['id']] = true;
    }

    /**
     * @param array{
     *   id: string,
     *   templateId: string,
     *   fields: array<string, mixed>
     * } $data
     */
    private function createBlock(array $data): PageBlock
    {
        return new PageBlock(
            Id::fromString($data['id']),
            Id::fromString($data['templateId']),
            $data['fields'],
            new DateTimeImmutable(),
        );
    }

    private function ensurePageBuilder(): void
    {
        if ($this->pageBuilder === null) {
            throw new LogicException('Call page() first');
        }
    }
}
