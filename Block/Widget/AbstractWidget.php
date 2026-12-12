<?php
declare(strict_types=1);

namespace MageOS\WidgetExamples\Block\Widget;

use MageOS\AdvancedWidget\Block\Widgets\AbstractColumns;

/**
 * Base of the example widgets: the value helpers of mage-os/module-advanced-widget (getText(), getRepeatableField(),
 * getImageUrlByPath(), getPreparedUrl(), ...) plus a few helpers every widget template needs.
 *
 * Every widget has its own block class: Magento identifies a widget by its class, so two widgets can't share one.
 */
abstract class AbstractWidget extends AbstractColumns
{
    /**
     * @var string|null see getElementId()
     */
    private ?string $elementId = null;

    /**
     * The value of a select parameter, limited to the values the widget knows (a directive can be edited by hand).
     *
     * @param string $field
     * @param list<string> $allowed
     * @param string $default
     */
    public function getOption(string $field, array $allowed, string $default): string
    {
        $value = trim($this->getText($field));

        return in_array($value, $allowed, true) ? $value : $default;
    }

    /**
     * A Yes/No parameter
     *
     * @param string $field
     * @param bool $default
     */
    public function getFlag(string $field, bool $default = false): bool
    {
        $value = trim($this->getText($field));

        return $value === '' ? $default : $value === '1';
    }

    /**
     * A whole-number parameter within limits
     *
     * @param string $field
     * @param int $min
     * @param int $max
     * @param int $default
     */
    public function getNumber(string $field, int $min, int $max, int $default): int
    {
        $value = trim($this->getText($field));
        if ($value === '' || !is_numeric($value)) {
            return $default;
        }

        return max($min, min($max, (int)$value));
    }

    /**
     * A colour of a colorpicker field, safe for a style attribute; '' when it isn't a plain CSS colour.
     *
     * @param string $color
     */
    public function getSafeColor(string $color): string
    {
        $color = trim($color);
        $hex = '/^#(?:[0-9a-f]{3,4}|[0-9a-f]{6}|[0-9a-f]{8})$/i';
        $function = '/^rgba?\(\s*\d{1,3}\s*,\s*\d{1,3}\s*,\s*\d{1,3}\s*(?:,\s*(?:0|1|0?\.\d+)\s*)?\)$/i';

        return preg_match($hex, $color) || preg_match($function, $color) ? $color : '';
    }

    /**
     * An id for this widget's elements (aria-controls, labels), unique on the page
     *
     * @param string $suffix
     */
    public function getElementId(string $suffix = ''): string
    {
        $this->elementId ??= 'mwe-' . substr(hash('sha256', uniqid('', true) . spl_object_id($this)), 0, 10);

        return $this->elementId . ($suffix !== '' ? '-' . $suffix : '');
    }
}
