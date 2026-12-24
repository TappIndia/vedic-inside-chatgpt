<?php

/**
 * VedicInsight — Astrology Services Section
 *
 * Independent homepage section.
 * All section-specific CSS is maintained below.
 * No external JavaScript dependencies.
 */

$servicesLocale = service('request')->getUri()->getSegment(1);

if (! in_array($servicesLocale, ['en', 'hi'], true)) {
    $servicesLocale = 'en';
}

$servicesAnalyticsEndpoint = site_url(
    $servicesLocale . '/analytics/event'
);

$services = [

    [
        'service_id' => 'birth_chart',
        'name' => lang('Website.services_birth_chart_title'),
        'description' => lang('Website.services_birth_chart_description'),
        'style' => 'birth',
        'icon' => '<svg viewBox="0 0 64 64" fill="none" aria-hidden="true"><rect x="9" y="9" width="46" height="46" rx="3" stroke="currentColor" stroke-width="1.7"/><path d="M9 9L55 55M55 9L9 55M32 9V55M9 32H55M20 20L44 44M44 20L20 44" stroke="currentColor" stroke-width="1.3"/><circle cx="32" cy="32" r="5" stroke="currentColor" stroke-width="1.6"/></svg>',
    ],

    [
        'service_id' => 'kundli_matching',
        'name' => lang('Website.services_kundli_matching_title'),
        'description' => lang('Website.services_kundli_matching_description'),
        'style' => 'matching',
        'icon' => '<svg viewBox="0 0 64 64" fill="none" aria-hidden="true"><circle cx="23" cy="34" r="14" stroke="currentColor" stroke-width="2.5"/><circle cx="41" cy="34" r="14" stroke="currentColor" stroke-width="2.5"/><path d="M32 15V9M28 12H36M32 48V55M28 52H36" stroke="currentColor" stroke-width="1.8" stroke-linecap="round"/></svg>',
    ],

    [
        'service_id' => 'career_business',
        'name' => lang('Website.services_career_business_title'),
        'description' => lang('Website.services_career_business_description'),
        'style' => 'career',
        'icon' => '<svg viewBox="0 0 64 64" fill="none" aria-hidden="true"><rect x="9" y="21" width="46" height="32" rx="4" stroke="currentColor" stroke-width="2"/><path d="M23 21V15C23 12.8 24.8 11 27 11H37C39.2 11 41 12.8 41 15V21M9 34H55M27 34V39H37V34" stroke="currentColor" stroke-width="2" stroke-linecap="round"/><path d="M19 47H45" stroke="currentColor" stroke-width="1.5"/></svg>',
    ],

    [
        'service_id' => 'relationship',
        'name' => lang('Website.services_relationship_title'),
        'description' => lang('Website.services_relationship_description'),
        'style' => 'relationship',
        'icon' => '<svg viewBox="0 0 64 64" fill="none" aria-hidden="true"><path d="M32 52S9 38 9 23C9 11 25 7 32 20C39 7 55 11 55 23C55 38 32 52 32 52Z" stroke="currentColor" stroke-width="2.5" stroke-linejoin="round"/><path d="M17 32H25L30 24L36 39L41 31H48" stroke="currentColor" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round"/></svg>',
    ],

    [
        'service_id' => 'financial_astrology',
        'name' => lang('Website.services_financial_title'),
        'description' => lang('Website.services_financial_description'),
        'style' => 'finance',
        'icon' => '<svg viewBox="0 0 64 64" fill="none" aria-hidden="true"><ellipse cx="32" cy="17" rx="18" ry="7" stroke="currentColor" stroke-width="2"/><path d="M14 17V26C14 30 22 33 32 33C42 33 50 30 50 26V17M14 26V36C14 40 22 43 32 43M50 26V32" stroke="currentColor" stroke-width="2"/><path d="M14 36V46C14 50 22 53 32 53M50 32V42C50 46 42 49 32 49" stroke="currentColor" stroke-width="2"/><path d="M32 25V43M27 29H36M27 39H36" stroke="currentColor" stroke-width="1.5" stroke-linecap="round"/></svg>',
    ],

    [
        'service_id' => 'horoscope',
        'name' => lang('Website.services_horoscope_title'),
        'description' => lang('Website.services_horoscope_description'),
        'style' => 'horoscope',
        'icon' => '<svg viewBox="0 0 64 64" fill="none" aria-hidden="true"><circle cx="32" cy="32" r="23" stroke="currentColor" stroke-width="1.8"/><circle cx="32" cy="32" r="15" stroke="currentColor" stroke-width="1.5"/><path d="M32 9V55M9 32H55M16 16L48 48M48 16L16 48" stroke="currentColor" stroke-width="1.3"/><circle cx="32" cy="32" r="4" fill="currentColor"/><path d="M32 3V7M32 57V61M3 32H7M57 32H61" stroke="currentColor" stroke-width="2"/></svg>',
    ],

    [
        'service_id' => 'partner_insights',
        'name' => lang('Website.services_partner_insights_title'),
        'description' => lang('Website.services_partner_insights_description'),
        'style' => 'partner',
        'icon' => '<svg viewBox="0 0 64 64" fill="none" aria-hidden="true"><circle cx="32" cy="22" r="10" stroke="currentColor" stroke-width="2"/><path d="M13 52C14 41 21 35 32 35C43 35 50 41 51 52" stroke="currentColor" stroke-width="2" stroke-linecap="round"/><path d="M47 9L49 14L54 16L49 18L47 23L45 18L40 16L45 14L47 9Z" stroke="currentColor" stroke-width="1.5" stroke-linejoin="round"/></svg>',
    ],

    [
        'service_id' => 'rival_insights',
        'name' => lang('Website.services_rival_insights_title'),
        'description' => lang('Website.services_rival_insights_description'),
        'style' => 'rival',
        'icon' => '<svg viewBox="0 0 64 64" fill="none" aria-hidden="true"><path d="M32 7L52 15V29C52 42 44 51 32 57C20 51 12 42 12 29V15L32 7Z" stroke="currentColor" stroke-width="2"/><path d="M32 19V43M20 31H44" stroke="currentColor" stroke-width="2" stroke-linecap="round"/><circle cx="32" cy="31" r="7" stroke="currentColor" stroke-width="1.5"/></svg>',
    ],

    [
        'service_id' => 'shatru_shanti',
        'name' => lang('Website.services_shatru_shanti_title'),
        'description' => lang('Website.services_shatru_shanti_description'),
        'style' => 'raksha',
        'icon' => '<svg viewBox="0 0 64 64" fill="none" aria-hidden="true"><path d="M32 7L51 15V30C51 42 43 51 32 57C21 51 13 42 13 30V15L32 7Z" stroke="currentColor" stroke-width="2"/><path d="M32 18L35 27L44 30L35 33L32 42L29 33L20 30L29 27L32 18Z" stroke="currentColor" stroke-width="1.7" stroke-linejoin="round"/><circle cx="32" cy="30" r="3" fill="currentColor"/></svg>',
    ],

];

