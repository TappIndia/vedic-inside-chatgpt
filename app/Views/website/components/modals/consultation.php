<?php
/**
 * VedicInsight — Self-contained Consultation Modal
 * Includes localized markup, scoped theme-aware CSS and vanilla JavaScript.
 */

$currentLocale = service('request')->getLocale();
if (! in_array($currentLocale, ['en', 'hi'], true)) {
    $currentLocale = 'en';
}
$consultationEndpoint = site_url($currentLocale . '/consultation');
?>
<style>
    /* =====================================================
       VEDICINSIGHT — CONSULTATION MODAL
    ===================================================== */

    .vi-consultation-modal[hidden] {
        display: none !important;
    }

    .vi-consultation-modal {
        position: fixed;
        inset: 0;
        z-index: 1000;
        display: grid;
        place-items: center;
        padding: 1rem;
        isolation: isolate;
    }

    .vi-consultation-modal,
    .vi-consultation-modal * {
        box-sizing: border-box;
    }

    .vi-consultation-modal__overlay {
        position: absolute;
        inset: 0;
        z-index: -1;
        background: rgb(0 0 0 / 75%);
        backdrop-filter: blur(5px);
    }

    .vi-consultation-modal__container {
        display: flex;
        flex-direction: column;
        width: min(100%, 760px);
        max-height: min(90dvh, 850px);
        overflow: hidden;
        background: var(--vi-surface);
        color: var(--vi-text-primary);
        border: 1px solid var(--vi-border-strong);
        border-radius: var(--vi-radius-card);
        box-shadow: var(--vi-shadow);
        animation: vi-consultation-enter 220ms ease-out;
    }

    /* Header */

    .vi-consultation-modal__header {
        display: flex;
        align-items: flex-start;
        justify-content: space-between;
        gap: 1.25rem;
        padding: 1.5rem 1.75rem;
        border-bottom: 1px solid var(--vi-border);
        background: var(--vi-surface-elevated);
    }

    .vi-consultation-modal__eyebrow {
        display: inline-block;
        margin-bottom: 0.45rem;
        color: var(--vi-accent-highlight);
        font-size: 0.7rem;
        font-weight: 700;
        letter-spacing: 0.2em;
    }

    .vi-consultation-modal__header h2 {
        margin: 0;
        color: var(--vi-accent-highlight);
        font-family: var(--vi-font-heading);
        font-size: clamp(1.65rem, 4vw, 2.2rem);
        font-weight: 600;
        line-height: 1.2;
    }

    .vi-consultation-modal__header p {
        margin: 0.45rem 0 0;
        color: var(--vi-text-secondary);
        font-size: 0.9rem;
        line-height: 1.6;
    }

    .vi-consultation-modal__close {
        display: grid;
        flex: 0 0 2.5rem;
        width: 2.5rem;
        height: 2.5rem;
        place-items: center;
        padding: 0;
        border: 1px solid var(--vi-border);
        border-radius: 50%;
        background: transparent;
        color: var(--vi-text-secondary);
        font-size: 1.7rem;
        line-height: 1;
        cursor: pointer;
        transition:
            color var(--vi-transition),
            background var(--vi-transition),
            border-color var(--vi-transition);
    }

    .vi-consultation-modal__close:hover {
        color: var(--vi-accent-highlight);
        background: var(--vi-hover);
        border-color: var(--vi-border-strong);
    }

    /* Scrollable body */

    .vi-consultation-modal__body {
        min-height: 0;
        overflow-y: auto;
        padding: 1.5rem 1.75rem 1.75rem;
        overscroll-behavior: contain;
    }

    /* Form sections */

    .vi-consultation-modal__fieldset {
        min-width: 0;
        margin: 0 0 1.5rem;
        padding: 0;
        border: 0;
    }

    .vi-consultation-modal__fieldset legend {
        width: 100%;
        margin-bottom: 1rem;
        padding-bottom: 0.6rem;
        border-bottom: 1px solid var(--vi-border);
        color: var(--vi-accent-highlight);
        font-family: var(--vi-font-heading);
        font-size: 1.3rem;
        font-weight: 600;
    }

    .vi-consultation-modal__grid {
        display: grid;
        grid-template-columns: repeat(2, minmax(0, 1fr));
        gap: 1.1rem 1.25rem;
    }

    .vi-consultation-modal__field {
        display: flex;
        min-width: 0;
        flex-direction: column;
        gap: 0.45rem;
    }

    .vi-consultation-modal__field--full {
        grid-column: 1 / -1;
    }

    .vi-consultation-modal__field > label {
        color: var(--vi-text-secondary);
        font-size: 0.85rem;
        font-weight: 600;
    }

    /* Form controls */

    .vi-consultation-modal__field input,
    .vi-consultation-modal__field select,
    .vi-consultation-modal__field textarea,
    .vi-consultation-modal__phone input,
    .vi-consultation-modal__phone select {
        width: 100%;
        min-width: 0;
        min-height: 2.85rem;
        padding: 0.7rem 0.85rem;
        border: 1px solid var(--vi-border);
        border-radius: 0.55rem;
        background: var(--vi-page);
        color: var(--vi-text-primary);
        font-family: var(--vi-font-body);
        font-size: 0.9rem;
        transition:
            border-color var(--vi-transition),
            background-color var(--vi-transition);
    }

    .vi-consultation-modal__field textarea {
        min-height: 6.5rem;
        resize: vertical;
    }

    .vi-consultation-modal__field input::placeholder,
    .vi-consultation-modal__field textarea::placeholder {
        color: var(--vi-text-muted);
    }

    .vi-consultation-modal__field input:focus,
    .vi-consultation-modal__field select:focus,
    .vi-consultation-modal__field textarea:focus,
    .vi-consultation-modal__phone input:focus,
    .vi-consultation-modal__phone select:focus {
        border-color: var(--vi-accent);
        outline: 2px solid var(--vi-focus);
        outline-offset: 2px;
    }

    .vi-consultation-modal__field input:disabled {
        opacity: 0.55;
        cursor: not-allowed;
    }

    /* Country code and mobile */

    .vi-consultation-modal__phone {
        display: grid;
        grid-template-columns: auto minmax(0, 1fr);
        gap: 0.5rem;
    }

    /* Checkboxes and consent */

    .vi-consultation-modal__checkbox {
        display: flex;
        align-items: flex-start;
        gap: 0.6rem;
        color: var(--vi-text-secondary);
        font-size: 0.85rem;
        line-height: 1.5;
    }

    .vi-consultation-modal__checkbox input {
        flex: 0 0 auto;
        width: 1rem;
        min-height: 1rem;
        height: 1rem;
        margin: 0.15rem 0 0;
        accent-color: var(--vi-accent);
    }

    .vi-consultation-modal__field > .vi-consultation-modal__checkbox {
        margin-top: 0.55rem;
    }

    .vi-consultation-modal__consent {
        display: flex;
        flex-direction: column;
        gap: 0.55rem;
        margin: 0 0 1.25rem;
    }

    .vi-consultation-modal__consent > p {
        margin: 0;
        color: var(--vi-text-muted);
        font-size: 0.8rem;
        line-height: 1.5;
    }

    /* Feedback */

    .vi-consultation-modal__feedback {
        margin-bottom: 1rem;
        padding: 0.85rem 1rem;
        border: 1px solid var(--vi-border-strong);
        border-radius: 0.55rem;
        color: var(--vi-text-primary);
        font-size: 0.9rem;
        line-height: 1.5;
    }

    .vi-consultation-modal__feedback[hidden] {
        display: none !important;
    }

    .vi-consultation-modal__feedback[data-type="success"] {
        border-color: var(--vi-accent);
        background: var(--vi-hover);
    }

    .vi-consultation-modal__feedback[data-type="error"] {
        border-color: var(--vi-border-strong);
        background: var(--vi-surface-elevated);
    }

    /* Submit button */

    .vi-consultation-modal__actions {
        display: flex;
        justify-content: flex-end;
        gap: 0.75rem;
    }

    .vi-consultation-modal__submit {
        display: inline-flex;
        min-height: 2.9rem;
        align-items: center;
        justify-content: center;
        gap: 0.5rem;
        padding: 0.75rem 1.6rem;
        border: 1px solid var(--vi-accent);
        border-radius: 0.55rem;
        background: var(--vi-accent);
        color: var(--vi-page);
        font-family: var(--vi-font-body);
        font-size: 0.9rem;
        font-weight: 700;
        cursor: pointer;
        transition:
            background-color var(--vi-transition),
            border-color var(--vi-transition),
            opacity var(--vi-transition);
    }

    .vi-consultation-modal__submit:hover:not(:disabled) {
        border-color: var(--vi-accent-highlight);
        background: var(--vi-accent-highlight);
    }

    .vi-consultation-modal__submit:disabled {
        opacity: 0.55;
        cursor: not-allowed;
    }

    .vi-consultation-modal__submit[aria-busy="true"]::after {
        width: 0.85rem;
        height: 0.85rem;
        border: 2px solid currentColor;
        border-right-color: transparent;
        border-radius: 50%;
        content: "";
        animation: vi-consultation-spin 700ms linear infinite;
    }

    /* Animations */

    @keyframes vi-consultation-enter {
        from {
            opacity: 0;
            transform: translateY(12px);
        }

        to {
            opacity: 1;
            transform: translateY(0);
        }
    }

    @keyframes vi-consultation-spin {
        to {
            transform: rotate(360deg);
        }
    }

    /* Mobile */

    @media (max-width: 640px) {
        .vi-consultation-modal {
            padding: 0;
            align-items: end;
        }

        .vi-consultation-modal__container {
            width: 100%;
            max-height: 94dvh;
            border-radius: 1rem 1rem 0 0;
        }

        .vi-consultation-modal__header {
            padding: 1.15rem 1rem;
        }

        .vi-consultation-modal__body {
            padding: 1.15rem 1rem 1.5rem;
        }

        .vi-consultation-modal__grid {
            grid-template-columns: minmax(0, 1fr);
            gap: 1rem;
        }

        .vi-consultation-modal__field--full {
            grid-column: auto;
        }

        .vi-consultation-modal__actions {
            flex-direction: row;
        }

        .vi-consultation-modal__submit {
            width: auto;
            flex: 1 1 0;
            padding-inline: 0.65rem;
            font-size: 0.78rem;
        }
    }

    @media (prefers-reduced-motion: reduce) {
        .vi-consultation-modal__container,
        .vi-consultation-modal__submit[aria-busy="true"]::after {
            animation: none;
        }
    }


    /* Updated consultation form controls */
    .vi-consultation-modal__phone-prefix {
        display: inline-flex;
        min-width: 4.4rem;
        align-items: center;
        justify-content: center;
        padding: 0.7rem 0.85rem;
        border: 1px solid var(--vi-border);
        border-radius: 0.55rem;
        background: var(--vi-surface-elevated);
        color: var(--vi-text-primary);
        font-weight: 700;
    }

    .vi-consultation-modal__birth-time {
        display: grid;
        grid-template-columns: minmax(0, 1fr) minmax(0, 1fr) minmax(0, 1fr);
        gap: 0.5rem;
    }

    .vi-consultation-modal__service-summary {
        margin-top: 0.7rem;
        padding: 0.75rem 0.9rem;
        border: 1px solid var(--vi-border);
        border-radius: 0.55rem;
        background: var(--vi-surface-elevated);
        color: var(--vi-text-secondary);
        font-size: 0.85rem;
        line-height: 1.5;
    }

    .vi-consultation-modal__service-summary strong {
        color: var(--vi-accent-highlight);
    }

    .vi-consultation-modal__field [hidden] {
        display: none !important;
    }

    .vi-consultation-modal__actions {
        display: grid;
        grid-template-columns: repeat(2, minmax(0, 1fr));
        align-items: stretch;
    }

    .vi-consultation-modal__submit--whatsapp {
        background: var(--vi-surface-elevated);
        color: var(--vi-accent-highlight);
    }

    .vi-consultation-modal__submit--whatsapp:hover:not(:disabled) {
        background: var(--vi-hover);
    }

    @media (max-width: 380px) {
        .vi-consultation-modal__actions {
            gap: 0.45rem;
        }

        .vi-consultation-modal__submit {
            padding-inline: 0.45rem;
            font-size: 0.72rem;
        }
    }

