<?php
declare(strict_types=1);

require_once __DIR__ . '/includes/helpers.php';

$limit = isset($_GET['limit']) ? min(20, max(1, (int) $_GET['limit'])) : null;

json_response([
    'success' => true,
    'data' => faculty_members($limit),
]);
