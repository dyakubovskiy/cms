<?php

declare(strict_types=1);

namespace Modules\Page\Infrastructure;

use DateMalformedStringException;
use DateTimeImmutable;
use Modules\Page\Domain\Entity\Page;
use Modules\Page\Domain\Entity\PageBlock;
use Modules\Page\Domain\VO\Id;
use Modules\Page\Domain\VO\PageStatus;
use Modules\Page\Domain\VO\Slug;
use ReflectionClass;
use ReflectionException;

final class PageMapper
{
    /**
     * @return array{
     *     id: string,
     *     slug: string,
     *     title: string,
     *     status: string,
     *     data_version: int,
     *     created_at: string,
     *     updated_at: string,
     *     status_at: string,
     *     blocks: array<array{
     *         id: string,
     *         template_id: string,
     *         field_values: array<string, mixed>,
     *         created_at: string
     *     }>
     * }
     * @throws ReflectionException
     */
    public function toArray(Page $page): array
    {
        $pageReflection = new ReflectionClass($page);
        $blocks = $this->getPageProperty($pageReflection, $page, 'blocks');

        return [
            'id' => $this->getPageProperty($pageReflection, $page, 'id')->toString(),
            'slug' => $this->getPageProperty($pageReflection, $page, 'slug')->toString(),
            'title' => $this->getPageProperty($pageReflection, $page, 'title'),
            'status' => $this->getPageProperty($pageReflection, $page, 'status')->value,
            'data_version' => $this->getPageProperty($pageReflection, $page, 'dataVersion'),
            'created_at' => $this->getPageProperty($pageReflection, $page, 'createdAt')->format('Y-m-d H:i:s'),
            'updated_at' => $this->getPageProperty($pageReflection, $page, 'updatedAt')->format('Y-m-d H:i:s'),
            'status_at' => $this->getPageProperty($pageReflection, $page, 'statusAt')->format('Y-m-d H:i:s'),
            'blocks' => $this->blocksToArray($blocks),
        ];
    }

    /**
     * @param array{
     *     id: string,
     *     slug: string,
     *     title: string,
     *     status: string,
     *     data_version: int,
     *     created_at: string,
     *     updated_at: string,
     *     status_at: string
     * } $pageData
     * @param array<array{
     *     id: string,
     *     template_id: string,
     *     field_values: string,
     *     created_at: string
     * }> $blocksData
     * @throws DateMalformedStringException
     * @throws ReflectionException
     */
    public function fromArray(array $pageData, array $blocksData): Page
    {
        $blocks = array_map(
            fn (array $blockData) => new PageBlock(
                new Id($blockData['id']),
                new Id($blockData['template_id']),
                json_decode($blockData['field_values'], true),
                new DateTimeImmutable($blockData['created_at'])
            ),
            $blocksData
        );

        $page = new Page(
            new Id($pageData['id']),
            new Slug($pageData['slug']),
            $pageData['title'],
            new DateTimeImmutable($pageData['created_at'])
        );

        $this->hydratePageState($page, $pageData, $blocks);
        $page->exposeEvents();

        return $page;
    }

    /**
     * @param array<PageBlock> $blocks
     * @return array<array{
     *     id: string,
     *     template_id: string,
     *     field_values: array<string, mixed>,
     *     created_at: string
     * }>
     * @throws ReflectionException
     */
    private function blocksToArray(array $blocks): array
    {
        return array_map(function (PageBlock $block) {
            $blockReflection = new ReflectionClass($block);

            return [
                'id' => $this->getBlockProperty($blockReflection, $block, 'id')->toString(),
                'template_id' => $this->getBlockProperty($blockReflection, $block, 'templateId')->toString(),
                'field_values' => $this->getBlockProperty($blockReflection, $block, 'fieldValues'),
                'created_at' => $this->getBlockProperty($blockReflection, $block, 'createdAt')->format('Y-m-d H:i:s'),
            ];
        }, $blocks);
    }

    /**
     * @param Page $page
     * @param array{
     *     id: string,
     *     slug: string,
     *     title: string,
     *     status: string,
     *     data_version: int,
     *     created_at: string,
     *     updated_at: string,
     *     status_at: string
     * } $pageData
     * @param array<PageBlock> $blocks
     * @return void
     * @throws DateMalformedStringException
     * @throws ReflectionException
     */
    private function hydratePageState(Page $page, array $pageData, array $blocks): void
    {
        $reflection = new ReflectionClass($page);

        $this->setPageProperty($reflection, $page, 'status', PageStatus::fromString($pageData['status']));
        $this->setPageProperty($reflection, $page, 'dataVersion', (int) $pageData['data_version']);
        $this->setPageProperty($reflection, $page, 'updatedAt', new DateTimeImmutable($pageData['updated_at']));
        $this->setPageProperty($reflection, $page, 'statusAt', new DateTimeImmutable($pageData['status_at']));
        $this->setPageProperty($reflection, $page, 'blocks', $blocks);
    }

    /**
     * @param ReflectionClass<Page> $reflection
     * @param Page $object
     * @param string $propertyName
     * @return mixed
     * @throws ReflectionException
     */
    private function getPageProperty(ReflectionClass $reflection, Page $object, string $propertyName): mixed
    {
        $property = $reflection->getProperty($propertyName);
        $property->setAccessible(true);
        return $property->getValue($object);
    }

    /**
     * @param ReflectionClass<Page> $reflection
     * @param Page $object
     * @param string $propertyName
     * @param mixed $value
     * @return void
     * @throws ReflectionException
     */
    private function setPageProperty(ReflectionClass $reflection, Page $object, string $propertyName, mixed $value): void
    {
        $property = $reflection->getProperty($propertyName);
        $property->setValue($object, $value);
    }

    /**
     * @param ReflectionClass<PageBlock> $reflection
     * @param PageBlock $object
     * @param string $propertyName
     * @return mixed
     * @throws ReflectionException
     */
    private function getBlockProperty(ReflectionClass $reflection, PageBlock $object, string $propertyName): mixed
    {
        $property = $reflection->getProperty($propertyName);
        return $property->getValue($object);
    }
}
