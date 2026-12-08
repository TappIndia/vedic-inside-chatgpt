<?php
/**
 * VedicInsight — How It Works
 *
 * Multilingual homepage section.
 * English and Hindi translations are maintained in Website.php.
 * Section-specific CSS remains local to this file.
 */
?>

<section id="how-it-works" class="vi-how" aria-labelledby="vi-how-title">

    <div class="vi-how__ornament vi-how__ornament--left" aria-hidden="true"></div>
    <div class="vi-how__ornament vi-how__ornament--right" aria-hidden="true"></div>

    <div class="vi-how__container">

        <!-- Section Heading -->
        <header class="vi-how__header">

            <div class="vi-how__eyebrow">
                <span class="vi-how__eyebrow-line"></span>
                <span><?= esc(lang('Website.how_eyebrow')) ?></span>
                <span class="vi-how__eyebrow-line"></span>
            </div>

            <h2 id="vi-how-title" class="vi-how__title">
                <?= esc(lang('Website.how_title_first')) ?>
                <span><?= esc(lang('Website.how_title_highlight')) ?></span>
            </h2>

            <p class="vi-how__description">
                <?= esc(lang('Website.how_description')) ?>
            </p>

            <div class="vi-how__divider" aria-hidden="true">
                <span></span>
                <i>✧</i>
                <span></span>
            </div>

        </header>


        <!-- Four Step Process -->
        <div class="vi-how__steps">

            <!-- Step 01 -->
            <article class="vi-how__step">

                <div class="vi-how__step-top">
                    <span class="vi-how__number">01</span>
                    <div class="vi-how__connector" aria-hidden="true"></div>
                </div>

                <div class="vi-how__icon-wrap">
                    <svg viewBox="0 0 64 64"
                         fill="none"
                         xmlns="http://www.w3.org/2000/svg"
                         aria-hidden="true">

                        <circle cx="32" cy="32" r="25"
                                stroke="currentColor"
                                stroke-width="1.3"
                                stroke-dasharray="2 4"/>

                        <circle cx="32" cy="32" r="17"
                                stroke="currentColor"
                                stroke-width="1.5"/>

                        <path d="M32 15V49M15 32H49"
                              stroke="currentColor"
                              stroke-width="1.3"
                              stroke-linecap="round"/>

                        <path d="M32 21L37 32L32 43L27 32L32 21Z"
                              stroke="currentColor"
                              stroke-width="1.6"
                              stroke-linejoin="round"/>

                        <circle cx="32" cy="32" r="2.5"
                                fill="currentColor"/>

                        <path d="M32 4V9M32 55V60M4 32H9M55 32H60"
                              stroke="currentColor"
                              stroke-width="1.5"
                              stroke-linecap="round"/>

                    </svg>
                </div>

                <h3 class="vi-how__step-title">
                    <?= esc(lang('Website.how_step_1_title')) ?>
                </h3>

                <p class="vi-how__step-description">
                    <?= esc(lang('Website.how_step_1_description')) ?>
                </p>

            </article>


            <!-- Step 02 -->
            <article class="vi-how__step">

                <div class="vi-how__step-top">
                    <span class="vi-how__number">02</span>
                    <div class="vi-how__connector" aria-hidden="true"></div>
                </div>

                <div class="vi-how__icon-wrap">
                    <svg viewBox="0 0 64 64"
                         fill="none"
                         xmlns="http://www.w3.org/2000/svg"
                         aria-hidden="true">

                        <rect x="17" y="12"
                              width="30" height="40"
                              rx="3"
                              stroke="currentColor"
                              stroke-width="1.6"/>

                        <path d="M24 22H40M24 29H40M24 36H34"
                              stroke="currentColor"
                              stroke-width="1.5"
                              stroke-linecap="round"/>

                        <circle cx="40" cy="43" r="8"
                                fill="#14233B"
                                stroke="currentColor"
                                stroke-width="1.6"/>

                        <path d="M36.5 43L39 45.5L44 40.5"
                              stroke="currentColor"
                              stroke-width="1.7"
                              stroke-linecap="round"
                              stroke-linejoin="round"/>

                        <path d="M25 7H39"
                              stroke="currentColor"
                              stroke-width="1.5"
                              stroke-linecap="round"/>

                    </svg>
                </div>

                <h3 class="vi-how__step-title">
                    <?= esc(lang('Website.how_step_2_title')) ?>
                </h3>

                <p class="vi-how__step-description">
                    <?= esc(lang('Website.how_step_2_description')) ?>
                </p>

            </article>


            <!-- Step 03 -->
            <article class="vi-how__step">

                <div class="vi-how__step-top">
                    <span class="vi-how__number">03</span>
                    <div class="vi-how__connector" aria-hidden="true"></div>
                </div>

                <div class="vi-how__icon-wrap">
                    <svg viewBox="0 0 64 64"
                         fill="none"
                         xmlns="http://www.w3.org/2000/svg"
                         aria-hidden="true">

                        <circle cx="32" cy="22" r="9"
                                stroke="currentColor"
                                stroke-width="1.7"/>

                        <path d="M15 51C15 41.6 22.6 34 32 34C41.4 34 49 41.6 49 51"
                              stroke="currentColor"
                              stroke-width="1.7"
                              stroke-linecap="round"/>

                        <path d="M9 17L12 20L15 17M49 17L52 20L55 17"
                              stroke="currentColor"
                              stroke-width="1.4"
                              stroke-linecap="round"
                              stroke-linejoin="round"/>

                        <circle cx="32" cy="5" r="2"
                                fill="currentColor"/>

                        <path d="M32 2V8M5 32H9M55 32H59"
                              stroke="currentColor"
                              stroke-width="1.2"
                              stroke-linecap="round"/>

                    </svg>
                </div>

                <h3 class="vi-how__step-title">
                    <?= esc(lang('Website.how_step_3_title')) ?>
                </h3>

                <p class="vi-how__step-description">
                    <?= esc(lang('Website.how_step_3_description')) ?>
                </p>

            </article>


            <!-- Step 04 -->
            <article class="vi-how__step">

                <div class="vi-how__step-top">
                    <span class="vi-how__number">04</span>

                    <div class="vi-how__connector vi-how__connector--last"
                         aria-hidden="true"></div>
                </div>

                <div class="vi-how__icon-wrap">
                    <svg viewBox="0 0 64 64"
                         fill="none"
                         xmlns="http://www.w3.org/2000/svg"
                         aria-hidden="true">

                        <path d="M32 7L35.5 20.5L49 24L35.5 27.5L32 41L28.5 27.5L15 24L28.5 20.5L32 7Z"
                              stroke="currentColor"
                              stroke-width="1.6"
                              stroke-linejoin="round"/>

                        <path d="M48 38L50 45L57 47L50 49L48 56L46 49L39 47L46 45L48 38Z"
                              stroke="currentColor"
                              stroke-width="1.3"
                              stroke-linejoin="round"/>

                        <path d="M13 38L15 43L20 45L15 47L13 52L11 47L6 45L11 43L13 38Z"
                              stroke="currentColor"
                              stroke-width="1.3"
                              stroke-linejoin="round"/>

                        <circle cx="32" cy="24" r="3"
                                fill="currentColor"/>

                    </svg>
                </div>

                <h3 class="vi-how__step-title">
                    <?= esc(lang('Website.how_step_4_title')) ?>
                </h3>

                <p class="vi-how__step-description">
                    <?= esc(lang('Website.how_step_4_description')) ?>
                </p>

            </article>

        </div>

    </div>

