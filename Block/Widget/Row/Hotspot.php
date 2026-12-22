<?php
declare(strict_types=1);

namespace MageOS\WidgetExamples\Block\Widget\Row;

use MageOS\AdvancedWidget\Block\WidgetField\Rows;

/**
 * A product in the picture and where its dot is: the numbers are checked in the form with `validate` (and again by the
 * block, a directive can be edited by hand)
 */
class Hotspot extends Rows
{
    /** @var array<string, array<string, mixed>> */
    protected $rows = [
        'product' => [
            'label' => 'Product',
            'type' => 'product',
            'required' => true,
            'preview' => true,
        ],
        'position_x' => [
            'label' => 'From the left (%)',
            'type' => 'text',
            'default' => '50',
            'required' => true,
            'validate' => ['number' => true, 'min' => 0, 'max' => 100],
            'validate_message' => 'Enter a number from 0 to 100.',
            'preview' => true,
            'description' => '0 is the left edge of the image, 100 the right edge.',
        ],
        'position_y' => [
            'label' => 'From the top (%)',
            'type' => 'text',
            'default' => '50',
            'required' => true,
            'validate' => ['number' => true, 'min' => 0, 'max' => 100],
            'validate_message' => 'Enter a number from 0 to 100.',
            'preview' => true,
            'description' => '0 is the top edge of the image, 100 the bottom edge.',
        ],
    ];
}
