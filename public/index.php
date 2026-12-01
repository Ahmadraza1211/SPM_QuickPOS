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
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Geist:wght@400;500;600&display=swap">
    <link rel="stylesheet" href="assets/css/style.css">
</head>
<body>
    <?php require_once __DIR__ . '/../includes/header.php'; ?>

    <main id="main-content">
        <!-- Hero Section -->
        <section id="home" class="hero" aria-labelledby="home-heading">
            <div class="container hero-stack">
                <div class="hero-content">
                    <h1 id="home-heading" class="hero-title heading-1">
                        Checkout in&nbsp;seconds.<br> Run your&nbsp;store<br> from one&nbsp;screen.
                    </h1>
                    <p class="hero-subtitle body-3">
                        Track counter sales, live stock counts, and customer purchase history in a single&nbsp;view.<br class="hero-sub-break"> Built for independent shops and cafes that want faster lines and clear daily&nbsp;numbers.
                    </p>
                    <div class="hero-actions">
                        <a href="#pricing" class="btn btn-primary button-md hero-cta">Get started</a>
                    </div>
                    <p class="hero-proof caption-2">
                        <!-- Phosphor Storefront icon -->
                        <svg
                            class="hero-proof-icon"
                            width="16"
                            height="16"
                            viewBox="0 0 256 256"
                            fill="none"
                            xmlns="http://www.w3.org/2000/svg"
                            aria-hidden="true"
                            focusable="false"
                        >
                            <line x1="48" y1="139.59" x2="48" y2="216" stroke="currentColor" stroke-width="16" stroke-linecap="round" stroke-linejoin="round" />
                            <line x1="208" y1="139.59" x2="208" y2="216" stroke="currentColor" stroke-width="16" stroke-linecap="round" stroke-linejoin="round" />
                            <line x1="32" y1="216" x2="224" y2="216" stroke="currentColor" stroke-width="16" stroke-linecap="round" stroke-linejoin="round" />
                            <path d="M54,40H202a8,8,0,0,1,7.69,5.8L224,96H32L46.34,45.8A8,8,0,0,1,54,40Z" stroke="currentColor" stroke-width="16" stroke-linecap="round" stroke-linejoin="round" />
                            <path d="M96,96v16a32,32,0,0,1-64,0V96" stroke="currentColor" stroke-width="16" stroke-linecap="round" stroke-linejoin="round" />
                            <path d="M160,96v16a32,32,0,0,1-64,0V96" stroke="currentColor" stroke-width="16" stroke-linecap="round" stroke-linejoin="round" />
                            <path d="M224,96v16a32,32,0,0,1-64,0V96" stroke="currentColor" stroke-width="16" stroke-linecap="round" stroke-linejoin="round" />
                        </svg>
                        <span>Tested in a pilot with 214 independent shops and&nbsp;cafes</span>
                    </p>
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
                                <span class="pos-dot pos-dot-one"></span>
                                <span class="pos-dot pos-dot-two"></span>
                                <span class="pos-dot pos-dot-three"></span>
                            </div>
                            <span class="pos-topbar-title caption-4">QuickPOS dashboard</span>
                            <span class="pos-topbar-status caption-3">Live</span>
                        </div>

                        <div class="pos-body" aria-hidden="true">
                            <!-- Narrow Sidebar (Phosphor icons, hidden below 768px) -->
                            <div class="pos-sidebar">
                                <div class="pos-sidebar-icon is-active">
                                    <!-- Phosphor SquaresFour -->
                                    <svg width="20" height="20" viewBox="0 0 256 256" fill="none" xmlns="http://www.w3.org/2000/svg" focusable="false">
                                        <rect x="48" y="48" width="64" height="64" rx="8" stroke="currentColor" stroke-width="16" stroke-linecap="round" stroke-linejoin="round" />
                                        <rect x="144" y="48" width="64" height="64" rx="8" stroke="currentColor" stroke-width="16" stroke-linecap="round" stroke-linejoin="round" />
                                        <rect x="48" y="144" width="64" height="64" rx="8" stroke="currentColor" stroke-width="16" stroke-linecap="round" stroke-linejoin="round" />
                                        <rect x="144" y="144" width="64" height="64" rx="8" stroke="currentColor" stroke-width="16" stroke-linecap="round" stroke-linejoin="round" />
                                    </svg>
                                </div>
                                <div class="pos-sidebar-icon">
                                    <!-- Phosphor ShoppingBag -->
                                    <svg width="20" height="20" viewBox="0 0 256 256" fill="none" xmlns="http://www.w3.org/2000/svg" focusable="false">
                                        <rect x="32" y="72" width="192" height="144" rx="8" stroke="currentColor" stroke-width="16" stroke-linecap="round" stroke-linejoin="round" />
                                        <path d="M88,72V64a40,40,0,0,1,80,0v8" stroke="currentColor" stroke-width="16" stroke-linecap="round" stroke-linejoin="round" />
                                    </svg>
                                </div>
                                <div class="pos-sidebar-icon">
                                    <!-- Phosphor Package -->
                                    <svg width="20" height="20" viewBox="0 0 256 256" fill="none" xmlns="http://www.w3.org/2000/svg" focusable="false">
                                        <path d="M224,177.32V78.68a8,8,0,0,0-4.08-7l-88-49.5a8,8,0,0,0-7.84,0l-88,49.5a8,8,0,0,0-4.08,7v98.64a8,8,0,0,0,4.08,7l88,49.5a8,8,0,0,0,7.84,0l88-49.5A8,8,0,0,0,224,177.32Z" stroke="currentColor" stroke-width="16" stroke-linecap="round" stroke-linejoin="round" />
                                        <polyline points="222.89 74.62 128.94 128 33.11 74.62" stroke="currentColor" stroke-width="16" stroke-linecap="round" stroke-linejoin="round" />
                                        <line x1="128.94" y1="128" x2="128.01" y2="234.82" stroke="currentColor" stroke-width="16" stroke-linecap="round" stroke-linejoin="round" />
                                    </svg>
                                </div>
                                <div class="pos-sidebar-icon">
                                    <!-- Phosphor ChartBar -->
                                    <svg width="20" height="20" viewBox="0 0 256 256" fill="none" xmlns="http://www.w3.org/2000/svg" focusable="false">
                                        <polyline points="48 208 48 136 96 136" stroke="currentColor" stroke-width="16" stroke-linecap="round" stroke-linejoin="round" />
                                        <line x1="224" y1="208" x2="32" y2="208" stroke="currentColor" stroke-width="16" stroke-linecap="round" stroke-linejoin="round" />
                                        <polyline points="96 208 96 88 152 88" stroke="currentColor" stroke-width="16" stroke-linecap="round" stroke-linejoin="round" />
                                        <polyline points="152 208 152 40 208 40 208 208" stroke="currentColor" stroke-width="16" stroke-linecap="round" stroke-linejoin="round" />
                                    </svg>
                                </div>
                            </div>

                            <!-- Dashboard Main Content -->
                            <div class="pos-main">
                                <!-- Stat Cards -->
                                <div class="pos-stats">
                                    <div class="pos-stat-card">
                                        <span class="pos-stat-label caption-4">Today's sales</span>
                                        <span class="pos-stat-value heading-5">$4,827.40</span>
                                    </div>
                                    <div class="pos-stat-card">
                                        <span class="pos-stat-label caption-4">Orders</span>
                                        <span class="pos-stat-value heading-5">129</span>
                                    </div>
                                    <div class="pos-stat-card">
                                        <span class="pos-stat-label caption-4">Average order</span>
                                        <span class="pos-stat-value heading-5">$37.42</span>
                                    </div>
                                </div>

                                <div class="pos-lower">
                                    <!-- Weekly Bar Chart -->
                                    <div class="pos-panel">
                                        <div class="pos-panel-header">
                                            <span class="pos-panel-title title-4">Weekly sales</span>
                                            <span class="pos-panel-meta caption-5">Mon to Sun</span>
                                        </div>
                                        <div class="pos-chart">
                                            <div class="pos-chart-col">
                                                <div class="pos-bar-track">
                                                    <div class="pos-bar" style="--bar-height: 48%;"></div>
                                                </div>
                                                <span class="pos-bar-label caption-5">Mon</span>
                                            </div>
                                            <div class="pos-chart-col">
                                                <div class="pos-bar-track">
                                                    <div class="pos-bar" style="--bar-height: 64%;"></div>
                                                </div>
                                                <span class="pos-bar-label caption-5">Tue</span>
                                            </div>
                                            <div class="pos-chart-col">
                                                <div class="pos-bar-track">
                                                    <div class="pos-bar" style="--bar-height: 55%;"></div>
                                                </div>
                                                <span class="pos-bar-label caption-5">Wed</span>
                                            </div>
                                            <div class="pos-chart-col">
                                                <div class="pos-bar-track">
                                                    <div class="pos-bar" style="--bar-height: 78%;"></div>
                                                </div>
                                                <span class="pos-bar-label caption-5">Thu</span>
                                            </div>
                                            <div class="pos-chart-col">
                                                <div class="pos-bar-track">
                                                    <div class="pos-bar is-peak" style="--bar-height: 94%;"></div>
                                                </div>
                                                <span class="pos-bar-label caption-5">Fri</span>
                                            </div>
                                            <div class="pos-chart-col">
                                                <div class="pos-bar-track">
                                                    <div class="pos-bar" style="--bar-height: 86%;"></div>
                                                </div>
                                                <span class="pos-bar-label caption-5">Sat</span>
                                            </div>
                                            <div class="pos-chart-col">
                                                <div class="pos-bar-track">
                                                    <div class="pos-bar" style="--bar-height: 68%;"></div>
                                                </div>
                                                <span class="pos-bar-label caption-5">Sun</span>
                                            </div>
                                        </div>
                                    </div>

                                    <!-- Recent Orders List -->
                                    <div class="pos-panel">
                                        <div class="pos-panel-header">
                                            <span class="pos-panel-title title-4">Recent orders</span>
                                            <span class="pos-panel-meta caption-5">Today</span>
                                        </div>
                                        <div class="pos-orders">
                                            <div class="pos-order-row">
                                                <span class="pos-order-id body-4">#1048</span>
                                                <span class="pos-order-summary body-6">2 oat lattes, almond croissant</span>
                                                <span class="pos-order-price body-4">$18.75</span>
                                                <span class="pos-pill pos-pill-paid caption-3">Paid</span>
                                            </div>
                                            <div class="pos-order-row">
                                                <span class="pos-order-id body-4">#1047</span>
                                                <span class="pos-order-summary body-6">Canvas tote, insulated tumbler</span>
                                                <span class="pos-order-price body-4">$54.20</span>
                                                <span class="pos-pill pos-pill-paid caption-3">Paid</span>
                                            </div>
                                            <div class="pos-order-row">
                                                <span class="pos-order-id body-4">#1046</span>
                                                <span class="pos-order-summary body-6">House espresso beans 1 kg</span>
                                                <span class="pos-order-price body-4">$31.90</span>
                                                <span class="pos-pill pos-pill-pending caption-3">Pending</span>
                                            </div>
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
                        Everything your store needs, in one&nbsp;place
                    </h2>
                    <p class="section-intro">
                        From real-time stock control to everyday customer loyalty, QuickPOS replaces scattered tools with one reliable&nbsp;workflow.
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
                            Track stock levels across every shelf and backroom in real time as items sell. Automatic low-stock alerts help you reorder bestsellers before they run&nbsp;out.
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
                            See daily revenue, peak store hours, and top-margin products in clear visual reports. Spot buying trends early so you can schedule staff and promotions with&nbsp;confidence.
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
                            Build customer profiles at checkout with purchase history, digital receipts, and store credit. Reward repeat shoppers with simple loyalty points that keep them coming&nbsp;back.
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
                            Sync sales and tax totals directly with your accounting software, online storefront, and card readers. Connect the tools you already rely on without manual CSV&nbsp;exports.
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
                        Simple pricing that grows with your&nbsp;store
                    </h2>
                    <p class="section-intro">
                        Start with the essentials and upgrade whenever your team, catalog, or store count&nbsp;expands.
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
                                <?php echo preg_replace('/ (\S+)$/', '&nbsp;$1', htmlspecialchars($plan['description'], ENT_QUOTES, 'UTF-8')); ?>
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
                        Talk to our&nbsp;team
                    </h2>
                    <p class="section-intro">
                        Send us a message about plans, hardware setup, or multi-store onboarding, and our team will reply within one business&nbsp;day.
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
                        <h3 class="contact-info-title">Direct&nbsp;contact</h3>
                        <p class="contact-info-intro">
                            Prefer to reach out directly? Our retail specialists are ready to&nbsp;help.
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
                                    <p class="contact-info-value">Mon to Fri, 9:00 AM to 6:00 PM&nbsp;EST</p>
                                    <p class="contact-info-value">Saturday, 10:00 AM to 2:00 PM&nbsp;EST</p>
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
