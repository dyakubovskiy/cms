<?php

declare(strict_types=1);

use Modules\Page\AppService\IncomingPorts\PageBlockTemplateRepositoryInterface;
use Modules\Page\AppService\IncomingPorts\PageRepositoryInterface;
use Modules\Page\Domain\Entity\Page;
use Modules\Page\Domain\Entity\PageBlock;
use Modules\Page\Domain\Entity\PageBlockTemplate;
use Modules\Page\Domain\VO\Id;
use Modules\Page\Domain\VO\Slug;
use Tests\Page\Dataset\PageSeeder;

uses(Tests\TestCase::class);

describe('Page repository tests', function () {
    it('create and extract same page', function () {
        // Arrange
        /** @var PageRepositoryInterface $sut */
        $sut = $this->container->get(PageRepositoryInterface::class);
        $pageId = Id::fromString('019b83d3-4270-70ef-8812-062f45c950e6');

        $page = new Page(
            $pageId,
            new Slug('main-page'),
            'Main page of site',
            new DateTimeImmutable('2026-01-03 15:00:00'),
        );

        // Action
        $sut->create($page);
        $extracted = $sut->get($pageId);

        // Assert
        expect($extracted)->toEqual($page);
    });

    it('update and extract same page', function () {
        // Arrange
        $date = new DateTimeImmutable('2026-01-03 15:00:00');

        /** @var PageBlockTemplateRepositoryInterface $pageBlockTemplateRepo */
        $pageBlockTemplateRepo = $this->container->get(PageBlockTemplateRepositoryInterface::class);
        $pageBlockTemplateId = Id::fromString('019b8522-19b8-7eee-a620-41ef80cfd9e5');
        $pageBlockTemplateRepo->create(new PageBlockTemplate(
            $pageBlockTemplateId,
            'First Template Block',
            [],
            $date,
            $date,
        ));

        /** @var PageSeeder $pageSeeder */
        $pageSeeder = $this->container->get(PageSeeder::class);

        $page = $pageSeeder
            ->page()
            ->withSlug('second-page')
            ->withTitle('Second Page')
            ->withId('019b8d7d-7dd6-7d56-86f0-8fe387396b53')
            ->withCreatedAt(new DateTimeImmutable('2026-01-03 15:00:00'))
            ->save();

        $page->addPageBlocks(
            [
            new PageBlock(
                Id::fromString('019b842d-1550-79e0-a697-417d815de5a3'),
                $pageBlockTemplateId,
                [],
                $date,
            )],
            $date,
        );
        $page->exposeEvents();

        /** @var PageRepositoryInterface $sut */
        $sut = $this->container->get(PageRepositoryInterface::class);

        // Action
        $sut->update($page);

        // Assert
        $extracted = $sut->get(Id::fromString('019b8d7d-7dd6-7d56-86f0-8fe387396b53'));
        $this->setAggregateProperty($page, 'dataVersion', 2);

        expect($extracted)->toEqual($page);
    });
});
