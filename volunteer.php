<?php
declare(strict_types=1);

// Load shared helpers for validation, queries, and JSON output.
require_once __DIR__ . '/includes/helpers.php';

// Reject any request that is not POST.
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    json_response([
        'success' => false,
        'message' => 'POST method required.',
    ], 405);
}

// Read and clean all submitted fields.
$name = clean_input($_POST['name'] ?? '', 150);
$email = filter_var(trim((string) ($_POST['email'] ?? '')), FILTER_VALIDATE_EMAIL) ?: '';
$phone = clean_input($_POST['phone'] ?? '', 60);
$periodType = clean_input($_POST['period_type'] ?? '', 30);
$month = clean_input($_POST['month'] ?? '', 30);
$availableDays = clean_input($_POST['available_days'] ?? '', 190);
$timeOfDay = clean_input($_POST['time_of_day'] ?? '', 20);
$shiftStart = clean_input($_POST['shift_start'] ?? '', 10);
$shiftEnd = clean_input($_POST['shift_end'] ?? '', 10);
$hoursPerDay = trim((string) ($_POST['hours_per_day'] ?? ''));
$message = clean_input($_POST['message'] ?? '', 3000);

// Stop when any required field is missing.
if ($name === '' || $email === '' || $phone === '' || $availableDays === '' || $periodType === '' || $timeOfDay === '' || $hoursPerDay === '' || $message === '') {
    json_response([
        'success' => false,
        'message' => 'All fields are required.',
    ], 422);
}

if (!in_array($periodType, ['summer vacation', 'specific month'], true)) {
    json_response([
        'success' => false,
        'message' => 'Invalid period type.',
    ], 422);
}

if ($periodType === 'specific month' && $month === '') {
    json_response([
        'success' => false,
        'message' => 'Month is required when specific month is selected.',
    ], 422);
}

if (!is_numeric($hoursPerDay) || (float) $hoursPerDay <= 0) {
    json_response([
        'success' => false,
        'message' => 'Hours per day must be a positive number.',
    ], 422);
}

if (!in_array($timeOfDay, ['morning', 'afternoon', 'flexible'], true)) {
    json_response([
        'success' => false,
        'message' => 'Invalid time of day.',
    ], 422);
}

if (($shiftStart !== '' && !preg_match('/^\d{2}:\d{2}$/', $shiftStart)) || ($shiftEnd !== '' && !preg_match('/^\d{2}:\d{2}$/', $shiftEnd))) {
    json_response([
        'success' => false,
        'message' => 'Shift times must use HH:MM format.',
    ], 422);
}

// Insert the application with the default pending status.
db_execute(
    'INSERT INTO volunteer_applications (name, email, phone, period_type, month, available_days, time_of_day, shift_start, shift_end, hours_per_day, message, status)
     VALUES (?, ?, ?, ?, NULLIF(?, ""), ?, ?, NULLIF(?, ""), NULLIF(?, ""), ?, ?, ?)',
    [$name, $email, $phone, $periodType, $periodType === 'specific month' ? $month : '', $availableDays, $timeOfDay, $shiftStart, $shiftEnd, (float) $hoursPerDay, $message, 'pending']
);

// Return the new record id and success message.
json_response([
    'success' => true,
    'message' => 'Volunteer application submitted successfully.',
    'id' => (int) db()->insert_id,
], 201);
