<?php
declare(strict_types=1);

namespace MageOS\WidgetExamples\Model\Demo;

/**
 * Illustrations for the demo page, drawn as SVG: mountains at dusk, an ocean sunset, desert dunes, an aurora night,
 * an abstract gradient, a misty forest and a room with sports gear. Vector images stay sharp at any
 * size, need no licence and no binary files in the module. The same seed always draws the same picture.
 */
class ImageGenerator
{
    /**
     * @var int state of the random numbers (see seed() and random())
     */
    private int $state = 1;

    /**
     * All demo images
     *
     * @return array<string, string> image key => SVG
     */
    public function all(): array
    {
        return [
            'hero' => $this->mountains(1920, 800, 11),
            'slide1' => $this->ocean(1600, 900, 23),
            'slide2' => $this->dunes(1600, 900, 37),
            'slide3' => $this->aurora(1600, 900, 41),
            'slide4' => $this->abstract(1600, 900, 53),
            'slide5' => $this->forest(1600, 900, 67),
            'room' => $this->room(1600, 1000),
        ];
    }

    /**
     * Mountain ridges at dusk: violet sky, a low sun, ridges fading into the distance, mist and the first stars
     *
     * @param int $w
     * @param int $h
     * @param int $seed
     */
    public function mountains(int $w, int $h, int $seed): string
    {
        $this->seed($seed);
        $defs = $this->linear('sky', [[0, '#0b1026'], [0.35, '#2e2561'], [0.62, '#8c4a7d'], [0.82, '#f08a5d'], [1,
            '#fbd38d']], 0, 0, 0, 1)
            . $this->radial('sun', [[0, '#fff7e0', 1], [0.25, '#ffd89b', 0.9], [1, '#ff9a5a', 0]])
            . $this->linear('mist', [[0, '#f6c1a6', 0], [0.5, '#f6c1a6', 0.55], [1, '#f6c1a6', 0]], 0, 0, 0, 1)
            . $this->grainFilter();
        $body = $this->rect($w, $h, 'url(#sky)')
            . $this->stars($w, $h * 0.45, 90, 0.9)
            . sprintf(
                '<circle cx="%s" cy="%s" r="%s" fill="url(#sun)"/>',
                $this->n($w * 0.68),
                $this->n($h * 0.62),
                $this->n($h * 0.42)
            );
        $layers = [
            [0.56, 0.20, '#7b5a9e', 0.75],
            [0.64, 0.18, '#5a3f80', 0.85],
            [0.72, 0.15, '#3b2860', 0.92],
            [0.84, 0.12, '#1d1438', 1],
        ];
        foreach ($layers as $index => [$base, $amplitude, $color, $opacity]) {
            $body .= sprintf('<path d="%s" fill="%s" fill-opacity="%s"/>', $this->ridge(
                $w,
                $h,
                $h * $base,
                $h * $amplitude,
                0.55
            ), $color, $opacity);
            if ($index < 3) {
                $body .= sprintf(
                    '<rect y="%s" width="%d" height="%s" fill="url(#mist)" opacity="0.5"/>',
                    $this->n($h * ($base - 0.02)),
                    $w,
                    $this->n($h * 0.12)
                );
            }
        }

        return $this->svg($w, $h, $defs, $body . $this->grain($w, $h));
    }

