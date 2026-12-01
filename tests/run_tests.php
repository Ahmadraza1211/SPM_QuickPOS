<?php
declare(strict_types=1);

require __DIR__ . '/../src/validation.php';

$failures = 0;

function check(string $label, bool $condition): void
{
    global $failures;
    if ($condition) {
        echo "PASS: $label\n";
    } else {
        echo "FAIL: $label\n";
        $failures++;
    }
}

$valid = [
    'name' => 'Ali Khan',
    'email' => 'ali@example.com',
    'message' => 'I would like a demo of QuickPOS for my store.',
];

$r = validate_contact(array_merge($valid, ['name' => '']));
check('empty name is rejected', !$r['valid'] && isset($r['errors']['name']));

$r = validate_contact(array_merge($valid, ['name' => '   ']));
check('whitespace-only name is rejected', !$r['valid'] && isset($r['errors']['name']));

$r = validate_contact(array_merge($valid, ['name' => str_repeat('a', 101)]));
check('name over 100 characters is rejected', !$r['valid'] && isset($r['errors']['name']));

$r = validate_contact(array_merge($valid, ['email' => '']));
check('empty email is rejected', !$r['valid'] && isset($r['errors']['email']));

$r = validate_contact(array_merge($valid, ['email' => 'not-an-email']));
check('invalid email is rejected', !$r['valid'] && isset($r['errors']['email']));

$r = validate_contact(array_merge($valid, ['message' => '']));
check('empty message is rejected', !$r['valid'] && isset($r['errors']['message']));

$r = validate_contact(array_merge($valid, ['message' => 'hi']));
check('too short message is rejected', !$r['valid'] && isset($r['errors']['message']));

$r = validate_contact($valid);
check('valid input is accepted', $r['valid'] && $r['errors'] === []);

$r = validate_contact(array_merge($valid, ['name' => '  Ali Khan  ']));
check('valid input is trimmed', $r['valid'] && $r['data']['name'] === 'Ali Khan');

echo $failures === 0 ? "\nAll tests passed.\n" : "\n$failures test(s) failed.\n";
exit($failures > 0 ? 1 : 0);