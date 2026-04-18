<?php
declare(strict_types=1);

require_once __DIR__ . '/common.php';

require_admin_auth();

$editProject = null;
$selectedBatch = isset($_GET['batch_year']) ? (int) $_GET['batch_year'] : 0;
$facultyMembers = faculty_members();

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $action = $_POST['action'] ?? '';

    if ($action === 'save') {
        $id = (int) ($_POST['id'] ?? 0);
        $title = clean_input($_POST['title'] ?? '', 255);
        $category = clean_input($_POST['category'] ?? '', 150);
        $batchYear = (int) ($_POST['batch_year'] ?? 0);
        $supervisorId = (int) ($_POST['supervisor_id'] ?? 0);
        $summary = clean_input($_POST['summary'] ?? '', 800);
        $body = clean_input($_POST['body'] ?? '', 8000);
        $imageUrl = clean_input($_POST['image_url'] ?? '', 255);
        $projectUrl = clean_input($_POST['project_url'] ?? '', 255);
        $reportFileUrl = clean_input($_POST['report_file_url'] ?? '', 255);
        $isDistinguished = isset($_POST['is_distinguished']) ? 1 : 0;
        $teamMembersInput = preg_split('/\r\n|\r|\n/', trim((string) ($_POST['team_members'] ?? ''))) ?: [];
        $teamMembers = array_values(array_filter(array_map(
            static fn (string $member): string => clean_input($member, 150),
            $teamMembersInput
        )));

        if ($title === '' || $category === '' || $batchYear <= 0 || $summary === '' || $body === '' || $imageUrl === '') {
            redirect_with_message('projects.php', 'error', 'Please complete all required project fields.');
        }

        $supervisorValue = $supervisorId > 0 ? $supervisorId : 0;
        $payload = [$title, $category, $batchYear, $supervisorValue, $summary, $body, $imageUrl, $projectUrl, $reportFileUrl, $isDistinguished];

        if ($id > 0) {
            db_execute(
                'UPDATE graduation_projects
                 SET title=?, category=?, batch_year=?, supervisor_id=NULLIF(?, 0), summary=?, body=?, image_url=?, project_url=NULLIF(?, ""), report_file_url=NULLIF(?, ""), is_distinguished=?
                 WHERE id=?',
                [...$payload, $id]
            );
            db_execute('DELETE FROM project_team_members WHERE project_id = ?', [$id]);
            foreach ($teamMembers as $memberName) {
                db_execute('INSERT INTO project_team_members (project_id, member_name) VALUES (?, ?)', [$id, $memberName]);
            }
            redirect_with_message('projects.php', 'success', 'Project updated.');
        }

        db_execute(
            'INSERT INTO graduation_projects (title, category, batch_year, supervisor_id, summary, body, image_url, project_url, report_file_url, is_distinguished)
             VALUES (?, ?, ?, NULLIF(?, 0), ?, ?, ?, NULLIF(?, ""), NULLIF(?, ""), ?)',
            $payload
        );
        $projectId = (int) db()->insert_id;
        foreach ($teamMembers as $memberName) {
            db_execute('INSERT INTO project_team_members (project_id, member_name) VALUES (?, ?)', [$projectId, $memberName]);
        }
        redirect_with_message('projects.php', 'success', 'Project created.');
    }

    if ($action === 'delete') {
        db_execute('DELETE FROM graduation_projects WHERE id = ?', [(int) ($_POST['id'] ?? 0)]);
        redirect_with_message('projects.php', 'success', 'Project deleted.');
    }
}

if (isset($_GET['edit'])) {
    $editProject = db_fetch_one('SELECT * FROM graduation_projects WHERE id = ?', [(int) $_GET['edit']]);
}

$editTeamMembers = [];
if ($editProject !== null) {
    $editTeamMembers = array_column(project_team_members((int) $editProject['id']), 'member_name');
}

$batches = db_fetch_all('SELECT DISTINCT batch_year FROM graduation_projects ORDER BY batch_year DESC');
$sql = 'SELECT graduation_projects.*, faculty_members.name AS supervisor_name
        FROM graduation_projects
        LEFT JOIN faculty_members ON faculty_members.id = graduation_projects.supervisor_id';
