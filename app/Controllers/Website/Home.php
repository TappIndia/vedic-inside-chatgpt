<?php

namespace App\Controllers\Website;

use App\Controllers\BaseController;

class Home extends BaseController
{
    public function index(): string
    {
        $themeConfig = config('WebsiteThemes');

        $data = [
            'pageTitle' => 'VedicInsight | Vedic Astrology Guidance',

            'metaDescription' => 'Explore Vedic astrology guidance and insights with VedicInsight.',

            'activeTheme' => $themeConfig->defaultTheme,
        ];

        return view('website/pages/home', $data);
    }
}
