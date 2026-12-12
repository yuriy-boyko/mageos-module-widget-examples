<?php
declare(strict_types=1);

namespace MageOS\WidgetExamples\Test\Unit\ViewModel;

use Magento\Catalog\Model\Product;
use Magento\Catalog\Model\Product\Attribute\Source\Status;
use Magento\Catalog\Model\Product\Visibility;
use Magento\Store\Api\Data\StoreInterface;
use Magento\Store\Model\StoreManagerInterface;
use MageOS\WidgetExamples\ViewModel\ProductAvailability;
use PHPUnit\Framework\Attributes\DataProvider;
use PHPUnit\Framework\TestCase;

#[\PHPUnit\Framework\Attributes\AllowMockObjectsWithoutExpectations]
class ProductAvailabilityTest extends TestCase
{
    /**
     * @return array<string, array{int, int, list<int>, string}>
     */
    public static function products(): array
    {
        return [
            'shown' => [Status::STATUS_ENABLED, Visibility::VISIBILITY_BOTH, [1, 2], ''],
            'catalog only' => [Status::STATUS_ENABLED, Visibility::VISIBILITY_IN_CATALOG, [1], ''],
            'disabled' => [Status::STATUS_DISABLED, Visibility::VISIBILITY_BOTH, [1], 'Disabled'],
            'search only' => [Status::STATUS_ENABLED, Visibility::VISIBILITY_IN_SEARCH, [1],
                'Not visible in the catalog'],
            'other website' => [Status::STATUS_ENABLED, Visibility::VISIBILITY_BOTH, [2], 'Not in this website'],
        ];
    }

    /**
     * @dataProvider products
     * @param int $status
     * @param int $visibility
     * @param list<int> $websites
     * @param string $expected
     * @return void
     */
    #[DataProvider('products')]
    public function testHiddenReason(int $status, int $visibility, array $websites, string $expected): void
    {
        $store = $this->createMock(StoreInterface::class);
        $store->method('getWebsiteId')->willReturn(1);
        $storeManager = $this->createMock(StoreManagerInterface::class);
        $storeManager->method('getStore')->willReturn($store);
        $product = $this->getMockBuilder(Product::class)->disableOriginalConstructor()
            ->onlyMethods(['getStatus', 'getVisibility', 'getWebsiteIds'])->getMock();
        $product->method('getStatus')->willReturn($status);
        $product->method('getVisibility')->willReturn($visibility);
        $product->method('getWebsiteIds')->willReturn($websites);

        self::assertSame($expected, (new ProductAvailability($storeManager))->getHiddenReason($product));
    }
}