    /**
     * The sun setting over a calm sea, with its reflection on the water
     *
     * @param int $w
     * @param int $h
     * @param int $seed
     */
    public function ocean(int $w, int $h, int $seed): string
    {
        $this->seed($seed);
        $horizon = $h * 0.58;
        $defs = $this->linear('sky', [[0, '#1e3a8a'], [0.45, '#7c3aed'], [0.75, '#f472b6'], [1, '#fdba74']], 0, 0, 0, 1)
            . $this->linear('sea', [[0, '#7c3aed'], [0.35, '#3b2f7a'], [1, '#0b1533']], 0, 0, 0, 1)
            . $this->radial('glow', [[0, '#fff1d6', 1], [0.3, '#fed7aa', 0.85], [1, '#fb923c', 0]])
            . $this->grainFilter();
        $sunX = $w * 0.5;
        $body = $this->rect($w, $h, 'url(#sky)')
            . sprintf(
                '<circle cx="%s" cy="%s" r="%s" fill="url(#glow)"/>',
                $this->n($sunX),
                $this->n($horizon),
                $this->n($h * 0.5)
            )
            . sprintf(
                '<circle cx="%s" cy="%s" r="%s" fill="#fff4df"/>',
                $this->n($sunX),
                $this->n($horizon - $h * 0.02),
                $this->n($h * 0.075)
            )
            . sprintf(
                '<rect y="%s" width="%d" height="%s" fill="url(#sea)"/>',
                $this->n($horizon),
                $w,
                $this->n($h - $horizon)
            );
        // the reflection: short bright strokes, wider and fainter towards the viewer
        for ($i = 0; $i < 46; $i++) {
            $t = $i / 46;
            $y = $horizon + 4 + ($h - $horizon) * $t * $t * 0.95 + $t * 10;
            $width = $w * (0.04 + 0.22 * $t) * (0.6 + 0.8 * $this->random());
            $x = $sunX - $width / 2 + ($this->random() - 0.5) * $w * 0.05 * $t;
            $body .= sprintf(
                '<rect x="%s" y="%s" width="%s" height="%s" rx="2" fill="#ffe8c7" fill-opacity="%s"/>',
                $this->n($x),
                $this->n($y),
                $this->n($width),
                $this->n(1.5 + 4 * $t),
                $this->n(0.75 - 0.6 * $t)
            );
        }
        // waves
        for ($i = 0; $i < 28; $i++) {
            $y = $horizon + ($h - $horizon) * ($i / 28) ** 1.4 + 6;
            $body .= sprintf(
                '<path d="%s" fill="none" stroke="#c4b5fd" stroke-opacity="%s" stroke-width="%s"/>',
                $this->wave($w, $y, 1.5 + $i * 0.35, 6 + $this->random() * 6),
                $this->n(0.08 + 0.1 * $this->random()),
                $this->n(0.8 + $i * 0.05)
            );
        }

        return $this->svg($w, $h, $defs, $body . $this->grain($w, $h));
    }

    /**
     * Desert dunes in warm light, each with a lit and a shaded side
     *
     * @param int $w
     * @param int $h
     * @param int $seed
     */
    public function dunes(int $w, int $h, int $seed): string
    {
        $this->seed($seed);
        $defs = $this->linear('sky', [[0, '#7dd3fc'], [0.55, '#fde2c4'], [1, '#fbc59a']], 0, 0, 0, 1)
            . $this->radial('sun', [[0, '#ffffff', 1], [0.2, '#fff7ed', 0.9], [1, '#fde68a', 0]])
            . $this->grainFilter();
        $body = $this->rect($w, $h, 'url(#sky)')
            . sprintf(
                '<circle cx="%s" cy="%s" r="%s" fill="url(#sun)"/>',
                $this->n($w * 0.22),
                $this->n($h * 0.26),
                $this->n($h * 0.22)
            );
        $layers = [
            [0.50, '#f6c28b', '#d99060'],
            [0.60, '#efa66b', '#c26a3d'],
            [0.72, '#e48a4f', '#a8522b'],
            [0.86, '#c96b35', '#7c3a1c'],
        ];
        foreach ($layers as $index => [$base, $light, $shade]) {
            $id = 'dune' . $index;
            $defs .= $this->linear($id, [[0, $light], [0.55, $light], [1, $shade]], 0, 0, 1, 1);
            $points = $this->smoothLine($w, $h * $base, $h * (0.04 + 0.008 * $index), 1.2 + 0.3 * $index);
            $body .= sprintf('<path d="%s" fill="url(#%s)"/>', $this->closedCurve($points, $w, $h), $id)
                . sprintf(
                    '<path d="%s" fill="none" stroke="#fff3e0" stroke-opacity="0.35" stroke-width="2"/>',
                    $this->curve($points)
                );
        }

        return $this->svg($w, $h, $defs, $body . $this->grain($w, $h));
    }

