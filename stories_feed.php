<?php
declare(strict_types=1);

require_once __DIR__ . '/includes/helpers.php';

$limit = min(20, max(1, (int) ($_GET['limit'] ?? 6)));

json_response([
    'success' => true,
    'data' => approved_success_stories($limit),
]);
