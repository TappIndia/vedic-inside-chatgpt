<?php
/**
 * VedicInsight — Testimonials Section
 *
 * Section: 10 of 13
 * File: app/Views/website/sections/testimonials.php
 *
 * Content status:
 * No approved customer testimonials supplied.
 * Displays an intentional pending-testimonials state.
 *
 * Architecture:
 * - Independent section markup
 * - Locally scoped CSS
 * - No unnecessary JavaScript
 */
?>

<section
    id="testimonials"
    class="vi-testimonials"
    aria-labelledby="vi-testimonials-heading"
>
    <div class="vi-testimonials__container">

        <!-- Section Heading -->
        <header class="vi-testimonials__header">

            <div class="vi-testimonials__eyebrow">
                <span class="vi-testimonials__ornament" aria-hidden="true"></span>

                <span>VOICES OF EXPERIENCE</span>

                <span class="vi-testimonials__ornament" aria-hidden="true"></span>
            </div>

            <h2
                id="vi-testimonials-heading"
                class="vi-testimonials__title"
            >
                Experiences That
                <span>Matter</span>
            </h2>

            <p class="vi-testimonials__description">
                Every consultation is an opportunity for reflection,
                understanding and meaningful guidance.
            </p>

        </header>

        <!-- Testimonials Pending State -->
        <div class="vi-testimonials__content">

            <div class="vi-testimonials__decor vi-testimonials__decor--top"
                 aria-hidden="true"></div>

            <div class="vi-testimonials__pending">

                <!-- Decorative Celestial Symbol -->
                <div
                    class="vi-testimonials__symbol"
                    aria-hidden="true"
                >
                    <span class="vi-testimonials__symbol-inner">
                        ✧
                    </span>
                </div>

                <div class="vi-testimonials__pending-label">
                    A SPACE FOR REAL EXPERIENCES
                </div>

                <h3 class="vi-testimonials__pending-title">
                    Your Experience Matters
                </h3>

                <p class="vi-testimonials__pending-description">
                    Customer testimonials will be featured here once approved.
                    We believe that genuine experiences and honest feedback
                    deserve to be shared with care.
                </p>

                <div class="vi-testimonials__divider">
                    <span></span>
                    <i aria-hidden="true"></i>
                    <span></span>
                </div>

                <p class="vi-testimonials__closing">
                    Rooted in wisdom. Guided by understanding.
                </p>

            </div>

            <div class="vi-testimonials__decor vi-testimonials__decor--bottom"
                 aria-hidden="true"></div>

        </div>

    </div>
</section>

<style>
/* =========================================================
   VEDICINSIGHT — TESTIMONIALS
   All styles are scoped to .vi-testimonials
========================================================= */

.vi-testimonials {
    --vi-testimonials-navy: #0B1220;
    --vi-testimonials-blue: #14233B;
    --vi-testimonials-gold: #C5A15B;
    --vi-testimonials-champagne: #E5CC91;
    --vi-testimonials-ivory: #F7F3EA;
    --vi-testimonials-muted: #B9B2A5;

    position: relative;
    isolation: isolate;
    overflow: hidden;

    padding: clamp(76px, 9vw, 118px) 24px;

    background:
        radial-gradient(
            ellipse at 50% 48%,
            rgba(39, 61, 91, 0.28),
            transparent 58%
        ),
        linear-gradient(
            145deg,
            var(--vi-testimonials-navy),
            var(--vi-testimonials-blue) 55%,
            var(--vi-testimonials-navy)
        );

    color: var(--vi-text-primary, var(--vi-testimonials-ivory));
}

/* Subtle celestial background texture */

.vi-testimonials::before,
.vi-testimonials::after {
    position: absolute;
    z-index: -1;
    content: "";
    pointer-events: none;
    border-radius: 50%;
}

