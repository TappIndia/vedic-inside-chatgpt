<?php

/**
 * VedicInsight â€” Hero Slider
 *
 * Three-slide homepage hero section.
 *
 * CTA destinations:
 * - Primary: Temporary placeholder (#)
 * - Secondary: Services section (#services)
 *
 * Replace the CSS mandala placeholder with approved artwork
 * when the final hero artwork becomes available.
 *
 * Slide content is maintained in this array for easy editing
 * and future translation.
 */

$heroSlides = [
    [
        'eyebrow' => lang('Website.hero_slide1_eyebrow'),
        'title' => lang('Website.hero_slide1_title'),
        'description' => lang('Website.hero_slide1_description'),
    ],
    [
        'eyebrow' => lang('Website.hero_slide2_eyebrow'),
        'title' => lang('Website.hero_slide2_title'),
        'description' => lang('Website.hero_slide2_description'),
    ],
    [
        'eyebrow' => lang('Website.hero_slide3_eyebrow'),
        'title' => lang('Website.hero_slide3_title'),
        'description' => lang('Website.hero_slide3_description'),
    ],
];

?>

<section
    class="vi-hero"
    id="hero"
    aria-label="<?= esc(lang('Website.hero_aria_label')) ?>"
    data-vi-hero
>
    <div class="vi-hero__background" aria-hidden="true">
        <div class="vi-hero__glow vi-hero__glow--left"></div>
        <div class="vi-hero__glow vi-hero__glow--right"></div>
        <div class="vi-hero__stars"></div>
    </div>

    <div class="vi-hero__container">

        <!-- Slide Content -->
        <div class="vi-hero__content">

            <div
                class="vi-hero__slides"
                aria-live="off"
                aria-atomic="true"
            >
                <?php foreach ($heroSlides as $index => $slide): ?>
                    <article
                        class="vi-hero__slide <?= $index === 0 ? 'is-active' : '' ?>"
                        data-vi-slide
                        aria-hidden="<?= $index === 0 ? 'false' : 'true' ?>"
                    >
                        <p class="vi-hero__eyebrow">
                            <span class="vi-hero__eyebrow-line"></span>
                            <?= esc($slide['eyebrow']) ?>
                        </p>

                        <h1 class="vi-hero__title">
                            <?= esc($slide['title']) ?>
                        </h1>

                        <p class="vi-hero__description">
                            <?= esc($slide['description']) ?>
                        </p>

                        <div class="vi-hero__actions">
                            <a
                                class="vi-hero__button vi-hero__button--primary"
                                data-consultation-open
                                href="#"
                            >
                                <?= esc(lang('Website.hero_cta_primary')) ?>
                                <span aria-hidden="true"><svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" focusable="false"><path d="M7 17 17 7M7 7h10v10"/></svg></span>
                            </a>

                            <a
                                class="vi-hero__button vi-hero__button--secondary"
                                href="#services"
                            >
                                <?= esc(lang('Website.hero_cta_secondary')) ?>
                                <span aria-hidden="true"><svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" focusable="false"><path d="M5 12h14M13 6l6 6-6 6"/></svg></span>
                            </a>
                        </div>
                    </article>
                <?php endforeach; ?>
            </div>

            <!-- Slide Indicators -->
            <div class="vi-hero__indicators" aria-label="<?= esc(lang('Website.hero_choose_slide')) ?>">
                <?php foreach ($heroSlides as $index => $slide): ?>
                    <button
                        class="vi-hero__indicator <?= $index === 0 ? 'is-active' : '' ?>"
                        type="button"
                        data-vi-indicator="<?= $index ?>"
                        aria-label="<?= esc(lang('Website.hero_show_slide')) ?> <?= $index + 1 ?>"
                        aria-current="<?= $index === 0 ? 'true' : 'false' ?>"
                    ></button>
                <?php endforeach; ?>
            </div>

        </div>

        <!-- Celestial Artwork Placeholder -->
        <div class="vi-hero__visual">

            <div class="vi-hero__artwork" aria-hidden="true">

                <div class="vi-hero__orbit vi-hero__orbit--outer"></div>
                <div class="vi-hero__orbit vi-hero__orbit--middle"></div>
                <div class="vi-hero__orbit vi-hero__orbit--inner"></div>

                <div class="vi-hero__mandala">

                    <div class="vi-hero__mandala-ring vi-hero__mandala-ring--one"></div>
                    <div class="vi-hero__mandala-ring vi-hero__mandala-ring--two"></div>
                    <div class="vi-hero__mandala-ring vi-hero__mandala-ring--three"></div>

                    <div class="vi-hero__mandala-petals"></div>

                    <div class="vi-hero__mandala-core">
                        <span class="vi-hero__mandala-symbol">ॐ</span>
                        <span class="vi-hero__mandala-label"><?= esc(lang('Website.hero_artwork_brand')) ?></span>
                    </div>

                </div>

                <span class="vi-hero__star vi-hero__star--one">✦</span>
                <span class="vi-hero__star vi-hero__star--two">✧</span>
                <span class="vi-hero__star vi-hero__star--three">✦</span>
                <span class="vi-hero__star vi-hero__star--four">✧</span>

            </div>

            <p class="vi-hero__visual-caption">
                <?= esc(lang('Website.hero_artwork_caption')) ?>
            </p>

        </div>

    </div>

    <!-- Carousel Navigation -->
    <div class="vi-hero__navigation">

        <button
            class="vi-hero__nav-button"
            type="button"
            data-vi-prev
            aria-label="<?= esc(lang('Website.hero_previous_slide')) ?>"
        >
            <span aria-hidden="true">←</span>
        </button>

        <span class="vi-hero__nav-divider" aria-hidden="true"></span>

        <button
            class="vi-hero__nav-button"
            type="button"
            data-vi-next
            aria-label="<?= esc(lang('Website.hero_next_slide')) ?>"
        >
            <span aria-hidden="true">→</span>
        </button>

    </div>

