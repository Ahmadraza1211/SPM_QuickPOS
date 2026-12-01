<?php
/**
 * Contact form submission handler using the Post/Redirect/Get (PRG) pattern.
 * Validates POST submissions with src/validation.php and redirects with session flash data.
 */

// Reject non-POST requests by redirecting back to the contact section
if (($_SERVER['REQUEST_METHOD'] ?? '') !== 'POST') {
    header('Location: index.php#contact');
    exit;
}

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

require_once __DIR__ . '/../src/validation.php';

$result = validate_contact($_POST);

if (!$result['valid']) {
    $_SESSION['contact_errors'] = $result['errors'];
    $_SESSION['contact_old'] = $result['data'];
    header('Location: index.php#contact', true, 303);
    exit;
}

// Clear any previously stored form errors and old values on valid submission
unset($_SESSION['contact_errors'], $_SESSION['contact_old']);

header('Location: thank-you.php', true, 303);
exit;
