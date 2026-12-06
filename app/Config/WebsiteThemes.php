<?php

namespace Config;

use CodeIgniter\Config\BaseConfig;

class WebsiteThemes extends BaseConfig
{
    /**
     * Default theme used when no administrator selection exists.
     */
    public string $defaultTheme = 'midnight-gold';

    /**
     * Available website themes.
     */
    public array $themes = [

        'midnight-gold' => [
            'name' => 'Midnight & Gold',
            'description' => 'Premium midnight navy with champagne gold accents.',
            'mode' => 'dark',
            'stylesheet' => 'themes/midnight-gold.css',
            'preview' => [
                'page' => '#0B1220',
                'surface' => '#14233B',
                'accent' => '#C5A15B',
            ],
        ],

        'emerald-gold' => [
            'name' => 'Emerald & Gold',
            'description' => 'Rich emerald backgrounds with elegant gold accents.',
            'mode' => 'dark',
            'stylesheet' => 'themes/emerald-gold.css',
            'preview' => [
                'page' => '#042A21',
                'surface' => '#0B5D46',
                'accent' => '#ECC86E',
            ],
        ],

        'royal-indigo' => [
            'name' => 'Royal Indigo & Saffron',
            'description' => 'Royal indigo backgrounds with warm saffron accents.',
            'mode' => 'dark',
            'stylesheet' => 'themes/royal-indigo.css',
            'preview' => [
                'page' => '#140C33',
                'surface' => '#2A1D62',
                'accent' => '#F5A63A',
            ],
        ],

        'deep-maroon' => [
            'name' => 'Deep Maroon & Gold',
            'description' => 'Deep maroon surfaces with traditional gold accents.',
            'mode' => 'dark',
            'stylesheet' => 'themes/deep-maroon.css',
            'preview' => [
                'page' => '#1B0B10',
                'surface' => '#3C1722',
                'accent' => '#E0B65A',
            ],
        ],

        'forest-gold' => [
            'name' => 'Forest & Gold',
            'description' => 'Deep forest green with understated gold accents.',
            'mode' => 'dark',
            'stylesheet' => 'themes/forest-gold.css',
            'preview' => [
                'page' => '#08211B',
                'surface' => '#134036',
                'accent' => '#D9B45B',
            ],
        ],

        'ivory-maroon' => [
            'name' => 'Ivory & Maroon',
            'description' => 'Warm ivory surfaces with refined maroon accents.',
            'mode' => 'light',
            'stylesheet' => 'themes/ivory-maroon.css',
            'preview' => [
                'page' => '#F6EFE1',
                'surface' => '#FFFFFF',
                'accent' => '#9C2F3F',
            ],
        ],

    ];
}
