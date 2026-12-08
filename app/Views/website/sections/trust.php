<?php

/**
 * VedicInsight — Trust Indicators
 *
 * Homepage Trust Indicators section.
 *
 * Features:
 * - Four descriptive trust indicators.
 * - Premium navy and gold appearance.
 * - Inline SVG icons.
 * - Responsive desktop, tablet and mobile layouts.
 * - Centralized theme variable compatibility.
 * - No fabricated statistics or business claims.
 */
?>

<section
    id="trust"
    class="vi-trust"
    aria-label="<?= esc(lang('Website.trust_aria_label')) ?>"
>
    <div class="vi-trust__container">

        <div class="vi-trust__panel">

            <div class="vi-trust__grid">

                <!-- Indicator 01: Vedic Astrology Tradition -->
                <div class="vi-trust__item">

                    <div class="vi-trust__icon">
                        <svg
                            viewBox="0 0 40 40"
                            fill="none"
                            xmlns="http://www.w3.org/2000/svg"
                            aria-hidden="true"
                        >
                            <circle cx="20" cy="20" r="11"
                                stroke="currentColor"
                                stroke-width="1.4"/>

                            <circle cx="20" cy="20" r="5"
                                stroke="currentColor"
                                stroke-width="1.2"/>

                            <path
                                d="M20 2V9M20 31V38M2 20H9M31 20H38
                                   M7.3 7.3L12.2 12.2
                                   M27.8 27.8L32.7 32.7
                                   M32.7 7.3L27.8 12.2
                                   M12.2 27.8L7.3 32.7"
                                stroke="currentColor"
                                stroke-width="1.4"
                                stroke-linecap="round"
                            />

                            <path
                                d="M20 15L22 20L20 25L18 20L20 15Z"
                                fill="currentColor"
                            />
                        </svg>
                    </div>

                    <h3 class="vi-trust__label">
                        <?= esc(lang('Website.trust_vedic_astrology')) ?>
                        <span><?= esc(lang('Website.trust_tradition')) ?></span>
                    </h3>

                </div>

                <!-- Indicator 02: Personalised Guidance -->
                <div class="vi-trust__item">

                    <div class="vi-trust__icon">
                        <svg
                            viewBox="0 0 40 40"
                            fill="none"
                            xmlns="http://www.w3.org/2000/svg"
                            aria-hidden="true"
                        >
                            <circle cx="20" cy="11" r="5"
                                stroke="currentColor"
                                stroke-width="1.5"/>

                            <path
                                d="M10 32V29C10 24.6 14.5 21 20 21
                                   C25.5 21 30 24.6 30 29V32"
                                stroke="currentColor"
                                stroke-width="1.5"
                                stroke-linecap="round"
                            />

                            <path
                                d="M6 17C8.5 17 10 15.5 10 13
                                   M34 17C31.5 17 30 15.5 30 13"
                                stroke="currentColor"
                                stroke-width="1.3"
                                stroke-linecap="round"
                            />

                            <path
                                d="M6 25C7.5 23.5 9 23 11 23
                                   M34 25C32.5 23.5 31 23 29 23"
                                stroke="currentColor"
                                stroke-width="1.3"
                                stroke-linecap="round"
                            />
                        </svg>
                    </div>

                    <h3 class="vi-trust__label">
                        <?= esc(lang('Website.trust_personalised')) ?>
                        <span><?= esc(lang('Website.trust_guidance')) ?></span>
                    </h3>

                </div>

                <!-- Indicator 03: Confidential Consultations -->
                <div class="vi-trust__item">

                    <div class="vi-trust__icon">
                        <svg
                            viewBox="0 0 40 40"
                            fill="none"
                            xmlns="http://www.w3.org/2000/svg"
                            aria-hidden="true"
                        >
                            <path
                                d="M20 4L32 9V18
                                   C32 26 26.5 32 20 36
                                   C13.5 32 8 26 8 18V9L20 4Z"
                                stroke="currentColor"
                                stroke-width="1.5"
                                stroke-linejoin="round"
                            />

                            <path
                                d="M15 19L18.5 22.5L25.5 15.5"
                                stroke="currentColor"
                                stroke-width="1.7"
                                stroke-linecap="round"
                                stroke-linejoin="round"
                            />
                        </svg>
                    </div>

                    <h3 class="vi-trust__label">
                        <?= esc(lang('Website.trust_confidential')) ?>
                        <span><?= esc(lang('Website.trust_consultations')) ?></span>
                    </h3>

                </div>

                <!-- Indicator 04: Thoughtful Astrological Insights -->
                <div class="vi-trust__item">

                    <div class="vi-trust__icon">
                        <svg
                            viewBox="0 0 40 40"
                            fill="none"
                            xmlns="http://www.w3.org/2000/svg"
                            aria-hidden="true"
                        >
                            <path
                                d="M20 5
                                   C20 5 22.5 14 35 20
                                   C22.5 26 20 35 20 35
                                   C20 35 17.5 26 5 20
                                   C17.5 14 20 5 20 5Z"
                                stroke="currentColor"
                                stroke-width="1.5"
                                stroke-linejoin="round"
                            />

                            <circle cx="20" cy="20" r="4"
                                stroke="currentColor"
                                stroke-width="1.3"/>

                            <path
                                d="M31 5V11M28 8H34
                                   M8 29V35M5 32H11"
                                stroke="currentColor"
                                stroke-width="1.2"
                                stroke-linecap="round"
                            />
                        </svg>
                    </div>

                    <h3 class="vi-trust__label">
                        <?= esc(lang('Website.trust_thoughtful_astrological')) ?>
                        <span><?= esc(lang('Website.trust_insights')) ?></span>
                    </h3>

                </div>

            </div>

        </div>

    </div>
