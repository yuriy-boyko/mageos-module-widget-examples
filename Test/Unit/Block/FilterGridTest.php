<?php
declare(strict_types=1);

namespace MageOS\WidgetExamples\Test\Unit\Block;

use MageOS\WidgetExamples\Block\Widget\FilterGrid;
use PHPUnit\Framework\TestCase;

class FilterGridTest extends TestCase
{
    public function testFiltersAndTheValuesOfAnItem(): void
    {
        $block = $this->createBlock([
            'repeatable_filter1' => [
                ['_id' => 'r1', 'title' => 'Red'],
                ['_id' => 'r2', 'title' => ' '],
                ['title' => 'Saved before rows had ids'],
            ],
            'repeatable_filter2' => [['_id' => 'r1', 'title' => 'Large']],
        ]);

        self::assertSame([
            ['key' => 'filter1', 'label' => 'filter1_label', 'values' => [['id' => 'filter1-r1', 'title' => 'Red']]],
            ['key' => 'filter2', 'label' => 'filter2_label', 'values' => [['id' => 'filter2-r1', 'title' => 'Large']]],
        ], $block->getFilters());
        self::assertSame([['id' => 'filter1-r1', 'title' => 'Red']], $block->getItemValues(['filter1' => 'r1,r2,r9']));
        self::assertSame(
            ['Red', 'Large'],
            array_column($block->getItemValues(['filter1' => 'r1', 'filter2' => 'r1']), 'title')
        );
        self::assertSame([], $block->getItemValues([]));
        self::assertSame([], $this->createBlock([])->getFilters());
    }

    /**
     * The block without its constructor (the parameters come from $rows)
     *
     * @param array<string, list<array<string, string>>> $rows
     * @return FilterGrid
     */
    private function createBlock(array $rows): FilterGrid
    {
        return new class ($rows) extends FilterGrid {
            /**
             * @param array<string, list<array<string, string>>> $rows
             */
            public function __construct(private readonly array $rows) // phpcs:ignore
            {
            }

            public function getText(string $field): string
            {
                return $field;
            }

            public function getRepeatableField(string $name): array
            {
                return $this->rows[$name] ?? [];
            }
        };
    }
}