    /**
     * Northern lights over dark mountains, with stars
     *
     * @param int $w
     * @param int $h
     * @param int $seed
     */
    public function aurora(int $w, int $h, int $seed): string
    {
        $this->seed($seed);
        $defs = $this->linear('sky', [[0, '#020617'], [0.6, '#0b1f3a'], [1, '#123b4a']], 0, 0, 0, 1)
            . $this->linear('band1', [[0, '#22d3ee', 0], [0.5, '#34d399', 0.85], [1, '#a78bfa', 0]], 0, 0, 1, 0)
            . $this->linear('band2', [[0, '#a78bfa', 0], [0.4, '#5eead4', 0.7], [1, '#22c55e', 0]], 0, 0, 1, 0)
            . '<filter id="blur" x="-20%" y="-50%" width="140%" height="200%"><feGaussianBlur '
            . 'stdDeviation="28"/></filter>'
            . $this->grainFilter();
        $body = $this->rect($w, $h, 'url(#sky)') . $this->stars($w, $h * 0.85, 220, 1);
        foreach ([['band1', 0.30, 90], ['band2', 0.42, 70], ['band1', 0.22, 50]] as [$band, $y, $thickness]) {
            $points = $this->smoothLine($w, $h * $y, $h * 0.06, 1.3);
            $body .= sprintf(
                '<path d="%s" fill="none" stroke="url(#%s)" stroke-width="%d" stroke-linecap="round" '
                    . 'filter="url(#blur)" opacity="0.9"/>',
                $this->curve($points),
                $band,
                $thickness
            );
        }
        $body .= sprintf('<path d="%s" fill="#06121f"/>', $this->ridge($w, $h, $h * 0.80, $h * 0.16, 0.5))
            . sprintf('<path d="%s" fill="#020a12"/>', $this->ridge($w, $h, $h * 0.90, $h * 0.08, 0.45));

        return $this->svg($w, $h, $defs, $body . $this->grain($w, $h));
    }

    /**
     * Soft colour fields, like a mesh gradient
     *
     * @param int $w
     * @param int $h
     * @param int $seed
     */
    public function abstract(int $w, int $h, int $seed): string
    {
        $this->seed($seed);
        $defs = '<filter id="soft" x="-50%" y="-50%" width="200%" height="200%"><feGaussianBlur stdDeviation="'
            . $this->n($h * 0.12) . '"/></filter>' . $this->grainFilter();
        $body = $this->rect($w, $h, '#1e1b4b') . '<g filter="url(#soft)">';
        $colors = ['#f43f5e', '#8b5cf6', '#06b6d4', '#f59e0b', '#ec4899', '#3b82f6', '#10b981'];
        foreach ($colors as $index => $color) {
            $body .= sprintf(
                '<circle cx="%s" cy="%s" r="%s" fill="%s" fill-opacity="0.85"/>',
                $this->n($w * (($index + 0.5) / count($colors) + ($this->random() - 0.5) * 0.12)),
                $this->n($h * (0.1 + 0.8 * $this->random())),
                $this->n($h * (0.25 + 0.2 * $this->random())),
                $color
            );
        }
        $body .= '</g>';

        return $this->svg($w, $h, $defs, $body . $this->grain($w, $h, 0.12));
    }

    /**
     * Rolling hills with pine trees in the morning mist
     *
     * @param int $w
     * @param int $h
     * @param int $seed
     */
    public function forest(int $w, int $h, int $seed): string
    {
        $this->seed($seed);
        $defs = $this->linear('sky', [[0, '#bae6fd'], [0.6, '#e0f2fe'], [1, '#fef9c3']], 0, 0, 0, 1)
            . $this->linear('mist', [[0, '#f0fdf4', 0], [0.6, '#f0fdf4', 0.8], [1, '#f0fdf4', 0]], 0, 0, 0, 1)
            . $this->radial('sun', [[0, '#fffbeb', 1], [1, '#fef3c7', 0]])
            . $this->grainFilter();
        $body = $this->rect($w, $h, 'url(#sky)')
            . sprintf(
                '<circle cx="%s" cy="%s" r="%s" fill="url(#sun)"/>',
                $this->n($w * 0.75),
                $this->n($h * 0.3),
                $this->n($h * 0.3)
            );
        $layers = [
            [0.52, '#86b8a0', '#6d9c86', 0],
            [0.62, '#5c9a7b', '#4a8065', 26],
            [0.74, '#3a7a5a', '#2c6248', 20],
            [0.88, '#1f5a3e', '#163f2c', 14],
        ];
        foreach ($layers as [$base, $hill, $tree, $trees]) {
            $points = $this->smoothLine($w, $h * $base, $h * 0.045, 1.5);
            $body .= sprintf('<path d="%s" fill="%s"/>', $this->closedCurve($points, $w, $h), $hill);
            $scale = $base;
            for ($i = 0; $i < $trees; $i++) {
                $x = $w * $this->random();
                $y = $this->heightAt($points, $x) + 4;
                $treeHeight = $h * (0.06 + 0.07 * $this->random()) * $scale * 1.6;
                $body .= $this->pine($x, $y, $treeHeight, $tree);
            }
            $body .= sprintf(
                '<rect y="%s" width="%d" height="%s" fill="url(#mist)" opacity="0.55"/>',
                $this->n($h * ($base - 0.04)),
                $w,
                $this->n($h * 0.1)
            );
        }

        return $this->svg($w, $h, $defs, $body . $this->grain($w, $h));
    }

