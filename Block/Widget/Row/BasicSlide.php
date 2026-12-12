<?php
declare(strict_types=1);

namespace MageOS\WidgetExamples\Block\Widget\Row;

use MageOS\AdvancedWidget\Block\WidgetField\Rows;

/**
 * A slide of the basic slider: image, alternative text, optional link
 */
class BasicSlide extends Rows
{
    /** @var array<string, array<string, mixed>> */
    protected $rows = [
        'image' => [
            'label' => 'Image',
            'type' => 'image',
            'required' => true,
            'preview' => true,
        ],
        'alt' => [
            'label' => 'Alternative text',
            'type' => 'text',
            'preview' => true,
            'description' => 'Describes the image for screen readers and search engines.',
        ],
        'link' => [
            'label' => 'Link',
            'type' => 'text',
            'preview' => false,
            'description' => 'Optional. A full URL (<code>https://...</code>) or a path of the store '
                . '(<code>sale.html</code>).',
        ],
    ];
}
