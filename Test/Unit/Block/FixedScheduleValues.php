<?php
declare(strict_types=1);

namespace MageOS\WidgetExamples\Test\Unit\Block;

/**
 * Parameters without a Magento context; UTC; dates printed as Y-m-d H:i
 */
trait FixedScheduleValues
{
    /** @param array<string, string> $values */
    public function __construct(private readonly array $values) // phpcs:ignore
    {
    }

    public function getText(string $field): string
    {
        return $this->values[$field] ?? '';
    }

    public function formatScheduleDate(int $timestamp): string
    {
        return gmdate('Y-m-d H:i', $timestamp);
    }

    protected function getTimezoneName(): string
    {
        return 'UTC';
    }
}
