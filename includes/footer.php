<?php
/**
 * Site-wide dark footer for QuickPOS.
 * Included at the bottom of public pages; links point to index.php anchors so they work on every page.
 */
?>
<footer class="site-footer" id="site-footer">
    <div class="container">
        <div class="footer-grid">
            <!-- QuickPOS Brand & Tagline -->
            <div class="footer-brand">
                <a href="index.php#home" class="brand footer-brand-link" aria-label="QuickPOS Home">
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
                <p class="footer-tagline">
                    Fast checkout, real-time inventory, and customer tools built to keep modern retail&nbsp;moving.
                </p>
            </div>

            <!-- Product Navigation Group -->
            <nav class="footer-group" aria-labelledby="footer-product-heading">
                <h2 id="footer-product-heading" class="footer-heading">Product</h2>
                <ul class="footer-list">
                    <li><a href="index.php#features" class="footer-link">Features</a></li>
                    <li><a href="index.php#pricing" class="footer-link">Pricing</a></li>
                    <li><a href="index.php#contact" class="footer-link">Contact</a></li>
                </ul>
            </nav>

            <!-- Company Placeholder Links -->
            <nav class="footer-group" aria-labelledby="footer-company-heading">
                <h2 id="footer-company-heading" class="footer-heading">Company</h2>
                <ul class="footer-list">
                    <li>
                        <a href="#" class="footer-link" aria-label="About QuickPOS (placeholder link)">About</a>
                    </li>
                    <li>
                        <a href="#" class="footer-link" aria-label="Careers at QuickPOS (placeholder link)">Careers</a>
                    </li>
                    <li>
                        <a href="#" class="footer-link" aria-label="QuickPOS Privacy Policy (placeholder link)">Privacy Policy</a>
                    </li>
                </ul>
            </nav>

            <!-- Social Placeholder Icon Links -->
            <div class="footer-group" aria-labelledby="footer-social-heading">
                <h2 id="footer-social-heading" class="footer-heading">Follow&nbsp;us</h2>
                <ul class="footer-social-list">
                    <li>
                        <a href="#" class="footer-social-link" aria-label="Follow QuickPOS on X (placeholder link)">
                            <svg width="20" height="20" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg" aria-hidden="true" focusable="false">
                                <path
                                    d="M4.5 4L10.6 12.1L4.2 20H6.6L11.7 13.6L16.3 20H20L13.5 11.4L19.4 4H17L12.4 9.8L8.2 4H4.5Z"
                                    fill="currentColor"
                                />
                            </svg>
                        </a>
                    </li>
                    <li>
                        <a href="#" class="footer-social-link" aria-label="Follow QuickPOS on LinkedIn (placeholder link)">
                            <svg width="20" height="20" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg" aria-hidden="true" focusable="false">
                                <rect x="3" y="3" width="18" height="18" rx="3" stroke="currentColor" stroke-width="1.8" />
                                <path d="M8 10.5V16.5" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" />
                                <circle cx="8" cy="7.5" r="1" fill="currentColor" />
                                <path d="M12 16.5V10.5M12 12.5C12 11.3 13 10.5 14.3 10.5C15.6 10.5 16.5 11.4 16.5 12.8V16.5" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" />
                            </svg>
                        </a>
                    </li>
                    <li>
                        <a href="#" class="footer-social-link" aria-label="Follow QuickPOS on GitHub (placeholder link)">
                            <svg width="20" height="20" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg" aria-hidden="true" focusable="false">
                                <path
                                    d="M12 3C7.03 3 3 7.03 3 12C3 15.98 5.58 19.35 9.16 20.54C9.61 20.62 9.77 20.35 9.77 20.11C9.77 19.9 9.76 19.2 9.76 18.45C7.25 19 6.72 17.38 6.72 17.38C6.31 16.34 5.72 16.07 5.72 16.07C4.91 15.51 5.78 15.52 5.78 15.52C6.68 15.59 7.16 16.45 7.16 16.45C7.96 17.82 9.25 17.42 9.79 17.19C9.87 16.61 10.1 16.22 10.36 16C8.36 15.77 6.26 15 6.26 11.55C6.26 10.57 6.61 9.77 7.18 9.14C7.09 8.91 6.78 8 7.27 6.77C7.27 6.77 8.02 6.53 9.74 7.69C10.46 7.49 11.23 7.39 12 7.39C12.77 7.39 13.54 7.49 14.26 7.69C15.98 6.53 16.73 6.77 16.73 6.77C17.22 8 16.91 8.91 16.82 9.14C17.39 9.77 17.74 10.57 17.74 11.55C17.74 15.01 15.63 15.77 13.63 15.99C13.95 16.27 14.24 16.82 14.24 17.66C14.24 18.87 14.23 19.84 14.23 20.11C14.23 20.35 14.39 20.63 14.85 20.54C18.42 19.35 21 15.98 21 12C21 7.03 16.97 3 12 3Z"
                                    fill="currentColor"
                                />
                            </svg>
                        </a>
                    </li>
                </ul>
            </div>
        </div>

        <div class="footer-bottom">
            <p class="footer-copy">&copy; 2026 QuickPOS. All rights&nbsp;reserved.</p>
            <p class="footer-disclaimer">
                QuickPOS is a fictional product created for a university&nbsp;project.
            </p>
        </div>
    </div>
</footer>
