<?php
declare(strict_types=1);

require_once __DIR__ . '/includes/helpers.php';
require_once __DIR__ . '/includes/botpress.php';

$batches = project_batches();
$stories = approved_success_stories(6);
$distinguished = distinguished_projects(6);
$batchCount = count($batches);
$storyCount = count($stories);
$distinguishedCount = count($distinguished);
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>Graduation Projects</title>
  <link href="https://fonts.googleapis.com/css2?family=Outfit:wght@400;500;600;700;800&family=Space+Grotesk:wght@500;700&display=swap" rel="stylesheet">
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
  <style>
    :root{--bg:#09111a;--panel:#0f1d2b;--panel2:#13263a;--line:rgba(255,255,255,.1);--text:#eef6ff;--muted:#94aac0;--brand:#f0642b;--brand2:#ff9c46}
    *{box-sizing:border-box} body{margin:0;font-family:'Outfit',sans-serif;color:var(--text);background:radial-gradient(circle at top right, rgba(240,100,43,.18), transparent 26%),linear-gradient(180deg,#09111a 0%,#0d1723 100%)}
    .container{max-width:1320px;margin:0 auto;padding:28px 20px 60px}
    .topbar{display:flex;justify-content:space-between;gap:16px;flex-wrap:wrap;align-items:flex-end;margin-bottom:28px}
    h1,h2,h3{font-family:'Space Grotesk',sans-serif} h1{font-size:clamp(2.2rem,4vw,4.1rem);margin:0}
    .hero p{margin:10px 0 0;color:var(--muted);max-width:820px}
    .back-btn{display:inline-flex;padding:12px 16px;border-radius:16px;border:1px solid var(--line);background:rgba(255,255,255,.03);color:var(--text);text-decoration:none}
    .section{margin-top:36px}
    .section-title{margin:0 0 8px;font-size:1.8rem}
    .section-sub{margin:0 0 18px;color:var(--muted)}
    .batches,.projects-grid,.stories-grid{display:grid;gap:18px}
    .batches{grid-template-columns:repeat(auto-fit,minmax(250px,1fr))}
    .projects-grid,.stories-grid{grid-template-columns:repeat(auto-fit,minmax(290px,1fr))}
    .panel,.card{background:linear-gradient(180deg, rgba(255,255,255,.05), rgba(255,255,255,.025));border:1px solid var(--line);border-radius:24px;box-shadow:0 24px 50px rgba(0,0,0,.25)}
    .card{padding:24px}
    .pill{display:inline-flex;padding:8px 12px;border-radius:999px;background:rgba(240,100,43,.14);color:#ffd2c0;font-weight:700}
    .count{color:#ffbb91;font-weight:700}
    .toolbar{display:flex;gap:12px;flex-wrap:wrap;margin-bottom:16px}
    .search-wrap{display:flex;align-items:center;gap:10px;background:rgba(255,255,255,.04);border:1px solid var(--line);border-radius:16px;padding:10px 14px;min-width:min(320px,100%)}
    .search-wrap input{width:100%;background:transparent;border:none;outline:none;color:var(--text)}
    .tool-btn{border:none;background:linear-gradient(135deg,var(--brand),var(--brand2));color:#fff;padding:12px 16px;border-radius:14px;cursor:pointer;font-weight:700}
    .project-card,.story-card{overflow:hidden}
    .project-card img,.story-card img{width:100%;height:200px;object-fit:cover;display:block}
    .project-body,.story-body{padding:18px}
    .meta{display:flex;justify-content:space-between;gap:12px;flex-wrap:wrap;color:#ffbf9e;font-size:.92rem;margin-bottom:10px}
    .copy{color:var(--muted);line-height:1.7}
    .card-link{display:inline-flex;margin-top:16px;padding:10px 14px;border-radius:14px;background:rgba(255,255,255,.07);color:var(--text);text-decoration:none;font-weight:700}
    .share{display:grid;grid-template-columns:1.1fr .9fr;gap:18px}
    .panel{padding:24px}
    .form-row{display:grid;grid-template-columns:1fr 1fr;gap:14px}
    .form-group{margin-bottom:14px}
    .form-group label{display:block;margin-bottom:8px}
    .control{width:100%;padding:12px 14px;border-radius:14px;border:1px solid var(--line);background:rgba(255,255,255,.04);color:var(--text)}
    .msg{display:none;margin-top:12px;padding:12px 14px;border-radius:12px}
    .msg.show{display:block}.msg.success{background:#dcfce7;color:#166534}.msg.error{background:#fee2e2;color:#991b1b}
    @media(max-width:860px){.share,.form-row{grid-template-columns:1fr}}
  </style>
</head>
<body>
  <div class="container">
    <div class="topbar">
      <div class="hero">
        <h1>Graduation Projects</h1>
        <p><?= e((string) $batchCount) ?> batches, <?= e((string) $distinguishedCount) ?> distinguished projects, and <?= e((string) $storyCount) ?> approved alumni stories with project detail pages, supervisors, galleries, and reports.</p>
      </div>
      <a class="back-btn" href="index.php">Back to Home</a>
    </div>

    <section class="section" id="batches">
      <h2 class="section-title">Choose a Batch</h2>
      <p class="section-sub">Select a batch to load the corresponding graduation projects below.</p>
      <div class="batches">
        <?php foreach ($batches as $batch): ?>
          <article class="card batch-card" data-batch="<?= e((string) $batch['batch_year']) ?>">
            <span class="pill"><?= e((string) $batch['batch_year']) ?></span>
            <h3 style="margin:16px 0 10px">Batch <?= e((string) $batch['batch_year']) ?></h3>
            <p class="copy">Browse projects from the <?= e((string) $batch['batch_year']) ?> cohort, then open any card for the dedicated project page.</p>
            <div class="count" style="margin-top:14px"><?= e((string) $batch['total_projects']) ?> projects</div>
          </article>
        <?php endforeach; ?>
      </div>
    </section>

    <section class="section">
      <h2 class="section-title">Distinguished Projects</h2>
      <div class="projects-grid">
        <?php foreach ($distinguished as $project): ?>
          <article class="project-card panel">
            <img src="<?= e(project_primary_image($project)) ?>" alt="<?= e($project['title']) ?>">
            <div class="project-body">
              <div class="meta"><span><?= e($project['category']) ?></span><span><?= e((string) $project['batch_year']) ?></span></div>
              <h3><?= e($project['title']) ?></h3>
              <p class="copy"><?= e($project['summary']) ?></p>
              <p class="copy">Supervisor: <?= e($project['supervisor_name'] ?: 'Not assigned') ?></p>
              <a class="card-link" href="project_details.php?id=<?= e((string) $project['id']) ?>">Open Project</a>
            </div>
          </article>
        <?php endforeach; ?>
      </div>
    </section>

    <section class="section" id="batch-projects">
      <h2 class="section-title">Batch Projects</h2>
      <p class="section-sub">Choose a batch above, then filter the loaded projects below.</p>
      <div class="toolbar">
        <div class="search-wrap">
          <i class="fa-solid fa-magnifying-glass"></i>
          <input id="projectSearch" type="text" placeholder="Search projects...">
        </div>
        <button id="sortProjects" class="tool-btn" type="button">Sort A-Z</button>
      </div>
      <div id="projectsGrid" class="projects-grid"></div>
      <div id="projectsEmpty" class="section-sub">Choose a batch to display its projects here.</div>
    </section>

    <section class="section" id="stories">
      <h2 class="section-title">Alumni Success Stories</h2>
      <p class="section-sub">Approved stories from alumni and graduates of the department.</p>
      <div class="stories-grid">
        <?php foreach ($stories as $index => $story): ?>
          <article class="story-card panel">
            <img src="https://images.unsplash.com/photo-<?= e($index % 2 === 0 ? '1523240795612-9a054b0db644' : '1500648767791-00dcc994a43e') ?>?auto=format&fit=crop&w=900&q=80" alt="<?= e($story['name']) ?>">
            <div class="story-body">
              <h3><?= e($story['name']) ?></h3>
              <div class="meta"><span><?= e($story['workplace']) ?></span><span><?= e((string) $story['graduation_year']) ?></span></div>
              <p class="copy"><?= e($story['message']) ?></p>
              <p class="copy">Contact: <?= e($story['contact_info']) ?></p>
            </div>
          </article>
        <?php endforeach; ?>
      </div>
    </section>

    <section class="section" id="share">
      <div class="share">
        <div class="panel">
          <h2 class="section-title">Share Your Success Story</h2>
          <form id="storyForm">
            <div class="form-row">
              <div class="form-group">
                <label for="storyName">Name</label>
                <input class="control" id="storyName" name="name" type="text" required>
              </div>
              <div class="form-group">
                <label for="storyYear">Graduation Year</label>
                <input class="control" id="storyYear" name="graduation_year" type="number" min="2000" max="2100" required>
              </div>
            </div>
            <div class="form-row">
              <div class="form-group">
                <label for="storyWorkplace">Workplace</label>
                <input class="control" id="storyWorkplace" name="workplace" type="text" required>
              </div>
              <div class="form-group">
                <label for="storyContact">Contact Info</label>
                <input class="control" id="storyContact" name="contact_info" type="text" required>
              </div>
            </div>
            <div class="form-group">
              <label for="storyMessage">Message</label>
              <textarea class="control" id="storyMessage" name="message" rows="6" required></textarea>
            </div>
            <button class="tool-btn" type="submit">Share Your Story</button>
            <div id="storyFormMessage" class="msg"></div>
          </form>
        </div>
        <div class="panel">
          <h2 class="section-title">Why Share?</h2>
          <p class="section-sub">Every submission is reviewed first, then approved stories appear in the public alumni section.</p>
          <p class="section-sub">Your story can inspire upcoming students and show the impact of library and information science graduates.</p>
        </div>
      </div>
    </section>
  </div>

  <script>
    const batchCards = document.querySelectorAll('.batch-card');
    const projectsGrid = document.getElementById('projectsGrid');
    const projectsEmpty = document.getElementById('projectsEmpty');
    const projectSearch = document.getElementById('projectSearch');
    const sortProjects = document.getElementById('sortProjects');
    let currentProjects = [];
    let sortDescending = false;

    function renderProjects(items) {
      projectsGrid.innerHTML = '';

      if (!items.length) {
        projectsEmpty.textContent = 'No matching projects found.';
        return;
      }

      projectsEmpty.textContent = '';
      items.forEach(project => {
        const card = document.createElement('article');
        card.className = 'project-card panel';
        card.innerHTML = `
          <img src="${project.image_url}" alt="${project.title}">
          <div class="project-body">
            <div class="meta"><span>${project.category}</span><span>${project.batch_year}</span></div>
            <h3>${project.title}</h3>
            <p class="copy">${project.summary}</p>
            <p class="copy">Supervisor: ${project.supervisor_name || 'Not assigned'}</p>
            <a class="card-link" href="project_details.php?id=${project.id}">Open Project</a>
          </div>
        `;
        projectsGrid.appendChild(card);
      });
    }

    async function loadBatch(batchYear) {
      const response = await fetch(`projects_feed.php?batch_year=${encodeURIComponent(batchYear)}`);
      const payload = await response.json();
      currentProjects = payload.data || [];
      filterProjects();
    }

    function filterProjects() {
      const term = projectSearch.value.trim().toLowerCase();
      let items = currentProjects.filter(project => (
        `${project.title} ${project.category} ${project.summary} ${project.body || ''}`.toLowerCase().includes(term)
      ));

      items = [...items].sort((a, b) => sortDescending ? b.title.localeCompare(a.title) : a.title.localeCompare(b.title));
      renderProjects(items);
    }

    batchCards.forEach(card => {
      card.addEventListener('click', () => {
        loadBatch(card.dataset.batch);
        document.getElementById('batch-projects').scrollIntoView({ behavior: 'smooth' });
      });
    });

    projectSearch.addEventListener('input', filterProjects);
    sortProjects.addEventListener('click', () => {
      sortDescending = !sortDescending;
      sortProjects.textContent = sortDescending ? 'Sort Z-A' : 'Sort A-Z';
      filterProjects();
    });

    document.getElementById('storyForm').addEventListener('submit', async (event) => {
      event.preventDefault();
      const form = event.currentTarget;
      const messageBox = document.getElementById('storyFormMessage');

      try {
        const response = await fetch('public/story_submit.php', {
          method: 'POST',
          body: new FormData(form)
        });
        const payload = await response.json();

        messageBox.className = `msg show ${payload.success ? 'success' : 'error'}`;
        messageBox.textContent = payload.message;

        if (payload.success) {
          form.reset();
        }
      } catch (error) {
        messageBox.className = 'msg show error';
        messageBox.textContent = 'The story could not be submitted right now.';
      }
    });
  </script>
  <?php render_botpress_webchat(); ?>
</body>
</html>
