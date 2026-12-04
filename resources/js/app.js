import './bootstrap';
import { initThemeDropdowns } from './theme-dropdown';
import { initFormSubmitGuards, unlockFormSubmission } from './form-submit-guard';

document.addEventListener('DOMContentLoaded', () => {
    const revealItems = document.querySelectorAll('.reveal');
    if ('IntersectionObserver' in window) {
        const observer = new IntersectionObserver((entries) => {
            entries.forEach((entry) => {
                if (entry.isIntersecting) {
                    entry.target.classList.add('is-visible');
                    observer.unobserve(entry.target);
                }
            });
        }, { threshold: 0.12 });

        revealItems.forEach((item) => observer.observe(item));
    } else {
        revealItems.forEach((item) => item.classList.add('is-visible'));
    }

    initThemeDropdowns();
    initFormSubmitGuards();
    window.unlockFormSubmission = unlockFormSubmission;

    const phoneInput = document.querySelector('.contact-form input[name="phone"]');
    if (phoneInput) {
        phoneInput.addEventListener('input', () => {
            phoneInput.value = phoneInput.value.replace(/\D/g, '').slice(0, 10);
        });
    }

    const contactForm = document.querySelector('.contact-form');
    if (contactForm) {
        contactForm.setAttribute('data-loading-text', 'Sending...');
        contactForm.addEventListener('submit', (event) => {
            const requiredSelects = contactForm.querySelectorAll('select[required]');

            for (const select of requiredSelects) {
                if (! select.value) {
                    event.preventDefault();
                    unlockFormSubmission(contactForm);
                    select.setCustomValidity('Please complete this field.');
                    select.reportValidity();
                    select.closest('label')?.querySelector('.theme-dd__trigger')?.focus();
                    return;
                }

                select.setCustomValidity('');
            }
        });
    }
});
