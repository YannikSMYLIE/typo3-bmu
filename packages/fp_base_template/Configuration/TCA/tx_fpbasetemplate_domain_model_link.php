<?php

return [
    'ctrl' => [
        'title' => 'LLL:EXT:fp_base_template/Resources/Private/Language/locallang.xlf:tx_fpbasetemplate_domain_model_link',
        'label' => 'button_text',
        'tstamp' => 'tstamp',
        'crdate' => 'crdate',
        'delete' => 'deleted',
        'sortby' => 'sorting',
        'transOrigPointerField' => 'l10n_parent',
        'transOrigDiffSourceField' => 'l10n_diffsource',
        'languageField' => 'sys_language_uid',
        'translationSource' => 'l10n_source',
        'enablecolumns' => [
            'disabled' => 'hidden',
        ],
        'security' => [
            'ignorePageTypeRestriction' => true,
        ],
        'searchFields' => 'button_text,link',
        'iconfile' => 'EXT:fp_base_template/Resources/Public/Icons/Models/tx_fpbasetemplate_domain_model_link.svg',
        'hideTable' => true,
    ],
    'palettes' => [
        'relations' => [
            'label' => 'LLL:EXT:fp_base_template/Resources/Private/Language/locallang.xlf:tx_fpbasetemplate_domain_model_link.palette.relations.label',
            'showitem' => 'content_element',
        ],
        'default_fields' => [
            'showitem' => 'button_class,button_text',
        ],
        'language' => [
            'showitem' => 'sys_language_uid,l10n_parent',
        ],
    ],
    'types' => [
        1 => ['showitem' => '
            --palette--;;relations,
            --palette--;;default_fields,link,
            --div--;LLL:EXT:core/Resources/Private/Language/Form/locallang_tabs.xlf:language,--palette--;;language
        '],
    ],
    'columns' => [
        'content_element' => [
            'label' => 'LLL:EXT:fp_base_template/Resources/Private/Language/locallang.xlf:tx_fpbasetemplate_domain_model_link.content_element',
            'config' => [
                'type' => 'input',
                'readOnly' => true,
            ],
        ],
        'link' => [
            'label' => 'LLL:EXT:fp_base_template/Resources/Private/Language/locallang.xlf:tx_fpbasetemplate_domain_model_link.link',
            'config' => [
                'type' => 'link',
                'allowedTypes' => ['page', 'url', 'file', 'email'],
            ],
            'l10n_mode' => 'prefixLangTitle',
        ],
        'button_text' => [
            'label' => 'LLL:EXT:fp_base_template/Resources/Private/Language/locallang.xlf:tx_fpbasetemplate_domain_model_link.button_text',
            'config' => [
                'type' => 'input',
            ],
            'l10n_mode' => 'prefixLangTitle',
        ],
        'button_class' => [
            'label' => 'LLL:EXT:fp_base_template/Resources/Private/Language/locallang.xlf:tx_fpbasetemplate_domain_model_link.button_class',
            'config' => [
                'type' => 'select',
                'renderType' => 'selectSingle',
                'items' => [
                    [
                        'label' => 'LLL:EXT:fp_base_template/Resources/Private/Language/locallang.xlf:tx_fpbasetemplate_domain_model_link.button_class.0',
                        'value' => 0,
                    ],
                    [
                        'label' => 'LLL:EXT:fp_base_template/Resources/Private/Language/locallang.xlf:tx_fpbasetemplate_domain_model_link.button_class.1',
                        'value' => 1,
                    ],
                    [
                        'label' => 'LLL:EXT:fp_base_template/Resources/Private/Language/locallang.xlf:tx_fpbasetemplate_domain_model_link.button_class.2',
                        'value' => 2,
                    ],
                    [
                        'label' => 'LLL:EXT:fp_base_template/Resources/Private/Language/locallang.xlf:tx_fpbasetemplate_domain_model_link.button_class.3',
                        'value' => 3,
                    ],
                ],
                'default' => 0,
            ],
            'l10n_mode' => 'exclude',
        ],
        'tablenames' => [
            'config' => [
                'type' => 'passthrough',
                'default' => 'tt_content',
            ],
        ],
        'sys_language_uid' => [
            'exclude' => true,
            'label' => 'LLL:EXT:core/Resources/Private/Language/locallang_general.xlf:LGL.language',
            'config' => [
                'type' => 'language',
            ],
        ],
        'l10n_parent' => [
            'displayCond' => 'FIELD:sys_language_uid:>:0',
            'label' => 'LLL:EXT:core/Resources/Private/Language/locallang_general.xlf:LGL.l18n_parent',
            'config' => [
                'type' => 'select',
                'renderType' => 'selectSingle',
                'items' => [
                    [
                        'label' => '',
                        'value' => 0,
                    ],
                ],
                'foreign_table' => 'tx_fpbasetemplate_domain_model_link',
                'foreign_table_where' =>
                    'AND {#tx_fpbasetemplate_domain_model_link}.{#pid}=###CURRENT_PID###'
                    . ' AND {#tx_fpbasetemplate_domain_model_link}.{#sys_language_uid} IN (-1,0)',
                'default' => 0,
            ],
        ],
        'l10n_source' => [
            'config' => [
                'type' => 'passthrough',
            ],
        ],
        'l10n_diffsource' => [
            'config' => [
                'type' => 'passthrough',
                'default' => '',
            ],
        ],
    ],
];
