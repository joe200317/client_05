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

    // Keep Contact form custom dropdowns working for multiple fields.
    const contactDropdownLabels = document.querySelectorAll('.contact-form-grid label');

    const closeAllContactDropdowns = () => {
        contactDropdownLabels.forEach((label) => {
            const dropdown = label.querySelector('.contact-dropdown');
            const menu = label.querySelector('.contact-dropdown-menu');
            dropdown?.setAttribute('aria-expanded', 'false');
            menu?.classList.remove('is-open');
        });
    };

    contactDropdownLabels.forEach((label) => {
        const dropdown = label.querySelector('.contact-dropdown');
        const dropdownMenu = label.querySelector('.contact-dropdown-menu');
        const dropdownValue = label.querySelector('.contact-dropdown-value');
        const nativeSelect = label.querySelector('.contact-native-select');

        if (! dropdown || ! dropdownMenu || ! dropdownValue || ! nativeSelect) {
            return;
        }

        const closeDropdown = () => {
            dropdown.setAttribute('aria-expanded', 'false');
            dropdownMenu.classList.remove('is-open');
        };

        dropdown.addEventListener('click', () => {
            const isOpen = dropdown.getAttribute('aria-expanded') === 'true';
            closeAllContactDropdowns();

            if (! isOpen) {
                dropdown.setAttribute('aria-expanded', 'true');
                dropdownMenu.classList.add('is-open');
                dropdownMenu.querySelector('button')?.focus();
            }
        });

        dropdownMenu.querySelectorAll('button').forEach((option) => {
            option.addEventListener('click', () => {
                dropdownMenu.querySelectorAll('button').forEach((item) => item.classList.remove('is-selected'));
                option.classList.add('is-selected');
                dropdownValue.textContent = option.textContent.trim();
                nativeSelect.value = option.dataset.value || '';
                nativeSelect.setCustomValidity('');
                closeDropdown();
                dropdown.focus();
            });
        });

        dropdown.addEventListener('keydown', (event) => {
            if (event.key === 'Escape') {
                closeDropdown();
            }
        });
    });

    document.addEventListener('click', (event) => {
        if (! event.target.closest('.contact-form-grid label')) {
            closeAllContactDropdowns();
        }
    });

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
            const requiredSelects = contactForm.querySelectorAll('.contact-native-select[required]');

            for (const select of requiredSelects) {
                if (! select.value) {
                    event.preventDefault();
                    unlockFormSubmission(contactForm);
                    select.setCustomValidity('Please complete this field.');
                    select.reportValidity();
                    select.closest('label')?.querySelector('.contact-dropdown')?.focus();
                    return;
                }

                select.setCustomValidity('');
            }
        });
    }
});