?>

<section
    id="services"
    class="vi-services relative isolate overflow-hidden"
    aria-labelledby="vi-services-title"
    data-analytics-endpoint="<?= esc($servicesAnalyticsEndpoint, 'attr') ?>"
>

    <!-- Decorative section background -->
    <div class="vi-services__background" aria-hidden="true"></div>

    <div class="vi-services__container">

        <!-- Section heading -->
        <header class="vi-services__header">

            <span class="vi-services__eyebrow">
                <span></span>
                <?= esc(lang('Website.services_eyebrow')) ?>
                <span></span>
            </span>

            <h2 id="vi-services-title" class="vi-services__title">
                <?= esc(lang('Website.services_heading')) ?>
                <span><?= esc(lang('Website.services_heading_highlight')) ?></span>
            </h2>

            <p class="vi-services__intro">
                <?= esc(lang('Website.services_intro')) ?>
            </p>

            <div class="vi-services__separator" aria-hidden="true">
                <span></span>
                <svg viewBox="0 0 32 32" fill="none">
                    <path d="M16 2L19 13L30 16L19 19L16 30L13 19L2 16L13 13L16 2Z"
                          stroke="currentColor" stroke-width="1.3"/>
                    <circle cx="16" cy="16" r="3" fill="currentColor"/>
                </svg>
                <span></span>
            </div>

        </header>


        <!-- Nine astrology services -->
        <div class="vi-services__grid">

            <?php foreach ($services as $index => $service): ?>

                <article
                    class="vi-services__card vi-services__card--<?= esc($service['style']) ?>"
                >

                    <!-- Decorative mandala -->
                    <div class="vi-services__mandala" aria-hidden="true"></div>

                    <!-- Card ornamental corner -->
                    <div class="vi-services__corner vi-services__corner--top"
                         aria-hidden="true"></div>

                    <div class="vi-services__corner vi-services__corner--bottom"
                         aria-hidden="true"></div>

                    <!-- Card content -->
                    <div class="vi-services__content">

                        <span class="vi-services__number" aria-hidden="true">
                            <?= esc(str_pad((string) ($index + 1), 2, '0', STR_PAD_LEFT)) ?>
                        </span>

                        <div class="vi-services__icon">
                            <?= $service['icon'] ?>
                        </div>

                        <h3 class="vi-services__card-title">
                            <?= esc($service['name']) ?>
                        </h3>

                        <p class="vi-services__description">
                            <?= esc($service['description']) ?>
                        </p>

                        <a
                            href="#vi-consultation-modal"
                            class="vi-services__cta"
                            data-consultation-open
                            data-service-id="<?= esc($service['service_id'], 'attr') ?>"
                            aria-label="<?= esc(lang('Website.services_cta_aria', [$service['name']])) ?>"
                        >
                            <span><?= esc(lang('Website.services_cta')) ?></span>

                            <svg viewBox="0 0 24 24" fill="none"
                                 aria-hidden="true">
                                <path d="M5 12H19M13 6L19 12L13 18"
                                      stroke="currentColor"
                                      stroke-width="1.7"
                                      stroke-linecap="round"
                                      stroke-linejoin="round"/>
                            </svg>
                        </a>

                    </div>

                </article>

            <?php endforeach; ?>

        </div>

    </div>

