<?php
declare(strict_types=1);

namespace MageOS\WidgetExamples\Console\Command;

use Magento\Catalog\Model\Product\Attribute\Source\Status;
use Magento\Catalog\Model\Product\Visibility;
use Magento\Catalog\Model\ResourceModel\Category\CollectionFactory as CategoryCollectionFactory;
use Magento\Catalog\Model\ResourceModel\Product\CollectionFactory as ProductCollectionFactory;
use Magento\Cms\Api\GetPageByIdentifierInterface;
use Magento\Cms\Api\PageRepositoryInterface;
use Magento\Cms\Model\Page;
use Magento\Cms\Model\PageFactory;
use Magento\Framework\App\Area;
use Magento\Framework\App\State;
use Magento\Framework\Exception\LocalizedException;
use Magento\Framework\Exception\NoSuchEntityException;
use Magento\Framework\Stdlib\DateTime\TimezoneInterface;
use Magento\Store\Model\Store;
use Magento\Store\Model\StoreManagerInterface;
use Magento\Widget\Model\WidgetFactory;
use MageOS\WidgetExamples\Model\Demo\DemoContent;
use MageOS\WidgetExamples\Model\Demo\DemoImages;
use MageOS\WidgetExamples\Model\VideoSource;
use Symfony\Component\Console\Command\Command;
use Symfony\Component\Console\Input\InputInterface;
use Symfony\Component\Console\Input\InputOption;
use Symfony\Component\Console\Output\OutputInterface;

/**
 * bin/magento mageos:widget-examples:demo — creates (or updates) a CMS page with every example widget in its main
 * variants; --remove deletes it again.
 */
class DemoPageCommand extends Command
{
    private const OPTION_IDENTIFIER = 'identifier';
    private const OPTION_REMOVE = 'remove';
    private const OPTION_VIDEO_FILE = 'video-file';
    private const OPTION_PRODUCTS = 'products';
    private const DEFAULT_IDENTIFIER = 'widget-examples';

    /**
     * Constructor
     *
     * @param State $state
     * @param WidgetFactory $widgetFactory
     * @param PageFactory $pageFactory
     * @param GetPageByIdentifierInterface $getPageByIdentifier
     * @param PageRepositoryInterface $pageRepository
     * @param ProductCollectionFactory $productCollectionFactory
     * @param StoreManagerInterface $storeManager
     * @param TimezoneInterface $timezone
     * @param DemoContent $demoContent
     * @param DemoImages $demoImages
     * @param VideoSource $videoSource
     * @param CategoryCollectionFactory $categoryCollectionFactory
     */
    public function __construct(
        private readonly State $state,
        private readonly WidgetFactory $widgetFactory,
        private readonly PageFactory $pageFactory,
        private readonly GetPageByIdentifierInterface $getPageByIdentifier,
        private readonly PageRepositoryInterface $pageRepository,
        private readonly ProductCollectionFactory $productCollectionFactory,
        private readonly StoreManagerInterface $storeManager,
        private readonly TimezoneInterface $timezone,
        private readonly DemoContent $demoContent,
        private readonly DemoImages $demoImages,
        private readonly VideoSource $videoSource,
        private readonly CategoryCollectionFactory $categoryCollectionFactory
    ) {
        parent::__construct();
    }

    /**
     * The command name, description and options
     */
    protected function configure(): void
    {
        $this->setName('mageos:widget-examples:demo')
            ->setDescription('Creates a CMS page with all example widgets (MageOS_WidgetExamples), or removes it')
            ->addOption(
                self::OPTION_IDENTIFIER,
                null,
                InputOption::VALUE_REQUIRED,
                'URL key of the page',
                self::DEFAULT_IDENTIFIER
            )
            ->addOption(self::OPTION_REMOVE, null, InputOption::VALUE_NONE, 'Delete the page and its images')
            ->addOption(
                self::OPTION_VIDEO_FILE,
                null,
                InputOption::VALUE_REQUIRED,
                'URL of a video file (.mp4, .webm) for the video file variants',
                ''
            )
            ->addOption(
                self::OPTION_PRODUCTS,
                null,
                InputOption::VALUE_REQUIRED,
                'Comma-separated SKUs for the product widgets (default: five random products that can be shown)',
                ''
            );
    }

