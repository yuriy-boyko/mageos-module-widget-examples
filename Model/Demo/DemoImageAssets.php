<?php
declare(strict_types=1);

namespace MageOS\WidgetExamples\Model\Demo;

use Magento\Framework\Module\Manager as ModuleManager;
use Magento\Framework\ObjectManagerInterface;

/**
 * Registers the demo images in Magento's media gallery, as an upload through the admin would.
 *
 * Saving content makes Magento_MediaContent look up every media path of the content in the media gallery; a file
 * that isn't registered there is logged as "There is no such media asset with path ..." (CRITICAL). Magento's own
 * synchronizer can't import SVG files (GD can't open them), so the assets are saved here with the size from the SVG.
 *
 * The media gallery modules are optional (suggested in composer.json): without them nothing is registered, and
 * nothing looks the paths up either. Their classes are therefore created by name, not injected.
 */
class DemoImageAssets
{
    private const MODULE = 'Magento_MediaGallery';
    private const SAVE = \Magento\MediaGalleryApi\Api\SaveAssetsInterface::class;
    private const GET = \Magento\MediaGalleryApi\Api\GetAssetsByPathsInterface::class;
    private const DELETE = \Magento\MediaGalleryApi\Api\DeleteAssetsByPathsInterface::class;
    private const FACTORY = \Magento\MediaGalleryApi\Api\Data\AssetInterfaceFactory::class;

    public function __construct(
        private readonly ModuleManager $moduleManager,
        private readonly ObjectManagerInterface $objectManager
    ) {
    }

    /**
     * @param array<string, string> $files path in the media folder => SVG content
     */
    public function register(array $files): void
    {
        if ($files === [] || !$this->isAvailable()) {
            return;
        }
        $existing = [];
        foreach ($this->objectManager->get(self::GET)->execute(array_keys($files)) as $asset) {
            $existing[$asset->getPath()] = $asset->getId();
        }
        $factory = $this->objectManager->get(self::FACTORY);
        $assets = [];
        foreach ($files as $path => $svg) {
            [$width, $height] = $this->getSize($svg);
            $assets[] = $factory->create([
                'id' => $existing[$path] ?? null,
                'path' => $path,
                'title' => basename($path),
                'source' => 'Local',
                'hash' => sha1($svg),
                'contentType' => 'image/svg',
                'width' => $width,
                'height' => $height,
                'size' => strlen($svg),
            ]);
        }
        $this->objectManager->get(self::SAVE)->execute($assets);
    }

    /**
     * @param list<string> $paths paths in the media folder
     */
    public function remove(array $paths): void
    {
        if ($paths !== [] && $this->isAvailable()) {
            $this->objectManager->get(self::DELETE)->execute($paths);
        }
    }

    /**
     * @return array{int, int} width and height of the SVG's root element (0 when not given)
     */
    public function getSize(string $svg): array
    {
        $root = preg_match('/<svg\b[^>]*>/', $svg, $match) ? $match[0] : '';
        $read = static fn (string $name): int => preg_match('/\s' . $name . '="(\d+)/', $root, $value) ? (int)$value[1] : 0;

        return [$read('width'), $read('height')];
    }

    private function isAvailable(): bool
    {
        return $this->moduleManager->isEnabled(self::MODULE) && interface_exists(self::SAVE);
    }
}
