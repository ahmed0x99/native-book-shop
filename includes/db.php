<?php
declare(strict_types=1);

// Make mysqli throw clear exceptions when a query fails.
mysqli_report(MYSQLI_REPORT_ERROR | MYSQLI_REPORT_STRICT);

function db(): mysqli
{
    // Keep one shared database connection for the whole request.
    static $mysqli = null;

    // Reuse the existing connection if we already opened it.
    if ($mysqli instanceof mysqli) {
        return $mysqli;
    }

    // Open the MySQL connection.
    $mysqli = new mysqli('localhost', 'root', '', 'library_db');

    // Set UTF-8 so Arabic and other text is stored correctly.
    $mysqli->set_charset('utf8mb4');

    // Return the ready-to-use connection.
    return $mysqli;
}
