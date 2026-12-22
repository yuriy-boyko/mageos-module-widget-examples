<?php
declare(strict_types=1);

namespace MageOS\WidgetExamples\Block\Widget;

use Magento\Catalog\Model\Product;
use Magento\Framework\View\Element\Template\Context;
use Magento\Widget\Helper\Conditions;
use MageOS\AdvancedWidget\ViewModel\ProductData;
use MageOS\WidgetExamples\ViewModel\ProductAvailability;

/**
 * Testimonials: what customers said, with optional stars, a photo and the product it is about.
 */
class Testimonials extends AbstractWidget
{
    /**
     * Constructor
     *
     * @param Conditions $conditionsHelper
     * @param Context $context
     * @param ProductData $productData
     * @param ProductAvailability $availability
     * @param array<string,mixed> $data
     */
    public function __construct(
        Conditions $conditionsHelper,
        Context $context,
        private readonly ProductData $productData,
        private readonly ProductAvailability $availability,
        array $data = []
    ) {
        parent::__construct($conditionsHelper, $context, $data);
    }

    /**
     * The rows with a quote
     *
     * @return list<array{row: array<string,mixed>, author: string, detail: string, rating: int, image: string,
     *     product: Product|null}> rating 0: no stars
     */
    public function getTestimonials(): array
    {
        $testimonials = [];
        foreach ($this->getRepeatableField('repeatable_testimonials') as $row) {
            if (trim((string)($row['quote'] ?? '')) === '') {
                continue;
            }
            $testimonials[] = [
                'row' => $row,
                'author' => trim((string)($row['author'] ?? '')),
                'detail' => trim((string)($row['detail'] ?? '')),
                'rating' => max(0, min(5, (int)($row['rating'] ?? 0))),
                'image' => $this->getImageUrlByPath((string)($row['image'] ?? '')),
                'product' => $this->getProduct($row),
            ];
        }

        return $testimonials;
    }

    /**
     * The product of a row, when the storefront can show it
     *
     * The value of a field hidden by `visible_if` is kept, so the switch is checked first.
     *
     * @param array<string,mixed> $row
     */
    private function getProduct(array $row): ?Product
    {
        $id = (string)($row['has_product'] ?? '') === '1' ? (int)($row['product'] ?? 0) : 0;
        $product = $id > 0 ? $this->productData->getProductById($id, []) : null;

        return $product instanceof Product && $this->availability->getHiddenReason($product) === '' ? $product : null;
    }
}
