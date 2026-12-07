# VedicInsight - Section Development Reference

**Purpose:** Actual shared application source and configuration.

**Generated:** 2026-12-07 12:00:28

**Project root:** C:\wamp64\www\project\vedic-inside-chatgpt

Project prompts, architecture documents, design guidelines and module READMEs are maintained separately in docs.zip and are intentionally not duplicated here.

---

# 1. PHP Entry Points

## public\index.php

```
<?php

use CodeIgniter\Boot;
use Config\Paths;

/*
 *---------------------------------------------------------------
 * CHECK PHP VERSION
 *---------------------------------------------------------------
 */

$minPhpVersion = '8.2'; // If you update this, don't forget to update `spark`.
if (version_compare(PHP_VERSION, $minPhpVersion, '<')) {
    $message = sprintf(
        'Your PHP version must be %s or higher to run CodeIgniter. Current version: %s',
        $minPhpVersion,
        PHP_VERSION,
    );

    header('HTTP/1.1 503 Service Unavailable.', true, 503);
    echo $message;

    exit(1);
}

/*
 *---------------------------------------------------------------
 * SET THE CURRENT DIRECTORY
 *---------------------------------------------------------------
 */

// Path to the front controller (this file)
define('FCPATH', __DIR__ . DIRECTORY_SEPARATOR);

// Ensure the current directory is pointing to the front controller's directory
if (getcwd() . DIRECTORY_SEPARATOR !== FCPATH) {
    chdir(FCPATH);
}

/*
 *---------------------------------------------------------------
 * BOOTSTRAP THE APPLICATION
 *---------------------------------------------------------------
 * This process sets up the path constants, loads and registers
 * our autoloader, along with Composer's, loads our constants
 * and fires up an environment-specific bootstrapping.
 */

// LOAD OUR PATHS CONFIG FILE
// This is the line that might need to be changed, depending on your folder structure.
require FCPATH . '../app/Config/Paths.php';
// ^^^ Change this line if you move your application folder

$paths = new Paths();

// LOAD THE FRAMEWORK BOOTSTRAP FILE
require $paths->systemDirectory . '/Boot.php';

exit(Boot::bootWeb($paths));

```


---

# 2. Routes and Controllers

## app\Config\Routes.php

```
<?php

use CodeIgniter\Router\RouteCollection;

/**
 * @var RouteCollection $routes
 */

// Public Website Homepage
$routes->get('/', 'Website\Home::index');

```


## app\Controllers\BaseController.php

```
<?php

namespace App\Controllers;

use CodeIgniter\Controller;
use CodeIgniter\HTTP\CLIRequest;
use CodeIgniter\HTTP\IncomingRequest;
use CodeIgniter\HTTP\RequestInterface;
use CodeIgniter\HTTP\ResponseInterface;
use Psr\Log\LoggerInterface;

/**
 * BaseController provides a convenient place for loading components
 * and performing functions that are needed by all your controllers.
 *
 * Extend this class in any new controllers:
 * ```
 *     class Home extends BaseController
 * ```
 *
 * For security, be sure to declare any new methods as protected or private.
 */
abstract class BaseController extends Controller
{
    /**
     * Be sure to declare properties for any property fetch you initialized.
     * The creation of dynamic property is deprecated in PHP 8.2.
     */

    // protected $session;

    /**
     * @param CLIRequest|IncomingRequest $request
     *
     * @return void
     */
    public function initController(RequestInterface $request, ResponseInterface $response, LoggerInterface $logger)
    {
        // Load here all helpers you want to be available in your controllers that extend BaseController.
        // Caution: Do not put the this below the parent::initController() call below.
        // $this->helpers = ['form', 'url'];

        // Caution: Do not edit this line.
        parent::initController($request, $response, $logger);

        // Preload any models, libraries, etc, here.
        // $this->session = service('session');
    }
}

```


## app\Controllers\Website\Home.php

```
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

```


---

# 3. Shared Website Layouts

## app\Views\website\layouts\main.php

