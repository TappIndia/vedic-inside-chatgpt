<?php
/**
 * VedicInsight — Frequently Asked Questions
 *
 * File: app/Views/website/sections/faq.php
 *
 * Section-specific HTML, CSS and JavaScript.
 *
 * IMPORTANT:
 * No approved FAQ answers are currently available.
 * Keep all unapproved content unpublished.
 */

// Only approved FAQs may be added to this array.

$approvedFaqs = [
    [
        'question' => 'What is Vedic astrology?',
        'answer' => 'Vedic astrology, also known as Jyotish Shastra, is an ancient Indian system of astrology that studies planetary positions and their relationship with different aspects of human life.',
    ],
    [
        'question' => 'What is a birth chart (Kundli)?',
        'answer' => 'A birth chart is a map of planetary positions calculated using a person\'s date, time and place of birth. It is traditionally used to interpret personality, life themes and planetary influences.',
    ],
    [
        'question' => 'How accurate is Vedic astrology?',
        'answer' => 'Astrological interpretations depend on the accuracy of birth details and the interpretive approach used. Astrology is a traditional belief system and should not be considered a scientifically proven method of predicting future events.',
    ],
    [
        'question' => 'Why is my exact birth time important?',
        'answer' => 'Birth time helps determine the Ascendant (Lagna), house positions and other important chart details. Even small differences can sometimes change certain interpretations.',
    ],
    [
        'question' => 'Can Vedic astrology provide career guidance?',
        'answer' => 'Traditional Vedic astrology examines planetary placements, houses and periods associated with career and professional development. Such interpretations can offer reflection, but should not replace practical career planning.',
    ],
    [
        'question' => 'Can astrology help with marriage compatibility?',
        'answer' => 'Vedic astrology traditionally uses Kundli matching to examine compatibility factors between prospective partners. It can be considered one perspective alongside mutual understanding, values and communication.',
    ],
    [
        'question' => 'What are planetary remedies in Vedic astrology?',
        'answer' => 'Traditional remedies may include mantras, prayers, charity, spiritual practices and other culturally established observances. Their suitability varies, and specific outcomes are not guaranteed.',
    ],
    [
        'question' => 'Can Vedic astrology predict my future?',
        'answer' => 'Vedic astrology offers traditional interpretations of planetary periods and possible life themes. It should not be treated as a guarantee of future events. Personal choices and circumstances remain important.',
    ],
];


/*
|--------------------------------------------------------------------------
| Pending FAQ Content — For Future Approval
|--------------------------------------------------------------------------
|
| The following questions are design/content suggestions only.
| They must not be added to $approvedFaqs until the business approves
| both the questions and their corresponding answers.
|
| Suggested questions:
|
| 1. What is Vedic astrology?
| 2. How do I book a consultation?
| 3. Is my personal information safe?
| 4. What are the consultation charges?
| 5. Can I consult online?
|
| Answers and business policies require verification.
|
|--------------------------------------------------------------------------
*/
?>

<section
    id="vi-faq"
    class="vi-faq-section"
    aria-labelledby="vi-faq-heading"
>
    <div class="vi-faq-container">

        <!-- Section Heading -->
        <div class="vi-faq-heading">

            <span class="vi-faq-eyebrow">
                NEED CLARITY?
            </span>

            <h2 id="vi-faq-heading">
                Frequently Asked Questions
            </h2>

            <p>
                Find answers to common questions about VedicInsight
                and our astrology consultation services.
            </p>

            <div class="vi-faq-heading-decoration" aria-hidden="true">
                <span></span>
                <span class="vi-faq-decoration-star">✦</span>
                <span></span>
            </div>

        </div>

        <!-- Approved FAQ Accordion -->
        <div class="vi-faq-list">

            <?php foreach ($approvedFaqs as $index => $faq): ?>

                <?php
                $questionId = 'vi-faq-question-' . $index;
                $answerId = 'vi-faq-answer-' . $index;
                ?>

                <article class="vi-faq-item">

                    <h3 class="vi-faq-question-heading">

                        <button
                            type="button"
                            class="vi-faq-question"
                            id="<?= esc($questionId) ?>"
                            aria-expanded="false"
                            aria-controls="<?= esc($answerId) ?>"
                        >

                            <span class="vi-faq-question-number">
                                <?= esc(str_pad((string) ($index + 1), 2, '0', STR_PAD_LEFT)) ?>
                            </span>

                            <span class="vi-faq-question-text">
                                <?= esc($faq['question']) ?>
                            </span>

                            <span
                                class="vi-faq-indicator"
                                aria-hidden="true"
                            >
                                <span class="vi-faq-plus">+</span>
                                <span class="vi-faq-minus">−</span>
                            </span>

                        </button>

                    </h3>

                    <div
                        class="vi-faq-answer"
                        id="<?= esc($answerId) ?>"
                        role="region"
                        aria-labelledby="<?= esc($questionId) ?>"
                        hidden
                    >
                        <div class="vi-faq-answer-content">
                            <?= nl2br(esc($faq['answer'])) ?>
                        </div>
                    </div>

                </article>

            <?php endforeach; ?>

        </div>

    </div>
