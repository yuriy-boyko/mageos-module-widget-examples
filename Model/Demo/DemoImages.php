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

    public function __construct(
        private readonly Filesystem $filesystem,
        private readonly ImageGenerator $imageGenerator
    ) {
    }

    /**
     * Writes the images (again) and returns their paths as the media gallery inserts them (/media/...)
     *
     * @return array<string, string> image key => path
     */
    public function prepare(): array
    {
        $media = $this->filesystem->getDirectoryWrite(DirectoryList::MEDIA);
        $images = [];
        foreach ($this->imageGenerator->all() as $key => $svg) {
            $path = self::IMAGE_DIR . '/' . $key . '.svg';
            $media->writeFile($path, $svg);
            $images[$key] = '/media/' . $path;
        }

        return $images;
    }

    public function remove(): void
    {
        $media = $this->filesystem->getDirectoryWrite(DirectoryList::MEDIA);
        if ($media->isDirectory(self::IMAGE_DIR)) {
            $media->delete(self::IMAGE_DIR);
        }
    }
}
