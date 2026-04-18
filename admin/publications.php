<?php
declare(strict_types=1);

require_once __DIR__ . '/common.php';

require_admin_auth();

$facultyId = (int) ($_GET['faculty_id'] ?? $_POST['faculty_id'] ?? 0);
$editPublication = null;
$facultyMembers = faculty_members();

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $action = $_POST['action'] ?? '';

    if ($action === 'save') {
        $id = (int) ($_POST['id'] ?? 0);
        $facultyId = (int) ($_POST['faculty_id'] ?? 0);
        $title = clean_input($_POST['title'] ?? '', 255);
        $journalName = clean_input($_POST['journal_name'] ?? '', 255);
        $pagesCount = (int) ($_POST['pages_count'] ?? 0);
        $level = clean_input($_POST['level'] ?? '', 100);
        $publishYear = (int) ($_POST['publish_year'] ?? 0);
        $fileUrl = clean_input($_POST['file_url'] ?? '', 255);

        if ($facultyId <= 0 || $title === '' || $journalName === '' || $pagesCount <= 0 || $level === '' || $publishYear <= 0 || $fileUrl === '') {
            redirect_with_message('publications.php?faculty_id=' . max(0, $facultyId), 'error', 'Please complete all publication fields.');
        }

        $payload = [$facultyId, $title, $journalName, $pagesCount, $level, $publishYear, $fileUrl];

        if ($id > 0) {
            db_execute(
                'UPDATE publications
                 SET faculty_id=?, title=?, journal_name=?, pages_count=?, level=?, publish_year=?, file_url=?
                 WHERE id=?',
                [...$payload, $id]
            );
            redirect_with_message('publications.php?faculty_id=' . $facultyId, 'success', 'Publication updated.');
        }

        db_execute(
            'INSERT INTO publications (faculty_id, title, journal_name, pages_count, level, publish_year, file_url)
             VALUES (?, ?, ?, ?, ?, ?, ?)',
            $payload
        );
        redirect_with_message('publications.php?faculty_id=' . $facultyId, 'success', 'Publication created.');
    }

    if ($action === 'delete') {
        $id = (int) ($_POST['id'] ?? 0);
        db_execute('DELETE FROM publications WHERE id = ?', [$id]);
        redirect_with_message('publications.php?faculty_id=' . max(0, $facultyId), 'success', 'Publication deleted.');
    }
}

if (isset($_GET['edit'])) {
    $editPublication = db_fetch_one('SELECT * FROM publications WHERE id = ?', [(int) $_GET['edit']]);
    if ($editPublication !== null) {
        $facultyId = (int) $editPublication['faculty_id'];
    }
}

$selectedFaculty = $facultyId > 0 ? faculty_member_details($facultyId) : null;
$publications = $facultyId > 0
    ? db_fetch_all('SELECT * FROM publications WHERE faculty_id = ? ORDER BY publish_year DESC, id DESC', [$facultyId])
    : db_fetch_all(
        'SELECT publications.*, faculty_members.name AS faculty_name
         FROM publications
         INNER JOIN faculty_members ON faculty_members.id = publications.faculty_id
         ORDER BY publish_year DESC, publications.id DESC'
    );

admin_page_start('Publications');
admin_flash();
?>
<div class="card">
  <h2><?= $editPublication ? 'Edit Publication' : 'Add Publication' ?></h2>
  <form method="post">
    <input type="hidden" name="action" value="save">
    <input type="hidden" name="id" value="<?= e((string) ($editPublication['id'] ?? 0)) ?>">
    <div class="form-grid">
      <div>
        <label>Faculty Member</label>
        <select name="faculty_id" required>
          <option value="">Choose faculty member</option>
          <?php foreach ($facultyMembers as $member): ?>
            <?php $selectedId = (int) ($editPublication['faculty_id'] ?? $facultyId); ?>
            <option value="<?= e((string) $member['id']) ?>" <?= $selectedId === (int) $member['id'] ? 'selected' : '' ?>>
              <?= e($member['name']) ?> - <?= e($member['rank']) ?>
            </option>
          <?php endforeach; ?>
        </select>
      </div>
      <div><label>Journal Name</label><input name="journal_name" required value="<?= e($editPublication['journal_name'] ?? '') ?>"></div>
      <div class="full"><label>Publication Title</label><input name="title" required value="<?= e($editPublication['title'] ?? '') ?>"></div>
      <div><label>Pages Count</label><input name="pages_count" type="number" min="1" required value="<?= e((string) ($editPublication['pages_count'] ?? 1)) ?>"></div>
      <div><label>Level</label><input name="level" required value="<?= e($editPublication['level'] ?? '') ?>"></div>
      <div><label>Publish Year</label><input name="publish_year" type="number" min="1900" max="2100" required value="<?= e((string) ($editPublication['publish_year'] ?? date('Y'))) ?>"></div>
      <div><label>File URL</label><input name="file_url" required value="<?= e($editPublication['file_url'] ?? '') ?>"></div>
    </div>
    <p><button class="btn" type="submit"><?= $editPublication ? 'Update Publication' : 'Create Publication' ?></button></p>
  </form>
</div>

<div class="card">
  <h2>Publication List</h2>
  <?php if ($selectedFaculty): ?>
    <p class="small">Showing publications for <?= e($selectedFaculty['name']) ?>.</p>
  <?php endif; ?>
  <table>
    <thead><tr><th>Title</th><th>Faculty</th><th>Journal</th><th>Year</th><th>Actions</th></tr></thead>
    <tbody>
      <?php foreach ($publications as $publication): ?>
        <tr>
          <td><?= e($publication['title']) ?><div class="small"><?= e((string) $publication['pages_count']) ?> pages | <?= e($publication['level']) ?></div></td>
          <td><?= e($publication['faculty_name'] ?? ($selectedFaculty['name'] ?? '')) ?></td>
          <td><?= e($publication['journal_name']) ?></td>
          <td><?= e((string) $publication['publish_year']) ?></td>
          <td class="actions">
            <a class="btn alt" href="publications.php?edit=<?= e((string) $publication['id']) ?>">Edit</a>
            <form class="inline" method="post">
              <input type="hidden" name="action" value="delete">
              <input type="hidden" name="id" value="<?= e((string) $publication['id']) ?>">
              <input type="hidden" name="faculty_id" value="<?= e((string) ($publication['faculty_id'] ?? $facultyId)) ?>">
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
