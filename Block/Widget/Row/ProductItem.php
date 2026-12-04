<?php
declare(strict_types=1);

namespace MageOS\WidgetExamples\Block\Widget\Row;

use MageOS\AdvancedWidget\Block\WidgetField\Rows;

/**
 * A product with an optional badge. The key of a product field starts with "product" (the admin fills the
 * product_sku, product_name and product_image keys for the row list).
 */
class ProductItem extends Rows
{
    /** @var array<string, array<string, mixed>> */
    protected $rows = [
        'product' => [
            'label' => 'Product',
            'type' => 'product',
            'required' => true,
            'preview' => true,
        ],
        'badge' => [
            'label' => 'Badge',
            'type' => 'text',
            'preview' => true,
            'description' => 'Optional short text on the image, e.g. <em>New</em> or <em>-20%</em>.',
        ],
        'badge_color' => [
            'label' => 'Badge colour',
            'type' => 'colorpicker',
            'default' => '#D81B60',
            'preview' => false,
        ],
    ];
}
