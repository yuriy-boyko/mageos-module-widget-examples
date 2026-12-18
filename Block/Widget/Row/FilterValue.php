<?php
declare(strict_types=1);

namespace MageOS\WidgetExamples\Block\Widget\Row;

use MageOS\AdvancedWidget\Block\WidgetField\Rows;

/**
 * A value of a filter of the filterable grid
 */
class FilterValue extends Rows
{
    /** @var array<string, array<string, mixed>> */
    protected $rows = [
        'title' => [
            'label' => 'Title',
            'type' => 'text',
            'required' => true,
            'preview' => true,
        ],
    ];
}