.vi-testimonials::before {
    width: 440px;
    height: 440px;
    top: -260px;
    left: -180px;

    border: 1px solid rgba(197, 161, 91, 0.12);

    box-shadow:
        0 0 0 35px rgba(197, 161, 91, 0.025),
        0 0 0 75px rgba(197, 161, 91, 0.018);
}

.vi-testimonials::after {
    width: 380px;
    height: 380px;
    right: -190px;
    bottom: -240px;

    border: 1px solid rgba(197, 161, 91, 0.12);

    box-shadow:
        0 0 0 35px rgba(197, 161, 91, 0.025),
        0 0 0 75px rgba(197, 161, 91, 0.018);
}

/* Main Container */

.vi-testimonials__container {
    width: 100%;
    max-width: 1180px;
    margin-inline: auto;
}

/* Heading */

.vi-testimonials__header {
    max-width: 760px;
    margin: 0 auto 52px;
    text-align: center;
}

.vi-testimonials__eyebrow {
    display: flex;
    align-items: center;
    justify-content: center;
    gap: 15px;

    margin-bottom: 20px;

    color: var(--vi-testimonials-gold);

    font-family: var(--vi-font-body, Inter, sans-serif);
    font-size: 10px;
    font-weight: 700;
    letter-spacing: 3px;
}

.vi-testimonials__ornament {
    display: block;
    width: 38px;
    height: 1px;

    background: linear-gradient(
        90deg,
        transparent,
        var(--vi-testimonials-gold)
    );
}

.vi-testimonials__ornament:last-child {
    transform: rotate(180deg);
}

.vi-testimonials__title {
    margin: 0;

    color: var(--vi-text-primary, var(--vi-testimonials-ivory));

    font-family: var(--vi-font-heading, "Cormorant Garamond", serif);
    font-size: clamp(39px, 5.5vw, 61px);
    font-weight: 600;
    line-height: 1.08;
    letter-spacing: -1px;
}

.vi-testimonials__title span {
    display: block;

    color: var(--vi-testimonials-champagne);

    font-style: italic;
}

.vi-testimonials__description {
    max-width: 580px;
    margin: 19px auto 0;

    color: var(--vi-text-secondary, var(--vi-testimonials-muted));

    font-family: var(--vi-font-body, Inter, sans-serif);
    font-size: 14px;
    line-height: 1.9;
}

/* Pending Testimonials Panel */

.vi-testimonials__content {
    position: relative;

    max-width: 900px;
    min-height: 345px;

    display: flex;
    align-items: center;
    justify-content: center;

    margin-inline: auto;
    padding: 45px 30px;

    border: 1px solid rgba(197, 161, 91, 0.32);
    border-radius: 5px;

    background:
        radial-gradient(
            circle at 50% 40%,
            rgba(197, 161, 91, 0.075),
            transparent 58%
        ),
        linear-gradient(
            135deg,
            rgba(20, 35, 59, 0.96),
            rgba(11, 18, 32, 0.98)
        );

    box-shadow:
        0 20px 60px rgba(0, 0, 0, 0.2),
        inset 0 0 35px rgba(197, 161, 91, 0.025);
}

.vi-testimonials__pending {
    position: relative;
    z-index: 2;

    width: 100%;
    max-width: 570px;

    text-align: center;
}

/* Celestial Symbol */

.vi-testimonials__symbol {
    width: 62px;
    height: 62px;

    display: flex;
    align-items: center;
    justify-content: center;

    margin: 0 auto 24px;

    border: 1px solid rgba(197, 161, 91, 0.6);
    border-radius: 50%;

    background: rgba(197, 161, 91, 0.07);

    box-shadow:
        0 0 25px rgba(197, 161, 91, 0.09),
        inset 0 0 15px rgba(197, 161, 91, 0.06);
}

.vi-testimonials__symbol-inner {
    color: var(--vi-testimonials-champagne);
    font-family: Georgia, serif;
    font-size: 36px;
    line-height: 1;
}

