<?php
declare(strict_types=1);

namespace MageOS\WidgetExamples\Block\Widget;

use Magento\Framework\View\Element\Template\Context;
use Magento\Widget\Helper\Conditions;
use MageOS\WidgetExamples\Model\VideoSource;

/**
 * Video: YouTube or Vimeo loaded only when the visitor clicks play (a poster until then), or a video file.
 */
class Video extends AbstractWidget
{
    /** @var array{provider: string, id: string, url: string}|false|null */
    private array|false|null $video = null;

    public function __construct(
        Conditions $conditionsHelper,
        Context $context,
        private readonly VideoSource $videoSource,
        array $data = []
    ) {
        parent::__construct($conditionsHelper, $context, $data);
    }

    /**
     * @return array{provider: string, id: string, url: string}|null
     */
    public function getVideo(): ?array
    {
        if ($this->video === null) {
            $url = trim($this->getText('video_url'));
            if ($url !== '' && str_starts_with($url, '/')) {
                // a file in the media folder or the store: a full URL of this store
                $url = $this->getPreparedUrl($url);
            }
            $this->video = $this->videoSource->parse($url) ?? false;
        }

        return $this->video ?: null;
    }

    public function getProvider(): string
    {
        return $this->getVideo()['provider'] ?? '';
    }

    public function getEmbedUrl(): string
    {
        $video = $this->getVideo();

        return $video ? $this->videoSource->getEmbedUrl($video, $this->getFlag('privacy_mode', true)) : '';
    }

    /**
     * The editor's poster image, or the provider's still image
     */
    public function getPosterUrl(): string
    {
        $poster = $this->getImageUrl('poster');
        if ($poster !== '') {
            return $poster;
        }
        $video = $this->getVideo();

        return $video ? $this->videoSource->getThumbnailUrl($video) : '';
    }

    /**
     * Aspect ratio for CSS (`16 / 9`)
     */
    public function getAspectRatio(): string
    {
        return str_replace(':', ' / ', $this->getOption('aspect_ratio', ['16:9', '4:3', '1:1', '9:16', '21:9'], '16:9'));
    }

    public function getProviderLabel(): string
    {
        return match ($this->getProvider()) {
            VideoSource::YOUTUBE => 'YouTube',
            VideoSource::VIMEO => 'Vimeo',
            VideoSource::FILE => (string)__('Video file'),
            default => '',
        };
    }
}
