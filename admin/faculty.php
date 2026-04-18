<?php
declare(strict_types=1);

require_once __DIR__ . '/common.php';

require_admin_auth();

$editMember = null;
$rankOptions = ['Professor Doctor', 'Doctor', 'Professor', 'Teaching Assistant'];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $action = $_POST['action'] ?? '';

    if ($action === 'save') {
        $id = (int) ($_POST['id'] ?? 0);
        $name = clean_input($_POST['name'] ?? '', 150);
        $rank = clean_input($_POST['rank'] ?? '', 50);
        $department = clean_input($_POST['department'] ?? '', 150);
        $specialization = clean_input($_POST['specialization'] ?? '', 255);
        $linkedinUrl = clean_input($_POST['linkedin_url'] ?? '', 255);
        $careerPath = clean_input($_POST['career_path'] ?? '', 5000);
        $photoUrl = clean_input($_POST['photo_url'] ?? '', 255);
        $displayOrder = (int) ($_POST['display_order'] ?? 0);

        if ($name === '' || !in_array($rank, $rankOptions, true) || $department === '' || $specialization === '' || $careerPath === '' || $photoUrl === '') {
            redirect_with_message('faculty.php', 'error', 'Please complete all required faculty fields.');
        }

        $payload = [$name, $rank, $department, $specialization, $linkedinUrl, $careerPath, $photoUrl, $displayOrder];

        if ($id > 0) {
            db_execute(
                'UPDATE faculty_members
                 SET name=?, rank=?, department=?, specialization=?, linkedin_url=?, career_path=?, photo_url=?, display_order=?
                 WHERE id=?',
                [...$payload, $id]
            );
            redirect_with_message('faculty.php', 'success', 'Faculty member updated.');
        }

        db_execute(
            'INSERT INTO faculty_members (name, rank, department, specialization, linkedin_url, career_path, photo_url, display_order)
             VALUES (?, ?, ?, ?, ?, ?, ?, ?)',
            $payload
        );
        redirect_with_message('faculty.php', 'success', 'Faculty member created.');
    }

    if ($action === 'delete') {
        db_execute('DELETE FROM faculty_members WHERE id = ?', [(int) ($_POST['id'] ?? 0)]);
        redirect_with_message('faculty.php', 'success', 'Faculty member deleted.');
    }
}

if (isset($_GET['edit'])) {
    $editMember = db_fetch_one('SELECT * FROM faculty_members WHERE id = ?', [(int) $_GET['edit']]);
}

$members = db_fetch_all(
    'SELECT *
     FROM faculty_members
     ORDER BY FIELD(rank, "Professor Doctor", "Doctor", "Professor", "Teaching Assistant"), display_order ASC, id ASC'
);

admin_page_start('Faculty');
admin_flash();
?>
<div class="card">
  <h2><?= $editMember ? 'Edit Faculty Member' : 'Add Faculty Member' ?></h2>
  <form method="post">
    <input type="hidden" name="action" value="save">
    <input type="hidden" name="id" value="<?= e((string) ($editMember['id'] ?? 0)) ?>">
    <div class="form-grid">
      <div><label>Name</label><input name="name" required value="<?= e($editMember['name'] ?? '') ?>"></div>
      <div>
        <label>Rank</label>
        <select name="rank" required>
          <?php foreach ($rankOptions as $rank): ?>
            <option value="<?= e($rank) ?>" <?= ($editMember['rank'] ?? '') === $rank ? 'selected' : '' ?>><?= e($rank) ?></option>
          <?php endforeach; ?>
        </select>
      </div>
      <div><label>Department</label><input name="department" required value="<?= e($editMember['department'] ?? '') ?>"></div>
      <div><label>Specialization</label><input name="specialization" required value="<?= e($editMember['specialization'] ?? '') ?>"></div>
      <div><label>LinkedIn URL</label><input name="linkedin_url" value="<?= e($editMember['linkedin_url'] ?? '') ?>"></div>
      <div><label>Photo URL</label><input name="photo_url" required value="<?= e($editMember['photo_url'] ?? '') ?>"></div>
      <div><label>Display Order</label><input name="display_order" type="number" min="0" value="<?= e((string) ($editMember['display_order'] ?? 0)) ?>"></div>
      <div class="full">
        <label>Career Path</label>
        <textarea name="career_path" required><?= e($editMember['career_path'] ?? '') ?></textarea>
      </div>
    </div>
    <p><button class="btn" type="submit"><?= $editMember ? 'Update Member' : 'Create Member' ?></button></p>
  </form>
</div>

<div class="card">
  <h2>Faculty List</h2>
  <table>
    <thead><tr><th>Name</th><th>Rank</th><th>Department</th><th>Specialization</th><th>Actions</th></tr></thead>
    <tbody>
      <?php foreach ($members as $member): ?>
        <tr>
          <td><?= e($member['name']) ?><div class="small">Order <?= e((string) $member['display_order']) ?></div></td>
          <td><?= e($member['rank']) ?></td>
          <td><?= e($member['department']) ?></td>
          <td><?= e($member['specialization']) ?></td>
          <td class="actions">
            <a class="btn alt" href="faculty.php?edit=<?= e((string) $member['id']) ?>">Edit</a>
            <a class="btn alt" href="publications.php?faculty_id=<?= e((string) $member['id']) ?>">Publications</a>
            <form class="inline" method="post">
              <input type="hidden" name="action" value="delete">
              <input type="hidden" name="id" value="<?= e((string) $member['id']) ?>">
              <button class="btn danger" type="submit">Delete</button>
            </form>
          </td>
        </tr>
      <?php endforeach; ?>
    </tbody>
  </table>
</div>
<?php
admin_page_end();
