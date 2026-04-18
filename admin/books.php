<?php
declare(strict_types=1);

// Load shared admin helpers and layout functions.
require_once __DIR__ . '/common.php';

// Block access when the admin is not logged in.
require_admin_auth();

// Keep the book being edited here when edit mode is active.
$editBook = null;
$authors = db_fetch_all('SELECT id, author_name FROM authors ORDER BY author_name ASC, id ASC');
$subjects = db_fetch_all('SELECT id, subject_name FROM subjects ORDER BY subject_name ASC, id ASC');
$formats = db_fetch_all('SELECT id, format_name, material_type FROM formats ORDER BY format_name ASC, id ASC');

// Handle form actions submitted from this page.
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $action = $_POST['action'] ?? '';

    // Save handles both create and update.
    if ($action === 'save') {
        // Read and clean all submitted book fields.
        $id = (int) ($_POST['id'] ?? 0);
        $title = clean_input($_POST['title'] ?? '', 255);
        $authorId = (int) ($_POST['author_id'] ?? 0);
        $authorFree = clean_input($_POST['author_free'] ?? '', 255);
        $subjectId = (int) ($_POST['subject_id'] ?? 0);
        $formatId = (int) ($_POST['format_id'] ?? 0);
        $year = (int) ($_POST['year'] ?? 0);
        $description = clean_input($_POST['description'] ?? '', 3000);
        $shelfNumber = clean_input($_POST['shelf_number'] ?? '', 100);
        $callNumber = clean_input($_POST['call_number'] ?? '', 100);
        $imageUrl = clean_input($_POST['image_url'] ?? '', 255);

        // Stop when a required field is missing.
        if ($title === '' || ($authorId <= 0 && $authorFree === '') || $subjectId <= 0 || $formatId <= 0 || $description === '' || $year <= 0 || $shelfNumber === '' || $callNumber === '' || $imageUrl === '') {
            redirect_with_message('books.php', 'error', 'All book fields are required.');
        }

        $payload = [$title, $authorId > 0 ? $authorId : null, $authorId > 0 ? null : $authorFree, $subjectId, $formatId, $year, $description, $shelfNumber, $callNumber, $imageUrl];

        // Update the existing book when an id is present.
        if ($id > 0) {
            db_execute(
                'UPDATE books
                 SET title=?, author_id=?, author_free=?, subject_id=?, format_id=?, year=?, description=?, shelf_number=?, call_number=?, image_url=?
                 WHERE id=?',
                [...$payload, $id]
            );
            redirect_with_message('books.php', 'success', 'Book updated successfully.');
        }

        // Insert a new book when there is no id yet.
        db_execute(
            'INSERT INTO books (title, author_id, author_free, subject_id, format_id, year, description, shelf_number, call_number, image_url)
             VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?)',
            $payload
        );
        redirect_with_message('books.php', 'success', 'Book created successfully.');
    }

    // Delete removes one book by id.
    if ($action === 'delete') {
        db_execute('DELETE FROM books WHERE id = ?', [(int) ($_POST['id'] ?? 0)]);
        redirect_with_message('books.php', 'success', 'Book deleted successfully.');
    }
}

// Load one book when the page is opened in edit mode.
if (isset($_GET['edit'])) {
    $editBook = db_fetch_one(books_select_sql() . ' WHERE books.id = ?', [(int) $_GET['edit']]);
}

// Load the full books list for the table below.
$books = db_fetch_all(books_select_sql() . ' ORDER BY books.added_at DESC, books.id DESC');

// Start the admin page layout.
admin_page_start('Books');

// Show any flash message from a redirect.
admin_flash();
?>
<div class="card">
  <h2><?= $editBook ? 'Edit Book' : 'Add Book' ?></h2>
  <form method="post">
    <input type="hidden" name="action" value="save">
    <input type="hidden" name="id" value="<?= e((string) ($editBook['id'] ?? '0')) ?>">
    <div class="form-grid">
      <div><label>Title</label><input name="title" required value="<?= e($editBook['title'] ?? '') ?>"></div>
      <div>
        <label>Author</label>
        <select name="author_id">
          <option value="">Choose existing author</option>
          <?php foreach ($authors as $author): ?>
            <option value="<?= e((string) $author['id']) ?>" <?= (int) ($editBook['author_id'] ?? 0) === (int) $author['id'] ? 'selected' : '' ?>>
              <?= e($author['author_name']) ?>
            </option>
          <?php endforeach; ?>
        </select>
      </div>
      <div><label>Custom Author</label><input name="author_free" value="<?= e($editBook['author_free'] ?? '') ?>" placeholder="Use when the author is not in the list"></div>
      <div>
        <label>Subject</label>
        <select name="subject_id" required>
          <option value="">Choose subject</option>
          <?php foreach ($subjects as $subject): ?>
            <option value="<?= e((string) $subject['id']) ?>" <?= (int) ($editBook['subject_id'] ?? 0) === (int) $subject['id'] ? 'selected' : '' ?>>
              <?= e($subject['subject_name']) ?>
            </option>
          <?php endforeach; ?>
        </select>
      </div>
      <div>
        <label>Format</label>
        <select name="format_id" required>
          <option value="">Choose format</option>
          <?php foreach ($formats as $format): ?>
            <option value="<?= e((string) $format['id']) ?>" <?= (int) ($editBook['format_id'] ?? 0) === (int) $format['id'] ? 'selected' : '' ?>>
              <?= e($format['format_name']) ?> (<?= e($format['material_type']) ?>)
            </option>
          <?php endforeach; ?>
        </select>
      </div>
      <div><label>Year</label><input name="year" type="number" min="1900" max="2100" required value="<?= e((string) ($editBook['year'] ?? date('Y'))) ?>"></div>
      <div><label>Shelf Number</label><input name="shelf_number" required value="<?= e($editBook['shelf_number'] ?? '') ?>"></div>
      <div><label>Call Number</label><input name="call_number" required value="<?= e($editBook['call_number'] ?? '') ?>"></div>
      <div class="full"><label>Cover Image URL</label><input name="image_url" required value="<?= e($editBook['image_url'] ?? '') ?>"></div>
      <div class="full"><label>Description</label><textarea name="description" required><?= e($editBook['description'] ?? '') ?></textarea></div>
    </div>
    <p><button class="btn" type="submit"><?= $editBook ? 'Update Book' : 'Create Book' ?></button></p>
  </form>
</div>

<div class="card">
  <h2>Books Catalog</h2>
  <table>
    <thead><tr><th>Title</th><th>Type</th><th>Location</th><th>Year</th><th>Actions</th></tr></thead>
    <tbody>
      <?php foreach ($books as $book): ?>
        <tr>
          <td><?= e($book['title']) ?><div class="small"><?= e($book['subject']) ?> by <?= e($book['author']) ?></div></td>
          <td><?= e($book['material_type']) ?></td>
          <td><?= e($book['shelf_number']) ?><div class="small"><?= e($book['call_number']) ?></div></td>
          <td><?= e((string) $book['year']) ?></td>
          <td class="actions">
            <a class="btn alt" href="books.php?edit=<?= e((string) $book['id']) ?>">Edit</a>
            <form class="inline" method="post">
              <input type="hidden" name="action" value="delete">
              <input type="hidden" name="id" value="<?= e((string) $book['id']) ?>">
              <button class="btn danger" type="submit">Delete</button>
            </form>
          </td>
        </tr>
      <?php endforeach; ?>
    </tbody>
  </table>
</div>
<?php
// Finish the admin page layout.
admin_page_end();
