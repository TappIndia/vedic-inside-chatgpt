(() => {
    'use strict';

    const modal = document.getElementById('vi-consultation-modal');

    if (!modal || modal.dataset.initialized === 'true') {
        return;
    }

    modal.dataset.initialized = 'true';

    const form = modal.querySelector('[data-consultation-form]');
    const closeButton = modal.querySelector('[data-consultation-close]');
    const overlay = modal.querySelector('.vi-consultation-modal__overlay');
    const submitButton = modal.querySelector('[data-consultation-submit]');
    const feedback = modal.querySelector('[data-consultation-feedback]');

    const birthTimeInput = modal.querySelector('#vi-consultation-birth-time');
    const birthTimeUnknown = modal.querySelector('#vi-birth-time-unknown');

    if (!form || !closeButton || !submitButton || !feedback) {
        return;
    }

    let previousFocus = null;
    let isSubmitting = false;

    const originalSubmitText = submitButton.textContent.trim();

    /**
     * Open consultation modal.
     */
    const openModal = () => {
        previousFocus = document.activeElement;

        modal.hidden = false;
        modal.setAttribute('aria-hidden', 'false');

        document.body.style.overflow = 'hidden';

        window.requestAnimationFrame(() => {
            const firstInput = form.querySelector(
                'input:not([type="hidden"]):not([type="checkbox"]), select, textarea'
            );

            firstInput?.focus();
        });
    };

    /**
     * Close consultation modal.
     */
    const closeModal = () => {
        if (isSubmitting) {
            return;
        }

        modal.hidden = true;
        modal.setAttribute('aria-hidden', 'true');

        document.body.style.overflow = '';

        previousFocus?.focus();

        previousFocus = null;
    };

    /**
     * Display feedback safely.
     */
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

    /**
     * Toggle birth time requirement.
     */
    const updateBirthTime = () => {
        if (!birthTimeInput || !birthTimeUnknown) {
            return;
        }

        const unknown = birthTimeUnknown.checked;

        birthTimeInput.required = !unknown;
        birthTimeInput.disabled = unknown;

        if (unknown) {
            birthTimeInput.value = '';
        }
    };

    updateBirthTime();

    birthTimeUnknown?.addEventListener('change', updateBirthTime);

    /**
     * Open modal from any consultation trigger.
     */
    document.addEventListener('click', (event) => {
        const trigger = event.target.closest('[data-consultation-open]');

        if (!trigger) {
            return;
        }

        event.preventDefault();
        openModal();
    });

    /**
     * Close modal.
     */
    closeButton.addEventListener('click', closeModal);

    overlay?.addEventListener('click', closeModal);

    /**
     * Escape key closes modal.
     */
    document.addEventListener('keydown', (event) => {
        if (event.key === 'Escape' && !modal.hidden) {
            closeModal();
        }
    });

    /**
     * Submit button triggers form submission.
     */
    submitButton.addEventListener('click', () => {
        if (typeof form.requestSubmit === 'function') {
            form.requestSubmit();
        } else {
            form.dispatchEvent(
                new Event('submit', {
                    bubbles: true,
                    cancelable: true
                })
            );
        }
    });

    /**
     * Handle AJAX consultation submission.
     */
    form.addEventListener('submit', async (event) => {
        event.preventDefault();

        if (isSubmitting) {
            return;
        }

        clearFeedback();
        updateBirthTime();

        if (!form.checkValidity()) {
            form.reportValidity();
            return;
        }

        // The endpoint will be added to the modal form
        // in the next integration step.
        const endpoint = form.dataset.endpoint;

        if (!endpoint) {
            showFeedback(
                'Consultation submission endpoint is not configured.'
            );
            return;
        }

        isSubmitting = true;

        submitButton.disabled = true;
        submitButton.setAttribute('aria-busy', 'true');

        submitButton.textContent = 'Submitting...';

        try {
            const response = await fetch(endpoint, {
                method: 'POST',
                body: new FormData(form),
                headers: {
                    'Accept': 'application/json',
                    'X-Requested-With': 'XMLHttpRequest'
                },
                credentials: 'same-origin'
            });

            const result = await response.json();

            // Support regenerated CSRF tokens.
            if (result.csrfHash) {
                const csrfInput = form.querySelector(
                    'input[type="hidden"][name]'
                );

                if (csrfInput && csrfInput.name.startsWith('csrf_')) {
                    csrfInput.value = result.csrfHash;
                }
            }

            if (!response.ok || !result.success) {
                const validationErrors = result.errors
                    ? Object.values(result.errors).join(' ')
                    : '';

                throw new Error(
                    validationErrors ||
                    result.message ||
                    'Unable to submit your consultation request.'
                );
            }

            showFeedback(
                result.message || 'Your consultation request was submitted successfully.',
                'success'
            );

            form.reset();

            updateBirthTime();

        } catch (error) {
            showFeedback(
                error.message || 'Something went wrong. Please try again.',
                'error'
            );

        } finally {
            isSubmitting = false;

            submitButton.disabled = false;
            submitButton.removeAttribute('aria-busy');

            submitButton.textContent = originalSubmitText;
        }
    });

})();
