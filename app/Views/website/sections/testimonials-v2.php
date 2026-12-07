<section id="vi-testimonials" class="vi-testimonials">
    <div class="vi-testimonials__container">

        <!-- Section Heading -->
        <div class="vi-testimonials__heading">
            <span class="vi-testimonials__eyebrow">
                <span class="vi-testimonials__eyebrow-line"></span>
                VOICES OF EXPERIENCE
                <span class="vi-testimonials__eyebrow-line"></span>
            </span>

            <h2>Experiences That Matter</h2>

            <p>
                Every consultation is an opportunity for reflection,
                understanding and meaningful guidance.
            </p>

            <div class="vi-testimonials__ornament" aria-hidden="true">
                <span></span>
                <span class="vi-testimonials__ornament-star">✦</span>
                <span></span>
            </div>
        </div>

        <!-- Six Testimonial Card Positions -->
        <div class="vi-testimonials__grid">

            <?php
            $testimonialSlots = [
                ['rashi' => '♈', 'name' => 'Mesha', 'number' => '01'],
                ['rashi' => '♉', 'name' => 'Vrishabha', 'number' => '02'],
                ['rashi' => '♊', 'name' => 'Mithuna', 'number' => '03'],
                ['rashi' => '♋', 'name' => 'Karka', 'number' => '04'],
                ['rashi' => '♌', 'name' => 'Simha', 'number' => '05'],
                ['rashi' => '♍', 'name' => 'Kanya', 'number' => '06'],
            ];
            ?>

            <?php foreach ($testimonialSlots as $slot): ?>
                <article class="vi-testimonial-card">

                    <div class="vi-testimonial-card__top">
                        <span class="vi-testimonial-card__number">
                            <?= esc($slot['number']) ?>
                        </span>

                        <span class="vi-testimonial-card__quote"
                              aria-hidden="true">“</span>
                    </div>

                    <div class="vi-testimonial-card__rashi">
                        <span class="vi-testimonial-card__rashi-symbol"
                              aria-hidden="true">
                            <?= esc($slot['rashi']) ?>
                        </span>

                        <span class="vi-testimonial-card__rashi-name">
                            <?= esc($slot['name']) ?> Rashi
                        </span>
                    </div>

                    <div class="vi-testimonial-card__divider"></div>

                    <h3>Your Experience, Your Words</h3>

                    <p class="vi-testimonial-card__placeholder">
                        Customer testimonials will be featured here
                        once genuine feedback has been received and
                        approved for publication.
                    </p>

                    <div class="vi-testimonial-card__rating">
                        <span class="vi-testimonial-card__rating-icon"
                              aria-hidden="true">✧</span>
                        <span>Rating displayed when genuinely collected</span>
                    </div>

                    <div class="vi-testimonial-card__footer">
                        <div class="vi-testimonial-card__avatar"
                             aria-hidden="true">
                            ✦
                        </div>

                        <div class="vi-testimonial-card__attribution">
                            <strong>Customer attribution</strong>
                            <span>Added after customer approval</span>
                        </div>

                        <span class="vi-testimonial-card__footer-mark"
                              aria-hidden="true">✧</span>
                    </div>

                </article>
            <?php endforeach; ?>

        </div>

        <!-- Closing Note -->
        <div class="vi-testimonials__closing">
            <span aria-hidden="true">✦</span>
            Authentic experiences. Thoughtful guidance. Meaningful connections.
            <span aria-hidden="true">✦</span>
        </div>

    </div>
</section>

<style>
/* ==========================================
   VEDICINSIGHT - TESTIMONIALS
   All styles are locally scoped.
========================================== */

