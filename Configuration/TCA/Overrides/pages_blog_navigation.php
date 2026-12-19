<?php

defined('TYPO3') or die('Access denied.');

foreach (
    [
        'tx_t3starter_breadcrumb' => [137, 138],
        'tx_t3starter_levelimage' => [137, 138],
        'tx_t3starter_pagesicon' => [137],
        'tx_t3starter_menu' => [138],
    ] as $fieldName => $pageTypes
) {
    if (!isset($GLOBALS['TCA']['pages']['columns'][$fieldName]['displayCond']['OR'])) {
        continue;
    }

    foreach ($pageTypes as $pageType) {
        $GLOBALS['TCA']['pages']['columns'][$fieldName]['displayCond']['OR'][] = 'FIELD:doktype:=:' . $pageType;
    }
}