</section>


<style>
/* =========================================================
   VEDICINSIGHT â€” HERO SLIDER
   All styles are scoped to .vi-hero.
   ========================================================= */

.vi-hero {
    --vi-hero-gold: #d8b875;
    --vi-hero-gold-light: #f0dca9;
    --vi-hero-navy: #090f25;
    --vi-hero-blue: #111c3b;
    --vi-hero-white: #f8f5ee;
    --vi-hero-muted: #c0c4d1;

    position: relative;
    isolation: isolate;
    overflow: hidden;
    width: 100%;
    min-height: 660px;
    display: flex;
    align-items: center;
    padding: 76px 6.5% 92px;
    color: var(--vi-hero-white);
    background:
        radial-gradient(
            ellipse at 78% 48%,
            rgba(36, 52, 94, 0.52) 0%,
            transparent 43%
        ),
        linear-gradient(
            115deg,
            var(--vi-hero-navy) 0%,
            #101a37 58%,
            #0b122a 100%
        );
    font-family: var(--vi-font-body, 'Inter', sans-serif);
}

.vi-hero *,
.vi-hero *::before,
.vi-hero *::after {
    box-sizing: border-box;
}

.vi-hero__background {
    position: absolute;
    inset: 0;
    z-index: -1;
    overflow: hidden;
    pointer-events: none;
}

.vi-hero__glow {
    position: absolute;
    width: 420px;
    height: 420px;
    border-radius: 50%;
    filter: blur(100px);
    opacity: 0.12;
}

.vi-hero__glow--left {
    top: 12%;
    left: -250px;
    background: #405a9b;
}

.vi-hero__glow--right {
    right: -180px;
    bottom: -180px;
    background: #b18a48;
}

