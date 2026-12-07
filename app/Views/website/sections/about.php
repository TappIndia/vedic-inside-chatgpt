<?php
/**
 * VedicInsight — About VedicInsight
 * Independent homepage section.
 * All section styling is contained in this file.
 */
?>

<section id="about" class="vi-about" aria-labelledby="vi-about-title">

    <div class="vi-about__container">

        <!-- LEFT: Vedic artwork -->
        <div class="vi-about__visual">

            <div class="vi-about__art-frame">

                <div class="vi-about__art-inner">

                    <svg
                        class="vi-about__mandala"
                        viewBox="0 0 500 580"
                        xmlns="http://www.w3.org/2000/svg"
                        aria-hidden="true"
                    >
                        <defs>
                            <radialGradient id="vi-about-light">
                                <stop offset="0%" stop-color="var(--color-accent-highlight)" stop-opacity=".3"/>
                                <stop offset="100%" stop-color="var(--color-accent-highlight)" stop-opacity="0"/>
                            </radialGradient>
                        </defs>

                        <circle cx="250" cy="275" r="205" fill="url(#vi-about-light)"/>

                        <g fill="none" stroke="var(--color-accent)" stroke-width="1.2">

                            <circle cx="250" cy="275" r="160"/>
                            <circle cx="250" cy="275" r="145"/>
                            <circle cx="250" cy="275" r="115"/>
                            <circle cx="250" cy="275" r="85"/>
                            <circle cx="250" cy="275" r="48"/>

                            <path d="M250 85V465M60 275H440"/>
                            <path d="M116 141L384 409M384 141L116 409"/>

                            <path d="M250 105L315 275L250 445L185 275Z"/>
                            <path d="M250 145L290 275L250 405L210 275Z"/>

                            <path d="M250 115C285 160 285 205 250 230C215 205 215 160 250 115Z"/>
                            <path d="M250 435C285 390 285 345 250 320C215 345 215 390 250 435Z"/>

                            <path d="M90 275C135 240 180 240 205 275C180 310 135 310 90 275Z"/>
                            <path d="M410 275C365 240 320 240 295 275C320 310 365 310 410 275Z"/>

                            <path d="M155 180L345 370M345 180L155 370"/>

                        </g>

                        <g fill="var(--color-accent-highlight)">
                            <circle cx="250" cy="115" r="5"/>
                            <circle cx="250" cy="435" r="5"/>
                            <circle cx="90" cy="275" r="5"/>
                            <circle cx="410" cy="275" r="5"/>
                            <circle cx="250" cy="275" r="8"/>
                        </g>

                        <g stroke="var(--color-accent)" stroke-width="1" fill="none">
                            <circle cx="250" cy="275" r="185" stroke-dasharray="2 9"/>
                            <circle cx="250" cy="275" r="195" stroke-dasharray="1 12"/>
                        </g>
                    </svg>

                    <div class="vi-about__art-caption">
                        DISCOVER <span></span> UNDERSTAND <span></span> TRANSFORM
                    </div>

                </div>

                <div class="vi-about__inner-border"></div>

            </div>

            <div class="vi-about__decoration vi-about__decoration--top">✧</div>
            <div class="vi-about__decoration vi-about__decoration--bottom">✧</div>

        </div>


        <!-- RIGHT: About content -->
        <div class="vi-about__content">

            <div class="vi-about__eyebrow">
                <span class="vi-about__eyebrow-line"></span>
                THE VEDICINSIGHT APPROACH
            </div>

            <h2 id="vi-about-title" class="vi-about__title">
                Ancient Wisdom.
                <span>Deeper Understanding.</span>
            </h2>

            <div class="vi-about__divider" aria-hidden="true">
                <span></span>
                <i></i>
                <span></span>
            </div>

            <div class="vi-about__description">

                <p>
                    Vedic astrology offers an ancient framework for exploring
                    life's patterns, understanding yourself, and reflecting
                    on the influences that shape your journey.
                </p>

                <p>
                    At VedicInsight, we approach this traditional knowledge
                    through thoughtful interpretation and personalized
                    guidance, making its concepts easier to understand and
                    relate to your own experiences.
                </p>

                <p>
                    Whether you are exploring important life questions or
                    considering a personal decision, our approach encourages
                    deeper reflection and a more meaningful understanding
                    of your path.
                </p>

            </div>

            <a href="#" class="vi-about__button">
                <span>Discover Our Approach</span>

                <svg
                    viewBox="0 0 24 24"
                    width="19"
                    height="19"
                    fill="none"
                    aria-hidden="true"
                >
                    <path
                        d="M5 12H19M12 5L19 12L12 19"
                        stroke="currentColor"
                        stroke-width="1.6"
                        stroke-linecap="round"
                        stroke-linejoin="round"
                    />
                </svg>
            </a>

        </div>

    </div>

</section>


<style>
/* =========================================
   VEDICINSIGHT — ABOUT SECTION
   Independent section styles
========================================= */

.vi-about,
.vi-about * {
    box-sizing: border-box;
}

.vi-about {
    position: relative;
    width: 100%;
    padding: 100px 24px;
    overflow: hidden;
    background: var(--color-section);
    isolation: isolate;
}

.vi-about__container {
    width: 100%;
    max-width: 1200px;
    margin: 0 auto;

    display: grid;
    grid-template-columns: minmax(0, 0.92fr) minmax(0, 1.08fr);
    align-items: center;
    gap: 90px;
}

/* ARTWORK */

.vi-about__visual {
    position: relative;
    width: 100%;
    max-width: 470px;
    margin: 0 auto;
    padding: 10px;
}

