<?php
declare(strict_types=1);

namespace MageOS\WidgetExamples\Test\Unit\Block;

use MageOS\WidgetExamples\Block\Widget\ScheduledBanner;
use MageOS\WidgetExamples\Block\Widget\ScheduledBannerPreview;
use PHPUnit\Framework\Attributes\DataProvider;
use PHPUnit\Framework\TestCase;

class ScheduledBannerTest extends TestCase
{
    private const NOW = 1_800_000_000;

    /**
     * @return array<string, array{array<string, string>, string}>
     */
    public static function schedules(): array
    {
        $at = static fn (int $offset): string => gmdate('Y-m-d H:i', self::NOW + $offset);

        return [
            'no dates' => [[], ScheduledBanner::SHOWING],
            'started' => [['show_from' => $at(-3600)], ScheduledBanner::SHOWING],
            'not started' => [['show_from' => $at(3600)], ScheduledBanner::BEFORE],
            'between' => [['show_from' => $at(-3600), 'show_until' => $at(3600)], ScheduledBanner::SHOWING],
            'over' => [['show_until' => $at(-60)], ScheduledBanner::AFTER],
            'ends exactly now' => [['show_until' => $at(0)], ScheduledBanner::AFTER],
            'not a date: ignored' => [['show_from' => 'next sale'], ScheduledBanner::SHOWING],
        ];
    }

    /**
     * @dataProvider schedules
     * @param array<string,string> $values
     * @param string $expected
     * @return void
     */
    #[DataProvider('schedules')]
    public function testScheduleState(array $values, string $expected): void
    {
        self::assertSame($expected, $this->createBlock(ScheduledBanner::class, $values)->getScheduleState(self::NOW));
    }

    public function testTheStorefrontBlockHasNoNoteAndThePreviewSaysWhenItShows(): void
    {
        $values = ['show_from' => gmdate('Y-m-d H:i', self::NOW + 86400)];
        self::assertSame('', $this->createBlock(ScheduledBanner::class, $values)->getScheduleNote());

        $preview = $this->createPreview($values);
        self::assertStringContainsString('Not shown yet', $preview->getScheduleNote(self::NOW));
        self::assertStringContainsString(gmdate('Y-m-d H:i', self::NOW + 86400), $preview->getScheduleNote(self::NOW));

        $over = $this->createPreview(['show_until' => gmdate('Y-m-d H:i', self::NOW - 60)]);
        self::assertStringContainsString('Not shown any more', $over->getScheduleNote(self::NOW));
        self::assertSame('Shown on the storefront.', $this->createPreview([])->getScheduleNote(self::NOW));
    }

    /**
     * @param array<string,string> $values parameters; dates in UTC
     */
    private function createBlock(string $class, array $values): ScheduledBanner
    {
        return $class === ScheduledBannerPreview::class
            ? $this->createPreview($values)
            : new class ($values) extends ScheduledBanner {
                use FixedScheduleValues;
            };
    }

    /**
     * @param array<string,string> $values parameters; dates in UTC
     * @return ScheduledBannerPreview
     */
    private function createPreview(array $values): ScheduledBannerPreview
    {
        return new class ($values) extends ScheduledBannerPreview {
            use FixedScheduleValues;
        };
    }
}
