# Changelog

All notable changes to this module are documented in this file. The format is based on
[Keep a Changelog](https://keepachangelog.com/en/1.1.0/), and this project adheres to
[Semantic Versioning](https://semver.org/spec/v2.0.0.html).

## [Unreleased]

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

[Unreleased]: https://github.com/yuriy-boyko/mageos-module-widget-examples/compare/0.1.0...HEAD
[0.1.0]: https://github.com/yuriy-boyko/mageos-module-widget-examples/releases/tag/0.1.0
