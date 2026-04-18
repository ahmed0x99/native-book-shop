<?php
declare(strict_types=1);

// Start the session if it is not already running.
if (session_status() !== PHP_SESSION_ACTIVE) {
    session_start();
}

function is_admin_logged_in(): bool
{
    // Check the login flag stored in the session.
    return !empty($_SESSION['admin_logged_in']);
}

function admin_session_id(): ?int
{
    // Return the logged-in admin id when available.
    $adminId = $_SESSION['admin_id'] ?? null;

    return is_int($adminId) && $adminId > 0 ? $adminId : null;
}

function require_admin_auth(): void
{
    // Stop here if the admin is already logged in.
    if (is_admin_logged_in()) {
        return;
    }

    // Send guests to the login page.
    header('Location: login.php');

    // Stop the current page after redirecting.
    exit;
}
