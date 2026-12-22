<?php
declare(strict_types=1);

namespace MageOS\WidgetExamples\Block\Widget;

use Magento\Catalog\Model\Product;

/**
 * Shop the Look: a picture with a numbered dot on each product, and the products in a list next to it.
 */
class ShopTheLook extends Products
{
    /**
     * The products the storefront can show, with the place of their dot
     *
     * @return list<array{product: Product, x: float, y: float, align: string, below: bool}> x and y in percent;
     *     align and below: the side of the dot where its card has room
     */
    public function getHotspots(): array
    {
        $hotspots = [];
        foreach ($this->getItems() as $item) {
            $x = $this->getPercent($item['row']['position_x'] ?? '');
            $y = $this->getPercent($item['row']['position_y'] ?? '');
            $hotspots[] = [
                'product' => $item['product'],
                'x' => $x,
                'y' => $y,
                'align' => $x < 34 ? 'start' : ($x > 66 ? 'end' : 'center'),
                'below' => $y < 50,
            ];
        }

        return $hotspots;
    }

    /**
     * A position within the image, in the middle when it isn't a number
     *
     * @param mixed $value
     */
    private function getPercent(mixed $value): float
    {
        return is_numeric($value) ? round(max(0.0, min(100.0, (float)$value)), 1) : 50.0;
    }
}
