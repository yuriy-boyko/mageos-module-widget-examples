<?php
declare(strict_types=1);

namespace MageOS\WidgetExamples\Test\Unit\Block;

use Magento\Catalog\Model\Category;
use Magento\Catalog\Model\Product;
use MageOS\AdvancedWidget\ViewModel\CategoryData;
use MageOS\AdvancedWidget\ViewModel\LinkData;
use MageOS\AdvancedWidget\ViewModel\ProductData;
use MageOS\WidgetExamples\Block\Widget\AbstractWidget;
use MageOS\WidgetExamples\Block\Widget\Benefits;
use MageOS\WidgetExamples\Block\Widget\CategoryTiles;
use MageOS\WidgetExamples\Block\Widget\Row\Benefit;
use MageOS\WidgetExamples\Block\Widget\ShopTheLook;
use MageOS\WidgetExamples\Block\Widget\Testimonials;
use MageOS\WidgetExamples\Model\BenefitIcons;
use MageOS\WidgetExamples\ViewModel\ProductAvailability;
use PHPUnit\Framework\TestCase;

/**
 * Shop the look, category tiles, testimonials and store benefits
 */
#[\PHPUnit\Framework\Attributes\AllowMockObjectsWithoutExpectations]
class UseCaseWidgetsTest extends TestCase
{
    public function testHotspotsStayInsideTheImage(): void
    {
        $product = $this->createStub(Product::class);
        $block = $this->createPartialMock(ShopTheLook::class, ['getItems']);
        $block->method('getItems')->willReturn(array_map(
            static fn (array $row): array => ['product' => $product, 'badge' => '', 'badge_color' => '', 'row' => $row],
            [
                ['position_x' => '12.34', 'position_y' => '80'],
                ['position_x' => '-5', 'position_y' => '1000'],
                ['position_x' => '90', 'position_y' => '0; background: url(x)'],
                [],
            ]
        ));

        $hotspots = $block->getHotspots();

        self::assertSame([12.3, 0.0, 90.0, 50.0], array_column($hotspots, 'x'));
        self::assertSame([80.0, 100.0, 50.0, 50.0], array_column($hotspots, 'y'));
        self::assertSame(['start', 'start', 'end', 'center'], array_column($hotspots, 'align'));
        self::assertSame([false, false, false, false], array_column($hotspots, 'below'));
    }

    public function testTilesUseTheCategoryUnlessTheRowHasItsOwnTexts(): void
    {
        $categoryData = $this->createStub(CategoryData::class);
        $categoryData->method('getCategoryById')->willReturnCallback(function (int $id): ?Category {
            if ($id === 9) {
                return null;
            }
            $category = $this->createStub(Category::class);
            $category->method('getId')->willReturn($id);
            $category->method('getName')->willReturn('Category ' . $id);
            $category->method('getImageUrl')->willReturn($id === 1 ? '/media/catalog/category/a.jpg' : false);

            return $category;
        });
        $linkData = $this->createStub(LinkData::class);
        // category 3 has no page in this store view
        $linkData->method('getUrl')->willReturnCallback(
            static fn (mixed $link): string => $link === 'category:3' ? '' : 'https://shop.test/' . $link
        );
        $block = $this->createBlock(CategoryTiles::class, [
            ['category' => '1', 'title' => ' ', 'image' => '', 'wide' => '1'],
            ['category' => '2', 'title' => 'Own title', 'image' => 'own.jpg', 'text' => 'Text', 'wide' => '0'],
            ['category' => '3'],
            ['category' => '9'],
        ], ['categoryData' => $categoryData, 'linkData' => $linkData]);

        self::assertSame([
            ['title' => 'Category 1', 'text' => '', 'url' => 'https://shop.test/category:1',
                'image' => '/media/catalog/category/a.jpg', 'wide' => true],
            ['title' => 'Own title', 'text' => 'Text', 'url' => 'https://shop.test/category:2',
                'image' => 'own.jpg', 'wide' => false],
        ], $block->getTiles());
    }

    public function testTestimonialsShowTheProductOnlyWhenTheSwitchIsOn(): void
    {
        $product = $this->createStub(Product::class);
        $productData = $this->createStub(ProductData::class);
        $productData->method('getProductById')->willReturn($product);
        $availability = $this->createStub(ProductAvailability::class);
        $availability->method('getHiddenReason')->willReturn('');
        $block = $this->createBlock(Testimonials::class, [
            ['quote' => 'Good', 'author' => 'A', 'rating' => '9', 'has_product' => '1', 'product' => '5'],
            ['quote' => 'Fine', 'rating' => '', 'has_product' => '0', 'product' => '5'],
            ['quote' => ' ', 'author' => 'No quote'],
        ], ['productData' => $productData, 'availability' => $availability]);

        $testimonials = $block->getTestimonials();

        self::assertSame([5, 0], array_column($testimonials, 'rating'));
        self::assertSame([$product, null], array_column($testimonials, 'product'));
    }

    public function testBenefitsHaveAnIconAndALink(): void
    {
        $linkData = $this->createStub(LinkData::class);
        $linkData->method('getUrl')->willReturnCallback(static fn (mixed $link): string => (string)$link);
        $linkData->method('isNewTab')->willReturn(false);
        $icons = new BenefitIcons();
        $block = $this->createBlock(Benefits::class, [
            ['icon' => 'gift', 'title' => 'Gift', 'text' => 'Text', 'link' => '/gift'],
            ['icon' => 'unknown', 'title' => 'No icon'],
            ['icon' => 'gift', 'title' => ''],
        ], ['linkData' => $linkData, 'icons' => $icons]);

        self::assertSame([
            ['icon' => $icons->getPath('gift'), 'title' => 'Gift', 'text' => 'Text', 'url' => '/gift',
                'new_tab' => false],
            ['icon' => '', 'title' => 'No icon', 'text' => '', 'url' => '', 'new_tab' => false],
        ], $block->getBenefits());
    }

    public function testEveryIconOptionHasAPath(): void
    {
        $icons = new BenefitIcons();
        foreach ($icons->toOptionArray() as $option) {
            self::assertMatchesRegularExpression('/^M[0-9A-Za-z .-]+$/', $icons->getPath($option['value']));
        }
        $rows = (new \ReflectionClass(Benefit::class))->getDefaultProperties()['rows'];
        self::assertSame(BenefitIcons::class, $rows['icon']['source_model']);
    }

    /**
     * A widget block without its parent constructors
     *
     * @template T of AbstractWidget
     * @param class-string<T> $class
     * @param list<array<string, string>> $rows
     * @param array<string, object> $dependencies constructor property => object
     * @return T
     */
    private function createBlock(string $class, array $rows, array $dependencies): AbstractWidget
    {
        $block = $this->createPartialMock($class, ['getRepeatableField', 'getImageUrlByPath']);
        $block->method('getRepeatableField')->willReturn($rows);
        $block->method('getImageUrlByPath')->willReturnArgument(0);
        foreach ($dependencies as $name => $object) {
            (new \ReflectionProperty($class, $name))->setValue($block, $object);
        }

        return $block;
    }
}