.vi-testimonials {
    position: relative;
    overflow: hidden;
    padding: 100px 24px;
    background:
        radial-gradient(
            ellipse at 50% 0%,
            rgba(35, 62, 94, 0.38),
            transparent 55%
        ),
        var(--vi-section, #0B1220);
    color: var(--vi-text-primary, #F7F3EA);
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
    max-width: 720px;
    margin: 0 auto 55px;
    text-align: center;
}

.vi-testimonials__eyebrow {
    display: inline-flex;
    align-items: center;
    justify-content: center;
    gap: 13px;
    margin-bottom: 18px;
    color: var(--vi-accent, #C5A15B);
    font-size: 11px;
    font-weight: 700;
    letter-spacing: 3px;
}

.vi-testimonials__eyebrow-line {
    width: 34px;
    height: 1px;
    background: var(--vi-accent, #C5A15B);
    opacity: 0.75;
}

.vi-testimonials__heading h2 {
    margin: 0;
    color: var(--vi-text-primary, #F7F3EA);
    font-family: var(--vi-font-heading, 'Cormorant Garamond', Georgia, serif);
    font-size: clamp(38px, 5vw, 58px);
    font-weight: 600;
    line-height: 1.12;
}

.vi-testimonials__heading > p {
    max-width: 610px;
    margin: 18px auto 0;
    color: var(--vi-text-secondary, #B9B2A5);
    font-size: 15px;
    line-height: 1.8;
}

.vi-testimonials__ornament {
    display: flex;
    align-items: center;
    justify-content: center;
    gap: 12px;
    margin-top: 25px;
}

.vi-testimonials__ornament > span:not(.vi-testimonials__ornament-star) {
    width: 48px;
    height: 1px;
    background: var(--vi-accent, #C5A15B);
    opacity: 0.6;
}

.vi-testimonials__ornament-star {
    color: var(--vi-accent, #C5A15B);
    font-size: 17px;
}

/* Card Grid */

.vi-testimonials__grid {
    display: grid;
    grid-template-columns: repeat(3, minmax(0, 1fr));
    gap: 24px;
}

/* Individual Card */

.vi-testimonial-card {
    position: relative;
    display: flex;
    flex-direction: column;
    min-height: 360px;
    padding: 27px 25px 23px;
    overflow: hidden;
    border: 1px solid rgba(197, 161, 91, 0.38);
    border-radius: 12px;
    background:
        radial-gradient(
            circle at 100% 0%,
            rgba(197, 161, 91, 0.10),
            transparent 38%
        ),
        linear-gradient(
            145deg,
            rgba(29, 43, 61, 0.98),
            rgba(15, 25, 39, 0.98)
        );
    box-shadow: 0 12px 35px rgba(0, 0, 0, 0.17);
    transition:
        transform 300ms ease,
        border-color 300ms ease,
        box-shadow 300ms ease;
}

.vi-testimonial-card:hover {
    transform: translateY(-5px);
    border-color: rgba(229, 204, 145, 0.8);
    box-shadow: 0 18px 42px rgba(0, 0, 0, 0.25);
}

.vi-testimonial-card__top {
    display: flex;
    align-items: center;
    justify-content: space-between;
}

.vi-testimonial-card__number {
    color: var(--vi-text-secondary, #B9B2A5);
    font-size: 10px;
    font-weight: 700;
    letter-spacing: 2px;
    opacity: 0.7;
}

.vi-testimonial-card__quote {
    color: var(--vi-accent, #C5A15B);
    font-family: Georgia, serif;
    font-size: 54px;
    line-height: 0.8;
    opacity: 0.8;
}

.vi-testimonial-card__rashi {
    display: flex;
    align-items: center;
    gap: 13px;
    margin-top: 18px;
}

.vi-testimonial-card__rashi-symbol {
    display: grid;
    width: 53px;
    height: 53px;
    flex: 0 0 53px;
    place-items: center;
    border: 1px solid rgba(197, 161, 91, 0.6);
    border-radius: 50%;
    background: rgba(197, 161, 91, 0.09);
    color: var(--vi-accent, #C5A15B);
    font-family: Georgia, serif;
    font-size: 29px;
}

.vi-testimonial-card__rashi-name {
    color: var(--vi-text-primary, #F7F3EA);
    font-family: var(--vi-font-heading, 'Cormorant Garamond', Georgia, serif);
    font-size: 22px;
    font-weight: 600;
}

.vi-testimonial-card__divider {
    width: 100%;
    height: 1px;
    margin: 22px 0;
    background: linear-gradient(
        90deg,
        rgba(197, 161, 91, 0.55),
        rgba(197, 161, 91, 0.08)
    );
}

.vi-testimonial-card h3 {
    margin: 0 0 12px;
    color: var(--vi-text-primary, #F7F3EA);
    font-family: var(--vi-font-heading, 'Cormorant Garamond', Georgia, serif);
    font-size: 24px;
    font-weight: 600;
    line-height: 1.25;
}

.vi-testimonial-card__placeholder {
    margin: 0;
    color: var(--vi-text-secondary, #B9B2A5);
    font-size: 13px;
    line-height: 1.8;
}

.vi-testimonial-card__rating {
    display: flex;
    align-items: center;
    gap: 9px;
    margin-top: 22px;
    color: var(--vi-text-secondary, #B9B2A5);
    font-size: 10px;
    line-height: 1.5;
}

.vi-testimonial-card__rating-icon {
    color: var(--vi-accent, #C5A15B);
    font-size: 18px;
}

.vi-testimonial-card__footer {
    display: flex;
    align-items: center;
    gap: 12px;
    margin-top: auto;
    padding-top: 21px;
    border-top: 1px solid rgba(197, 161, 91, 0.17);
}

.vi-testimonial-card__avatar {
    display: grid;
    width: 37px;
    height: 37px;
    flex: 0 0 37px;
    place-items: center;
    border: 1px solid rgba(197, 161, 91, 0.55);
    border-radius: 50%;
    background: rgba(197, 161, 91, 0.10);
    color: var(--vi-accent, #C5A15B);
}

.vi-testimonial-card__attribution {
    display: flex;
    flex-direction: column;
    gap: 4px;
}

.vi-testimonial-card__attribution strong {
    color: var(--vi-text-primary, #F7F3EA);
    font-size: 12px;
    font-weight: 600;
}

.vi-testimonial-card__attribution span {
    color: var(--vi-text-secondary, #B9B2A5);
    font-size: 10px;
}

.vi-testimonial-card__footer-mark {
    margin-left: auto;
    color: var(--vi-accent, #C5A15B);
    font-size: 18px;
    opacity: 0.7;
}

/* Closing Note */

.vi-testimonials__closing {
    display: flex;
    align-items: center;
    justify-content: center;
    flex-wrap: wrap;
    gap: 13px;
    margin-top: 42px;
    color: var(--vi-text-secondary, #B9B2A5);
    font-family: var(--vi-font-heading, 'Cormorant Garamond', Georgia, serif);
    font-size: 17px;
    text-align: center;
}

.vi-testimonials__closing span {
    color: var(--vi-accent, #C5A15B);
    font-size: 13px;
}

/* Tablet */

@media (max-width: 900px) {
    .vi-testimonials {
        padding: 80px 22px;
    }

    .vi-testimonials__grid {
        grid-template-columns: repeat(2, minmax(0, 1fr));
        gap: 20px;
    }

    .vi-testimonial-card {
        min-height: 350px;
    }
}

/* Mobile */

@media (max-width: 600px) {
    .vi-testimonials {
        padding: 65px 17px;
    }

    .vi-testimonials__heading {
        margin-bottom: 38px;
    }

    .vi-testimonials__heading > p {
        font-size: 14px;
    }

    .vi-testimonials__grid {
        grid-template-columns: minmax(0, 1fr);
        gap: 17px;
    }

    .vi-testimonial-card {
        min-height: 330px;
        padding: 24px 22px 21px;
    }

    .vi-testimonials__closing {
        font-size: 15px;
        line-height: 1.6;
    }
}

/* Keyboard and reduced-motion accessibility */

.vi-testimonials :focus-visible {
    outline: 2px solid var(--vi-accent, #C5A15B);
    outline-offset: 4px;
}

@media (prefers-reduced-motion: reduce) {
    .vi-testimonial-card {
        transition: none;
    }

    .vi-testimonial-card:hover {
        transform: none;
    }
}
</style>
