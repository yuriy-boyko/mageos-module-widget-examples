<?php
declare(strict_types=1);

namespace MageOS\WidgetExamples\Test\Unit\Model\Demo;

use Magento\Framework\Module\Manager as ModuleManager;
use Magento\Framework\ObjectManagerInterface;
use MageOS\WidgetExamples\Model\Demo\DemoImageAssets;
use MageOS\WidgetExamples\Model\Demo\ImageGenerator;
use PHPUnit\Framework\TestCase;

#[\PHPUnit\Framework\Attributes\AllowMockObjectsWithoutExpectations]
class DemoImageAssetsTest extends TestCase
{
    public function testSizeOfTheGeneratedImages(): void
    {
        $assets = new DemoImageAssets(
            $this->createStub(ModuleManager::class),
            $this->createStub(ObjectManagerInterface::class)
        );

        foreach ((new ImageGenerator())->all() as $key => $svg) {
            [$width, $height] = $assets->getSize($svg);
            self::assertGreaterThan(0, $width, $key);
            self::assertGreaterThan(0, $height, $key);
        }
        self::assertSame([0, 0], $assets->getSize('<svg viewBox="0 0 10 10"><rect width="5" height="5"/></svg>'));
    }

    public function testNothingIsRegisteredWithoutTheMediaGallery(): void
    {
        $moduleManager = $this->createMock(ModuleManager::class);
        $moduleManager->method('isEnabled')->with('Magento_MediaGallery')->willReturn(false);
        $objectManager = $this->createMock(ObjectManagerInterface::class);
        $objectManager->expects($this->never())->method('get');

        $assets = new DemoImageAssets($moduleManager, $objectManager);
        $assets->register(['wysiwyg/a.svg' => '<svg width="1" height="1"/>']);
        $assets->remove(['wysiwyg/a.svg']);
    }
}