</section>


<style>
/* =========================================================
   VEDICINSIGHT FAQ SECTION
========================================================= */

#vi-faq {
    --vi-faq-gold: var(--vi-accent, #C5A15B);
    --vi-faq-highlight: var(--vi-accent-highlight, #E5CC91);
    --vi-faq-background: var(--vi-page, #0B1220);
    --vi-faq-surface: var(--vi-surface, #14233B);
    --vi-faq-text: var(--vi-text-primary, #F7F3EA);
    --vi-faq-muted: var(--vi-text-secondary, #B9B2A5);
    --vi-faq-border: var(--vi-border, rgba(197, 161, 91, 0.3));

    position: relative;
    isolation: isolate;
    overflow: hidden;

    padding: 85px 24px 95px;

    background:
        radial-gradient(
            ellipse at 50% 0%,
            rgba(197, 161, 91, 0.09),
            transparent 55%
        ),
        var(--vi-faq-background);

    color: var(--vi-faq-text);
}

/* Decorative background */

#vi-faq::before,
#vi-faq::after {
    content: "";
    position: absolute;
    z-index: -1;
    width: 230px;
    height: 230px;
    border: 1px solid rgba(197, 161, 91, 0.10);
    border-radius: 50%;
    pointer-events: none;
}

#vi-faq::before {
    top: 50px;
    left: -155px;
    box-shadow:
        0 0 0 14px rgba(197, 161, 91, 0.025),
        0 0 0 28px rgba(197, 161, 91, 0.02);
}

#vi-faq::after {
    right: -155px;
    bottom: 35px;
    box-shadow:
        0 0 0 14px rgba(197, 161, 91, 0.025),
        0 0 0 28px rgba(197, 161, 91, 0.02);
}

/* Main container */

#vi-faq .vi-faq-container {
    width: 100%;
    max-width: 1080px;
    margin-inline: auto;
}

/* Heading */

#vi-faq .vi-faq-heading {
    margin-bottom: 43px;
    text-align: center;
}

#vi-faq .vi-faq-eyebrow {
    display: inline-block;
    margin-bottom: 13px;

    color: var(--vi-faq-gold);

    font-family: var(--font-body, "Inter", sans-serif);
    font-size: 11px;
    font-weight: 700;
    letter-spacing: 3px;
}

#vi-faq .vi-faq-heading h2 {
    margin: 0;

    color: var(--vi-faq-highlight);

    font-family: var(--font-heading, "Cormorant Garamond", serif);
    font-size: clamp(34px, 5vw, 48px);
    font-weight: 600;
    line-height: 1.15;
    letter-spacing: 0.3px;
}

#vi-faq .vi-faq-heading > p {
    max-width: 620px;
    margin: 15px auto 0;

    color: var(--vi-faq-muted);

    font-family: var(--font-body, "Inter", sans-serif);
    font-size: 14px;
    line-height: 1.8;
}

/* Gold heading ornament */

#vi-faq .vi-faq-heading-decoration {
    display: flex;
    align-items: center;
    justify-content: center;
    gap: 12px;

    margin-top: 23px;
}

#vi-faq .vi-faq-heading-decoration > span:not(.vi-faq-decoration-star) {
    width: 58px;
    height: 1px;

    background: linear-gradient(
        90deg,
        transparent,
        var(--vi-faq-gold)
    );
}

#vi-faq .vi-faq-heading-decoration > span:last-child {
    transform: rotate(180deg);
}

#vi-faq .vi-faq-decoration-star {
    color: var(--vi-faq-highlight);
    font-size: 13px;
}

/* Accordion */

#vi-faq .vi-faq-list {
    display: flex;
    flex-direction: column;
    gap: 11px;
}

#vi-faq .vi-faq-item {
    overflow: hidden;

    border: 1px solid var(--vi-faq-border);
    border-radius: 9px;

    background: linear-gradient(
        110deg,
        rgba(20, 35, 59, 0.96),
        rgba(11, 18, 32, 0.96)
    );

    transition:
        border-color 250ms ease,
        background-color 250ms ease;
}

#vi-faq .vi-faq-item:hover,
#vi-faq .vi-faq-item.is-open {
    border-color: var(--vi-faq-gold);
}

#vi-faq .vi-faq-question-heading {
    margin: 0;
    font-size: inherit;
}

