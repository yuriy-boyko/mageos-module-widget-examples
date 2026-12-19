<?php
declare(strict_types=1);

namespace MageOS\WidgetExamples\Block\Widget\Row;

use MageOS\AdvancedWidget\Block\WidgetField\Rows;

/**
 * An item of the filterable grid, linked to the values of the two filters (rows of two other parameters)
 */
class FilterItem extends Rows
{
    /** @var array<string, array<string, mixed>> */
    protected $rows = [
        'image' => [
            'label' => 'Image',
            'type' => 'image',
            'preview' => true,
        ],
        'title' => [
            'label' => 'Title',
            'type' => 'text',
            'required' => true,
            'preview' => true,
        ],
        'filter1' => [
            'label' => 'First filter',
            'type' => 'row',
            'multiple' => true,
            'source' => 'repeatable_filter1',
            'source_label' => 'title',
            'preview' => true,
        ],
        'filter2' => [
            'label' => 'Second filter',
            'type' => 'row',
            'multiple' => true,
            'source' => 'repeatable_filter2',
            'source_label' => 'title',
            'preview' => true,
        ],
        'link' => [
            'label' => 'Link',
            'type' => 'text',
            'preview' => false,
        ],
    ];
}
