
<?php
/**
 * VedicInsight — Final Call To Action
 *
 * Homepage Section 12 of 13
 * Independent section view.
 */
?>

<section id="vi-final-cta" class="vi-final-cta relative overflow-hidden">

    <!-- Decorative background -->
    <div class="vi-final-cta__background" aria-hidden="true">
        <div class="vi-final-cta__glow"></div>
        <div class="vi-final-cta__mandala">
            <svg viewBox="0 0 400 400" fill="none"
                 xmlns="http://www.w3.org/2000/svg">
                <circle cx="200" cy="200" r="178"/>
                <circle cx="200" cy="200" r="151"/>
                <circle cx="200" cy="200" r="119"/>
                <circle cx="200" cy="200" r="85"/>

                <g transform="translate(200 200)">
                    <?php for ($i = 0; $i < 12; $i++): ?>
                        <g transform="rotate(<?= $i * 30 ?>)">
                            <path d="M0 -178 C32 -145 32 -112 0 -85
                                     C-32 -112 -32 -145 0 -178Z"/>
                            <path d="M0 -151 C17 -128 17 -105 0 -85
                                     C-17 -105 -17 -128 0 -151Z"/>
                        </g>
                    <?php endfor; ?>
                </g>

                <path d="M200 72 L328 200 L200 328 L72 200 Z"/>
                <path d="M200 115 L285 200 L200 285 L115 200 Z"/>
                <circle cx="200" cy="200" r="12"/>
            </svg>
        </div>
        <div class="vi-final-cta__orb vi-final-cta__orb--one"></div>
        <div class="vi-final-cta__orb vi-final-cta__orb--two"></div>
    </div>

    <div class="vi-final-cta__container">

        <!-- Top ornamental separator -->
        <div class="vi-final-cta__ornament" aria-hidden="true">
            <span></span>
            <svg viewBox="0 0 40 40" fill="none">
                <path d="M20 3L24 16L37 20L24 24L20 37L16 24L3 20L16 16Z"/>
                <circle cx="20" cy="20" r="4"/>
            </svg>
            <span></span>
        </div>

        <!-- Main content -->
        <div class="vi-final-cta__content">

            <div class="vi-final-cta__eyebrow">
                <span class="vi-final-cta__eyebrow-line"></span>
                <span>YOUR JOURNEY TOWARDS CLARITY</span>
                <span class="vi-final-cta__eyebrow-line"></span>
            </div>

            <h2 class="vi-final-cta__heading">
                Take the First Step Towards
                <span>Deeper Understanding</span>
            </h2>

            <p class="vi-final-cta__description">
                Explore how Vedic astrology can offer thoughtful
                perspectives on life's important questions and help
                you understand your path with greater clarity.
            </p>

            <!-- CTA buttons -->
            <div class="vi-final-cta__actions">

                <a href="#services"
                   class="vi-final-cta__button vi-final-cta__button--primary">

                    <span>Explore Our Services</span>

                    <svg viewBox="0 0 24 24" fill="none"
                         aria-hidden="true">
                        <path d="M5 12H19M12 5L19 12L12 19"
                              stroke="currentColor"
                              stroke-width="1.7"
                              stroke-linecap="round"
                              stroke-linejoin="round"/>
                    </svg>

                </a>

                <a href="#contact"
                   class="vi-final-cta__button vi-final-cta__button--secondary">

                    <span>Book a Consultation</span>

                    <svg viewBox="0 0 24 24" fill="none"
                         aria-hidden="true">
                        <path d="M7 3V6M17 3V6M4 10H20M5 5H19
                                 A1 1 0 0 1 20 6V20H4V6
                                 A1 1 0 0 1 5 5Z"
                              stroke="currentColor"
                              stroke-width="1.5"
                              stroke-linecap="round"
                              stroke-linejoin="round"/>
                    </svg>

                </a>

            </div>

            <div class="vi-final-cta__brand">
                <span>DISCOVER</span>
                <i></i>
                <span>UNDERSTAND</span>
                <i></i>
                <span>TRANSFORM</span>
            </div>

        </div>

        <!-- Bottom ornamental separator -->
        <div class="vi-final-cta__ornament vi-final-cta__ornament--bottom"
             aria-hidden="true">
            <span></span>
            <svg viewBox="0 0 40 40" fill="none">
                <path d="M20 3L24 16L37 20L24 24L20 37L16 24L3 20L16 16Z"/>
                <circle cx="20" cy="20" r="4"/>
            </svg>
            <span></span>
        </div>

    </div>

</section>

<style>
/* ==========================================
   VEDICINSIGHT — FINAL CTA
========================================== */

