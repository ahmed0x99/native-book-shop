<?php
declare(strict_types=1);

require_once __DIR__ . '/common.php';

require_admin_auth();

$projectId = (int) ($_GET['project_id'] ?? $_POST['project_id'] ?? 0);
$editImage = null;
$project = $projectId > 0 ? project_details($projectId) : null;
$projects = db_fetch_all('SELECT id, title, batch_year FROM graduation_projects ORDER BY batch_year DESC, id DESC');

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $action = $_POST['action'] ?? '';

    if ($action === 'save') {
        $id = (int) ($_POST['id'] ?? 0);
        $projectId = (int) ($_POST['project_id'] ?? 0);
        $imageUrl = clean_input($_POST['image_url'] ?? '', 255);

        if ($projectId <= 0 || $imageUrl === '') {
            redirect_with_message('project_images.php?project_id=' . max(0, $projectId), 'error', 'Project and image URL are required.');
        }

        if ($id > 0) {
            db_execute('UPDATE project_images SET project_id=?, image_url=? WHERE id=?', [$projectId, $imageUrl, $id]);
            redirect_with_message('project_images.php?project_id=' . $projectId, 'success', 'Project image updated.');
        }

        db_execute('INSERT INTO project_images (project_id, image_url) VALUES (?, ?)', [$projectId, $imageUrl]);
        redirect_with_message('project_images.php?project_id=' . $projectId, 'success', 'Project image created.');
    }

    if ($action === 'delete') {
        db_execute('DELETE FROM project_images WHERE id = ?', [(int) ($_POST['id'] ?? 0)]);
        redirect_with_message('project_images.php?project_id=' . max(0, $projectId), 'success', 'Project image deleted.');
    }
}

if (isset($_GET['edit'])) {
    $editImage = db_fetch_one('SELECT * FROM project_images WHERE id = ?', [(int) $_GET['edit']]);
    if ($editImage !== null) {
        $projectId = (int) $editImage['project_id'];
        $project = project_details($projectId);
    }
}

$images = $projectId > 0
    ? db_fetch_all('SELECT * FROM project_images WHERE project_id = ? ORDER BY id ASC', [$projectId])
    : db_fetch_all(
        'SELECT project_images.*, graduation_projects.title AS project_title
         FROM project_images
         INNER JOIN graduation_projects ON graduation_projects.id = project_images.project_id
         ORDER BY project_images.id DESC'
    );

admin_page_start('Project Images');
admin_flash();
?>
<div class="card">
  <h2><?= $editImage ? 'Edit Project Image' : 'Add Project Image' ?></h2>
  <form method="post">
    <input type="hidden" name="action" value="save">
    <input type="hidden" name="id" value="<?= e((string) ($editImage['id'] ?? 0)) ?>">
    <div class="form-grid">
      <div>
        <label>Project</label>
        <select name="project_id" required>
          <option value="">Choose project</option>
          <?php foreach ($projects as $item): ?>
            <?php $selectedId = (int) ($editImage['project_id'] ?? $projectId); ?>
            <option value="<?= e((string) $item['id']) ?>" <?= $selectedId === (int) $item['id'] ? 'selected' : '' ?>>
              <?= e($item['title']) ?> (<?= e((string) $item['batch_year']) ?>)
            </option>
          <?php endforeach; ?>
        </select>
      </div>
      <div><label>Image URL</label><input name="image_url" required value="<?= e($editImage['image_url'] ?? '') ?>"></div>
    </div>
    <p><button class="btn" type="submit"><?= $editImage ? 'Update Image' : 'Create Image' ?></button></p>
  </form>
</div>

<div class="card">
  <h2>Project Image List</h2>
  <?php if ($project): ?>
    <p class="small">Showing gallery images for <?= e($project['title']) ?>.</p>
  <?php endif; ?>
  <table>
    <thead><tr><th>Preview</th><th>Project</th><th>Image URL</th><th>Actions</th></tr></thead>
    <tbody>
      <?php foreach ($images as $image): ?>
        <tr>
          <td><img src="<?= e($image['image_url']) ?>" alt="Project image" style="width:96px;height:64px;object-fit:cover;border-radius:10px"></td>
          <td><?= e($image['project_title'] ?? ($project['title'] ?? '')) ?></td>
          <td><?= e($image['image_url']) ?></td>
          <td class="actions">
            <a class="btn alt" href="project_images.php?edit=<?= e((string) $image['id']) ?>">Edit</a>
            <form class="inline" method="post">
              <input type="hidden" name="action" value="delete">
              <input type="hidden" name="id" value="<?= e((string) $image['id']) ?>">
              <input type="hidden" name="project_id" value="<?= e((string) ($image['project_id'] ?? $projectId)) ?>">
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
