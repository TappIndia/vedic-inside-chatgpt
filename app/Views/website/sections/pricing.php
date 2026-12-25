<?php

/**
 * VedicInsight — Pricing Section
 *
 * Section: Homepage Pricing
 * File: app/Views/website/sections/pricing.php
 *
 * Package names and prices are approved through Prompt 09.
 *
 * IMPORTANT:
 * Package inclusions are pending business approval.
 * Do not publish invented package benefits.
 */

// Pricing analytics endpoint.
$pricingLocale = service('request')->getUri()->getSegment(1);

if (! in_array($pricingLocale, ['en', 'hi'], true)) {
    $pricingLocale = 'en';
}

$pricingAnalyticsEndpoint = site_url(
    $pricingLocale . '/analytics/event'
);

// Editable package configuration.
$pricingPlans = [
    [
        'name' => lang('Website.pricing_plan_1_name'),
        'price' => '499',
        'plan_id' => 'kundali_essentials',
        'analytics_price' => '499',
        'button_id' => 'pricing_plan_1_cta',
        'position' => lang('Website.pricing_plan_1_position'),
        'featured' => false,
        'icon' => 'lotus',
        'features' => [],
    ],
    [
        'name' => lang('Website.pricing_plan_2_name'),
        'price' => '999',
        'plan_id' => 'complete_life_analysis',
        'analytics_price' => '999',
        'button_id' => 'pricing_plan_2_cta',
        'position' => lang('Website.pricing_plan_2_position'),
        'featured' => true,
        'icon' => 'mandala',
        'features' => [],
    ],
    [
        'name' => lang('Website.pricing_plan_3_name'),
        'price' => '1,499',
        'plan_id' => 'premium_personal_guidance',
        'analytics_price' => '1499',
        'button_id' => 'pricing_plan_3_cta',
        'position' => lang('Website.pricing_plan_3_position'),
        'featured' => false,
        'icon' => 'crown',
        'features' => [],
    ],
];

?>

<section
    id="pricing"
    class="vi-pricing"
    aria-labelledby="vi-pricing-title"
    data-analytics-endpoint="<?= esc($pricingAnalyticsEndpoint, 'attr') ?>"
