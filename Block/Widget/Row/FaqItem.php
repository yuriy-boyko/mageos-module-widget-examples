<?php
declare(strict_types=1);

namespace MageOS\WidgetExamples\Block\Widget\Row;

use MageOS\AdvancedWidget\Block\WidgetField\Rows;

/**
 * A question and its answer
 */
class FaqItem extends Rows
{
    /** @var array<string, array<string, mixed>> */
    protected $rows = [
        'question' => [
            'label' => 'Question',
            'type' => 'text',
            'required' => true,
            'preview' => true,
        ],
        'answer' => [
            'label' => 'Answer',
            'type' => 'wysiwyg',
            'required' => true,
            'preview' => false,
        ],
    ];
}
