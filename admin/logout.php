<?php
declare(strict_types=1);

require_once dirname(__DIR__) . '/includes/auth.php';

unset($_SESSION['admin_id'], $_SESSION['admin_username'], $_SESSION['admin_logged_in']);
$_SESSION = [];
session_destroy();

header('Location: login.php');
exit;
