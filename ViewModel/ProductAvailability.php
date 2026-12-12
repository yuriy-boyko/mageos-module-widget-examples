<?php
declare(strict_types=1);

namespace MageOS\WidgetExamples\ViewModel;

use Magento\Catalog\Model\Product;
use Magento\Catalog\Model\Product\Attribute\Source\Status;
use Magento\Catalog\Model\Product\Visibility;
use Magento\Framework\View\Element\Block\ArgumentInterface;
use Magento\Store\Model\StoreManagerInterface;

/**
 * Why a product isn't shown in the current store view. Used by the product widgets to skip products, and by the
 * stage preview of the product showcase (the "objects" preview option) to show them with the reason.
 */
class ProductAvailability implements ArgumentInterface
{
    /**
     * Constructor
     *
     * @param StoreManagerInterface $storeManager
     */
    public function __construct(private readonly StoreManagerInterface $storeManager)
    {
    }

    /**
     * Why the storefront does not show the product in this store view
     *
     * @param Product $product
     * @return string '' when the storefront shows the product, otherwise the reason (translated)
     */
    public function getHiddenReason(Product $product): string
    {
        $websiteId = (int)$this->storeManager->getStore()->getWebsiteId();
        if ((int)$product->getStatus() !== Status::STATUS_ENABLED) {
            return (string)__('Disabled');
        }
        if (!in_array(
            (int)$product->getVisibility(),
            [Visibility::VISIBILITY_IN_CATALOG, Visibility::VISIBILITY_BOTH],
            true
        )) {
            return (string)__('Not visible in the catalog');
        }
        if (!in_array($websiteId, array_map('intval', $product->getWebsiteIds()), true)) {
            return (string)__('Not in this website');
        }

        return '';
    }
}
