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
    /**
     * The parsed video; null when the URL is not supported
     *
     * @var array{provider:string,id:string,url:string}|null
     */
    private ?array $video = null;

    /**
     * Whether the URL was read (see getVideo())
     *
     * @var bool
     */
    private bool $videoRead = false;

    /**
     * Constructor
     *
     * @param Conditions $conditionsHelper
     * @param Context $context
     * @param VideoSource $videoSource
     * @param array<string,mixed> $data
     */
    public function __construct(
        Conditions $conditionsHelper,
        Context $context,
        private readonly VideoSource $videoSource,
        array $data = []
    ) {
        parent::__construct($conditionsHelper, $context, $data);
    }

    /**
     * The video of the widget, as VideoSource::parse() reads it; null when the URL is not supported
     *
     * @return array{provider: string, id: string, url: string}|null
     */
    public function getVideo(): ?array
    {
        if (!$this->videoRead) {
            $this->videoRead = true;
            $url = trim($this->getText('video_url'));
            if ($url !== '' && str_starts_with($url, '/')) {
                // a file in the media folder or the store: a full URL of this store
                $url = $this->getPreparedUrl($url);
            }
            $this->video = $this->videoSource->parse($url);
        }

        return $this->video;
    }

    /**
     * The provider of the video (youtube, vimeo or file); empty without a video
     */
    public function getProvider(): string
    {
        return $this->getVideo()['provider'] ?? '';
    }

    /**
     * The player URL for the iframe; empty for a video file
     */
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
        return str_replace(':', ' / ', $this->getOption(
            'aspect_ratio',
            ['16:9', '4:3', '1:1', '9:16', '21:9'],
            '16:9'
        ));
    }

    /**
     * The name of the provider, for the play button label
     */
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
