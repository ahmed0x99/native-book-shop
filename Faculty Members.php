<?php require_once __DIR__ . '/includes/botpress.php'; ?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>Faculty Members</title>
  <script src="https://cdn.tailwindcss.com"></script>
  <link href="https://fonts.googleapis.com/css2?family=DM+Sans:wght@300;400;500;600;700&family=Playfair+Display:wght@500;600;700&display=swap" rel="stylesheet">
  <script>
    tailwind.config = {
      theme: {
        extend: {
          colors: {
            brand: {
              50:  '#fdf6ee',
              100: '#fbeadc',
              200: '#f6d1b4',
              300: '#efb082',
              400: '#e58a50',
              500: '#7a3b1d',
              600: '#6a3118',
              700: '#582813',
              800: '#46200f',
              900: '#38190c',
            },
            cream: {
              50: '#fdf8f2',
              100: '#f6f0e6',
              200: '#ece0cc',
            }
          },
          fontFamily: {
            sans: ['DM Sans', 'sans-serif'],
            display: ['Playfair Display', 'serif'],
          },
          boxShadow: {
            'card': '0 1px 3px rgba(0,0,0,0.04), 0 8px 24px rgba(122,59,29,0.07)',
            'card-hover': '0 4px 8px rgba(0,0,0,0.06), 0 20px 48px rgba(122,59,29,0.14)',
          }
        }
      }
    }
  </script>
  <style>
    body { font-family: 'DM Sans', sans-serif; }
    .faculty-card { transition: transform 0.25s ease, box-shadow 0.25s ease; }
    .faculty-card:hover { transform: translateY(-5px); box-shadow: 0 4px 8px rgba(0,0,0,0.06), 0 20px 48px rgba(122,59,29,0.14); }
    .faculty-card img { transition: transform 0.4s ease; }
    .faculty-card:hover img { transform: scale(1.04); }
  </style>
