<?php
require 'config.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $username = trim($_POST['username'] ?? '');
    $password = $_POST['password'] ?? '';

    // Check if username exists in $USERS array and password matches its hash
    if (isset($USERS[$username]) && password_verify($password, $USERS[$username])) {
        auth_login($username);
        header('Location: home.php');
        exit;
    }
}

header('Location: index.html?error=1');
exit;
?>
