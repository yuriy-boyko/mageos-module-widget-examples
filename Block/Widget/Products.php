<?php
declare(strict_types=1);

namespace MageOS\WidgetExamples\Block\Widget;

use Magento\Catalog\Api\Data\ProductInterface;
use Magento\Catalog\Model\Product;
use Magento\Catalog\Model\Product\Visibility;
use Magento\Framework\Pricing\Helper\Data as PriceHelper;
use Magento\Framework\View\Element\Template\Context;
use Magento\Widget\Helper\Conditions;
use MageOS\AdvancedWidget\ViewModel\ProductData;

/**
 * Products: products picked one by one with the product field of mage-os/module-advanced-widget, each with an
 * optional badge.
 */
class Products extends AbstractWidget
{
    public function __construct(
        Conditions $conditionsHelper,
        Context $context,
        private readonly ProductData $productData,
        private readonly PriceHelper $priceHelper,
        array $data = []
    ) {
        parent::__construct($conditionsHelper, $context, $data);
    }

    /**
     * The rows whose product exists, is enabled and visible in the catalog of this store view
     *
     * @return list<array{product: ProductInterface, badge: string, badge_color: string}>
     */
    public function getItems(): array
    {
        $items = [];
        foreach ($this->getRepeatableField('repeatable_products') as $row) {
            $id = (int)($row['product'] ?? 0);
            $product = $id > 0 ? $this->productData->getProductById($id) : null;
            if (!$product instanceof Product || !$this->isShown($product)) {
                continue;
            }
            $items[] = [
                'product' => $product,
                'badge' => trim((string)($row['badge'] ?? '')),
                'badge_color' => $this->getSafeColor((string)($row['badge_color'] ?? '')),
            ];
        }

        return $items;
    }

    public function getPrice(ProductInterface $product): string
    {
        return (string)$this->priceHelper->currency((float)$product->getFinalPrice(), true, false);
    }

    private function isShown(Product $product): bool
    {
        $websiteId = (int)$this->_storeManager->getStore()->getWebsiteId();
        $visible = [Visibility::VISIBILITY_IN_CATALOG, Visibility::VISIBILITY_BOTH];

        return (int)$product->getStatus() === Product\Attribute\Source\Status::STATUS_ENABLED
            && in_array((int)$product->getVisibility(), $visible, true)
            && in_array($websiteId, array_map('intval', $product->getWebsiteIds()), true);
    }
}