</section>


<style>

/* =========================================
   VEDICINSIGHT — HOW IT WORKS
========================================= */

.vi-how {
    --vi-how-gold: #C5A15B;
    --vi-how-champagne: #E5CC91;
    --vi-how-navy: #0B1220;
    --vi-how-blue: #14233B;
    --vi-how-muted: #B9B2A5;

    position: relative;
    isolation: isolate;
    overflow: hidden;

    padding: 100px 24px 110px;

    background:
        radial-gradient(
            ellipse at 50% 0%,
            rgba(37, 65, 101, 0.30),
            transparent 60%
        ),
        linear-gradient(
            180deg,
            var(--vi-how-blue),
            var(--vi-how-navy) 85%
        );

    color: #F7F3EA;
}


/* Decorative background */

.vi-how__ornament {
    position: absolute;
    z-index: -1;

    top: 50%;
    width: 240px;
    height: 240px;

    border: 1px solid rgba(197, 161, 91, 0.10);
    border-radius: 50%;

    transform: translateY(-50%);
    pointer-events: none;
}

.vi-how__ornament::before,
.vi-how__ornament::after {
    content: "";

    position: absolute;
    inset: 20px;

    border: 1px solid rgba(197, 161, 91, 0.10);
    border-radius: 50%;

    transform: rotate(45deg) scaleX(0.7);
}

.vi-how__ornament::after {
    transform: rotate(-45deg) scaleX(0.7);
}

.vi-how__ornament--left {
    left: -155px;
}

.vi-how__ornament--right {
    right: -155px;
}


/* Main container */

.vi-how__container {
    position: relative;
    max-width: 1200px;
    margin: 0 auto;
}


