
<?php

if (session_status() !== PHP_SESSION_ACTIVE) {
    session_start();
}

function requireLogin() {

    if (!isset($_SESSION["user_id"])) {
        header("Location: login.php");
        exit;
    }
}

function requireAdmin() {

    requireLogin();

    if ($_SESSION["role"] !== "Admin") {
        http_response_code(403);
        exit("Access denied. Administrator privileges required.");
    }
}