$params = [];
if ($selectedBatch > 0) {
    $sql .= ' WHERE batch_year = ?';
    $params[] = $selectedBatch;
}
$sql .= ' ORDER BY batch_year DESC, is_distinguished DESC, id DESC';
$projects = db_fetch_all($sql, $params);

admin_page_start('Projects');
admin_flash();
?>
<div class="card">
  <h2><?= $editProject ? 'Edit Graduation Project' : 'Add Graduation Project' ?></h2>
  <form method="post">
    <input type="hidden" name="action" value="save">
    <input type="hidden" name="id" value="<?= e((string) ($editProject['id'] ?? 0)) ?>">
    <div class="form-grid">
      <div><label>Title</label><input name="title" required value="<?= e($editProject['title'] ?? '') ?>"></div>
      <div><label>Category</label><input name="category" required value="<?= e($editProject['category'] ?? '') ?>"></div>
      <div><label>Batch Year</label><input name="batch_year" type="number" min="2000" max="2100" required value="<?= e((string) ($editProject['batch_year'] ?? date('Y'))) ?>"></div>
      <div>
        <label>Supervisor</label>
        <select name="supervisor_id">
          <option value="">Choose supervisor</option>
          <?php foreach ($facultyMembers as $member): ?>
            <option value="<?= e((string) $member['id']) ?>" <?= (int) ($editProject['supervisor_id'] ?? 0) === (int) $member['id'] ? 'selected' : '' ?>>
              <?= e($member['name']) ?> - <?= e($member['rank']) ?>
            </option>
          <?php endforeach; ?>
        </select>
      </div>
      <div class="full"><label>Main Image URL</label><input name="image_url" required value="<?= e($editProject['image_url'] ?? '') ?>"></div>
      <div class="full"><label>Summary</label><textarea name="summary" required><?= e($editProject['summary'] ?? '') ?></textarea></div>
      <div class="full"><label>Project Body</label><textarea name="body" required><?= e($editProject['body'] ?? '') ?></textarea></div>
      <div><label>Project URL</label><input name="project_url" value="<?= e($editProject['project_url'] ?? '') ?>"></div>
      <div><label>Report File URL</label><input name="report_file_url" value="<?= e($editProject['report_file_url'] ?? '') ?>"></div>
      <div class="full">
        <label>Team Members</label>
        <textarea name="team_members" placeholder="One member name per line"><?= e(implode("\n", $editTeamMembers)) ?></textarea>
        <div class="inline-note">Add one team member name per line.</div>
      </div>
      <div><label><input type="checkbox" name="is_distinguished" value="1" <?= !empty($editProject['is_distinguished']) ? 'checked' : '' ?>> Distinguished Project</label></div>
    </div>
    <p><button class="btn" type="submit"><?= $editProject ? 'Update Project' : 'Create Project' ?></button></p>
  </form>
</div>

<div class="card">
  <h2>Project List</h2>
  <div class="actions" style="margin-bottom:16px">
    <a class="btn alt" href="projects.php">All Batches</a>
    <?php foreach ($batches as $batch): ?>
      <a class="btn alt" href="projects.php?batch_year=<?= e((string) $batch['batch_year']) ?>"><?= e((string) $batch['batch_year']) ?></a>
    <?php endforeach; ?>
  </div>
  <table>
    <thead><tr><th>Title</th><th>Batch</th><th>Supervisor</th><th>Distinguished</th><th>Actions</th></tr></thead>
    <tbody>
      <?php foreach ($projects as $project): ?>
        <tr>
          <td><?= e($project['title']) ?><div class="small"><?= e($project['summary']) ?></div></td>
          <td><?= e((string) $project['batch_year']) ?></td>
          <td><?= e($project['supervisor_name'] ?? 'Not assigned') ?></td>
          <td><?= (int) $project['is_distinguished'] === 1 ? 'Yes' : 'No' ?></td>
          <td class="actions">
            <a class="btn alt" href="projects.php?edit=<?= e((string) $project['id']) ?>">Edit</a>
            <a class="btn alt" href="project_images.php?project_id=<?= e((string) $project['id']) ?>">Images</a>
            <a class="btn alt" href="../project_details.php?id=<?= e((string) $project['id']) ?>" target="_blank" rel="noopener">View</a>
            <form class="inline" method="post">
              <input type="hidden" name="action" value="delete">
              <input type="hidden" name="id" value="<?= e((string) $project['id']) ?>">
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