    /**
     * A room with sports gear, for the "shop the look" widget
     *
     * A bag and a bottle on a bench, an exercise ball and a foam roller. DemoContent places the dots on them.
     *
     * @param int $w
     * @param int $h
     */
    public function room(int $w, int $h): string
    {
        $defs = $this->linear('wall', [[0, '#efe6da'], [1, '#e2d3c1']], 0, 0, 0, 1)
            . $this->linear('floor', [[0, '#b98d64'], [1, '#94683f']], 0, 0, 0, 1)
            . $this->linear('day', [[0, '#bfe3f5'], [1, '#fdf3d8']], 0, 0, 0, 1)
            . $this->linear('wood', [[0, '#8a5a34'], [1, '#6b4224']], 0, 0, 0, 1)
            . $this->linear('bag', [[0, '#3f4a5c'], [1, '#262e3b']], 0, 0, 0, 1)
            . $this->linear('bottle', [[0, '#5eb8c9'], [1, '#2f8698']], 0, 0, 1, 0)
            . '<radialGradient id="ball" cx="0.35" cy="0.3" r="0.8"><stop offset="0" stop-color="#7db3ea"/>'
            . '<stop offset="1" stop-color="#235a9c"/></radialGradient>'
            . $this->grainFilter();
        $shapes = [
            '<rect width="1600" height="720" fill="url(#wall)"/>',
            '<rect y="720" width="1600" height="280" fill="url(#floor)"/>',
            '<rect y="700" width="1600" height="20" fill="#f7f1e8"/>',
            '<path d="M0 790H1600M0 880H1600" stroke="#7d5632" stroke-opacity="0.35" stroke-width="3"/>',
            // window with hills, and its light on the floor
            '<rect x="960" y="90" width="460" height="400" rx="6" fill="#ffffff"/>',
            '<rect x="980" y="110" width="420" height="360" fill="url(#day)"/>',
            '<path d="M980 400q110 -90 210 -30t210 -40v140h-420z" fill="#8fb996"/>',
            '<path d="M1190 110v360M980 290h420" stroke="#ffffff" stroke-width="14"/>',
            '<path d="M900 1000L1010 720H1400L1430 1000z" fill="#fff3d6" fill-opacity="0.18"/>',
            // picture on the wall
            '<rect x="250" y="120" width="260" height="300" fill="#ffffff" stroke="#6b4224" stroke-width="10"/>',
            '<circle cx="410" cy="225" r="46" fill="#e9a26b"/>',
            '<path d="M270 400V330q60 -70 120 0t100 -20v90z" fill="#5d7f73"/>',
            // rug
            '<ellipse cx="820" cy="890" rx="640" ry="85" fill="#dcd3e6"/>',
            '<ellipse cx="820" cy="890" rx="570" ry="68" fill="none" stroke="#a996bf" stroke-width="6"/>',
            // bench
            '<path d="M200 660v200M700 660v200" stroke="#5a371d" stroke-width="28"/>',
            '<rect x="150" y="620" width="600" height="44" rx="8" fill="url(#wood)"/>',
            // bag on the bench
            '<path d="M330 430q0 -90 80 -90t80 90" fill="none" stroke="#1c222c" stroke-width="16"/>',
            '<rect x="230" y="420" width="360" height="202" rx="38" fill="url(#bag)"/>',
            '<path d="M240 490H580" stroke="#8fa0b8" stroke-width="5" stroke-dasharray="12 8"/>',
            '<rect x="330" y="520" width="160" height="76" rx="12" fill="#4d5a70"/>',
            // bottle on the bench
            '<rect x="655" y="430" width="38" height="34" rx="6" fill="#27323d"/>',
            '<path d="M644 480q0 -20 20 -20h20q20 0 20 20v126q0 16 -16 16h-28q-16 0 -16 -16z" fill="url(#bottle)"/>',
            '<rect x="644" y="520" width="60" height="44" fill="#ffffff" fill-opacity="0.35"/>',
            // exercise ball
            '<ellipse cx="1000" cy="878" rx="170" ry="24" fill="#000000" fill-opacity="0.2"/>',
            '<circle cx="1000" cy="705" r="172" fill="url(#ball)"/>',
            '<path d="M836 655q164 70 328 0M830 720q170 76 340 0M850 790q150 58 300 0" fill="none" '
                . 'stroke="#1c4a82" stroke-opacity="0.5" stroke-width="5"/>',
            // foam roller
            '<ellipse cx="575" cy="944" rx="190" ry="16" fill="#000000" fill-opacity="0.2"/>',
            '<path d="M430 846h290q30 0 30 48t-30 48h-290z" fill="#e2574c"/>',
            '<path d="M500 846v96M560 846v96M620 846v96M680 846v96" stroke="#b83f36" stroke-width="8"/>',
            '<ellipse cx="430" cy="894" rx="30" ry="48" fill="#f08a80"/>',
            '<ellipse cx="430" cy="894" rx="13" ry="22" fill="#8f2f28"/>',
            // plant
            '<path d="M1450 780Q1420 600 1330 560Q1350 690 1450 780Q1440 560 1470 470Q1530 590 1460 780'
                . 'Q1500 640 1580 610Q1570 720 1465 780z" fill="#4c8a63"/>',
            '<path d="M1390 770h140l-20 140h-100z" fill="#d9825b"/>',
        ];
        $scale = sprintf('<g transform="scale(%s %s)">', $this->n($w / 1600), $this->n($h / 1000));

        return $this->svg($w, $h, $defs, $scale . implode('', $shapes) . '</g>' . $this->grain($w, $h));
    }

