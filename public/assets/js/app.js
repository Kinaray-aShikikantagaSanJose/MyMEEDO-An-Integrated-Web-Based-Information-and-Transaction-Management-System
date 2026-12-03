/**
 * MyMEEDO Frontend Interactions:
 * - Responsive mobile menu toggle
 * - Subtle scroll-reveal observer
 * - Client-side & AJAX transaction form submission with loading states
 * - Contact form AJAX submission
 */

document.addEventListener('DOMContentLoaded', () => {
    // Replace existing flash banners with SweetAlert2 modal notifications.
    const flashNode = document.querySelector('.fixed.top-24[role="status"]');
    if (flashNode && typeof Swal !== 'undefined') {
        const closeButton = flashNode.querySelector('button');
        if (closeButton) closeButton.remove();
        const message = (flashNode.textContent || '').trim();
        const isError = flashNode.querySelector('.bg-red-50, .text-red-800') !== null;
        flashNode.remove();
        if (message) Swal.fire({
            icon: isError ? 'error' : 'success',
            title: isError ? 'Action not completed' : 'Done',
            text: message,
            confirmButtonColor: '#245b86',
        });
    }

    // Upgrade existing inline confirmations and important admin form updates.
    document.querySelectorAll('form[onsubmit*="confirm("]').forEach((form) => {
        form.removeAttribute('onsubmit');
        form.dataset.swalConfirm = 'true';
        form.dataset.swalTitle = 'Confirm this action?';
        form.dataset.swalText = 'Please review before continuing.';
        form.dataset.swalConfirmText = 'Continue';
        form.dataset.swalIcon = 'warning';
    });
    document.querySelectorAll('form.admin-status-form').forEach((form) => {
        form.dataset.swalConfirm = 'true';
        form.dataset.swalTitle = 'Save transaction status?';
        form.dataset.swalText = 'The customer will receive an email notification when the status is updated.';
        form.dataset.swalConfirmText = 'Save status';
        form.dataset.swalIcon = 'question';
    });
    document.querySelectorAll('form.admin-user-controls').forEach((form) => {
        form.dataset.swalConfirm = 'true';
        form.dataset.swalTitle = 'Save account access?';
        form.dataset.swalText = 'This updates the selected user role and active status.';
        form.dataset.swalConfirmText = 'Save access';
        form.dataset.swalIcon = 'question';
    });

    document.addEventListener('submit', async (event) => {
        const form = event.target instanceof HTMLFormElement ? event.target : null;
        if (!form || !form.matches('form[data-swal-confirm]')) return;
        if (form.dataset.swalConfirmed === 'true') {
            delete form.dataset.swalConfirmed;
            return;
        }

        event.preventDefault();
        const submitter = event.submitter instanceof HTMLElement ? event.submitter : null;
        const config = {
            icon: form.dataset.swalIcon || 'warning',
            title: form.dataset.swalTitle || 'Are you sure?',
            text: form.dataset.swalText || 'Please confirm this action.',
            showCancelButton: true,
            confirmButtonText: form.dataset.swalConfirmText || 'Confirm',
            cancelButtonText: 'Keep record',
            confirmButtonColor: '#a33e3e',
            cancelButtonColor: '#64748b',
            reverseButtons: true,
            focusCancel: true,
        };

        if (typeof Swal === 'undefined') {
            if (window.confirm(config.text)) {
                form.dataset.swalConfirmed = 'true';
                form.requestSubmit(submitter || undefined);
            }
            return;
        }

        const result = await Swal.fire(config);
        if (result.isConfirmed) {
            form.dataset.swalConfirmed = 'true';
            form.requestSubmit(submitter || undefined);
        }
    });

    // 1. Mobile Navigation Toggle
    const mobileBtn = document.getElementById('mobile-menu-button');
    const mobileMenu = document.getElementById('mobile-menu');
    if (mobileBtn && mobileMenu) {
        const menuIcon = mobileBtn.querySelector('[data-menu-icon]');
        const setMenuOpen = (open) => {
            mobileMenu.classList.toggle('hidden', !open);
            mobileBtn.setAttribute('aria-expanded', String(open));
            mobileBtn.setAttribute('aria-label', open ? 'Close navigation menu' : 'Open navigation menu');
            mobileMenu.setAttribute('aria-hidden', String(!open));
            if (menuIcon) {
                menuIcon.setAttribute('d', open
                    ? 'M6 6l12 12M18 6L6 18'
                    : 'M4 6h16M4 12h16M4 18h16');
            }
        };

        mobileBtn.addEventListener('click', () => {
            setMenuOpen(mobileBtn.getAttribute('aria-expanded') !== 'true');
        });

        mobileMenu.querySelectorAll('a').forEach((link) => {
            link.addEventListener('click', () => setMenuOpen(false));
        });

        document.addEventListener('keydown', (event) => {
            if (event.key === 'Escape') setMenuOpen(false);
        });

        document.addEventListener('click', (event) => {
            if (mobileBtn.getAttribute('aria-expanded') !== 'true') return;
            if (!mobileMenu.contains(event.target) && !mobileBtn.contains(event.target)) {
                setMenuOpen(false);
            }
        });
    }

    // 2. Scroll-reveal is intentionally not used: page content stays visible
    // without depending on IntersectionObserver or scroll position.

    // 3. Transaction Forms (AJAX + Validation + Loading Spinner + SweetAlert2 Receipt)
    const txForms = document.querySelectorAll('form[data-transaction-form]');
    txForms.forEach((form) => {
        form.addEventListener('submit', async (event) => {
            event.preventDefault();
            clearFormErrors(form);

            // Client-side validation check
            if (!validateTransactionFormClient(form)) {
                return;
            }

            const submitBtn = form.querySelector('button[type="submit"]');
            const originalHtml = submitBtn ? submitBtn.innerHTML : '';
            form.setAttribute('aria-busy', 'true');
            if (submitBtn) {
                submitBtn.disabled = true;
                submitBtn.innerHTML = '<span class="mymeedo-spinner mr-2"></span> Submitting &amp; Sending Confirmation...';
            }

            const actionUrl = form.getAttribute('action');
            const formData = new FormData(form);

            try {
                const response = await fetch(actionUrl, {
                    method: 'POST',
                    headers: {
                        'Accept': 'application/json',
                        'X-Requested-With': 'XMLHttpRequest',
                    },
                    body: formData,
                });

                const data = await response.json().catch(() => ({
                    ok: false,
                    errors: { form: 'Unexpected server response. Please try again.' },
                }));

                if (!response.ok || !data.ok) {
                    if (response.status === 401) {
                        window.location.href = '/login';
                        return;
                    }
                    displayFormErrors(form, data.errors || { form: data.message || 'Please check your entries and try again.' });
                    return;
                }

                const tx = data.transaction || {};
                const emailInfo = data.email || {};
                const emailBadge =
                    emailInfo.status === 'sent'
                        ? `<div class="mt-3 p-3 rounded-xl bg-emerald-50 border border-emerald-200 text-emerald-800 text-sm">✉️ ${escapeHtml(emailInfo.message || 'Confirmation email sent.')}</div>`
                        : `<div class="mt-3 p-3 rounded-xl bg-amber-50 border border-amber-200 text-amber-800 text-sm">ℹ️ ${escapeHtml(emailInfo.message || 'Transaction saved successfully.')}</div>`;

                if (typeof Swal !== 'undefined') {
                    Swal.fire({
                        icon: 'success',
                        title: tx.transaction_name || 'Transaction Submitted',
                        html: `
                            <p class="text-gray-600 text-sm mb-3">Your request has been saved securely in MyMEEDO.</p>
                            <div class="p-3 rounded-xl bg-blue-50 border border-blue-200 text-left text-sm">
                                <div class="text-xs uppercase tracking-wider text-blue-600 font-bold">Reference Number</div>
                                <div class="text-lg font-extrabold text-blue-900 font-mono mt-0.5">${escapeHtml(tx.reference_number || '')}</div>
                                <div class="text-xs text-gray-600 mt-1">Submitted: ${escapeHtml(tx.submitted_at_formatted || '')}</div>
                            </div>
                            ${emailBadge}
                        `,
                        confirmButtonColor: '#1d4ed8',
                        confirmButtonText: 'View Transaction Receipt',
                        showCancelButton: true,
                        cancelButtonText: 'Back to Services',
                    }).then((res) => {
                        if (res.isConfirmed && data.redirect) {
                            window.location.href = data.redirect;
                        } else {
                            window.location.href = '/services';
                        }
                    });
                } else if (data.redirect) {
                    window.location.href = data.redirect;
                }
            } catch (err) {
                displayFormErrors(form, {
                    form: 'Network error while submitting your request. Please check your connection and try again.',
                });
            } finally {
                form.removeAttribute('aria-busy');
                if (submitBtn) {
                    submitBtn.disabled = false;
                    submitBtn.innerHTML = originalHtml;
                }
            }
        });
    });

    // 4. Contact Page AJAX Form
    const contactForm = document.getElementById('contact-form');
    if (contactForm) {
        contactForm.addEventListener('submit', async (event) => {
            event.preventDefault();
            clearFormErrors(contactForm);

            if (!contactForm.checkValidity()) {
                contactForm.reportValidity();
                return;
            }

            const submitBtn = contactForm.querySelector('button[type="submit"]');
            const originalHtml = submitBtn ? submitBtn.innerHTML : '';
            contactForm.setAttribute('aria-busy', 'true');
            if (submitBtn) {
                submitBtn.disabled = true;
                submitBtn.innerHTML = '<span class="mymeedo-spinner mr-2"></span> Sending Message...';
            }

            try {
                const response = await fetch('/api/contact', {
                    method: 'POST',
                    headers: {
                        'Accept': 'application/json',
                        'X-Requested-With': 'XMLHttpRequest',
                    },
                    body: new FormData(contactForm),
                });
                const data = await response.json();
                if (!response.ok || !data.ok) {
                    displayFormErrors(contactForm, data.errors || { form: 'Unable to send message.' });
                    return;
                }
                if (typeof Swal !== 'undefined') {
                    Swal.fire({
                        icon: 'success',
                        title: 'Message Sent!',
                        text: data.message || 'Thank you! Your message has been received.',
                        confirmButtonColor: '#1d4ed8',
                        confirmButtonText: 'Done',
                    });
                }
                contactForm.reset();
            } catch (err) {
                displayFormErrors(contactForm, { form: 'Network error. Please try again.' });
            } finally {
                contactForm.removeAttribute('aria-busy');
                if (submitBtn) {
                    submitBtn.disabled = false;
                    submitBtn.innerHTML = originalHtml;
                }
            }
        });
    }

    // 5. Auth Forms Loading Indicator
    document.querySelectorAll('form[data-loading-form]').forEach((form) => {
        form.addEventListener('submit', () => {
            if (!form.checkValidity()) return;
            const btn = form.querySelector('button[type="submit"]');
            form.setAttribute('aria-busy', 'true');
            if (btn) {
                btn.disabled = true;
                btn.innerHTML = '<span class="mymeedo-spinner mr-2"></span> Please wait...';
            }
        });
    });
});

