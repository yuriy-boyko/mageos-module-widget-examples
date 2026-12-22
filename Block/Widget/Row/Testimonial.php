<?php
declare(strict_types=1);

namespace MageOS\WidgetExamples\Block\Widget\Row;

use MageOS\AdvancedWidget\Block\WidgetField\Rows;

/**
 * What a customer said; the product field shows only when the "about a product" switch is on (`visible_if`)
 */
class Testimonial extends Rows
{
    /** @var array<string, array<string, mixed>> */
    protected $rows = [
        'quote' => [
            'label' => 'Quote',
            'type' => 'textarea',
            'required' => true,
            'preview' => true,
        ],
        'author' => [
            'label' => 'Name',
            'type' => 'text',
            'required' => true,
            'preview' => true,
        ],
        'detail' => [
            'label' => 'Detail',
            'type' => 'text',
            'preview' => false,
            'description' => 'Optional, e.g. a city or a company.',
        ],
        'image' => [
            'label' => 'Photo',
            'type' => 'image',
            'preview' => false,
        ],
        'rating' => [
            'label' => 'Rating',
            'type' => 'select',
            'options' => [
                '' => 'No stars',
                '5' => '5 stars',
                '4' => '4 stars',
                '3' => '3 stars',
                '2' => '2 stars',
                '1' => '1 star',
            ],
            'preview' => true,
        ],
        'has_product' => [
            'label' => 'About a product',
            'type' => 'toggle',
            'preview' => false,
        ],
        'product' => [
            'label' => 'Product',
            'type' => 'product',
            'required' => true,
            'visible_if' => ['has_product' => true],
            'preview' => false,
        ],
    ];
}