```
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

    <link href="https://fonts.googleapis.com/css2?family=Cormorant+Garamond:wght@400;500;600;700&family=Inter:wght@400;500;600;700&display=swap"
          rel="stylesheet">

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

```


---

# 4. Global CSS and Theme CSS

## resources\css\website\theme.css

```
/*
|--------------------------------------------------------------------------
| VedicInsight — Global Theme Foundation
|--------------------------------------------------------------------------
*/

/* Load the default theme preset */
@import "./themes/midnight-gold.css";
@import "./themes/emerald-gold.css";
@import "./themes/royal-indigo.css";
@import "./themes/deep-maroon.css";
@import "./themes/forest-gold.css";
@import "./themes/ivory-maroon.css";

/* Map theme variables to Tailwind CSS v4 utilities */
/* stylelint-disable-next-line at-rule-no-unknown */
@theme inline {
    /* Background colors */
    --color-page: var(--vi-page);
    --color-section: var(--vi-section);
    --color-surface: var(--vi-surface);
    --color-surface-elevated: var(--vi-surface-elevated);

    /* Text colors */
    --color-text-primary: var(--vi-text-primary);
    --color-text-secondary: var(--vi-text-secondary);
    --color-text-muted: var(--vi-text-muted);

    /* Brand colors */
    --color-accent: var(--vi-accent);
    --color-accent-highlight: var(--vi-accent-highlight);
    --color-accent-soft: var(--vi-accent-soft);

    /* Typography */
    --font-heading: var(--vi-font-heading);
    --font-body: var(--vi-font-body);
}

/* Global base styles */
@layer base {
    html {
        scroll-behavior: smooth;
    }

    body {
        background-color: var(--vi-page);
        color: var(--vi-text-primary);
        font-family: var(--vi-font-body);
        transition: background-color var(--vi-transition),
                    color var(--vi-transition);
    }

    h1,
    h2,
    h3,
    h4,
    h5,
    h6 {
        font-family: var(--vi-font-heading);
    }

    * {
        border-color: var(--vi-border);
    }

    :focus-visible {
        outline: 2px solid var(--vi-focus);
        outline-offset: 3px;
    }

    @media (prefers-reduced-motion: reduce) {
        *,
        *::before,
        *::after {
            scroll-behavior: auto !important;
            transition-duration: 0.01ms !important;
            animation-duration: 0.01ms !important;
            animation-iteration-count: 1 !important;
        }
    }
}

```


---

# 5. Frontend Package and Build Configuration

## package.json

```
{
  "name": "vedic-inside-chatgpt",
  "version": "1.0.0",
  "description": "CodeIgniter is a PHP full-stack web framework that is light, fast, flexible and secure. More information can be found at the [official site](https://codeigniter.com).",
  "main": "index.js",
  "directories": {
    "test": "tests"
  },
  "scripts": {
    "test": "echo \"Error: no test specified\" && exit 1",
    "build:css": "npx @tailwindcss/cli -i ./resources/css/website/website.css -o ./public/assets/website/website.css --minify",
    "watch:css": "npx @tailwindcss/cli -i ./resources/css/website/website.css -o ./public/assets/website/website.css --watch"
  },
  "repository": {
    "type": "git",
    "url": "git+https://github.com/TappIndia/vedic-inside-chatgpt.git"
  },
  "keywords": [],
  "author": "",
  "license": "ISC",
  "type": "commonjs",
  "bugs": {
    "url": "https://github.com/TappIndia/vedic-inside-chatgpt/issues"
  },
  "homepage": "https://github.com/TappIndia/vedic-inside-chatgpt#readme",
  "devDependencies": {
    "@tailwindcss/cli": "^4.3.5",
    "tailwindcss": "^4.3.5"
  }
}

```


---

# 6. Global JavaScript

---

# 7. Reference Maintenance

- This document contains actual source/configuration contents, not copied project documentation.
- Regenerate it when shared application files change.
- Do not add individual homepage section files to this reference.
- Do not duplicate prompts, module READMEs, architecture guides or design guidelines from docs.zip.
- During section development, consult this reference for shared technical dependencies.
- Inspect only the current section's files when section-specific inspection is necessary.

