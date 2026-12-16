<?php

/*
 * This file is part of the package t3g/blog.
 *
 * For the full copyright and license information, please read the
 * LICENSE file that was distributed with this source code.
 */

if (!defined('TYPO3')) {
    die('Access denied.');
}

use TYPO3\CMS\Core\Information\Typo3Version;
use TYPO3\CMS\Core\Utility\GeneralUtility;

// $ll = 'LLL:EXT:blog/Resources/Private/Language/locallang_db.xlf:';

if (\TYPO3\CMS\Core\Utility\ExtensionManagementUtility::isLoaded('blog')) {
    // Register fields
    $GLOBALS['TCA']['pages']['columns'] = array_replace_recursive(
        $GLOBALS['TCA']['pages']['columns'],
        [
            'related_posts_active' => [
                'label' => 'LLL:EXT:t3starter_blog_theme/Resources/Private/Language/locallang_db.xlf:pages.related_posts_active',
                'config' => [
                    'type' => 'check',
                    'default' => '0',
                    'behaviour' => [
                        'allowLanguageSynchronization' => true,
                    ],
                ],
            ]
        ]
    );

    $GLOBALS['TCA']['pages']['columns'] = array_replace_recursive(
        $GLOBALS['TCA']['pages']['columns'],
        [
            'sidebar_active' => [
                'label' => 'LLL:EXT:t3starter_blog_theme/Resources/Private/Language/locallang_db.xlf:pages.sidebar_active',
                'config' => [
                    'type' => 'check',
                    'default' => '0',
                    'behaviour' => [
                        'allowLanguageSynchronization' => true,
                    ],
                ],
            ]
        ]
    );

    $GLOBALS['TCA']['pages']['columns'] = array_replace_recursive(
        $GLOBALS['TCA']['pages']['columns'],
        [
            'featured_image_post_active' => [
                'label' => 'LLL:EXT:t3starter_blog_theme/Resources/Private/Language/locallang_db.xlf:pages.featured_image_post_active',
                'config' => [
                    'type' => 'check',
                    'default' => '1',
                    'behaviour' => [
                        'allowLanguageSynchronization' => true,
                    ],
                ],
            ]
        ]
    );

    \TYPO3\CMS\Core\Utility\ExtensionManagementUtility::addFieldsToAllPalettesOfField(
        'pages',
        'comments_active',
        'featured_image_post_active, related_posts_active, sidebar_active',
        'after:comments_active'
    );
}
