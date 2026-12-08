<?php
/**
 * VedicInsight - Client Testimonials
 * 12 Rashi cards in a responsive interactive carousel.
 * Customer reviews and ratings are intentionally not fabricated.
 */

$rashiTestimonials = [
    ['name' => 'Mesha',      'english' => 'Aries',       'symbol' => '♈', 'number' => '01'],
    ['name' => 'Vrishabha',  'english' => 'Taurus',      'symbol' => '♉', 'number' => '02'],
    ['name' => 'Mithuna',    'english' => 'Gemini',      'symbol' => '♊', 'number' => '03'],
    ['name' => 'Karka',      'english' => 'Cancer',      'symbol' => '♋', 'number' => '04'],
    ['name' => 'Simha',      'english' => 'Leo',         'symbol' => '♌', 'number' => '05'],
    ['name' => 'Kanya',      'english' => 'Virgo',       'symbol' => '♍', 'number' => '06'],
    ['name' => 'Tula',       'english' => 'Libra',       'symbol' => '♎', 'number' => '07'],
    ['name' => 'Vrishchika', 'english' => 'Scorpio',     'symbol' => '♏', 'number' => '08'],
    ['name' => 'Dhanu',      'english' => 'Sagittarius', 'symbol' => '♐', 'number' => '09'],
    ['name' => 'Makara',     'english' => 'Capricorn',   'symbol' => '♑', 'number' => '10'],
    ['name' => 'Kumbha',     'english' => 'Aquarius',    'symbol' => '♒', 'number' => '11'],
    ['name' => 'Meena',      'english' => 'Pisces',      'symbol' => '♓', 'number' => '12'],
];
?>

<section
    id="vi-testimonials"
    class="vi-testimonials"
    data-play-text="<?= esc(lang('Website.testimonials_play')) ?>"
    data-pause-text="<?= esc(lang('Website.testimonials_pause')) ?>"
    data-play-aria="<?= esc(lang('Website.testimonials_play_aria')) ?>"
    data-pause-aria="<?= esc(lang('Website.testimonials_pause_aria')) ?>"
