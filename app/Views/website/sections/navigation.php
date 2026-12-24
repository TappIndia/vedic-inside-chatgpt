
<?php
/**
 * VedicInsight — Main Navigation
 *
 * Independent homepage section.
 * English and Hindi language switching uses the existing
 * language-prefixed homepage routes.
 */

$currentLocale = service('request')->getLocale();
?>

<header id="vi-navigation" class="vi-navigation">
    <div class="vi-navigation__container">

        <!-- Brand -->
        <a
            href="#home"
            class="vi-navigation__brand"
            aria-label="<?= esc(lang('Website.aria_home_link')) ?>"
        >
            <span class="vi-navigation__brand-name"><?= esc(lang('Website.site_name')) ?></span>
            <span class="vi-navigation__brand-tagline">
                <?= esc(lang('Website.site_tagline')) ?>
            </span>
        </a>

        <!-- Desktop Navigation -->
        <nav
            class="vi-navigation__desktop"
            aria-label="<?= esc(lang('Website.nav_main_label')) ?>"
        >
            <a href="#home" class="vi-navigation__link" aria-current="page">
                <?= esc(lang('Website.nav_home')) ?>
            </a>
            <a href="#about" class="vi-navigation__link">
                <?= esc(lang('Website.nav_about')) ?>
            </a>
            <a href="#services" class="vi-navigation__link">
                <?= esc(lang('Website.nav_services')) ?>
            </a>
            <a href="#pricing" class="vi-navigation__link">
                <?= esc(lang('Website.nav_pricing')) ?>
            </a>
            <a href="#how-it-works" class="vi-navigation__link">
                <?= esc(lang('Website.nav_how_it_works')) ?>
            </a>
            <a href="#vi-final-cta" class="vi-navigation__link">
                <?= esc(lang('Website.nav_contact')) ?>
            </a>
        </nav>

        <!-- Desktop Actions -->
        <div class="vi-navigation__actions">
            <label class="vi-navigation__language-label">
                <span class="vi-navigation__sr-only">
                    <?= esc(lang('Website.language_choose')) ?>
                </span>

                <select
                    class="vi-navigation__language"
                    aria-label="<?= esc(lang('Website.language_choose')) ?>"
                    onchange="if (this.value) window.location.href = this.value;"
                >
                    <option
                        value="<?= esc(base_url('en/')) ?>"
                        <?= $currentLocale === 'en' ? 'selected' : '' ?>
                    >English</option>

                    <option
                        value="<?= esc(base_url('hi/')) ?>"
                        <?= $currentLocale === 'hi' ? 'selected' : '' ?>
                    >हिन्दी</option>
                </select>
            </label>

            <a
                href="#"
                class="vi-navigation__cta"
                data-consultation-open
                aria-label="<?= esc(lang('Website.cta_book_consultation')) ?>"
            >
                <?= esc(lang('Website.cta_book_consultation')) ?>
                <span aria-hidden="true">↗</span>
            </a>
        </div>

        <!-- Mobile Header Language Selector -->
        <div class="vi-navigation__mobile-header-language">
            <label class="vi-navigation__language-label">
                <span class="vi-navigation__sr-only">
                    <?= esc(lang('Website.language_choose')) ?>
                </span>

                <select
                    class="vi-navigation__language vi-navigation__mobile-language"
                    aria-label="<?= esc(lang('Website.language_choose')) ?>"
                    onchange="if (this.value) window.location.href = this.value;"
                >
                    <option
                        value="<?= esc(base_url('en/')) ?>"
                        <?= $currentLocale === 'en' ? 'selected' : '' ?>
                    >English</option>

                    <option
                        value="<?= esc(base_url('hi/')) ?>"
                        <?= $currentLocale === 'hi' ? 'selected' : '' ?>
                    >हिन्दी</option>
                </select>
            </label>
        </div>

        <!-- Mobile Menu Toggle -->
        <button
            type="button"
            class="vi-navigation__toggle"
            aria-label="<?= esc(lang('Website.aria_open_navigation')) ?>"
            aria-expanded="false"
            aria-controls="vi-mobile-navigation"
        >
            <span></span>
            <span></span>
            <span></span>
        </button>
    </div>

    <!-- Mobile Navigation Panel -->
    <div
        id="vi-mobile-navigation"
        class="vi-navigation__mobile"
        hidden
    >
        <nav aria-label="<?= esc(lang('Website.nav_mobile_label')) ?>">
            <a href="#home" class="vi-navigation__mobile-link" aria-current="page">
                <?= esc(lang('Website.nav_home')) ?>
            </a>
            <a href="#about" class="vi-navigation__mobile-link">
                <?= esc(lang('Website.nav_about')) ?>
            </a>
            <a href="#services" class="vi-navigation__mobile-link">
                <?= esc(lang('Website.nav_services')) ?>
            </a>
            <a href="#pricing" class="vi-navigation__mobile-link">
                <?= esc(lang('Website.nav_pricing')) ?>
            </a>
            <a href="#how-it-works" class="vi-navigation__mobile-link">
                <?= esc(lang('Website.nav_how_it_works')) ?>
            </a>
            <a href="#vi-final-cta" class="vi-navigation__mobile-link">
                <?= esc(lang('Website.nav_contact')) ?>
            </a>
        </nav>

        <div class="vi-navigation__mobile-actions">
            <a
                href="#"
                class="vi-navigation__cta vi-navigation__mobile-cta"
                data-consultation-open
                aria-label="<?= esc(lang('Website.cta_book_consultation')) ?>"
            >
                <?= esc(lang('Website.cta_book_consultation')) ?>
                <span aria-hidden="true">↗</span>
            </a>
        </div>
    </div>
