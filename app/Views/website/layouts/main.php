<?php
$currentLocale = service('request')->getLocale();

$pageTitle = $pageTitle ?? 'VedicInsight | Vedic Astrology Guidance';

$metaDescription = $metaDescription
    ?? 'Explore Vedic astrology guidance and insights with VedicInsight. Discover, understand and transform your life with personalized Vedic astrology guidance.';

$canonicalUrl = current_url();

$socialImage = base_url(
    'assets/website/images/brand/vedicinsight-social-share.webp'
);

$socialLocale = $currentLocale === 'hi' ? 'hi_IN' : 'en_IN';

$alternateLanguages = [
    'en' => site_url('en/'),
    'hi' => site_url('hi/'),
];
?>
<!DOCTYPE html>
<html lang="<?= esc($currentLocale) ?>"
      data-theme="<?= esc($activeTheme ?? config('WebsiteThemes')->defaultTheme) ?>">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <!-- Primary SEO Metadata -->
    <title><?= esc($pageTitle) ?></title>

    <meta name="description"
          content="<?= esc($metaDescription) ?>">

    <meta name="robots" content="index, follow">
    <meta name="googlebot" content="index, follow">

    <meta name="author" content="VedicInsight">
    <meta name="application-name" content="VedicInsight">
    <meta name="theme-color" content="#0B1220">

    <!-- Canonical URL -->
    <link rel="canonical"
          href="<?= esc($canonicalUrl) ?>">

    <!-- Multilingual SEO -->
    <?php foreach ($alternateLanguages as $language => $url): ?>
        <link rel="alternate"
              hreflang="<?= esc($language) ?>"
              href="<?= esc($url) ?>">
    <?php endforeach; ?>

    <link rel="alternate"
          hreflang="x-default"
          href="<?= esc($alternateLanguages['en']) ?>">

    <!-- Open Graph / Facebook / WhatsApp / LinkedIn -->
    <meta property="og:type" content="website">
    <meta property="og:site_name" content="VedicInsight">
    <meta property="og:title" content="<?= esc($pageTitle) ?>">
    <meta property="og:description" content="<?= esc($metaDescription) ?>">
    <meta property="og:url" content="<?= esc($canonicalUrl) ?>">

    <meta property="og:locale" content="<?= esc($socialLocale) ?>">
    <meta property="og:locale:alternate"
          content="<?= $currentLocale === 'hi' ? 'en_IN' : 'hi_IN' ?>">

    <meta property="og:image" content="<?= esc($socialImage) ?>">
    <meta property="og:image:secure_url" content="<?= esc($socialImage) ?>">
    <meta property="og:image:type" content="image/webp">
    <meta property="og:image:alt"
          content="VedicInsight - Discover, Understand and Transform">

    <!-- Twitter / X -->
    <meta name="twitter:card" content="summary_large_image">
    <meta name="twitter:title" content="<?= esc($pageTitle) ?>">
    <meta name="twitter:description" content="<?= esc($metaDescription) ?>">
    <meta name="twitter:image" content="<?= esc($socialImage) ?>">
    <meta name="twitter:image:alt"
          content="VedicInsight - Discover, Understand and Transform">

    <!-- Google Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>

    <link href="https://fonts.googleapis.com/css2?family=Cormorant+Garamond:wght@400;500;600;700&family=Inter:wght@400;500;600;700&family=Noto+Sans+Devanagari:wght@400;500;600;700&display=swap"
          rel="stylesheet">

    <!-- Hindi Typography Support -->
    <style>
        html[lang="hi"] body {
            font-family: "Noto Sans Devanagari", "Inter", sans-serif;
        }

        html[lang="hi"] h1,
        html[lang="hi"] h2,
        html[lang="hi"] h3,
        html[lang="hi"] h4,
        html[lang="hi"] h5,
        html[lang="hi"] h6 {
            font-family: "Cormorant Garamond", "Noto Sans Devanagari", serif;
        }
    </style>

    <!-- Compiled Tailwind CSS -->
    <link rel="stylesheet"
          href="<?= base_url('assets/website/website.css') ?>">

    <?= $this->renderSection('head') ?>
</head>

<body class="min-h-screen antialiased">

    <main id="main-content">
        <?= $this->renderSection('content') ?>
    </main>

    <?= view('website/components/modals/consultation') ?>

    <?= $this->renderSection('scripts') ?>

</body>
</html>
