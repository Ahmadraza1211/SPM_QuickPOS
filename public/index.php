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
        <!-- Home Placeholder Section -->
        <section id="home" class="placeholder-section" aria-labelledby="home-heading">
            <div class="container">
                <h1 id="home-heading" class="section-heading">Home</h1>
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