>

    <div class="vi-pricing__ornament vi-pricing__ornament--left" aria-hidden="true"></div>
    <div class="vi-pricing__ornament vi-pricing__ornament--right" aria-hidden="true"></div>

    <div class="vi-pricing__container">

        <!-- Section Heading -->
        <header class="vi-pricing__header">

            <span class="vi-pricing__eyebrow">
                <span class="vi-pricing__eyebrow-line"></span>
                <?= esc(lang('Website.pricing_eyebrow')) ?>
                <span class="vi-pricing__eyebrow-line"></span>
            </span>

            <h2 id="vi-pricing-title" class="vi-pricing__title">
                <?= esc(lang('Website.pricing_title_first')) ?>
                <span><?= esc(lang('Website.pricing_title_highlight')) ?></span>
            </h2>

            <div class="vi-pricing__divider" aria-hidden="true">
                <span></span>
                <span class="vi-pricing__divider-symbol">✧</span>
                <span></span>
            </div>

            <p class="vi-pricing__description">
                <?= esc(lang('Website.pricing_description')) ?>
            </p>

        </header>

        <!-- Pricing Cards -->
        <div class="vi-pricing__grid">

            <?php foreach ($pricingPlans as $index => $plan): ?>

                <article
                    class="vi-pricing__card
                    <?= $plan['featured'] ? 'vi-pricing__card--featured' : '' ?>
                    vi-pricing__card--<?= esc($plan['icon']) ?>"
                    aria-labelledby="vi-pricing-plan-<?= $index ?>"
                >

                    <?php if ($plan['featured']): ?>
                        <div class="vi-pricing__popular">
                            <span>✦</span>
                            <?= esc(lang('Website.pricing_popular')) ?>
                            <span>✦</span>
                        </div>
                    <?php endif; ?>

                    <div class="vi-pricing__card-inner">

                        <!-- Decorative Icon -->
                        <div class="vi-pricing__icon" aria-hidden="true">

                            <?php if ($plan['icon'] === 'lotus'): ?>

                                <svg viewBox="0 0 64 64" fill="none">
                                    <path d="M32 8C21 20 22 31 32 39C42 31 43 20 32 8Z"/>
                                    <path d="M29 39C15 34 11 25 14 16C25 22 30 29 32 39"/>
                                    <path d="M35 39C49 34 53 25 50 16C39 22 34 29 32 39"/>
                                    <path d="M32 39C20 39 13 44 9 52H55C51 44 44 39 32 39Z"/>
                                    <path d="M32 39V52"/>
                                </svg>

                            <?php elseif ($plan['icon'] === 'mandala'): ?>

                                <svg viewBox="0 0 64 64" fill="none">
                                    <circle cx="32" cy="32" r="23"/>
                                    <circle cx="32" cy="32" r="16"/>
                                    <circle cx="32" cy="32" r="8"/>
                                    <path d="M32 3V61M3 32H61M11.5 11.5L52.5 52.5M52.5 11.5L11.5 52.5"/>
                                    <path d="M32 12C39 20 39 25 32 32C25 25 25 20 32 12Z"/>
                                    <path d="M32 52C25 44 25 39 32 32C39 39 39 44 32 52Z"/>
                                </svg>

                            <?php else: ?>

                                <svg viewBox="0 0 64 64" fill="none">
                                    <path d="M8 23L21 34L32 9L43 34L56 23L50 51H14L8 23Z"/>
                                    <path d="M14 56H50"/>
                                    <circle cx="8" cy="18" r="3"/>
                                    <circle cx="32" cy="5" r="3"/>
                                    <circle cx="56" cy="18" r="3"/>
                                </svg>

                            <?php endif; ?>

                        </div>

                        <!-- Package Information -->
                        <span class="vi-pricing__position">
                            <?= esc($plan['position']) ?>
                        </span>

                        <h3
                            class="vi-pricing__plan-name"
                            id="vi-pricing-plan-<?= $index ?>"
                        >
                            <?= esc($plan['name']) ?>
                        </h3>

                        <div class="vi-pricing__price">

                            <span class="vi-pricing__currency">₹</span>

                            <span class="vi-pricing__amount">
                                <?= esc($plan['price']) ?>
                            </span>

                        </div>

                        <span class="vi-pricing__price-caption">
                            <?= esc(lang('Website.pricing_price_caption')) ?>
                        </span>

                        <div class="vi-pricing__card-divider"></div>

                        <!-- Editable Feature List -->
                        <div class="vi-pricing__features">

                            <?php if (!empty($plan['features'])): ?>

                                <ul>
                                    <?php foreach ($plan['features'] as $feature): ?>
                                        <li>
                                            <span aria-hidden="true">✧</span>
                                            <?= esc($feature) ?>
                                        </li>
                                    <?php endforeach; ?>
                                </ul>

                            <?php else: ?>

                                <p class="vi-pricing__pending">
                                    <?= esc(lang('Website.pricing_features_pending')) ?>
                                </p>

                            <?php endif; ?>

                        </div>

                        <!-- CTA -->
                        <a
                            href="#vi-consultation-modal"
                            class="vi-pricing__button
                            <?= $plan['featured'] ? 'vi-pricing__button--featured' : '' ?>"
                            data-consultation-open
                            data-pricing-plan-id="<?= esc($plan['plan_id'], 'attr') ?>"
                            data-plan-price="<?= esc($plan['analytics_price'], 'attr') ?>"
                            data-button-id="<?= esc($plan['button_id'], 'attr') ?>"
                            aria-label="<?= esc(lang('Website.pricing_choose_plan_aria', [$plan['name']])) ?>"
                        >
                            <span><?= esc(lang('Website.pricing_choose_plan')) ?></span>
                            <span class="vi-pricing__button-arrow" aria-hidden="true">→</span>
                        </a>

                    </div>

                    <?php if ($plan['featured']): ?>
                        <div class="vi-pricing__featured-glow" aria-hidden="true"></div>
                    <?php endif; ?>

                </article>

            <?php endforeach; ?>

        </div>

        <!-- Supporting Note -->
        <p class="vi-pricing__footer-note">
            <span aria-hidden="true">✧</span>
            <?= esc(lang('Website.pricing_footer_note')) ?>
            <span aria-hidden="true">✧</span>
        </p>

    </div>

</section>


<style>

/* ==========================================
   VEDICINSIGHT — PRICING SECTION
========================================== */

