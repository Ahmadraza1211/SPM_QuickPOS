<?php
/**
 * Contact Form Confirmation Page
 * Displays a one time confirmation message after a valid contact form submission.
 */

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

$submittedName = $_SESSION['contact_success'] ?? null;
unset($_SESSION['contact_success']);

// Redirect direct visits or page refreshes back to the contact form
if (!is_string($submittedName) || trim($submittedName) === '') {
    header('Location: index.php#contact');
    exit;
}

$pageTitle = 'Thanks | QuickPOS';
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

    <main id="main-content" class="thank-you-section">
        <div class="container">
            <section class="thank-you-card" aria-labelledby="thank-you-heading">
                <div class="thank-you-icon" aria-hidden="true">
                    <!-- Phosphor Check icon -->
                    <svg width="28" height="28" viewBox="0 0 256 256" fill="none" xmlns="http://www.w3.org/2000/svg" focusable="false">
                        <polyline
                            points="40 144 96 200 224 72"
                            stroke="currentColor"
                            stroke-width="18"
                            stroke-linecap="round"
                            stroke-linejoin="round"
                        />
                    </svg>
                </div>

                <h1 id="thank-you-heading" class="thank-you-title heading-2">
                    Thanks, <?php echo htmlspecialchars($submittedName, ENT_QUOTES, 'UTF-8'); ?>.
                </h1>

                <p class="thank-you-message body-3">
                    Your message has been received. Our team will reply within one business&nbsp;day.
                </p>

                <a href="index.php" class="btn btn-primary button-md thank-you-cta">Back to home</a>
            </section>
        </div>
    </main>

    <?php require_once __DIR__ . '/../includes/footer.php'; ?>

    <script src="assets/js/main.js" defer></script>
</body>
</html>