function validateTransactionFormClient(form) {
    const errors = {};
    const requiredFields = form.querySelectorAll('[required]');
    requiredFields.forEach((field) => {
        const val = (field.value || '').trim();
        if (!val) {
            const label = form.querySelector(`label[for="${field.id}"]`);
            const name = label ? label.textContent.replace('*', '').trim() : field.name;
            errors[field.name] = `${name} is required.`;
        }
    });

    const startTime = form.querySelector('input[name="start_time"]');
    const endTime = form.querySelector('input[name="end_time"]');
    if (startTime && endTime && startTime.value && endTime.value && endTime.value <= startTime.value) {
        errors['end_time'] = 'End Time must be later than Start Time.';
    }

    if (Object.keys(errors).length > 0) {
        displayFormErrors(form, errors);
        return false;
    }

    if (!form.checkValidity()) {
        form.reportValidity();
        return false;
    }

    return true;
}

function clearFormErrors(form) {
    const summary = form.querySelector('[data-form-error-summary]');
    if (summary) {
        summary.classList.add('hidden');
        summary.innerHTML = '';
    }
    form.querySelectorAll('.field-error-border').forEach((el) => el.classList.remove('field-error-border'));
    form.querySelectorAll('[data-field-error]').forEach((el) => {
        el.textContent = '';
        el.classList.add('hidden');
    });
}

function displayFormErrors(form, errors) {
    const summary = form.querySelector('[data-form-error-summary]');
    const messages = [];

    Object.entries(errors).forEach(([field, msg]) => {
        messages.push(msg);
        const input = form.querySelector(`[name="${CSS.escape(field)}"]`);
        if (input) {
            input.classList.add('field-error-border');
        }
        const fieldErr = form.querySelector(`[data-field-error="${CSS.escape(field)}"]`);
        if (fieldErr) {
            fieldErr.textContent = msg;
            fieldErr.classList.remove('hidden');
        }
    });

    if (summary && messages.length > 0) {
        summary.innerHTML = `
            <div class="font-semibold mb-1">Please review the following:</div>
            <ul class="list-disc pl-5 space-y-0.5">${messages.map((m) => `<li>${escapeHtml(m)}</li>`).join('')}</ul>
        `;
        summary.classList.remove('hidden');
        summary.scrollIntoView({ behavior: 'smooth', block: 'center' });
    }
}

function escapeHtml(str) {
    return String(str)
        .replace(/&/g, '&amp;')
        .replace(/</g, '&lt;')
        .replace(/>/g, '&gt;')
        .replace(/"/g, '&quot;')
        .replace(/'/g, '&#039;');
}
