<?php
declare(strict_types=1);

require_once dirname(__DIR__) . '/includes/helpers.php';
require_once dirname(__DIR__) . '/includes/auth.php';

function admin_page_start(string $title): void
{
    echo '<!DOCTYPE html><html lang="en"><head><meta charset="UTF-8"><meta name="viewport" content="width=device-width, initial-scale=1.0"><title>' . e($title) . '</title><style>
    body{margin:0;font-family:Arial,sans-serif;background:#f4f7fb;color:#1f2937}
    .layout{display:grid;grid-template-columns:240px 1fr;min-height:100vh}
    .sidebar{background:#10233b;color:#fff;padding:24px}
    .sidebar h1{font-size:20px;margin:0 0 20px}
    .sidebar a{display:block;color:#d7e5f8;text-decoration:none;padding:10px 12px;border-radius:10px;margin-bottom:8px}
    .sidebar a:hover,.sidebar a.active{background:#1d426d;color:#fff}
    .main{padding:28px}
    .card{background:#fff;border-radius:16px;padding:20px;box-shadow:0 8px 28px rgba(15,23,42,.08);margin-bottom:20px}
    h2,h3{margin-top:0}
    .grid{display:grid;grid-template-columns:repeat(auto-fit,minmax(180px,1fr));gap:16px}
    .stat{background:#edf4ff;border-radius:14px;padding:18px}
    .stat strong{display:block;font-size:28px;color:#103b66}
    table{width:100%;border-collapse:collapse}
    th,td{padding:12px;border-bottom:1px solid #e5e7eb;text-align:left;vertical-align:top}
    form.inline{display:inline}
    input,textarea,select{width:100%;padding:10px 12px;border:1px solid #cbd5e1;border-radius:10px;font:inherit}
    textarea{min-height:110px;resize:vertical}
    .form-grid{display:grid;grid-template-columns:repeat(2,minmax(0,1fr));gap:14px}
    .form-grid .full{grid-column:1/-1}
    .btn{display:inline-block;border:none;background:#11467a;color:#fff;padding:10px 16px;border-radius:10px;text-decoration:none;cursor:pointer}
    .btn.alt{background:#64748b}
    .btn.danger{background:#b91c1c}
    .btn.success{background:#15803d}
    .msg{padding:12px 14px;border-radius:10px;margin-bottom:16px}
    .msg.success{background:#dcfce7;color:#166534}
    .msg.error{background:#fee2e2;color:#991b1b}
    .actions{display:flex;gap:8px;flex-wrap:wrap}
    .small{font-size:13px;color:#64748b}
    .stack{display:grid;gap:6px}
    .inline-note{font-size:12px;color:#64748b;margin-top:6px}
    @media(max-width:900px){.layout{grid-template-columns:1fr}.form-grid{grid-template-columns:1fr}}
    </style></head><body><div class="layout"><aside class="sidebar"><h1>Library Admin</h1>';

    $current = basename($_SERVER['PHP_SELF']);
    $links = [
        'dashboard.php' => 'Dashboard',
        'books.php' => 'Books',
        'volunteers.php' => 'Volunteers',
        'stories.php' => 'Stories',
        'faculty.php' => 'Faculty',
        'publications.php' => 'Publications',
        'projects.php' => 'Projects',
        'project_images.php' => 'Project Images',
        'logout.php' => 'Logout',
    ];

    foreach ($links as $file => $label) {
        $active = $current === $file ? ' active' : '';
        echo '<a class="' . trim($active) . '" href="' . e($file) . '">' . e($label) . '</a>';
    }

    echo '</aside><main class="main">';
}

function admin_page_end(): void
{
    echo '</main></div></body></html>';
}

function admin_flash(): void
{
    $message = $_GET['message'] ?? '';
    $type = $_GET['type'] ?? 'success';

    if ($message === '') {
        return;
    }

    echo '<div class="msg ' . e($type) . '">' . e($message) . '</div>';
}
