<?php

namespace Config;

use CodeIgniter\Config\BaseConfig;

class WebsiteLanguages extends BaseConfig
{
    /**
     * Default website language.
     */
    public string $defaultLanguage = 'en';

    /**
     * Fallback language when a translation is unavailable.
     */
    public string $fallbackLanguage = 'en';

    /**
     * Available website languages.
     *
     * Active languages are publicly available.
     * Future languages remain configured but inactive.
     */
    public array $languages = [

        'en' => [
            'code'       => 'en',
            'name'       => 'English',
            'nativeName' => 'English',
            'active'     => true,
        ],

        'hi' => [
            'code'       => 'hi',
            'name'       => 'Hindi',
            'nativeName' => 'हिन्दी',
            'active'     => true,
        ],

        'mr' => [
            'code'       => 'mr',
            'name'       => 'Marathi',
            'nativeName' => 'मराठी',
            'active'     => false,
        ],

        'kn' => [
            'code'       => 'kn',
            'name'       => 'Kannada',
            'nativeName' => 'ಕನ್ನಡ',
            'active'     => false,
        ],

        'ta' => [
            'code'       => 'ta',
            'name'       => 'Tamil',
            'nativeName' => 'தமிழ்',
            'active'     => false,
        ],

        'te' => [
            'code'       => 'te',
            'name'       => 'Telugu',
            'nativeName' => 'తెలుగు',
            'active'     => false,
        ],

        'ml' => [
            'code'       => 'ml',
            'name'       => 'Malayalam',
            'nativeName' => 'മലയാളം',
            'active'     => false,
        ],

    ];
}
