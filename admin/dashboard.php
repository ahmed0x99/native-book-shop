<?php
declare(strict_types=1);

// Load shared admin helpers and layout functions.
require_once __DIR__ . '/common.php';

// Block access when the admin is not logged in.
require_admin_auth();

// Load the dashboard numbers shown in the summary cards.
$stats = [
    'Total Books' => fetch_count('books'),
    'Pending Volunteers' => fetch_count('volunteer_applications', 'status = ?', ['pending']),
    'Pending Stories' => fetch_count('success_stories', 'status = ?', ['pending']),
    'Faculty Members' => fetch_count('faculty_members'),
    'Publications' => fetch_count('publications'),
    'Projects' => fetch_count('graduation_projects'),
    'Contact Messages' => fetch_count('contact_messages'),
];

// Start the admin page layout.
admin_page_start('Dashboard');

// Show any flash message from a redirect.
admin_flash();
?>
<div class="card">
  <h2>Dashboard</h2>
  <p class="small">Overview of the current library data.</p>
  <div class="grid">
    <?php foreach ($stats as $label => $value): ?>
      <div class="stat">
        <strong><?= e((string) $value) ?></strong>
        <span><?= e($label) ?></span>
      </div>
    <?php endforeach; ?>
  </div>
</div>
<?php
// Finish the admin page layout.
admin_page_end();
