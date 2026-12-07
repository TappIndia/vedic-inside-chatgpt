
<?php
/**
 * VedicInsight — Website Footer
 *
 * Independent homepage section.
 * Temporary text-only branding until the approved
 * production logo asset is prepared.
 */
?>

<footer id="vi-footer" class="vi-footer">

    <div class="vi-footer__container">

        <div class="vi-footer__grid">

            <!-- ==========================================
                 COLUMN 1: BRAND
            =========================================== -->
            <div class="vi-footer__brand">

                <a href="<?= base_url('/') ?>"
                   class="vi-footer__wordmark"
                   aria-label="VedicInsight Home">

                    <span class="vi-footer__brand-name">
                        Vedic<span>Insight</span>
                    </span>

                    <span class="vi-footer__brand-ornament"
                          aria-hidden="true">
                        ✦
                    </span>

                </a>

                <p class="vi-footer__tagline">
                    Discover <span>•</span>
                    Understand <span>•</span>
                    Transform
                </p>

                <div class="vi-footer__brand-divider"></div>

                <p class="vi-footer__description">
                    Blending the timeless wisdom of Vedic astrology
                    with a thoughtful, contemporary approach to
                    life's important questions.
                </p>

            </div>


            <!-- ==========================================
                 COLUMN 2: EXPLORE
            =========================================== -->
            <div class="vi-footer__column">

                <h3 class="vi-footer__heading">
                    Explore
                </h3>

                <span class="vi-footer__heading-line"></span>

                <ul class="vi-footer__links">

                    <li>
                        <a href="<?= base_url('/') ?>">Home</a>
                    </li>

                    <li>
                        <a href="#about-vedicinsight">About Us</a>
                    </li>

                    <li>
                        <a href="#services">Our Services</a>
                    </li>

                    <li>
                        <a href="#pricing">Pricing</a>
                    </li>

                    <li>
                        <a href="#how-it-works">How It Works</a>
                    </li>

                    <li>
                        <a href="#contact">Contact Us</a>
                    </li>

                </ul>

            </div>


            <!-- ==========================================
                 COLUMN 3: OUR SERVICES
            =========================================== -->
            <div class="vi-footer__column">

                <h3 class="vi-footer__heading">
                    Our Services
                </h3>

                <span class="vi-footer__heading-line"></span>

                <ul class="vi-footer__links">

                    <li>
                        <a href="#services">Birth Chart Analysis</a>
                    </li>

                    <li>
                        <a href="#services">Kundli Matching</a>
                    </li>

                    <li>
                        <a href="#services">Career &amp; Business Guidance</a>
                    </li>

                    <li>
                        <a href="#services">Marriage &amp; Relationship Guidance</a>
                    </li>

                    <li>
                        <a href="#services">Financial Astrology</a>
                    </li>

                    <li>
                        <a href="#services">Horoscope &amp; Predictions</a>
                    </li>

                    <li>
                        <a href="#services">Secret Partner Insights</a>
                    </li>

                    <li>
                        <a href="#services">Rival &amp; Opposition Insights</a>
                    </li>

                    <li>
                        <a href="#services">Shatru Shanti &amp; Raksha Guidance</a>
                    </li>

                </ul>

            </div>


            <!-- ==========================================
                 COLUMN 4: INFORMATION
            =========================================== -->
            <div class="vi-footer__column">

                <h3 class="vi-footer__heading">
                    Information
                </h3>

                <span class="vi-footer__heading-line"></span>

                <ul class="vi-footer__links">

                    <li>
                        <a href="#faq">Frequently Asked Questions</a>
                    </li>

                </ul>

                <!--
                    Privacy Policy, Terms & Conditions and
                    Refund & Cancellation Policy are intentionally
                    omitted until their actual pages and routes exist.
                -->

            </div>

        </div>


        <!-- ==========================================
             FOOTER DECORATIVE DIVIDER
        =========================================== -->
        <div class="vi-footer__separator">

            <span class="vi-footer__separator-symbol"
                  aria-hidden="true">✦</span>

        </div>


        <!-- ==========================================
             BOTTOM COPYRIGHT BAR
        =========================================== -->
        <div class="vi-footer__bottom">

            <p class="vi-footer__copyright">
                &copy; <?= date('Y') ?>
                <span>VedicInsight.</span>
                All rights reserved.
            </p>

            <p class="vi-footer__bottom-tagline">
                Discover <span>•</span>
                Understand <span>•</span>
                Transform
            </p>

        </div>

    </div>

</footer>


