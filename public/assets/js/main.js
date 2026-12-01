/**
 * QuickPOS Main Script
 * Handles accessible full height mobile navigation and active section highlighting.
 */

(function () {
    'use strict';

    const header = document.getElementById('site-header');
    const navToggle = document.getElementById('nav-toggle');
    const mobileMenu = document.getElementById('mobile-menu');

    if (header && navToggle && mobileMenu) {
        const desktopMediaQuery = window.matchMedia('(min-width: 768px)');
        const mobileItems = mobileMenu.querySelectorAll('.mobile-nav-item');

        // Apply 60ms stagger delays capped at 400ms total sequence time
        mobileItems.forEach(function (item, index) {
            const delayMs = Math.min(index * 60, 400);
            item.style.setProperty('--item-delay', delayMs + 'ms');
        });

        /**
         * Open or close the full height mobile navigation panel and sync ARIA state.
         * @param {boolean} isOpen
         */
        function setMenuOpen(isOpen) {
            mobileMenu.classList.toggle('is-open', isOpen);
            mobileMenu.setAttribute('aria-hidden', String(!isOpen));
            navToggle.setAttribute('aria-expanded', String(isOpen));
            navToggle.setAttribute(
                'aria-label',
                isOpen ? 'Close navigation menu' : 'Open navigation menu'
            );
        }

        // Toggle mobile menu on button click
        navToggle.addEventListener('click', function () {
            const isExpanded = navToggle.getAttribute('aria-expanded') === 'true';
            setMenuOpen(!isExpanded);
        });

        // Close mobile menu when any link or CTA inside it is clicked
        mobileMenu.querySelectorAll('a').forEach(function (link) {
            link.addEventListener('click', function () {
                setMenuOpen(false);
            });
        });

        // Close mobile menu when clicking the translucent backdrop outside the link stack
        mobileMenu.addEventListener('click', function (event) {
            if (event.target === mobileMenu) {
                setMenuOpen(false);
            }
        });

        // Close mobile menu on Escape and return focus to toggle button
        document.addEventListener('keydown', function (event) {
            if (event.key === 'Escape' && navToggle.getAttribute('aria-expanded') === 'true') {
                setMenuOpen(false);
                navToggle.focus();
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
    }

    // Highlight the current section in navigation using IntersectionObserver
    const navLinks = document.querySelectorAll('[data-nav-section]');
    const sectionOrder = ['home', 'features', 'pricing', 'contact'];
    const observedSections = sectionOrder
        .map(function (id) {
            return document.getElementById(id);
        })
        .filter(function (section) {
            return section !== null;
        });

    if (navLinks.length > 0 && observedSections.length > 0 && 'IntersectionObserver' in window) {
        const visibleSections = new Set();

        /**
         * Sync active class and aria-current across desktop and mobile nav links.
         * @param {string} activeId
         */
        function setActiveSection(activeId) {
            navLinks.forEach(function (link) {
                const isMatch = link.getAttribute('data-nav-section') === activeId;
                link.classList.toggle('is-active', isMatch);
                if (isMatch) {
                    link.setAttribute('aria-current', 'location');
                } else {
                    link.removeAttribute('aria-current');
                }
            });
        }

        const sectionObserver = new IntersectionObserver(
            function (entries) {
                entries.forEach(function (entry) {
                    if (entry.isIntersecting) {
                        visibleSections.add(entry.target.id);
                    } else {
                        visibleSections.delete(entry.target.id);
                    }
                });

                if (visibleSections.size === 0) {
                    return;
                }

                // Pick the first visible section in document reading order
                const currentId = sectionOrder.find(function (id) {
                    return visibleSections.has(id);
                });

                if (currentId) {
                    setActiveSection(currentId === 'home' ? '' : currentId);
                }
            },
            {
                rootMargin: '-25% 0px -55% 0px',
                threshold: 0,
            }
        );

        observedSections.forEach(function (section) {
            sectionObserver.observe(section);
        });

        // Sync highlight immediately if arriving via a hash link (for example from thank-you.php)
        function syncFromHash() {
            const hashId = window.location.hash.replace('#', '');
            if (hashId && sectionOrder.indexOf(hashId) !== -1) {
                setActiveSection(hashId === 'home' ? '' : hashId);
            }
        }

        syncFromHash();
        window.addEventListener('hashchange', syncFromHash);
    }
})();
