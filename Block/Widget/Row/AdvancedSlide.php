<?php
declare(strict_types=1);

namespace MageOS\WidgetExamples\Block\Widget\Row;

use MageOS\AdvancedWidget\Block\WidgetField\Rows;

/**
 * A slide of the advanced slider: images for desktop and mobile, a caption with a button, its position and colours
 */
class AdvancedSlide extends Rows
{
    /** @var array<string, array<string, mixed>> */
    protected $rows = [
        'image' => [
            'label' => 'Image',
            'type' => 'image',
            'required' => true,
            'preview' => true,
        ],
        'image_mobile' => [
            'label' => 'Image for phones',
            'type' => 'image',
            'preview' => false,
            'description' => 'Optional. Shown on screens up to 767 px wide instead of the image.',
        ],
        'alt' => [
            'label' => 'Alternative text',
            'type' => 'text',
            'preview' => false,
        ],
        'heading' => [
            'label' => 'Heading',
            'type' => 'text',
            'preview' => true,
        ],
        'text' => [
            'label' => 'Text',
            'type' => 'textarea',
            'preview' => false,
        ],
        'button_label' => [
            'label' => 'Button label',
            'type' => 'text',
            'preview' => false,
        ],
        'link' => [
            'label' => 'Link',
            'type' => 'text',
            'preview' => false,
            'description' => 'The button\'s link (the whole slide when there is no button label).',
        ],
        'position' => [
            'label' => 'Caption position',
            'type' => 'select',
            'options' => [
                'left' => 'Left',
                'center' => 'Center',
                'right' => 'Right',
            ],
            'preview' => false,
        ],
        'text_color' => [
            'label' => 'Text colour',
            'type' => 'colorpicker',
            'default' => '#FFFFFF',
            'preview' => false,
        ],
        'overlay_color' => [
            'label' => 'Overlay colour',
            'type' => 'colorpicker',
            'default' => 'rgba(0,0,0,0.35)',
            'preview' => false,
            'description' => 'Laid over the image so the text stays readable. Use the transparency slider.',
        ],
    ];
}
