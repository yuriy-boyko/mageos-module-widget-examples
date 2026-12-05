<?php
declare(strict_types=1);

namespace MageOS\WidgetExamples\Block\Widget;

/**
 * Product showcase: the products widget, with a stage preview that also lists the products the storefront skips
 * (disabled, not visible, not in this website), with the reason. The preview template gets the reason from a view
 * model that only the stage needs (the "objects" preview option, next to "templates"), so the block stays as it is.
 */
class ProductShowcase extends Products
{
}