#vi-faq .vi-faq-question {
    display: flex;
    align-items: center;
    gap: 17px;

    width: 100%;
    min-height: 59px;

    padding: 14px 20px;

    border: 0;
    background: transparent;

    color: var(--vi-faq-text);
    text-align: left;

    cursor: pointer;
    font-family: var(--font-body, "Inter", sans-serif);

    transition: background-color 250ms ease;
}

#vi-faq .vi-faq-question:hover {
    background: rgba(197, 161, 91, 0.055);
}

#vi-faq .vi-faq-question-number {
    flex-shrink: 0;

    color: var(--vi-faq-gold);

    font-family: var(--font-heading, "Cormorant Garamond", serif);
    font-size: 16px;
    font-weight: 600;
}

#vi-faq .vi-faq-question-text {
    flex: 1;

    color: var(--vi-faq-text);

    font-size: 14px;
    font-weight: 500;
    line-height: 1.6;
}

/* Expand / collapse indicator */

#vi-faq .vi-faq-indicator {
    display: flex;
    flex-shrink: 0;

    align-items: center;
    justify-content: center;

    width: 28px;
    height: 28px;

    border: 1px solid rgba(197, 161, 91, 0.45);
    border-radius: 50%;

    color: var(--vi-faq-highlight);

    font-size: 20px;
    line-height: 1;

    transition:
        background-color 250ms ease,
        transform 250ms ease;
}

#vi-faq .vi-faq-minus {
    display: none;
}

#vi-faq .vi-faq-item.is-open .vi-faq-indicator {
    background: rgba(197, 161, 91, 0.13);
    transform: rotate(180deg);
}

#vi-faq .vi-faq-item.is-open .vi-faq-plus {
    display: none;
}

#vi-faq .vi-faq-item.is-open .vi-faq-minus {
    display: inline;
}

/* Answer */

#vi-faq .vi-faq-answer {
    border-top: 1px solid rgba(197, 161, 91, 0.16);
}

#vi-faq .vi-faq-answer[hidden] {
    display: none;
}

#vi-faq .vi-faq-answer-content {
    padding: 18px 65px 22px;

    color: var(--vi-faq-muted);

    font-family: var(--font-body, "Inter", sans-serif);
    font-size: 13px;
    line-height: 1.9;
}

/* Focus accessibility */

#vi-faq .vi-faq-question:focus-visible {
    outline: 2px solid var(--vi-faq-highlight);
    outline-offset: -4px;
    border-radius: 5px;
}

/* Responsive */

@media (min-width: 1200px) {
    #vi-faq {
        padding-top: 100px;
        padding-bottom: 110px;
    }
}

@media (max-width: 767px) {
    #vi-faq {
        padding: 68px 18px 75px;
    }

    #vi-faq .vi-faq-heading {
        margin-bottom: 32px;
    }

    #vi-faq .vi-faq-heading h2 {
        font-size: 36px;
    }

    #vi-faq .vi-faq-heading > p {
        max-width: 450px;
        font-size: 13px;
    }

    #vi-faq .vi-faq-question {
        min-height: 62px;
        gap: 11px;
        padding: 13px 13px;
    }

    #vi-faq .vi-faq-question-text {
        font-size: 13px;
    }

    #vi-faq .vi-faq-answer-content {
        padding: 16px 20px 20px 42px;
        font-size: 13px;
    }

    #vi-faq .vi-faq-indicator {
        width: 26px;
        height: 26px;
    }
}

@media (max-width: 380px) {
    #vi-faq {
        padding-inline: 13px;
    }

    #vi-faq .vi-faq-heading h2 {
        font-size: 32px;
    }

    #vi-faq .vi-faq-question {
        gap: 8px;
        padding-inline: 10px;
    }

    #vi-faq .vi-faq-question-text {
        font-size: 12px;
    }
}

@media (prefers-reduced-motion: reduce) {
    #vi-faq *,
    #vi-faq *::before,
    #vi-faq *::after {
        transition-duration: 0.01ms !important;
        animation-duration: 0.01ms !important;
        scroll-behavior: auto !important;
    }
}
</style>


<script>
(function () {
    'use strict';

    const section = document.getElementById('vi-faq');

    if (!section) {
        return;
    }

    const questions = section.querySelectorAll(
        '.vi-faq-question'
    );

    questions.forEach(function (question) {

        question.addEventListener('click', function () {

            const isExpanded =
                question.getAttribute('aria-expanded') === 'true';

            const panelId =
                question.getAttribute('aria-controls');

            const panel =
                document.getElementById(panelId);

            const item =
                question.closest('.vi-faq-item');

            if (!panel || !item) {
                return;
            }

            const nextExpanded = !isExpanded;

            question.setAttribute(
                'aria-expanded',
                String(nextExpanded)
            );

            panel.hidden = !nextExpanded;

            item.classList.toggle(
                'is-open',
                nextExpanded
            );

        });

    });

})();
</script>