</section>


<style>

/* =========================================================
   VEDICINSIGHT — SERVICES SECTION
   All styles are locally scoped.
========================================================= */

.vi-services {
    --vi-services-gold: var(--vi-accent, #C5A15B);
    --vi-services-highlight: var(--vi-accent-highlight, #E5CC91);
    --vi-services-text: var(--vi-text-primary, #F7F3EA);
    --vi-services-muted: var(--vi-text-secondary, #B9B2A5);

    position: relative;
    isolation: isolate;
    padding: 100px 24px 110px;
    color: var(--vi-services-text);
    background:
        radial-gradient(
            ellipse at 50% 105%,
            rgba(197, 161, 91, 0.15),
            transparent 45%
        ),
        linear-gradient(
            135deg,
            #080F1D 0%,
            #101E34 50%,
            #080F1D 100%
        );
}

.vi-services__background {
    position: absolute;
    inset: 0;
    z-index: -1;
    pointer-events: none;
    opacity: 0.3;

    background-image:
        radial-gradient(circle at 15% 20%, rgba(229, 204, 145, 0.12) 1px, transparent 1.5px),
        radial-gradient(circle at 85% 75%, rgba(229, 204, 145, 0.10) 1px, transparent 1.5px);

    background-size: 85px 85px, 110px 110px;
}

.vi-services__container {
    width: 100%;
    max-width: 1240px;
    margin: 0 auto;
}


/* ================= SECTION HEADING ================= */

.vi-services__header {
    max-width: 790px;
    margin: 0 auto 58px;
    text-align: center;
}

.vi-services__eyebrow {
    display: inline-flex;
    align-items: center;
    justify-content: center;
    gap: 15px;
    margin-bottom: 18px;

    color: var(--vi-services-highlight);

    font-family: var(--vi-font-body, Inter, sans-serif);
    font-size: 11px;
    font-weight: 600;
    letter-spacing: 3px;
}

.vi-services__eyebrow span {
    display: block;
    width: 35px;
    height: 1px;
    background: var(--vi-services-gold);
}

.vi-services__title {
    margin: 0;

    color: #F7F3EA;

    font-family: var(--vi-font-heading, "Cormorant Garamond", serif);
    font-size: clamp(38px, 5vw, 58px);
    font-weight: 500;
    line-height: 1.12;
    letter-spacing: -0.6px;
}

.vi-services__title span {
    display: block;
    color: var(--vi-services-highlight);
}

.vi-services__intro {
    max-width: 650px;
    margin: 20px auto 0;

    color: var(--vi-services-muted);

    font-family: var(--vi-font-body, Inter, sans-serif);
    font-size: 14px;
    line-height: 1.9;
}

.vi-services__separator {
    display: flex;
    align-items: center;
    justify-content: center;
    gap: 12px;
    margin-top: 27px;

    color: var(--vi-services-gold);
}

.vi-services__separator span {
    width: 62px;
    height: 1px;
    background: linear-gradient(
        90deg,
        transparent,
        var(--vi-services-gold)
    );
}

.vi-services__separator span:last-child {
    transform: rotate(180deg);
}

.vi-services__separator svg {
    width: 25px;
    height: 25px;
}


/* ================= SERVICE GRID ================= */

.vi-services__grid {
    display: grid;
    grid-template-columns: repeat(3, minmax(0, 1fr));
    gap: 26px;
}


/* ================= BASE CARD ================= */

.vi-services__card {
    --card-bg: #111F35;
    --card-accent: #E5CC91;
    --card-border: rgba(197, 161, 91, 0.55);
    --card-glow: rgba(197, 161, 91, 0.13);

    position: relative;
    isolation: isolate;
    display: flex;
    min-width: 0;
    min-height: 345px;
    overflow: hidden;

    border: 1px solid var(--card-border);
    border-radius: 15px;

    background:
        linear-gradient(
            145deg,
            rgba(255, 255, 255, 0.035),
            transparent 55%
        ),
        var(--card-bg);

    box-shadow:
        0 12px 32px rgba(0, 0, 0, 0.20),
        inset 0 1px 0 rgba(255, 255, 255, 0.045);

    transition:
        transform 0.35s ease,
        border-color 0.35s ease,
        box-shadow 0.35s ease;
}

.vi-services__card:hover {
    transform: translateY(-7px);

    border-color: var(--card-accent);

    box-shadow:
        0 18px 40px rgba(0, 0, 0, 0.32),
        0 0 28px var(--card-glow);
}


/* ================= INDIVIDUAL CARD PALETTES ================= */

.vi-services__card--birth {
    --card-bg: #101F38;
    --card-accent: #E7CC8C;
    --card-border: rgba(205, 170, 99, 0.60);
}

.vi-services__card--matching {
    --card-bg: #122B4B;
    --card-accent: #E5D0A0;
    --card-border: rgba(160, 185, 220, 0.38);
}

.vi-services__card--career {
    --card-bg: #171E3D;
    --card-accent: #DCC28A;
    --card-border: rgba(166, 154, 213, 0.40);
}

.vi-services__card--relationship {
    --card-bg: #39182F;
    --card-accent: #F0C2B4;
    --card-border: rgba(225, 139, 169, 0.55);
    --card-glow: rgba(190, 90, 139, 0.20);
}

.vi-services__card--finance {
    --card-bg: #10332F;
    --card-accent: #DCC58A;
    --card-border: rgba(124, 178, 145, 0.45);
}

.vi-services__card--horoscope {
    --card-bg: #211B43;
    --card-accent: #D8C2FF;
    --card-border: rgba(171, 145, 219, 0.48);
    --card-glow: rgba(138, 104, 215, 0.18);
}

.vi-services__card--partner {
    --card-bg: #321B3B;
    --card-accent: #E5BFE9;
    --card-border: rgba(190, 143, 204, 0.48);
    --card-glow: rgba(163, 104, 189, 0.17);
}

.vi-services__card--rival {
    --card-bg: #252333;
    --card-accent: #DFC18B;
    --card-border: rgba(191, 156, 112, 0.50);
}

.vi-services__card--raksha {
    --card-bg: #301C25;
    --card-accent: #E9C58B;
    --card-border: rgba(210, 165, 111, 0.55);
}


/* ================= MANDALA DECORATION ================= */

.vi-services__mandala {
    position: absolute;
    z-index: -1;

    right: -53px;
    bottom: -70px;

    width: 225px;
    height: 225px;

    border: 1px solid rgba(229, 204, 145, 0.15);
    border-radius: 50%;

    opacity: 0.65;
    pointer-events: none;

    background:
        repeating-conic-gradient(
            from 0deg,
            transparent 0deg 9deg,
            rgba(229, 204, 145, 0.15) 9.5deg 10deg,
            transparent 10.5deg 20deg
        );

    -webkit-mask-image: radial-gradient(
        circle,
        transparent 0%,
        #000 34%,
        #000 65%,
        transparent 72%
    );

    mask-image: radial-gradient(
        circle,
        transparent 0%,
        #000 34%,
        #000 65%,
        transparent 72%
    );
}

.vi-services__mandala::before,
.vi-services__mandala::after {
    position: absolute;
    inset: 18%;
    content: "";
    border: 1px solid rgba(229, 204, 145, 0.28);
    border-radius: 50%;
}

.vi-services__mandala::after {
    inset: 34%;
    transform: rotate(45deg);
    border-color: rgba(229, 204, 145, 0.38);
}


/* ================= ORNAMENTAL CORNERS ================= */

.vi-services__corner {
    position: absolute;
    width: 22px;
    height: 22px;
    pointer-events: none;
    opacity: 0.75;
}

.vi-services__corner--top {
    top: 10px;
    left: 10px;
    border-top: 1px solid var(--card-accent);
    border-left: 1px solid var(--card-accent);
}

.vi-services__corner--bottom {
    right: 10px;
    bottom: 10px;
    border-right: 1px solid var(--card-accent);
    border-bottom: 1px solid var(--card-accent);
}


/* ================= CARD CONTENT ================= */

.vi-services__content {
    position: relative;
    z-index: 1;

    display: flex;
    flex-direction: column;
    align-items: center;

    width: 100%;
    padding: 35px 26px 27px;

    text-align: center;
}

.vi-services__number {
    position: absolute;
    top: 15px;
    right: 18px;

    color: var(--card-accent);
    opacity: 0.65;

    font-family: var(--vi-font-body, Inter, sans-serif);
    font-size: 10px;
    font-weight: 600;
    letter-spacing: 2px;
}

.vi-services__icon {
    display: flex;
    align-items: center;
    justify-content: center;

    width: 70px;
    height: 70px;
    flex: 0 0 70px;

    margin-bottom: 20px;

    color: var(--card-accent);

    border: 1px solid rgba(229, 204, 145, 0.45);
    border-radius: 50%;

    background:
        radial-gradient(
            circle,
            rgba(229, 204, 145, 0.12),
            rgba(229, 204, 145, 0.025)
        );

    box-shadow:
        0 0 22px var(--card-glow),
        inset 0 0 15px rgba(229, 204, 145, 0.06);

    transition: transform 0.35s ease;
}

.vi-services__icon svg {
    width: 38px;
    height: 38px;
}

.vi-services__card:hover .vi-services__icon {
    transform: scale(1.08);
}

.vi-services__card-title {
    max-width: 290px;
    min-height: 52px;

    display: flex;
    align-items: center;
    justify-content: center;

    margin: 0 0 11px;

    color: var(--card-accent);

    font-family: var(--vi-font-heading, "Cormorant Garamond", serif);
    font-size: 25px;
    font-weight: 600;
    line-height: 1.12;
}

.vi-services__description {
    max-width: 300px;
    margin: 0;

    color: rgba(247, 243, 234, 0.77);

    font-family: var(--vi-font-body, Inter, sans-serif);
    font-size: 12px;
    line-height: 1.8;
}


/* ================= CTA ================= */

.vi-services__cta {
    display: inline-flex;
    align-items: center;
    justify-content: center;
    gap: 10px;

    min-width: 165px;
    min-height: 40px;

    margin-top: auto;
    padding: 10px 18px 0;

    color: #151B26;
    background: linear-gradient(
        135deg,
        #E5CC91,
        #C5A15B
    );

    border: 1px solid rgba(255, 236, 188, 0.45);
    border-radius: 5px;

    text-decoration: none;

    font-family: var(--vi-font-body, Inter, sans-serif);
    font-size: 10px;
    font-weight: 700;
    letter-spacing: 0.8px;
    text-transform: uppercase;

    transition:
        background 0.3s ease,
        box-shadow 0.3s ease,
        transform 0.3s ease;
}

.vi-services__cta svg {
    width: 15px;
    height: 15px;
    transition: transform 0.3s ease;
}

.vi-services__cta:hover {
    background: linear-gradient(
        135deg,
        #F3DDA8,
        #D6B66E
    );

    box-shadow: 0 5px 18px rgba(197, 161, 91, 0.25);
}

.vi-services__cta:hover svg {
    transform: translateX(4px);
}

.vi-services__cta:focus-visible {
    outline: 2px solid #F7F3EA;
    outline-offset: 4px;
}


/* ================= TABLET ================= */

@media (max-width: 1023px) {

    .vi-services {
        padding: 80px 24px 90px;
    }

    .vi-services__grid {
        grid-template-columns: repeat(2, minmax(0, 1fr));
        gap: 22px;
    }

    .vi-services__card {
        min-height: 340px;
    }

}


/* ================= MOBILE ================= */

@media (max-width: 639px) {

    .vi-services {
        padding: 68px 18px 75px;
    }

    .vi-services__header {
        margin-bottom: 38px;
    }

    .vi-services__eyebrow {
        gap: 9px;
        font-size: 9px;
        letter-spacing: 2px;
    }

    .vi-services__eyebrow span {
        width: 22px;
    }

    .vi-services__title {
        font-size: clamp(34px, 9vw, 43px);
    }

    .vi-services__intro {
        margin-top: 16px;
        font-size: 12px;
        line-height: 1.8;
    }

    .vi-services__grid {
        grid-template-columns: minmax(0, 1fr);
        gap: 19px;
    }

    .vi-services__card {
        min-height: 320px;
    }

    .vi-services__content {
        padding: 33px 24px 25px;
    }

    .vi-services__card-title {
        font-size: 25px;
    }

}


/* ================= ACCESSIBILITY ================= */

@media (prefers-reduced-motion: reduce) {

    .vi-services__card,
    .vi-services__icon,
    .vi-services__cta,
    .vi-services__cta svg {
        transition: none !important;
    }

    .vi-services__card:hover {
        transform: none;
    }

}

</style>


<script>
(() => {
    'use strict';

    const section = document.getElementById('services');

    if (
        !section ||
        section.dataset.analyticsInitialized === 'true'
    ) {
        return;
    }

    section.dataset.analyticsInitialized = 'true';

    const endpoint = section.dataset.analyticsEndpoint;

    const getCsrfInput = () => {
        return document.querySelector(
            '#vi-consultation-form input[type="hidden"][name^="csrf_"]'
        );
    };

    document.addEventListener('click', async (event) => {
        if (!(event.target instanceof Element)) {
            return;
        }

        const button = event.target.closest(
            '#services [data-consultation-open][data-service-id]'
        );

        if (!button) {
            return;
        }

        const serviceId = button.dataset.serviceId;
        const csrfInput = getCsrfInput();

        if (!endpoint || !serviceId || !csrfInput) {
            return;
        }

        const payload = new FormData();

        payload.append('service_id', serviceId);
        payload.append('language', window.location.pathname.split('/')[1] || 'en');
        payload.append('page', window.location.pathname);
        payload.append('button', 'explore_service');
        payload.append(csrfInput.name, csrfInput.value);

        try {
            const response = await fetch(endpoint, {
                method: 'POST',
                body: payload,
                headers: {
                    'Accept': 'application/json',
                    'X-Requested-With': 'XMLHttpRequest'
                },
                credentials: 'same-origin'
            });

            const result = await response.json();

            if (result.csrfHash) {
                csrfInput.value = result.csrfHash;
            }

            if (!response.ok || result.status !== 'success') {
                console.warn(
                    'Service click analytics could not be recorded.'
                );
            }

        } catch (error) {
            // Analytics failure must never prevent the consultation popup.
            console.warn('Service click tracking failed:', error);
        }

    }, true);

})();
</script>
