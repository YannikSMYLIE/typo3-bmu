<?php

use Fixpunkt\FpBaseRegistrars\Registrars\ContainerRegistrar;
use Fixpunkt\FpBaseRegistrars\Registrars\ContentElementRegistrar;
use Fixpunkt\FpBaseUtilities\Utility\CopyrightUtility;
use Fixpunkt\FpBaseUtilities\Utility\DebugContentObjectUtility;
use Fixpunkt\FpBaseUtilities\Utility\MinifierUtility;
use TYPO3\CMS\Core\Utility\GeneralUtility;

$GLOBALS['TYPO3_CONF_VARS']['RTE']['Presets']['cs_presets'] = 'EXT:fp_base_configuration/Configuration/RTE/ckeditor_styles.yaml';

// add all types from fp-base-elements
$containerRegistrator = GeneralUtility::makeInstance(ContainerRegistrar::class);
$contentElementRegistrator = GeneralUtility::makeInstance(ContentElementRegistrar::class);

$containerRegistrator -> addAllTypes();
$contentElementRegistrator -> addAllTypes();

// enable compression handled by context
GeneralUtility::makeInstance(MinifierUtility::class);
// enable copyright comment
GeneralUtility::makeInstance(CopyrightUtility::class);
// enable debugger
GeneralUtility::makeInstance(DebugContentObjectUtility::class);