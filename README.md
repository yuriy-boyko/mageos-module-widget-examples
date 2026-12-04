# MageOS Widget Examples Module for Magento

Example CMS widgets built with [mage-os/module-advanced-widget](https://github.com/mage-os/module-advanced-widget) and
[mage-os/module-page-builder-widget](https://github.com/mage-os/module-page-builder-widget): a hero banner, two
sliders, a video, cards, an FAQ, a product list and a countdown.

The module has two jobs:

- **Reference.** Each widget is a small, complete example of how to write a widget for these modules: `widget.xml`,
  block, repeatable rows, template, styles and script. Copy one as the start of your own.
- **Test bench.** Together the widgets use every field type and every stage preview feature of the two modules, so
  installing this module is a quick way to see whether they work in a store (and in a new version of them).

The widgets work the same with the **Hyvä** and **Luma** themes: plain CSS and plain JavaScript, no Alpine.js,
Tailwind, RequireJS or jQuery, and no theme build step.

---

## 🧩 The widgets

Editors find them in Page Builder's **CMS Widget** element and in the editor's "Insert Widget" dialog, under
"Example: ...".

| Widget | What it shows | What it exercises |
| --- | --- | --- |
| **Hero Banner** | Image (another one for phones), heading, text and button, with position, text colour, overlay and height options | `Image` and `TextArea` fields, Title separators, select parameters, `getPreparedUrl()` links |
| **Basic Slider** | Images one at a time, optional links, arrows and dots | A repeatable field (image and text rows), Yes/No parameters, the slider script |
| **Advanced Slider** | Slides with a caption and a button, 1–4 per view (1–2 on phones), gap, autoplay, loop; on phones each slide becomes a card (image on top, caption below) | Repeatable rows with `image`, `textarea`, `select` and `colorpicker` fields, responsive layout from parameters |
| **Video** | YouTube, Vimeo or a video file; the YouTube/Vimeo player loads only when the visitor presses play | Parsing an editor's URL, privacy-friendly embeds, **`previewTemplates`** (the stage shows a poster, never a player) |
| **Cards** | A grid of cards with an image, a title, rich text and a link | Repeatable rows with a `wysiwyg` field (`getRowHtml()` sanitizes it) |
| **FAQ** | Questions that open and close, one at a time if wanted | A `Wysiwyg` parameter, `wysiwyg` row fields, native `<details>` (no JavaScript at all) |
| **Products** | Products picked one by one, with an optional coloured badge | The `product` row field and `ViewModel\ProductData`; store view prices, skipping disabled or invisible products |
| **Countdown** | Days, hours, minutes and seconds until a date | Dates in the store view's time zone, **`previewJs`** (the countdown runs in the stage too) |

## 🖥 Demo page

One command creates a CMS page with every widget in its main variants (17 widgets: banner positions and colours,
both sliders with different layouts, YouTube and Vimeo, boxed and plain cards, both FAQ modes, products, running and
finished countdowns), each group with a heading and a note on what to look at:

```
bin/magento mageos:widget-examples:demo
```

| Option | |
| --- | --- |
| `--identifier=<url-key>` | URL key of the page (default `widget-examples`). Running the command again updates the page. |
| `--video-file=<url>` | Adds the video file variants (with controls, and as a background video), e.g. `--video-file=/media/video/intro.mp4` |
| `--products=<sku,sku>` | Products for the products widget (default: five random products the store can show: enabled, visible in the catalog, in stock, with an image) |
| `--remove` | Deletes the page and its images |

The page is built like Page Builder saves it, so it can be opened and edited in Page Builder too, and all previews
show in the stage. The images are illustrations drawn by the module (`Model/Demo/ImageGenerator.php`: mountains at
dusk, an ocean sunset, dunes, an aurora, an abstract gradient and a misty forest), written as SVG files to
`pub/media/wysiwyg/mageos_widget_examples`, so the demo needs no sample data and no image licences.

## 👀 In the Page Builder stage

Page Builder shows each widget as the storefront renders it, with the theme of the store view being previewed
(mage-os/module-page-builder-widget). Previews run no scripts, so the widgets are written to look right without them:

- **Sliders** are CSS scroll-snap tracks: the first slide (or the first slides of a multi-slide view) shows without
  JavaScript. The arrows and dots are rendered on the server; the script only makes them work.
- **Video** uses a preview template (`video-preview.phtml`): the stage shows the poster and what will play, and makes
  no request to YouTube or Vimeo.
- **FAQ** uses `<details>`, which works without scripts.
- **Countdown** declares its own script as `previewJs`, so the time keeps running in the stage.

See mage-os/module-page-builder-widget's `doc/widgets-with-previews.md` for how previews work and how to write
widgets for them.

## 🗂 How the code is organised

```
Block/Widget/AbstractWidget.php    base block: advanced-widget's helpers + getOption(), getFlag(), getNumber(), getSafeColor(), getElementId()
Block/Widget/<Widget>.php          one block class per widget (Magento identifies a widget by its class)
Block/Widget/Row/<Row>.php         the fields of each repeatable row (Rows subclasses)
Model/VideoSource.php              YouTube / Vimeo / file URL parsing, embed and thumbnail URLs
Model/Demo/, Console/Command/      the demo page command (bin/magento mageos:widget-examples:demo)
etc/widget.xml                     the widgets, their parameters and preview options
view/frontend/templates/widget/    one template per widget, plus slider-controls.phtml and video-preview.phtml
view/frontend/web/css/widgets.css  all styles (mwe- class names)
view/frontend/web/js/              slider.js, video.js, countdown.js
view/frontend/layout/default.xml   adds the styles and scripts to every page
Test/Unit/                         unit tests
```

Patterns worth copying:

- **Read values through the helpers** of mage-os/module-advanced-widget (`getText()`, `getTextWithBreaks()`,
  `getHtml()`, `getRepeatableField()`, `getRowText()`, `getRowHtml()`, `getImageUrlByPath()`, `getPreparedUrl()`)
  and escape for the output context. They remove the escaping layers a value arrives with.
- **Never trust a parameter**: a directive can be edited by hand. Select values are checked against the known
  values (`getOption()`), colours against a strict pattern before they go into a `style` attribute (`getSafeColor()`),
  links go through `escapeUrl()`.
- **Render the first state on the server.** The first slide, the poster, the closed answers, the time left: visible
  before any script runs, on the storefront and in the stage.
- **Hide nothing that only a script would show** without a CSS fallback; use preview options only where a widget
  really can't be previewed as it is (the video player, the running countdown).

## 🎨 Styling

All widgets share `widgets.css`. The colours, radius and spacing are custom properties, so a theme can restyle them
without overriding the rules:

```css
:root {
    --mwe-accent: #0f766e;          /* buttons, active dot, links */
    --mwe-accent-contrast: #ffffff;
    --mwe-radius: 0;
}
```

Sizes are in `em`, so they follow the theme's text size. To change the markup, override a template in the theme
(`<theme>/MageOS_WidgetExamples/templates/widget/banner.phtml`).

The styles and scripts are added to every page (`default.xml`), because a widget can be placed in any CMS content.
They are small; a store that uses only some widgets can remove the others' files in its theme layout.

## 🔒 Privacy

- YouTube and Vimeo are loaded only when the visitor presses play. With **Privacy-Enhanced Mode** (default: on) the
  player comes from `youtube-nocookie.com`, or from Vimeo with "do not track".
- A YouTube video without a poster image shows YouTube's still image (`i.ytimg.com`), which is a request to Google when
  the page loads. Set a poster image to avoid it.

## ⚠️ Limitations

- The sliders are left-to-right only (no RTL).
- The countdown shown by the server is the time left when the page was built; on a page from the full page cache the
  script corrects it at once (without JavaScript the cached value stays).
- `ProductData` of mage-os/module-advanced-widget gives 350 × 250 images, so the product images are 7:5.

## 🔧 Installation

1. Install it with composer:
    ```
    composer require mage-os/module-widget-examples
    ```

2. Enable the module
    ```
    bin/magento module:enable MageOS_WidgetExamples
    bin/magento setup:upgrade
    ```

Requires mage-os/module-advanced-widget and mage-os/module-page-builder-widget (installed by composer).

## 🧪 Tests

Unit tests are in `Test/Unit` (video URL parsing, the parameter helpers, the demo page content and images). Run them
with Magento's unit test configuration:

```
vendor/bin/phpunit -c dev/tests/unit/phpunit.xml.dist vendor/mage-os/module-widget-examples/Test/Unit
```

## 🤝 Changelog

Please see [CHANGELOG](CHANGELOG.md) for more information on what has changed recently.

## 👤 Author

Yuriy Boyko — <info@yuriy-boyko.com>

## 📄 License

The MIT License (MIT). Please see [License File](LICENSE) for more information.
