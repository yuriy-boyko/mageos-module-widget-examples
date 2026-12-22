<?php
declare(strict_types=1);

namespace MageOS\WidgetExamples\Model\Demo;

/**
 * The demo page: every example widget in its main variants, as Page Builder content (a row per widget with a heading,
 * a short note and one CMS Widget element per variant).
 */
class DemoContent
{
    private const NS = 'MageOS\\WidgetExamples\\Block\\Widget\\';
    private const TEMPLATE = 'MageOS_WidgetExamples::widget/';

    /**
     * The sections of the page: title, note and the widgets (block class, parameters) of each.
     *
     * @param array<string,string> $images image paths (see DemoImages)
     * @param list<int> $productIds
     * @param string $videoFile URL of a video file, '' for none
     * @param \DateTimeInterface $now in the time zone of the store view
     * @param list<int> $categoryIds
     * @return list<array{title: string, note: string, widgets: list<array{string, array<string, mixed>}>}>
     */
    public function getSections(
        array $images,
        array $productIds,
        string $videoFile,
        \DateTimeInterface $now,
        array $categoryIds = []
    ): array {
        $image = static fn (string $key): string => $images[$key] ?? '';
        $date = static fn (string $modify): string => \DateTimeImmutable::createFromInterface($now)->modify($modify)
            ->format('Y-m-d H:i');
        $sections = [];

        $sections[] = ['title' => 'Hero Banner',
            'note' => 'Content on the left, centred and on the right; light text on a '
            . 'darkened image and dark text on a lightened one; three heights. The text keeps quotes, braces and 100%.',
            'widgets' => [
                [self::NS . 'Banner', [
                    'template' => self::TEMPLATE . 'banner.phtml', 'image' => $image('hero'), 'alt' => 'Hero image',
                    'heading' => 'New season, new colours',
                    'text' => "Light text, medium overlay, content on the left.\n"
                        . 'Second line with "quotes", {braces} and 100%.',
                    'button_label' => 'Shop now', 'link' => '/', 'position' => 'left', 'theme' => 'light',
                    'overlay' => 'medium', 'height' => 'medium',
                ]],
                [self::NS . 'Banner', [
                    'template' => self::TEMPLATE . 'banner.phtml', 'image' => $image('slide2'),
                    'image_mobile' => $image('slide1'),
                    'heading' => 'Centred, strong overlay', 'text' => 'Large height. Phones show another image.',
                    'button_label' => 'Discover', 'link' => '/', 'position' => 'center', 'theme' => 'light',
                    'overlay' => 'strong', 'height' => 'large',
                ]],
                [self::NS . 'Banner', [
                    'template' => self::TEMPLATE . 'banner.phtml', 'image' => $image('slide3'),
                    'heading' => 'Dark text on the right', 'text' => 'Small height, light overlay.',
                    'button_label' => '', 'link' => '', 'position' => 'right', 'theme' => 'dark',
                    'overlay' => 'light', 'height' => 'small',
                ]],
            ]];

        $basicSlides = [
            ['image' => $image('slide1'), 'alt' => 'Slide 1', 'link' => '/'],
            ['image' => $image('slide2'), 'alt' => 'Slide 2', 'link' => ''],
            ['image' => $image('slide3'), 'alt' => 'Slide 3', 'link' => '/'],
        ];
        $sections[] = ['title' => 'Basic Slider',
            'note' => 'One image at a time. Swipe, use the arrows or the dots, or the '
            . 'arrow keys when the slider has the focus. First: very wide (21:9) with arrows and dots, linked slides. '
            . 'Second: classic (4:3), dots only.',
            'widgets' => [
                [self::NS . 'BasicSlider', [
                    'template' => self::TEMPLATE . 'slider-basic.phtml', 'repeatable_slides' => $basicSlides,
                    'aspect_ratio' => '21:9', 'show_arrows' => '1', 'show_dots' => '1',
                ]],
                [self::NS . 'BasicSlider', [
                    'template' => self::TEMPLATE . 'slider-basic.phtml',
                    'repeatable_slides' => array_reverse($basicSlides),
                    'aspect_ratio' => '4:3', 'show_arrows' => '0', 'show_dots' => '1',
                ]],
            ]];

        $advancedSlides = [
            ['image' => $image('slide4'), 'image_mobile' => '', 'alt' => '', 'heading' => 'Caption on the left',
                'text' => "White text, dark overlay.\nThe button links to the home page.", 'button_label' => 'Shop now',
                'link' => '/', 'position' => 'left', 'text_color' => 'rgba(255,255,255,1)',
                'overlay_color' => 'rgba(0,0,0,0.35)'],
            ['image' => $image('slide5'), 'image_mobile' => '', 'alt' => '', 'heading' => 'Centred caption',
                'text' => 'Dark text, light overlay. The whole slide is the link (no button label).',
                'button_label' => '', 'link' => '/', 'position' => 'center', 'text_color' => 'rgba(17,24,39,1)',
                'overlay_color' => 'rgba(255,255,255,0.45)'],
            ['image' => $image('slide3'), 'image_mobile' => '', 'alt' => '', 'heading' => 'Caption on the right',
                'text' => 'Default colours.', 'button_label' => 'See more', 'link' => '/', 'position' => 'right',
                'text_color' => '', 'overlay_color' => 'rgba(0,0,0,0.25)'],
            ['image' => $image('slide1'), 'image_mobile' => '', 'alt' => 'Slide without caption', 'heading' => '',
                'text' => '', 'button_label' => '', 'link' => '', 'position' => 'left', 'text_color' => '',
                'overlay_color' => ''],
            ['image' => $image('slide2'), 'image_mobile' => '', 'alt' => 'Slide without caption', 'heading' => '',
                'text' => '', 'button_label' => '', 'link' => '', 'position' => 'left', 'text_color' => '',
                'overlay_color' => ''],
        ];
        $sections[] = ['title' => 'Advanced Slider',
            'note' => 'First: one slide per view, autoplay every 5 seconds (it pauses under the mouse or the keyboard '
            . 'focus), loop, captions in three positions and colours. Second: three per view (two on phones), square '
            . 'slides with a gap, no autoplay, no loop (the arrows stop at the ends), no dots.',
            'widgets' => [
                [self::NS . 'AdvancedSlider', [
                    'template' => self::TEMPLATE . 'slider-advanced.phtml', 'repeatable_slides' => $advancedSlides,
                    'per_view' => '1', 'per_view_mobile' => '1', 'gap' => '0', 'aspect_ratio' => '21:9',
                    'autoplay' => '1', 'interval' => '5', 'loop' => '1', 'show_arrows' => '1', 'show_dots' => '1',
                ]],
                [self::NS . 'AdvancedSlider', [
                    'template' => self::TEMPLATE . 'slider-advanced.phtml', 'repeatable_slides' => $advancedSlides,
                    'per_view' => '3', 'per_view_mobile' => '2', 'gap' => '16', 'aspect_ratio' => '1:1',
                    'autoplay' => '0', 'interval' => '5', 'loop' => '0', 'show_arrows' => '1', 'show_dots' => '0',
                ]],
            ]];

        $videos = [
            [self::NS . 'Video', [
                'template' => self::TEMPLATE . 'video.phtml',
                'video_url' => 'https://www.youtube.com/watch?v=aqz-KE-bpKQ',
                'title' => 'YouTube, privacy-enhanced mode, YouTube\'s own still image', 'aspect_ratio' => '16:9',
                'privacy_mode' => '1', 'background' => '0',
            ]],
            [self::NS . 'Video', [
                'template' => self::TEMPLATE . 'video.phtml', 'video_url' => 'https://vimeo.com/76979871',
                'title' => 'Vimeo with a poster image', 'poster' => $image('slide1'), 'aspect_ratio' => '21:9',
                'privacy_mode' => '1', 'background' => '0',
            ]],
        ];
        if ($videoFile !== '') {
            $videos[] = [self::NS . 'Video', [
                'template' => self::TEMPLATE . 'video.phtml', 'video_url' => $videoFile,
                'title' => 'Video file with controls',
                'poster' => $image('slide2'), 'aspect_ratio' => '16:9', 'privacy_mode' => '1', 'background' => '0',
            ]];
            $videos[] = [self::NS . 'Video', [
                'template' => self::TEMPLATE . 'video.phtml', 'video_url' => $videoFile, 'title' => 'Background video',
                'aspect_ratio' => '21:9', 'privacy_mode' => '1', 'background' => '1',
            ]];
        }
        $sections[] = ['title' => 'Video',
            'note' => 'YouTube and Vimeo load only when you press play. In the Page Builder '
            . 'stage the widget shows a poster instead of a player (preview template).'
            . ($videoFile === '' ? ' Run the command with --video-file=<url> to add the video file variants.' : ''),
            'widgets' => $videos];

        $cards = [
            ['image' => $image('slide1'), 'title' => 'Card with a link label',
                'content' => '<p>Rich text from the editor: <strong>bold</strong>, <em>italic</em> and a list:</p>'
                    . '<ul><li>One</li><li>Two</li></ul>', 'link' => '/', 'link_label' => 'Read more'],
            ['image' => $image('slide2'), 'title' => 'The whole card is a link',
                'content' => '<p>No link label: the image and the title are the link.</p>', 'link' => '/',
                'link_label' => ''],
            ['image' => '', 'title' => 'Card without an image',
                'content' => '<p>Text only. A script typed in the editor is '
                . 'removed: <script>alert(1)</script></p>', 'link' => '', 'link_label' => ''],
            ['image' => $image('slide3'), 'title' => 'Special characters: | ` ^ { } % " \' & < >',
                'content' => '<p>Kept exactly as typed.</p>', 'link' => '', 'link_label' => ''],
        ];
        $sections[] = ['title' => 'Cards', 'note' => 'Boxed cards in three columns, then plain cards in four columns.',
            'widgets' => [
                [self::NS . 'Cards', [
                    'template' => self::TEMPLATE . 'cards.phtml', 'heading' => 'Boxed, three columns',
                    'repeatable_cards' => array_slice($cards, 0, 3), 'columns' => '3', 'style' => 'boxed',
                ]],
                [self::NS . 'Cards', [
                    'template' => self::TEMPLATE . 'cards.phtml', 'heading' => 'Plain, four columns',
                    'repeatable_cards' => $cards, 'columns' => '4', 'style' => 'plain',
                ]],
            ]];

        $sections[] = ['title' => 'Filterable Grid',
            'note' => 'Choose colours and sizes: an item is shown when it has a chosen value of every filter in use. '
            . 'The items are linked to the filter values in the widget form ("Select First filter").',
            'widgets' => [[self::NS . 'FilterGrid', [
                'template' => self::TEMPLATE . 'filter-grid.phtml', 'heading' => 'Find your style',
                'filter1_label' => 'Colour', 'repeatable_filter1' => [
                    ['_id' => 'r00000000c1', 'title' => 'Red'], ['_id' => 'r00000000c2', 'title' => 'Blue'],
                    ['_id' => 'r00000000c3', 'title' => 'Green'],
                ],
                'filter2_label' => 'Size', 'repeatable_filter2' => [
                    ['_id' => 'r00000000d1', 'title' => 'Small'], ['_id' => 'r00000000d2', 'title' => 'Large'],
                ],
                'repeatable_items' => [
                    ['_id' => 'r00000000e1', 'image' => $image('slide1'), 'title' => 'Dusk', 'link' => '/',
                        'filter1' => 'r00000000c1,r00000000c2', 'filter2' => 'r00000000d1'],
                    ['_id' => 'r00000000e2', 'image' => $image('slide2'), 'title' => 'Ocean', 'link' => '',
                        'filter1' => 'r00000000c2', 'filter2' => 'r00000000d1,r00000000d2'],
                    ['_id' => 'r00000000e3', 'image' => $image('slide3'), 'title' => 'Dunes', 'link' => '',
                        'filter1' => 'r00000000c1', 'filter2' => 'r00000000d2'],
                    ['_id' => 'r00000000e4', 'image' => $image('slide4'), 'title' => 'Aurora', 'link' => '',
                        'filter1' => 'r00000000c3', 'filter2' => 'r00000000d2'],
                ],
                'columns' => '4',
            ]]]];

        $questions = [
            ['question' => 'How long does shipping take?', 'answer' => '<p>Two to five working days.</p>'],
            ['question' => 'Can I return an item?', 'answer' => '<p>Yes, within <strong>30 days</strong>.</p>'],
            ['question' => 'Do you ship abroad?',
                'answer' => '<p>Answers are rich text: <a href="/">links</a>, lists, tables.</p>'],
        ];
        $sections[] = ['title' => 'FAQ',
            'note' => 'No JavaScript: native details elements. First: one answer at a time, '
            . 'the first one open. Second: several answers can be open.',
            'widgets' => [
                [self::NS . 'Faq', [
                    'template' => self::TEMPLATE . 'faq.phtml', 'heading' => 'One answer at a time',
                    'intro' => '<p>An <em>introduction</em> in rich text.</p>', 'repeatable_questions' => $questions,
                    'first_open' => '1', 'single_open' => '1',
                ]],
                [self::NS . 'Faq', [
                    'template' => self::TEMPLATE . 'faq.phtml', 'heading' => 'Several open at once',
                    'repeatable_questions' => $questions, 'first_open' => '0', 'single_open' => '0',
                ]],
            ]];

        $badges = [
            ['New', 'rgba(30,136,229,1)'], ['-20%', ''], ['', ''], ['Best seller', 'rgba(46,125,50,1)'], ['', ''],
        ];
        $rows = [];
        foreach ($productIds as $index => $productId) {
            $rows[] = ['product' => (string)$productId, 'badge' => $badges[$index % 5][0],
                'badge_color' => $badges[$index % 5][1]];
        }
        if ($rows) {
            $sections[] = ['title' => 'Products',
                'note' => 'Products picked one by one, with badges in the default and in '
                . 'custom colours. Prices and names of the store view.',
                'widgets' => [
                    [self::NS . 'Products', [
                        'template' => self::TEMPLATE . 'products.phtml', 'heading' => 'Picked for you',
                        'repeatable_products' => $rows, 'columns' => count($rows) >= 5 ? '5' : '4',
                    ]],
                ]];
        }

        $sections[] = ['title' => 'Countdown',
            'note' => 'Running (also in the Page Builder stage, with its js preview option), '
            . 'without seconds, and over (shows its "over" text).',
            'widgets' => [
                [self::NS . 'Countdown', [
                    'template' => self::TEMPLATE . 'countdown.phtml', 'heading' => 'Sale ends in',
                    'end_date' => $date('+3 days +4 hours'), 'ended_text' => 'The sale is over.', 'show_seconds' => '1',
                ]],
                [self::NS . 'Countdown', [
                    'template' => self::TEMPLATE . 'countdown.phtml', 'heading' => 'Without seconds',
                    'end_date' => $date('+20 days'), 'ended_text' => '', 'show_seconds' => '0',
                ]],
                [self::NS . 'Countdown', [
                    'template' => self::TEMPLATE . 'countdown.phtml', 'heading' => 'Already over',
                    'end_date' => $date('-1 day'), 'ended_text' => 'This offer has ended. See you next time!',
                    'show_seconds' => '1',
                ]],
            ]];

        $sections = array_merge($sections, $this->getUseCaseSections($images, $productIds, $categoryIds));

        $tabs = [
            ['title' => 'Description', 'content' => '<p>Tabs switch <strong>without JavaScript</strong>.</p>'],
            ['title' => 'Care', 'content' => '<ul><li>Hand wash</li><li>Dry flat</li></ul>'],
            ['title' => 'Shipping', 'content' => '<p>Two to five working days.</p>'],
        ];
        $sections[] = ['title' => 'Stage preview options',
            'note' => 'Each widget here shows one more preview option; open the page in Page Builder to compare. '
            . 'Tabs: the stage shows every tab (css). Announcement bars: the fixed one is at the bottom of the screen, '
            . 'the stage shows it in the content (arguments). Scheduled banners: the second one starts in three days, '
            . 'so only the stage shows it, with a note (block). Product showcase: the stage also lists products the '
            . 'storefront skips (templates and objects).',
            'widgets' => array_merge([
                [self::NS . 'Tabs', [
                    'template' => self::TEMPLATE . 'tabs.phtml', 'heading' => 'Product details',
                    'repeatable_tabs' => $tabs,
                ]],
                [self::NS . 'Announcement', [
                    'template' => self::TEMPLATE . 'announcement.phtml', 'text' => 'Free shipping on orders over 50.',
                    'link_label' => 'Details', 'link' => '/', 'position' => 'inline',
                ]],
                [self::NS . 'Announcement', [
                    'template' => self::TEMPLATE . 'announcement.phtml',
                    'text' => 'A fixed bar: at the bottom of the screen, with a close button.', 'link_label' => '',
                    'link' => '', 'position' => 'fixed',
                ]],
                [self::NS . 'ScheduledBanner', [
                    'template' => self::TEMPLATE . 'scheduled-banner.phtml', 'heading' => 'Shown now',
                    'text' => 'Until next week.', 'button_label' => 'Shop now', 'link' => '/',
                    'show_from' => $date('-1 day'), 'show_until' => $date('+7 days'),
                ]],
                [self::NS . 'ScheduledBanner', [
                    'template' => self::TEMPLATE . 'scheduled-banner.phtml', 'heading' => 'Weekend sale',
                    'text' => 'Starts in three days: the storefront doesn\'t show it yet.', 'button_label' => '',
                    'link' => '', 'show_from' => $date('+3 days'), 'show_until' => $date('+5 days'),
                ]],
            ], $rows ? [
                [self::NS . 'ProductShowcase', [
                    'template' => self::TEMPLATE . 'products.phtml', 'heading' => 'Showcase',
                    'repeatable_products' => $rows, 'columns' => count($rows) >= 5 ? '5' : '4',
                ]],
            ] : []),
        ];

        return $sections;
    }

