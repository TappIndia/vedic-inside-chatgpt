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
 *
 * CTA destinations are temporary placeholders.
 */

// Editable package configuration.
$pricingPlans = [
    [
        'name' => lang('Website.pricing_plan_1_name'),
        'price' => '499',
        'position' => lang('Website.pricing_plan_1_position'),
        'featured' => false,
        'icon' => 'lotus',
        'features' => [],
    ],
    [
        'name' => lang('Website.pricing_plan_2_name'),
        'price' => '999',
        'position' => lang('Website.pricing_plan_2_position'),
        'featured' => true,
        'icon' => 'mandala',
        'features' => [],
    ],
    [
        'name' => lang('Website.pricing_plan_3_name'),
        'price' => '1,499',
        'position' => lang('Website.pricing_plan_3_position'),
        'featured' => false,
        'icon' => 'crown',
        'features' => [],
    ],
];

?>

<section id="pricing" class="vi-pricing" aria-labelledby="vi-pricing-title">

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
                            href="#"
                            class="vi-pricing__button
                            <?= $plan['featured'] ? 'vi-pricing__button--featured' : '' ?>"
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
    inset: 20px;
    border: 1px solid rgba(197, 161, 91, .10);
    border-radius: 50%;
}

.vi-pricing__ornament::after {
    inset: 48px;
    transform: rotate(45deg);
    border-radius: 25%;
}

.vi-pricing__ornament--left {
    left: -210px;
}

.vi-pricing__ornament--right {
    right: -210px;
}

/* Header */

.vi-pricing__header {
    max-width: 760px;
    margin: 0 auto 66px;
    text-align: center;
}

.vi-pricing__eyebrow {
    display: inline-flex;
    align-items: center;
    justify-content: center;
    gap: 15px;
    margin-bottom: 21px;
    color: var(--vi-price-champagne);
    font-family: Inter, sans-serif;
    font-size: 11px;
    font-weight: 600;
    letter-spacing: 4px;
}

.vi-pricing__eyebrow-line {
    width: 37px;
    height: 1px;
    background: linear-gradient(90deg, transparent, var(--vi-price-gold));
}

.vi-pricing__eyebrow-line:last-child {
    transform: rotate(180deg);
}

.vi-pricing__title {
    margin: 0;
    color: var(--vi-price-ivory);
    font-family: "Cormorant Garamond", serif;
    font-size: clamp(39px, 5vw, 57px);
    font-weight: 600;
    line-height: 1.12;
}

.vi-pricing__title span {
    display: block;
    color: var(--vi-price-champagne);
}

.vi-pricing__divider {
    display: flex;
    align-items: center;
    justify-content: center;
    gap: 12px;
    margin: 22px auto;
}

.vi-pricing__divider > span:not(.vi-pricing__divider-symbol) {
    width: 65px;
    height: 1px;
    background: linear-gradient(90deg, transparent, var(--vi-price-gold));
}

.vi-pricing__divider > span:last-child {
    transform: rotate(180deg);
}

.vi-pricing__divider-symbol {
    color: var(--vi-price-champagne);
    font-size: 19px;
}

.vi-pricing__description {
    max-width: 590px;
    margin: 0 auto;
    color: var(--vi-price-muted);
    font-family: Inter, sans-serif;
    font-size: 14px;
    line-height: 1.9;
}

/* Cards Grid */

.vi-pricing__grid {
    display: grid;
    grid-template-columns: repeat(3, minmax(0, 1fr));
    align-items: center;
    gap: 27px;
}

/* Individual Card */

.vi-pricing__card {
    position: relative;
    display: flex;
    min-width: 0;
    flex-direction: column;
    overflow: visible;
    padding: 2px;
    border: 1px solid rgba(197, 161, 91, .52);
    border-radius: 13px;
    background: linear-gradient(145deg, rgba(197, 161, 91, .13), rgba(11, 18, 32, .96) 42%);
    transition: border-color .35s ease, transform .35s ease, box-shadow .35s ease;
}

.vi-pricing__card:hover {
    transform: translateY(-7px);
    border-color: var(--vi-price-champagne);
    box-shadow: 0 15px 40px rgba(0, 0, 0, .25);
}

