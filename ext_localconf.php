<?php

use TYPO3\CMS\Extbase\Utility\ExtensionUtility;
use T3starter\T3starterBlogTheme\Controller\PostController;

defined('TYPO3') or die('Access denied.');

ExtensionUtility::configurePlugin(
    'Blog',
    'DemandedPosts',
    [
        PostController::class => 'listByDemand',
    ],
    [],
    ExtensionUtility::PLUGIN_TYPE_CONTENT_ELEMENT
);
