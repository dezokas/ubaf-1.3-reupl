<?php
/**
 * generate_hash.php
 *
 * Generates a bcrypt password hash you can paste into config.php's $USERS array.
 *
 * Usage (command line, run with the `php` CLI, NOT in the browser):
 *
 *   php generate_hash.php "YourNewPassword123!"
 *
 * If you omit the argument, it will prompt you to type the password
 * (hidden where the terminal supports it) so it never ends up in your
 * shell history.
 *
 * Output: a single bcrypt hash string, e.g.
 *   $2y$10$abcdefghijklmnopqrstuv.wxyzABCDEFGHIJKLMNOPQRSTUVWX
 *
 * Copy that whole string (including the $2y$10$ prefix) into config.php,
 * replacing the old hash for that username.
 */

function prompt_password(string $label): string
{
    echo $label . ": ";

    // Try to hide input on Unix-like systems; falls back to visible input on Windows.
    if (stripos(PHP_OS, 'WIN') === 0) {
        $password = trim(fgets(STDIN));
    } else {
        system('stty -echo');
        $password = trim(fgets(STDIN));
        system('stty echo');
        echo "\n";
    }

    return $password;
}

// Get password from CLI arg or interactive prompt.
$password = $argv[1] ?? null;

if ($password === null) {
    $password = prompt_password('Enter new password');
    $confirm  = prompt_password('Confirm new password');

    if ($password !== $confirm) {
        fwrite(STDERR, "Error: passwords did not match.\n");
        exit(1);
    }
}

if (strlen($password) < 8) {
    fwrite(STDERR, "Warning: that password is under 8 characters. Consider something longer.\n");
}

// PASSWORD_BCRYPT matches the $2y$10$... format already used in config.php.
$hash = password_hash($password, PASSWORD_BCRYPT, ['cost' => 10]);

if ($hash === false) {
    fwrite(STDERR, "Error: hashing failed.\n");
    exit(1);
}

echo "\nNew bcrypt hash:\n";
echo $hash . "\n";
echo "\nPaste this into config.php's \$USERS array for the account being reset.\n";