    // ----------------------------------------------------------------------------------------------- drawing helpers

    /**
     * The SVG document
     *
     * @param int $w
     * @param int $h
     * @param string $defs
     * @param string $body
     */
    private function svg(int $w, int $h, string $defs, string $body): string
    {
        return sprintf(
            '<svg xmlns="http://www.w3.org/2000/svg" width="%1$d" height="%2$d" viewBox="0 0 %1$d %2$d" '
                . 'preserveAspectRatio="xMidYMid slice"><defs>%3$s</defs>%4$s</svg>',
            $w,
            $h,
            $defs,
            $body
        ) . "\n";
    }

    /**
     * A rectangle over the whole width
     *
     * @param int $w
     * @param int|float $h
     * @param string $fill
     */
    private function rect(int $w, int|float $h, string $fill): string
    {
        return sprintf('<rect width="%d" height="%s" fill="%s"/>', $w, $this->n($h), $fill);
    }

    /**
     * A linear gradient; each stop is offset, colour and opacity (optional)
     *
     * @param string $id
     * @param list<array{0:float|int,1:string,2?:float|int}> $stops
     * @param float $x1
     * @param float $y1
     * @param float $x2
     * @param float $y2
     */
    private function linear(string $id, array $stops, float $x1, float $y1, float $x2, float $y2): string
    {
        return sprintf(
            '<linearGradient id="%s" x1="%s" y1="%s" x2="%s" y2="%s">%s</linearGradient>',
            $id,
            $x1,
            $y1,
            $x2,
            $y2,
            $this->stops($stops)
        );
    }

    /**
     * A radial gradient
     *
     * @param string $id
     * @param list<array{0:float|int,1:string,2?:float|int}> $stops
     */
    private function radial(string $id, array $stops): string
    {
        return sprintf('<radialGradient id="%s">%s</radialGradient>', $id, $this->stops($stops));
    }

