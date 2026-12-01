<?php
/**
 * QuickPOS Landing Page
 * Sticky header, hero, features, pricing, and contact sections.
 */

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// Read and clear contact form flash errors and previously submitted values
$contactErrors = $_SESSION['contact_errors'] ?? [];
$contactOld = $_SESSION['contact_old'] ?? [];
unset($_SESSION['contact_errors'], $_SESSION['contact_old']);

if (!is_array($contactErrors)) {
    $contactErrors = [];
}
if (!is_array($contactOld)) {
    $contactOld = [];
}

$nameValue = is_string($contactOld['name'] ?? null) ? $contactOld['name'] : '';
$emailValue = is_string($contactOld['email'] ?? null) ? $contactOld['email'] : '';
$messageValue = is_string($contactOld['message'] ?? null) ? $contactOld['message'] : '';

$nameError = is_string($contactErrors['name'] ?? null) ? $contactErrors['name'] : '';
$emailError = is_string($contactErrors['email'] ?? null) ? $contactErrors['email'] : '';
$messageError = is_string($contactErrors['message'] ?? null) ? $contactErrors['message'] : '';

$pageTitle = 'QuickPOS | Modern Point of Sale';

// Pricing plan definitions rendered in the #pricing section
$pricingPlans = [
    [
        'name'        => 'Basic',
        'description' => 'Essential checkout and stock tracking for a single register.',
        'price'       => '$19',
        'period'      => '/month',
        'featured'    => false,
        'badge'       => '',
        'cta'         => 'Get Started',
        'features'    => [
            '1 register with unlimited products',
            'Fast checkout for card and cash payments',
            'Real-time inventory stock tracking',
            'Automatic low-stock alerts',
            'Digital receipts and daily sales summary',
        ],
    ],
    [
        'name'        => 'Pro',
        'description' => 'Built for growing stores that need deeper analytics and repeat buyers.',
        'price'       => '$49',
        'period'      => '/month',
        'featured'    => true,
        'badge'       => 'Most popular',
        'cta'         => 'Get Started',
        'features'    => [
            'Everything in Basic, up to 3 registers',
            'Sales analytics and margin reports',
            'Peak hour and staff performance tracking',
            'Customer profiles and purchase history',
            'Built-in loyalty points and store credit',
            'Email and live chat support',
        ],
    ],
    [
        'name'        => 'Enterprise',
        'description' => 'Full control for multi-store teams with custom integrations.',
        'price'       => 'Custom',
        'period'      => '',
        'featured'    => false,
        'badge'       => '',
        'cta'         => 'Contact Sales',
        'features'    => [
            'Unlimited registers and store locations',
            'Centralized multi-store stock transfers',
            'Accounting, ERP, and storefront integrations',
            'Custom roles, permissions, and audit logs',
            'Dedicated onboarding and data migration',
            '24/7 priority phone and account support',
        ],
    ],
];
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

        <!-- Features Section -->
        <section id="features" class="features-section" aria-labelledby="features-heading">
            <div class="container">
                <div class="section-header">
                    <p class="section-eyebrow">Features</p>
                    <h2 id="features-heading" class="section-heading">
                        Everything your store needs, in one place
                    </h2>
                    <p class="section-intro">
                        From real-time stock control to everyday customer loyalty, QuickPOS replaces scattered tools with one reliable workflow.
                    </p>
                </div>

                <div class="features-grid">
                    <!-- Feature 1: Inventory -->
                    <article class="feature-card">
                        <div class="feature-icon" aria-hidden="true">
                            <svg width="24" height="24" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg" focusable="false">
                                <path d="M12 3L20 7.5V16.5L12 21L4 16.5V7.5L12 3Z" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" />
                                <path d="M4 7.5L12 12L20 7.5" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" />
                                <path d="M12 12V21" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" />
                                <path d="M8 5.25L16 9.75" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" />
                            </svg>
                        </div>
                        <h3 class="feature-title">Inventory</h3>
                        <p class="feature-description">
                            Track stock levels across every shelf and backroom in real time as items sell. Automatic low-stock alerts help you reorder bestsellers before they run out.
                        </p>
                    </article>

                    <!-- Feature 2: Analytics -->
                    <article class="feature-card">
                        <div class="feature-icon" aria-hidden="true">
                            <svg width="24" height="24" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg" focusable="false">
                                <path d="M4 19H20" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" />
                                <path d="M7 16V12" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" />
                                <path d="M12 16V8" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" />
                                <path d="M17 16V5" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" />
                                <path d="M6.5 9.5L11.5 6L16.5 3.5" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" />
                            </svg>
                        </div>
                        <h3 class="feature-title">Analytics</h3>
                        <p class="feature-description">
                            See daily revenue, peak store hours, and top-margin products in clear visual reports. Spot buying trends early so you can schedule staff and promotions with confidence.
                        </p>
                    </article>

                    <!-- Feature 3: Customers -->
                    <article class="feature-card">
                        <div class="feature-icon" aria-hidden="true">
                            <svg width="24" height="24" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg" focusable="false">
                                <circle cx="9" cy="8.5" r="3.25" stroke="currentColor" stroke-width="1.8" />
                                <path d="M3.5 19C3.5 15.96 5.96 13.5 9 13.5C12.04 13.5 14.5 15.96 14.5 19" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" />
                                <circle cx="16.75" cy="9.25" r="2.25" stroke="currentColor" stroke-width="1.8" />
                                <path d="M16.75 13.75C18.96 13.75 20.5 15.4 20.5 17.75" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" />
                            </svg>
                        </div>
                        <h3 class="feature-title">Customers</h3>
                        <p class="feature-description">
                            Build customer profiles at checkout with purchase history, digital receipts, and store credit. Reward repeat shoppers with simple loyalty points that keep them coming back.
                        </p>
                    </article>

                    <!-- Feature 4: Integration -->
                    <article class="feature-card">
                        <div class="feature-icon" aria-hidden="true">
                            <svg width="24" height="24" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg" focusable="false">
                                <path d="M10 13.5L14 9.5" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" />
                                <path d="M14.5 13.5L16.75 11.25C18.13 9.87 18.13 7.63 16.75 6.25C15.37 4.87 13.13 4.87 11.75 6.25L9.5 8.5" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" />
                                <path d="M9.5 10.5L7.25 12.75C5.87 14.13 5.87 16.37 7.25 17.75C8.63 19.13 10.87 19.13 12.25 17.75L14.5 15.5" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" />
                            </svg>
                        </div>
                        <h3 class="feature-title">Integration</h3>
                        <p class="feature-description">
                            Sync sales and tax totals directly with your accounting software, online storefront, and card readers. Connect the tools you already rely on without manual CSV exports.
                        </p>
                    </article>
                </div>
            </div>
        </section>

        <!-- Pricing Section -->
        <section id="pricing" class="pricing-section" aria-labelledby="pricing-heading">
            <div class="container">
                <div class="section-header">
                    <p class="section-eyebrow">Pricing</p>
                    <h2 id="pricing-heading" class="section-heading">
                        Simple pricing that grows with your store
                    </h2>
                    <p class="section-intro">
                        Start with the essentials and upgrade whenever your team, catalog, or store count expands.
                    </p>
                </div>

                <div class="pricing-grid">
                    <?php foreach ($pricingPlans as $plan) : ?>
                        <?php
                        $isFeatured = !empty($plan['featured']);
                        $cardClass = $isFeatured ? 'pricing-card pricing-card-featured' : 'pricing-card';
                        $ctaClass = $isFeatured ? 'btn btn-primary btn-lg pricing-cta' : 'btn btn-outline btn-lg pricing-cta';
                        ?>
                        <article class="<?php echo $cardClass; ?>">
                            <div class="pricing-card-top">
                                <h3 class="pricing-plan-name">
                                    <?php echo htmlspecialchars($plan['name'], ENT_QUOTES, 'UTF-8'); ?>
                                </h3>
                                <?php if (!empty($plan['badge'])) : ?>
                                    <span class="pricing-badge">
                                        <?php echo htmlspecialchars($plan['badge'], ENT_QUOTES, 'UTF-8'); ?>
                                    </span>
                                <?php endif; ?>
                            </div>

                            <p class="pricing-plan-desc">
                                <?php echo htmlspecialchars($plan['description'], ENT_QUOTES, 'UTF-8'); ?>
                            </p>

                            <div class="pricing-price">
                                <span class="pricing-amount">
                                    <?php echo htmlspecialchars($plan['price'], ENT_QUOTES, 'UTF-8'); ?>
                                </span>
                                <?php if (!empty($plan['period'])) : ?>
                                    <span class="pricing-period">
                                        <?php echo htmlspecialchars($plan['period'], ENT_QUOTES, 'UTF-8'); ?>
                                    </span>
                                <?php endif; ?>
                            </div>

                            <ul class="pricing-feature-list">
                                <?php foreach ($plan['features'] as $feature) : ?>
                                    <li class="pricing-feature-item">
                                        <svg
                                            class="pricing-check-icon"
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
                                        <span><?php echo htmlspecialchars($feature, ENT_QUOTES, 'UTF-8'); ?></span>
                                    </li>
                                <?php endforeach; ?>
                            </ul>

                            <a href="#contact" class="<?php echo $ctaClass; ?>">
                                <?php echo htmlspecialchars($plan['cta'], ENT_QUOTES, 'UTF-8'); ?>
                            </a>
                        </article>
                    <?php endforeach; ?>
                </div>
            </div>
        </section>

        <!-- Contact Section -->
        <section id="contact" class="contact-section" aria-labelledby="contact-heading">
            <div class="container">
                <div class="section-header">
                    <p class="section-eyebrow">Contact</p>
                    <h2 id="contact-heading" class="section-heading">
                        Talk to our team
                    </h2>
                    <p class="section-intro">
                        Send us a message about plans, hardware setup, or multi-store onboarding, and our team will reply within one business day.
                    </p>
                </div>

                <div class="contact-grid">
                    <!-- Contact Form Card -->
                    <div class="contact-card">
                        <form class="contact-form" method="POST" action="contact.php" novalidate>
                            <div class="form-field">
                                <label for="contact-name" class="form-label">Name</label>
                                <input
                                    type="text"
                                    id="contact-name"
                                    name="name"
                                    class="form-input<?php echo $nameError !== '' ? ' is-invalid' : ''; ?>"
                                    value="<?php echo htmlspecialchars($nameValue, ENT_QUOTES, 'UTF-8'); ?>"
                                    placeholder="Alex Rivera"
                                    autocomplete="name"
                                    <?php if ($nameError !== '') : ?>aria-invalid="true" aria-describedby="error-name"<?php endif; ?>
                                >
                                <p class="form-error" id="error-name" role="alert"><?php echo htmlspecialchars($nameError, ENT_QUOTES, 'UTF-8'); ?></p>
                            </div>

                            <div class="form-field">
                                <label for="contact-email" class="form-label">Email</label>
                                <input
                                    type="text"
                                    inputmode="email"
                                    id="contact-email"
                                    name="email"
                                    class="form-input<?php echo $emailError !== '' ? ' is-invalid' : ''; ?>"
                                    value="<?php echo htmlspecialchars($emailValue, ENT_QUOTES, 'UTF-8'); ?>"
                                    placeholder="alex@yourstore.com"
                                    autocomplete="email"
                                    <?php if ($emailError !== '') : ?>aria-invalid="true" aria-describedby="error-email"<?php endif; ?>
                                >
                                <p class="form-error" id="error-email" role="alert"><?php echo htmlspecialchars($emailError, ENT_QUOTES, 'UTF-8'); ?></p>
                            </div>

                            <div class="form-field">
                                <label for="contact-message" class="form-label">Message</label>
                                <textarea
                                    id="contact-message"
                                    name="message"
                                    class="form-input form-textarea<?php echo $messageError !== '' ? ' is-invalid' : ''; ?>"
                                    rows="5"
                                    placeholder="Tell us about your store, register count, or questions..."
                                    <?php if ($messageError !== '') : ?>aria-invalid="true" aria-describedby="error-message"<?php endif; ?>
                                ><?php echo htmlspecialchars($messageValue, ENT_QUOTES, 'UTF-8'); ?></textarea>
                                <p class="form-error" id="error-message" role="alert"><?php echo htmlspecialchars($messageError, ENT_QUOTES, 'UTF-8'); ?></p>
                            </div>

                            <button type="submit" class="btn btn-primary btn-lg contact-submit">
                                Send Message
                            </button>
                        </form>
                    </div>

                    <!-- Contact Information Panel -->
                    <aside class="contact-info" aria-label="Contact details">
                        <h3 class="contact-info-title">Direct contact</h3>
                        <p class="contact-info-intro">
                            Prefer to reach out directly? Our retail specialists are ready to help.
                        </p>

                        <ul class="contact-info-list">
                            <li class="contact-info-item">
                                <span class="contact-info-icon" aria-hidden="true">
                                    <svg width="20" height="20" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg" focusable="false">
                                        <rect x="3" y="5" width="18" height="14" rx="2" stroke="currentColor" stroke-width="1.8" />
                                        <path d="M4 7L12 13L20 7" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" />
                                    </svg>
                                </span>
                                <div class="contact-info-text">
                                    <span class="contact-info-label">Email</span>
                                    <a href="mailto:hello@quickpos.example" class="contact-info-link">
                                        hello@quickpos.example
                                    </a>
                                </div>
                            </li>

                            <li class="contact-info-item">
                                <span class="contact-info-icon" aria-hidden="true">
                                    <svg width="20" height="20" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg" focusable="false">
                                        <path
                                            d="M6.5 4.5H9.5L11 8.5L9 10C10.1 12.2 11.8 13.9 14 15L15.5 13L19.5 14.5V17.5C19.5 18.6 18.6 19.5 17.5 19.5C10.6 19.1 4.9 13.4 4.5 6.5C4.5 5.4 5.4 4.5 6.5 4.5Z"
                                            stroke="currentColor"
                                            stroke-width="1.8"
                                            stroke-linecap="round"
                                            stroke-linejoin="round"
                                        />
                                    </svg>
                                </span>
                                <div class="contact-info-text">
                                    <span class="contact-info-label">Phone</span>
                                    <a href="tel:+15552348910" class="contact-info-link">
                                        +1 (555) 234-8910
                                    </a>
                                </div>
                            </li>

                            <li class="contact-info-item">
                                <span class="contact-info-icon" aria-hidden="true">
                                    <svg width="20" height="20" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg" focusable="false">
                                        <circle cx="12" cy="12" r="8.5" stroke="currentColor" stroke-width="1.8" />
                                        <path d="M12 7.5V12L15 14" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" />
                                    </svg>
                                </span>
                                <div class="contact-info-text">
                                    <span class="contact-info-label">Business hours</span>
                                    <p class="contact-info-value">Mon to Fri, 9:00 AM to 6:00 PM EST</p>
                                    <p class="contact-info-value">Saturday, 10:00 AM to 2:00 PM EST</p>
                                </div>
                            </li>
                        </ul>
                    </aside>
                </div>
            </div>
        </section>
    </main>

    <?php require_once __DIR__ . '/../includes/footer.php'; ?>

    <script src="assets/js/main.js" defer></script>
</body>
</html>