.vi-hero__stars {
    position: absolute;
    inset: 0;
    opacity: 0.22;
    background-image:
        radial-gradient(circle, #fff 1px, transparent 1.5px),
        radial-gradient(circle, #d8b875 1px, transparent 1.5px);
    background-size: 83px 83px, 127px 127px;
    background-position: 12px 18px, 48px 66px;
}

.vi-hero__container {
    position: relative;
    z-index: 1;
    width: 100%;
    max-width: 1380px;
    margin: 0 auto;
    display: grid;
    grid-template-columns: minmax(0, 1fr) minmax(340px, 0.95fr);
    align-items: center;
    gap: clamp(35px, 6vw, 100px);
}

.vi-hero__content {
    min-width: 0;
    width: 100%;
}

.vi-hero__slides {
    display: grid;
    grid-template-columns: minmax(0, 1fr);
}

.vi-hero__slide {
    grid-area: 1 / 1;
    min-width: 0;
    display: flex;
    flex-direction: column;
    align-items: flex-start;
    opacity: 0;
    visibility: hidden;
    pointer-events: none;
    transform: translateY(14px);
    transition:
        opacity 650ms ease,
        transform 650ms ease,
        visibility 650ms;
}

.vi-hero__slide.is-active {
    opacity: 1;
    visibility: visible;
    pointer-events: auto;
    transform: translateY(0);
}

.vi-hero__eyebrow {
    display: flex;
    align-items: center;
    gap: 13px;
    margin: 0 0 24px;
    color: var(--vi-hero-gold);
    font-size: 11px;
    font-weight: 600;
    letter-spacing: 0.23em;
    line-height: 1.6;
    text-transform: uppercase;
}

.vi-hero__eyebrow-line {
    display: inline-block;
    width: 35px;
    height: 1px;
    flex: 0 0 auto;
    background: var(--vi-hero-gold);
}

.vi-hero__title {
    max-width: 680px;
    margin: 0 0 23px;
    color: var(--vi-hero-white);
    font-family: var(--vi-font-heading, 'Cormorant Garamond', serif);
    font-size: clamp(48px, 5.2vw, 76px);
    font-weight: 500;
    letter-spacing: -0.025em;
    line-height: 1.03;
    text-wrap: balance;
}

.vi-hero__description {
    max-width: 570px;
    margin: 0;
    color: var(--vi-hero-muted);
    font-size: 15px;
    font-weight: 400;
    line-height: 1.9;
}

.vi-hero__actions {
    display: flex;
    align-items: center;
    flex-wrap: wrap;
    gap: 17px;
    margin-top: 37px;
}

.vi-hero__button {
    min-height: 51px;
    display: inline-flex;
    align-items: center;
    justify-content: center;
    gap: 15px;
    padding: 13px 22px;
    border: 1px solid transparent;
    border-radius: 2px;
    font-size: 12px;
    font-weight: 600;
    letter-spacing: 0.035em;
    line-height: 1.4;
    text-decoration: none;
    transition:
        background 220ms ease,
        color 220ms ease,
        border-color 220ms ease,
        transform 220ms ease;
}

.vi-hero__button--primary {
    color: #171522;
    background: linear-gradient(
        115deg,
        var(--vi-hero-gold-light),
        var(--vi-hero-gold)
    );
    border-color: var(--vi-hero-gold);
}

.vi-hero__button--primary:hover {
    background: #f4e5bf;
    border-color: #f4e5bf;
    transform: translateY(-2px);
}

.vi-hero__button--secondary {
    color: var(--vi-hero-white);
    border-color: rgba(216, 184, 117, 0.4);
    background: rgba(255, 255, 255, 0.025);
}

.vi-hero__button--secondary:hover {
    color: var(--vi-hero-gold-light);
    border-color: var(--vi-hero-gold);
    transform: translateY(-2px);
}

.vi-hero__button:focus-visible,
.vi-hero__nav-button:focus-visible,
.vi-hero__indicator:focus-visible {
    outline: 2px solid var(--vi-hero-gold-light);
    outline-offset: 5px;
}

/* Slide Indicators */

.vi-hero__indicators {
    display: flex;
    align-items: center;
    gap: 10px;
    margin-top: 52px;
}

.vi-hero__indicator {
    width: 27px;
    height: 3px;
    padding: 0;
    border: 0;
    border-radius: 0;
    background: rgba(255, 255, 255, 0.3);
    cursor: pointer;
    transition:
        width 250ms ease,
        background 250ms ease;
}

.vi-hero__indicator.is-active {
    width: 45px;
    background: var(--vi-hero-gold);
}

/* Celestial Artwork */

.vi-hero__visual {
    min-width: 0;
    display: flex;
    flex-direction: column;
    align-items: center;
    justify-content: center;
}

.vi-hero__artwork {
    position: relative;
    width: min(100%, 490px);
    aspect-ratio: 1;
    display: grid;
    place-items: center;
}

.vi-hero__orbit {
    position: absolute;
    border: 1px solid rgba(216, 184, 117, 0.24);
    border-radius: 50%;
}

.vi-hero__orbit--outer {
    inset: 1%;
}

.vi-hero__orbit--middle {
    inset: 8%;
    border-style: dashed;
    border-color: rgba(216, 184, 117, 0.3);
}

.vi-hero__orbit--inner {
    inset: 15%;
    border-color: rgba(216, 184, 117, 0.4);
}

.vi-hero__mandala {
    position: relative;
    width: 74%;
    aspect-ratio: 1;
    display: grid;
    place-items: center;
    border: 1px solid rgba(216, 184, 117, 0.72);
    border-radius: 50%;
    background:
        radial-gradient(
            circle,
            rgba(216, 184, 117, 0.1),
            transparent 68%
        );
    box-shadow:
        0 0 55px rgba(216, 184, 117, 0.08),
        inset 0 0 40px rgba(216, 184, 117, 0.05);
}

.vi-hero__mandala-ring {
    position: absolute;
    border: 1px solid rgba(216, 184, 117, 0.6);
    border-radius: 50%;
}

.vi-hero__mandala-ring--one {
    inset: 7%;
}

.vi-hero__mandala-ring--two {
    inset: 16%;
    border-style: dashed;
}

.vi-hero__mandala-ring--three {
    inset: 27%;
    border-color: rgba(216, 184, 117, 0.8);
}

.vi-hero__mandala-petals {
    position: absolute;
    inset: 12%;
    border: 1px solid rgba(240, 220, 169, 0.7);
    border-radius: 50%;
    background:
        repeating-conic-gradient(
            from 0deg,
            transparent 0deg 10deg,
            rgba(216, 184, 117, 0.4) 10.3deg 10.8deg,
            transparent 11deg 20deg
        );
    mask-image: radial-gradient(
        circle,
        transparent 0 34%,
        #000 35% 78%,
        transparent 79%
    );
}

.vi-hero__mandala-core {
    width: 37%;
    aspect-ratio: 1;
    display: flex;
    flex-direction: column;
    align-items: center;
    justify-content: center;
    gap: 8px;
    border: 1px solid rgba(216, 184, 117, 0.75);
    border-radius: 50%;
    background: radial-gradient(
        circle,
        rgba(33, 42, 70, 0.98),
        rgba(10, 16, 37, 0.98)
    );
    box-shadow: 0 0 30px rgba(216, 184, 117, 0.12);
}

.vi-hero__mandala-symbol {
    color: var(--vi-hero-gold-light);
    font-family: serif;
    font-size: clamp(30px, 4vw, 52px);
    line-height: 1;
}

.vi-hero__mandala-label {
    color: var(--vi-hero-gold);
    font-size: 7px;
    font-weight: 600;
    letter-spacing: 0.2em;
}

.vi-hero__star {
    position: absolute;
    color: var(--vi-hero-gold-light);
    text-shadow: 0 0 14px rgba(216, 184, 117, 0.7);
}

.vi-hero__star--one {
    top: 13%;
    left: 25%;
    font-size: 18px;
}

.vi-hero__star--two {
    top: 28%;
    right: 8%;
    font-size: 25px;
}

.vi-hero__star--three {
    right: 24%;
    bottom: 10%;
    font-size: 17px;
}

.vi-hero__star--four {
    left: 8%;
    bottom: 31%;
    font-size: 23px;
}

.vi-hero__visual-caption {
    margin: 12px 0 0;
    color: rgba(240, 220, 169, 0.75);
    font-family: var(--vi-font-heading, 'Cormorant Garamond', serif);
    font-size: 17px;
    font-style: italic;
    letter-spacing: 0.04em;
    text-align: center;
}

/* Previous / Next Controls */

.vi-hero__navigation {
    position: absolute;
    top: 50%;
    left: 3%;
    right: 3%;
    bottom: auto;
    z-index: 5;
    display: flex;
    align-items: center;
    justify-content: space-between;
    gap: 12px;
    transform: translateY(-50%);
    pointer-events: none;
}

.vi-hero__nav-button {
    width: 46px;
    height: 46px;
    flex: 0 0 auto;
    display: grid;
    place-items: center;
    padding: 0;
    border: 1px solid rgba(216, 184, 117, 0.65);
    border-radius: 50%;
    color: var(--vi-hero-gold-light);
    background: rgba(9, 15, 37, 0.85);
    font-size: 19px;
    cursor: pointer;
    pointer-events: auto;
    transition:
        color 200ms ease,
        background 200ms ease,
        border-color 200ms ease;
}

.vi-hero__nav-button:hover {
    color: var(--vi-hero-navy);
    background: var(--vi-hero-gold);
    border-color: var(--vi-hero-gold);
}

.vi-hero__nav-divider {
    display: none;
}

/* Tablet */

@media (max-width: 1024px) {
    .vi-hero {
        min-height: 620px;
        padding: 65px 5% 90px;
    }

    .vi-hero__container {
        grid-template-columns: minmax(0, 1.05fr) minmax(280px, 0.85fr);
        gap: 28px;
    }

    .vi-hero__title {
        font-size: clamp(46px, 6vw, 62px);
    }

    .vi-hero__artwork {
        width: min(100%, 390px);
    }

    .vi-hero__navigation {
        right: 5%;
    }
}

/* Mobile */

@media (max-width: 700px) {
    .vi-hero {
        min-height: auto;
        padding: 62px 22px 100px;
    }

    .vi-hero__container {
        grid-template-columns: minmax(0, 1fr);
        gap: 40px;
    }

    .vi-hero__content {
        order: 2;
    }

    .vi-hero__visual {
        order: 1;
    }

    .vi-hero__eyebrow {
        margin-bottom: 19px;
        font-size: 9px;
        letter-spacing: 0.17em;
    }

    .vi-hero__title {
        max-width: 560px;
        margin-bottom: 18px;
        font-size: clamp(43px, 11vw, 58px);
        line-height: 1.05;
    }

    .vi-hero__description {
        font-size: 14px;
        line-height: 1.8;
    }

    .vi-hero__actions {
        gap: 12px;
        margin-top: 27px;
    }

    .vi-hero__button {
        min-height: 48px;
        padding: 12px 15px;
        font-size: 11px;
    }

    .vi-hero__indicators {
        margin-top: 31px;
    }

    .vi-hero__artwork {
        width: min(82vw, 340px);
    }

    .vi-hero__visual-caption {
        font-size: 15px;
    }

    .vi-hero__navigation {
        right: 22px;
        bottom: 25px;
    }

    .vi-hero__nav-button {
        width: 40px;
        height: 40px;
    }
}

/* Small Mobile */

@media (max-width: 380px) {
    .vi-hero {
        padding-right: 17px;
        padding-left: 17px;
    }

    .vi-hero__actions {
        align-items: stretch;
        flex-direction: column;
    }

    .vi-hero__button {
        width: 100%;
    }

    .vi-hero__artwork {
        width: min(85vw, 300px);
    }
}

/* Reduced Motion */

@media (prefers-reduced-motion: reduce) {
    .vi-hero__slide,
    .vi-hero__button,
    .vi-hero__indicator,
    .vi-hero__nav-button {
        transition: none !important;
    }
}

/* Celestial Rotation */

.vi-hero__orbit--outer {
    animation: vi-hero-rotate 100s linear infinite;
}

.vi-hero__orbit--middle {
    animation: vi-hero-rotate-reverse 75s linear infinite;
}

.vi-hero__orbit--inner {
    animation: vi-hero-rotate 55s linear infinite;
}

.vi-hero__mandala-ring--one {
    animation: vi-hero-rotate-reverse 65s linear infinite;
}

.vi-hero__mandala-ring--two {
    animation: vi-hero-rotate 45s linear infinite;
}

.vi-hero__mandala-petals {
    animation: vi-hero-rotate-reverse 90s linear infinite;
}

@keyframes vi-hero-rotate {
    from {
        transform: rotate(0deg);
    }
    to {
        transform: rotate(360deg);
    }
}

@keyframes vi-hero-rotate-reverse {
    from {
        transform: rotate(360deg);
    }
    to {
        transform: rotate(0deg);
    }
}

/* Mobile: centered content and artwork */

@media (max-width: 700px) {
    .vi-hero__content {
        text-align: center;
    }

    .vi-hero__slide {
        align-items: center;
    }

    .vi-hero__eyebrow {
        justify-content: center;
        text-align: center;
    }

    .vi-hero__title,
    .vi-hero__description {
        margin-right: auto;
        margin-left: auto;
        text-align: center;
    }

    .vi-hero__actions {
        justify-content: center;
        width: 100%;
    }

    .vi-hero__indicators {
        justify-content: center;
    }

    .vi-hero__visual {
        width: 100%;
        align-items: center;
        text-align: center;
    }

    .vi-hero__navigation {
        top: auto;
        right: 0;
        bottom: 20px;
        left: 0;
        justify-content: center;
        transform: none;
    }
}

/* Respect reduced-motion preferences */

@media (prefers-reduced-motion: reduce) {
    .vi-hero__orbit,
    .vi-hero__mandala-ring,
    .vi-hero__mandala-petals {
        animation: none !important;
    }
}
</style>


<script>
(() => {
    'use strict';

    const heroSections = document.querySelectorAll('[data-vi-hero]');

    heroSections.forEach((hero) => {
        if (hero.dataset.viInitialized === 'true') {
            return;
        }

        hero.dataset.viInitialized = 'true';

        const slides = Array.from(
            hero.querySelectorAll('[data-vi-slide]')
        );

        const indicators = Array.from(
            hero.querySelectorAll('[data-vi-indicator]')
        );

        const previousButton = hero.querySelector('[data-vi-prev]');
        const nextButton = hero.querySelector('[data-vi-next]');

        if (slides.length < 2) {
            return;
        }

        const reducedMotion = window.matchMedia(
            '(prefers-reduced-motion: reduce)'
        );

        const intervalDuration = 6500;

        let currentIndex = 0;
        let intervalId = null;

        const showSlide = (index) => {
            currentIndex = (index + slides.length) % slides.length;

            slides.forEach((slide, slideIndex) => {
                const isActive = slideIndex === currentIndex;

                slide.classList.toggle('is-active', isActive);
                slide.setAttribute(
                    'aria-hidden',
                    isActive ? 'false' : 'true'
                );
            });

            indicators.forEach((indicator, indicatorIndex) => {
                const isActive = indicatorIndex === currentIndex;

                indicator.classList.toggle('is-active', isActive);

                indicator.setAttribute(
                    'aria-current',
                    isActive ? 'true' : 'false'
                );
            });
        };

        const nextSlide = () => {
            showSlide(currentIndex + 1);
        };

        const previousSlide = () => {
            showSlide(currentIndex - 1);
        };

        const stopAutoplay = () => {
            if (intervalId !== null) {
                window.clearInterval(intervalId);
                intervalId = null;
            }
        };

        const startAutoplay = () => {
            stopAutoplay();

            if (reducedMotion.matches) {
                return;
            }

            intervalId = window.setInterval(
                nextSlide,
                intervalDuration
            );
        };

        previousButton?.addEventListener('click', () => {
            previousSlide();
            startAutoplay();
        });

        nextButton?.addEventListener('click', () => {
            nextSlide();
            startAutoplay();
        });

        indicators.forEach((indicator) => {
            indicator.addEventListener('click', () => {
                const index = Number(
                    indicator.dataset.viIndicator
                );

                if (Number.isInteger(index)) {
                    showSlide(index);
                    startAutoplay();
                }
            });
        });

        hero.addEventListener('keydown', (event) => {
            if (event.key === 'ArrowLeft') {
                event.preventDefault();
                previousSlide();
                startAutoplay();
            }

            if (event.key === 'ArrowRight') {
                event.preventDefault();
                nextSlide();
                startAutoplay();
            }
        });

        const handleMotionChange = () => {
            if (reducedMotion.matches) {
                stopAutoplay();
            } else {
                startAutoplay();
            }
        };

        if (typeof reducedMotion.addEventListener === 'function') {
            reducedMotion.addEventListener(
                'change',
                handleMotionChange
            );
        } else if (typeof reducedMotion.addListener === 'function') {
            reducedMotion.addListener(handleMotionChange);
        }

        showSlide(0);
        startAutoplay();
    });
})();
</script>