    /**
     * The stops of a gradient
     *
     * @param list<array{0:float|int,1:string,2?:float|int}> $stops
     */
    private function stops(array $stops): string
    {
        $html = '';
        foreach ($stops as $stop) {
            $html .= sprintf(
                '<stop offset="%s" stop-color="%s" stop-opacity="%s"/>',
                $stop[0],
                $stop[1],
                $stop[2] ?? 1
            );
        }

        return $html;
    }

    /**
     * A fine film grain over the picture, so the gradients don't band
     */
    private function grainFilter(): string
    {
        return '<filter id="grain" x="0" y="0" width="100%" height="100%">'
            . '<feTurbulence type="fractalNoise" baseFrequency="0.85" numOctaves="2" stitchTiles="stitch"/>'
            . '<feColorMatrix type="saturate" values="0"/></filter>';
    }

    /**
     * The film grain layer
     *
     * @param int $w
     * @param int $h
     * @param float $opacity
     */
    private function grain(int $w, int $h, float $opacity = 0.07): string
    {
        return sprintf(
            '<rect width="%d" height="%d" filter="url(#grain)" opacity="%s" style="mix-blend-mode:overlay"/>',
            $w,
            $h,
            $opacity
        );
    }

    /**
     * Stars of random size and brightness in the upper part of the picture
     *
     * @param int $w
     * @param float $maxY
     * @param int $count
     * @param float $maxOpacity
     */
    private function stars(int $w, float $maxY, int $count, float $maxOpacity): string
    {
        $html = '<g fill="#ffffff">';
        for ($i = 0; $i < $count; $i++) {
            $y = $maxY * $this->random() ** 1.6;
            $html .= sprintf(
                '<circle cx="%s" cy="%s" r="%s" fill-opacity="%s"/>',
                $this->n($w * $this->random()),
                $this->n($y),
                $this->n(0.5 + 1.3 * $this->random() ** 3),
                $this->n($maxOpacity * (0.25 + 0.75 * $this->random()) * (1 - $y / $maxY * 0.7))
            );
        }

        return $html . '</g>';
    }

    /**
     * A mountain ridge (midpoint displacement), closed to the bottom of the picture
     *
     * @param int $w
     * @param int $h
     * @param float $base
     * @param float $amplitude
     * @param float $roughness
     */
    private function ridge(int $w, int $h, float $base, float $amplitude, float $roughness): string
    {
        $segments = 128;
        $heights = array_fill(0, $segments + 1, 0.0);
        $heights[0] = ($this->random() - 0.5) * $amplitude;
        $heights[$segments] = ($this->random() - 0.5) * $amplitude;
        $scale = $amplitude;
        for ($step = $segments; $step > 1; $step = intdiv($step, 2)) {
            $half = intdiv($step, 2);
            $stride = $step;
            for ($i = $half; $i < $segments; $i += $stride) {
                $heights[$i] = ($heights[$i - $half] + $heights[$i + $half]) / 2 + ($this->random() * 2 - 1) * $scale;
            }
            $scale *= $roughness;
        }
        $path = sprintf('M0 %d', $h);
        foreach ($heights as $i => $height) {
            $path .= sprintf(' L%s %s', $this->n($w * $i / $segments), $this->n($base - $height));
        }

        return $path . sprintf(' L%d %d Z', $w, $h);
    }

    /**
     * Points of a smooth line around $base (a sum of a few sine waves with random phases)
     *
     * @param int $w
     * @param float $base
     * @param float $amplitude
     * @param float $waves
     * @return list<array{float, float}>
     */
    private function smoothLine(int $w, float $base, float $amplitude, float $waves): array
    {
        $components = [];
        for ($k = 0; $k < 3; $k++) {
            $components[] = [($waves * (1 + $k * 1.1)) * (0.8 + 0.4 * $this->random()), $this->random() * 2 * M_PI,
                1 / ($k + 1) ** 1.5];
        }
        $points = [];
        for ($i = 0; $i <= 40; $i++) {
            $x = $w * $i / 40;
            $y = $base;
            foreach ($components as [$frequency, $phase, $weight]) {
                $y += $amplitude * $weight * sin(2 * M_PI * $frequency * $x / $w + $phase);
            }
            $points[] = [$x, $y];
        }

        return $points;
    }

