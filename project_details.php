<?php
declare(strict_types=1);

require_once __DIR__ . '/includes/helpers.php';
require_once __DIR__ . '/includes/botpress.php';

$projectId = (int) ($_GET['id'] ?? 0);
$project = $projectId > 0 ? project_details($projectId) : null;

if ($project === null) {
    http_response_code(404);
    echo 'Project not found.';
    exit;
}

$gallery = project_images($projectId);
if ($gallery === []) {
    $gallery = [['image_url' => project_primary_image($project)]];
}
$team = project_team_members($projectId);
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title><?= e($project['title']) ?></title>
  <link href="https://fonts.googleapis.com/css2?family=Outfit:wght@400;500;600;700;800&family=Space+Grotesk:wght@500;700&display=swap" rel="stylesheet">
  <style>
    :root{--bg:#09111a;--panel:#0f1d2b;--line:rgba(255,255,255,.1);--text:#eef6ff;--muted:#94aac0;--brand:#f0642b;--brand2:#ff9c46}
    *{box-sizing:border-box} body{margin:0;font-family:'Outfit',sans-serif;background:linear-gradient(180deg,#09111a 0%,#0d1723 100%);color:var(--text)}
    .wrap{max-width:1180px;margin:0 auto;padding:28px 20px 56px}
    .back{display:inline-flex;margin-bottom:18px;padding:12px 16px;border-radius:16px;border:1px solid var(--line);background:rgba(255,255,255,.03);color:var(--text);text-decoration:none}
    .hero,.panel{background:linear-gradient(180deg, rgba(255,255,255,.05), rgba(255,255,255,.025));border:1px solid var(--line);border-radius:28px;box-shadow:0 24px 50px rgba(0,0,0,.25)}
    .hero{overflow:hidden}
    .hero img{width:100%;height:360px;object-fit:cover;display:block}
    .hero-body{padding:24px}
    h1,h2,h3{font-family:'Space Grotesk',sans-serif} h1{margin:0 0 10px;font-size:clamp(2rem,4vw,3.6rem)}
    .meta{display:flex;gap:14px;flex-wrap:wrap;color:#ffbf9e;margin-bottom:14px}
    .copy{color:var(--muted);line-height:1.8}
    .actions{display:flex;gap:10px;flex-wrap:wrap;margin-top:18px}
    .btn{display:inline-flex;padding:11px 15px;border-radius:14px;text-decoration:none;font-weight:700}
    .btn.primary{background:linear-gradient(135deg,var(--brand),var(--brand2));color:#fff}
    .btn.secondary{background:rgba(255,255,255,.06);color:var(--text);border:1px solid var(--line)}
    .grid{display:grid;grid-template-columns:1.1fr .9fr;gap:18px;margin-top:18px}
    .panel{padding:22px}
    .gallery{display:grid;grid-template-columns:repeat(auto-fit,minmax(220px,1fr));gap:14px}
    .gallery img{width:100%;height:180px;object-fit:cover;border-radius:18px}
    .team{display:grid;gap:10px}
    .team div{padding:12px 14px;border-radius:14px;background:rgba(255,255,255,.04);border:1px solid var(--line)}
    @media(max-width:860px){.grid{grid-template-columns:1fr}}
  </style>
</head>
<body>
  <div class="wrap">
    <a class="back" href="projects.php">Back to Projects</a>

    <section class="hero">
      <img src="<?= e(project_primary_image($project)) ?>" alt="<?= e($project['title']) ?>">
      <div class="hero-body">
        <div class="meta">
          <span><?= e($project['category']) ?></span>
          <span>Batch <?= e((string) $project['batch_year']) ?></span>
          <span><?= (int) $project['is_distinguished'] === 1 ? 'Distinguished Project' : 'Graduation Project' ?></span>
        </div>
        <h1><?= e($project['title']) ?></h1>
        <p class="copy"><?= e($project['summary']) ?></p>
        <div class="actions">
          <?php if (!empty($project['project_url'])): ?>
            <a class="btn primary" href="<?= e($project['project_url']) ?>" target="_blank" rel="noopener">Open Project URL</a>
          <?php endif; ?>
          <?php if (!empty($project['report_file_url'])): ?>
            <a class="btn secondary" href="<?= e($project['report_file_url']) ?>" target="_blank" rel="noopener">Open Report</a>
          <?php endif; ?>
          <?php if (!empty($project['supervisor_id'])): ?>
            <a class="btn secondary" href="faculty_profile.php?id=<?= e((string) $project['supervisor_id']) ?>">Supervisor Profile</a>
          <?php endif; ?>
        </div>
      </div>
    </section>

    <div class="grid">
      <section class="panel">
        <h2>Project Overview</h2>
        <p class="copy"><?= nl2br(e($project['body'])) ?></p>
      </section>

      <aside class="panel">
        <h2>Project Facts</h2>
        <div class="team">
          <div>Supervisor: <?= e($project['supervisor_name'] ?: 'Not assigned') ?></div>
          <div>Category: <?= e($project['category']) ?></div>
          <div>Batch Year: <?= e((string) $project['batch_year']) ?></div>
          <div>Report Available: <?= !empty($project['report_file_url']) ? 'Yes' : 'No' ?></div>
        </div>

        <h2 style="margin-top:22px">Team Members</h2>
        <div class="team">
          <?php if ($team === []): ?>
            <div>No team members listed.</div>
          <?php endif; ?>
          <?php foreach ($team as $member): ?>
            <div><?= e($member['member_name']) ?></div>
          <?php endforeach; ?>
        </div>
      </aside>
    </div>

    <section class="panel" style="margin-top:18px">
      <h2>Project Gallery</h2>
      <div class="gallery" style="margin-top:16px">
        <?php foreach ($gallery as $image): ?>
          <img src="<?= e($image['image_url']) ?>" alt="<?= e($project['title']) ?>">
        <?php endforeach; ?>
      </div>
    </section>
  </div>
  <?php render_botpress_webchat(); ?>
</body>
</html>
