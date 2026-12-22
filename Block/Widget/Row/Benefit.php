<?php
declare(strict_types=1);

namespace MageOS\WidgetExamples\Block\Widget\Row;

use MageOS\AdvancedWidget\Block\WidgetField\Rows;
use MageOS\WidgetExamples\Model\BenefitIcons;

/**
 * A benefit of the store: an icon (options of a `source_model`), two texts and a `link` (page, category,
 * product or URL)
 */
class Benefit extends Rows
{
    /** @var array<string, array<string, mixed>> */
    protected $rows = [
        'icon' => [
            'label' => 'Icon',
            'type' => 'select',
            'source_model' => BenefitIcons::class,
            'required' => true,
            'preview' => true,
        ],
        'title' => [
            'label' => 'Title',
            'type' => 'text',
            'required' => true,
            'preview' => true,
        ],
        'text' => [
            'label' => 'Text',
            'type' => 'text',
            'preview' => true,
        ],
        'link' => [
            'label' => 'Link',
            'type' => 'link',
            'preview' => false,
        ],
    ];
}