    /**
     * The real use cases: shop the look, category tiles, testimonials and store benefits
     *
     * @param array<string,string> $images
     * @param list<int> $productIds
     * @param list<int> $categoryIds
     * @return list<array{title: string, note: string, widgets: list<array{string, array<string, mixed>}>}>
     */
    private function getUseCaseSections(array $images, array $productIds, array $categoryIds): array
    {
        $sections = [];

        // the bag, the ball, the roller and the bottle of ImageGenerator::room()
        $places = [['25.5', '53'], ['62.5', '66'], ['39', '89.5'], ['42', '52']];
        $hotspots = [];
        foreach (array_slice($productIds, 0, count($places)) as $index => $productId) {
            $hotspots[] = ['product' => (string)$productId, 'position_x' => $places[$index][0],
                'position_y' => $places[$index][1]];
        }
        if ($hotspots) {
            $sections[] = ['title' => 'Shop the Look',
                'note' => 'A dot on each product: choose one to see its name and price. The list has the same '
                . 'products, in the same order. The dots are placed in percent of the image, so they stay in place at '
                . 'any size. (The picture is an illustration: it doesn\'t show the products of the demo.)',
                'widgets' => [[self::NS . 'ShopTheLook', [
                    'template' => self::TEMPLATE . 'shop-the-look.phtml', 'heading' => 'Train at home',
                    'image' => $images['room'] ?? '', 'alt' => 'A room with a bag, a bottle, a ball and a foam roller',
                    'repeatable_products' => $hotspots,
                ]]]];
        }

        $tiles = [];
        foreach (array_slice($categoryIds, 0, 5) as $index => $categoryId) {
            $tiles[] = ['category' => (string)$categoryId, 'image' => $images['slide' . ($index + 1)] ?? '',
                'title' => '', 'text' => $index === 0 ? 'A wide tile with a short text' : '',
                'wide' => $index === 0 ? '1' : '0'];
        }
        if ($tiles) {
            $sections[] = ['title' => 'Category Tiles',
                'note' => 'Categories picked in the category tree. The names and links come from the categories of the '
                . 'store view; disabled categories are skipped.',
                'widgets' => [[self::NS . 'CategoryTiles', [
                    'template' => self::TEMPLATE . 'category-tiles.phtml', 'heading' => 'Shop by category',
                    'repeatable_categories' => $tiles, 'columns' => '3',
                ]]]];
        }

        $productId = (string)($productIds[0] ?? '');
        $sections[] = ['title' => 'Testimonials',
            'note' => 'Placeholder quotes with stars. The first one is about a product, with a link to it.',
            'widgets' => [[self::NS . 'Testimonials', [
                'template' => self::TEMPLATE . 'testimonials.phtml', 'heading' => 'What our customers say',
                'repeatable_testimonials' => [
                    ['quote' => "Sample quote: strong, light and just the right size.\nI take it everywhere.",
                        'author' => 'Sample customer A', 'detail' => 'Verona', 'image' => '', 'rating' => '5',
                        'has_product' => $productId !== '' ? '1' : '0', 'product' => $productId],
                    ['quote' => 'Sample quote: ordered on Monday, delivered on Wednesday, well packed.',
                        'author' => 'Sample customer B', 'detail' => 'Leeds', 'image' => '', 'rating' => '4',
                        'has_product' => '0', 'product' => ''],
                    ['quote' => 'Sample quote: support answered within the hour and changed the size for me.',
                        'author' => 'Sample customer C', 'detail' => 'Austin', 'image' => '', 'rating' => '5',
                        'has_product' => '0', 'product' => ''],
                ],
                'columns' => '3',
            ]]]];

        $category = $categoryIds ? 'category:' . $categoryIds[0] : '';
        $sections[] = ['title' => 'Store Benefits',
            'note' => 'A bar for the home page or below a banner. The first benefit links to a category, the others '
            . 'have no link.',
            'widgets' => [[self::NS . 'Benefits', [
                'template' => self::TEMPLATE . 'benefits.phtml',
                'repeatable_benefits' => [
                    ['icon' => 'delivery', 'title' => 'Free delivery', 'text' => 'On orders over 50',
                        'link' => $category],
                    ['icon' => 'returns', 'title' => '30-day returns', 'text' => 'Changed your mind? No problem',
                        'link' => ''],
                    ['icon' => 'secure', 'title' => 'Secure payment', 'text' => 'Card, wallet or bank transfer',
                        'link' => ''],
                    ['icon' => 'support', 'title' => 'Real people', 'text' => 'Monday to Friday, 9 to 18',
                        'link' => ''],
                ],
                'style' => 'boxed',
            ]]]];

        return $sections;
    }

