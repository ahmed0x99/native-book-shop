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
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title><?= e($member['name']) ?></title>
  <link href="https://fonts.googleapis.com/css2?family=Fraunces:wght@600;700&family=Manrope:wght@400;500;700&display=swap" rel="stylesheet">
  <style>
    :root{--bg:#f7f2ea;--ink:#1f2933;--muted:#64707a;--brand:#7a3b1d;--line:#e7d8ca;--card:#fffdf9}
    *{box-sizing:border-box} body{margin:0;background:var(--bg);font-family:'Manrope',sans-serif;color:var(--ink)}
    .wrap{max-width:980px;margin:0 auto;padding:32px 20px 56px}
    .back{display:inline-flex;margin-bottom:20px;padding:10px 14px;border-radius:999px;border:1px solid var(--line);background:#fff;color:var(--ink);text-decoration:none}
    .profile{background:var(--card);border:1px solid var(--line);border-radius:28px;padding:28px;box-shadow:0 22px 44px rgba(122,59,29,.08)}
    .header{display:grid;grid-template-columns:140px 1fr;gap:24px;align-items:start}
    img{width:140px;height:140px;border-radius:28px;object-fit:cover}
    h1,h2{font-family:'Fraunces',serif} h1{margin:0 0 8px}
    .rank{display:inline-flex;padding:7px 12px;border-radius:999px;background:#f2e2d7;color:var(--brand);font-weight:700}
    .meta{color:var(--muted);margin-top:10px;display:grid;gap:6px}
    .section{margin-top:28px}
    .section p{line-height:1.8;color:#33414c}
    .actions{display:flex;gap:10px;flex-wrap:wrap;margin-top:18px}
    .btn{display:inline-flex;padding:11px 14px;border-radius:14px;text-decoration:none;font-weight:700}
    .btn.primary{background:var(--brand);color:#fff}
    .btn.secondary{border:1px solid var(--line);background:#fff;color:var(--ink)}
    @media(max-width:700px){.header{grid-template-columns:1fr}}
  </style>
</head>
<body>
  <div class="wrap">
    <a class="back" href="Faculty%20Members.php">Back to Faculty</a>
    <article class="profile">
      <div class="header">
        <img src="<?= e($member['photo_url']) ?>" alt="<?= e($member['name']) ?>">
        <div>
          <span class="rank"><?= e($member['rank']) ?></span>
          <h1><?= e($member['name']) ?></h1>
          <div class="meta">
            <div><?= e($member['department']) ?></div>
            <div>Specialization: <?= e($member['specialization']) ?></div>
          </div>
          <div class="actions">
            <a class="btn primary" href="faculty_publications.php?id=<?= e((string) $member['id']) ?>">View Publications</a>
            <?php if ($member['linkedin_url'] !== ''): ?>
              <a class="btn secondary" href="<?= e($member['linkedin_url']) ?>" target="_blank" rel="noopener">LinkedIn</a>
            <?php endif; ?>
          </div>
        </div>
      </div>

      <section class="section">
        <h2>Career Path</h2>
        <p><?= nl2br(e($member['career_path'])) ?></p>
      </section>
    </article>
  </div>
  <?php render_botpress_webchat(); ?>
</body>
</html>
