<?php

declare(strict_types=1);

use Modules\Page\AppService\IncomingPorts\PageFinderInterface;
use Modules\Page\Domain\DTO\PageBlockRead;
use Modules\Page\Domain\DTO\PageRead;
use Tests\Page\Dataset\PageSeeder;

uses(Tests\TestCase::class);

describe('Page finder tests', function (): void {
    it('find existing page by slug', function () {
        // Arrange
        $pageId = '019b8d92-99c2-70a2-98a6-052cce5de173';
        $slug = 'special';
        $title = 'Special Page';
        $date = '2026-01-05 15:00:00';
        $blockId = '019b8d93-6254-7481-940e-da6093cf1268';
        $templateBlockId = '019b8d93-008c-71ad-9546-226d026b32c6';
        $templateBlockName = 'super-block';
        $blockFields = [
            'title' => 'Super Section',
            'desc' => 'Super desc',
        ];

        /** @var PageSeeder $pageSeeder */
        $pageSeeder = $this->container->get(PageSeeder::class);

        $pageSeeder
            ->page()
            ->withSlug($slug)
            ->withTitle($title)
            ->withId($pageId)
            ->withCreatedAt(new DateTimeImmutable($date))
            ->withBlocks([
                [
                    'template' => [
                        'id' => $templateBlockId,
                        'name' => $templateBlockName,
                        'fields' => [
                            ['key' => 'title', 'type' => 'string'],
                            ['key' => 'desc', 'type' => 'string'],
                        ],
                    ],
                    'block' => [
                        'id' => $blockId,
                        'templateId' => $templateBlockId,
                        'fields' => $blockFields,
                    ],
                ],
            ])
            ->save();

        /** @var PageFinderInterface $sut */
        $sut = $this->container->get(PageFinderInterface::class);

        // Action
        $result = $sut->findBySlug('special');

        // Assert
        expect($result)->toEqual(new PageRead(
            $pageId,
            $slug,
            $title,
            'active',
            [new PageBlockRead(
                $blockId,
                $templateBlockId,
                $templateBlockName,
                $blockFields,
            )],
            $date,
            $date,
        ));
    });

    it('find existing page by id', function () {
        // Arrange
        $pageId = '019b8d92-99c2-70a2-98a6-052cce5de173';
        $slug = 'special';
        $title = 'Special Page';
        $date = '2026-01-05 15:00:00';
        $blockId = '019b8d93-6254-7481-940e-da6093cf1268';
        $templateBlockId = '019b8d93-008c-71ad-9546-226d026b32c6';
        $templateBlockName = 'super-block';
        $blockFields = [
            'title' => 'Super Section',
            'desc' => 'Super desc',
        ];

        /** @var PageFinderInterface $sut */
        $sut = $this->container->get(PageFinderInterface::class);

        // Action
        $result = $sut->findById($pageId);

        // Assert
        expect($result)->toEqual(new PageRead(
            $pageId,
            $slug,
            $title,
            'active',
            [new PageBlockRead(
                $blockId,
                $templateBlockId,
                $templateBlockName,
                $blockFields,
            )],
            $date,
            $date,
        ));
    });

});
