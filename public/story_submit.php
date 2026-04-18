<?php
declare(strict_types=1);

require_once dirname(__DIR__) . '/includes/helpers.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    json_response([
        'success' => false,
        'message' => 'POST method required.',
    ], 405);
}

$name = clean_input($_POST['name'] ?? '', 150);
$graduationYear = clean_input($_POST['graduation_year'] ?? '', 4);
$workplace = clean_input($_POST['workplace'] ?? '', 255);
$contactInfo = clean_input($_POST['contact_info'] ?? '', 255);
$message = clean_input($_POST['message'] ?? '', 3000);

if ($name === '' || $graduationYear === '' || $workplace === '' || $contactInfo === '' || $message === '') {
    json_response([
        'success' => false,
        'message' => 'All fields are required.',
    ], 422);
}

if (!ctype_digit($graduationYear)) {
    json_response([
        'success' => false,
        'message' => 'Graduation year must be numeric.',
    ], 422);
}

db_execute(
    'INSERT INTO success_stories (name, graduation_year, workplace, contact_info, message, status)
     VALUES (?, ?, ?, ?, ?, ?)',
    [$name, (int) $graduationYear, $workplace, $contactInfo, $message, 'pending']
);

json_response([
    'success' => true,
    'message' => 'Success story submitted for review.',
    'id' => (int) db()->insert_id,
], 201);