/* Pending Text */

.vi-testimonials__pending-label {
    margin-bottom: 13px;

    color: var(--vi-testimonials-gold);

    font-family: var(--vi-font-body, Inter, sans-serif);
    font-size: 9px;
    font-weight: 700;
    letter-spacing: 2.8px;
}

.vi-testimonials__pending-title {
    margin: 0;

    color: var(--vi-testimonials-ivory);

    font-family: var(--vi-font-heading, "Cormorant Garamond", serif);
    font-size: clamp(28px, 4vw, 39px);
    font-weight: 600;
    line-height: 1.2;
}

.vi-testimonials__pending-description {
    max-width: 500px;
    margin: 16px auto 0;

    color: var(--vi-testimonials-muted);

    font-family: var(--vi-font-body, Inter, sans-serif);
    font-size: 13px;
    line-height: 1.9;
}

/* Ornamental Divider */

.vi-testimonials__divider {
    display: flex;
    align-items: center;
    justify-content: center;
    gap: 12px;

    width: 150px;
    margin: 26px auto 20px;
}

.vi-testimonials__divider span {
    flex: 1;
    height: 1px;

    background: linear-gradient(
        90deg,
        transparent,
        var(--vi-testimonials-gold)
    );
}

.vi-testimonials__divider span:last-child {
    transform: rotate(180deg);
}

.vi-testimonials__divider i {
    width: 7px;
    height: 7px;

    display: block;

    border: 1px solid var(--vi-testimonials-champagne);
    transform: rotate(45deg);
}

.vi-testimonials__closing {
    margin: 0;

    color: var(--vi-testimonials-champagne);

    font-family: var(--vi-font-heading, "Cormorant Garamond", serif);
    font-size: 18px;
    font-style: italic;
    letter-spacing: 0.3px;
}

/* Decorative Corner Details */

.vi-testimonials__decor {
    position: absolute;
    width: 24px;
    height: 24px;

    border-color: rgba(197, 161, 91, 0.7);
    border-style: solid;

    pointer-events: none;
}

.vi-testimonials__decor--top {
    top: 13px;
    left: 13px;

    border-width: 1px 0 0 1px;
}

.vi-testimonials__decor--bottom {
    right: 13px;
    bottom: 13px;

    border-width: 0 1px 1px 0;
}

/* Tablet */

@media (max-width: 768px) {
    .vi-testimonials {
        padding: 76px 22px;
    }

    .vi-testimonials__header {
        margin-bottom: 38px;
    }

    .vi-testimonials__content {
        min-height: 330px;
        padding: 40px 25px;
    }
}

/* Mobile */

@media (max-width: 480px) {
    .vi-testimonials {
        padding: 66px 17px;
    }

    .vi-testimonials__eyebrow {
        gap: 9px;
        font-size: 9px;
        letter-spacing: 2px;
    }

    .vi-testimonials__ornament {
        width: 23px;
    }

    .vi-testimonials__title {
        font-size: 42px;
    }

    .vi-testimonials__description {
        max-width: 330px;
        font-size: 13px;
    }

    .vi-testimonials__content {
        min-height: 355px;
        padding: 35px 19px;
    }

    .vi-testimonials__symbol {
        width: 55px;
        height: 55px;
        margin-bottom: 20px;
    }

    .vi-testimonials__pending-label {
        font-size: 8px;
        letter-spacing: 2px;
    }

    .vi-testimonials__pending-title {
        font-size: 30px;
    }

    .vi-testimonials__pending-description {
        font-size: 12px;
        line-height: 1.85;
    }

    .vi-testimonials__closing {
        font-size: 16px;
    }
}

/* Reduced Motion */

@media (prefers-reduced-motion: reduce) {
    .vi-testimonials,
    .vi-testimonials * {
        scroll-behavior: auto !important;
        animation: none !important;
        transition: none !important;
    }
}
</style>
