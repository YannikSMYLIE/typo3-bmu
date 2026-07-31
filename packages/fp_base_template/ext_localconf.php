<?php

declare(strict_types=1);

defined('TYPO3') or die();

// show the links (tt_content.links) in the backend preview of content elements
$GLOBALS['TYPO3_CONF_VARS']['SYS']['Objects'][\TYPO3\CMS\Backend\View\BackendLayout\Grid\GridColumnItem::class] = [
    'className' => \Fixpunkt\FpBaseTemplate\Backend\View\GridColumnItem::class,
];
$GLOBALS['TYPO3_CONF_VARS']['SYS']['Objects'][\B13\Container\Backend\Grid\ContainerGridColumnItem::class] = [
    'className' => \Fixpunkt\FpBaseTemplate\Backend\View\ContainerGridColumnItem::class,
];