</style>

<div
    id="vi-consultation-modal"
    class="vi-consultation-modal"
    role="dialog"
    aria-modal="true"
    aria-labelledby="vi-consultation-title"
    aria-hidden="true"
    hidden
>
    <div class="vi-consultation-modal__overlay" data-consultation-overlay></div>

    <div class="vi-consultation-modal__container" tabindex="-1">
        <div class="vi-consultation-modal__header">
            <div>
                <span class="vi-consultation-modal__eyebrow">VEDICINSIGHT</span>
                <h2 id="vi-consultation-title"><?= esc(lang('Website.consultation_title')) ?></h2>
                <p><?= esc(lang('Website.consultation_subtitle')) ?></p>
            </div>
            <button type="button" class="vi-consultation-modal__close" data-consultation-close aria-label="<?= esc(lang('Website.consultation_close')) ?>">&times;</button>
        </div>

        <div class="vi-consultation-modal__body">
            <form id="vi-consultation-form" data-consultation-form data-endpoint="<?= esc($consultationEndpoint, 'attr') ?>" method="post" novalidate>
                <?= csrf_field() ?>

                <fieldset class="vi-consultation-modal__fieldset">
                    <legend><?= esc(lang('Website.consultation_personal_details')) ?></legend>
                    <div class="vi-consultation-modal__grid">
                        <div class="vi-consultation-modal__field">
                            <label for="vi-consultation-name"><?= esc(lang('Website.consultation_full_name')) ?> *</label>
                            <input type="text" id="vi-consultation-name" name="full_name" maxlength="100" autocomplete="name" required>
                        </div>
                        <div class="vi-consultation-modal__field">
                            <label for="vi-consultation-mobile"><?= esc(lang('Website.consultation_mobile')) ?> *</label>
                            <div class="vi-consultation-modal__phone">
                                <span class="vi-consultation-modal__phone-prefix" aria-label="India country code">+91</span>
                                <input type="hidden" name="country_code" value="+91">
                                <input type="tel" id="vi-consultation-mobile" name="mobile" maxlength="10" minlength="10" pattern="[6-9][0-9]{9}" autocomplete="tel-national" inputmode="numeric" placeholder="10-digit mobile number" required>
                            </div>
                        </div>
                        <div class="vi-consultation-modal__field vi-consultation-modal__field--full">
                            <label for="vi-consultation-email"><?= esc(lang('Website.consultation_email')) ?></label>
                            <input type="email" id="vi-consultation-email" name="email" maxlength="150" autocomplete="email">
                        </div>
                    </div>
                </fieldset>

                <fieldset class="vi-consultation-modal__fieldset">
                    <legend><?= esc(lang('Website.consultation_birth_details')) ?></legend>
                    <div class="vi-consultation-modal__grid">
                        <div class="vi-consultation-modal__field">
                            <label for="vi-consultation-dob"><?= esc(lang('Website.consultation_dob')) ?> *</label>
                            <input type="date" id="vi-consultation-dob" name="date_of_birth" max="<?= date('Y-m-d') ?>" required>
                        </div>
                        <div class="vi-consultation-modal__field">
                            <label><?= esc(lang('Website.consultation_birth_time')) ?></label>
                            <div class="vi-consultation-modal__birth-time">
                                <select id="vi-birth-hour" aria-label="Birth hour" required>
                                    <option value="">HH</option>
                                    <?php for ($hour = 1; $hour <= 12; $hour++): ?>
                                        <option value="<?= $hour ?>"><?= str_pad((string) $hour, 2, '0', STR_PAD_LEFT) ?></option>
                                    <?php endfor; ?>
                                </select>
                                <select id="vi-birth-minute" aria-label="Birth minute" required>
                                    <option value="">MM</option>
                                    <?php for ($minute = 0; $minute < 60; $minute++): ?>
                                        <option value="<?= str_pad((string) $minute, 2, '0', STR_PAD_LEFT) ?>"><?= str_pad((string) $minute, 2, '0', STR_PAD_LEFT) ?></option>
                                    <?php endfor; ?>
                                </select>
                                <select id="vi-birth-period" aria-label="AM or PM" required>
                                    <option value="">AM/PM</option>
                                    <option value="AM">AM</option>
                                    <option value="PM">PM</option>
                                </select>
                            </div>
                            <input type="hidden" id="vi-consultation-birth-time" name="birth_time" value="">
                            <label class="vi-consultation-modal__checkbox">
                                <input type="checkbox" name="birth_time_unknown" value="1" id="vi-birth-time-unknown">
                                <span><?= esc(lang('Website.consultation_birth_time_unknown')) ?></span>
                            </label>
                        </div>
                        <div class="vi-consultation-modal__field">
                            <label for="vi-consultation-city"><?= esc(lang('Website.consultation_city')) ?> *</label>
                            <input type="text" id="vi-consultation-city" name="birth_city" maxlength="100" required>
                        </div>
                        <div class="vi-consultation-modal__field">
                            <label for="vi-consultation-area"><?= esc(lang('Website.consultation_area_village')) ?></label>
                            <input type="text" id="vi-consultation-area" name="birth_area_village" maxlength="120">
                        </div>
                        <div class="vi-consultation-modal__field">
                            <label for="vi-consultation-state"><?= esc(lang('Website.consultation_state')) ?> *</label>
                            <select id="vi-consultation-state" name="birth_state" required>
                                <option value=""><?= esc(lang('Website.consultation_state')) ?></option>
                                <option value="Andhra Pradesh">Andhra Pradesh</option>
                                <option value="Arunachal Pradesh">Arunachal Pradesh</option>
                                <option value="Assam">Assam</option>
                                <option value="Bihar">Bihar</option>
                                <option value="Chhattisgarh">Chhattisgarh</option>
                                <option value="Goa">Goa</option>
                                <option value="Gujarat">Gujarat</option>
                                <option value="Haryana">Haryana</option>
                                <option value="Himachal Pradesh">Himachal Pradesh</option>
                                <option value="Jharkhand">Jharkhand</option>
                                <option value="Karnataka">Karnataka</option>
                                <option value="Kerala">Kerala</option>
                                <option value="Madhya Pradesh">Madhya Pradesh</option>
                                <option value="Maharashtra">Maharashtra</option>
                                <option value="Manipur">Manipur</option>
                                <option value="Meghalaya">Meghalaya</option>
                                <option value="Mizoram">Mizoram</option>
                                <option value="Nagaland">Nagaland</option>
                                <option value="Odisha">Odisha</option>
                                <option value="Punjab">Punjab</option>
                                <option value="Rajasthan">Rajasthan</option>
                                <option value="Sikkim">Sikkim</option>
                                <option value="Tamil Nadu">Tamil Nadu</option>
                                <option value="Telangana">Telangana</option>
                                <option value="Tripura">Tripura</option>
                                <option value="Uttar Pradesh">Uttar Pradesh</option>
                                <option value="Uttarakhand">Uttarakhand</option>
                                <option value="West Bengal">West Bengal</option>
                                <option value="Andaman and Nicobar Islands">Andaman and Nicobar Islands</option>
                                <option value="Chandigarh">Chandigarh</option>
                                <option value="Dadra and Nagar Haveli and Daman and Diu">Dadra and Nagar Haveli and Daman and Diu</option>
                                <option value="Delhi">Delhi</option>
                                <option value="Jammu and Kashmir">Jammu and Kashmir</option>
                                <option value="Ladakh">Ladakh</option>
                                <option value="Lakshadweep">Lakshadweep</option>
                                <option value="Puducherry">Puducherry</option>
                            </select>
                        </div>
                        <div class="vi-consultation-modal__field">
                            <label for="vi-consultation-country"><?= esc(lang('Website.consultation_country')) ?> *</label>
                            <input type="text" id="vi-consultation-country" name="birth_country" value="India" maxlength="100" readonly required>
                        </div>
                    </div>
                </fieldset>

                <fieldset class="vi-consultation-modal__fieldset">
                    <legend><?= esc(lang('Website.consultation_preferences')) ?></legend>
                    <div class="vi-consultation-modal__grid">
                        <div class="vi-consultation-modal__field vi-consultation-modal__field--full">
                            <label for="vi-consultation-service"><?= esc(lang('Website.consultation_service_label')) ?> *</label>
                            <select id="vi-consultation-service" name="service_id" required>
                                <option value=""><?= esc(lang('Website.consultation_service_placeholder')) ?></option>
                                <optgroup label="<?= esc(lang('Website.consultation_group_free')) ?>">
                                <option value="free_enquiry" data-price="Free"><?= esc(lang('Website.consultation_service_free_enquiry')) ?> — Free</option>
                                <option value="horoscope_snapshot" data-price="Free"><?= esc(lang('Website.consultation_service_horoscope_snapshot')) ?> — Free</option>
                                <option value="annual_rashi" data-price="Free"><?= esc(lang('Website.consultation_service_annual_rashi')) ?> — Free</option>
                                <option value="service_guidance" data-price="Free"><?= esc(lang('Website.consultation_service_recommendation')) ?> — Free</option>
                                </optgroup>
                                <optgroup label="<?= esc(lang('Website.consultation_group_popular')) ?>">
                                <option value="birth_chart_analysis" data-price="₹199"><?= esc(lang('Website.consultation_service_birth_chart_analysis')) ?> — ₹199</option>
                                <option value="kundli_matching_199" data-price="₹199"><?= esc(lang('Website.consultation_service_kundli_matching_199')) ?> — ₹199</option>
                                <option value="career_business_guidance" data-price="₹199"><?= esc(lang('Website.consultation_service_career_business_guidance')) ?> — ₹199</option>
                                <option value="marriage_relationship_guidance" data-price="₹199"><?= esc(lang('Website.consultation_service_marriage_relationship_guidance')) ?> — ₹199</option>
                                <option value="financial_astrology_199" data-price="₹199"><?= esc(lang('Website.consultation_service_financial_astrology_199')) ?> — ₹199</option>
                                <option value="horoscope_predictions" data-price="₹199"><?= esc(lang('Website.consultation_service_horoscope_predictions')) ?> — ₹199</option>
                                <option value="partner_secret_insights" data-price="₹199"><?= esc(lang('Website.consultation_service_partner_secret_insights')) ?> — ₹199</option>
                                <option value="rival_opposition_insights" data-price="₹199"><?= esc(lang('Website.consultation_service_rival_opposition_insights')) ?> — ₹199</option>
                                <option value="shatru_shanti_raksha" data-price="₹199"><?= esc(lang('Website.consultation_service_shatru_shanti_raksha')) ?> — ₹199</option>
                                </optgroup>
                                <optgroup label="<?= esc(lang('Website.consultation_group_quick')) ?>">
                                <option value="one_question" data-price="₹199"><?= esc(lang('Website.consultation_service_one_question')) ?> — ₹199</option>
                                <option value="career_insight" data-price="₹299"><?= esc(lang('Website.consultation_service_career_insight')) ?> — ₹299</option>
                                <option value="business_insight" data-price="₹299"><?= esc(lang('Website.consultation_service_business_insight')) ?> — ₹299</option>
                                <option value="marriage_insight" data-price="₹299"><?= esc(lang('Website.consultation_service_marriage_insight')) ?> — ₹299</option>
                                <option value="love_insight" data-price="₹299"><?= esc(lang('Website.consultation_service_love_insight')) ?> — ₹299</option>
                                <option value="education_insight" data-price="₹299"><?= esc(lang('Website.consultation_service_education_insight')) ?> — ₹299</option>
                                <option value="finance_insight" data-price="₹299"><?= esc(lang('Website.consultation_service_finance_insight')) ?> — ₹299</option>
                                <option value="family_insight" data-price="₹299"><?= esc(lang('Website.consultation_service_family_insight')) ?> — ₹299</option>
                                <option value="prashna_basic" data-price="₹399"><?= esc(lang('Website.consultation_service_prashna_basic')) ?> — ₹399</option>
                                <option value="muhurta_basic" data-price="₹399"><?= esc(lang('Website.consultation_service_muhurta_basic')) ?> — ₹399</option>
                                <option value="gemstone_basic" data-price="₹399"><?= esc(lang('Website.consultation_service_gemstone_basic')) ?> — ₹399</option>
                                </optgroup>
                                <optgroup label="<?= esc(lang('Website.consultation_group_specialised')) ?>">
                                <option value="career_job" data-price="₹499"><?= esc(lang('Website.consultation_service_career_job')) ?> — ₹499</option>
                                <option value="business_astrology" data-price="₹499"><?= esc(lang('Website.consultation_service_business')) ?> — ₹499</option>
                                <option value="marriage_astrology" data-price="₹499"><?= esc(lang('Website.consultation_service_marriage')) ?> — ₹499</option>
                                <option value="love_relationship" data-price="₹499"><?= esc(lang('Website.consultation_service_love_relationship')) ?> — ₹499</option>
                                <option value="kundali_matching" data-price="₹499"><?= esc(lang('Website.consultation_service_kundali_matching')) ?> — ₹499</option>
                                <option value="manglik" data-price="₹499"><?= esc(lang('Website.consultation_service_manglik')) ?> — ₹499</option>
                                <option value="foreign_settlement" data-price="₹499"><?= esc(lang('Website.consultation_service_foreign')) ?> — ₹499</option>
                                <option value="education_higher" data-price="₹499"><?= esc(lang('Website.consultation_service_education')) ?> — ₹499</option>
                                <option value="wealth_finance" data-price="₹499"><?= esc(lang('Website.consultation_service_wealth_finance')) ?> — ₹499</option>
                                <option value="property_asset" data-price="₹499"><?= esc(lang('Website.consultation_service_property_asset')) ?> — ₹499</option>
                                <option value="dasha_antardasha" data-price="₹499"><?= esc(lang('Website.consultation_service_dasha')) ?> — ₹499</option>
                                <option value="sade_sati" data-price="₹499"><?= esc(lang('Website.consultation_service_sade_sati')) ?> — ₹499</option>
                                <option value="rahu_ketu" data-price="₹499"><?= esc(lang('Website.consultation_service_rahu_ketu')) ?> — ₹499</option>
                                <option value="saturn_jupiter_transit" data-price="₹499"><?= esc(lang('Website.consultation_service_saturn_jupiter')) ?> — ₹499</option>
                                <option value="annual_horoscope" data-price="₹499"><?= esc(lang('Website.consultation_service_annual_horoscope')) ?> — ₹499</option>
                                <option value="childbirth" data-price="₹499"><?= esc(lang('Website.consultation_service_childbirth')) ?> — ₹499</option>
                                <option value="family_domestic" data-price="₹499"><?= esc(lang('Website.consultation_service_family')) ?> — ₹499</option>
                                <option value="prashna_kundali" data-price="₹499"><?= esc(lang('Website.consultation_service_prashna')) ?> — ₹499</option>
                                <option value="muhurta_selection" data-price="₹499"><?= esc(lang('Website.consultation_service_muhurta')) ?> — ₹499</option>
                                <option value="gemstone_guidance" data-price="₹499"><?= esc(lang('Website.consultation_service_gemstone')) ?> — ₹499</option>
                                </optgroup>
                                <optgroup label="<?= esc(lang('Website.consultation_group_personal')) ?>">
                                <option value="basic_kundali" data-price="₹499"><?= esc(lang('Website.consultation_service_basic_kundali')) ?> — ₹499</option>
                                <option value="complete_life" data-price="₹999"><?= esc(lang('Website.consultation_service_complete_life')) ?> — ₹999</option>
                                <option value="premium_guidance" data-price="₹1,499"><?= esc(lang('Website.consultation_service_premium_guidance')) ?> — ₹1,499</option>
                                </optgroup>
                                <optgroup label="<?= esc(lang('Website.consultation_group_reports')) ?>">
                                <option value="basic_kundali_pdf" data-price="₹999"><?= esc(lang('Website.consultation_service_basic_kundali_pdf')) ?> — ₹999</option>
                                <option value="marriage_report" data-price="₹1,499"><?= esc(lang('Website.consultation_service_marriage_report')) ?> — ₹1,499</option>
                                <option value="career_report" data-price="₹1,499"><?= esc(lang('Website.consultation_service_career_report')) ?> — ₹1,499</option>
                                <option value="dasha_report" data-price="₹1,499"><?= esc(lang('Website.consultation_service_dasha_report')) ?> — ₹1,499</option>
                                <option value="birth_chart_report" data-price="₹1,999"><?= esc(lang('Website.consultation_service_birth_chart_report')) ?> — ₹1,999</option>
                                <option value="annual_report" data-price="₹1,999"><?= esc(lang('Website.consultation_service_annual_report')) ?> — ₹1,999</option>
                                </optgroup>
                            </select>
                            <div class="vi-consultation-modal__service-summary" data-service-summary aria-live="polite" hidden></div>
                        </div>
                        <div class="vi-consultation-modal__field vi-consultation-modal__field--full" data-rashi-field hidden>
                            <label for="vi-consultation-rashi"><?= esc(lang('Website.consultation_rashi')) ?> *</label>
                            <select id="vi-consultation-rashi" name="rashi">
                                <option value=""><?= esc(lang('Website.consultation_rashi_placeholder')) ?></option>
                                <option value="aries"><?= esc(lang('Website.consultation_rashi_aries')) ?></option>
                                <option value="taurus"><?= esc(lang('Website.consultation_rashi_taurus')) ?></option>
                                <option value="gemini"><?= esc(lang('Website.consultation_rashi_gemini')) ?></option>
                                <option value="cancer"><?= esc(lang('Website.consultation_rashi_cancer')) ?></option>
                                <option value="leo"><?= esc(lang('Website.consultation_rashi_leo')) ?></option>
                                <option value="virgo"><?= esc(lang('Website.consultation_rashi_virgo')) ?></option>
                                <option value="libra"><?= esc(lang('Website.consultation_rashi_libra')) ?></option>
                                <option value="scorpio"><?= esc(lang('Website.consultation_rashi_scorpio')) ?></option>
                                <option value="sagittarius"><?= esc(lang('Website.consultation_rashi_sagittarius')) ?></option>
                                <option value="capricorn"><?= esc(lang('Website.consultation_rashi_capricorn')) ?></option>
                                <option value="aquarius"><?= esc(lang('Website.consultation_rashi_aquarius')) ?></option>
                                <option value="pisces"><?= esc(lang('Website.consultation_rashi_pisces')) ?></option>
                            </select>
                        </div>
                        <div class="vi-consultation-modal__field">
                            <label for="vi-consultation-language"><?= esc(lang('Website.consultation_language')) ?></label>
                            <select id="vi-consultation-language" name="preferred_language">
                                <option value="en" <?= $currentLocale === 'en' ? 'selected' : '' ?>>English</option>
                                <option value="hi" <?= $currentLocale === 'hi' ? 'selected' : '' ?>>हिन्दी</option>
                            </select>
                        </div>
                        <div class="vi-consultation-modal__field vi-consultation-modal__field--full">
                            <label for="vi-consultation-message"><?= esc(lang('Website.consultation_message')) ?></label>
                            <textarea id="vi-consultation-message" name="additional_message" rows="4" maxlength="2000" placeholder="<?= esc(lang('Website.consultation_message_placeholder')) ?>"></textarea>
                        </div>
                    </div>
                </fieldset>

                <div class="vi-consultation-modal__consent">
                    <p><?= esc(lang('Website.consultation_privacy_note')) ?></p>
                </div>

                <div class="vi-consultation-modal__feedback" data-consultation-feedback role="status" aria-live="polite" hidden></div>

                <div class="vi-consultation-modal__actions">
                    <button type="submit" class="vi-consultation-modal__submit" name="submission_source" value="website" data-consultation-submit="website">
                        <?= esc(lang('Website.consultation_save')) ?>
                    </button>
                    <button type="submit" class="vi-consultation-modal__submit vi-consultation-modal__submit--whatsapp" name="submission_source" value="whatsapp" data-consultation-submit="whatsapp">
                        <?= esc(lang('Website.consultation_save_whatsapp')) ?>
                    </button>
                </div>
                <p class="vi-consultation-modal__consent"><small><?= esc(lang('Website.consultation_whatsapp_note')) ?></small></p>
            </form>
        </div>
    </div>