.vi-pricing__card-inner {
    position: relative;
    z-index: 2;
    display: flex;
    height: 100%;
    min-height: 440px;
    flex-direction: column;
    align-items: center;
    padding: 36px 25px 28px;
    border-radius: 11px;
    background: linear-gradient(155deg, #121C2D, #0B1422 75%);
    text-align: center;
}

/* Featured Card */

.vi-pricing__card--featured {
    z-index: 3;
    border: 1px solid var(--vi-price-champagne);
    background: linear-gradient(145deg, #E5CC91, #A97B36 50%, #E5CC91);
    box-shadow:
        0 0 0 1px rgba(229, 204, 145, .18),
        0 0 35px rgba(197, 161, 91, .19),
        0 24px 65px rgba(0, 0, 0, .25);
}

.vi-pricing__card--featured .vi-pricing__card-inner {
    min-height: 470px;
    padding-top: 45px;
    background:
        radial-gradient(ellipse at 50% 0%, rgba(65, 91, 137, .45), transparent 65%),
        linear-gradient(155deg, #192B49, #101C31);
}

.vi-pricing__card--featured:hover {
    box-shadow:
        0 0 40px rgba(197, 161, 91, .26),
        0 25px 70px rgba(0, 0, 0, .30);
}

/* Popular Label */

.vi-pricing__popular {
    position: absolute;
    z-index: 5;
    top: -15px;
    left: 50%;
    display: flex;
    align-items: center;
    gap: 9px;
    padding: 8px 19px;
    border: 1px solid #F0DCA7;
    border-radius: 30px;
    background: linear-gradient(120deg, #A77B3A, #E5CC91, #A77B3A);
    color: #1B1A16;
    font-family: Inter, sans-serif;
    font-size: 9px;
    font-weight: 800;
    letter-spacing: 1.2px;
    white-space: nowrap;
    transform: translateX(-50%);
    box-shadow: 0 5px 18px rgba(0, 0, 0, .25);
}

.vi-pricing__popular span {
    font-size: 11px;
}

/* Icons */

.vi-pricing__icon {
    display: grid;
    width: 59px;
    height: 59px;
    place-items: center;
    margin-bottom: 20px;
    color: var(--vi-price-champagne);
}

.vi-pricing__icon svg {
    width: 53px;
    height: 53px;
    overflow: visible;
    stroke: currentColor;
    stroke-width: 1.5;
    stroke-linecap: round;
    stroke-linejoin: round;
}

.vi-pricing__card--featured .vi-pricing__icon {
    color: #F0DDAA;
}

.vi-pricing__position {
    margin-bottom: 8px;
    color: var(--vi-price-gold);
    font-family: Inter, sans-serif;
    font-size: 10px;
    font-weight: 600;
    letter-spacing: 2px;
    text-transform: uppercase;
}

.vi-pricing__plan-name {
    min-height: 57px;
    display: flex;
    align-items: center;
    justify-content: center;
    margin: 0;
    color: var(--vi-price-ivory);
    font-family: "Cormorant Garamond", serif;
    font-size: clamp(22px, 2vw, 27px);
    font-weight: 600;
    line-height: 1.2;
}

.vi-pricing__card--featured .vi-pricing__plan-name {
    color: #F7E9C6;
}

/* Price */

.vi-pricing__price {
    display: flex;
    align-items: baseline;
    justify-content: center;
    gap: 3px;
    margin-top: 20px;
    color: var(--vi-price-champagne);
    font-family: "Cormorant Garamond", serif;
}

.vi-pricing__currency {
    font-size: 29px;
    font-weight: 500;
}

.vi-pricing__amount {
    font-size: clamp(45px, 4vw, 55px);
    font-weight: 600;
    letter-spacing: -1px;
    line-height: 1;
}

.vi-pricing__price-caption {
    margin-top: 9px;
    color: var(--vi-price-muted);
    font-family: Inter, sans-serif;
    font-size: 11px;
    letter-spacing: .5px;
}

/* Divider */

.vi-pricing__card-divider {
    width: 70%;
    height: 1px;
    margin: 25px auto 18px;
    background: linear-gradient(90deg, transparent, rgba(197, 161, 91, .65), transparent);
}

/* Feature Placeholder */

.vi-pricing__features {
    width: 100%;
    min-height: 67px;
    margin-bottom: 20px;
}

.vi-pricing__features ul {
    display: flex;
    flex-direction: column;
    gap: 12px;
    margin: 0;
    padding: 0;
    list-style: none;
    text-align: left;
}

.vi-pricing__features li {
    display: flex;
    gap: 10px;
    align-items: flex-start;
    color: var(--vi-price-muted);
    font-family: Inter, sans-serif;
    font-size: 12px;
    line-height: 1.6;
}

.vi-pricing__features li span {
    color: var(--vi-price-champagne);
}

.vi-pricing__pending {
    max-width: 225px;
    margin: 0 auto;
    color: #B9B2A5;
    font-family: Inter, sans-serif;
    font-size: 11px;
    line-height: 1.7;
    text-align: center;
}

/* CTA */

.vi-pricing__button {
    position: relative;
    display: flex;
    width: 100%;
    min-height: 47px;
    align-items: center;
    justify-content: center;
    gap: 12px;
    margin-top: auto;
    padding: 12px 16px;
    border: 1px solid var(--vi-price-gold);
    border-radius: 50px;
    background: transparent;
    color: var(--vi-price-champagne);
    font-family: Inter, sans-serif;
    font-size: 12px;
    font-weight: 600;
    letter-spacing: .4px;
    text-decoration: none;
    transition: background .3s ease, color .3s ease, box-shadow .3s ease;
}

.vi-pricing__button:hover {
    background: linear-gradient(110deg, #B58B4C, #E5CC91);
    color: #151B26;
    box-shadow: 0 5px 20px rgba(197, 161, 91, .2);
}

.vi-pricing__button:focus-visible {
    outline: 2px solid var(--vi-price-champagne);
    outline-offset: 4px;
}

.vi-pricing__button-arrow {
    font-size: 16px;
    transition: transform .3s ease;
}

.vi-pricing__button:hover .vi-pricing__button-arrow {
    transform: translateX(4px);
}

.vi-pricing__button--featured {
    border-color: var(--vi-price-champagne);
    background: linear-gradient(110deg, #B58B4C, #E5CC91);
    color: #151B26;
    box-shadow: 0 4px 18px rgba(197, 161, 91, .15);
}

.vi-pricing__button--featured:hover {
    background: linear-gradient(110deg, #E5CC91, #F7E7BD);
    color: #111827;
}

/* Footer Note */

.vi-pricing__footer-note {
    display: flex;
    align-items: center;
    justify-content: center;
    gap: 12px;
    margin: 47px 0 0;
    color: var(--vi-price-muted);
    font-family: Inter, sans-serif;
    font-size: 11px;
    letter-spacing: .7px;
    text-align: center;
}

.vi-pricing__footer-note span {
    color: var(--vi-price-gold);
}

/* Tablet */

@media (max-width: 900px) {

    .vi-pricing {
        padding: 85px 22px;
    }

    .vi-pricing__grid {
        grid-template-columns: repeat(2, minmax(0, 1fr));
        gap: 24px;
        align-items: stretch;
    }

    .vi-pricing__card--featured {
        grid-column: 1 / -1;
        grid-row: 1;
        width: min(100%, 460px);
        justify-self: center;
    }

    .vi-pricing__card-inner,
    .vi-pricing__card--featured .vi-pricing__card-inner {
        min-height: 440px;
    }

    .vi-pricing__card--featured .vi-pricing__card-inner {
        min-height: 455px;
    }
}

/* Mobile */

@media (max-width: 600px) {

    .vi-pricing {
        padding: 72px 19px 65px;
    }

    .vi-pricing__header {
        margin-bottom: 49px;
    }

    .vi-pricing__eyebrow {
        gap: 9px;
        font-size: 9px;
        letter-spacing: 2.5px;
    }

    .vi-pricing__eyebrow-line {
        width: 25px;
    }

    .vi-pricing__title {
        font-size: clamp(35px, 9vw, 44px);
    }

    .vi-pricing__description {
        font-size: 13px;
    }

    .vi-pricing__grid {
        grid-template-columns: minmax(0, 1fr);
        gap: 35px;
    }

    .vi-pricing__card,
    .vi-pricing__card--featured {
        grid-column: auto;
        grid-row: auto;
        width: 100%;
        max-width: 410px;
        justify-self: center;
    }

    .vi-pricing__card-inner {
        min-height: 430px;
        padding: 32px 25px 26px;
    }

    .vi-pricing__card--featured .vi-pricing__card-inner {
        min-height: 450px;
        padding-top: 40px;
    }

    .vi-pricing__plan-name {
        font-size: 26px;
    }

    .vi-pricing__amount {
        font-size: 52px;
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
