<?php
/**
 * Site wide dark footer for QuickPOS.
 * Included at the bottom of public pages; all links work from every page with no dead hashes.
 */
?>
<footer class="site-footer" id="site-footer">
    <div class="container">
        <div class="footer-grid">
            <!-- QuickPOS Brand & Tagline -->
            <div class="footer-brand">
                <a href="index.php#home" class="brand title-2 footer-brand-link" aria-label="QuickPOS home">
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
                <p class="footer-tagline body-6">
                    Fast checkout, live inventory, and customer tools built to keep independent retail&nbsp;moving.
                </p>
            </div>

            <!-- Product Navigation Group -->
            <nav class="footer-group" aria-labelledby="footer-product-heading">
                <h2 id="footer-product-heading" class="footer-heading title-4">Product</h2>
                <ul class="footer-list">
                    <li><a href="index.php#features" class="footer-link body-5">Features</a></li>
                    <li><a href="index.php#pricing" class="footer-link body-5">Pricing</a></li>
                    <li><a href="index.php#contact" class="footer-link body-5">Contact</a></li>
                </ul>
            </nav>

            <!-- Support Navigation Group -->
            <nav class="footer-group" aria-labelledby="footer-support-heading">
                <h2 id="footer-support-heading" class="footer-heading title-4">Support</h2>
                <ul class="footer-list">
                    <li><a href="index.php#contact" class="footer-link body-5">Contact us</a></li>
                    <li><a href="index.php#pricing" class="footer-link body-5">Pricing questions</a></li>
                    <li>
                        <a href="mailto:hello@quickpos.example" class="footer-link body-5">hello@quickpos.example</a>
                    </li>
                </ul>
            </nav>

            <!-- Social Icon Links (Phosphor Icons) -->
            <div class="footer-group" aria-labelledby="footer-social-heading">
                <h2 id="footer-social-heading" class="footer-heading title-4">Follow&nbsp;us</h2>
                <ul class="footer-social-list">
                    <li>
                        <a
                            href="https://x.com"
                            class="footer-social-link"
                            target="_blank"
                            rel="noopener noreferrer"
                            aria-label="QuickPOS on X"
                        >
                            <!-- Phosphor XLogo -->
                            <svg width="20" height="20" viewBox="0 0 256 256" fill="none" xmlns="http://www.w3.org/2000/svg" aria-hidden="true" focusable="false">
                                <polygon points="48 40 96 40 208 216 160 216 48 40" stroke="currentColor" stroke-width="16" stroke-linecap="round" stroke-linejoin="round" />
                                <line x1="113.88" y1="143.53" x2="48" y2="216" stroke="currentColor" stroke-width="16" stroke-linecap="round" stroke-linejoin="round" />
                                <line x1="208" y1="40" x2="142.12" y2="112.47" stroke="currentColor" stroke-width="16" stroke-linecap="round" stroke-linejoin="round" />
                            </svg>
                        </a>
                    </li>
                    <li>
                        <a
                            href="https://www.linkedin.com"
                            class="footer-social-link"
                            target="_blank"
                            rel="noopener noreferrer"
                            aria-label="QuickPOS on LinkedIn"
                        >
                            <!-- Phosphor LinkedinLogo -->
                            <svg width="20" height="20" viewBox="0 0 256 256" fill="none" xmlns="http://www.w3.org/2000/svg" aria-hidden="true" focusable="false">
                                <rect x="32" y="32" width="192" height="192" rx="8" stroke="currentColor" stroke-width="16" stroke-linecap="round" stroke-linejoin="round" />
                                <line x1="120" y1="112" x2="120" y2="176" stroke="currentColor" stroke-width="16" stroke-linecap="round" stroke-linejoin="round" />
                                <line x1="88" y1="112" x2="88" y2="176" stroke="currentColor" stroke-width="16" stroke-linecap="round" stroke-linejoin="round" />
                                <path d="M120,140a28,28,0,0,1,56,0v36" stroke="currentColor" stroke-width="16" stroke-linecap="round" stroke-linejoin="round" />
                                <circle cx="88" cy="84" r="12" fill="currentColor" />
                            </svg>
                        </a>
                    </li>
                    <li>
                        <a
                            href="https://github.com"
                            class="footer-social-link"
                            target="_blank"
                            rel="noopener noreferrer"
                            aria-label="QuickPOS on GitHub"
                        >
                            <!-- Phosphor GithubLogo -->
                            <svg width="20" height="20" viewBox="0 0 256 256" fill="none" xmlns="http://www.w3.org/2000/svg" aria-hidden="true" focusable="false">
                                <path d="M119.83,56A52,52,0,0,0,76,32a51.92,51.92,0,0,0-3.49,44.7A49.28,49.28,0,0,0,64,104v8a48,48,0,0,0,48,48h48a48,48,0,0,0,48-48v-8a49.28,49.28,0,0,0-8.51-27.3A51.92,51.92,0,0,0,196,32a52,52,0,0,0-43.83,24Z" stroke="currentColor" stroke-width="16" stroke-linecap="round" stroke-linejoin="round" />
                                <path d="M104,232V192a32,32,0,0,1,32-32h0a32,32,0,0,1,32,32v40" stroke="currentColor" stroke-width="16" stroke-linecap="round" stroke-linejoin="round" />
                                <path d="M104,208H72a32,32,0,0,1-32-32A32,32,0,0,0,8,144" stroke="currentColor" stroke-width="16" stroke-linecap="round" stroke-linejoin="round" />
                            </svg>
                        </a>
                    </li>
                </ul>
            </div>
        </div>

        <div class="footer-bottom caption-5">
            <p class="footer-copy">&copy; 2026 QuickPOS. All rights&nbsp;reserved.</p>
            <p class="footer-disclaimer">
                QuickPOS is a fictional product created for a university&nbsp;project.
            </p>
        </div>
    </div>
</footer>
