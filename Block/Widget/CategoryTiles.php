<?php
declare(strict_types=1);

namespace MageOS\WidgetExamples\Block\Widget;

use Magento\Catalog\Model\Category;
use Magento\Framework\View\Element\Template\Context;
use Magento\Widget\Helper\Conditions;
use MageOS\AdvancedWidget\ViewModel\CategoryData;
use MageOS\AdvancedWidget\ViewModel\LinkData;

/**
 * Category Tiles: categories picked in the category tree, as images with the name on them.
 */
class CategoryTiles extends AbstractWidget
{
    /**
     * Constructor
     *
     * @param Conditions $conditionsHelper
     * @param Context $context
     * @param CategoryData $categoryData
     * @param LinkData $linkData
     * @param array<string,mixed> $data
     */
    public function __construct(
        Conditions $conditionsHelper,
        Context $context,
        private readonly CategoryData $categoryData,
        private readonly LinkData $linkData,
        array $data = []
    ) {
        parent::__construct($conditionsHelper, $context, $data);
    }

    /**
     * The tiles of the categories that have a page in this store view (enabled, in the store's category tree)
     *
     * @return list<array{title: string, text: string, url: string, image: string, wide: bool}>
     */
    public function getTiles(): array
    {
        $tiles = [];
        foreach ($this->getRepeatableField('repeatable_categories') as $row) {
            $category = $this->categoryData->getCategoryById((int)($row['category'] ?? 0));
            if (!$category instanceof Category) {
                continue;
            }
            $url = $this->linkData->getUrl('category:' . $category->getId());
            if ($url === '') {
                continue;
            }
            $title = trim((string)($row['title'] ?? ''));
            $image = trim((string)($row['image'] ?? ''));
            $tiles[] = [
                'title' => $title !== '' ? $title : (string)$category->getName(),
                'text' => trim((string)($row['text'] ?? '')),
                'url' => $url,
                'image' => $this->getImageUrlByPath($image !== '' ? $image : (string)$category->getImageUrl()),
                'wide' => (string)($row['wide'] ?? '') === '1',
            ];
        }

        return $tiles;
    }
}
