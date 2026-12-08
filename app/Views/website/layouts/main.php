<!DOCTYPE html>
<html lang="<?= esc(service('request')->getLocale()) ?>"
      data-theme="<?= esc($activeTheme ?? config('WebsiteThemes')->defaultTheme) ?>">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title><?= esc($pageTitle ?? 'VedicInsight | Vedic Astrology Guidance') ?></title>

    <meta name="description"
          content="<?= esc($metaDescription ?? 'Explore Vedic astrology guidance and insights with VedicInsight.') ?>">

    <meta name="robots" content="index, follow">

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

    <?= $this->renderSection('scripts') ?>

</body>
</html>