</section>


<style>
/* =========================================
   VEDICINSIGHT — TRUST INDICATORS
   All styles are locally scoped.
========================================= */

.vi-trust {
    position: relative;
    width: 100%;
    padding: 14px 24px 20px;
    isolation: isolate;
}

.vi-trust__container {
    width: 100%;
    max-width: 1320px;
    margin-inline: auto;
}

.vi-trust__panel {
    position: relative;
    overflow: hidden;

    border: 1px solid var(
        --border,
        rgb(197 161 91 / 35%)
    );

    border-radius: 12px;

    background: linear-gradient(
        115deg,
        var(--page, #0B1220),
        var(--surface, #14233B),
        var(--page, #0B1220)
    );

    box-shadow:
        inset 0 0 20px rgb(0 0 0 / 12%),
        0 4px 18px rgb(0 0 0 / 10%);
}

.vi-trust__grid {
    display: grid;
    grid-template-columns: repeat(4, minmax(0, 1fr));
    align-items: stretch;
}

.vi-trust__item {
    position: relative;

    display: flex;
    flex-direction: column;
    align-items: center;
    justify-content: center;

    min-width: 0;
    min-height: 100px;

    padding: 17px 12px;

    text-align: center;

    border-right: 1px solid var(
        --border,
        rgb(197 161 91 / 30%)
    );

    transition: background-color 250ms ease;
}

.vi-trust__item:last-child {
    border-right: none;
}

.vi-trust__icon {
    display: flex;
    align-items: center;
    justify-content: center;

    width: 34px;
    height: 34px;
    margin-bottom: 7px;

    color: var(--champagne, #E5CC91);

    transition:
        transform 300ms ease,
        color 300ms ease;
}

.vi-trust__icon svg {
    display: block;
    width: 100%;
    height: 100%;
}

.vi-trust__label {
    margin: 0;

    color: var(--ivory, #F7F3EA);

    font-family: var(
        --font-heading,
        'Cormorant Garamond',
        Georgia,
        serif
    );

    font-size: clamp(15px, 1.35vw, 19px);
    font-weight: 600;
    line-height: 1.25;
    letter-spacing: 0.015em;
}

.vi-trust__label span {
    display: block;
    margin-top: 2px;

    color: var(--champagne, #E5CC91);
}

@media (hover: hover) {
    .vi-trust__item:hover {
        background-color: rgb(197 161 91 / 5%);
    }

    .vi-trust__item:hover .vi-trust__icon {
        color: var(--gold, #C5A15B);
        transform: translateY(-3px);
    }
}

/* Tablet */

@media (max-width: 1023px) {
    .vi-trust {
        padding: 12px 20px 18px;
    }

    .vi-trust__grid {
        grid-template-columns: repeat(2, minmax(0, 1fr));
    }

    .vi-trust__item {
        min-height: 105px;
    }

    .vi-trust__item:nth-child(2) {
        border-right: none;
    }

    .vi-trust__item:nth-child(-n+2) {
        border-bottom: 1px solid var(
            --border,
            rgb(197 161 91 / 30%)
        );
    }
}

/* Mobile */

@media (max-width: 600px) {
    .vi-trust {
        padding: 10px 14px 16px;
    }

    .vi-trust__panel {
        border-radius: 9px;
    }

    .vi-trust__item {
        min-height: 96px;
        padding: 14px 7px;
    }

    .vi-trust__icon {
        width: 29px;
        height: 29px;
        margin-bottom: 6px;
    }

    .vi-trust__label {
        font-size: 15px;
        line-height: 1.3;
    }
}

/* Small Mobile */

@media (max-width: 360px) {
    .vi-trust {
        padding-inline: 10px;
    }

    .vi-trust__item {
        padding-inline: 5px;
    }

    .vi-trust__label {
        font-size: 13px;
    }
}

/* Reduced Motion */

@media (prefers-reduced-motion: reduce) {
    .vi-trust__item,
    .vi-trust__icon {
        transition: none;
    }
}
</style>
