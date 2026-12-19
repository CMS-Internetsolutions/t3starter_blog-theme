<?php

declare(strict_types=1);

$EM_CONF[$_EXTKEY] = [
    'title' => 'T3Starter Blog Theme',
    'description' => 'Blog theme integration for T3Starter.',
    'category' => 'templates',
    'constraints' => [
        'depends' => [
            'typo3' => '13.4.15-14.3.99',
            'blog' => '14.0.0-14.99.99',
        ],
        'conflicts' => [],
        'suggests' => [],
    ],
    'autoload' => [
        'psr-4' => [
            'T3starter\\T3starterBlogTheme\\' => 'Classes',
        ],
    ],
    'state' => 'stable',
    'uploadfolder' => false,
    'createDirs' => '',
    'clearCacheOnLoad' => true,
    'author' => 'T3Starter Team',
    'author_email' => 'info@t3starter.de',
    'author_company' => 'T3Starter',
    'version' => '1.0.0',
];