.vi-about__art-frame {
    position: relative;
    width: 100%;
    aspect-ratio: 4 / 5;
    padding: 11px;

    overflow: hidden;

    border: 1px solid var(--color-accent);
    border-radius: 240px 240px 8px 8px;

    background: var(--color-surface-elevated);

    box-shadow: 0 25px 65px rgba(0, 0, 0, 0.12);
}

.vi-about__art-inner {
    position: relative;
    width: 100%;
    height: 100%;

    overflow: hidden;

    border: 1px solid var(--color-accent);
    border-radius: 230px 230px 4px 4px;

    background:
        radial-gradient(
            circle at 50% 45%,
            var(--color-accent-soft),
            transparent 70%
        ),
        var(--color-surface);
}

.vi-about__mandala {
    position: absolute;
    top: 46%;
    left: 50%;

    width: 105%;
    height: 85%;

    transform: translate(-50%, -50%);
}

.vi-about__art-caption {
    position: absolute;
    bottom: 9%;
    left: 0;

    width: 100%;
    padding: 0 8px;

    display: flex;
    align-items: center;
    justify-content: center;
    flex-wrap: wrap;
    gap: 9px;

    color: var(--color-text-secondary);

    font-size: 9px;
    font-weight: 600;
    letter-spacing: 2px;
}

.vi-about__art-caption span {
    width: 4px;
    height: 4px;
    border-radius: 50%;
    background: var(--color-accent);
}

.vi-about__inner-border {
    position: absolute;
    inset: 19px;

    border: 1px solid var(--color-accent);
    border-radius: 220px 220px 4px 4px;

    opacity: .5;
    pointer-events: none;
}

.vi-about__decoration {
    position: absolute;
    z-index: 2;

    color: var(--color-accent);
    font-size: 34px;
    line-height: 1;
}

.vi-about__decoration--top {
    top: 0;
    right: 0;
}

.vi-about__decoration--bottom {
    bottom: 0;
    left: 0;
}

/* CONTENT */

.vi-about__content {
    width: 100%;
    max-width: 650px;
}

.vi-about__eyebrow {
    display: flex;
    align-items: center;
    gap: 13px;

    color: var(--color-accent);

    font-size: 11px;
    font-weight: 700;
    letter-spacing: 2.4px;
    line-height: 1.6;
}

.vi-about__eyebrow-line {
    display: block;
    width: 35px;
    height: 1px;
    flex-shrink: 0;
    background: var(--color-accent);
}

.vi-about__title {
    margin: 24px 0 0;

    color: var(--color-text-primary);

    font-family: var(--font-heading);
    font-size: clamp(38px, 4vw, 58px);
    font-weight: 500;
    line-height: 1.16;
    letter-spacing: -1.5px;
}

.vi-about__title span {
    display: block;
    margin-top: 5px;
    color: var(--color-accent);
}

.vi-about__divider {
    width: 150px;
    margin-top: 27px;

    display: flex;
    align-items: center;
    gap: 10px;
}

.vi-about__divider span {
    height: 1px;
    flex: 1;
    background: var(--color-accent);
    opacity: .7;
}

.vi-about__divider i {
    display: block;
    width: 8px;
    height: 8px;

    border: 1px solid var(--color-accent);
    transform: rotate(45deg);
}

.vi-about__description {
    margin-top: 27px;
}

.vi-about__description p {
    margin: 0 0 19px;

    color: var(--color-text-secondary);

    font-family: var(--font-body);
    font-size: 16px;
    font-weight: 400;
    line-height: 1.85;
}

/* CTA */

.vi-about__button {
    display: inline-flex;
    align-items: center;
    justify-content: center;
    gap: 18px;

    min-height: 54px;
    margin-top: 12px;
    padding: 0 25px;

    border: 1px solid var(--color-accent);
    background: var(--color-accent);
    color: var(--color-page);

    text-decoration: none;

    font-family: var(--font-body);
    font-size: 13px;
    font-weight: 600;
    letter-spacing: .3px;

    transition:
        background .25s ease,
        color .25s ease;
}

.vi-about__button:hover {
    background: transparent;
    color: var(--color-text-primary);
}

.vi-about__button:focus-visible {
    outline: 2px solid var(--color-accent);
    outline-offset: 4px;
}

/* TABLET */

@media (max-width: 1024px) {
    .vi-about {
        padding: 80px 28px;
    }

    .vi-about__container {
        grid-template-columns: minmax(0, .9fr) minmax(0, 1.1fr);
        gap: 45px;
    }

    .vi-about__visual {
        max-width: 390px;
    }

    .vi-about__title {
        font-size: clamp(36px, 4.5vw, 48px);
    }
}

/* MOBILE */

@media (max-width: 760px) {
    .vi-about {
        padding: 65px 22px;
    }

    .vi-about__container {
        grid-template-columns: minmax(0, 1fr);
        gap: 48px;
    }

    .vi-about__visual {
        width: 100%;
        max-width: 350px;
    }

    .vi-about__content {
        max-width: 600px;
        margin: 0 auto;
    }

    .vi-about__title {
        font-size: clamp(37px, 8vw, 48px);
    }

    .vi-about__description p {
        font-size: 15px;
    }
}

@media (max-width: 420px) {
    .vi-about {
        padding: 55px 18px;
    }

    .vi-about__visual {
        max-width: 300px;
    }

    .vi-about__eyebrow {
        font-size: 9px;
        letter-spacing: 1.5px;
    }

    .vi-about__title {
        font-size: 36px;
    }

    .vi-about__art-caption {
        font-size: 7px;
        letter-spacing: 1px;
        gap: 6px;
    }

    .vi-about__button {
        width: 100%;
    }
}

@media (prefers-reduced-motion: reduce) {
    .vi-about__button {
        transition: none;
    }
}
</style>
