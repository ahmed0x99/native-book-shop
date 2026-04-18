<?php
declare(strict_types=1);

require_once __DIR__ . '/includes/helpers.php';
require_once __DIR__ . '/includes/botpress.php';

$memberId = (int) ($_GET['id'] ?? 0);
$member = $memberId > 0 ? faculty_member_details($memberId) : null;

if ($member === null) {
    http_response_code(404);
    echo 'Faculty member not found.';
    exit;
}

$publications = faculty_publications($memberId);
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title><?= e($member['name']) ?> Publications</title>
  <link href="https://fonts.googleapis.com/css2?family=Fraunces:wght@600;700&family=Manrope:wght@400;500;700&display=swap" rel="stylesheet">
  <style>
    :root{--bg:#f7f2ea;--ink:#1f2933;--muted:#64707a;--brand:#7a3b1d;--line:#e7d8ca;--card:#fffdf9}
    *{box-sizing:border-box} body{margin:0;background:var(--bg);font-family:'Manrope',sans-serif;color:var(--ink)}
    .wrap{max-width:1000px;margin:0 auto;padding:32px 20px 56px}
    .back{display:inline-flex;margin-bottom:20px;padding:10px 14px;border-radius:999px;border:1px solid var(--line);background:#fff;color:var(--ink);text-decoration:none}
    .head,.publication{background:var(--card);border:1px solid var(--line);border-radius:24px;box-shadow:0 22px 44px rgba(122,59,29,.08)}
    .head{padding:24px;margin-bottom:18px}
    .publication{padding:20px;margin-bottom:14px}
    h1,h2,h3{font-family:'Fraunces',serif} h1{margin:0 0 8px}
    .meta{color:var(--muted)}
    .meta-line{display:flex;gap:14px;flex-wrap:wrap;margin:10px 0;color:var(--muted)}
    .btn{display:inline-flex;margin-top:10px;padding:10px 14px;border-radius:12px;background:var(--brand);color:#fff;text-decoration:none;font-weight:700}
  </style>
</head>
<body>
  <div class="wrap">
    <a class="back" href="faculty_profile.php?id=<?= e((string) $member['id']) ?>">Back to Profile</a>
    <section class="head">
      <h1><?= e($member['name']) ?></h1>
      <p class="meta"><?= e($member['rank']) ?> in <?= e($member['department']) ?></p>
    </section>

    <?php if ($publications === []): ?>
      <section class="publication">
        <h3>No publications found.</h3>
        <p class="meta">This faculty profile does not have any publications listed yet.</p>
      </section>
    <?php endif; ?>

    <?php foreach ($publications as $publication): ?>
      <article class="publication">
        <h3><?= e($publication['title']) ?></h3>
        <div class="meta-line">
          <span><?= e($publication['journal_name']) ?></span>
          <span><?= e((string) $publication['publish_year']) ?></span>
          <span><?= e((string) $publication['pages_count']) ?> pages</span>
          <span><?= e($publication['level']) ?></span>
        </div>
        <a class="btn" href="<?= e($publication['file_url']) ?>" target="_blank" rel="noopener">Open File</a>
      </article>
    <?php endforeach; ?>
  </div>
  <?php render_botpress_webchat(); ?>
</body>
</html>