    /**
     * Page Builder content: a row per section with a heading, a note and the given widget directives
     *
     * @param list<array{title:string,note:string,directives:list<string>}> $sections
     */
    public function toPageBuilder(array $sections): string
    {
        $html = '';
        foreach ($sections as $section) {
            $inner = '<h2 data-content-type="heading" data-appearance="default" data-element="main">'
                . $this->escape($section['title']) . '</h2>'
                . '<div data-content-type="text" data-appearance="default" data-element="main"><p>'
                . $this->escape($section['note']) . '</p></div>';
            foreach ($section['directives'] as $directive) {
                $inner .= $this->widgetElement($directive);
            }
            $html .= '<div data-content-type="row" data-appearance="contained" data-element="main">'
                . '<div data-enable-parallax="0" data-parallax-speed="0.5" data-background-images="{}" '
                . 'data-background-type="image" data-video-loop="true" data-video-play-only-visible="true" '
                . 'data-video-lazy-load="true" data-video-fallback-src="" data-element="inner">' . $inner
                . '</div></div>';
        }

        return $html;
    }

    /**
     * A CMS Widget element as Page Builder saves it
     *
     * The directive is the element's text with only &, < and > escaped, like Knockout's text binding: escaped quotes
     * would not be read back by Page Builder (Escaper::escapeHtml() escapes them too).
     *
     * @param string $directive
     */
    public function widgetElement(string $directive): string
    {
        return '<div data-content-type="widget" data-appearance="default" data-element="main">'
            // phpcs:ignore Magento2.Functions.DiscouragedFunction -- quotes must stay as they are, see above
            . htmlspecialchars($directive, ENT_NOQUOTES | ENT_SUBSTITUTE, 'UTF-8') . '</div>';
    }

    /**
     * Text of the page content (headings, notes), escaped for HTML
     *
     * @param string $text
     */
    private function escape(string $text): string
    {
        // phpcs:ignore Magento2.Functions.DiscouragedFunction -- plain text built here, outside a template
        return htmlspecialchars($text, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
    }
}