>
    <div class="vi-testimonials__container">

        <!-- Section Heading -->
        <header class="vi-testimonials__heading">

            <span class="vi-testimonials__eyebrow">
                <span></span>
                <?= esc(lang('Website.testimonials_eyebrow')) ?>
                <span></span>
            </span>

            <h2><?= esc(lang('Website.testimonials_heading')) ?></h2>

            <p><?= esc(lang('Website.testimonials_description')) ?></p>

            <div class="vi-testimonials__ornament" aria-hidden="true">
                <span></span>
                <b>✦</b>
                <span></span>
            </div>

        </header>

        <!-- Carousel -->
        <div
            class="vi-testimonials__carousel"
            role="region"
            aria-roledescription="carousel"
            aria-label="<?= esc(lang('Website.testimonials_carousel_label')) ?>"
        >
            <div class="vi-testimonials__viewport" tabindex="0">

                <div class="vi-testimonials__track">

                    <?php foreach ($rashiTestimonials as $index => $rashi): ?>

                        <article
                            class="vi-testimonial-card"
                            role="group"
                            aria-roledescription="slide"
                            aria-label="<?= esc(lang('Website.testimonials_slide_label') . ' ' . $rashi['number'] . ' ' . lang('Website.testimonials_slide_of')) ?>"
                        >
                            <div class="vi-testimonial-card__top">
                                <span class="vi-testimonial-card__number">
                                    <?= esc($rashi['number']) ?> / 12
                                </span>

                                <span
                                    class="vi-testimonial-card__quote"
                                    aria-hidden="true"
                                >“</span>
                            </div>

                            <!-- Zodiac Artwork -->
                            <div class="vi-testimonial-card__zodiac">

                                <div class="vi-testimonial-card__zodiac-ring">
                                    <span aria-hidden="true">
                                        <?= esc($rashi['symbol']) ?>
                                    </span>
                                </div>

                                <div class="vi-testimonial-card__zodiac-info">

                                    <span class="vi-testimonial-card__rashi-label">
                                        <?= esc(lang('Website.testimonials_zodiac_label')) ?>
                                    </span>

                                    <h3><?= esc($rashi['name']) ?></h3>

                                    <span class="vi-testimonial-card__english">
                                        <?= esc($rashi['english']) ?>
                                    </span>

                                </div>
                            </div>

                            <div class="vi-testimonial-card__divider">
                                <span>✧</span>
                            </div>

                            <!-- Review Content -->
                            <div class="vi-testimonial-card__content">

                                <h4>
                                    <?= esc(lang('Website.testimonials_experience_heading')) ?>
                                </h4>

                                <p>
                                    <?= esc(lang('Website.testimonials_pending_message')) ?>
                                </p>

                            </div>

                            <!-- Rating Placeholder -->
                            <div class="vi-testimonial-card__rating">

                                <div
                                    class="vi-testimonial-card__stars"
                                    aria-label="<?= esc(lang('Website.testimonials_rating_unavailable')) ?>"
                                >
                                    ☆ ☆ ☆ ☆ ☆
                                </div>

                                <span>
                                    <?= esc(lang('Website.testimonials_rating_pending')) ?>
                                </span>

                            </div>

                            <!-- Customer Attribution -->
                            <div class="vi-testimonial-card__footer">

                                <div
                                    class="vi-testimonial-card__avatar"
                                    aria-hidden="true"
                                >
                                    ✦
                                </div>

                                <div class="vi-testimonial-card__author">

                                    <strong>
                                        <?= esc(lang('Website.testimonials_customer_feedback')) ?>
                                    </strong>

                                    <span>
                                        <?= esc(lang('Website.testimonials_attribution_pending')) ?>
                                    </span>

                                </div>

                                <span class="vi-testimonial-card__verified">
                                    <span>✧</span>
                                    <?= esc(lang('Website.testimonials_awaiting_review')) ?>
                                </span>

                            </div>

                        </article>

                    <?php endforeach; ?>

                </div>
            </div>

            <!-- Carousel Controls -->
            <div class="vi-testimonials__controls">

                <button
                    type="button"
                    class="vi-testimonials__arrow vi-testimonials__prev"
                    aria-label="<?= esc(lang('Website.testimonials_previous')) ?>"
                >
                    <svg viewBox="0 0 24 24" aria-hidden="true">
                        <path d="M15 18l-6-6 6-6"/>
                    </svg>
                </button>

                <div
                    class="vi-testimonials__dots"
                    role="group"
                    aria-label="<?= esc(lang('Website.testimonials_choose_slide')) ?>"
                >
                    <?php foreach ($rashiTestimonials as $index => $rashi): ?>

                        <button
                            type="button"
                            class="vi-testimonials__dot<?= $index === 0 ? ' is-active' : '' ?>"
                            data-slide="<?= esc((string) $index) ?>"
                            aria-label="<?= esc(lang('Website.testimonials_go_to') . ' ' . $rashi['name'] . ' ' . lang('Website.testimonials_slide_description')) ?>"
                            aria-current="<?= $index === 0 ? 'true' : 'false' ?>"
                        ></button>

                    <?php endforeach; ?>
                </div>

                <button
                    type="button"
                    class="vi-testimonials__arrow vi-testimonials__next"
                    aria-label="<?= esc(lang('Website.testimonials_next')) ?>"
                >
                    <svg viewBox="0 0 24 24" aria-hidden="true">
                        <path d="M9 18l6-6-6-6"/>
                    </svg>
                </button>

            </div>

            <p class="vi-testimonials__counter" aria-live="polite">
                <span class="vi-testimonials__current">01</span>
                <span class="vi-testimonials__counter-line"></span>
                <span>
                    <?= esc(lang('Website.testimonials_rashi_count')) ?>
                </span>
            </p>

        </div>

        <!-- Closing Message -->
        <div class="vi-testimonials__closing">
            <span>✦</span>
            <?= esc(lang('Website.testimonials_closing_message')) ?>
            <span>✦</span>
        </div>

    </div>
