<?php
declare(strict_types=1);

// Load the shared database connection helper.
require_once __DIR__ . '/db.php';

function e(?string $value): string
{
    // Escape output before printing it into HTML.
    return htmlspecialchars((string) $value, ENT_QUOTES, 'UTF-8');
}

function clean_input(?string $value, int $maxLength = 1000): string
{
    // Remove spaces around the value.
    $value = trim((string) $value);

    // Remove any HTML tags from the value.
    $value = strip_tags($value);

    // Cut the value safely when mbstring is available.
    if (function_exists('mb_substr')) {
        return mb_substr($value, 0, $maxLength);
    }

    // Fallback to normal substr when mbstring is not available.
    return substr($value, 0, $maxLength);
}

function json_response(array $payload, int $status = 200): void
{
    // Set the HTTP status code first.
    http_response_code($status);

    // Tell the browser this response is JSON.
    header('Content-Type: application/json; charset=utf-8');

    // Output the JSON body.
    echo json_encode($payload, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES);

    // Stop the script after sending the response.
    exit;
}

function redirect_with_message(string $location, string $type, string $message): void
{
    // Decide whether to append with ? or &.
    $separator = str_contains($location, '?') ? '&' : '?';

    // Redirect back with a small flash message in the URL.
    header('Location: ' . $location . $separator . 'type=' . urlencode($type) . '&message=' . urlencode($message));

    // Stop the script after redirecting.
    exit;
}

function db_param_types(array $params): string
{
    // Build the mysqli type string for bind_param().
    $types = '';

    foreach ($params as $value) {
        // Use i for integers.
        if (is_int($value)) {
            $types .= 'i';
        // Use d for decimals.
        } elseif (is_float($value)) {
            $types .= 'd';
        // Use s for normal strings.
        } else {
            $types .= 's';
        }
    }

    // Return the final type string.
    return $types;
}

function db_prepare_and_execute(string $sql, array $params = []): mysqli_stmt
{
    // Prepare the SQL statement.
    $stmt = db()->prepare($sql);

    // Bind values only when parameters exist.
    if ($params !== []) {
        $stmt->bind_param(db_param_types($params), ...$params);
    }

    // Run the prepared statement.
    $stmt->execute();

    // Return the executed statement.
    return $stmt;
}

function db_fetch_all(string $sql, array $params = []): array
{
    // Prepare and run the query.
    $stmt = db_prepare_and_execute($sql, $params);

    // Read the result set from the statement.
    $result = $stmt->get_result();

    // Return all rows as associative arrays.
    return $result ? $result->fetch_all(MYSQLI_ASSOC) : [];
}

function db_fetch_one(string $sql, array $params = []): ?array
{
    // Get all matching rows first.
    $rows = db_fetch_all($sql, $params);

    // Return only the first row, or null when nothing matched.
    return $rows[0] ?? null;
}

function db_execute(string $sql, array $params = []): bool
{
    // Prepare and run the write query.
    $stmt = db_prepare_and_execute($sql, $params);

    // Return true when the query completed.
    return $stmt->affected_rows >= 0;
}

function db_scalar(string $sql, array $params = []): mixed
{
    // Get the first row from the query.
    $row = db_fetch_one($sql, $params);

    // Return null when there is no row.
    if ($row === null) {
        return null;
    }

    // Return only the first column value.
    return array_values($row)[0] ?? null;
}

function fetch_count(string $table, ?string $where = null, array $params = []): int
{
    // Start with a basic count query.
    $sql = "SELECT COUNT(*) FROM {$table}";

    // Add the WHERE clause only when it exists.
    if ($where) {
        $sql .= " WHERE {$where}";
    }

    // Return the final count as an integer.
    return (int) db_scalar($sql, array_values($params));
}

function approved_success_stories(int $limit = 6): array
{
    // Return only stories approved by the admin.
    return db_fetch_all(
        'SELECT id, name, graduation_year, workplace, contact_info, message, submitted_at
         FROM success_stories
         WHERE status = ?
         ORDER BY submitted_at DESC, id DESC
         LIMIT ?',
        ['approved', $limit]
    );
}

function books_select_sql(): string
{
    // Build one reusable book query with readable display fields.
    return 'SELECT books.id, books.legacy_material_id, books.title,
                   books.author_id, books.author_free,
                   COALESCE(NULLIF(authors.author_name, ""), NULLIF(books.author_free, ""), "Unknown Author") AS author,
                   books.subject_id,
                   COALESCE(NULLIF(subjects.subject_name, ""), "Uncategorized") AS subject,
                   books.format_id,
                   COALESCE(NULLIF(formats.material_type, ""), "Articles") AS material_type,
                   COALESCE(NULLIF(formats.format_name, ""), "Unknown Format") AS format_name,
                   books.year, books.description, books.shelf_number, books.call_number,
                   books.image_url, books.legacy_borrowed, books.added_at
            FROM books
            LEFT JOIN authors ON authors.id = books.author_id
            LEFT JOIN subjects ON subjects.id = books.subject_id
            LEFT JOIN formats ON formats.id = books.format_id';
}

