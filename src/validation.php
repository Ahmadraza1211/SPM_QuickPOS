<?php
/**
 * Pure contact form validation logic.
 * Contains no session handling, output, redirects, or direct superglobal access.
 */

/**
 * Validate and normalize contact form input fields.
 *
 * @param array<string, mixed> $input Raw form input array.
 * @return array{
 *     valid: bool,
 *     errors: array<string, string>,
 *     data: array{name: string, email: string, message: string}
 * }
 */
function validate_contact(array $input): array
{
    $name = is_string($input['name'] ?? null) ? trim($input['name']) : '';
    $email = is_string($input['email'] ?? null) ? trim($input['email']) : '';
    $message = is_string($input['message'] ?? null) ? trim($input['message']) : '';

    $errors = [];

    // Name: required, at most 100 characters
    if ($name === '') {
        $errors['name'] = 'Please enter your name.';
    } elseif (strlen($name) > 100) {
        $errors['name'] = 'Name must be 100 characters or fewer.';
    }

    // Email: required, must be a valid email address
    if ($email === '') {
        $errors['email'] = 'Please enter your email address.';
    } elseif (filter_var($email, FILTER_VALIDATE_EMAIL) === false) {
        $errors['email'] = 'Please enter a valid email address.';
    }

    // Message: required, between 10 and 2000 characters
    if ($message === '') {
        $errors['message'] = 'Please enter a message.';
    } elseif (strlen($message) < 10) {
        $errors['message'] = 'Message must be at least 10 characters long.';
    } elseif (strlen($message) > 2000) {
        $errors['message'] = 'Message must be 2000 characters or fewer.';
    }

    return [
        'valid'  => $errors === [],
        'errors' => $errors,
        'data'   => [
            'name'    => $name,
            'email'   => $email,
            'message' => $message,
        ],
    ];
}
