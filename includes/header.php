<?php
/**
 * Site-wide sticky navigation header for QuickPOS.
 * Included by public pages; mobile menu behavior is handled in assets/js/main.js.
 */
?>
<header class="site-header" id="site-header">
    <div class="container header-inner">
        <!-- QuickPOS Brand Logo & Wordmark -->
        <a href="index.php#home" class="brand" aria-label="QuickPOS Home">
            <svg
                class="brand-mark"
                width="32"
                height="32"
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

        <!-- Mobile Hamburger Toggle (< 768px) -->
        <button
            type="button"
            class="nav-toggle"
            id="nav-toggle"
            aria-controls="primary-nav"
            aria-expanded="false"
            aria-label="Open navigation menu"
        >
            <span class="nav-toggle-bar" aria-hidden="true"></span>
            <span class="nav-toggle-bar" aria-hidden="true"></span>
            <span class="nav-toggle-bar" aria-hidden="true"></span>
        </button>

        <!-- Primary Navigation & Sign Up CTA -->
        <nav class="primary-nav" id="primary-nav" aria-label="Primary navigation">
            <ul class="nav-list">
                <li><a href="index.php#features" class="nav-link">Features</a></li>
                <li><a href="index.php#pricing" class="nav-link">Pricing</a></li>
                <li><a href="index.php#contact" class="nav-link">Contact</a></li>
            </ul>
            <a href="index.php#pricing" class="btn btn-primary nav-cta">Sign Up</a>
        </nav>
    </div>
</header>