</section>

<style>
/* ==========================================
   VEDICINSIGHT - TESTIMONIALS
   Independent section styling
========================================== */

.vi-testimonials {
    --vi-testimonial-gold: var(--vi-accent, #C5A15B);
    --vi-testimonial-bg: var(--vi-section, #0B1220);
    --vi-testimonial-text: var(--vi-text-primary, #F7F3EA);
    --vi-testimonial-muted: var(--vi-text-secondary, #B9B2A5);

    position: relative;
    overflow: hidden;
    padding: 100px 24px;
    background:
        radial-gradient(
            ellipse at 50% 0%,
            rgba(40, 68, 105, 0.32),
            transparent 55%
        ),
        var(--vi-testimonial-bg);
    color: var(--vi-testimonial-text);
}

.vi-testimonials *,
.vi-testimonials *::before,
.vi-testimonials *::after {
    box-sizing: border-box;
}

.vi-testimonials__container {
    width: 100%;
    max-width: 1200px;
    margin: 0 auto;
}

/* Heading */

.vi-testimonials__heading {
    max-width: 740px;
    margin: 0 auto 55px;
    text-align: center;
}

.vi-testimonials__eyebrow {
    display: inline-flex;
    align-items: center;
    justify-content: center;
    gap: 13px;
    margin-bottom: 20px;
    color: var(--vi-testimonial-gold);
    font-size: 10px;
    font-weight: 700;
    letter-spacing: 3.5px;
}

.vi-testimonials__eyebrow > span {
    width: 35px;
    height: 1px;
    background: var(--vi-testimonial-gold);
    opacity: .7;
}

.vi-testimonials__heading h2 {
    margin: 0;
    color: var(--vi-testimonial-text);
    font-family: var(--vi-font-heading, 'Cormorant Garamond', Georgia, serif);
    font-size: clamp(37px, 5vw, 58px);
    font-weight: 600;
    line-height: 1.12;
}

.vi-testimonials__heading > p {
    max-width: 610px;
    margin: 18px auto 0;
    color: var(--vi-testimonial-muted);
    font-size: 14px;
    line-height: 1.9;
}

.vi-testimonials__ornament {
    display: flex;
    align-items: center;
    justify-content: center;
    gap: 13px;
    margin-top: 24px;
}

.vi-testimonials__ornament > span {
    width: 48px;
    height: 1px;
    background: var(--vi-testimonial-gold);
    opacity: .6;
}

.vi-testimonials__ornament b {
    color: var(--vi-testimonial-gold);
    font-size: 17px;
    font-weight: 400;
}

/* Carousel */

.vi-testimonials__carousel {
    position: relative;
}

.vi-testimonials__viewport {
    width: 100%;
    overflow: hidden;
    outline: none;
    touch-action: pan-y;
}

.vi-testimonials__viewport:focus-visible {
    outline: 2px solid var(--vi-testimonial-gold);
    outline-offset: 5px;
    border-radius: 12px;
}

.vi-testimonials__track {
    display: flex;
    gap: 24px;
    align-items: stretch;
    transition: transform 550ms cubic-bezier(.22, .61, .36, 1);
    will-change: transform;
}

/* Cards */

.vi-testimonial-card {
    position: relative;
    display: flex;
    flex: 0 0 calc((100% - 48px) / 3);
    flex-direction: column;
    min-width: 0;
    min-height: 420px;
    padding: 25px 24px 22px;
    overflow: hidden;

    border: 1px solid rgba(197, 161, 91, .35);
    border-radius: 12px;

    background:
        radial-gradient(
            circle at 100% 0%,
            rgba(197, 161, 91, .11),
            transparent 38%
        ),
        linear-gradient(
            145deg,
            #1C2A3C,
            #111D2D
        );

    box-shadow: 0 12px 35px rgba(0, 0, 0, .16);

    transition:
        border-color 300ms ease,
        box-shadow 300ms ease,
        transform 300ms ease;
}

.vi-testimonial-card:hover {
    transform: translateY(-5px);
    border-color: rgba(229, 204, 145, .8);
    box-shadow: 0 18px 42px rgba(0, 0, 0, .24);
}

/* Card Top */

.vi-testimonial-card__top {
    display: flex;
    align-items: center;
    justify-content: space-between;
}

.vi-testimonial-card__number {
    color: var(--vi-testimonial-muted);
    font-size: 10px;
    font-weight: 700;
    letter-spacing: 2px;
    opacity: .75;
}

.vi-testimonial-card__quote {
    height: 38px;
    color: var(--vi-testimonial-gold);
    font-family: Georgia, serif;
    font-size: 56px;
    line-height: 1;
    opacity: .85;
}

/* Rashi */

.vi-testimonial-card__zodiac {
    display: flex;
    align-items: center;
    gap: 15px;
    margin-top: 20px;
}

.vi-testimonial-card__zodiac-ring {
    display: grid;
    width: 76px;
    height: 76px;
    flex: 0 0 76px;
    place-items: center;
    border: 1px solid rgba(197, 161, 91, .65);
    border-radius: 50%;
    background:
        radial-gradient(
            circle,
            rgba(197, 161, 91, .17),
            rgba(197, 161, 91, .025)
        );
    box-shadow:
        inset 0 0 18px rgba(197, 161, 91, .08),
        0 0 18px rgba(197, 161, 91, .05);
}

.vi-testimonial-card__zodiac-ring span {
    color: var(--vi-testimonial-gold);
    font-family: 'Segoe UI Symbol', 'Noto Sans Symbols 2', Georgia, serif;
    font-size: 43px;
    line-height: 1;
}

.vi-testimonial-card__zodiac-info {
    display: flex;
    flex-direction: column;
    gap: 3px;
}

.vi-testimonial-card__rashi-label {
    color: var(--vi-testimonial-gold);
    font-size: 8px;
    font-weight: 700;
    letter-spacing: 2px;
}

.vi-testimonial-card__zodiac-info h3 {
    margin: 0;
    color: var(--vi-testimonial-text);
    font-family: var(--vi-font-heading, 'Cormorant Garamond', Georgia, serif);
    font-size: 26px;
    font-weight: 600;
    line-height: 1.1;
}

.vi-testimonial-card__english {
    color: var(--vi-testimonial-muted);
    font-size: 11px;
    letter-spacing: 1px;
}

/* Divider */

.vi-testimonial-card__divider {
    position: relative;
    display: flex;
    align-items: center;
    justify-content: center;
    margin: 24px 0;
    height: 1px;
    background: linear-gradient(
        90deg,
        transparent,
        rgba(197, 161, 91, .6),
        transparent
    );
}

.vi-testimonial-card__divider span {
    position: absolute;
    padding: 0 12px;
    background: #172536;
    color: var(--vi-testimonial-gold);
    font-size: 15px;
}

/* Review Content */

.vi-testimonial-card__content h4 {
    margin: 0 0 12px;
    color: var(--vi-testimonial-text);
    font-family: var(--vi-font-heading, 'Cormorant Garamond', Georgia, serif);
    font-size: 24px;
    font-weight: 600;
    line-height: 1.2;
}

.vi-testimonial-card__content p {
    min-height: 76px;
    margin: 0;
    color: var(--vi-testimonial-muted);
    font-size: 12px;
    line-height: 1.85;
}

/* Rating */

.vi-testimonial-card__rating {
    display: flex;
    flex-direction: column;
    gap: 5px;
    margin-top: 18px;
}

.vi-testimonial-card__stars {
    color: var(--vi-testimonial-gold);
    font-size: 19px;
    letter-spacing: 3px;
}

.vi-testimonial-card__rating > span {
    color: var(--vi-testimonial-muted);
    font-size: 9px;
}

/* Customer Attribution */

.vi-testimonial-card__footer {
    display: flex;
    align-items: center;
    gap: 10px;
    margin-top: auto;
    padding-top: 19px;
    border-top: 1px solid rgba(197, 161, 91, .18);
}

.vi-testimonial-card__avatar {
    display: grid;
    width: 39px;
    height: 39px;
    flex: 0 0 39px;
    place-items: center;
    border: 1px solid rgba(197, 161, 91, .55);
    border-radius: 50%;
    background: rgba(197, 161, 91, .09);
    color: var(--vi-testimonial-gold);
    font-size: 17px;
}

.vi-testimonial-card__author {
    display: flex;
    min-width: 0;
    flex-direction: column;
    gap: 4px;
}

.vi-testimonial-card__author strong {
    color: var(--vi-testimonial-text);
    font-size: 11px;
    font-weight: 600;
}

.vi-testimonial-card__author span {
    color: var(--vi-testimonial-muted);
    font-size: 9px;
    line-height: 1.4;
}

.vi-testimonial-card__verified {
    display: flex;
    align-items: center;
    gap: 4px;
    margin-left: auto;
    color: var(--vi-testimonial-gold);
    font-size: 8px;
    white-space: nowrap;
}

.vi-testimonial-card__verified span {
    font-size: 12px;
}

/* Controls */

.vi-testimonials__controls {
    display: flex;
    align-items: center;
    justify-content: center;
    gap: 23px;
    margin-top: 36px;
}

.vi-testimonials__arrow {
    display: grid;
    width: 43px;
    height: 43px;
    flex: 0 0 43px;
    place-items: center;
    border: 1px solid rgba(197, 161, 91, .55);
    border-radius: 50%;
    background: transparent;
    color: var(--vi-testimonial-gold);
    cursor: pointer;
    transition:
        background 250ms ease,
        color 250ms ease,
        border-color 250ms ease,
        transform 250ms ease;
}

.vi-testimonials__arrow:hover {
    transform: scale(1.06);
    background: var(--vi-testimonial-gold);
    color: #101A28;
    border-color: var(--vi-testimonial-gold);
}

.vi-testimonials__arrow svg {
    width: 19px;
    height: 19px;
    fill: none;
    stroke: currentColor;
    stroke-width: 1.7;
    stroke-linecap: round;
    stroke-linejoin: round;
}

.vi-testimonials__arrow:disabled {
    opacity: .35;
    cursor: not-allowed;
    transform: none;
}

/* Pagination */

.vi-testimonials__dots {
    display: flex;
    align-items: center;
    justify-content: center;
    flex-wrap: wrap;
    gap: 8px;
    max-width: 390px;
}

.vi-testimonials__dot {
    width: 7px;
    height: 7px;
    flex: 0 0 7px;
    padding: 0;
    border: 0;
    border-radius: 50%;
    background: rgba(197, 161, 91, .35);
    cursor: pointer;
    transition:
        width 250ms ease,
        border-radius 250ms ease,
        background 250ms ease;
}

.vi-testimonials__dot.is-active {
    width: 22px;
    flex-basis: 22px;
    border-radius: 10px;
    background: var(--vi-testimonial-gold);
}

/* Counter */

.vi-testimonials__counter {
    display: flex;
    align-items: center;
    justify-content: center;
    gap: 10px;
    margin: 20px 0 0;
    color: var(--vi-testimonial-muted);
    font-size: 9px;
    font-weight: 700;
    letter-spacing: 2px;
}

.vi-testimonials__current {
    color: var(--vi-testimonial-gold);
    font-size: 13px;
}

.vi-testimonials__counter-line {
    width: 32px;
    height: 1px;
    background: var(--vi-testimonial-gold);
    opacity: .6;
}

/* Closing */

.vi-testimonials__closing {
    display: flex;
    align-items: center;
    justify-content: center;
    flex-wrap: wrap;
    gap: 12px;
    margin-top: 45px;
    color: var(--vi-testimonial-muted);
    font-family: var(--vi-font-heading, 'Cormorant Garamond', Georgia, serif);
    font-size: 17px;
    text-align: center;
}

.vi-testimonials__closing span {
    color: var(--vi-testimonial-gold);
    font-size: 13px;
}

/* Tablet: 2 cards */

@media (max-width: 900px) {
    .vi-testimonials {
        padding: 80px 22px;
    }

    .vi-testimonials__track {
        gap: 20px;
    }

    .vi-testimonial-card {
        flex-basis: calc((100% - 20px) / 2);
    }
}

/* Mobile: 1 card */

@media (max-width: 600px) {
    .vi-testimonials {
        padding: 65px 17px;
    }

    .vi-testimonials__heading {
        margin-bottom: 38px;
    }

    .vi-testimonials__heading > p {
        font-size: 13px;
    }

    .vi-testimonials__track {
        gap: 16px;
    }

    .vi-testimonial-card {
        flex-basis: 100%;
        min-height: 410px;
        padding: 23px 21px;
    }

    .vi-testimonial-card__zodiac-ring {
        width: 68px;
        height: 68px;
        flex-basis: 68px;
    }

    .vi-testimonial-card__zodiac-ring span {
        font-size: 39px;
    }

    .vi-testimonials__controls {
        gap: 12px;
    }

    .vi-testimonials__dots {
        gap: 7px;
        max-width: 220px;
    }

    .vi-testimonials__dot {
        width: 6px;
        height: 6px;
        flex-basis: 6px;
    }

    .vi-testimonials__dot.is-active {
        width: 17px;
        flex-basis: 17px;
    }

    .vi-testimonials__arrow {
        width: 39px;
        height: 39px;
        flex-basis: 39px;
    }

    .vi-testimonials__closing {
        font-size: 15px;
        line-height: 1.6;
    }
}

/* Reduced motion */

@media (prefers-reduced-motion: reduce) {
    .vi-testimonials__track,
    .vi-testimonials__arrow,
    .vi-testimonials__dot,
    .vi-testimonial-card {
        transition: none !important;
    }

    .vi-testimonial-card:hover,
    .vi-testimonials__arrow:hover {
        transform: none;
    }
}
</style>

<script>
(function () {
    'use strict';

    const section = document.getElementById('vi-testimonials');

    if (!section || section.dataset.carouselReady === 'true') {
        return;
    }

    const viewport = section.querySelector('.vi-testimonials__viewport');
    const track = section.querySelector('.vi-testimonials__track');
    const prevButton = section.querySelector('.vi-testimonials__prev');
    const nextButton = section.querySelector('.vi-testimonials__next');
    const counter = section.querySelector('.vi-testimonials__current');

    if (!viewport || !track || !prevButton || !nextButton) {
        return;
    }

    const originalCards = Array.from(
        track.querySelectorAll('.vi-testimonial-card')
    );

    const dots = Array.from(
        section.querySelectorAll('.vi-testimonials__dot')
    );

    if (originalCards.length !== 12) {
        return;
    }

    section.dataset.carouselReady = 'true';

    const total = originalCards.length;

    const reducedMotion = window.matchMedia(
        '(prefers-reduced-motion: reduce)'
    );

    const AUTOPLAY_DELAY = 5000;

    let visibleCards = 3;
    let position = 3;
    let isAnimating = false;

    let startX = 0;
    let startY = 0;
    let pointerActive = false;

    let resizeTimer = null;
    let autoplayTimer = null;

    let manuallyPaused = reducedMotion.matches;
    let hoverPaused = false;
    let focusPaused = false;

    /* Create an accessible autoplay control */

    const autoplayButton = document.createElement('button');

    autoplayButton.type = 'button';
    autoplayButton.className = 'vi-testimonials__autoplay';

    autoplayButton.textContent = section.dataset.playText;

    autoplayButton.setAttribute(
        'aria-label',
        section.dataset.playAria
    );

    autoplayButton.setAttribute('aria-pressed', 'true');

    Object.assign(autoplayButton.style, {
        display: 'inline-flex',
        alignItems: 'center',
        justifyContent: 'center',
        minHeight: '42px',
        padding: '9px 18px',
        marginLeft: '10px',
        border: '1px solid var(--vi-accent, #C5A15B)',
        borderRadius: '30px',
        background: 'transparent',
        color: 'var(--vi-accent, #E5CC91)',
        fontFamily: 'inherit',
        fontSize: '13px',
        fontWeight: '600',
        letterSpacing: '0.04em',
        cursor: 'pointer'
    });

    nextButton.insertAdjacentElement('afterend', autoplayButton);

    function getVisibleCards() {
        if (window.innerWidth <= 600) return 1;
        if (window.innerWidth <= 900) return 2;

        return 3;
    }

    function getLogicalIndex() {
        return ((position - visibleCards) % total + total) % total;
    }

    function buildTrack() {
        visibleCards = getVisibleCards();

        const before = originalCards
            .slice(-visibleCards)
            .map(function (card) {
                const clone = card.cloneNode(true);

                clone.setAttribute('aria-hidden', 'true');
                clone.setAttribute('inert', '');

                return clone;
            });

        const after = originalCards
            .slice(0, visibleCards)
            .map(function (card) {
                const clone = card.cloneNode(true);

                clone.setAttribute('aria-hidden', 'true');
                clone.setAttribute('inert', '');

                return clone;
            });

        track.replaceChildren(
            ...before,
            ...originalCards,
            ...after
        );

        position = visibleCards;

        track.style.transition = 'none';

        updatePosition();

        track.getBoundingClientRect();

        track.style.transition = '';

        updateControls();
    }

    function updatePosition() {
        const allCards = track.querySelectorAll(
            '.vi-testimonial-card'
        );

        const currentCard = allCards[position];

        if (!currentCard) return;

        const distance = currentCard.offsetLeft - track.offsetLeft;

        track.style.transform =
            'translate3d(-' + distance + 'px, 0, 0)';
    }

    function updateControls() {
        const logicalIndex = getLogicalIndex();

        dots.forEach(function (dot, index) {
            const active = index === logicalIndex;

            dot.classList.toggle('is-active', active);

            dot.setAttribute(
                'aria-current',
                active ? 'true' : 'false'
            );
        });

        if (counter) {
            counter.textContent = String(
                logicalIndex + 1
            ).padStart(2, '0');
        }

        prevButton.disabled = false;
        nextButton.disabled = false;
    }

    function finishTransition() {
        if (position >= visibleCards + total) {
            position -= total;
        } else if (position < visibleCards) {
            position += total;
        }

        track.style.transition = 'none';

        updatePosition();

        track.getBoundingClientRect();

        track.style.transition = '';

        isAnimating = false;

        updateControls();
    }

    function move(direction) {
        if (isAnimating) return;

        position += direction;

        isAnimating = true;

        if (reducedMotion.matches) {
            track.style.transition = 'none';
        } else {
            track.style.transition = '';
        }

        updatePosition();
        updateControls();

        if (reducedMotion.matches) {
            finishTransition();
        }
    }

    function goTo(index) {
        if (isAnimating) return;

        const target = ((index % total) + total) % total;

        position = visibleCards + target;

        isAnimating = true;

        if (reducedMotion.matches) {
            track.style.transition = 'none';
        } else {
            track.style.transition = '';
        }

        updatePosition();
        updateControls();

        if (reducedMotion.matches) {
            finishTransition();
        }
    }

    track.addEventListener('transitionend', function (event) {
        if (
            event.target !== track ||
            event.propertyName !== 'transform'
        ) {
            return;
        }

        finishTransition();
    });

    /* Automatic scrolling */

    function shouldPauseAutoplay() {
        return (
            manuallyPaused ||
            hoverPaused ||
            focusPaused ||
            document.hidden ||
            reducedMotion.matches
        );
    }

    function stopAutoplay() {
        clearInterval(autoplayTimer);
        autoplayTimer = null;
    }

    function startAutoplay() {
        stopAutoplay();

        if (shouldPauseAutoplay()) {
            return;
        }

        autoplayTimer = setInterval(function () {
            if (!isAnimating && !shouldPauseAutoplay()) {
                move(1);
            }
        }, AUTOPLAY_DELAY);
    }

    function updateAutoplayButton() {
        const paused = shouldPauseAutoplay();

        autoplayButton.textContent = paused
            ? section.dataset.playText
            : section.dataset.pauseText;

        autoplayButton.setAttribute(
            'aria-label',
            paused
                ? section.dataset.playAria
                : section.dataset.pauseAria
        );

        autoplayButton.setAttribute(
            'aria-pressed',
            paused ? 'true' : 'false'
        );
    }

    function refreshAutoplay() {
        updateAutoplayButton();

        if (shouldPauseAutoplay()) {
            stopAutoplay();
        } else {
            startAutoplay();
        }
    }

    autoplayButton.addEventListener('click', function () {
        manuallyPaused = !manuallyPaused;

        refreshAutoplay();
    });

    /* Pause while visitors interact */

    viewport.addEventListener('pointerenter', function () {
        hoverPaused = true;

        refreshAutoplay();
    });

    viewport.addEventListener('pointerleave', function () {
        hoverPaused = false;

        refreshAutoplay();
    });

    section.addEventListener('focusin', function () {
        focusPaused = true;

        refreshAutoplay();
    });

    section.addEventListener('focusout', function () {
        setTimeout(function () {
            focusPaused = section.contains(document.activeElement);

            refreshAutoplay();
        }, 0);
    });

    document.addEventListener(
        'visibilitychange',
        refreshAutoplay
    );

    if (typeof reducedMotion.addEventListener === 'function') {
        reducedMotion.addEventListener('change', function (event) {
            if (event.matches) {
                manuallyPaused = true;
            }

            refreshAutoplay();
        });
    }

    /* Manual navigation */

    prevButton.addEventListener('click', function () {
        move(-1);
    });

    nextButton.addEventListener('click', function () {
        move(1);
    });

    dots.forEach(function (dot, index) {
        dot.addEventListener('click', function () {
            goTo(index);
        });
    });

    /* Keyboard navigation */

    viewport.addEventListener('keydown', function (event) {
        if (event.key === 'ArrowRight') {
            event.preventDefault();

            move(1);
        }

        if (event.key === 'ArrowLeft') {
            event.preventDefault();

            move(-1);
        }

        if (event.key === 'Home') {
            event.preventDefault();

            goTo(0);
        }

        if (event.key === 'End') {
            event.preventDefault();

            goTo(total - 1);
        }
    });

    /* Touch and mouse swipe */

    viewport.addEventListener('pointerdown', function (event) {
        if (
            event.pointerType === 'mouse' &&
            event.button !== 0
        ) {
            return;
        }

        startX = event.clientX;
        startY = event.clientY;

        pointerActive = true;
    });

    viewport.addEventListener('pointerup', function (event) {
        if (!pointerActive) return;

        pointerActive = false;

        const differenceX = event.clientX - startX;
        const differenceY = event.clientY - startY;

        if (
            Math.abs(differenceX) > 45 &&
            Math.abs(differenceX) > Math.abs(differenceY)
        ) {
            move(differenceX < 0 ? 1 : -1);
        }
    });

    viewport.addEventListener('pointercancel', function () {
        pointerActive = false;
    });

    /* Responsive recalculation */

    window.addEventListener('resize', function () {
        clearTimeout(resizeTimer);

        resizeTimer = setTimeout(function () {
            const oldVisible = visibleCards;
            const oldIndex = getLogicalIndex();

            if (getVisibleCards() !== oldVisible) {
                position = getVisibleCards() + oldIndex;

                buildTrack();
            } else {
                updatePosition();
            }
        }, 150);
    });

    /* Initialise */

    buildTrack();
    refreshAutoplay();

})();
</script>
