<?php
declare(strict_types=1);

namespace MageOS\WidgetExamples\Block\Widget;

use Magento\Framework\Stdlib\DateTime\TimezoneInterface;
use Magento\Framework\View\Element\Template\Context;
use Magento\Widget\Helper\Conditions;

/**
 * Countdown to a date. The server renders the time left when the page is built; countdown.js keeps it running in the
 * browser (and corrects it on pages served from the full page cache).
 */
class Countdown extends AbstractWidget
{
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
        private readonly TimezoneInterface $timezone,
        array $data = []
    ) {
        parent::__construct($conditionsHelper, $context, $data);
    }

    /**
     * The end as a Unix timestamp, read in the time zone of the store view; null when the date can't be read
     */
    public function getEndTimestamp(): ?int
    {
        $value = trim($this->getText('end_date'));
        if ($value === '') {
            return null;
        }
        try {
            $zone = new \DateTimeZone($this->timezone->getConfigTimezone(
                \Magento\Store\Model\ScopeInterface::SCOPE_STORE,
                (string)$this->_storeManager->getStore()->getId()
            ));
            $date = new \DateTimeImmutable($value, $zone);
        } catch (\Exception $e) {
            return null;
        }

        return $date->getTimestamp();
    }

    /**
     * The days, hours, minutes and seconds left
     *
     * @param int|null $now
     * @return array{days: int, hours: int, minutes: int, seconds: int}|null time left now; null when it is over
     */
    public function getTimeLeft(?int $now = null): ?array
    {
        $end = $this->getEndTimestamp();
        $left = $end === null ? 0 : $end - ($now ?? time());
        if ($left <= 0) {
            return null;
        }

        return [
            'days' => intdiv($left, 86400),
            'hours' => intdiv($left % 86400, 3600),
            'minutes' => intdiv($left % 3600, 60),
            'seconds' => $left % 60,
        ];
    }

    /**
     * The end as the store view shows dates
     */
    public function getFormattedEnd(): string
    {
        $end = $this->getEndTimestamp();

        return $end === null ? '' : $this->timezone->formatDateTime(
            (new \DateTimeImmutable())->setTimestamp($end),
            \IntlDateFormatter::LONG,
            \IntlDateFormatter::SHORT,
            null,
            $this->timezone->getConfigTimezone(
                \Magento\Store\Model\ScopeInterface::SCOPE_STORE,
                (string)$this->_storeManager->getStore()->getId()
            )
        );
    }
}
