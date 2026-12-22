<?php
declare(strict_types=1);

namespace MageOS\WidgetExamples\Block\Widget;

use Magento\Framework\View\Element\Template\Context;
use Magento\Widget\Helper\Conditions;
use MageOS\AdvancedWidget\ViewModel\LinkData;
use MageOS\WidgetExamples\Model\BenefitIcons;

/**
 * Store Benefits: a bar with icons and short texts, e.g. free delivery, returns, secure payment.
 */
class Benefits extends AbstractWidget
{
    /**
     * Constructor
     *
     * @param Conditions $conditionsHelper
     * @param Context $context
     * @param LinkData $linkData
     * @param BenefitIcons $icons
     * @param array<string,mixed> $data
     */
    public function __construct(
        Conditions $conditionsHelper,
        Context $context,
        private readonly LinkData $linkData,
        private readonly BenefitIcons $icons,
        array $data = []
    ) {
        parent::__construct($conditionsHelper, $context, $data);
    }

    /**
     * The rows with a title
     *
     * @return list<array{icon: string, title: string, text: string, url: string, new_tab: bool}> icon: SVG path data;
     *     url: '' without a link, or when its page, category or product isn't in this store view
     */
    public function getBenefits(): array
    {
        $benefits = [];
        foreach ($this->getRepeatableField('repeatable_benefits') as $row) {
            $title = trim((string)($row['title'] ?? ''));
            if ($title === '') {
                continue;
            }
            $link = $row['link'] ?? '';
            $benefits[] = [
                'icon' => $this->icons->getPath((string)($row['icon'] ?? '')),
                'title' => $title,
                'text' => trim((string)($row['text'] ?? '')),
                'url' => $this->linkData->getUrl($link),
                'new_tab' => $this->linkData->isNewTab($link),
            ];
        }

        return $benefits;
    }
}
