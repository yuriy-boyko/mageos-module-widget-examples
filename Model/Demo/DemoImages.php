<?php
declare(strict_types=1);

namespace MageOS\WidgetExamples\Model\Demo;

use Magento\Framework\App\Filesystem\DirectoryList;
use Magento\Framework\Filesystem;

/**
 * Images for the demo page: illustrations drawn by ImageGenerator, written to the media folder as SVG files
 */
class DemoImages
{
    public const IMAGE_DIR = 'wysiwyg/mageos_widget_examples';

    /**
     * Constructor
     *
     * @param Filesystem $filesystem
     * @param ImageGenerator $imageGenerator
     * @param DemoImageAssets $assets
     */
    public function __construct(
        private readonly Filesystem $filesystem,
        private readonly ImageGenerator $imageGenerator,
        private readonly DemoImageAssets $assets
    ) {
    }

    /**
     * Writes the demo images and registers them in the media gallery
     *
     * Writes the images (again), registers them in the media gallery and returns their paths as the media gallery
     * inserts them (/media/...)
     *
     * @return array<string, string> image key => path
     */
    public function prepare(): array
    {
        $media = $this->filesystem->getDirectoryWrite(DirectoryList::MEDIA);
        $images = [];
        $files = [];
        foreach ($this->imageGenerator->all() as $key => $svg) {
            $path = self::IMAGE_DIR . '/' . $key . '.svg';
            $media->writeFile($path, $svg);
            $images[$key] = '/media/' . $path;
            $files[$path] = $svg;
        }
        $this->assets->register($files);

        return $images;
    }

    /**
     * Deletes the demo images and their media gallery entries
     */
    public function remove(): void
    {
        $media = $this->filesystem->getDirectoryWrite(DirectoryList::MEDIA);
        if ($media->isDirectory(self::IMAGE_DIR)) {
            $this->assets->remove(array_values(array_map(
                static fn (string $file): string => self::IMAGE_DIR . (string)strrchr('/' . $file, '/'),
                $media->read(self::IMAGE_DIR)
            )));
            $media->delete(self::IMAGE_DIR);
        }
    }
}
