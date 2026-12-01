/**
 * QuickPOS Main Script
 * Handles accessible mobile navigation toggle and dismissal interactions.
 */

(function () {
    'use strict';

    const header = document.getElementById('site-header');
    const navToggle = document.getElementById('nav-toggle');
    const primaryNav = document.getElementById('primary-nav');

    if (!header || !navToggle || !primaryNav) {
        return;
    }

    const desktopMediaQuery = window.matchMedia('(min-width: 768px)');

    /**
     * Open or close the mobile navigation menu and sync ARIA attributes.
     * @param {boolean} isOpen
     */
    function setMenuOpen(isOpen) {
        primaryNav.classList.toggle('is-open', isOpen);
        navToggle.setAttribute('aria-expanded', String(isOpen));
        navToggle.setAttribute(
            'aria-label',
            isOpen ? 'Close navigation menu' : 'Open navigation menu'
        );
    }

    // Toggle menu when hamburger button is clicked
    navToggle.addEventListener('click', function () {
        const isExpanded = navToggle.getAttribute('aria-expanded') === 'true';
        setMenuOpen(!isExpanded);
    });

    // Close menu when any navigation link or CTA is selected
    primaryNav.querySelectorAll('a').forEach(function (link) {
        link.addEventListener('click', function () {
            setMenuOpen(false);
        });
    });

    // Close menu on Escape key and return focus to the toggle button
    document.addEventListener('keydown', function (event) {
        if (event.key === 'Escape' && navToggle.getAttribute('aria-expanded') === 'true') {
            setMenuOpen(false);
            navToggle.focus();
        }
    });

    // Close menu when clicking outside the header
    document.addEventListener('click', function (event) {
        if (
            navToggle.getAttribute('aria-expanded') === 'true' &&
            !header.contains(event.target)
        ) {
            setMenuOpen(false);
        }
    });

    // Reset mobile menu state when resizing to desktop width
    function handleBreakpointChange(event) {
        if (event.matches) {
            setMenuOpen(false);
        }
    }

    if (typeof desktopMediaQuery.addEventListener === 'function') {
        desktopMediaQuery.addEventListener('change', handleBreakpointChange);
    } else if (typeof desktopMediaQuery.addListener === 'function') {
        desktopMediaQuery.addListener(handleBreakpointChange);
    }
})();
