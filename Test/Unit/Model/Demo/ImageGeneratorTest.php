<?php
declare(strict_types=1);

namespace MageOS\WidgetExamples\Test\Unit\Model\Demo;

use MageOS\WidgetExamples\Model\Demo\ImageGenerator;
use PHPUnit\Framework\TestCase;

class ImageGeneratorTest extends TestCase
{
    public function testDrawsEveryDemoImageAsValidSvg(): void
    {
        $images = (new ImageGenerator())->all();

        self::assertSame(['hero', 'slide1', 'slide2', 'slide3', 'slide4', 'slide5', 'room'], array_keys($images));
        foreach ($images as $key => $svg) {
            $xml = simplexml_load_string($svg);
            self::assertNotFalse($xml, $key);
            self::assertSame('svg', $xml->getName(), $key);
            self::assertGreaterThanOrEqual(1600, (int)$xml['width'], $key);
            self::assertStringNotContainsString('NAN', $svg, $key);
            self::assertStringNotContainsString('INF', $svg, $key);
        }
    }

    public function testTheSameSeedDrawsTheSamePicture(): void
    {
        $generator = new ImageGenerator();

        self::assertSame($generator->mountains(800, 400, 5), $generator->mountains(800, 400, 5));
        self::assertNotSame($generator->mountains(800, 400, 5), $generator->mountains(800, 400, 6));
        self::assertSame((new ImageGenerator())->all(), $generator->all());
    }
}