    /**
     * Creates, updates or removes the demo page
     *
     * @param InputInterface $input
     * @param OutputInterface $output
     */
    protected function execute(InputInterface $input, OutputInterface $output): int
    {
        try {
            $this->state->getAreaCode();
        } catch (LocalizedException $e) {
            // not set yet
            $this->state->setAreaCode(Area::AREA_ADMINHTML);
        }
        $identifier = trim((string)$input->getOption(self::OPTION_IDENTIFIER));
        if (!preg_match('/^[a-z0-9][a-z0-9\/_-]*$/', $identifier)) {
            $output->writeln('<error>The identifier may contain lowercase letters, digits, "-", "_" and "/".</error>');

            return Command::INVALID;
        }
        try {
            // store 0: the page of any store view, as the command creates it for all of them
            $found = $this->getPageByIdentifier->execute($identifier, 0);
        } catch (NoSuchEntityException $e) {
            $found = null;
        }
        $page = $found instanceof Page ? $found : $this->pageFactory->create();

        if ($input->getOption(self::OPTION_REMOVE)) {
            if ($page->getId()) {
                $this->pageRepository->delete($page);
                $output->writeln(sprintf('Deleted the page "%s".', $identifier));
            } else {
                $output->writeln(sprintf('There is no page "%s".', $identifier));
            }
            $this->demoImages->remove();

            return Command::SUCCESS;
        }

        $videoFile = trim((string)$input->getOption(self::OPTION_VIDEO_FILE));
        if ($videoFile !== '' && ($this->videoSource->parse($videoFile)['provider'] ?? '') !== VideoSource::FILE) {
            $output->writeln('<error>--video-file must be the URL of a video file (.mp4, .webm, .ogv, .mov).</error>');

            return Command::INVALID;
        }

        $images = $this->demoImages->prepare();
        $sections = $this->demoContent->getSections(
            $images,
            $this->getProductIds((string)$input->getOption(self::OPTION_PRODUCTS)),
            $videoFile,
            $this->timezone->date(),
            $this->getCategoryIds()
        );
        $widget = $this->widgetFactory->create();
        foreach ($sections as &$section) {
            $section['directives'] = [];
            foreach ($section['widgets'] as [$type, $params]) {
                $section['directives'][] = $widget->getWidgetDeclaration($type, $params, true);
            }
        }
        unset($section);

        $isNew = !$page->getId();
        $page->addData([
            'title' => 'Widget Examples',
            'identifier' => $identifier,
            'is_active' => 1,
            'page_layout' => '1column',
            'content_heading' => 'Widget Examples',
            'content' => $this->demoContent->toPageBuilder($sections),
        ]);
        if ($isNew) {
            $page->setData('store_id', [0]);
        }
        $this->pageRepository->save($page);

        $output->writeln(sprintf(
            '%s the page "%s" (id %d) with %d widgets.',
            $isNew ? 'Created' : 'Updated',
            $identifier,
            $page->getId(),
            array_sum(array_map(static fn (array $section): int => count($section['directives']), $sections))
        ));
        $store = $this->storeManager->getDefaultStoreView();
        if ($store instanceof Store) {
            $output->writeln('Storefront: ' . $store->getBaseUrl() . $identifier);
        }
        $output->writeln('Images: pub/media/' . DemoImages::IMAGE_DIR);

        return Command::SUCCESS;
    }

    /**
     * The products for the product widgets
     *
     * The products for the product widgets: the given SKUs in their order, or five random products that
     * the storefront can show (enabled, visible in the catalog, in the default website, in stock, with an image)
     *
     * @param string $skus
     * @return list<int>
     */
    private function getProductIds(string $skus): array
    {
        $collection = $this->productCollectionFactory->create();
        $collection->addAttributeToFilter('status', ['eq' => Status::STATUS_ENABLED])
            ->addAttributeToFilter('visibility', ['in' => [Visibility::VISIBILITY_IN_CATALOG,
                Visibility::VISIBILITY_BOTH]])
            ->addWebsiteFilter((int)$this->storeManager->getDefaultStoreView()?->getWebsiteId());
        $list = array_values(array_filter(array_map('trim', explode(',', $skus))));
        if ($list) {
            $collection->addAttributeToFilter('sku', ['in' => $list]);
        } else {
            $collection->addAttributeToFilter('small_image', ['nin' => ['no_selection', '']])
                ->joinField(
                    'is_in_stock',
                    'cataloginventory_stock_item',
                    'is_in_stock',
                    'product_id=entity_id',
                    '{{table}}.stock_id=1',
                    'inner'
                )
                ->addFieldToFilter('is_in_stock', 1)
                ->setPageSize(5);
            $collection->getSelect()->orderRand();
        }

        $list = array_map('strtolower', $list);
        $ids = [];
        foreach ($collection->getItems() as $product) {
            $position = array_search(strtolower((string)$product->getData('sku')), $list, true);
            $ids[$position === false ? count($list) + count($ids) : $position] = (int)$product->getId();
        }
        ksort($ids);

        return array_values($ids);
    }

    /**
     * The categories for the category widgets: the first five enabled ones at the top of the default store's menu
     *
     * @return list<int>
     */
    private function getCategoryIds(): array
    {
        $store = $this->storeManager->getDefaultStoreView();
        if (!$store instanceof Store) {
            return [];
        }
        $collection = $this->categoryCollectionFactory->create();
        $collection->addAttributeToFilter('parent_id', ['eq' => $store->getRootCategoryId()])
            ->addAttributeToFilter('is_active', ['eq' => 1])
            ->addAttributeToFilter('include_in_menu', ['eq' => 1])
            ->setOrder('position', 'ASC')
            ->setPageSize(5);

        return array_values(array_map('intval', $collection->getColumnValues('entity_id')));
    }
}
