<?php
declare(strict_types=1);

namespace MageOS\WidgetExamples\Block\Widget\Row;

use MageOS\AdvancedWidget\Block\WidgetField\Rows;

/**
 * A card: image, title, rich text, link
 */
class Card extends Rows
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
        'content' => [
            'label' => 'Text',
            'type' => 'wysiwyg',
            'preview' => false,
        ],
        'link' => [
            'label' => 'Link',
            'type' => 'text',
            'preview' => false,
        ],
        'link_label' => [
            'label' => 'Link label',
            'type' => 'text',
            'preview' => false,
            'description' => 'Shown below the text. Without it, the image and the title are the link.',
        ],
    ];
}