/* Heading */

.vi-how__header {
    max-width: 700px;
    margin: 0 auto 70px;
    text-align: center;
}

.vi-how__eyebrow {
    display: flex;
    align-items: center;
    justify-content: center;
    gap: 14px;

    margin-bottom: 17px;

    color: var(--vi-how-gold);

    font-family: Inter, sans-serif;
    font-size: 11px;
    font-weight: 600;
    letter-spacing: 3px;
}

.vi-how__eyebrow-line {
    width: 35px;
    height: 1px;

    background: linear-gradient(
        90deg,
        transparent,
        var(--vi-how-gold)
    );
}

.vi-how__eyebrow-line:last-child {
    transform: rotate(180deg);
}

.vi-how__title {
    margin: 0;

    font-family: "Cormorant Garamond", serif;
    font-size: clamp(42px, 5vw, 62px);
    font-weight: 600;
    line-height: 1.1;

    color: #F7F3EA;
}

.vi-how__title span {
    color: var(--vi-how-champagne);
}

.vi-how__description {
    max-width: 570px;
    margin: 17px auto 0;

    color: var(--vi-how-muted);

    font-family: Inter, sans-serif;
    font-size: 14px;
    line-height: 1.9;
}

.vi-how__divider {
    display: flex;
    align-items: center;
    justify-content: center;
    gap: 12px;

    margin-top: 25px;

    color: var(--vi-how-gold);
}

.vi-how__divider span {
    width: 45px;
    height: 1px;

    background: linear-gradient(
        90deg,
        transparent,
        var(--vi-how-gold)
    );
}

.vi-how__divider span:last-child {
    transform: rotate(180deg);
}

.vi-how__divider i {
    font-size: 17px;
    font-style: normal;
}


/* Four-step layout */

.vi-how__steps {
    display: grid;
    grid-template-columns: repeat(4, minmax(0, 1fr));
    position: relative;
}


/* Individual step */

.vi-how__step {
    position: relative;
    min-width: 0;
    padding: 0 22px;
    text-align: center;
}


/* Number and connector */

.vi-how__step-top {
    position: relative;

    display: flex;
    justify-content: center;
    align-items: center;

    height: 42px;
    margin-bottom: 28px;
}

.vi-how__number {
    position: relative;
    z-index: 2;

    display: flex;
    align-items: center;
    justify-content: center;

    width: 39px;
    height: 39px;

    border: 1px solid var(--vi-how-champagne);
    border-radius: 50%;

    background: linear-gradient(
        145deg,
        #F0D99D,
        #B88B3E
    );

    color: var(--vi-how-navy);

    font-family: "Cormorant Garamond", serif;
    font-size: 20px;
    font-weight: 700;

    box-shadow: 0 0 0 5px rgba(197, 161, 91, 0.08);
}

.vi-how__connector {
    position: absolute;
    z-index: 1;

    left: calc(50% + 22px);
    top: 50%;

    width: calc(100% - 1px);
    height: 1px;

    background: linear-gradient(
        90deg,
        rgba(197, 161, 91, 0.9),
        rgba(197, 161, 91, 0.22)
    );
}

.vi-how__connector::after {
    content: "";

    position: absolute;
    right: 0;
    top: -2px;

    width: 5px;
    height: 5px;

    border-radius: 50%;
    background: var(--vi-how-champagne);
}

.vi-how__connector--last {
    display: none;
}


/* Icon */

.vi-how__icon-wrap {
    display: flex;
    align-items: center;
    justify-content: center;

    width: 86px;
    height: 86px;

    margin: 0 auto 23px;

    border: 1px solid rgba(197, 161, 91, 0.38);
    border-radius: 50%;

    background:
        radial-gradient(
            circle,
            rgba(197, 161, 91, 0.12),
            rgba(20, 35, 59, 0.25)
        );

    color: var(--vi-how-champagne);

    transition:
        transform 0.35s ease,
        border-color 0.35s ease,
        background 0.35s ease,
        box-shadow 0.35s ease;
}

.vi-how__icon-wrap svg {
    width: 49px;
    height: 49px;
}

.vi-how__step:hover .vi-how__icon-wrap {
    transform: translateY(-5px);

    border-color: var(--vi-how-champagne);

    background:
        radial-gradient(
            circle,
            rgba(197, 161, 91, 0.20),
            rgba(20, 35, 59, 0.4)
        );

    box-shadow: 0 8px 28px rgba(197, 161, 91, 0.10);
}


/* Step content */

.vi-how__step-title {
    max-width: 230px;
    min-height: 58px;

    margin: 0 auto 10px;

    color: var(--vi-how-champagne);

    font-family: "Cormorant Garamond", serif;
    font-size: 23px;
    font-weight: 600;
    line-height: 1.25;
}

