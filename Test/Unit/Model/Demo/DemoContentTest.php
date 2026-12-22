<?php
declare(strict_types=1);

namespace MageOS\WidgetExamples\Test\Unit\Model\Demo;

use MageOS\WidgetExamples\Model\Demo\DemoContent;
use PHPUnit\Framework\TestCase;

class DemoContentTest extends TestCase
{
    public function testWidgetElementKeepsQuotesAsPageBuilderDoes(): void
    {
        $element = (new DemoContent())->widgetElement('{{widget type="A\B" text="x &amp; <y>"}}');

        self::assertSame(
            '<div data-content-type="widget" data-appearance="default" data-element="main">'
            . '{{widget type="A\B" text="x &amp;amp; &lt;y&gt;"}}</div>',
            $element
        );
    }

    public function testSectionsCoverEveryWidget(): void
    {
        $now = new \DateTimeImmutable();
        $sections = (new DemoContent())->getSections(['hero' => '/media/a.jpg'], [1, 2], '', $now, [3]);
        $types = [];
        foreach ($sections as $section) {
            foreach ($section['widgets'] as [$type]) {
                $types[$type] = true;
            }
        }

        self::assertCount(17, $types);
        $withFile = (new DemoContent())->getSections([], [], 'https://example.com/a.mp4', new \DateTimeImmutable());
        $videos = array_values(array_filter($withFile, static fn (array $s): bool => $s['title'] === 'Video'))[0];
        self::assertCount(4, $videos['widgets']);
        self::assertEmpty(array_filter($withFile, static fn (array $s): bool => $s['title'] === 'Products'));
        // without products and categories, the widgets that need them are left out
        self::assertSame([], array_intersect(['Shop the Look', 'Category Tiles'], array_column($withFile, 'title')));
    }

    public function testPageBuilderMarkupEscapesTitles(): void
    {
        $html = (new DemoContent())->toPageBuilder([['title' => 'A <b>', 'note' => 'n & m',
            'directives' => ['{{widget}}']]]);

        self::assertStringContainsString('>A &lt;b&gt;</h2>', $html);
        self::assertStringContainsString('<p>n &amp; m</p>', $html);
        self::assertStringContainsString('data-element="main">{{widget}}</div>', $html);
    }
}
