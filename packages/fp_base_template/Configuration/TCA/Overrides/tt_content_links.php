<?php

defined('TYPO3') or die();

use TYPO3\CMS\Core\Utility\ExtensionManagementUtility;

ExtensionManagementUtility::addTCAcolumns(
    'tt_content',
    [
        'links' => [
            'exclude' => 0,
            'label' => 'LLL:EXT:fp_base_template/Resources/Private/Language/locallang.xlf:tt_content.links',
            'config' => [
                'type' => 'inline',
                'foreign_table' => 'tx_fpbasetemplate_domain_model_link',
                'foreign_field' => 'content_element',
                'foreign_table_field' => 'tablenames',
                'foreign_sortby' => 'sorting',
            ],
        ],
        'links_orientation' => [
            'exclude' => 0,
            'label' => 'LLL:EXT:fp_base_template/Resources/Private/Language/locallang.xlf:tt_content.links_orientation',
            'config' => [
                'type' => 'select',
                'renderType' => 'selectSingle',
                'items' => [
                    [
                        'label' => 'LLL:EXT:frontend/Resources/Private/Language/locallang_ttc.xlf:header_position.I.3',
                        'value' => 'text-start',
                        'icon' => 'header-align-start',
                    ],
                    [
                        'label' => 'LLL:EXT:frontend/Resources/Private/Language/locallang_ttc.xlf:header_position.I.1',
                        'value' => 'text-center',
                        'icon' => 'header-align-center',
                    ],
                    [
                        'label' => 'LLL:EXT:frontend/Resources/Private/Language/locallang_ttc.xlf:header_position.I.2',
                        'value' => 'text-end',
                        'icon' => 'header-align-end',
                    ],
                ],
                'default' => 'text-start',
            ],
        ],
    ]
);

$GLOBALS['TCA']['tt_content']['palettes']['links'] = [
    'label' => 'LLL:EXT:fp_base_template/Resources/Private/Language/locallang.xlf:tt_content.palettes.links',
    'showitem' => 'links, links_orientation',
];

ExtensionManagementUtility::addToAllTCAtypes(
    'tt_content',
    '--palette--;;links',
    '',
    'after:subheader'
);