#vi-final-cta {
    --vi-cta-gold: #C5A15B;
    --vi-cta-champagne: #E5CC91;
    --vi-cta-navy: #0B1220;
    --vi-cta-blue: #14233B;

    position: relative;
    isolation: isolate;
    overflow: hidden;
    padding: 100px 24px;
    background:
        radial-gradient(
            ellipse at 50% 45%,
            rgba(31, 54, 83, 0.72) 0%,
            transparent 65%
        ),
        linear-gradient(
            125deg,
            var(--vi-cta-navy),
            var(--vi-cta-blue),
            var(--vi-cta-navy)
        );
    color: #F7F3EA;
}

/* Background decoration */

#vi-final-cta .vi-final-cta__background {
    position: absolute;
    inset: 0;
    z-index: -1;
    overflow: hidden;
    pointer-events: none;
}

#vi-final-cta .vi-final-cta__glow {
    position: absolute;
    width: 650px;
    height: 450px;
    top: 50%;
    left: 50%;
    transform: translate(-50%, -50%);
    border-radius: 50%;
    background: radial-gradient(
        ellipse,
        rgba(197, 161, 91, 0.13),
        rgba(197, 161, 91, 0.035) 48%,
        transparent 72%
    );
}

#vi-final-cta .vi-final-cta__mandala {
    position: absolute;
    width: min(560px, 85vw);
    aspect-ratio: 1;
    top: 50%;
    left: 50%;
    transform: translate(-50%, -50%);
    opacity: 0.105;
}

#vi-final-cta .vi-final-cta__mandala svg {
    width: 100%;
    height: 100%;
    stroke: var(--vi-cta-champagne);
    stroke-width: 0.8;
}

#vi-final-cta .vi-final-cta__orb {
    position: absolute;
    width: 300px;
    height: 300px;
    border-radius: 50%;
    filter: blur(90px);
    opacity: 0.12;
}

#vi-final-cta .vi-final-cta__orb--one {
    top: -180px;
    left: -100px;
    background: #C5A15B;
}

#vi-final-cta .vi-final-cta__orb--two {
    bottom: -200px;
    right: -100px;
    background: #536E9B;
}

/* Main container */

#vi-final-cta .vi-final-cta__container {
    position: relative;
    width: 100%;
    max-width: 1050px;
    margin-inline: auto;
    padding: 32px 45px;
    border: 1px solid rgba(197, 161, 91, 0.34);
    background: linear-gradient(
        145deg,
        rgba(20, 35, 59, 0.58),
        rgba(11, 18, 32, 0.48)
    );
    box-shadow:
        0 25px 90px rgba(0, 0, 0, 0.2),
        inset 0 0 45px rgba(197, 161, 91, 0.025);
}

#vi-final-cta .vi-final-cta__content {
    max-width: 790px;
    margin: 0 auto;
    padding: 25px 0;
    text-align: center;
}

/* Ornament */

#vi-final-cta .vi-final-cta__ornament {
    display: flex;
    align-items: center;
    justify-content: center;
    gap: 17px;
}

#vi-final-cta .vi-final-cta__ornament span {
    width: min(150px, 25%);
    height: 1px;
    background: linear-gradient(
        90deg,
        transparent,
        rgba(197, 161, 91, 0.7)
    );
}

#vi-final-cta .vi-final-cta__ornament span:last-child {
    transform: rotate(180deg);
}

#vi-final-cta .vi-final-cta__ornament svg {
    width: 30px;
    height: 30px;
    stroke: var(--vi-cta-champagne);
    stroke-width: 1.1;
}

#vi-final-cta .vi-final-cta__ornament--bottom {
    transform: rotate(180deg);
}

/* Eyebrow */

#vi-final-cta .vi-final-cta__eyebrow {
    display: flex;
    align-items: center;
    justify-content: center;
    gap: 13px;
    margin-bottom: 25px;
    color: var(--vi-cta-champagne);
    font-family: var(--vi-font-body, Inter, sans-serif);
    font-size: 11px;
    font-weight: 600;
    letter-spacing: 3px;
}

#vi-final-cta .vi-final-cta__eyebrow-line {
    width: 28px;
    height: 1px;
    background: var(--vi-cta-gold);
}

/* Heading */

#vi-final-cta .vi-final-cta__heading {
    max-width: 780px;
    margin: 0 auto;
    color: #F7F3EA;
    font-family: var(--vi-font-heading, 'Cormorant Garamond', serif);
    font-size: clamp(39px, 5.3vw, 65px);
    font-weight: 500;
    line-height: 1.12;
    letter-spacing: -0.8px;
}

#vi-final-cta .vi-final-cta__heading span {
    display: block;
    color: var(--vi-cta-champagne);
    font-style: italic;
}

/* Description */

#vi-final-cta .vi-final-cta__description {
    max-width: 640px;
    margin: 24px auto 34px;
    color: #B9B2A5;
    font-family: var(--vi-font-body, Inter, sans-serif);
    font-size: 15px;
    line-height: 1.9;
    font-weight: 400;
}

/* Buttons */

