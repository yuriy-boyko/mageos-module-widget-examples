<?php
declare(strict_types=1);

namespace MageOS\WidgetExamples\Model;

/**
 * Reads the video URL an editor typed (YouTube, Vimeo or a video file) into what the video widget needs.
 */
class VideoSource
{
    public const YOUTUBE = 'youtube';
    public const VIMEO = 'vimeo';
    public const FILE = 'file';

    /**
     * @return array{provider: string, id: string, url: string}|null null when the URL isn't a supported video
     */
    public function parse(string $url): ?array
    {
        $url = trim($url);
        if ($url === '') {
            return null;
        }
        if (preg_match('/^[A-Za-z0-9_-]{11}$/', $url)) {
            return ['provider' => self::YOUTUBE, 'id' => $url, 'url' => 'https://www.youtube.com/watch?v=' . $url];
        }
        if (!preg_match('#^https?://#i', $url) && !str_starts_with($url, '/')) {
            return null;
        }
        $host = strtolower((string)parse_url($url, PHP_URL_HOST));
        $path = (string)parse_url($url, PHP_URL_PATH);
        $host = preg_replace('/^(www\.|m\.)/', '', $host);

        if (in_array($host, ['youtube.com', 'youtube-nocookie.com', 'music.youtube.com'], true)) {
            parse_str((string)parse_url($url, PHP_URL_QUERY), $query);
            $id = is_string($query['v'] ?? null) ? $query['v'] : '';
            if ($id === '' && preg_match('#^/(?:embed|shorts|live|v)/([^/?]+)#', $path, $matches)) {
                $id = $matches[1];
            }

            return $this->youtube($id);
        }
        if ($host === 'youtu.be') {
            return $this->youtube(trim($path, '/'));
        }
        if (in_array($host, ['vimeo.com', 'player.vimeo.com'], true)) {
            return preg_match('#^/(?:video/)?(\d+)#', $path, $matches)
                ? ['provider' => self::VIMEO, 'id' => $matches[1], 'url' => 'https://vimeo.com/' . $matches[1]]
                : null;
        }
        if (preg_match('/\.(mp4|webm|ogv|ogg|mov)$/i', $path)) {
            return ['provider' => self::FILE, 'id' => '', 'url' => $url];
        }

        return null;
    }

    /**
     * The player URL for an iframe; '' for a video file
     */
    public function getEmbedUrl(array $video, bool $privacyMode = true): string
    {
        return match ($video['provider']) {
            self::YOUTUBE => 'https://www.' . ($privacyMode ? 'youtube-nocookie.com' : 'youtube.com')
                . '/embed/' . rawurlencode($video['id']) . '?autoplay=1&rel=0',
            self::VIMEO => 'https://player.vimeo.com/video/' . rawurlencode($video['id'])
                . '?autoplay=1' . ($privacyMode ? '&dnt=1' : ''),
            default => '',
        };
    }

    /**
     * A still image of the provider when the editor set no poster ('' when the provider has none without an API call)
     */
    public function getThumbnailUrl(array $video): string
    {
        return $video['provider'] === self::YOUTUBE
            ? 'https://i.ytimg.com/vi/' . rawurlencode($video['id']) . '/hqdefault.jpg'
            : '';
    }

    /**
     * @return array{provider: string, id: string, url: string}|null
     */
    private function youtube(string $id): ?array
    {
        return preg_match('/^[A-Za-z0-9_-]{11}$/', $id)
            ? ['provider' => self::YOUTUBE, 'id' => $id, 'url' => 'https://www.youtube.com/watch?v=' . $id]
            : null;
    }
}
