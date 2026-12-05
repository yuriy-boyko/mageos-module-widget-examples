<?php
declare(strict_types=1);

namespace MageOS\WidgetExamples\Block\Widget\Row;

use MageOS\AdvancedWidget\Block\WidgetField\Rows;

/**
 * A tab: its title and its content
 */
class Tab extends Rows
{
    /** @var array<string, array<string, mixed>> */
    protected $rows = [
        'title' => [
            'label' => 'Title',
            'type' => 'text',
            'required' => true,
            'preview' => true,
        ],
        'content' => [
            'label' => 'Content',
            'type' => 'wysiwyg',
            'required' => true,
            'preview' => false,
        ],
    ];
}
