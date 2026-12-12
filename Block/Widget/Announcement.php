<?php
declare(strict_types=1);

namespace MageOS\WidgetExamples\Block\Widget;

/**
 * Announcement bar: a short text with a link, in the content or fixed at the bottom of the screen. A fixed bar takes
 * no room in the page, so the widget sets the "position" parameter to "inline" for the stage (the "arguments" preview
 * option); otherwise its preview would have no height.
 */
class Announcement extends AbstractWidget
{
    public const POSITIONS = ['inline', 'fixed'];

    /**
     * Whether the bar is fixed to the top or bottom of the screen
     */
    public function isFixed(): bool
    {
        return $this->getOption('position', self::POSITIONS, 'inline') === 'fixed';
    }
}
