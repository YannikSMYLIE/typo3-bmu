<?php

declare(strict_types=1);

namespace Fixpunkt\FpBaseTemplate\Backend\View;

use Fixpunkt\FpBaseTemplate\Backend\Utility\AddLinksUtility;
use TYPO3\CMS\Core\Utility\GeneralUtility;

class ContainerGridColumnItem extends \B13\Container\Backend\Grid\ContainerGridColumnItem
{
    public function getFooterInfo(): string
    {
        // Let the resolved preview renderer build the default footer (signature
        // differs between v13/v14, so we delegate instead of resolving ourselves).
        $html = parent::getFooterInfo();

        // add links
        $addLinksUtility = GeneralUtility::makeInstance(AddLinksUtility::class);
        $html .= $addLinksUtility->add($this->getRecord());

        return $html;
    }
}
