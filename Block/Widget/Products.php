<?php
declare(strict_types=1);

namespace MageOS\WidgetExamples\Block\Widget;

use Magento\Catalog\Model\Product;
use Magento\Framework\Pricing\Helper\Data as PriceHelper;
use Magento\Framework\View\Element\Template\Context;
use Magento\Widget\Helper\Conditions;
use MageOS\AdvancedWidget\ViewModel\ProductData;
use MageOS\WidgetExamples\ViewModel\ProductAvailability;

/**
 * Products: products picked one by one with the product field of mage-os/module-advanced-widget, each with an
 * optional badge.
 */
class Products extends AbstractWidget
{
    /**
     * Constructor
     *
     * @param Conditions $conditionsHelper
     * @param Context $context
     * @param ProductData $productData
     * @param PriceHelper $priceHelper
     * @param ProductAvailability $availability
     * @param array<string,mixed> $data
     */
    public function __construct(
        Conditions $conditionsHelper,
        Context $context,
        private readonly ProductData $productData,
        private readonly PriceHelper $priceHelper,
        private readonly ProductAvailability $availability,
        array $data = []
    ) {
        parent::__construct($conditionsHelper, $context, $data);
    }

    /**
     * The rows whose product exists, is enabled and visible in the catalog of this store view
     *
     * @return list<array{product: Product, badge: string, badge_color: string, row: array<string,mixed>}>
     */
    public function getItems(): array
    {
        return array_values(array_filter(
            $this->getAllItems(),
            fn (array $item): bool => $this->availability->getHiddenReason($item['product']) === ''
        ));
    }

    /**
     * The rows whose product exists, also those the storefront doesn't show (see ProductAvailability)
     *
     * @return list<array{product: Product, badge: string, badge_color: string, row: array<string,mixed>}>
     */
    public function getAllItems(): array
    {
        $items = [];
        foreach ($this->getRepeatableField('repeatable_products') as $row) {
            $id = (int)($row['product'] ?? 0);
            $product = $id > 0 ? $this->productData->getProductById($id, ['mageos_small_image']) : null;
            if (!$product instanceof Product) {
                continue;
            }
            $items[] = [
                'product' => $product,
                'badge' => trim((string)($row['badge'] ?? '')),
                'badge_color' => $this->getSafeColor((string)($row['badge_color'] ?? '')),
                'row' => $row,
            ];
        }

        return $items;
    }

    /**
     * The final price of the product, formatted in the currency of the store view
     *
     * @param Product $product
     */
    public function getPrice(Product $product): string
    {
        return (string)$this->priceHelper->currency((float)$product->getFinalPrice(), true, false);
    }
}
