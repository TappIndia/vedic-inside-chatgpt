<?php

/**
 * VedicInsight — Announcement Bar
 *
 * Configurable view variables:
 * - $announcementActive
 * - $announcementMessage
 * - $announcementUrl
 * - $announcementLinkText
 */

// Announcement visibility
$announcementActive = isset($announcementActive)
    ? (bool) $announcementActive
    : true;

// Translated announcement message
$defaultAnnouncementMessage = lang('Website.announcement_message');

$announcementMessage = isset($announcementMessage)
    && is_string($announcementMessage)
    && trim($announcementMessage) !== ''
        ? trim($announcementMessage)
        : $defaultAnnouncementMessage;

// Optional announcement link
$announcementUrl = isset($announcementUrl)
    && is_string($announcementUrl)
        ? trim($announcementUrl)
        : '';

// Allow only HTTP(S), root-relative and fragment destinations
$announcementHasLink = $announcementUrl !== ''
    && preg_match(
        '~^(?:https?://|/(?!/)|#)~i',
        $announcementUrl
    ) === 1;

// Translated optional link label
$defaultAnnouncementLinkText = lang('Website.announcement_link_text');

$announcementLinkText = isset($announcementLinkText)
    && is_string($announcementLinkText)
    && trim($announcementLinkText) !== ''
        ? trim($announcementLinkText)
        : $defaultAnnouncementLinkText;

// Translated accessibility label
$announcementAriaLabel = lang('Website.announcement_aria_label');

?>

<?php if ($announcementActive): ?>

    <aside
        id="vi-announcement-bar"
        class="vi-announcement relative isolate flex w-full items-center justify-center overflow-hidden px-3 py-1.5 text-center"
        aria-label="<?= esc($announcementAriaLabel, 'attr') ?>"
    >

        <div class="vi-announcement__content flex w-full items-center justify-center gap-2 sm:gap-3">

            <!-- Left decorative lotus -->
            <svg
                class="vi-announcement__ornament shrink-0"
                viewBox="0 0 28 20"
                fill="none"
                xmlns="http://www.w3.org/2000/svg"
                aria-hidden="true"
                focusable="false"
            >
                <path
                    d="M14 17C10.5 12.5 10.5 6.5 14 2C17.5 6.5 17.5 12.5 14 17Z"
                    fill="currentColor"
                />
                <path
                    d="M12 17C7 15 4 11 5 7C9 8 12 11 12 17Z"
                    fill="currentColor"
                />
                <path
                    d="M16 17C21 15 24 11 23 7C19 8 16 11 16 17Z"
                    fill="currentColor"
                />
                <path
                    d="M3 18H25"
                    stroke="currentColor"
                    stroke-width="0.8"
                    stroke-linecap="round"
                />
            </svg>

            <!-- Decorative separator -->
            <span
                class="vi-announcement__separator"
                aria-hidden="true"
            ></span>

            <!-- Announcement message -->
            <div class="vi-announcement__message">

                <span>
                    <?= esc($announcementMessage) ?>
                </span>

                <?php if ($announcementHasLink): ?>

                    <a
                        href="<?= esc($announcementUrl, 'attr') ?>"
                        class="vi-announcement__link"
                    >
                        <?= esc($announcementLinkText) ?>
                    </a>

                <?php endif; ?>

            </div>

            <!-- Decorative separator -->
            <span
                class="vi-announcement__separator"
                aria-hidden="true"
            ></span>

            <!-- Right decorative lotus -->
            <svg
                class="vi-announcement__ornament shrink-0"
                viewBox="0 0 28 20"
                fill="none"
                xmlns="http://www.w3.org/2000/svg"
                aria-hidden="true"
                focusable="false"
            >
                <path
                    d="M14 17C10.5 12.5 10.5 6.5 14 2C17.5 6.5 17.5 12.5 14 17Z"
                    fill="currentColor"
                />
                <path
                    d="M12 17C7 15 4 11 5 7C9 8 12 11 12 17Z"
                    fill="currentColor"
                />
                <path
                    d="M16 17C21 15 24 11 23 7C19 8 16 11 16 17Z"
                    fill="currentColor"
                />
                <path
                    d="M3 18H25"
                    stroke="currentColor"
                    stroke-width="0.8"
                    stroke-linecap="round"
                />
            </svg>

        </div>

    </aside>

<?php endif; ?>


<style>
    /* VEDICINSIGHT — ANNOUNCEMENT BAR */

    #vi-announcement-bar.vi-announcement {
        display: flex;
        width: 100%;
        min-height: 29px;
        align-items: center;
        justify-content: center;
        padding: 6px 12px;

        background-color: var(--vi-page);
        border-bottom: 1px solid var(--vi-border-strong);
        color: var(--vi-accent-highlight);
        font-family: var(--vi-font-body);
        box-sizing: border-box;
    }

    #vi-announcement-bar .vi-announcement__content {
        display: flex;
        width: 100%;
        max-width: 100%;
        align-items: center;
        justify-content: center;
        flex-wrap: wrap;
        gap: 10px;
        line-height: 1.5;
    }

    #vi-announcement-bar .vi-announcement__ornament {
        display: block;
        width: 18px;
        height: 14px;
        flex-shrink: 0;
        color: var(--vi-accent);
    }

    #vi-announcement-bar .vi-announcement__separator {
        display: inline-block;
        width: 4px;
        height: 4px;
        flex-shrink: 0;
        background-color: var(--vi-accent);
        transform: rotate(45deg);
    }

    #vi-announcement-bar .vi-announcement__message {
        min-width: 0;
        text-align: center;
        font-size: 11px;
        font-weight: 500;
        letter-spacing: 0.035em;
        overflow-wrap: anywhere;
    }

    #vi-announcement-bar .vi-announcement__link {
        display: inline-block;
        margin-left: 8px;
        color: var(--vi-text-primary);
        text-decoration: underline;
        text-decoration-color: var(--vi-accent);
        text-underline-offset: 3px;
        transition: color 200ms ease;
    }

    #vi-announcement-bar .vi-announcement__link:hover {
        color: var(--vi-accent-highlight);
    }

    #vi-announcement-bar .vi-announcement__link:focus-visible {
        outline: 2px solid var(--vi-focus);
        outline-offset: 3px;
    }

    @media (max-width: 480px) {
        #vi-announcement-bar.vi-announcement {
            padding: 7px 10px;
        }

        #vi-announcement-bar .vi-announcement__content {
            gap: 7px;
        }

        #vi-announcement-bar .vi-announcement__ornament {
            width: 15px;
            height: 12px;
        }

        #vi-announcement-bar .vi-announcement__message {
            font-size: 10px;
            letter-spacing: 0.015em;
        }

        #vi-announcement-bar .vi-announcement__link {
            margin-left: 4px;
        }
    }

    @media (prefers-reduced-motion: reduce) {
        #vi-announcement-bar .vi-announcement__link {
            transition: none;
        }
    }
</style>
