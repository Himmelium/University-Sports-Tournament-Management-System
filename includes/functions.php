<?php
if (session_status() !== PHP_SESSION_ACTIVE) {
    session_start();
}

function h($value)
{
    return htmlspecialchars((string) $value, ENT_QUOTES, 'UTF-8');
}

function require_login()
{
    if (empty($_SESSION['login_id'])) {
        header('Location: index.php');
        exit;
    }
}

function require_admin()
{
    require_login();
    if (($_SESSION['account_type'] ?? '') !== 'Admin') {
        header('Location: home.php');
        exit;
    }
}

function show_message()
{
    if (!empty($_SESSION['message'])) {
        echo '<p class="message">' . h($_SESSION['message']) . '</p>';
        unset($_SESSION['message']);
    }
}
?>