.vi-how__step-description {
    max-width: 245px;
    margin: 0 auto;

    color: var(--vi-how-muted);

    font-family: Inter, sans-serif;
    font-size: 12.5px;
    line-height: 1.9;
}


/* Tablet */

@media (max-width: 900px) {

    .vi-how {
        padding: 85px 24px;
    }

    .vi-how__header {
        margin-bottom: 55px;
    }

    .vi-how__steps {
        grid-template-columns: repeat(2, minmax(0, 1fr));
        row-gap: 55px;

        max-width: 700px;
        margin: 0 auto;
    }

    .vi-how__step {
        padding: 0 18px;
    }

    .vi-how__step:nth-child(2) .vi-how__connector {
        display: none;
    }

    .vi-how__step-title {
        min-height: auto;
        margin-bottom: 12px;
    }

}


/* Mobile */

@media (max-width: 600px) {

    .vi-how {
        padding: 70px 22px 75px;
    }

    .vi-how__header {
        margin-bottom: 43px;
    }

    .vi-how__eyebrow {
        font-size: 9px;
        letter-spacing: 2px;
        gap: 9px;
    }

    .vi-how__eyebrow-line {
        width: 23px;
    }

    .vi-how__title {
        font-size: 43px;
    }

    .vi-how__description {
        max-width: 340px;
        font-size: 13px;
    }

    .vi-how__steps {
        display: flex;
        flex-direction: column;
        gap: 0;
        max-width: 430px;
    }

    .vi-how__step {
        display: grid;

        grid-template-columns: 54px 76px minmax(0, 1fr);
        grid-template-rows: auto;

        column-gap: 14px;
        padding: 0 0 38px;

        text-align: left;
    }

    .vi-how__step:last-child {
        padding-bottom: 0;
    }

    .vi-how__step-top {
        grid-column: 1;
        grid-row: 1 / 4;

        align-self: stretch;

        height: auto;
        min-height: 120px;

        margin: 0;

        align-items: flex-start;
        justify-content: center;
    }

    .vi-how__number {
        width: 39px;
        height: 39px;
        font-size: 19px;
    }

    .vi-how__connector {
        display: block !important;

        left: 50%;
        top: 43px;

        width: 1px;
        height: calc(100% + 38px);

        background: linear-gradient(
            180deg,
            var(--vi-how-gold),
            rgba(197, 161, 91, 0.15)
        );
    }

    .vi-how__connector::after {
        display: none;
    }

    .vi-how__step:last-child .vi-how__connector {
        display: none !important;
    }

    .vi-how__icon-wrap {
        grid-column: 2;
        grid-row: 1;

        width: 67px;
        height: 67px;

        margin: 0;
    }

    .vi-how__icon-wrap svg {
        width: 39px;
        height: 39px;
    }

    .vi-how__step-title {
        grid-column: 3;
        grid-row: 1;

        align-self: center;

        max-width: none;
        min-height: auto;

        margin: 0;
        font-size: 21px;
    }

    .vi-how__step-description {
        grid-column: 2 / 4;
        grid-row: 2;

        max-width: none;

        margin: 13px 0 0;

        font-size: 12px;
        line-height: 1.8;
    }

    .vi-how__ornament {
        width: 150px;
        height: 150px;
    }

}


/* Small mobile screens */

@media (max-width: 380px) {

    .vi-how {
        padding-right: 16px;
        padding-left: 16px;
    }

    .vi-how__step {
        grid-template-columns: 44px 62px minmax(0, 1fr);
        column-gap: 10px;
    }

    .vi-how__icon-wrap {
        width: 59px;
        height: 59px;
    }

    .vi-how__icon-wrap svg {
        width: 35px;
        height: 35px;
    }

    .vi-how__step-title {
        font-size: 19px;
    }

}


/* Hindi typography */

html[lang="hi"] .vi-how__eyebrow,
html[lang="hi"] .vi-how__description,
html[lang="hi"] .vi-how__step-description {
    font-family: "Noto Sans Devanagari", sans-serif;
    letter-spacing: normal;
}

html[lang="hi"] .vi-how__title,
html[lang="hi"] .vi-how__step-title,
html[lang="hi"] .vi-how__number {
    font-family: "Noto Sans Devanagari", sans-serif;
}


/* Reduced motion */

@media (prefers-reduced-motion: reduce) {

    .vi-how__icon-wrap {
        transition: none;
    }

    .vi-how__step:hover .vi-how__icon-wrap {
        transform: none;
    }

}

</style>
