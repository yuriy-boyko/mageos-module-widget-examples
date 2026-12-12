<?php
declare(strict_types=1);

namespace MageOS\WidgetExamples\Test\Unit\Model;

use MageOS\WidgetExamples\Model\VideoSource;
use PHPUnit\Framework\Attributes\DataProvider;
use PHPUnit\Framework\TestCase;

class VideoSourceTest extends TestCase
{
    /**
     * @var VideoSource
     */
    private VideoSource $source;

    protected function setUp(): void
    {
        $this->source = new VideoSource();
    }

    /**
     * @return array<string, array{string, ?string, ?string}>
     */
    public static function urls(): array
    {
        return [
            'watch' => ['https://www.youtube.com/watch?v=dQw4w9WgXcQ&t=42', VideoSource::YOUTUBE, 'dQw4w9WgXcQ'],
            'mobile' => ['https://m.youtube.com/watch?v=dQw4w9WgXcQ', VideoSource::YOUTUBE, 'dQw4w9WgXcQ'],
            'short link' => ['https://youtu.be/dQw4w9WgXcQ?si=abc', VideoSource::YOUTUBE, 'dQw4w9WgXcQ'],
            'embed' => ['https://www.youtube-nocookie.com/embed/dQw4w9WgXcQ', VideoSource::YOUTUBE, 'dQw4w9WgXcQ'],
            'shorts' => ['https://youtube.com/shorts/dQw4w9WgXcQ', VideoSource::YOUTUBE, 'dQw4w9WgXcQ'],
            'bare id' => ['dQw4w9WgXcQ', VideoSource::YOUTUBE, 'dQw4w9WgXcQ'],
            'vimeo' => ['https://vimeo.com/76979871', VideoSource::VIMEO, '76979871'],
            'vimeo player' => ['https://player.vimeo.com/video/76979871?h=x', VideoSource::VIMEO, '76979871'],
            'file' => ['https://cdn.example.com/video/intro.MP4', VideoSource::FILE, ''],
            'media path' => ['/media/video/intro.webm', VideoSource::FILE, ''],
            'bad youtube id' => ['https://www.youtube.com/watch?v=short', null, null],
            'other site' => ['https://example.com/page', null, null],
            'script' => ['javascript:alert(1)', null, null],
            'empty' => ['', null, null],
        ];
    }

    /**
     * @dataProvider urls
     * @param string $url
     * @param string|null $provider
     * @param string|null $id
     * @return void
     */
    #[DataProvider('urls')]
    public function testParse(string $url, ?string $provider, ?string $id): void
    {
        $video = $this->source->parse($url);
        if ($provider === null) {
            self::assertNull($video);

            return;
        }
        self::assertNotNull($video);
        self::assertSame($provider, $video['provider']);
        self::assertSame($id, $video['id']);
    }

    public function testEmbedUrls(): void
    {
        $youtube = $this->source->parse('https://youtu.be/dQw4w9WgXcQ');
        $vimeo = $this->source->parse('https://vimeo.com/76979871');
        $file = $this->source->parse('/media/a.mp4');
        self::assertNotNull($youtube);
        self::assertNotNull($vimeo);
        self::assertNotNull($file);

        self::assertSame(
            'https://www.youtube-nocookie.com/embed/dQw4w9WgXcQ?autoplay=1&rel=0',
            $this->source->getEmbedUrl($youtube)
        );
        self::assertSame(
            'https://www.youtube.com/embed/dQw4w9WgXcQ?autoplay=1&rel=0',
            $this->source->getEmbedUrl($youtube, false)
        );
        self::assertSame(
            'https://player.vimeo.com/video/76979871?autoplay=1&dnt=1',
            $this->source->getEmbedUrl($vimeo)
        );
        self::assertSame('', $this->source->getEmbedUrl($file));
        self::assertSame('https://i.ytimg.com/vi/dQw4w9WgXcQ/hqdefault.jpg', $this->source->getThumbnailUrl($youtube));
        self::assertSame('', $this->source->getThumbnailUrl($vimeo));
    }
}
