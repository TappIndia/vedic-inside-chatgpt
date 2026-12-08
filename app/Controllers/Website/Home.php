<?php

namespace App\Controllers\Website;

use App\Controllers\BaseController;

class Home extends BaseController
{
    public function index(): string
    {
        $themeConfig = config('WebsiteThemes');

        $data = [
            'pageTitle' => lang('Website.home_page_title'),

            'metaDescription' => lang('Website.home_meta_description'),

            'activeTheme' => $themeConfig->defaultTheme,
        ];

        return view('website/pages/home', $data);
    }
}