.vi-pricing {
    --vi-price-gold: #C5A15B;
    --vi-price-champagne: #E5CC91;
    --vi-price-navy: #0B1220;
    --vi-price-blue: #14233B;
    --vi-price-ivory: #F7F3EA;
    --vi-price-muted: #B9B2A5;

    position: relative;
    isolation: isolate;
    overflow: hidden;
    padding: 105px 24px 95px;
    color: var(--vi-price-ivory);
    background:
        radial-gradient(ellipse at 50% 45%, rgba(35, 57, 91, .40), transparent 65%),
        linear-gradient(145deg, #080F1C, #101D32 55%, #080F1C);
}

.vi-pricing,
.vi-pricing * {
    box-sizing: border-box;
}

.vi-pricing__container {
    position: relative;
    z-index: 2;
    width: 100%;
    max-width: 1190px;
    margin: 0 auto;
}

/* Background Ornaments */

.vi-pricing__ornament {
    position: absolute;
    z-index: 0;
    top: 50%;
    width: 290px;
    height: 290px;
    border: 1px solid rgba(197, 161, 91, .12);
    border-radius: 50%;
    pointer-events: none;
    transform: translateY(-50%);
}

.vi-pricing__ornament::before,
.vi-pricing__ornament::after {
    position: absolute;
    content: "";
    border: 1px solid rgba(197, 161, 91, .08);
    border-radius: 50%;
    inset: 18px;
}

.vi-pricing__ornament::after {
    inset: 38px;
}

.vi-pricing__ornament--left {
    left: -175px;
}

.vi-pricing__ornament--right {
    right: -175px;
}

/* Header */

.vi-pricing__header {
    max-width: 760px;
    margin: 0 auto 64px;
    text-align: center;
}

.vi-pricing__eyebrow {
    display: inline-flex;
    align-items: center;
    justify-content: center;
    gap: 14px;
    margin-bottom: 18px;
    color: var(--vi-price-champagne);
    font-size: 11px;
    font-weight: 700;
    letter-spacing: .22em;
    text-transform: uppercase;
}

.vi-pricing__eyebrow-line {
    width: 32px;
    height: 1px;
    background: var(--vi-price-gold);
}

.vi-pricing__title {
    margin: 0;
    color: var(--vi-price-ivory);
    font-family: inherit;
    font-size: clamp(34px, 4.2vw, 52px);
    font-weight: 600;
    line-height: 1.2;
    letter-spacing: -.035em;
}

.vi-pricing__title span {
    color: var(--vi-price-champagne);
}

.vi-pricing__divider {
    display: flex;
    align-items: center;
    justify-content: center;
    gap: 13px;
    margin: 22px auto;
}

.vi-pricing__divider > span:not(.vi-pricing__divider-symbol) {
    width: 48px;
    height: 1px;
    background: rgba(197, 161, 91, .55);
}

.vi-pricing__divider-symbol {
    color: var(--vi-price-gold);
    font-size: 19px;
}

.vi-pricing__description {
    max-width: 620px;
    margin: 0 auto;
    color: var(--vi-price-muted);
    font-size: 15px;
    line-height: 1.8;
}

/* Pricing Grid */

.vi-pricing__grid {
    display: grid;
    grid-template-columns: repeat(3, minmax(0, 1fr));
    align-items: stretch;
    gap: 24px;
}

/* Pricing Card */

.vi-pricing__card {
    position: relative;
    display: flex;
    min-width: 0;
    border: 1px solid rgba(197, 161, 91, .22);
    border-radius: 12px;
    background: linear-gradient(
        155deg,
        rgba(22, 37, 60, .96),
        rgba(10, 19, 34, .98)
    );
    box-shadow: 0 18px 50px rgba(0, 0, 0, .18);
    transition:
        transform .35s ease,
        border-color .35s ease,
        box-shadow .35s ease;
}

.vi-pricing__card:hover {
    transform: translateY(-7px);
    border-color: rgba(229, 204, 145, .65);
    box-shadow: 0 25px 60px rgba(0, 0, 0, .30);
}

.vi-pricing__card--featured {
    border-color: rgba(229, 204, 145, .78);
    background:
        radial-gradient(circle at 50% 0%, rgba(197, 161, 91, .13), transparent 45%),
        linear-gradient(155deg, #1C2B43, #0B1729);
    box-shadow:
        0 20px 55px rgba(0, 0, 0, .25),
        0 0 35px rgba(197, 161, 91, .08);
}

.vi-pricing__card-inner {
    position: relative;
    z-index: 2;
    display: flex;
    flex: 1;
    flex-direction: column;
    align-items: center;
    width: 100%;
    padding: 38px 30px 32px;
    text-align: center;
}

/* Popular Label */

.vi-pricing__popular {
    position: absolute;
    z-index: 4;
    top: -14px;
    left: 50%;
    display: flex;
    align-items: center;
    gap: 9px;
    padding: 7px 18px;
    border: 1px solid rgba(229, 204, 145, .7);
    border-radius: 30px;
    color: #111B2B;
    background: linear-gradient(110deg, #C5A15B, #E5CC91);
    font-size: 10px;
    font-weight: 800;
    letter-spacing: .12em;
    white-space: nowrap;
    transform: translateX(-50%);
    box-shadow: 0 5px 18px rgba(197, 161, 91, .22);
}

/* Decorative Icon */

.vi-pricing__icon {
    display: flex;
    align-items: center;
    justify-content: center;
    width: 76px;
    height: 76px;
    margin-bottom: 24px;
    border: 1px solid rgba(197, 161, 91, .34);
    border-radius: 50%;
    color: var(--vi-price-champagne);
    background: rgba(197, 161, 91, .07);
}

.vi-pricing__icon svg {
    width: 43px;
    height: 43px;
    stroke: currentColor;
    stroke-width: 1.5;
    stroke-linecap: round;
    stroke-linejoin: round;
}

.vi-pricing__card--featured .vi-pricing__icon {
    border-color: rgba(229, 204, 145, .65);
    background: rgba(197, 161, 91, .13);
    box-shadow: 0 0 25px rgba(197, 161, 91, .12);
}

/* Package Details */

.vi-pricing__position {
    margin-bottom: 9px;
    color: var(--vi-price-champagne);
    font-size: 10px;
    font-weight: 700;
    letter-spacing: .18em;
    text-transform: uppercase;
}

.vi-pricing__plan-name {
    min-height: 58px;
    margin: 0 0 20px;
    color: var(--vi-price-ivory);
    font-size: 21px;
    font-weight: 600;
    line-height: 1.4;
}

.vi-pricing__price {
    display: flex;
    align-items: flex-start;
    justify-content: center;
    gap: 4px;
    color: var(--vi-price-champagne);
}

.vi-pricing__currency {
    padding-top: 9px;
    font-size: 19px;
    font-weight: 600;
}

.vi-pricing__amount {
    font-family: inherit;
    font-size: clamp(38px, 4vw, 48px);
    font-weight: 700;
    line-height: 1.1;
    letter-spacing: -.04em;
}

.vi-pricing__price-caption {
    margin-top: 9px;
    color: var(--vi-price-muted);
    font-size: 11px;
    letter-spacing: .06em;
}

.vi-pricing__card-divider {
    width: 100%;
    height: 1px;
    margin: 26px 0 22px;
    background: linear-gradient(
        90deg,
        transparent,
        rgba(197, 161, 91, .35),
        transparent
    );
}

/* Features */

.vi-pricing__features {
    display: flex;
    flex: 1;
    align-items: flex-start;
    justify-content: center;
    width: 100%;
    min-height: 75px;
    margin-bottom: 25px;
}

.vi-pricing__features ul {
    display: flex;
    flex-direction: column;
    gap: 13px;
    width: 100%;
    margin: 0;
    padding: 0;
    list-style: none;
    text-align: left;
}

.vi-pricing__features li {
    display: flex;
    align-items: flex-start;
    gap: 10px;
    color: var(--vi-price-muted);
    font-size: 13px;
    line-height: 1.65;
}

.vi-pricing__features li span {
    flex-shrink: 0;
    color: var(--vi-price-champagne);
}

.vi-pricing__pending {
    max-width: 230px;
    margin: 0;
    color: rgba(185, 178, 165, .72);
    font-size: 12px;
    line-height: 1.7;
    font-style: italic;
}

/* CTA */

.vi-pricing__button {
    display: inline-flex;
    align-items: center;
    justify-content: center;
    gap: 16px;
    width: 100%;
    min-height: 49px;
    padding: 12px 20px;
    border: 1px solid rgba(197, 161, 91, .65);
    border-radius: 5px;
    color: var(--vi-price-champagne);
    background: rgba(197, 161, 91, .06);
    font-size: 12px;
    font-weight: 700;
    letter-spacing: .09em;
    text-decoration: none;
    text-transform: uppercase;
    transition:
        color .25s ease,
        background .25s ease,
        border-color .25s ease,
        box-shadow .25s ease;
}

.vi-pricing__button:hover {
    border-color: var(--vi-price-champagne);
    color: #111B2B;
    background: var(--vi-price-champagne);
    box-shadow: 0 7px 22px rgba(197, 161, 91, .15);
}

.vi-pricing__button--featured {
    border-color: var(--vi-price-gold);
    color: #111B2B;
    background: linear-gradient(110deg, #C5A15B, #E5CC91);
}

.vi-pricing__button--featured:hover {
    border-color: #F1DDAA;
    background: linear-gradient(110deg, #D6B978, #F1DDAA);
}

.vi-pricing__button-arrow {
    font-size: 17px;
    line-height: 1;
    transition: transform .25s ease;
}

.vi-pricing__button:hover .vi-pricing__button-arrow {
    transform: translateX(4px);
}

/* Featured Glow */

.vi-pricing__featured-glow {
    position: absolute;
    z-index: 0;
    right: -30px;
    bottom: -30px;
    left: -30px;
    height: 100px;
    border-radius: 50%;
    background: rgba(197, 161, 91, .08);
    filter: blur(35px);
    pointer-events: none;
}

/* Footer Note */

.vi-pricing__footer-note {
    display: flex;
    align-items: center;
    justify-content: center;
    gap: 12px;
    margin: 48px 0 0;
    color: var(--vi-price-muted);
    font-size: 12px;
    line-height: 1.7;
    text-align: center;
}

.vi-pricing__footer-note span {
    color: var(--vi-price-gold);
}

/* Responsive */

@media (max-width: 900px) {

    .vi-pricing {
        padding: 85px 22px 80px;
    }

    .vi-pricing__grid {
        grid-template-columns: repeat(2, minmax(0, 1fr));
        gap: 22px;
    }

    .vi-pricing__card--featured {
        grid-column: 1 / -1;
        width: calc(50% - 11px);
        justify-self: center;
    }

}

@media (max-width: 600px) {

    .vi-pricing {
        padding: 70px 18px 65px;
    }

    .vi-pricing__header {
        margin-bottom: 48px;
    }

    .vi-pricing__eyebrow {
        gap: 9px;
        font-size: 9px;
        letter-spacing: .16em;
    }

    .vi-pricing__eyebrow-line {
        width: 22px;
    }

    .vi-pricing__description {
        font-size: 13px;
    }

    .vi-pricing__grid {
        grid-template-columns: 1fr;
        gap: 35px;
        max-width: 410px;
        margin: 0 auto;
    }

    .vi-pricing__card--featured {
        grid-column: auto;
        width: 100%;
    }

    .vi-pricing__card-inner {
        padding: 35px 25px 28px;
    }

    .vi-pricing__plan-name {
        min-height: auto;
    }

    .vi-pricing__footer-note {
        flex-wrap: wrap;
        gap: 8px;
        margin-top: 38px;
        font-size: 10px;
        line-height: 1.7;
    }

    .vi-pricing__ornament {
        width: 170px;
        height: 170px;
    }

}

/* Reduced Motion */

@media (prefers-reduced-motion: reduce) {

    .vi-pricing *,
    .vi-pricing *::before,
    .vi-pricing *::after {
        scroll-behavior: auto !important;
        transition-duration: .01ms !important;
        animation-duration: .01ms !important;
    }

}

</style>


<script>
(() => {
    'use strict';

    const section = document.getElementById('pricing');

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
            '#pricing [data-consultation-open][data-pricing-plan-id]'
        );

        if (!button) {
            return;
        }

        const planId = button.dataset.pricingPlanId;
        const planPrice = button.dataset.planPrice;
        const buttonId = button.dataset.buttonId;

        const csrfInput = getCsrfInput();

        if (
            !endpoint ||
            !planId ||
            !planPrice ||
            !buttonId ||
            !csrfInput
        ) {
            return;
        }

        const payload = new FormData();

        payload.append('plan_id', planId);
        payload.append('plan_price', planPrice);
        payload.append('button_id', buttonId);

        payload.append(
            'language',
            window.location.pathname.split('/')[1] || 'en'
        );

        payload.append('page', window.location.pathname);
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
                    'Pricing click analytics could not be recorded.'
                );
            }

        } catch (error) {
            // Analytics failure must never prevent the consultation popup.
            console.warn('Pricing click tracking failed:', error);
        }

    }, true);

})();
</script>
