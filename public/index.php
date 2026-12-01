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
                    <div class="hero-actions">
                        <a href="#pricing" class="btn btn-primary btn-lg">Get Started</a>
                        <a href="#features" class="btn btn-outline btn-lg">See Features</a>
                    </div>
                </div>

                <!-- Pure HTML & CSS POS Dashboard Mockup -->
                <div class="hero-media">
                    <div
                        class="pos-mockup"
                        role="img"
                        aria-label="QuickPOS dashboard preview showing daily sales, weekly bar chart, and recent orders"
                    >
                        <div class="pos-topbar" aria-hidden="true">
                            <div class="pos-window-dots">
                                <span class="pos-dot pos-dot-red"></span>
                                <span class="pos-dot pos-dot-amber"></span>
                                <span class="pos-dot pos-dot-green"></span>
                            </div>
                            <span class="pos-topbar-title">QuickPOS Dashboard</span>
                            <span class="pos-topbar-status">Live</span>
                        </div>

                        <div class="pos-body" aria-hidden="true">
                            <!-- Narrow Sidebar (hidden below 768px) -->
                            <div class="pos-sidebar">
                                <div class="pos-sidebar-icon is-active">
                                    <svg width="16" height="16" viewBox="0 0 20 20" fill="none" xmlns="http://www.w3.org/2000/svg" focusable="false">
                                        <rect x="2.5" y="2.5" width="6" height="6" rx="1.5" stroke="currentColor" stroke-width="1.6" />
                                        <rect x="11.5" y="2.5" width="6" height="6" rx="1.5" stroke="currentColor" stroke-width="1.6" />
                                        <rect x="2.5" y="11.5" width="6" height="6" rx="1.5" stroke="currentColor" stroke-width="1.6" />
                                        <rect x="11.5" y="11.5" width="6" height="6" rx="1.5" stroke="currentColor" stroke-width="1.6" />
                                    </svg>
                                </div>
                                <div class="pos-sidebar-icon">
                                    <svg width="16" height="16" viewBox="0 0 20 20" fill="none" xmlns="http://www.w3.org/2000/svg" focusable="false">
                                        <path d="M4 6.5H16L15 16.5H5L4 6.5Z" stroke="currentColor" stroke-width="1.6" stroke-linejoin="round" />
                                        <path d="M7.5 6.5V5C7.5 3.6 8.6 2.5 10 2.5C11.4 2.5 12.5 3.6 12.5 5V6.5" stroke="currentColor" stroke-width="1.6" stroke-linecap="round" />
                                    </svg>
                                </div>
                                <div class="pos-sidebar-icon">
                                    <svg width="16" height="16" viewBox="0 0 20 20" fill="none" xmlns="http://www.w3.org/2000/svg" focusable="false">
                                        <path d="M10 2.5L17 6.2V13.8L10 17.5L3 13.8V6.2L10 2.5Z" stroke="currentColor" stroke-width="1.6" stroke-linejoin="round" />
                                        <path d="M3 6.2L10 10L17 6.2M10 10V17.5" stroke="currentColor" stroke-width="1.6" stroke-linejoin="round" />
                                    </svg>
                                </div>
                                <div class="pos-sidebar-icon">
                                    <svg width="16" height="16" viewBox="0 0 20 20" fill="none" xmlns="http://www.w3.org/2000/svg" focusable="false">
                                        <path d="M3.5 16.5H16.5" stroke="currentColor" stroke-width="1.6" stroke-linecap="round" />
                                        <rect x="4.5" y="10" width="2.5" height="6.5" rx="0.8" fill="currentColor" />
                                        <rect x="8.75" y="6.5" width="2.5" height="10" rx="0.8" fill="currentColor" />
                                        <rect x="13" y="4" width="2.5" height="12.5" rx="0.8" fill="currentColor" />
                                    </svg>
                                </div>
                            </div>

                            <!-- Dashboard Main Content -->
                            <div class="pos-main">
                                <!-- Stat Cards -->
                                <div class="pos-stats">
                                    <div class="pos-stat-card">
                                        <span class="pos-stat-label">Today's Sales</span>
                                        <span class="pos-stat-value">$4,820</span>
                                    </div>
                                    <div class="pos-stat-card">
                                        <span class="pos-stat-label">Orders</span>
                                        <span class="pos-stat-value">126</span>
                                    </div>
                                    <div class="pos-stat-card">
                                        <span class="pos-stat-label">Avg. Order</span>
                                        <span class="pos-stat-value">$38</span>
                                    </div>
                                </div>

                                <!-- Weekly Bar Chart -->
                                <div class="pos-panel">
                                    <div class="pos-panel-header">
                                        <span class="pos-panel-title">Weekly Sales</span>
                                        <span class="pos-panel-meta">Mon to Sun</span>
                                    </div>
                                    <div class="pos-chart">
                                        <div class="pos-chart-col">
                                            <div class="pos-bar-track">
                                                <div class="pos-bar" style="--bar-height: 48%;"></div>
                                            </div>
                                            <span class="pos-bar-label">Mon</span>
                                        </div>
                                        <div class="pos-chart-col">
                                            <div class="pos-bar-track">
                                                <div class="pos-bar" style="--bar-height: 64%;"></div>
                                            </div>
                                            <span class="pos-bar-label">Tue</span>
                                        </div>
                                        <div class="pos-chart-col">
                                            <div class="pos-bar-track">
                                                <div class="pos-bar" style="--bar-height: 55%;"></div>
                                            </div>
                                            <span class="pos-bar-label">Wed</span>
                                        </div>
                                        <div class="pos-chart-col">
                                            <div class="pos-bar-track">
                                                <div class="pos-bar" style="--bar-height: 78%;"></div>
                                            </div>
                                            <span class="pos-bar-label">Thu</span>
                                        </div>
                                        <div class="pos-chart-col">
                                            <div class="pos-bar-track">
                                                <div class="pos-bar is-peak" style="--bar-height: 94%;"></div>
                                            </div>
                                            <span class="pos-bar-label">Fri</span>
                                        </div>
                                        <div class="pos-chart-col">
                                            <div class="pos-bar-track">
                                                <div class="pos-bar" style="--bar-height: 86%;"></div>
                                            </div>
                                            <span class="pos-bar-label">Sat</span>
                                        </div>
                                        <div class="pos-chart-col">
                                            <div class="pos-bar-track">
                                                <div class="pos-bar" style="--bar-height: 68%;"></div>
                                            </div>
                                            <span class="pos-bar-label">Sun</span>
                                        </div>
                                    </div>
                                </div>

                                <!-- Recent Orders List -->
                                <div class="pos-panel">
                                    <div class="pos-panel-header">
                                        <span class="pos-panel-title">Recent Orders</span>
                                        <span class="pos-panel-meta">Today</span>
                                    </div>
                                    <div class="pos-orders">
                                        <div class="pos-order-row">
                                            <span class="pos-order-id">#1048</span>
                                            <span class="pos-order-summary">2x Latte, Croissant</span>
                                            <span class="pos-order-price">$18.50</span>
                                            <span class="pos-pill pos-pill-paid">Paid</span>
                                        </div>
                                        <div class="pos-order-row">
                                            <span class="pos-order-id">#1047</span>
                                            <span class="pos-order-summary">Canvas Tote, Tumbler</span>
                                            <span class="pos-order-price">$54.00</span>
                                            <span class="pos-pill pos-pill-paid">Paid</span>
                                        </div>
                                        <div class="pos-order-row">
                                            <span class="pos-order-id">#1046</span>
                                            <span class="pos-order-summary">Espresso Beans (1kg)</span>
                                            <span class="pos-order-price">$32.00</span>
                                            <span class="pos-pill pos-pill-pending">Pending</span>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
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
