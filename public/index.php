<?php
/**
 * QuickPOS Landing Page
 * Base layout with sticky header and placeholder sections for future content.
 */

$pageTitle = 'QuickPOS | Modern Point of Sale';
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo htmlspecialchars($pageTitle, ENT_QUOTES, 'UTF-8'); ?></title>
    <link rel="stylesheet" href="assets/css/style.css">
</head>
<body>
    <?php require_once __DIR__ . '/../includes/header.php'; ?>

    <main id="main-content">
        <!-- Hero Section -->
        <section id="home" class="hero" aria-labelledby="home-heading">
            <div class="container hero-grid">
                <div class="hero-content">
                    <span class="hero-badge">
                        <span class="hero-badge-dot" aria-hidden="true"></span>
                        Built for modern retail
                    </span>
                    <h1 id="home-heading" class="hero-title">
                        Checkout in seconds. Run your whole store from one screen.
                    </h1>
                    <p class="hero-subtitle">
                        QuickPOS brings sales, inventory and customer insights together, so your team spends less time on admin and more time with customers.
                    </p>
                    <ul class="hero-trust-list" aria-label="Key benefits">
                        <li class="hero-trust-item">
                            <svg
                                class="hero-trust-icon"
                                width="18"
                                height="18"
                                viewBox="0 0 20 20"
                                fill="none"
                                xmlns="http://www.w3.org/2000/svg"
                                aria-hidden="true"
                                focusable="false"
                            >
                                <circle cx="10" cy="10" r="9" fill="currentColor" fill-opacity="0.12" />
                                <path
                                    d="M6.5 10.2L8.9 12.6L13.8 7.5"
                                    stroke="currentColor"
                                    stroke-width="1.8"
                                    stroke-linecap="round"
                                    stroke-linejoin="round"
                                />
                            </svg>
                            <span>No hardware lock-in</span>
                        </li>
                        <li class="hero-trust-item">
                            <svg
                                class="hero-trust-icon"
                                width="18"
                                height="18"
                                viewBox="0 0 20 20"
                                fill="none"
                                xmlns="http://www.w3.org/2000/svg"
                                aria-hidden="true"
                                focusable="false"
                            >
                                <circle cx="10" cy="10" r="9" fill="currentColor" fill-opacity="0.12" />
                                <path
                                    d="M6.5 10.2L8.9 12.6L13.8 7.5"
                                    stroke="currentColor"
                                    stroke-width="1.8"
                                    stroke-linecap="round"
                                    stroke-linejoin="round"
                                />
                            </svg>
                            <span>Works on any device</span>
                        </li>
                        <li class="hero-trust-item">
                            <svg
                                class="hero-trust-icon"
                                width="18"
                                height="18"
                                viewBox="0 0 20 20"
                                fill="none"
                                xmlns="http://www.w3.org/2000/svg"
                                aria-hidden="true"
                                focusable="false"
                            >
                                <circle cx="10" cy="10" r="9" fill="currentColor" fill-opacity="0.12" />
                                <path
                                    d="M6.5 10.2L8.9 12.6L13.8 7.5"
                                    stroke="currentColor"
                                    stroke-width="1.8"
                                    stroke-linecap="round"
                                    stroke-linejoin="round"
                                />
                            </svg>
                            <span>Set up in minutes</span>
                        </li>
                    </ul>
                </div>

                <!-- Right column reserved for future POS mockup -->
                <div class="hero-media" aria-hidden="true"></div>
            </div>
        </section>

        <!-- Features Placeholder Section -->
        <section id="features" class="placeholder-section" aria-labelledby="features-heading">
            <div class="container">
                <h2 id="features-heading" class="section-heading">Features</h2>
            </div>
        </section>

        <!-- Pricing Placeholder Section -->
        <section id="pricing" class="placeholder-section" aria-labelledby="pricing-heading">
            <div class="container">
                <h2 id="pricing-heading" class="section-heading">Pricing</h2>
            </div>
        </section>

        <!-- Contact Placeholder Section -->
        <section id="contact" class="placeholder-section" aria-labelledby="contact-heading">
            <div class="container">
                <h2 id="contact-heading" class="section-heading">Contact</h2>
            </div>
        </section>
    </main>

    <!-- Footer will be included here later -->

    <script src="assets/js/main.js" defer></script>
</body>
</html>