<!-- ================================================
     FOOTER-SPECIFIC STYLES
================================================= -->
<style>

    /* -----------------------------------------------
       FOOTER FOUNDATION
    ------------------------------------------------ */

    #vi-footer {
        --vi-footer-gold: var(--vi-accent, #C5A15B);
        --vi-footer-highlight: var(--vi-accent-highlight, #E5CC91);
        --vi-footer-text: var(--vi-text-primary, #F7F3EA);
        --vi-footer-muted: var(--vi-text-secondary, #B9B2A5);
        --vi-footer-border: var(--vi-border, rgba(197, 161, 91, 0.22));

        position: relative;
        overflow: hidden;
        isolation: isolate;

        background:
            linear-gradient(
                145deg,
                var(--vi-page, #0B1220) 0%,
                var(--vi-surface, #14233B) 100%
            );

        color: var(--vi-footer-text);
        font-family: var(--vi-font-body, 'Inter', sans-serif);
    }


    #vi-footer *,
    #vi-footer *::before,
    #vi-footer *::after {
        box-sizing: border-box;
    }


    /* -----------------------------------------------
       FOOTER CONTAINER
    ------------------------------------------------ */

    #vi-footer .vi-footer__container {
        position: relative;
        z-index: 1;

        width: min(100% - 64px, 1280px);
        margin-inline: auto;

        padding-top: 82px;
    }


    /* -----------------------------------------------
       MAIN GRID
    ------------------------------------------------ */

    #vi-footer .vi-footer__grid {
        display: grid;

        grid-template-columns:
            1.35fr
            0.85fr
            1.25fr
            0.9fr;

        gap: 54px;

        padding-bottom: 64px;
    }


    /* -----------------------------------------------
       BRAND COLUMN
    ------------------------------------------------ */

    #vi-footer .vi-footer__brand {
        max-width: 340px;
    }


    #vi-footer .vi-footer__wordmark {
        display: inline-flex;
        align-items: center;
        gap: 10px;

        text-decoration: none;
        color: var(--vi-footer-highlight);

        margin-bottom: 12px;
    }


    #vi-footer .vi-footer__brand-name {
        font-family: var(--vi-font-heading, 'Cormorant Garamond', serif);

        font-size: clamp(36px, 3vw, 46px);
        font-weight: 600;
        line-height: 1;

        letter-spacing: 0.2px;
    }


    #vi-footer .vi-footer__brand-name span {
        color: var(--vi-footer-text);
    }


    #vi-footer .vi-footer__brand-ornament {
        color: var(--vi-footer-gold);
        font-size: 19px;
    }


    #vi-footer .vi-footer__tagline {
        margin: 5px 0 0;

        font-size: 11px;
        font-weight: 600;

        letter-spacing: 1.5px;
        text-transform: uppercase;

        color: var(--vi-footer-muted);
    }


    #vi-footer .vi-footer__tagline span,
    #vi-footer .vi-footer__bottom-tagline span {
        color: var(--vi-footer-gold);
        padding-inline: 2px;
    }


    #vi-footer .vi-footer__brand-divider {
        width: 55px;
        height: 1px;

        margin: 25px 0 20px;

        background: linear-gradient(
            90deg,
            var(--vi-footer-gold),
            transparent
        );
    }


    #vi-footer .vi-footer__description {
        margin: 0;

        max-width: 315px;

        color: var(--vi-footer-muted);

        font-size: 13px;
        line-height: 2;

        font-weight: 400;
    }


    /* -----------------------------------------------
       COLUMN HEADINGS
    ------------------------------------------------ */

    #vi-footer .vi-footer__heading {
        margin: 7px 0 15px;

        font-family: var(--vi-font-heading, 'Cormorant Garamond', serif);

        color: var(--vi-footer-highlight);

        font-size: 24px;
        font-weight: 600;

        line-height: 1.2;
    }


    #vi-footer .vi-footer__heading-line {
        display: block;

        width: 38px;
        height: 2px;

        margin-bottom: 24px;

        background: var(--vi-footer-gold);
        border-radius: 10px;
    }


    /* -----------------------------------------------
       FOOTER LINKS
    ------------------------------------------------ */

    #vi-footer .vi-footer__links {
        display: flex;
        flex-direction: column;

        gap: 13px;

        list-style: none;

        margin: 0;
        padding: 0;
    }


    #vi-footer .vi-footer__links li {
        margin: 0;
        padding: 0;
    }


    #vi-footer .vi-footer__links a {
        display: inline-block;

        max-width: 100%;

        color: var(--vi-footer-muted);

        font-size: 13px;
        line-height: 1.7;

        font-weight: 400;

        text-decoration: none;

        overflow-wrap: anywhere;

        transition:
            color 0.25s ease,
            transform 0.25s ease;
    }


    #vi-footer .vi-footer__links a:hover {
        color: var(--vi-footer-highlight);
        transform: translateX(4px);
    }


    #vi-footer .vi-footer__links a:focus-visible,
    #vi-footer .vi-footer__wordmark:focus-visible {
        outline: 2px solid var(--vi-footer-highlight);
        outline-offset: 5px;
        border-radius: 2px;
    }


    /* -----------------------------------------------
       DECORATIVE SEPARATOR
    ------------------------------------------------ */

    #vi-footer .vi-footer__separator {
        position: relative;

        display: flex;
        align-items: center;
        justify-content: center;

        width: 100%;
        height: 1px;

        background: var(--vi-footer-border);
    }


    #vi-footer .vi-footer__separator-symbol {
        position: absolute;

        display: flex;
        align-items: center;
        justify-content: center;

        width: 32px;
        height: 32px;

        border-radius: 50%;

        background: var(--vi-surface, #14233B);

        border: 1px solid var(--vi-footer-border);

        color: var(--vi-footer-gold);

        font-size: 13px;
    }


    /* -----------------------------------------------
       COPYRIGHT BAR
    ------------------------------------------------ */

    #vi-footer .vi-footer__bottom {
        display: flex;
        align-items: center;
        justify-content: space-between;

        flex-wrap: wrap;
        gap: 15px;

        min-height: 83px;

        padding-block: 20px;
    }


    #vi-footer .vi-footer__copyright {
        margin: 0;

        color: var(--vi-footer-muted);

        font-size: 12px;
        line-height: 1.7;
    }


    #vi-footer .vi-footer__copyright span {
        color: var(--vi-footer-highlight);
        font-weight: 600;
    }


    #vi-footer .vi-footer__bottom-tagline {
        margin: 0;

        color: var(--vi-footer-muted);

        font-size: 11px;
        letter-spacing: 0.8px;
    }


    /* -----------------------------------------------
       TABLET
    ------------------------------------------------ */

    @media (max-width: 1023px) {

        #vi-footer .vi-footer__grid {
            grid-template-columns: repeat(2, minmax(0, 1fr));

            column-gap: 60px;
            row-gap: 50px;

            padding-bottom: 55px;
        }

        #vi-footer .vi-footer__brand {
            max-width: 390px;
        }

    }


    /* -----------------------------------------------
       MOBILE
    ------------------------------------------------ */

    @media (max-width: 767px) {

        #vi-footer .vi-footer__container {
            width: min(100% - 40px, 560px);

            padding-top: 55px;
        }


        #vi-footer .vi-footer__grid {
            grid-template-columns: 1fr;

            gap: 39px;

            padding-bottom: 42px;
        }


        #vi-footer .vi-footer__brand {
            max-width: 100%;
        }


        #vi-footer .vi-footer__brand-name {
            font-size: 39px;
        }


        #vi-footer .vi-footer__description {
            max-width: 440px;
        }


        #vi-footer .vi-footer__heading {
            font-size: 23px;
            margin-top: 0;
        }


        #vi-footer .vi-footer__heading-line {
            margin-bottom: 18px;
        }


        #vi-footer .vi-footer__links {
            gap: 12px;
        }


        #vi-footer .vi-footer__bottom {
            align-items: flex-start;
            flex-direction: column;

            gap: 8px;

            padding-block: 23px;
        }

    }


    /* -----------------------------------------------
       SMALL MOBILE
    ------------------------------------------------ */

    @media (max-width: 374px) {

        #vi-footer .vi-footer__container {
            width: calc(100% - 32px);
        }


        #vi-footer .vi-footer__brand-name {
            font-size: 35px;
        }


        #vi-footer .vi-footer__tagline {
            font-size: 9px;
            letter-spacing: 1.1px;
        }


        #vi-footer .vi-footer__description,
        #vi-footer .vi-footer__links a {
            font-size: 12px;
        }

    }


    /* -----------------------------------------------
       REDUCED MOTION
    ------------------------------------------------ */

    @media (prefers-reduced-motion: reduce) {

        #vi-footer *,
        #vi-footer *::before,
        #vi-footer *::after {
            transition-duration: 0.01ms !important;
        }

        #vi-footer .vi-footer__links a:hover {
            transform: none;
        }

    }

</style>