    /**
     * The height of a line of points at x, interpolated
     *
     * @param list<array{float,float}> $points
     * @param float $x
     */
    private function heightAt(array $points, float $x): float
    {
        foreach ($points as $i => [$px, $py]) {
            if ($px >= $x && $i > 0) {
                [$qx, $qy] = $points[$i - 1];

                return $qy + ($py - $qy) * ($x - $qx) / max(0.001, $px - $qx);
            }
        }

        return $points[count($points) - 1][1];
    }

    /**
     * A smooth path through the points (Catmull-Rom as cubic Bézier curves)
     *
     * @param list<array{float,float}> $points
     */
    private function curve(array $points): string
    {
        $count = count($points);
        $path = sprintf('M%s %s', $this->n($points[0][0]), $this->n($points[0][1]));
        for ($i = 0; $i < $count - 1; $i++) {
            $p0 = $points[max(0, $i - 1)];
            $p1 = $points[$i];
            $p2 = $points[$i + 1];
            $p3 = $points[min($count - 1, $i + 2)];
            $path .= sprintf(
                ' C%s %s %s %s %s %s',
                $this->n($p1[0] + ($p2[0] - $p0[0]) / 6),
                $this->n($p1[1] + ($p2[1] - $p0[1]) / 6),
                $this->n($p2[0] - ($p3[0] - $p1[0]) / 6),
                $this->n($p2[1] - ($p3[1] - $p1[1]) / 6),
                $this->n($p2[0]),
                $this->n($p2[1])
            );
        }

        return $path;
    }

    /**
     * A smooth path through the points, closed to the bottom of the picture
     *
     * @param list<array{float,float}> $points
     * @param int $w
     * @param int $h
     */
    private function closedCurve(array $points, int $w, int $h): string
    {
        return $this->curve($points) . sprintf(' L%d %d L0 %d Z', $w, $h, $h);
    }

    /**
     * A wave line across the picture
     *
     * @param int $w
     * @param float $y
     * @param float $amplitude
     * @param float $wavelength
     */
    private function wave(int $w, float $y, float $amplitude, float $wavelength): string
    {
        $path = sprintf('M0 %s', $this->n($y));
        $period = $w / $wavelength;
        $phase = $this->random() * $period;
        for ($x = 0.0; $x < $w; $x += $period / 2) {
            $path .= sprintf(
                ' Q%s %s %s %s',
                $this->n($x + $phase / 4 + $period / 4),
                $this->n($y - $amplitude),
                $this->n($x + $period / 2),
                $this->n($y)
            );
        }

        return $path;
    }

    /**
     * A pine tree
     *
     * @param float $x
     * @param float $y
     * @param float $height
     * @param string $color
     */
    private function pine(float $x, float $y, float $height, string $color): string
    {
        $width = $height * 0.42;
        $points = [];
        $tiers = 3;
        for ($t = 0; $t < $tiers; $t++) {
            $top = $y - $height + $height * 0.28 * $t;
            $bottom = $top + $height * 0.45;
            $half = $width * (0.55 + 0.25 * $t) / 2;
            $points[] = sprintf(
                '<polygon points="%s,%s %s,%s %s,%s" fill="%s"/>',
                $this->n($x),
                $this->n($top),
                $this->n($x - $half),
                $this->n($bottom),
                $this->n($x + $half),
                $this->n($bottom),
                $color
            );
        }

        return implode('', $points);
    }

    /**
     * A number for SVG, with at most one decimal
     *
     * @param float|int $value
     */
    private function n(float|int $value): string
    {
        return rtrim(rtrim(number_format((float)$value, 1, '.', ''), '0'), '.');
    }

    /**
     * Starts the random numbers from a seed, so every image is drawn the same each time
     *
     * @param int $seed
     */
    private function seed(int $seed): void
    {
        $this->state = $seed * 2654435761 % 4294967296 ?: 1;
    }

    /**
     * A deterministic number from 0 to 1 (xorshift), independent of PHP's global random state
     */
    private function random(): float
    {
        $x = $this->state;
        $x ^= ($x << 13) & 0xFFFFFFFF;
        $x ^= $x >> 17;
        $x ^= ($x << 5) & 0xFFFFFFFF;
        $this->state = $x & 0xFFFFFFFF ?: 1;

        return $this->state / 4294967296;
    }
}
