<?php
declare(strict_types=1);

namespace MageOS\WidgetExamples\Block\Widget\Row;

use MageOS\AdvancedWidget\Block\WidgetField\Rows;

/**
 * A category; its own name and image are used unless the row has others
 */
class CategoryTile extends Rows
{
    /** @var array<string, array<string, mixed>> */
    protected $rows = [
        'category' => [
            'label' => 'Category',
            'type' => 'category',
            'required' => true,
            'preview' => true,
        ],
        'image' => [
            'label' => 'Image',
            'type' => 'image',
            'preview' => true,
            'description' => 'Optional. Without it, the category\'s own image is shown.',
        ],
        'title' => [
            'label' => 'Title',
            'type' => 'text',
            'preview' => true,
            'description' => 'Optional. Without it, the category\'s name is shown.',
        ],
        'text' => [
            'label' => 'Text',
            'type' => 'text',
            'preview' => false,
            'description' => 'Optional short text below the title.',
        ],
        'wide' => [
            'label' => 'Wide tile',
            'type' => 'toggle',
            'preview' => true,
            'description' => 'Takes the room of two tiles.',
        ],
    ];
}
