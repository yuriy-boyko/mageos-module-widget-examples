<?php
declare(strict_types=1);

namespace MageOS\WidgetExamples\Test\Unit\Block;

use MageOS\WidgetExamples\Block\Widget\Announcement;
use MageOS\WidgetExamples\Block\Widget\Banner;
use PHPUnit\Framework\Attributes\DataProvider;
use PHPUnit\Framework\TestCase;

class AbstractWidgetTest extends TestCase
{
    /**
     * @return array<string, array{string, string}>
     */
    public static function colors(): array
    {
        return [
            'hex' => ['#1E88E5', '#1E88E5'],
            'short hex' => ['#fff', '#fff'],
            'rgba' => ['rgba(0,0,0,0.35)', 'rgba(0,0,0,0.35)'],
            'rgb spaces' => ['rgb( 10, 20 , 30 )', 'rgb( 10, 20 , 30 )'],
            'style injection' => ['red; background: url(x)', ''],
            'expression' => ['#fff;}</style><script>', ''],
            'name' => ['red', ''],
            'empty' => ['', ''],
        ];
    }

    /**
     * @dataProvider colors
     * @param string $color
     * @param string $expected
     * @return void
     */
    #[DataProvider('colors')]
    public function testGetSafeColor(string $color, string $expected): void
    {
        self::assertSame($expected, $this->createBlock([])->getSafeColor($color));
    }

    public function testOptionsFlagsAndNumbers(): void
    {
        $block = $this->createBlock(
            ['position' => 'center', 'bad' => 'x" onload="', 'yes' => '1', 'no' => '0', 'empty' => '', 'n' => '99']
        );

        self::assertSame('center', $block->getOption('position', ['left', 'center'], 'left'));
        self::assertSame('left', $block->getOption('bad', ['left', 'center'], 'left'));
        self::assertTrue($block->getFlag('yes'));
        self::assertFalse($block->getFlag('no', true));
        self::assertTrue($block->getFlag('empty', true));
        self::assertSame(10, $block->getNumber('n', 1, 10, 5));
        self::assertSame(5, $block->getNumber('empty', 1, 10, 5));
        self::assertMatchesRegularExpression('/^mwe-[a-f0-9]{10}-track$/', $block->getElementId('track'));
        self::assertSame($block->getElementId('track'), $block->getElementId('track'));
    }

    public function testAnnouncementIsFixedOnlyForTheKnownValue(): void
    {
        $announcement = static fn (string $position): Announcement => new class ($position) extends Announcement {
            public function __construct(private readonly string $position) // phpcs:ignore
            {
            }

            public function getText(string $field): string
            {
                return $field === 'position' ? $this->position : '';
            }
        };

        self::assertTrue($announcement('fixed')->isFixed());
        self::assertFalse($announcement('inline')->isFixed());
        self::assertFalse($announcement('sticky')->isFixed());
    }

    /**
     * A widget block whose parameters are the given values (no Magento context needed)
     *
     * @param array<string,string> $values
     */
    private function createBlock(array $values): Banner
    {
        return new class ($values) extends Banner {
            /** @param array<string,string> $values */
            public function __construct(private readonly array $values) // phpcs:ignore
            {
            }

            public function getText(string $field): string
            {
                return $this->values[$field] ?? '';
            }
        };
    }
}
