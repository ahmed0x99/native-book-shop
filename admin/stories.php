<?php
declare(strict_types=1);

require_once __DIR__ . '/common.php';

require_admin_auth();

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $status = clean_input($_POST['status'] ?? '', 20);
    if (!in_array($status, ['approved', 'rejected'], true)) {
        redirect_with_message('stories.php', 'error', 'Invalid story status.');
    }

    db_execute(
        'UPDATE success_stories SET status = ?, reviewed_by = ? WHERE id = ?',
        [$status, admin_session_id(), (int) ($_POST['id'] ?? 0)]
    );
    redirect_with_message('stories.php', 'success', 'Story status updated.');
}

$stories = db_fetch_all('SELECT * FROM success_stories ORDER BY submitted_at DESC, id DESC');

admin_page_start('Stories');
admin_flash();
?>
<div class="card">
  <h2>Success Stories</h2>
  <table>
    <thead><tr><th>Name</th><th>Workplace</th><th>Contact</th><th>Story</th><th>Status</th><th>Actions</th></tr></thead>
    <tbody>
      <?php foreach ($stories as $story): ?>
        <tr>
          <td><?= e($story['name']) ?><div class="small">Class of <?= e((string) $story['graduation_year']) ?></div></td>
          <td><?= e($story['workplace']) ?></td>
          <td><?= e($story['contact_info']) ?></td>
          <td><?= e($story['message']) ?></td>
          <td><?= e($story['status']) ?></td>
          <td class="actions">
            <form class="inline" method="post">
              <input type="hidden" name="id" value="<?= e((string) $story['id']) ?>">
              <input type="hidden" name="status" value="approved">
              <button class="btn success" type="submit">Approve</button>
            </form>
            <form class="inline" method="post">
              <input type="hidden" name="id" value="<?= e((string) $story['id']) ?>">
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
