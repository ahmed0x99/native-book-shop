<?php
declare(strict_types=1);

// Load shared helpers for sanitizing, queries, and JSON output.
require_once __DIR__ . '/includes/helpers.php';

// Read the current page number.
$page = max(1, (int) ($_GET['page'] ?? 1));

// Read the page size and keep it inside a safe range.
$perPage = min(20, max(1, (int) ($_GET['per_page'] ?? 6)));

// Calculate how many rows to skip.
$offset = ($page - 1) * $perPage;

// Clean each filter value from the request.
$keyword = clean_input($_GET['keyword'] ?? '', 150);
$materialType = clean_input($_GET['material_type'] ?? '', 20);
$year = clean_input($_GET['year'] ?? '', 4);
$author = clean_input($_GET['author'] ?? '', 150);
$subject = clean_input($_GET['subject'] ?? '', 150);

// Define the material types allowed by the system.
$allowedTypes = ['Books', 'Theses', 'Journals', 'Articles'];

// Store dynamic WHERE conditions here.
$conditions = [];

// Store bound query values here.
$params = [];
$bookSelect = books_select_sql();
$scoreSql = '0';

// Add a keyword search across multiple book fields.
if ($keyword !== '') {
    $conditions[] = '(search_results.title LIKE ? OR search_results.author LIKE ? OR search_results.author_free LIKE ? OR search_results.subject LIKE ? OR search_results.format_name LIKE ? OR search_results.description LIKE ? OR search_results.call_number LIKE ? OR search_results.shelf_number LIKE ?)';
    $like = '%' . $keyword . '%';
    array_push($params, $like, $like, $like, $like, $like, $like, $like, $like);
    $scoreSql = '(
        CASE WHEN search_results.title LIKE ? THEN 80 ELSE 0 END +
        CASE WHEN search_results.author LIKE ? OR search_results.author_free LIKE ? THEN 50 ELSE 0 END +
        CASE WHEN search_results.subject LIKE ? THEN 40 ELSE 0 END +
        CASE WHEN search_results.format_name LIKE ? THEN 25 ELSE 0 END +
        CASE WHEN search_results.call_number LIKE ? OR search_results.shelf_number LIKE ? THEN 20 ELSE 0 END +
        CASE WHEN search_results.description LIKE ? THEN 10 ELSE 0 END
    )';
}

// Add the material type filter only when it is valid.
if ($materialType !== '' && in_array($materialType, $allowedTypes, true)) {
    $conditions[] = 'search_results.material_type = ?';
    $params[] = $materialType;
}

// Add the year filter only when it is numeric.
if ($year !== '' && ctype_digit($year)) {
    $conditions[] = 'search_results.year = ?';
    $params[] = (int) $year;
}

// Add the author filter.
if ($author !== '') {
    $conditions[] = '(search_results.author LIKE ? OR search_results.author_free LIKE ?)';
    $params[] = '%' . $author . '%';
    $params[] = '%' . $author . '%';
}

// Add the subject filter.
if ($subject !== '') {
    $conditions[] = 'search_results.subject LIKE ?';
    $params[] = '%' . $subject . '%';
}

// Build the final WHERE clause.
$whereSql = $conditions ? ' WHERE ' . implode(' AND ', $conditions) : '';
$searchFromSql = ' FROM (' . $bookSelect . ') AS search_results';

// Count all matching rows for pagination.
$total = (int) db_scalar('SELECT COUNT(*)' . $searchFromSql . $whereSql, $params);

// Build the final search query.
$scoreParams = [];
if ($keyword !== '') {
    $prefix = $keyword . '%';
    $scoreParams = [$prefix, $prefix, $prefix, $prefix, $prefix, $prefix, $prefix, $like];
}

$sql = 'SELECT search_results.*, ' . $scoreSql . ' AS search_score'
        . $searchFromSql . $whereSql . '
        ORDER BY search_score DESC, search_results.added_at DESC, search_results.id DESC
        LIMIT ? OFFSET ?';

// Load the current page of results.
$rows = db_fetch_all($sql, [...$params, ...$scoreParams, $perPage, $offset]);

// Return the search response as JSON.
json_response([
    'success' => true,
    'data' => $rows,
    'pagination' => [
        'page' => $page,
        'per_page' => $perPage,
        'total' => $total,
        'total_pages' => max(1, (int) ceil($total / $perPage)),
    ],
]);
