<?php

declare(strict_types=1);

defined('TYPO3') || die('Access denied.');

\TYPO3\CMS\Core\Utility\ExtensionManagementUtility::addStaticFile(
    't3starter/t3starter-blog-theme',
    'Configuration/Sets/T3StarterBlogTheme',
    'LLL:EXT:t3starter/t3starter-blog-theme/Resources/Private/Language/locallang_db.xlf:staticTemplate.blogTheme'
);