</div>

<script>
(() => {
    'use strict';

    const modal = document.getElementById('vi-consultation-modal');
    if (!modal || modal.dataset.initialized === 'true') return;
    modal.dataset.initialized = 'true';

    const form = modal.querySelector('[data-consultation-form]');
    const closeButton = modal.querySelector('[data-consultation-close]');
    const overlay = modal.querySelector('[data-consultation-overlay]');
    const feedback = modal.querySelector('[data-consultation-feedback]');
    const container = modal.querySelector('.vi-consultation-modal__container');
    const submitButtons = Array.from(modal.querySelectorAll('[data-consultation-submit]'));
    const timeHour = modal.querySelector('#vi-birth-hour');
    const timeMinute = modal.querySelector('#vi-birth-minute');
    const timePeriod = modal.querySelector('#vi-birth-period');
    const birthTimeInput = modal.querySelector('#vi-consultation-birth-time');
    const birthTimeUnknown = modal.querySelector('#vi-birth-time-unknown');
    const serviceSelect = modal.querySelector('#vi-consultation-service');
    const serviceSummary = modal.querySelector('[data-service-summary]');
    const rashiField = modal.querySelector('[data-rashi-field]');
    const rashiSelect = modal.querySelector('#vi-consultation-rashi');
    const mobileInput = modal.querySelector('#vi-consultation-mobile');

    if (!form || !closeButton || !feedback || !container || !submitButtons.length) return;

    let previousFocus = null;
    let previousBodyOverflow = '';
    let isSubmitting = false;
    let activeSubmitter = submitButtons[0];

    const getFocusableElements = () => Array.from(modal.querySelectorAll(
        'a[href], button:not(:disabled), input:not(:disabled), select:not(:disabled), textarea:not(:disabled), [tabindex]:not([tabindex="-1"])'
    )).filter((element) => !element.hidden && element.getAttribute('aria-hidden') !== 'true');

    const openModal = () => {
        if (!modal.hidden) return;
        previousFocus = document.activeElement;
        previousBodyOverflow = document.body.style.overflow;
        modal.hidden = false;
        modal.setAttribute('aria-hidden', 'false');
        document.body.style.overflow = 'hidden';
        window.requestAnimationFrame(() => {
            const firstInput = form.querySelector('input:not([type="hidden"]):not([type="checkbox"]):not(:disabled), select:not(:disabled), textarea');
            (firstInput || container).focus();
        });
    };

    const closeModal = () => {
        if (isSubmitting || modal.hidden) return;
        modal.hidden = true;
        modal.setAttribute('aria-hidden', 'true');
        document.body.style.overflow = previousBodyOverflow;
        if (previousFocus && typeof previousFocus.focus === 'function') previousFocus.focus();
        previousFocus = null;
    };

    const showFeedback = (message, type = 'error') => {
        feedback.textContent = message;
        feedback.dataset.type = type;
        feedback.hidden = false;
    };

    const clearFeedback = () => {
        feedback.textContent = '';
        feedback.hidden = true;
        delete feedback.dataset.type;
    };

    const updateBirthTime = () => {
        const unknown = birthTimeUnknown.checked;
        [timeHour, timeMinute, timePeriod].forEach((field) => {
            field.required = !unknown;
            field.disabled = unknown;
        });
        if (unknown) {
            timeHour.value = '';
            timeMinute.value = '';
            timePeriod.value = '';
            birthTimeInput.value = '';
        } else if (timeHour.value && timeMinute.value && timePeriod.value) {
            birthTimeInput.value = `${timeHour.value.padStart(2, '0')}:${timeMinute.value} ${timePeriod.value}`;
        } else {
            birthTimeInput.value = '';
        }
    };

    const updateService = () => {
        const option = serviceSelect.options[serviceSelect.selectedIndex];
        const selected = serviceSelect.value;
        const isAnnualRashi = selected === 'annual_rashi';
        rashiField.hidden = !isAnnualRashi;
        rashiSelect.required = isAnnualRashi;
        if (!isAnnualRashi) rashiSelect.value = '';
        if (!selected || !option) {
            serviceSummary.hidden = true;
            serviceSummary.textContent = '';
            return;
        }
        serviceSummary.hidden = false;
        serviceSummary.textContent = '';
        const strong = document.createElement('strong');
        strong.textContent = option.textContent.trim();
        serviceSummary.append(strong);
    };

    updateBirthTime();
    updateService();
    birthTimeUnknown.addEventListener('change', updateBirthTime);
    [timeHour, timeMinute, timePeriod].forEach((field) => field.addEventListener('change', updateBirthTime));
    serviceSelect.addEventListener('change', updateService);

    mobileInput.addEventListener('input', () => {
        mobileInput.value = mobileInput.value.replace(/\D/g, '').slice(0, 10);
    });

    document.addEventListener('click', (event) => {
        if (!(event.target instanceof Element)) return;
        const trigger = event.target.closest('[data-consultation-open]');
        if (!trigger) return;
        event.preventDefault();
        openModal();
    });

    closeButton.addEventListener('click', closeModal);
    overlay?.addEventListener('click', closeModal);

    document.addEventListener('keydown', (event) => {
        if (modal.hidden) return;
        if (event.key === 'Escape') {
            event.preventDefault();
            closeModal();
            return;
        }
        if (event.key !== 'Tab') return;
        const focusable = getFocusableElements();
        if (!focusable.length) {
            event.preventDefault();
            container.focus();
            return;
        }
        const first = focusable[0];
        const last = focusable[focusable.length - 1];
        if (event.shiftKey && (document.activeElement === first || !modal.contains(document.activeElement))) {
            event.preventDefault();
            last.focus();
        } else if (!event.shiftKey && (document.activeElement === last || !modal.contains(document.activeElement))) {
            event.preventDefault();
            first.focus();
        }
    });

    submitButtons.forEach((button) => button.addEventListener('click', () => {
        activeSubmitter = button;
    }));

    const buildWhatsAppMessage = (data) => {
        const value = (key) => String(data.get(key) || '').trim();
        const serviceOption = serviceSelect.options[serviceSelect.selectedIndex];
        const lines = [
            'VedicInsight Consultation Enquiry',
            `Name: ${value('full_name')}`,
            `Mobile: +91 ${value('mobile')}`,
            `Email: ${value('email') || 'Not provided'}`,
            `Date of Birth: ${value('date_of_birth')}`,
            `Time of Birth: ${value('birth_time') || 'Not known'}`,
            `Birth Place: ${value('birth_area_village') ? value('birth_area_village') + ', ' : ''}${value('birth_city')}, ${value('birth_state')}, ${value('birth_country')}`,
            `Selected Service: ${serviceOption ? serviceOption.textContent.trim() : ''}`
        ];
        if (value('rashi')) lines.push(`Rashi: ${value('rashi')}`);
        lines.push(`Preferred Language: ${value('preferred_language') === 'hi' ? 'Hindi' : 'English'}`);
        if (value('additional_message')) lines.push(`Message: ${value('additional_message')}`);
        return lines.join('\n');
    };

    form.addEventListener('submit', async (event) => {
        event.preventDefault();
        if (isSubmitting) return;
        clearFeedback();
        updateBirthTime();
        updateService();

        if (!form.checkValidity()) {
            form.reportValidity();
            return;
        }
        if (!birthTimeUnknown.checked && !birthTimeInput.value) {
            showFeedback('Please enter the birth time including AM or PM.');
            return;
        }

        const submitter = event.submitter || activeSubmitter;
        const sendToWhatsApp = submitter?.value === 'whatsapp';
        const endpoint = form.dataset.endpoint;
        if (!endpoint) {
            showFeedback('Consultation submission endpoint is not configured.');
            return;
        }

        const formData = new FormData(form);
        formData.set('submission_source', sendToWhatsApp ? 'whatsapp' : 'website');
        const whatsappMessage = sendToWhatsApp ? buildWhatsAppMessage(formData) : '';
        let whatsappWindow = null;
        if (sendToWhatsApp) {
            whatsappWindow = window.open('about:blank', '_blank');
        }

        isSubmitting = true;
        submitButtons.forEach((button) => {
            button.disabled = true;
            button.setAttribute('aria-busy', 'true');
        });

        try {
            const response = await fetch(endpoint, {
                method: 'POST',
                body: formData,
                headers: { 'Accept': 'application/json', 'X-Requested-With': 'XMLHttpRequest' },
                credentials: 'same-origin'
            });
            let result;
            try {
                result = await response.json();
            } catch {
                throw new Error('The server returned an unexpected response. Please try again.');
            }

            if (result.csrfHash) {
                const csrfInput = form.querySelector('input[type="hidden"][name^="csrf_"]');
                if (csrfInput) csrfInput.value = result.csrfHash;
            }
            if (!response.ok || !result.success) {
                const validationErrors = result.errors ? Object.values(result.errors).join(' ') : '';
                throw new Error(validationErrors || result.message || 'Unable to submit your consultation request.');
            }

            if (sendToWhatsApp) {
                const whatsappUrl = `https://wa.me/918050107987?text=${encodeURIComponent(whatsappMessage)}`;
                if (whatsappWindow && !whatsappWindow.closed) {
                    whatsappWindow.location.href = whatsappUrl;
                } else {
                    window.location.href = whatsappUrl;
                }
                showFeedback(result.message || 'Your enquiry has been saved. WhatsApp is opening with your details.', 'success');
            } else {
                showFeedback(result.message || 'Your enquiry has been saved successfully.', 'success');
            }

            form.reset();
            activeSubmitter = submitButtons[0];
            updateBirthTime();
            updateService();
        } catch (error) {
            if (whatsappWindow && !whatsappWindow.closed) whatsappWindow.close();
            showFeedback(error.message || 'Something went wrong. Please try again.', 'error');
        } finally {
            isSubmitting = false;
            submitButtons.forEach((button) => {
                button.disabled = false;
                button.removeAttribute('aria-busy');
            });
        }
    });
})();
</script>
