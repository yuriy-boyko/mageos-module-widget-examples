# Changelog

All notable changes to this module are documented in this file. The format is based on
[Keep a Changelog](https://keepachangelog.com/en/1.1.0/), and this project adheres to
[Semantic Versioning](https://semver.org/spec/v2.0.0.html).

## [Unreleased]

### Added
- **Filterable Grid** widget: items linked to the values of two filters with the `row` field type (`multiple`) of advanced-widget,
  filtered in the browser. Also on the demo page.
- Four widgets for real use cases, with the row field types no example used yet: **Shop the Look** (a picture with a dot
  per product; `validate`), **Category Tiles** (`category`, `toggle`), **Testimonials** (`visible_if`) and
  **Store Benefits** (`source_model`, `link`). They are on the demo page, which has 28 widgets now, with an illustration
  of a room for Shop the Look.
- README: a "Real use cases" section, and screenshots of the new widgets and the Filterable Grid.

### Changed
- `mageos:widget-examples:demo --products` keeps the order of the SKUs.
- `Block\Widget\Products`: the items have the fields of their row in `row`.
- `Console\Command\DemoPageCommand` takes a category collection factory (a new last constructor argument).

## [0.1.1] - 2026-12-12

### Added
- CI (`.github/workflows/check-extension.yaml`): the check-extension workflow of `graycoreio/github-actions-magento2`
  (compile, coding standard, unit tests, PHPStan) on the supported Magento and Mage-OS versions and on the lowest
  allowed one (Magento 2.4.7-p10, the latest patch of 2.4.7, with PHP 8.2), plus `composer audit`; Dependabot for
  Composer and the actions.
- `SECURITY.md` (reports to security@mage-os.org), `phpstan.neon` (level 8), `phpcs.xml.dist`, `phpunit.xml.dist`
  and `require-dev`, so the checks of CI also run in the module folder.
- `etc/csp_whitelist.xml`: the YouTube and Vimeo players and YouTube's still images, for stores with a strict
  Content Security Policy.
- README: compatibility, troubleshooting and security sections.
- Four widgets that each show one more stage preview option of page-builder-widget, with their use case:
  **Tabs** (`css`: the stage shows every tab, as the preview can't be clicked), **Announcement Bar** (`arguments`:
  a bar fixed at the bottom of the screen is shown in the content in the stage, where a fixed bar would have no
  height), **Scheduled Banner** (`block`: a banner outside its dates renders nothing on the storefront; the stage
  block always renders it, with a note on when it shows) and **Product Showcase** (`templates` + `objects`: the stage
  also lists the products the storefront skips, with the reason from a view model). With the video (`templates`) and
  countdown (`js`), every option has an example. The demo page has them in a "Stage preview options" section.
- Translations: `i18n/en_US.csv` and `i18n/it_IT.csv` (Italian) for every phrase of the module (widget forms, row
  fields, storefront texts and the stage notes), checked by the unit `I18nTest`.
- `ViewModel\ProductAvailability`: why a product isn't shown in the store view (disabled, not visible in the catalog,
  not in this website).

### Changed
- Requires Magento 2.4.7 or later (`magento/framework` `^103.0.7` and the matching modules) and PHP 8.2 or later
  (before: any version, PHP 8.1).
- `Console\Command\DemoPageCommand` finds the page through `Magento\Cms\Api\GetPageByIdentifierInterface` (a new
  constructor argument) instead of loading the model.
- `Block\Widget\Products::getPrice()` takes a `Magento\Catalog\Model\Product` (the items are always models).
- The code passes PHPStan level 8 and the Magento coding standard: docblocks, line length, no empty `catch`.
- `.gitattributes`: `docs/` and `.github/` are left out of the package.
- Requires `mage-os/module-advanced-widget` `^2.0` and `mage-os/module-page-builder-widget` `^2.0` (any version
  before).
- The stage preview options (video preview template, countdown script) are declared in the hidden
  `pagebuilder_preview` parameter, the format of page-builder-widget 2.0; `etc/widget.xml` uses Magento's own widget
  schema.
- Products: only the 350 × 250 product image is resized (`ProductData::getProductById($id, ['mageos_small_image'])`).
- `Block\Widget\Products`: the constructor takes `ViewModel\ProductAvailability` (before `$data`), which decides which
  products are skipped; `getAllItems()` returns the rows with an existing product, also those the storefront skips.
- README: screenshots in `docs/images` updated, with new ones for the tabs and the Page Builder preview options.

### Fixed
- The demo page command logged "There is no such media asset with path wysiwyg/mageos_widget_examples/…svg"
  (CRITICAL) each time it saved the page: Magento's media content sync looks up the images of saved content in the
  media gallery, and the demo images were only written to the media folder. They are now registered in the media
  gallery (`Model\Demo\DemoImageAssets`; Magento's synchronizer can't read SVG files) and `--remove` deletes them
  there too. Without the media gallery modules (suggested in `composer.json`) the images are not registered; the
  demo command and `--remove` still work (tested with all `Magento_MediaGallery*`, `Magento_MediaContent*` and
  `Magento_AdobeStock*` modules disabled).

## [0.1.0] - 2026-12-04

### Added
- Example widgets for mage-os/module-advanced-widget and mage-os/module-page-builder-widget: Hero Banner, Basic
  Slider, Advanced Slider, Video, Cards, FAQ, Products and Countdown, for the Hyvä and Luma themes.
- Advanced Slider: on phones (below 768px) each slide is a card with the caption under the image, so long captions
  are never cut off; the arrows sit next to the dots.
- Plain CSS and JavaScript (`widgets.css`, `slider.js`, `video.js`, `countdown.js`), no dependencies.
- Stage previews: the video widget uses a preview template (no players while editing), the countdown declares its
  script as `previewJs`.
- `bin/magento mageos:widget-examples:demo`: creates a CMS page with every widget in its main variants (and
  `--remove` deletes it). It uses illustrations drawn by the module (SVG) and five random products that the store
  can show, or the SKUs given with `--products`.
- Unit tests for the video URL parsing, the parameter helpers, the demo page content and the demo images.

[Unreleased]: https://github.com/yuriy-boyko/mageos-module-widget-examples/compare/0.1.1...HEAD
[0.1.1]: https://github.com/yuriy-boyko/mageos-module-widget-examples/compare/0.1.0...0.1.1
[0.1.0]: https://github.com/yuriy-boyko/mageos-module-widget-examples/releases/tag/0.1.0
