<?php
declare(strict_types=1);

require_once __DIR__ . '/common.php';

require_admin_auth();

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $status = clean_input($_POST['status'] ?? '', 20);
    if (!in_array($status, ['approved', 'rejected'], true)) {
        redirect_with_message('volunteers.php', 'error', 'Invalid volunteer status.');
    }

    db_execute(
        'UPDATE volunteer_applications SET status = ?, reviewed_by = ? WHERE id = ?',
        [$status, admin_session_id(), (int) ($_POST['id'] ?? 0)]
    );
    redirect_with_message('volunteers.php', 'success', 'Volunteer application status updated.');
}

$applications = db_fetch_all('SELECT * FROM volunteer_applications ORDER BY submitted_at DESC, id DESC');

admin_page_start('Volunteers');
admin_flash();
?>
<div class="card">
  <h2>Volunteer Applications</h2>
  <table>
    <thead><tr><th>Applicant</th><th>Period</th><th>Schedule</th><th>Message</th><th>Status</th><th>Actions</th></tr></thead>
    <tbody>
      <?php foreach ($applications as $application): ?>
        <tr>
          <td>
            <?= e($application['name']) ?>
            <div class="small"><?= e($application['email']) ?> | <?= e($application['phone']) ?></div>
          </td>
          <td>
            <?= e($application['period_type']) ?>
            <div class="small"><?= e($application['month'] ?: 'No month selected') ?></div>
          </td>
          <td>
            <?= e($application['available_days']) ?>
            <div class="small"><?= e(ucfirst((string) $application['time_of_day'])) ?> | <?= e((string) $application['hours_per_day']) ?> hours/day</div>
            <div class="small"><?= e((string) ($application['shift_start'] ?: 'Flexible start')) ?> - <?= e((string) ($application['shift_end'] ?: 'Flexible end')) ?></div>
          </td>
          <td><?= e($application['message']) ?></td>
          <td><?= e($application['status']) ?></td>
          <td class="actions">
            <form class="inline" method="post">
              <input type="hidden" name="id" value="<?= e((string) $application['id']) ?>">
              <input type="hidden" name="status" value="approved">
              <button class="btn success" type="submit">Approve</button>
            </form>
            <form class="inline" method="post">
              <input type="hidden" name="id" value="<?= e((string) $application['id']) ?>">
              <input type="hidden" name="status" value="rejected">
              <button class="btn danger" type="submit">Reject</button>
            </form>
          </td>
        </tr>
      <?php endforeach; ?>
    </tbody>
  </table>
</div>
<?php
admin_page_end();