</header>

<style>
    /* =========================================
       VEDICINSIGHT — NAVIGATION
    ========================================= */

    #vi-navigation {
        --vi-nav-bg: #0B1220;
        --vi-nav-surface: #14233B;
        --vi-nav-gold: #C5A15B;
        --vi-nav-champagne: #E5CC91;
        --vi-nav-ivory: #F7F3EA;
        --vi-nav-muted: #B9B2A5;

        position: sticky;
        top: 0;
        z-index: 100;
        width: 100%;
        background: var(--vi-nav-bg);
        border-bottom: 1px solid rgba(197, 161, 91, 0.55);
        box-shadow: 0 5px 22px rgba(0, 0, 0, 0.12);
    }

    #vi-navigation,
    #vi-navigation * {
        box-sizing: border-box;
    }

    #vi-navigation .vi-navigation__container {
        width: min(100% - 48px, 1440px);
        min-height: 86px;
        margin-inline: auto;
        display: grid;
        grid-template-columns: auto 1fr auto;
        align-items: center;
        gap: 30px;
    }

    /* Brand */

    #vi-navigation .vi-navigation__brand {
        display: inline-flex;
        flex-direction: column;
        width: fit-content;
        color: var(--vi-nav-champagne);
        text-decoration: none;
        white-space: nowrap;
    }

    #vi-navigation .vi-navigation__brand-name {
        font-family: "Cormorant Garamond", Georgia, serif;
        font-size: 31px;
        font-weight: 600;
        line-height: 0.95;
        letter-spacing: 0.4px;
    }

    #vi-navigation .vi-navigation__brand-tagline {
        margin-top: 7px;
        color: var(--vi-nav-muted);
        font-family: "Inter", sans-serif;
        font-size: 8px;
        font-weight: 500;
        letter-spacing: 1.25px;
        text-transform: uppercase;
    }

    #vi-navigation .vi-navigation__brand-tagline span {
        color: var(--vi-nav-gold);
        padding-inline: 2px;
    }

    /* Desktop links */

    #vi-navigation .vi-navigation__desktop {
        display: flex;
        align-items: center;
        justify-content: center;
        gap: clamp(13px, 1.55vw, 25px);
    }

    #vi-navigation .vi-navigation__link {
        position: relative;
        padding-block: 10px;
        color: var(--vi-nav-ivory);
        font-family: "Inter", sans-serif;
        font-size: 12px;
        font-weight: 500;
        letter-spacing: 0.1px;
        text-decoration: none;
        white-space: nowrap;
        transition: color 180ms ease;
    }

    #vi-navigation .vi-navigation__link::after {
        position: absolute;
        right: 0;
        bottom: 3px;
        left: 0;
        height: 1px;
        content: "";
        background: var(--vi-nav-gold);
        transform: scaleX(0);
        transform-origin: left;
        transition: transform 180ms ease;
    }

    #vi-navigation .vi-navigation__link:hover,
    #vi-navigation .vi-navigation__link:focus-visible,
    #vi-navigation .vi-navigation__link[aria-current="page"] {
        color: var(--vi-nav-champagne);
    }

    #vi-navigation .vi-navigation__link:hover::after,
    #vi-navigation .vi-navigation__link:focus-visible::after,
    #vi-navigation .vi-navigation__link[aria-current="page"]::after {
        transform: scaleX(1);
    }

    /* Desktop actions */

    #vi-navigation .vi-navigation__actions {
        display: flex;
        align-items: center;
        justify-content: flex-end;
        gap: 16px;
    }

    #vi-navigation .vi-navigation__language-label {
        display: block;
    }

    #vi-navigation .vi-navigation__language {
        max-width: 112px;
        min-height: 38px;
        padding: 0 25px 0 10px;
        border: 1px solid rgba(197, 161, 91, 0.4);
        border-radius: 3px;
        outline: none;
        background-color: var(--vi-nav-surface);
        color: var(--vi-nav-ivory);
        font-family: "Inter", sans-serif;
        font-size: 11px;
        opacity: 0.78;
        cursor: pointer;
    }

    #vi-navigation .vi-navigation__language:disabled {
        opacity: 0.78;
    }

    /* Consultation CTA */

    #vi-navigation .vi-navigation__cta {
        min-height: 43px;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        gap: 10px;
        padding: 0 17px;
        border: 1px solid var(--vi-nav-champagne);
        border-radius: 3px;
        background: linear-gradient(
            135deg,
            #E5CC91 0%,
            #C5A15B 100%
        );
        color: #171717;
        font-family: "Inter", sans-serif;
        font-size: 11px;
        font-weight: 700;
        letter-spacing: 0.15px;
        text-decoration: none;
        white-space: nowrap;
        transition:
            background 180ms ease,
            box-shadow 180ms ease,
            transform 180ms ease;
    }

    #vi-navigation .vi-navigation__cta:hover {
        background: var(--vi-nav-champagne);
        box-shadow: 0 4px 16px rgba(197, 161, 91, 0.18);
        transform: translateY(-1px);
    }

    #vi-navigation .vi-navigation__cta span {
        font-size: 15px;
        line-height: 1;
    }

    /* Mobile header language selector */

    #vi-navigation .vi-navigation__mobile-header-language {
        display: none;
        align-items: center;
        justify-content: flex-end;
    }

    #vi-navigation .vi-navigation__mobile-language {
        width: 92px;
        max-width: 92px;
        min-height: 38px;
        padding-right: 20px;
        cursor: pointer;
    }

    /* Mobile toggle */

    #vi-navigation .vi-navigation__toggle {
        display: none;
        width: 44px;
        height: 44px;
        padding: 10px;
        border: 1px solid rgba(197, 161, 91, 0.45);
        border-radius: 3px;
        background: transparent;
        cursor: pointer;
    }

    #vi-navigation .vi-navigation__toggle span {
        display: block;
        width: 20px;
        height: 1.5px;
        margin: 5px auto;
        background: var(--vi-nav-champagne);
        transition: transform 180ms ease, opacity 180ms ease;
    }

    #vi-navigation .vi-navigation__toggle[aria-expanded="true"] span:first-child {
        transform: translateY(6.5px) rotate(45deg);
    }

    #vi-navigation .vi-navigation__toggle[aria-expanded="true"] span:nth-child(2) {
        opacity: 0;
    }

    #vi-navigation .vi-navigation__toggle[aria-expanded="true"] span:last-child {
        transform: translateY(-6.5px) rotate(-45deg);
    }

    /* Mobile panel */

    #vi-navigation .vi-navigation__mobile {
        display: none;
        padding: 10px 24px 24px;
        border-top: 1px solid rgba(197, 161, 91, 0.2);
        background: var(--vi-nav-bg);
    }

    #vi-navigation .vi-navigation__mobile[hidden] {
        display: none !important;
    }

    #vi-navigation .vi-navigation__mobile nav {
        display: flex;
        flex-direction: column;
    }

    #vi-navigation .vi-navigation__mobile-link {
        display: block;
        padding: 14px 4px;
        border-bottom: 1px solid rgba(197, 161, 91, 0.14);
        color: var(--vi-nav-ivory);
        font-family: "Inter", sans-serif;
        font-size: 13px;
        text-decoration: none;
        transition: color 180ms ease;
    }

    #vi-navigation .vi-navigation__mobile-link:hover,
    #vi-navigation .vi-navigation__mobile-link:focus-visible,
    #vi-navigation .vi-navigation__mobile-link[aria-current="page"] {
        color: var(--vi-nav-champagne);
    }

    #vi-navigation .vi-navigation__mobile-actions {
        display: grid;
        gap: 17px;
        padding-top: 20px;
    }

    #vi-navigation .vi-navigation__mobile-cta {
        width: 100%;
        min-height: 46px;
    }

    /* Accessibility */

    #vi-navigation .vi-navigation__sr-only {
        position: absolute;
        width: 1px;
        height: 1px;
        padding: 0;
        margin: -1px;
        overflow: hidden;
        clip: rect(0, 0, 0, 0);
        white-space: nowrap;
        border: 0;
    }

    #vi-navigation a:focus-visible,
    #vi-navigation button:focus-visible,
    #vi-navigation select:focus-visible {
        outline: 2px solid var(--vi-nav-champagne);
        outline-offset: 4px;
    }

    /* Responsive navigation */

    @media (max-width: 1100px) {
        #vi-navigation .vi-navigation__container {
            grid-template-columns: minmax(0, 1fr) auto auto;
            gap: 10px;
        }

        #vi-navigation .vi-navigation__desktop {
            display: none;
        }

        #vi-navigation .vi-navigation__actions {
            display: none;
        }

        #vi-navigation .vi-navigation__mobile-header-language {
            display: flex;
        }

        #vi-navigation .vi-navigation__toggle {
            display: block;
        }

        #vi-navigation .vi-navigation__mobile:not([hidden]) {
            display: block;
        }
    }

    @media (max-width: 600px) {
        #vi-navigation .vi-navigation__container {
            width: calc(100% - 32px);
            min-height: 74px;
        }

        #vi-navigation .vi-navigation__brand {
            min-width: 0;
        }

        #vi-navigation .vi-navigation__brand-name {
            font-size: 26px;
        }

        #vi-navigation .vi-navigation__brand-tagline {
            font-size: 7px;
            letter-spacing: 1px;
        }

        #vi-navigation .vi-navigation__mobile {
            padding-inline: 20px;
        }
    }

    /* Hindi typography uses the font already loaded by the shared layout. */

    html[lang="hi"] #vi-navigation .vi-navigation__brand-tagline,
    html[lang="hi"] #vi-navigation .vi-navigation__link,
    html[lang="hi"] #vi-navigation .vi-navigation__language,
    html[lang="hi"] #vi-navigation .vi-navigation__cta,
    html[lang="hi"] #vi-navigation .vi-navigation__mobile-link {
        font-family: "Noto Sans Devanagari", "Inter", sans-serif;
        letter-spacing: normal;
    }

    @media (prefers-reduced-motion: reduce) {
        #vi-navigation *,
        #vi-navigation *::before,
        #vi-navigation *::after {
            scroll-behavior: auto !important;
            transition-duration: 0.01ms !important;
        }
    }
