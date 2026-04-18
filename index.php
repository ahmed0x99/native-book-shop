<?php
declare(strict_types=1);

require_once __DIR__ . '/includes/helpers.php';
require_once __DIR__ . '/includes/botpress.php';

$latestBooks   = latest_books(6);
$homeFaculty   = faculty_members(8);
$homeProjects  = distinguished_projects(3);
$homeStory     = approved_success_stories(1)[0] ?? null;
$homeTopics    = top_book_subjects(4);
$storyImages   = [
    'https://images.unsplash.com/photo-1523240795612-9a054b0db644?auto=format&fit=crop&w=900&q=80',
    'https://images.unsplash.com/photo-1500648767791-00dcc994a43e?auto=format&fit=crop&w=900&q=80',
    'https://images.unsplash.com/photo-1488426862026-3ee34a7d66df?auto=format&fit=crop&w=900&q=80',
];
?>
<!DOCTYPE html>
<html lang="en" dir="ltr">
<head>
<meta charset="UTF-8" />
<meta name="viewport" content="width=device-width, initial-scale=1.0" />
<title>Library of the Department of Library, Information and Archival Studies</title>
<script src="https://cdn.tailwindcss.com"></script>
<link href="https://fonts.googleapis.com/css2?family=DM+Sans:ital,wght@0,300;0,400;0,500;0,600;0,700;1,400&family=Playfair+Display:wght@500;600;700&display=swap" rel="stylesheet">
<link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css" rel="stylesheet">
<script>
tailwind.config = {
  darkMode: 'class',
  theme: {
    extend: {
      colors: {
        navy:  { DEFAULT:'#1a2e4a', 800:'#1e3a5f', 900:'#0f2235' },
        gold:  { DEFAULT:'#f3c94f', light:'#fdf3ce' },
        brand: { DEFAULT:'#1d4e8f', dark:'#163f75', light:'#eef3f9' },
        sky:   { accent:'#00c6ff' },
      },
      fontFamily: {
        sans:    ['DM Sans','sans-serif'],
        display: ['Playfair Display','serif'],
      },
      boxShadow: {
        'hero':   '0 24px 60px rgba(0,0,0,0.32)',
        'card':   '0 2px 4px rgba(0,0,0,0.04), 0 8px 24px rgba(0,0,0,0.07)',
        'panel':  '0 18px 48px rgba(15,23,42,0.10)',
        'btn':    '0 8px 20px rgba(29,78,143,0.20)',
      },
    }
  }
}
</script>
<style>
  /* ── Base ── */
  html { scroll-behavior: smooth; }
  body { font-family: 'DM Sans', sans-serif; }

  /* ── Nav underline ── */
  .nav-link { position:relative; padding-bottom:4px; }
  .nav-link::after {
    content:''; position:absolute; left:0; bottom:0;
    width:0; height:2px; border-radius:999px;
    background:linear-gradient(90deg,#f3c94f,#fde68a);
    transition:width .28s ease;
  }
  .nav-link:hover::after { width:100%; }

  /* ── Hero ── */
  .hero-bg {
    background: url('https://images.unsplash.com/photo-1507842217343-583bb7270b66?auto=format&fit=crop&w=1600&q=80') center/cover no-repeat;
  }

  /* ── Info cards (image overlay) ── */
  .info-card { transition: transform .4s ease; }
  .info-card:hover { transform: translateY(-8px) scale(1.015); }
  .info-card .bg-img { transition: transform .5s ease; }
  .info-card:hover .bg-img { transform: scale(1.04); }

  /* ── Faculty card ── */
  .fac-card { transition: transform .25s ease, box-shadow .25s ease; }
  .fac-card:hover { transform: translateY(-5px); box-shadow: 0 12px 32px rgba(0,0,0,0.12); }

  /* ── Slider ── */
  .slider-track { display:flex; gap:16px; overflow-x:auto; scroll-snap-type:x mandatory; scrollbar-width:none; }
  .slider-track::-webkit-scrollbar { display:none; }
  .slider-track .slide { scroll-snap-align:start; flex-shrink:0; width:200px; }

  /* ── Search results ── */
  #searchResultsSection { display:none; }
  #searchResultsSection.show { display:block; }
  #resultsEmpty { display:none; }
  #resultsEmpty.show { display:block; }

  /* ── Modal ── */
  #advancedModal { display:none; }
  #advancedModal.open { display:flex; }

  /* ── RTL ── */
  html[dir="rtl"] .nav-link::after { left:auto; right:0; }
  html[dir="rtl"] .footer-link:hover { transform:translateX(-5px); }

  /* ── Dark mode extras ── */
  .dark body { background:#0b1220; color:#e5edf7; }
  .dark .result-card { background:#111827; border-color:#1e293b; }
  .dark .result-meta span { background:#17304d; color:#dbeafe; }
  .dark .results-panel { background:#111827; }
  .dark .modal-card { background:#111827; color:#e5edf7; }
  .dark .modal-input { background:#1e293b; border-color:#334155; color:#e5edf7; }
  .dark .arrivals-chip { background:#111827; }
  .dark .book-item { background:#111827; }
</style>
</head>

<!-- ════════════════════════════════════════════════
     BODY
════════════════════════════════════════════════ -->
<body class="bg-slate-50 text-gray-900 leading-relaxed text-base transition-colors duration-300">

<!-- ════════ HEADER ════════ -->
<header class="sticky top-0 z-50 bg-navy-900/95 backdrop-blur-md text-white shadow-lg" style="background:rgba(26,46,74,0.97)">
  <nav class="flex items-center justify-between gap-4 px-8 py-4 max-w-screen-2xl mx-auto">

    <div class="font-display text-xl font-semibold tracking-tight whitespace-nowrap" data-i18n="logo">Library</div>

    <div class="flex items-center gap-6 flex-1">
      <ul class="hidden md:flex items-center justify-center gap-6 flex-1 flex-wrap list-none">
        <li><a href="index.php"            class="nav-link text-white/90 hover:text-gold text-sm font-medium transition-colors duration-200" data-i18n="navHome">Home</a></li>
        <li><a href="about.php"            class="nav-link text-white/90 hover:text-gold text-sm font-medium transition-colors duration-200" data-i18n="navAbout">About</a></li>
        <li><a href="services.php"         class="nav-link text-white/90 hover:text-gold text-sm font-medium transition-colors duration-200" data-i18n="navServices">Services</a></li>
        <li><a href="Watch and Learn.php"  class="nav-link text-white/90 hover:text-gold text-sm font-medium transition-colors duration-200" data-i18n="navWatch">Watch and Learn</a></li>
        <li><a href="Faculty Members.php"  class="nav-link text-white/90 hover:text-gold text-sm font-medium transition-colors duration-200" data-i18n="navFaculty">Faculty Members</a></li>
        <li><a href="Volunteer.php"        class="nav-link text-white/90 hover:text-gold text-sm font-medium transition-colors duration-200" data-i18n="navVolunteer">Volunteer</a></li>
        <li><a href="contact.php"          class="nav-link text-white/90 hover:text-gold text-sm font-medium transition-colors duration-200" data-i18n="navContact">Contact</a></li>
      </ul>

      <button id="langToggle" type="button" aria-label="Switch language"
        class="inline-flex items-center gap-2 px-4 py-2.5 rounded-xl bg-brand text-white text-sm font-bold shadow-md hover:-translate-y-0.5 hover:brightness-110 transition-all duration-200 shrink-0">
        <i class="fa-solid fa-globe text-sm"></i>
        <span id="langLabel">AR</span>
      </button>
    </div>

  </nav>
</header>

<!-- ════════ HERO ════════ -->
<section class="hero-bg relative min-h-[72vh] overflow-hidden" id="home">
  <div class="absolute inset-0 bg-gradient-to-b from-black/55 to-black/68"></div>

  <div class="relative z-10 flex flex-col items-center justify-center text-center min-h-[72vh] px-5 py-20">

    <h1 class="font-display text-white text-4xl md:text-5xl lg:text-6xl leading-tight max-w-5xl drop-shadow-lg" data-i18n-html="heroTitle">
      Library of the Department of Library,<br>Information and Archival Studies
    </h1>
    <p class="mt-4 text-white/90 text-lg md:text-xl max-w-xl drop-shadow" data-i18n="heroSub">Welcome to our digital academic knowledge platform</p>

    <!-- Search box -->
    <div class="w-full max-w-3xl mt-9">
      <div class="flex rounded-2xl overflow-hidden shadow-hero bg-white/95 backdrop-blur-md">
        <input id="searchInput" type="text" placeholder="Search the library…"
          aria-label="Search the library"
          data-i18n-placeholder="searchPlaceholder"
          class="flex-1 px-6 py-5 bg-transparent text-gray-800 text-base placeholder-gray-400 outline-none">

        <button type="button" onclick="runQuickSearch()" data-i18n="searchNowBtn"
          class="px-6 bg-brand text-white font-bold text-sm whitespace-nowrap hover:bg-brand-dark transition-all duration-200 border-l border-white/10">
          Search
        </button>

        <button type="button" onclick="startVoice()" title="Voice Search" aria-label="Voice Search"
          class="w-14 border-l border-gray-200 bg-gray-50 text-navy-800 text-lg hover:bg-gray-100 transition-colors duration-200">
          <i class="fa-solid fa-microphone"></i>
        </button>

        <button type="button" onclick="openAdvancedSearch()" data-i18n="advancedSearchBtn"
          class="px-7 bg-gradient-to-b from-navy-800 to-navy-900 text-white font-bold text-sm whitespace-nowrap hover:brightness-110 transition-all duration-200">
          Advanced Search
        </button>
      </div>
    </div>

    <!-- Topic pills -->
    <div class="mt-6 flex flex-wrap justify-center gap-3">
      <span class="text-white bg-black/40 border border-white/15 backdrop-blur-md px-4 py-2 rounded-full text-sm hover:bg-black/55 hover:-translate-y-0.5 transition-all duration-200 cursor-default" data-i18n="topicLabel">Most Searched Topics</span>
      <?php foreach ($homeTopics as $topic): ?>
        <button type="button" data-topic="<?= e($topic['subject']) ?>" class="topic-pill text-white bg-black/40 border border-white/15 backdrop-blur-md px-4 py-2 rounded-full text-sm hover:bg-black/55 hover:-translate-y-0.5 transition-all duration-200 cursor-pointer"><?= e($topic['subject']) ?></button>
      <?php endforeach; ?>
    </div>

  </div>
</section>

<!-- ════════ SEARCH RESULTS ════════ -->
<section id="searchResultsSection" class="px-6 py-10">
  <div class="results-panel max-w-6xl mx-auto bg-white rounded-3xl shadow-panel border border-slate-100 p-7">

    <div class="flex flex-wrap items-start justify-between gap-4 mb-6">
      <div>
        <h2 id="resultsTitle" class="font-display text-2xl text-gray-900 mb-1">Search Results</h2>
        <p id="resultsSummary" class="text-slate-500 text-sm">Browse matching library materials here.</p>
      </div>
      <div class="flex gap-2 flex-wrap">
        <button id="loadPreviousBtn" class="px-4 py-2 rounded-xl bg-brand-light text-brand font-bold text-sm hover:bg-blue-100 transition-colors duration-200">Previous</button>
        <button id="loadNextBtn"     class="px-4 py-2 rounded-xl bg-brand-light text-brand font-bold text-sm hover:bg-blue-100 transition-colors duration-200">Next</button>
        <button id="closeResultsBtn" class="px-4 py-2 rounded-xl bg-brand-light text-brand font-bold text-sm hover:bg-blue-100 transition-colors duration-200">Close</button>
      </div>
    </div>

    <div id="resultsGrid" class="grid grid-cols-1 md:grid-cols-2 gap-4"></div>

    <div id="resultsEmpty" class="border border-dashed border-slate-300 rounded-2xl p-8 text-center text-slate-500 bg-slate-50">
      No matching results found.
    </div>

    <div class="flex justify-between items-center mt-6 flex-wrap gap-3">
      <p id="resultsPageInfo" class="text-sm text-slate-500">Page 1 of 1</p>
    </div>
  </div>
</section>

<!-- ════════ MAIN ════════ -->
<main>

  <!-- ── ABOUT ── -->
  <section class="py-16 px-6" id="about">
    <div class="max-w-6xl mx-auto grid grid-cols-1 md:grid-cols-2 gap-14 items-center">
      <div class="rounded-2xl overflow-hidden shadow-panel">
        <img src="images/library.jpg" alt="Library" class="w-full h-full object-cover block">
      </div>
      <div>
        <p class="text-brand text-xs font-bold tracking-widest uppercase mb-3">About Us</p>
        <h2 class="font-display text-4xl text-gray-900 mb-5 leading-tight" data-i18n="aboutTitle">About the Library</h2>
        <p class="text-gray-600 leading-relaxed max-w-lg" data-i18n="aboutText">
          Our library offers extensive resources and expert support for research,
          learning, and archival studies. We provide a dynamic environment for
          both students and faculty.
        </p>
        <a href="about.php"
          class="inline-flex items-center gap-2 mt-7 px-6 py-3 rounded-xl bg-brand text-white font-semibold text-sm shadow-btn hover:bg-brand-dark hover:-translate-y-0.5 transition-all duration-200"
          data-i18n="readMore">
          Read More
          <i class="fa-solid fa-arrow-right text-xs"></i>
        </a>
      </div>
    </div>
  </section>

  <!-- ── INFO CARDS (3-up) ── -->
  <section class="py-10 px-6 md:px-14">
    <div class="max-w-7xl mx-auto grid grid-cols-1 md:grid-cols-3 gap-6">

      <div class="info-card relative h-60 rounded-2xl overflow-hidden cursor-pointer shadow-card">
        <div class="bg-img absolute inset-0 bg-cover bg-center" style="background-image:url('https://images.unsplash.com/photo-1521587760476-6c12a4b040da?auto=format&fit=crop&w=1200&q=80')"></div>
        <div class="absolute inset-0 bg-gradient-to-t from-black/75 to-transparent"></div>
        <div class="relative z-10 h-full flex flex-col justify-between p-6 text-white">
          <div>
            <h4 class="font-display text-xl font-semibold mb-1" data-i18n="servicesTitle">Our Services</h4>
            <p class="text-sm text-white/85" data-i18n="servicesText">Access catalogs, borrowing, study spaces, and research help.</p>
          </div>
          <a href="services.php" class="self-start px-4 py-2 rounded-full bg-white/20 backdrop-blur-sm text-white text-xs font-semibold hover:bg-white/35 transition-colors duration-200" data-i18n="servicesBtn">View All Services</a>
        </div>
      </div>

      <div class="info-card relative h-60 rounded-2xl overflow-hidden cursor-pointer shadow-card">
        <div class="bg-img absolute inset-0 bg-cover bg-center" style="background-image:url('https://images.unsplash.com/photo-1522202176988-66273c2fd55f?auto=format&fit=crop&w=1200&q=80')"></div>
        <div class="absolute inset-0 bg-gradient-to-t from-black/75 to-transparent"></div>
        <div class="relative z-10 h-full flex flex-col justify-between p-6 text-white">
          <div>
            <h4 class="font-display text-xl font-semibold mb-1" data-i18n="volunteerTitle">Volunteer With Us</h4>
            <p class="text-sm text-white/85" data-i18n="volunteerText">Join activities, gain experience, and support the library.</p>
          </div>
          <a href="Volunteer.php" class="self-start px-4 py-2 rounded-full bg-white/20 backdrop-blur-sm text-white text-xs font-semibold hover:bg-white/35 transition-colors duration-200" data-i18n="volunteerBtn">Join Now</a>
        </div>
      </div>

      <div class="info-card relative h-60 rounded-2xl overflow-hidden cursor-pointer shadow-card">
        <div class="bg-img absolute inset-0 bg-cover bg-center" style="background-image:url('https://images.unsplash.com/photo-1531482615713-2afd69097998?auto=format&fit=crop&w=1200&q=80')"></div>
        <div class="absolute inset-0 bg-gradient-to-t from-black/75 to-transparent"></div>
        <div class="relative z-10 h-full flex flex-col justify-between p-6 text-white">
          <div>
            <h4 class="font-display text-xl font-semibold mb-1" data-i18n="facultyCardTitle">Faculty Members</h4>
            <p class="text-sm text-white/85" data-i18n="facultyCardText">Meet our academic staff and department experts.</p>
          </div>
          <a href="Faculty Members.php" class="self-start px-4 py-2 rounded-full bg-white/20 backdrop-blur-sm text-white text-xs font-semibold hover:bg-white/35 transition-colors duration-200" data-i18n="facultyCardBtn">Meet the Faculty</a>
        </div>
      </div>

    </div>
  </section>

  <!-- ── CHAT FAB ── -->
  <button type="button" data-i18n="chatBtn"
    class="fixed right-5 bottom-5 z-50 inline-flex items-center gap-2 px-5 py-3 rounded-full bg-blue-600 text-white font-bold text-sm shadow-xl hover:-translate-y-1 hover:bg-blue-700 transition-all duration-200">
    💬 Ask a Librarian
  </button>

  <!-- ── NEW ARRIVALS ── -->
  <section class="py-16 px-6">
    <div class="max-w-6xl mx-auto">
      <p class="text-brand text-xs font-bold tracking-widest uppercase mb-2">Collection</p>
      <h2 class="font-display text-4xl text-gray-900 mb-8" data-i18n="newArrivalsTitle">New Arrivals</h2>
      <div class="arrivals flex flex-wrap gap-4 justify-start">
        <?php foreach ($latestBooks as $book): ?>
          <div class="arrivals-chip bg-white border border-slate-100 rounded-xl px-5 py-4 shadow-card">
            <strong class="block text-gray-900 text-sm font-semibold mb-0.5"><?= e($book['title']) ?></strong>
            <span class="text-xs text-slate-500"><?= e($book['material_type']) ?> · <?= e($book['author']) ?> · <?= e((string)$book['year']) ?></span>
          </div>
        <?php endforeach; ?>
      </div>
    </div>
  </section>

  <!-- ── FACULTY SECTION ── -->
  <section class="py-10 px-6">
    <div class="max-w-6xl mx-auto">

      <!-- Header -->
      <div class="flex items-center justify-between gap-4 mb-7">
        <div>
          <p class="text-brand text-xs font-bold tracking-widest uppercase mb-1">Our Team</p>
          <h2 class="font-display text-4xl text-gray-900">Faculty Members</h2>
        </div>
        <a href="Faculty Members.php"
          class="inline-flex items-center gap-1.5 px-5 py-2.5 rounded-xl bg-amber-400 text-white font-bold text-sm hover:bg-amber-500 hover:-translate-y-0.5 transition-all duration-200 shadow-sm">
          View All <i class="fa-solid fa-arrow-right text-xs"></i>
        </a>
      </div>

      <!-- Slider -->
      <div class="relative">
        <button class="prev-btn absolute -left-5 top-1/2 -translate-y-1/2 z-10 w-10 h-10 rounded-full bg-white border border-slate-200 shadow-md text-gray-600 text-xl hover:bg-slate-50 transition-all duration-200 flex items-center justify-center">‹</button>

        <div id="slider" class="slider-track px-2 py-2">
          <?php foreach ($homeFaculty as $member): ?>
            <div class="slide fac-card bg-white border border-slate-100 rounded-2xl p-5 shadow-card text-center">
              <div class="w-16 h-16 mx-auto rounded-2xl overflow-hidden mb-4 ring-4 ring-slate-50">
                <img src="<?= e($member['photo_url']) ?>" alt="<?= e($member['name']) ?>" class="w-full h-full object-cover">
              </div>
              <h3 class="text-sm font-semibold text-navy-800 mb-0.5"><?= e($member['name']) ?></h3>
              <p class="text-xs text-brand font-medium"><?= e($member['rank']) ?></p>
              <p class="text-xs text-slate-400 mt-0.5"><?= e($member['department']) ?> · <?= e($member['specialization']) ?></p>
            </div>
          <?php endforeach; ?>
        </div>

        <button class="next-btn absolute -right-5 top-1/2 -translate-y-1/2 z-10 w-10 h-10 rounded-full bg-white border border-slate-200 shadow-md text-gray-600 text-xl hover:bg-slate-50 transition-all duration-200 flex items-center justify-center">›</button>
      </div>

    </div>
  </section>

  <!-- ── GRADUATION PROJECTS ── -->
  <section class="py-16 px-6">
    <div class="max-w-6xl mx-auto">
      <div class="flex items-center justify-between gap-4 mb-8">
        <div>
          <p class="text-brand text-xs font-bold tracking-widest uppercase mb-1">Academic Work</p>
          <h2 class="font-display text-4xl text-gray-900" data-i18n="projectsTitle">Graduation Projects</h2>
        </div>
        <a href="projects.php" class="text-indigo-500 font-semibold text-sm hover:text-indigo-700 transition-colors duration-200">View All →</a>
      </div>
      <div class="flex flex-wrap gap-4">
        <?php foreach ($homeProjects as $project): ?>
          <div class="book-item bg-white border border-slate-100 rounded-xl px-5 py-4 shadow-card text-sm text-gray-700 font-medium">
            <?= e($project['title']) ?> <span class="text-slate-400 font-normal">· <?= e($project['category']) ?> · <?= e((string)$project['batch_year']) ?></span>
          </div>
        <?php endforeach; ?>
      </div>
    </div>
  </section>

  <!-- ── SUCCESS STORIES ── -->
  <section class="py-16 px-6 max-w-6xl mx-auto" id="success">
    <div class="flex items-end justify-between gap-5 mb-8 flex-wrap">
      <div>
        <span class="block text-xs font-black tracking-widest text-brand mb-2 uppercase" data-i18n="successLabel">SUCCESS STORIES</span>
        <h2 class="font-display text-4xl text-gray-900 leading-tight" data-i18n="successTitle">Success Stories</h2>
      </div>
    </div>

    <?php if ($homeStory): ?>
    <article class="grid grid-cols-1 md:grid-cols-[380px_1fr] bg-white rounded-3xl overflow-hidden shadow-panel border border-slate-100">
      <div class="min-h-[280px] bg-slate-100">
        <img src="<?= e($storyImages[$homeStory['id'] % count($storyImages)]) ?>" alt="<?= e($homeStory['name']) ?>" class="w-full h-full object-cover block">
      </div>
      <div class="p-10 flex flex-col justify-center">
        <h3 class="font-display text-2xl md:text-3xl text-gray-900 mb-4"><?= e($homeStory['name']) ?> · <?= e($homeStory['workplace']) ?></h3>
        <p class="text-gray-600 text-base leading-relaxed"><?= e($homeStory['message']) ?></p>
        <div class="flex flex-wrap gap-3 my-6">
          <span class="bg-blue-50 text-blue-700 border border-blue-100 px-4 py-2 rounded-full text-xs font-semibold">Class of <?= e((string)$homeStory['graduation_year']) ?></span>
          <span class="bg-blue-50 text-blue-700 border border-blue-100 px-4 py-2 rounded-full text-xs font-semibold"><?= e($homeStory['workplace']) ?></span>
          <span class="bg-blue-50 text-blue-700 border border-blue-100 px-4 py-2 rounded-full text-xs font-semibold"><?= e(date('M Y', strtotime((string)$homeStory['submitted_at']))) ?></span>
        </div>
        <a href="projects.php#stories"
          class="inline-flex items-center gap-2 self-start px-6 py-3 rounded-xl bg-gradient-to-b from-navy-800 to-navy-900 text-white font-bold text-sm shadow-btn hover:-translate-y-0.5 hover:brightness-110 transition-all duration-200">
          View Related Stories <i class="fa-solid fa-arrow-right text-xs"></i>
        </a>
      </div>
    </article>
    <?php endif; ?>
  </section>

</main>

<!-- ════════ FOOTER ════════ -->
<footer class="relative bg-gradient-to-br from-[#0f2027] via-[#203a43] to-[#2c5364] text-white pt-16 pb-8 px-6 overflow-hidden">
  <canvas id="stars" class="absolute inset-0 w-full h-full z-0 pointer-events-none"></canvas>

  <!-- Controls -->
  <div class="relative z-10 flex justify-end gap-2 mb-10 max-w-6xl mx-auto">
    <button type="button" onclick="changeFontSize(1)"  class="w-9 h-9 rounded-lg bg-sky-accent/20 border border-white/15 text-white text-sm font-bold hover:bg-sky-accent/40 transition-colors duration-200">A+</button>
    <button type="button" onclick="changeFontSize(-1)" class="w-9 h-9 rounded-lg bg-sky-accent/20 border border-white/15 text-white text-sm font-bold hover:bg-sky-accent/40 transition-colors duration-200">A−</button>
    <button type="button" onclick="toggleMode()"       class="w-9 h-9 rounded-lg bg-sky-accent/20 border border-white/15 text-white text-sm hover:bg-sky-accent/40 transition-colors duration-200">👁</button>
  </div>

  <!-- Columns -->
  <div class="relative z-10 max-w-6xl mx-auto grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-5 gap-10">

    <div>
      <h3 class="font-display text-base font-semibold mb-5 text-white" data-i18n="footerRelated">Related Websites</h3>
      <a href="https://www.loc.gov/"       target="_blank" class="footer-link block text-slate-300 text-sm py-1.5 hover:text-sky-accent hover:translate-x-1 transition-all duration-200" data-i18n="footerLink1">Library of Congress</a>
      <a href="https://www.bibalex.org/"   target="_blank" class="footer-link block text-slate-300 text-sm py-1.5 hover:text-sky-accent hover:translate-x-1 transition-all duration-200" data-i18n="footerLink2">Bibliotheca Alexandrina</a>
      <a href="https://archive.org/"       target="_blank" class="footer-link block text-slate-300 text-sm py-1.5 hover:text-sky-accent hover:translate-x-1 transition-all duration-200" data-i18n="footerLink3">Internet Archive</a>
      <a href="https://scholar.google.com/" target="_blank" class="footer-link block text-slate-300 text-sm py-1.5 hover:text-sky-accent hover:translate-x-1 transition-all duration-200" data-i18n="footerLink4">Google Scholar</a>
    </div>

    <div>
      <h3 class="font-display text-base font-semibold mb-5 text-white" data-i18n="footerLocation">Location</h3>
      <p class="text-slate-300 text-sm mb-1" data-i18n="footerLoc1">University Library</p>
      <p class="text-slate-300 text-sm mb-3" data-i18n="footerLoc2">Alexandria, Egypt</p>
      <iframe src="https://maps.google.com/maps?q=alexandria&t=&z=13&ie=UTF8&iwloc=&output=embed" class="w-full h-28 rounded-xl mt-2 opacity-80"></iframe>
    </div>

    <div>
      <h3 class="font-display text-base font-semibold mb-5 text-white" data-i18n="footerHours">Opening Hours</h3>
      <p class="text-slate-300 text-sm mb-2" data-i18n="footerHour1">Sun - Tue - Thu: 8 AM – 6 PM</p>
      <p class="text-slate-300 text-sm" data-i18n="footerHour2">Saturday: 9 AM – 1 PM</p>
    </div>

    <div>
      <h3 class="font-display text-base font-semibold mb-5 text-white" data-i18n="footerContact">Contact Us</h3>
      <a href="mailto:janaahmed1887@gmail.com" class="contact-link footer-link flex items-center gap-2 text-slate-300 text-sm py-1.5 hover:text-sky-accent transition-colors duration-200">
        <i class="fas fa-envelope text-sky-accent w-4"></i>
        <span data-i18n="footerEmail">Email Us</span>
      </a>
      <a href="https://facebook.com/groups/Alexlisdept/" target="_blank" class="contact-link footer-link flex items-center gap-2 text-slate-300 text-sm py-1.5 hover:text-sky-accent transition-colors duration-200">
        <i class="fab fa-facebook text-sky-accent w-4"></i>
        <span data-i18n="footerFb">Facebook Group</span>
      </a>
    </div>

    <div>
      <h3 class="font-display text-base font-semibold mb-5 text-white" data-i18n="footerFAQ">FAQ</h3>
      <a href="faq.php" class="inline-block px-4 py-2.5 rounded-xl bg-sky-accent text-white text-sm font-bold hover:bg-blue-400 transition-colors duration-200" data-i18n="footerFaqBtn">Go to FAQ Page →</a>
    </div>

  </div>
</footer>

<!-- ════════ ADVANCED SEARCH MODAL ════════ -->
<div id="advancedModal" class="fixed inset-0 z-50 items-center justify-center bg-black/65 p-5" aria-hidden="true">
  <div class="modal-card w-full max-w-2xl bg-white rounded-2xl p-7 shadow-[0_24px_60px_rgba(0,0,0,0.28)] text-gray-800">

    <div class="flex items-center justify-between mb-6">
      <h3 class="font-display text-2xl font-semibold text-gray-900" data-i18n="modalTitle">Advanced Search</h3>
      <button type="button" onclick="closeAdvancedSearch()"
        class="w-10 h-10 rounded-full bg-slate-100 hover:bg-slate-200 text-gray-500 text-xl flex items-center justify-center transition-colors duration-200">×</button>
    </div>

    <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
      <div class="md:col-span-2 flex flex-col gap-1.5">
        <label for="advKeyword" class="text-xs font-semibold text-gray-700" data-i18n="keywordLabel">Keyword</label>
        <input id="advKeyword" type="text" placeholder="Title, author, subject…" data-i18n-placeholder="keywordPlaceholder"
          class="modal-input w-full px-4 py-3 rounded-xl border border-slate-200 bg-slate-50 text-sm outline-none focus:border-brand focus:ring-2 focus:ring-brand/10 transition-all duration-200">
      </div>
      <div class="flex flex-col gap-1.5">
        <label for="advType" class="text-xs font-semibold text-gray-700" data-i18n="materialLabel">Material Type</label>
        <select id="advType"
          class="modal-input w-full px-4 py-3 rounded-xl border border-slate-200 bg-slate-50 text-sm outline-none focus:border-brand focus:ring-2 focus:ring-brand/10 transition-all duration-200">
          <option value="all"     data-i18n="typeAll">All</option>
          <option value="books"   data-i18n="typeBooks">Books</option>
          <option value="theses"  data-i18n="typeTheses">Theses</option>
          <option value="journals" data-i18n="typeJournals">Journals</option>
          <option value="articles" data-i18n="typeArticles">Articles</option>
        </select>
      </div>
      <div class="flex flex-col gap-1.5">
        <label for="advYear" class="text-xs font-semibold text-gray-700" data-i18n="yearLabel">Year</label>
        <input id="advYear" type="number" placeholder="0" data-i18n-placeholder="yearPlaceholder"
          class="modal-input w-full px-4 py-3 rounded-xl border border-slate-200 bg-slate-50 text-sm outline-none focus:border-brand focus:ring-2 focus:ring-brand/10 transition-all duration-200">
      </div>
      <div class="flex flex-col gap-1.5">
        <label for="advAuthor" class="text-xs font-semibold text-gray-700" data-i18n="authorLabel">Author</label>
        <input id="advAuthor" type="text" placeholder="Author name" data-i18n-placeholder="authorPlaceholder"
          class="modal-input w-full px-4 py-3 rounded-xl border border-slate-200 bg-slate-50 text-sm outline-none focus:border-brand focus:ring-2 focus:ring-brand/10 transition-all duration-200">
      </div>
      <div class="flex flex-col gap-1.5">
        <label for="advSubject" class="text-xs font-semibold text-gray-700" data-i18n="subjectLabel">Subject</label>
        <input id="advSubject" type="text" placeholder="Subject" data-i18n-placeholder="subjectPlaceholder"
          class="modal-input w-full px-4 py-3 rounded-xl border border-slate-200 bg-slate-50 text-sm outline-none focus:border-brand focus:ring-2 focus:ring-brand/10 transition-all duration-200">
      </div>
    </div>

    <button type="button" onclick="runAdvancedSearch()" data-i18n="modalSearchBtn"
      class="mt-6 px-7 py-3 rounded-xl bg-brand text-white font-bold text-sm hover:bg-brand-dark hover:-translate-y-0.5 transition-all duration-200 shadow-btn">
      Search
    </button>

  </div>
</div>

<!-- ════════ SCRIPTS (ALL ORIGINAL LOGIC PRESERVED) ════════ -->
<script>
let currentSize = 16;
let currentLang = localStorage.getItem("lang") || "en";

const translations = {
  en: {
    pageTitle:"Library of the Department of Library, Information and Archival Studies",
    logo:"Library",navHome:"Home",navAbout:"About",navServices:"Services",navWatch:"Watch and Learn",
    navFaculty:"Faculty Members",navVolunteer:"Volunteer",navContact:"Contact",
    heroTitle:"Library of the Department of Library,<br> Information and Archival Studies",
    heroSub:"Welcome to our digital academic knowledge platform",
    searchPlaceholder:"Search the library...",advancedSearchBtn:"Advanced Search",
    searchNowBtn:"Search",
    topicLabel:"Most Searched Topics",
    aboutTitle:"About the Library",
    aboutText:"Our library offers extensive resources and expert support for research, learning, and archival studies. We provide a dynamic environment for both students and faculty.",
    readMore:"Read More",servicesTitle:"Our Services",
    servicesText:"Access catalogs, borrowing, study spaces, and research help.",servicesBtn:"View All Services",
    volunteerTitle:"Volunteer With Us",volunteerText:"Join activities, gain experience, and support the library.",volunteerBtn:"Join Now",
    facultyCardTitle:"Faculty Members",facultyCardText:"Meet our academic staff and department experts.",facultyCardBtn:"Meet the Faculty",
    chatBtn:"💬 Ask a Librarian",newArrivalsTitle:"New Arrivals",
    projectsTitle:"Graduation Projects",successLabel:"SUCCESS STORIES",successTitle:"Success Stories",
    successBtn:"View Related Stories",
    searchResultsTitle:"Search Results",searchResultsSub:"Browse matching library materials here.",
    searchNoResults:"No matching results found.",searchPage:"Page",searchOf:"of",
    searchClose:"Close",searchPrevious:"Previous",searchNext:"Next",
    searchLoading:"Loading results...",searchFound:"result(s) found.",searchFailed:"Search could not be completed right now.",
    footerRelated:"Related Websites",footerLocation:"Location",footerHours:"Opening Hours",
    footerContact:"Contact Us",footerFAQ:"FAQ",
    footerLink1:"Library of Congress",footerLink2:"Bibliotheca Alexandrina",footerLink3:"Internet Archive",footerLink4:"Google Scholar",
    footerLoc1:"University Library",footerLoc2:"Alexandria, Egypt",
    footerHour1:"Sun - Tue - Thu: 8 AM – 6 PM",footerHour2:"Saturday: 9 AM - 1 PM",
    footerEmail:"Email Us",footerFb:"Facebook Group",footerFaqBtn:"Go to FAQ Page →",
    modalTitle:"Advanced Search",keywordLabel:"Keyword",keywordPlaceholder:"Title, author, subject...",
    materialLabel:"Material Type",typeAll:"All",typeBooks:"Books",typeTheses:"Theses",typeJournals:"Journals",typeArticles:"Articles",
    yearLabel:"Year",yearPlaceholder:"0",authorLabel:"Author",authorPlaceholder:"Author name",
    subjectLabel:"Subject",subjectPlaceholder:"Subject",modalSearchBtn:"Search",
    voiceNotSupported:"Voice search is not supported in this browser.",voiceError:"Voice search could not start.",
    advancedFill:"Please fill at least one search field."
  },
  ar: {
    pageTitle:"مكتبة قسم المكتبات والمعلومات ودراسات الأرشيف",
    logo:"المكتبة",navHome:"الرئيسية",navAbout:"عن المكتبة",navServices:"الخدمات",navWatch:"شاهد وتعلم",
    navFaculty:"أعضاء هيئة التدريس",navVolunteer:"تطوع",navContact:"تواصل معنا",
    heroTitle:"مكتبة قسم المكتبات،<br> والمعلومات ودراسات الأرشيف",
    heroSub:"مرحبًا بكم في منصتنا الأكاديمية الرقمية للمعرفة",
    searchPlaceholder:"ابحث في المكتبة...",advancedSearchBtn:"بحث متقدم",
    searchNowBtn:"ابحث",
    topicLabel:"أكثر الموضوعات بحثًا",
    aboutTitle:"عن المكتبة",
    aboutText:"تقدم مكتبتنا موارد واسعة ودعمًا متخصصًا للبحث والتعلم ودراسات الأرشيف، كما نوفر بيئة ديناميكية للطلاب وأعضاء هيئة التدريس.",
    readMore:"اقرأ المزيد",servicesTitle:"خدماتنا",
    servicesText:"الوصول إلى الفهارس، والإعارة، وقاعات الدراسة، والمساعدة البحثية.",servicesBtn:"عرض كل الخدمات",
    volunteerTitle:"تطوع معنا",volunteerText:"انضم إلى الأنشطة، واكتسب الخبرة، وادعم المكتبة.",volunteerBtn:"انضم الآن",
    facultyCardTitle:"أعضاء هيئة التدريس",facultyCardText:"تعرف على أعضاء هيئة التدريس وخبراء القسم.",facultyCardBtn:"تعرف على الفريق",
    chatBtn:"💬 اسأل أمين المكتبة",newArrivalsTitle:"إصدارات جديدة",
    projectsTitle:"مشروعات التخرج",successLabel:"قصص نجاح",successTitle:"قصص نجاح",
    successBtn:"شاهد قصص ذات صلة",
    searchResultsTitle:"نتائج البحث",searchResultsSub:"تصفحي المواد المطابقة من المكتبة هنا.",
    searchNoResults:"لا توجد نتائج مطابقة.",searchPage:"الصفحة",searchOf:"من",
    searchClose:"إغلاق",searchPrevious:"السابق",searchNext:"التالي",
    searchLoading:"جارٍ تحميل النتائج...",searchFound:"نتيجة مطابقة.",searchFailed:"تعذر تنفيذ البحث الآن.",
    footerRelated:"مواقع ذات صلة",footerLocation:"الموقع",footerHours:"ساعات العمل",
    footerContact:"تواصل معنا",footerFAQ:"الأسئلة الشائعة",
    footerLink1:"مكتبة الكونغرس",footerLink2:"مكتبة الإسكندرية",footerLink3:"الأرشيف المفتوح",footerLink4:"جوجل سكولار",
    footerLoc1:"مكتبة الجامعة",footerLoc2:"الإسكندرية، مصر",
    footerHour1:"الأحد - الثلاثاء - الخميس: 8 ص - 6 م",footerHour2:"السبت: 9 ص - 1 م",
    footerEmail:"راسلنا عبر البريد",footerFb:"مجموعة فيسبوك",footerFaqBtn:"اذهب إلى صفحة الأسئلة →",
    modalTitle:"بحث متقدم",keywordLabel:"الكلمة المفتاحية",keywordPlaceholder:"العنوان، المؤلف، الموضوع...",
    materialLabel:"نوع المادة",typeAll:"الكل",typeBooks:"كتب",typeTheses:"رسائل علمية",typeJournals:"دوريات",typeArticles:"مقالات",
    yearLabel:"السنة",yearPlaceholder:"0",authorLabel:"المؤلف",authorPlaceholder:"اسم المؤلف",
    subjectLabel:"الموضوع",subjectPlaceholder:"الموضوع",modalSearchBtn:"بحث",
    voiceNotSupported:"البحث الصوتي غير مدعوم في هذا المتصفح.",voiceError:"تعذر بدء البحث الصوتي.",
    advancedFill:"من فضلك املئي حقلًا واحدًا على الأقل."
  }
};

function applyLanguage(lang){
  const t = translations[lang];
  document.documentElement.lang = lang;
  document.documentElement.dir = lang==="ar"?"rtl":"ltr";
  document.title = t.pageTitle;
  localStorage.setItem("lang",lang);
  document.getElementById("langLabel").textContent = lang==="en"?"AR":"EN";
  document.getElementById("langToggle").setAttribute("aria-label", lang==="en"?"Switch to Arabic":"التبديل إلى الإنجليزية");

  document.querySelectorAll("[data-i18n]").forEach(el=>{
    const k=el.getAttribute("data-i18n");
    if(t[k]!==undefined) el.textContent=t[k];
  });
  document.querySelectorAll("[data-i18n-html]").forEach(el=>{
    const k=el.getAttribute("data-i18n-html");
    if(t[k]!==undefined) el.innerHTML=t[k];
  });
  document.querySelectorAll("[data-i18n-placeholder]").forEach(el=>{
    const k=el.getAttribute("data-i18n-placeholder");
    if(t[k]!==undefined) el.setAttribute("placeholder",t[k]);
  });

  document.getElementById('resultsTitle').textContent     = t.searchResultsTitle;
  document.getElementById('resultsSummary').textContent   = t.searchResultsSub;
  document.getElementById('resultsEmpty').textContent     = t.searchNoResults;
  document.getElementById('closeResultsBtn').textContent  = t.searchClose;
  document.getElementById('loadPreviousBtn').textContent  = t.searchPrevious;
  document.getElementById('loadNextBtn').textContent      = t.searchNext;
}

function changeFontSize(step){
  currentSize = Math.min(22,Math.max(12,currentSize+step));
  document.body.style.fontSize = currentSize+"px";
}
function toggleMode(){ document.body.classList.toggle("dark"); }

function startVoice(){
  const SR = window.SpeechRecognition||window.webkitSpeechRecognition;
  const t  = translations[currentLang];
  if(!SR){ alert(t.voiceNotSupported); return; }
  const r = new SR();
  r.lang = currentLang==="ar"?"ar-EG":"en-US";
  r.interimResults=false; r.maxAlternatives=1;
  r.onresult = e => document.getElementById('searchInput').value=e.results[0][0].transcript;
  r.onerror  = ()=> alert(t.voiceError);
  r.start();
}

function openAdvancedSearch(){
  const m=document.getElementById('advancedModal');
  m.classList.add('open'); m.setAttribute('aria-hidden','false');
  window.lastFocusedElement = document.activeElement;
  setTimeout(() => document.getElementById('advKeyword')?.focus(), 0);
}
function closeAdvancedSearch(){
  const m=document.getElementById('advancedModal');
  m.classList.remove('open'); m.setAttribute('aria-hidden','true');
  if(window.lastFocusedElement instanceof HTMLElement){
    window.lastFocusedElement.focus();
  }
}

async function executeSearch(params){
  const section  = document.getElementById('searchResultsSection');
  const grid     = document.getElementById('resultsGrid');
  const empty    = document.getElementById('resultsEmpty');
  const pageInfo = document.getElementById('resultsPageInfo');
  const summary  = document.getElementById('resultsSummary');
  const t        = translations[currentLang];
  const cleaned  = Object.fromEntries(
    Object.entries(params).filter(([, value]) => value !== '' && value !== null && value !== undefined)
  );
  const query    = new URLSearchParams(cleaned);
  if(!query.toString()){
    alert(t.advancedFill);
    return;
  }
  try {
    section.classList.add('show');
    grid.innerHTML=''; empty.classList.remove('show');
    summary.textContent=t.searchLoading;
    const res     = await fetch(`search.php?${query.toString()}`);
    const payload = await res.json();
    if(!payload.success) throw new Error();
    const results    = payload.data||[];
    const pagination = payload.pagination||{page:1,total_pages:1,total:0};
    window.currentSearchParams     = {...cleaned};
    window.currentSearchPagination = pagination;
    pageInfo.textContent = `${t.searchPage} ${pagination.page} ${t.searchOf} ${pagination.total_pages||1}`;
    summary.textContent  = currentLang==='ar'
      ? `تم العثور على ${pagination.total} ${t.searchFound}`
      : `${pagination.total} ${t.searchFound}`;
    if(!results.length){ empty.classList.add('show'); section.scrollIntoView({behavior:'smooth',block:'start'}); return; }
    const escapeHtml = value => String(value ?? '')
      .replaceAll('&', '&amp;')
      .replaceAll('<', '&lt;')
      .replaceAll('>', '&gt;')
      .replaceAll('"', '&quot;')
      .replaceAll("'", '&#39;');

    results.forEach(item=>{
      const card = document.createElement('article');
      card.className='result-card border border-slate-200 rounded-2xl p-5 bg-blue-50/40';
      const yearLabel = item.year || 'Unknown Year';
      card.innerHTML=`
        <div class="flex flex-wrap gap-2 mb-3">
          <span class="text-xs font-bold text-brand bg-blue-100 rounded-full px-3 py-1">${escapeHtml(item.material_type)}</span>
          <span class="text-xs font-bold text-brand bg-blue-100 rounded-full px-3 py-1">${escapeHtml(yearLabel)}</span>
          <span class="text-xs font-bold text-brand bg-blue-100 rounded-full px-3 py-1">${escapeHtml(item.subject)}</span>
        </div>
        <h3 class="font-display text-lg text-gray-900 mb-1">${escapeHtml(item.title)}</h3>
        <p class="text-brand font-semibold text-sm mb-1">${escapeHtml(item.author)}</p>
        <p class="text-slate-500 text-sm">${escapeHtml(item.description)}</p>`;
      grid.appendChild(card);
    });
    section.scrollIntoView({behavior:'smooth',block:'start'});
  } catch {
    section.classList.add('show'); grid.innerHTML=''; empty.classList.add('show');
    summary.textContent=t.searchFailed;
  }
}

async function runAdvancedSearch(){
  const t       = translations[currentLang];
  const normalizeValue = value => value.trim().replace(/\s+/g, ' ');
  const materialTypeMap = {
    all: '',
    books: 'Books',
    theses: 'Theses',
    journals: 'Journals',
    articles: 'Articles'
  };
  const keyword = normalizeValue(document.getElementById('advKeyword').value);
  const type    = document.getElementById('advType').value;
  const year    = normalizeValue(document.getElementById('advYear').value);
  const author  = normalizeValue(document.getElementById('advAuthor').value);
  const subject = normalizeValue(document.getElementById('advSubject').value);
  if(!keyword&&type==='all'&&!year&&!author&&!subject){ alert(t.advancedFill); return; }

  if(year && (!/^\d{4}$/.test(year) || Number(year) < 1000 || Number(year) > 2100)){
    alert(currentLang==='ar' ? 'يرجى إدخال سنة صحيحة مكونة من 4 أرقام.' : 'Please enter a valid 4-digit year.');
    document.getElementById('advYear').focus();
    return;
  }

  await executeSearch({
    keyword,
    material_type: materialTypeMap[type] ?? '',
    year,
    author,
    subject
  });
  closeAdvancedSearch();
}

function runQuickSearch(){
  const keyword = document.getElementById('searchInput').value.trim();
  executeSearch({ keyword });
}

document.getElementById("langToggle").addEventListener("click",()=>{ currentLang=currentLang==="en"?"ar":"en"; applyLanguage(currentLang); });
document.addEventListener('keydown', e=>{ if(e.key==='Escape') closeAdvancedSearch(); });
document.getElementById('advancedModal').addEventListener('click', e=>{ if(e.target===document.getElementById('advancedModal')) closeAdvancedSearch(); });
document.querySelectorAll('#advancedModal input, #advancedModal select').forEach(field => {
  field.addEventListener('keydown', event => {
    if(event.key === 'Enter'){
      event.preventDefault();
      runAdvancedSearch();
    }
  });
});
document.getElementById('searchInput')?.addEventListener('keydown', function(e){ if(e.key==='Enter') runQuickSearch(); });
document.querySelectorAll('.topic-pill').forEach(button => {
  button.addEventListener('click', () => executeSearch({ subject: button.dataset.topic || '' }));
});
document.getElementById('closeResultsBtn').addEventListener('click',()=> document.getElementById('searchResultsSection').classList.remove('show'));
document.getElementById('loadPreviousBtn').addEventListener('click',()=>{
  const p=window.currentSearchPagination||{}; const params=window.currentSearchParams||{};
  if((p.page||1)>1) executeSearch({...params,page:p.page-1});
});
document.getElementById('loadNextBtn').addEventListener('click',()=>{
  const p=window.currentSearchPagination||{}; const params=window.currentSearchParams||{};
  if((p.page||1)<(p.total_pages||1)) executeSearch({...params,page:p.page+1});
});

/* Slider */
const slider = document.getElementById("slider");
document.querySelector(".next-btn").onclick = ()=> slider.scrollBy({left:220,behavior:"smooth"});
document.querySelector(".prev-btn").onclick = ()=> slider.scrollBy({left:-220,behavior:"smooth"});

/* Stars */
const canvas=document.getElementById("stars"),ctx=canvas.getContext("2d"); let stars=[];
function initStars(){
  canvas.width=window.innerWidth;
  canvas.height=document.querySelector("footer").offsetHeight;
  stars=[];
  for(let i=0;i<100;i++) stars.push({x:Math.random()*canvas.width,y:Math.random()*canvas.height,size:Math.random()*2,speed:Math.random()*0.5});
}
function drawStars(){
  ctx.clearRect(0,0,canvas.width,canvas.height); ctx.fillStyle="white";
  stars.forEach(s=>{ s.y+=s.speed; if(s.y>canvas.height)s.y=0; ctx.beginPath(); ctx.arc(s.x,s.y,s.size,0,Math.PI*2); ctx.fill(); });
  requestAnimationFrame(drawStars);
}
window.addEventListener("resize",initStars);
initStars(); drawStars();
applyLanguage(currentLang);
document.body.style.fontSize=currentSize+"px";
</script>
<?php render_botpress_webchat(); ?>
</body>
</html>