</head>
<body class="min-h-screen" style="background: linear-gradient(180deg, #f6f0e7 0%, #fbf8f2 100%);">

  <!-- ── CONTAINER ── -->
  <div class="max-w-7xl mx-auto px-5 pt-10 pb-20">

    <!-- ── HERO HEADER ── -->
    <div class="flex flex-col md:flex-row md:items-end justify-between gap-6 mb-10">
      <div>
        <p class="text-brand-500 text-xs font-bold tracking-widest uppercase mb-2">Department</p>
        <h1 class="font-display text-5xl md:text-6xl text-gray-900 leading-tight mb-3">Faculty Members</h1>
        <p class="text-gray-500 text-base max-w-lg">
          Academic profiles grouped by rank, linked to detailed career paths and publications.
        </p>
      </div>
      <a href="index.php"
        class="inline-flex items-center gap-2 px-5 py-3 rounded-2xl bg-white border border-cream-200 text-gray-700 text-sm font-semibold shadow-sm hover:shadow-md hover:-translate-y-0.5 transition-all duration-200 self-start md:self-auto">
        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"/></svg>
        Back to Home
      </a>
    </div>

    <!-- ── RANK: PROFESSOR DOCTOR ── -->
    <section class="mb-14">
      <div class="flex items-center justify-between gap-4 mb-6">
        <div class="flex items-center gap-3">
          <div class="w-8 h-8 rounded-xl flex items-center justify-center text-base" style="background:linear-gradient(135deg,#fbeadc,#f6d1b4)">🎓</div>
          <h2 class="font-display text-2xl text-gray-900">Professor Doctor</h2>
        </div>
        <span class="text-xs text-gray-400 font-semibold bg-white border border-cream-200 px-3 py-1 rounded-full">3 members</span>
      </div>
      <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 xl:grid-cols-4 gap-5">

        <article class="faculty-card bg-white border border-cream-200 rounded-3xl p-6 shadow-card">
          <div class="w-24 h-24 rounded-2xl overflow-hidden mb-5 ring-4 ring-cream-100">
            <img src="https://images.unsplash.com/photo-1607990281513-2c110a25bd8c?auto=format&fit=crop&w=200&q=80" alt="Faculty Member" class="w-full h-full object-cover">
          </div>
          <span class="inline-block px-3 py-1 rounded-full text-xs font-bold mb-3" style="background:#fbeadc;color:#7a3b1d">Professor Doctor</span>
          <h3 class="font-display text-lg text-gray-900 mb-1">Dr. Ahmed Hassan</h3>
          <p class="text-xs text-gray-500 mb-1">Library & Information Science</p>
          <p class="text-xs text-gray-400 min-h-[2.4rem]">Digital Libraries & Knowledge Organization</p>
          <div class="flex gap-2 mt-5">
            <a href="faculty_profile.php?id=1" class="flex-1 text-center py-2.5 rounded-xl text-sm font-semibold text-white transition-all duration-200 hover:opacity-90 hover:-translate-y-0.5" style="background:#7a3b1d">Read More</a>
            <a href="faculty_publications.php?id=1" class="flex-1 text-center py-2.5 rounded-xl text-sm font-semibold text-gray-700 bg-cream-100 border border-cream-200 hover:bg-cream-200 transition-all duration-200">Publications</a>
          </div>
        </article>

        <article class="faculty-card bg-white border border-cream-200 rounded-3xl p-6 shadow-card">
          <div class="w-24 h-24 rounded-2xl overflow-hidden mb-5 ring-4 ring-cream-100">
            <img src="https://images.unsplash.com/photo-1580489944761-15a19d654956?auto=format&fit=crop&w=200&q=80" alt="Faculty Member" class="w-full h-full object-cover">
          </div>
          <span class="inline-block px-3 py-1 rounded-full text-xs font-bold mb-3" style="background:#fbeadc;color:#7a3b1d">Professor Doctor</span>
          <h3 class="font-display text-lg text-gray-900 mb-1">Dr. Mona Khalil</h3>
          <p class="text-xs text-gray-500 mb-1">Archival Studies</p>
          <p class="text-xs text-gray-400 min-h-[2.4rem]">Archival Management & Preservation</p>
          <div class="flex gap-2 mt-5">
            <a href="faculty_profile.php?id=2" class="flex-1 text-center py-2.5 rounded-xl text-sm font-semibold text-white transition-all duration-200 hover:opacity-90 hover:-translate-y-0.5" style="background:#7a3b1d">Read More</a>
            <a href="faculty_publications.php?id=2" class="flex-1 text-center py-2.5 rounded-xl text-sm font-semibold text-gray-700 bg-cream-100 border border-cream-200 hover:bg-cream-200 transition-all duration-200">Publications</a>
          </div>
        </article>

        <article class="faculty-card bg-white border border-cream-200 rounded-3xl p-6 shadow-card">
          <div class="w-24 h-24 rounded-2xl overflow-hidden mb-5 ring-4 ring-cream-100">
            <img src="https://images.unsplash.com/photo-1472099645785-5658abf4ff4e?auto=format&fit=crop&w=200&q=80" alt="Faculty Member" class="w-full h-full object-cover">
          </div>
          <span class="inline-block px-3 py-1 rounded-full text-xs font-bold mb-3" style="background:#fbeadc;color:#7a3b1d">Professor Doctor</span>
          <h3 class="font-display text-lg text-gray-900 mb-1">Dr. Karim Nasser</h3>
          <p class="text-xs text-gray-500 mb-1">Information Science</p>
          <p class="text-xs text-gray-400 min-h-[2.4rem]">Information Retrieval & AI</p>
          <div class="flex gap-2 mt-5">
            <a href="faculty_profile.php?id=3" class="flex-1 text-center py-2.5 rounded-xl text-sm font-semibold text-white transition-all duration-200 hover:opacity-90 hover:-translate-y-0.5" style="background:#7a3b1d">Read More</a>
            <a href="faculty_publications.php?id=3" class="flex-1 text-center py-2.5 rounded-xl text-sm font-semibold text-gray-700 bg-cream-100 border border-cream-200 hover:bg-cream-200 transition-all duration-200">Publications</a>
          </div>
        </article>

      </div>
    </section>

    <!-- ── RANK: DOCTOR ── -->
    <section class="mb-14">
      <div class="flex items-center justify-between gap-4 mb-6">
        <div class="flex items-center gap-3">
          <div class="w-8 h-8 rounded-xl flex items-center justify-center text-base" style="background:linear-gradient(135deg,#e8f0fe,#c7d9fb)">📘</div>
          <h2 class="font-display text-2xl text-gray-900">Doctor</h2>
        </div>
        <span class="text-xs text-gray-400 font-semibold bg-white border border-cream-200 px-3 py-1 rounded-full">2 members</span>
      </div>
      <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 xl:grid-cols-4 gap-5">

        <article class="faculty-card bg-white border border-cream-200 rounded-3xl p-6 shadow-card">
          <div class="w-24 h-24 rounded-2xl overflow-hidden mb-5 ring-4 ring-blue-50">
            <img src="https://images.unsplash.com/photo-1438761681033-6461ffad8d80?auto=format&fit=crop&w=200&q=80" alt="Faculty Member" class="w-full h-full object-cover">
          </div>
          <span class="inline-block px-3 py-1 rounded-full text-xs font-bold mb-3 bg-blue-50 text-blue-700">Doctor</span>
          <h3 class="font-display text-lg text-gray-900 mb-1">Dr. Sara Mahmoud</h3>
          <p class="text-xs text-gray-500 mb-1">Library Science</p>
          <p class="text-xs text-gray-400 min-h-[2.4rem]">Cataloging & Classification</p>
          <div class="flex gap-2 mt-5">
            <a href="faculty_profile.php?id=4" class="flex-1 text-center py-2.5 rounded-xl text-sm font-semibold text-white bg-blue-600 hover:bg-blue-700 transition-all duration-200 hover:-translate-y-0.5">Read More</a>
            <a href="faculty_publications.php?id=4" class="flex-1 text-center py-2.5 rounded-xl text-sm font-semibold text-gray-700 bg-cream-100 border border-cream-200 hover:bg-cream-200 transition-all duration-200">Publications</a>
          </div>
        </article>

        <article class="faculty-card bg-white border border-cream-200 rounded-3xl p-6 shadow-card">
          <div class="w-24 h-24 rounded-2xl overflow-hidden mb-5 ring-4 ring-blue-50">
            <img src="https://images.unsplash.com/photo-1507003211169-0a1dd7228f2d?auto=format&fit=crop&w=200&q=80" alt="Faculty Member" class="w-full h-full object-cover">
          </div>
          <span class="inline-block px-3 py-1 rounded-full text-xs font-bold mb-3 bg-blue-50 text-blue-700">Doctor</span>
          <h3 class="font-display text-lg text-gray-900 mb-1">Dr. Omar Fathy</h3>
          <p class="text-xs text-gray-500 mb-1">Digital Information</p>
          <p class="text-xs text-gray-400 min-h-[2.4rem]">Metadata & Semantic Web</p>
          <div class="flex gap-2 mt-5">
            <a href="faculty_profile.php?id=5" class="flex-1 text-center py-2.5 rounded-xl text-sm font-semibold text-white bg-blue-600 hover:bg-blue-700 transition-all duration-200 hover:-translate-y-0.5">Read More</a>
            <a href="faculty_publications.php?id=5" class="flex-1 text-center py-2.5 rounded-xl text-sm font-semibold text-gray-700 bg-cream-100 border border-cream-200 hover:bg-cream-200 transition-all duration-200">Publications</a>
          </div>
        </article>

      </div>
    </section>

    <!-- ── RANK: PROFESSOR ── -->
    <section class="mb-14">
      <div class="flex items-center justify-between gap-4 mb-6">
        <div class="flex items-center gap-3">
          <div class="w-8 h-8 rounded-xl flex items-center justify-center text-base" style="background:linear-gradient(135deg,#f0fdf4,#bbf7d0)">🏛</div>
          <h2 class="font-display text-2xl text-gray-900">Professor</h2>
        </div>
        <span class="text-xs text-gray-400 font-semibold bg-white border border-cream-200 px-3 py-1 rounded-full">2 members</span>
      </div>
      <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 xl:grid-cols-4 gap-5">

        <article class="faculty-card bg-white border border-cream-200 rounded-3xl p-6 shadow-card">
          <div class="w-24 h-24 rounded-2xl overflow-hidden mb-5 ring-4 ring-green-50">
            <img src="https://images.unsplash.com/photo-1554151228-14d9def656e4?auto=format&fit=crop&w=200&q=80" alt="Faculty Member" class="w-full h-full object-cover">
          </div>
          <span class="inline-block px-3 py-1 rounded-full text-xs font-bold mb-3 bg-green-50 text-green-700">Professor</span>
          <h3 class="font-display text-lg text-gray-900 mb-1">Prof. Layla Sami</h3>
          <p class="text-xs text-gray-500 mb-1">Information Management</p>
          <p class="text-xs text-gray-400 min-h-[2.4rem]">Knowledge Management Systems</p>
          <div class="flex gap-2 mt-5">
            <a href="faculty_profile.php?id=6" class="flex-1 text-center py-2.5 rounded-xl text-sm font-semibold text-white bg-green-700 hover:bg-green-800 transition-all duration-200 hover:-translate-y-0.5">Read More</a>
            <a href="faculty_publications.php?id=6" class="flex-1 text-center py-2.5 rounded-xl text-sm font-semibold text-gray-700 bg-cream-100 border border-cream-200 hover:bg-cream-200 transition-all duration-200">Publications</a>
          </div>
        </article>

        <article class="faculty-card bg-white border border-cream-200 rounded-3xl p-6 shadow-card">
          <div class="w-24 h-24 rounded-2xl overflow-hidden mb-5 ring-4 ring-green-50">
            <img src="https://images.unsplash.com/photo-1500648767791-00dcc994a43e?auto=format&fit=crop&w=200&q=80" alt="Faculty Member" class="w-full h-full object-cover">
          </div>
          <span class="inline-block px-3 py-1 rounded-full text-xs font-bold mb-3 bg-green-50 text-green-700">Professor</span>
          <h3 class="font-display text-lg text-gray-900 mb-1">Prof. Youssef Ali</h3>
          <p class="text-xs text-gray-500 mb-1">Archival Science</p>
          <p class="text-xs text-gray-400 min-h-[2.4rem]">Records Management & Heritage</p>
          <div class="flex gap-2 mt-5">
            <a href="faculty_profile.php?id=7" class="flex-1 text-center py-2.5 rounded-xl text-sm font-semibold text-white bg-green-700 hover:bg-green-800 transition-all duration-200 hover:-translate-y-0.5">Read More</a>
            <a href="faculty_publications.php?id=7" class="flex-1 text-center py-2.5 rounded-xl text-sm font-semibold text-gray-700 bg-cream-100 border border-cream-200 hover:bg-cream-200 transition-all duration-200">Publications</a>
          </div>
        </article>

      </div>
    </section>

    <!-- ── RANK: TEACHING ASSISTANT ── -->
    <section class="mb-6">
      <div class="flex items-center justify-between gap-4 mb-6">
        <div class="flex items-center gap-3">
          <div class="w-8 h-8 rounded-xl flex items-center justify-center text-base" style="background:linear-gradient(135deg,#f5f3ff,#ddd6fe)">✏️</div>
          <h2 class="font-display text-2xl text-gray-900">Teaching Assistant</h2>
        </div>
        <span class="text-xs text-gray-400 font-semibold bg-white border border-cream-200 px-3 py-1 rounded-full">2 members</span>
      </div>
      <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 xl:grid-cols-4 gap-5">

        <article class="faculty-card bg-white border border-cream-200 rounded-3xl p-6 shadow-card">
          <div class="w-24 h-24 rounded-2xl overflow-hidden mb-5 ring-4 ring-purple-50">
            <img src="https://images.unsplash.com/photo-1494790108755-2616b612b47c?auto=format&fit=crop&w=200&q=80" alt="Faculty Member" class="w-full h-full object-cover">
          </div>
          <span class="inline-block px-3 py-1 rounded-full text-xs font-bold mb-3 bg-purple-50 text-purple-700">Teaching Assistant</span>
          <h3 class="font-display text-lg text-gray-900 mb-1">Nadia Ramzy</h3>
          <p class="text-xs text-gray-500 mb-1">Library Science</p>
          <p class="text-xs text-gray-400 min-h-[2.4rem]">Cataloging Research Assistant</p>
          <div class="flex gap-2 mt-5">
            <a href="faculty_profile.php?id=8" class="flex-1 text-center py-2.5 rounded-xl text-sm font-semibold text-white bg-purple-600 hover:bg-purple-700 transition-all duration-200 hover:-translate-y-0.5">Read More</a>
            <a href="faculty_publications.php?id=8" class="flex-1 text-center py-2.5 rounded-xl text-sm font-semibold text-gray-700 bg-cream-100 border border-cream-200 hover:bg-cream-200 transition-all duration-200">Publications</a>
          </div>
        </article>

        <article class="faculty-card bg-white border border-cream-200 rounded-3xl p-6 shadow-card">
          <div class="w-24 h-24 rounded-2xl overflow-hidden mb-5 ring-4 ring-purple-50">
            <img src="https://images.unsplash.com/photo-1519085360753-af0119f7cbe7?auto=format&fit=crop&w=200&q=80" alt="Faculty Member" class="w-full h-full object-cover">
          </div>
          <span class="inline-block px-3 py-1 rounded-full text-xs font-bold mb-3 bg-purple-50 text-purple-700">Teaching Assistant</span>
          <h3 class="font-display text-lg text-gray-900 mb-1">Hossam Tarek</h3>
          <p class="text-xs text-gray-500 mb-1">Information Systems</p>
          <p class="text-xs text-gray-400 min-h-[2.4rem]">Digital Preservation Research</p>
          <div class="flex gap-2 mt-5">
            <a href="faculty_profile.php?id=9" class="flex-1 text-center py-2.5 rounded-xl text-sm font-semibold text-white bg-purple-600 hover:bg-purple-700 transition-all duration-200 hover:-translate-y-0.5">Read More</a>
            <a href="faculty_publications.php?id=9" class="flex-1 text-center py-2.5 rounded-xl text-sm font-semibold text-gray-700 bg-cream-100 border border-cream-200 hover:bg-cream-200 transition-all duration-200">Publications</a>
          </div>
        </article>

      </div>
    </section>

  </div>

  <?php render_botpress_webchat(); ?>
</body>
</html>