</style>

<script>
    (() => {
        const navigation = document.getElementById('vi-navigation');

        if (!navigation || navigation.dataset.initialized === 'true') {
            return;
        }

        navigation.dataset.initialized = 'true';

        const toggle = navigation.querySelector('.vi-navigation__toggle');
        const panel = navigation.querySelector('.vi-navigation__mobile');
        const mobileLinks = navigation.querySelectorAll('.vi-navigation__mobile-link');

        if (!toggle || !panel) {
            return;
        }

        const openMenu = () => {
            panel.hidden = false;
            toggle.setAttribute('aria-expanded', 'true');
            toggle.setAttribute(
                'aria-label',
                <?= json_encode(lang('Website.aria_close_navigation'), JSON_HEX_TAG | JSON_HEX_APOS | JSON_HEX_AMP | JSON_HEX_QUOT) ?>
            );
        };

        const closeMenu = (returnFocus = false) => {
            panel.hidden = true;
            toggle.setAttribute('aria-expanded', 'false');
            toggle.setAttribute(
                'aria-label',
                <?= json_encode(lang('Website.aria_open_navigation'), JSON_HEX_TAG | JSON_HEX_APOS | JSON_HEX_AMP | JSON_HEX_QUOT) ?>
            );

            if (returnFocus) {
                toggle.focus();
            }
        };

        toggle.addEventListener('click', () => {
            const isExpanded = toggle.getAttribute('aria-expanded') === 'true';

            if (isExpanded) {
                closeMenu();
            } else {
                openMenu();
            }
        });

        mobileLinks.forEach((link) => {
            link.addEventListener('click', () => {
                closeMenu();
            });
        });

        panel.querySelectorAll('.vi-navigation__cta').forEach((link) => {
            link.addEventListener('click', () => {
                closeMenu();
            });
        });

        document.addEventListener('keydown', (event) => {
            if (event.key === 'Escape' && !panel.hidden) {
                closeMenu(true);
            }
        });

        document.addEventListener('click', (event) => {
            if (
                !panel.hidden &&
                !navigation.contains(event.target)
            ) {
                closeMenu();
            }
        });

        window.addEventListener('resize', () => {
            if (window.innerWidth > 1100 && !panel.hidden) {
                closeMenu();
            }
        });
    })();
</script>
