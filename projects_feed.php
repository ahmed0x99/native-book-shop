<?php
declare(strict_types=1);

require_once __DIR__ . '/includes/helpers.php';

$batchYear = isset($_GET['batch_year']) ? (int) $_GET['batch_year'] : null;

if ($batchYear) {
    json_response([
        'success' => true,
        'data' => projects_by_batch($batchYear),
    ]);
}

json_response([
    'success' => true,
    'batches' => project_batches(),
    'distinguished' => distinguished_projects(6),
]);
