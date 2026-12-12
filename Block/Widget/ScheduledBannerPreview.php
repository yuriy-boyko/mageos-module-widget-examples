<?php
declare(strict_types=1);

namespace MageOS\WidgetExamples\Block\Widget;

/**
 * The scheduled banner in the Page Builder stage (the "block" preview option in etc/widget.xml): always rendered,
 * with a note saying when the storefront shows it. Never used on the storefront.
 */
class ScheduledBannerPreview extends ScheduledBanner
{
    /**
     * When the banner is shown on the storefront, for the note in the stage
     *
     * @param int|null $now
     */
    public function getScheduleNote(?int $now = null): string
    {
        $from = $this->getTimestamp('show_from');
        $until = $this->getTimestamp('show_until');

        return (string)match ($this->getScheduleState($now)) {
            self::BEFORE => __(
                'Not shown yet: the storefront shows this banner from %1.',
                $this->formatScheduleDate((int)$from)
            ),
            self::AFTER => __(
                'Not shown any more: the storefront showed this banner until %1.',
                $this->formatScheduleDate((int)$until)
            ),
            default => $until !== null
                ? __('Shown on the storefront until %1.', $this->formatScheduleDate($until))
                : __('Shown on the storefront.'),
        };
    }

    /**
     * The stage always renders the banner, also outside its dates
     */
    protected function isRendered(): bool
    {
        return true;
    }
}