function faculty_members(?int $limit = null): array
{
    // Start with the default faculty query.
    $sql = 'SELECT id, name, rank, department, specialization, linkedin_url, career_path, photo_url, display_order
            FROM faculty_members
            ORDER BY FIELD(rank, "Professor Doctor", "Doctor", "Professor", "Teaching Assistant"), display_order ASC, id ASC';

    // Keep query values here.
    $params = [];

    // Add a LIMIT only when the caller asks for one.
    if ($limit !== null) {
        $sql .= ' LIMIT ?';
        $params[] = $limit;
    }

    // Return the final faculty list.
    return db_fetch_all($sql, $params);
}

function project_batches(): array
{
    // Return one row per graduation batch year.
    return db_fetch_all(
        'SELECT batch_year, COUNT(*) AS total_projects
         FROM graduation_projects
         GROUP BY batch_year
         ORDER BY batch_year DESC'
    );
}

function projects_by_batch(int $batchYear): array
{
    // Return projects for one selected batch year.
    return db_fetch_all(
        'SELECT graduation_projects.id, graduation_projects.title, graduation_projects.category, graduation_projects.batch_year,
                graduation_projects.summary, graduation_projects.body,
                graduation_projects.image_url, graduation_projects.project_url, graduation_projects.report_file_url,
                graduation_projects.is_distinguished, faculty_members.name AS supervisor_name
         FROM graduation_projects
         LEFT JOIN faculty_members ON faculty_members.id = graduation_projects.supervisor_id
         WHERE batch_year = ?
         ORDER BY is_distinguished DESC, id DESC',
        [$batchYear]
    );
}

function distinguished_projects(int $limit = 6): array
{
    // Return only projects marked as distinguished.
    return db_fetch_all(
        'SELECT graduation_projects.id, graduation_projects.title, graduation_projects.category, graduation_projects.batch_year,
                graduation_projects.summary, graduation_projects.body, graduation_projects.image_url,
                graduation_projects.project_url, graduation_projects.report_file_url, graduation_projects.is_distinguished,
                faculty_members.name AS supervisor_name
         FROM graduation_projects
         LEFT JOIN faculty_members ON faculty_members.id = graduation_projects.supervisor_id
         WHERE is_distinguished = 1
         ORDER BY batch_year DESC, id DESC
         LIMIT ?',
        [$limit]
    );
}

function latest_books(int $limit = 8): array
{
    // Return the newest books first.
    return db_fetch_all(books_select_sql() . ' ORDER BY books.added_at DESC, books.id DESC LIMIT ?', [$limit]);
}

function top_book_subjects(int $limit = 4): array
{
    // Return the most frequent book subjects.
    return db_fetch_all(
        'SELECT COALESCE(NULLIF(subjects.subject_name, ""), "Uncategorized") AS subject, COUNT(*) AS total
         FROM books
         LEFT JOIN subjects ON subjects.id = books.subject_id
         GROUP BY books.subject_id, subject
         ORDER BY total DESC, subject ASC
         LIMIT ?',
        [$limit]
    );
}

function faculty_member_details(int $id): ?array
{
    // Load one faculty member for the public profile page.
    return db_fetch_one(
        'SELECT id, name, rank, department, specialization, linkedin_url, career_path, photo_url, display_order
         FROM faculty_members
         WHERE id = ?',
        [$id]
    );
}

function faculty_publications(int $facultyId): array
{
    // Return publications for one faculty member in reverse year order.
    return db_fetch_all(
        'SELECT id, faculty_id, title, journal_name, pages_count, level, publish_year, file_url
         FROM publications
         WHERE faculty_id = ?
         ORDER BY publish_year DESC, id DESC',
        [$facultyId]
    );
}

function project_details(int $id): ?array
{
    // Load one project together with its supervisor name.
    return db_fetch_one(
        'SELECT graduation_projects.*, faculty_members.name AS supervisor_name, faculty_members.rank AS supervisor_rank
         FROM graduation_projects
         LEFT JOIN faculty_members ON faculty_members.id = graduation_projects.supervisor_id
         WHERE graduation_projects.id = ?',
        [$id]
    );
}

function project_images(int $projectId): array
{
    // Return all gallery images for one graduation project.
    return db_fetch_all(
        'SELECT id, project_id, image_url
         FROM project_images
         WHERE project_id = ?
         ORDER BY id ASC',
        [$projectId]
    );
}

function project_team_members(int $projectId): array
{
    // Return all team members for one project.
    return db_fetch_all(
        'SELECT id, project_id, member_name
         FROM project_team_members
         WHERE project_id = ?
         ORDER BY id ASC',
        [$projectId]
    );
}

function project_primary_image(array $project): string
{
    // Prefer the dedicated project image and fall back to a safe placeholder.
    return $project['image_url'] ?: 'https://images.unsplash.com/photo-1516321318423-f06f85e504b3?auto=format&fit=crop&w=1200&q=80';
}