#vi-final-cta .vi-final-cta__actions {
    display: flex;
    justify-content: center;
    align-items: center;
    flex-wrap: wrap;
    gap: 16px;
}

#vi-final-cta .vi-final-cta__button {
    display: inline-flex;
    align-items: center;
    justify-content: center;
    gap: 13px;
    min-height: 55px;
    padding: 0 27px;
    border: 1px solid transparent;
    border-radius: 3px;
    font-family: var(--vi-font-body, Inter, sans-serif);
    font-size: 13px;
    font-weight: 600;
    letter-spacing: 0.25px;
    text-decoration: none;
    transition:
        background 0.25s ease,
        border-color 0.25s ease,
        color 0.25s ease,
        transform 0.25s ease,
        box-shadow 0.25s ease;
}

#vi-final-cta .vi-final-cta__button svg {
    width: 17px;
    height: 17px;
    flex-shrink: 0;
    transition: transform 0.25s ease;
}

#vi-final-cta .vi-final-cta__button:hover svg {
    transform: translateX(4px);
}

#vi-final-cta .vi-final-cta__button--primary {
    color: #17191D;
    background: linear-gradient(
        110deg,
        #C5A15B,
        #E5CC91,
        #C5A15B
    );
    border-color: #E5CC91;
    box-shadow: 0 7px 24px rgba(197, 161, 91, 0.15);
}

#vi-final-cta .vi-final-cta__button--primary:hover {
    transform: translateY(-3px);
    box-shadow: 0 12px 30px rgba(197, 161, 91, 0.28);
}

#vi-final-cta .vi-final-cta__button--secondary {
    color: var(--vi-cta-champagne);
    background: rgba(11, 18, 32, 0.25);
    border-color: rgba(197, 161, 91, 0.65);
}

#vi-final-cta .vi-final-cta__button--secondary:hover {
    color: #F7F3EA;
    background: rgba(197, 161, 91, 0.12);
    border-color: var(--vi-cta-champagne);
    transform: translateY(-3px);
}

/* Brand signature */

#vi-final-cta .vi-final-cta__brand {
    display: flex;
    justify-content: center;
    align-items: center;
    gap: 13px;
    margin-top: 37px;
    color: rgba(229, 204, 145, 0.72);
    font-family: var(--vi-font-body, Inter, sans-serif);
    font-size: 9px;
    font-weight: 600;
    letter-spacing: 2.5px;
}

#vi-final-cta .vi-final-cta__brand i {
    width: 4px;
    height: 4px;
    border-radius: 50%;
    background: var(--vi-cta-gold);
}

/* Keyboard focus */

#vi-final-cta .vi-final-cta__button:focus-visible {
    outline: 2px solid var(--vi-cta-champagne);
    outline-offset: 5px;
}

/* Tablet */

@media (max-width: 768px) {
    #vi-final-cta {
        padding: 75px 20px;
    }

    #vi-final-cta .vi-final-cta__container {
        padding: 27px 25px;
    }

    #vi-final-cta .vi-final-cta__content {
        padding: 22px 0;
    }

    #vi-final-cta .vi-final-cta__heading {
        font-size: clamp(38px, 7vw, 52px);
    }

    #vi-final-cta .vi-final-cta__description {
        font-size: 14px;
    }
}

/* Mobile */

@media (max-width: 520px) {
    #vi-final-cta {
        padding: 60px 16px;
    }

    #vi-final-cta .vi-final-cta__container {
        padding: 22px 17px;
    }

    #vi-final-cta .vi-final-cta__eyebrow {
        gap: 8px;
        font-size: 9px;
        letter-spacing: 2px;
    }

    #vi-final-cta .vi-final-cta__eyebrow-line {
        width: 16px;
    }

    #vi-final-cta .vi-final-cta__heading {
        font-size: clamp(34px, 9vw, 43px);
        line-height: 1.13;
    }

    #vi-final-cta .vi-final-cta__description {
        margin: 20px auto 27px;
        font-size: 13px;
        line-height: 1.85;
    }

    #vi-final-cta .vi-final-cta__actions {
        flex-direction: column;
        align-items: stretch;
        gap: 12px;
    }

    #vi-final-cta .vi-final-cta__button {
        width: 100%;
        min-height: 53px;
        padding-inline: 15px;
    }

    #vi-final-cta .vi-final-cta__brand {
        flex-wrap: wrap;
        gap: 9px;
        margin-top: 29px;
        font-size: 8px;
        letter-spacing: 1.5px;
    }

    #vi-final-cta .vi-final-cta__mandala {
        width: 120vw;
    }
}

/* Reduced motion */

@media (prefers-reduced-motion: reduce) {
    #vi-final-cta .vi-final-cta__button,
    #vi-final-cta .vi-final-cta__button svg {
        transition: none;
    }

    #vi-final-cta .vi-final-cta__button:hover {
        transform: none;
    }
}
</style>
