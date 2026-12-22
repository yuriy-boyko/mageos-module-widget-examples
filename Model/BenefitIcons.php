<?php
declare(strict_types=1);

namespace MageOS\WidgetExamples\Model;

use Magento\Framework\Data\OptionSourceInterface;

/**
 * The icons of the store benefits widget: the options of its icon field (`source_model`) and their SVG paths
 */
class BenefitIcons implements OptionSourceInterface
{
    /** icon => path data, drawn as lines in a 24 × 24 box */
    private const PATHS = [
        'delivery' => 'M2 6h12v11H2zM14 10h4l4 4v3h-8M5 17a2 2 0 1 0 4 0a2 2 0 1 0-4 0'
            . 'M16 17a2 2 0 1 0 4 0a2 2 0 1 0-4 0',
        'returns' => 'M8 4L3 9l5 5M3 9h11a6 6 0 0 1 0 12H8',
        'secure' => 'M12 2l8 3v6c0 5-3.5 9-8 11c-4.5-2-8-6-8-11V5zM8.5 12l2.5 2.5l4.5-5',
        'support' => 'M4 4h16v12H11l-5 4v-4H4zM8 8.5h8M8 12h5',
        'store' => 'M4 10v11h16V10M2 9l3-6h14l3 6zM9 21v-7h6v7',
        'gift' => 'M3 8h18v4H3zM5 12h14v9H5zM12 8v13M12 8C9 8 7 7 7 5s4-3 5 3c1-6 5-5 5-3s-2 3-5 3',
    ];

    /**
     * The options of the icon field
     *
     * @return list<array{value: string, label: \Magento\Framework\Phrase}>
     */
    public function toOptionArray(): array
    {
        return [
            ['value' => 'delivery', 'label' => __('Delivery')],
            ['value' => 'returns', 'label' => __('Returns')],
            ['value' => 'secure', 'label' => __('Secure payment')],
            ['value' => 'support', 'label' => __('Support')],
            ['value' => 'store', 'label' => __('Store')],
            ['value' => 'gift', 'label' => __('Gift')],
        ];
    }

    /**
     * The SVG path data of an icon
     *
     * @param string $icon
     * @return string '' for an unknown icon
     */
    public function getPath(string $icon): string
    {
        return self::PATHS[$icon] ?? '';
    }
}
