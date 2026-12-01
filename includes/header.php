<?php
/**
 * Site wide floating navigation header and full height mobile menu for QuickPOS.
 * Links point to index.php anchors so navigation works from both index.php and thank-you.php.
 */
?>
<a href="#main-content" class="skip-link button-sm">Skip to content</a>

<header class="site-header" id="site-header">
    <div class="header-bar">
        <!-- QuickPOS Brand Logo & Wordmark -->
        <a href="index.php#home" class="brand title-2" aria-label="QuickPOS Home">
            <svg
                class="brand-mark"
                width="28"
                height="28"
                viewBox="0 0 32 32"
                fill="none"
                xmlns="http://www.w3.org/2000/svg"
                aria-hidden="true"
                focusable="false"
            >
                <rect width="32" height="32" rx="8" fill="currentColor" />
                <path
                    d="M17.5 6.5L9.5 17.5H15.5L14.5 25.5L22.5 14.5H16.5L17.5 6.5Z"
                    fill="#FFFFFF"
                    stroke="#FFFFFF"
                    stroke-width="1.2"
                    stroke-linejoin="round"
                />
            </svg>
            <span class="brand-name">QuickPOS</span>
        </a>

        <!-- Desktop Primary Navigation (>= 768px) -->
        <nav class="primary-nav" id="primary-nav" aria-label="Primary navigation">
            <ul class="nav-list">
                <li>
                    <a href="index.php#features" class="nav-link title-4" data-nav-section="features">Features</a>
                </li>
                <li>
                    <a href="index.php#pricing" class="nav-link title-4" data-nav-section="pricing">Pricing</a>
                </li>
                <li>
                    <a href="index.php#contact" class="nav-link title-4" data-nav-section="contact">Contact</a>
                </li>
            </ul>
            <a href="index.php#pricing" class="btn btn-primary btn-sm button-sm nav-cta">Sign up</a>
        </nav>

        <!-- Mobile Menu Toggle (< 768px) -->
        <button
            type="button"
            class="nav-toggle"
            id="nav-toggle"
            aria-controls="mobile-menu"
            aria-expanded="false"
            aria-label="Open navigation menu"
        >
            <span class="nav-toggle-bar" aria-hidden="true"></span>
            <span class="nav-toggle-bar" aria-hidden="true"></span>
            <span class="nav-toggle-bar" aria-hidden="true"></span>
        </button>
    </div>
</header>

<!-- Full Height Mobile Navigation Panel (< 768px) -->
<nav
    class="mobile-menu"
    id="mobile-menu"
    aria-label="Mobile navigation"
    aria-hidden="true"
>
    <div class="mobile-menu-inner">
        <ul class="mobile-nav-list">
            <li class="mobile-nav-item" style="--item-index: 0;">
                <a href="index.php#features" class="mobile-nav-link heading-5" data-nav-section="features">Features</a>
            </li>
            <li class="mobile-nav-item" style="--item-index: 1;">
                <a href="index.php#pricing" class="mobile-nav-link heading-5" data-nav-section="pricing">Pricing</a>
            </li>
            <li class="mobile-nav-item" style="--item-index: 2;">
                <a href="index.php#contact" class="mobile-nav-link heading-5" data-nav-section="contact">Contact</a>
            </li>
            <li class="mobile-nav-item" style="--item-index: 3;">
                <a href="index.php#pricing" class="btn btn-primary button-sm mobile-nav-cta">Sign up</a>
            </li>
        </ul>
    </div>
</nav>
