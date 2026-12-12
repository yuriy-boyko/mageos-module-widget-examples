<?php
declare(strict_types=1);

namespace MageOS\WidgetExamples\Block\Widget;

use Magento\Framework\Stdlib\DateTime\TimezoneInterface;
use Magento\Framework\View\Element\Template\Context;
use Magento\Store\Model\ScopeInterface;
use Magento\Widget\Helper\Conditions;

/**
 * A banner shown only between two dates (in the store view's time zone). Outside them it renders nothing, so the
 * widget declares another block for the stage (the "block" preview option, ScheduledBannerPreview): editors see and
 * edit a banner planned for next week, with a note saying when it shows.
 *
 * Pages are cached: like any content that changes with time, a banner starts or stops showing on a cached page when
 * that page's cache is cleaned (e.g. at the next cache flush or when the page is saved).
 */
class ScheduledBanner extends AbstractWidget
{
    public const BEFORE = 'before';
    public const SHOWING = 'showing';
    public const AFTER = 'after';

    /**
     * Constructor
     *
     * @param Conditions $conditionsHelper
     * @param Context $context
     * @param TimezoneInterface $timezone
     * @param array<string,mixed> $data
     */
    public function __construct(
        Conditions $conditionsHelper,
        Context $context,
        protected readonly TimezoneInterface $timezone,
        array $data = []
    ) {
        parent::__construct($conditionsHelper, $context, $data);
    }

    /**
     * A date parameter as a Unix timestamp, read in the time zone of the store view; null when empty or not a date
     *
     * @param string $field
     */
    public function getTimestamp(string $field): ?int
    {
        $value = trim($this->getText($field));
        if ($value === '') {
            return null;
        }
        try {
            return (new \DateTimeImmutable($value, new \DateTimeZone($this->getTimezoneName())))->getTimestamp();
        } catch (\Exception $e) {
            return null;
        }
    }

    /**
     * Whether the banner is waiting for its start (before), showing, or over (after). No dates: always showing.
     *
     * @param int|null $now
     */
    public function getScheduleState(?int $now = null): string
    {
        $now ??= time();
        $from = $this->getTimestamp('show_from');
        $until = $this->getTimestamp('show_until');
        if ($from !== null && $now < $from) {
            return self::BEFORE;
        }

        return $until !== null && $now >= $until ? self::AFTER : self::SHOWING;
    }

    /**
     * A note above the banner; the storefront shows none (see ScheduledBannerPreview)
     */
    public function getScheduleNote(): string
    {
        return '';
    }

    /**
     * A date of the schedule in the time zone of the store view
     *
     * @param int $timestamp
     */
    public function formatScheduleDate(int $timestamp): string
    {
        return $this->timezone->formatDateTime(
            (new \DateTimeImmutable())->setTimestamp($timestamp),
            \IntlDateFormatter::MEDIUM,
            \IntlDateFormatter::SHORT,
            null,
            $this->getTimezoneName()
        );
    }

    /**
     * @inheritdoc
     */
    protected function _toHtml()
    {
        return $this->isRendered() ? parent::_toHtml() : '';
    }

    /**
     * Whether the banner is in its dates now
     */
    protected function isRendered(): bool
    {
        return $this->getScheduleState() === self::SHOWING;
    }

    /**
     * The time zone of the store view
     */
    protected function getTimezoneName(): string
    {
        return (string)$this->timezone->getConfigTimezone(
            ScopeInterface::SCOPE_STORE,
            (string)$this->_storeManager->getStore()->getId()
        );
    }
}
