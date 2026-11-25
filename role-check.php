
<?php

require_once __DIR__ . "/auth-check.php";

/**
 * Check whether the logged-in user
 * has the required role.
 */
function requireRole($allowedRoles) {

    $userRole = $_SESSION["role"] ?? "";

    if (!in_array($userRole, $allowedRoles, true)) {

        http_response_code(403);

        exit("Access denied. You do not have permission.");
    }
}
