<?php require_once __DIR__ . '/includes/botpress.php'; ?>
<!DOCTYPE html>
<html lang="en" dir="ltr">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Volunteer Work</title>
<script src="https://cdn.tailwindcss.com"></script>
<link href="https://fonts.googleapis.com/css2?family=DM+Sans:ital,wght@0,300;0,400;0,500;0,600;0,700;1,400&family=Playfair+Display:wght@500;600;700&display=swap" rel="stylesheet">
<script>
  tailwind.config = {
    theme: {
      extend: {
        colors: {
          brand: {
            50:  '#fdf2f4',
            100: '#fce7ea',
            200: '#f9d0d7',
            300: '#f4a8b4',
            400: '#ec7589',
            500: '#b23a48',
            600: '#9e2f3c',
            700: '#842635',
            800: '#6d202c',
            900: '#5c1c27',
          },
          navy: {
            900: '#2c2c54',
            800: '#3d3d6b',
          }
        },
        fontFamily: {
          sans: ['DM Sans', 'sans-serif'],
          display: ['Playfair Display', 'serif'],
        },
        boxShadow: {
          'card': '0 1px 3px rgba(0,0,0,0.05), 0 8px 24px rgba(0,0,0,0.06)',
          'card-hover': '0 4px 6px rgba(0,0,0,0.04), 0 16px 40px rgba(0,0,0,0.10)',
          'btn': '0 1px 2px rgba(178,58,72,0.12), 0 4px 12px rgba(178,58,72,0.20)',
        }
      }
    }
  }
</script>
<style>
  body { font-family: 'DM Sans', sans-serif; }
  .filter-btn { transition: all 0.2s ease; }
  .filter-btn.active { background: #b23a48; color: white; }
  .card-item { transition: transform 0.25s ease, box-shadow 0.25s ease; }
  .card-item:hover { transform: translateY(-6px); }
  .hidden-card { display: none; }
  input:focus, textarea:focus, select:focus {
    outline: none;
    border-color: #b23a48;
    box-shadow: 0 0 0 3px rgba(178,58,72,0.10);
  }
</style>
</head>

<body class="bg-[#f6f7fb] min-h-screen">

  <!-- ── PAGE HEADER ── -->
  <div class="pt-12 pb-2 px-8 md:px-14">
    <div class="flex items-center gap-3 mb-1">
      <div class="w-1 h-10 bg-brand-500 rounded-full"></div>
      <h2 class="font-display text-3xl text-navy-900 font-semibold tracking-tight">Volunteer Work</h2>
    </div>
    <p class="text-gray-500 text-sm ml-4 pl-1 mt-1">Join our community and make a meaningful impact through volunteering.</p>
  </div>

  <!-- ── FILTER BAR ── -->
  <div class="flex justify-center gap-3 mt-8 mb-6 px-4 flex-wrap">
    <button class="filter-btn active px-5 py-2 rounded-full text-sm font-medium bg-gray-100 text-gray-700 hover:bg-brand-500 hover:text-white" onclick="filterCards('all', this)">All</button>
    <button class="filter-btn px-5 py-2 rounded-full text-sm font-medium bg-gray-100 text-gray-700 hover:bg-brand-500 hover:text-white" onclick="filterCards('library', this)">Libraries</button>
    <button class="filter-btn px-5 py-2 rounded-full text-sm font-medium bg-gray-100 text-gray-700 hover:bg-brand-500 hover:text-white" onclick="filterCards('events', this)">Events</button>
  </div>

  <!-- ── VOLUNTEER CARDS GRID ── -->
  <div id="cardsContainer" class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-6 px-8 md:px-14 max-w-7xl mx-auto">

    <article class="card-item library bg-white rounded-2xl overflow-hidden shadow-card cursor-pointer">
      <div class="relative h-52 overflow-hidden">
        <img src="https://images.unsplash.com/photo-1581090700227-4c4e1a4e3b2f?auto=format&fit=crop&w=800&q=80" alt="Bibliotheca Alexandrina" class="w-full h-full object-cover transition-transform duration-500 hover:scale-105">
        <div class="absolute inset-0 bg-gradient-to-t from-black/30 to-transparent"></div>
        <span class="absolute top-3 left-3 bg-white/90 backdrop-blur-sm text-brand-600 text-xs font-semibold px-3 py-1 rounded-full">Library</span>
      </div>
      <div class="p-5">
        <h3 class="font-display text-lg font-semibold text-gray-900 mb-1">Bibliotheca Alexandrina</h3>
        <p class="text-xs text-gray-400 font-medium mb-4 flex items-center gap-1">
          <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"/></svg>
          March 2025
        </p>
        <a href="#" class="inline-flex items-center gap-1.5 text-sm font-semibold text-brand-500 hover:text-brand-700 transition-colors group">
          Read More
          <svg class="w-4 h-4 transition-transform group-hover:translate-x-0.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/></svg>
        </a>
      </div>
    </article>

    <article class="card-item library bg-white rounded-2xl overflow-hidden shadow-card cursor-pointer">
      <div class="relative h-52 overflow-hidden">
        <img src="https://images.unsplash.com/photo-1601597111158-2fceff292cdc?auto=format&fit=crop&w=800&q=80" alt="Greek-Roman Museum Library" class="w-full h-full object-cover transition-transform duration-500 hover:scale-105">
        <div class="absolute inset-0 bg-gradient-to-t from-black/30 to-transparent"></div>
        <span class="absolute top-3 left-3 bg-white/90 backdrop-blur-sm text-brand-600 text-xs font-semibold px-3 py-1 rounded-full">Library</span>
      </div>
      <div class="p-5">
        <h3 class="font-display text-lg font-semibold text-gray-900 mb-1">Greek-Roman Museum Library</h3>
        <p class="text-xs text-gray-400 font-medium mb-4 flex items-center gap-1">
          <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"/></svg>
          February 2025
        </p>
        <a href="#" class="inline-flex items-center gap-1.5 text-sm font-semibold text-brand-500 hover:text-brand-700 transition-colors group">
          Read More
          <svg class="w-4 h-4 transition-transform group-hover:translate-x-0.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/></svg>
        </a>
      </div>
    </article>

    <article class="card-item library bg-white rounded-2xl overflow-hidden shadow-card cursor-pointer">
      <div class="relative h-52 overflow-hidden">
        <img src="https://images.unsplash.com/photo-1529156069898-49953e39b3ac?auto=format&fit=crop&w=800&q=80" alt="Engineers Club Library" class="w-full h-full object-cover transition-transform duration-500 hover:scale-105">
        <div class="absolute inset-0 bg-gradient-to-t from-black/30 to-transparent"></div>
        <span class="absolute top-3 left-3 bg-white/90 backdrop-blur-sm text-brand-600 text-xs font-semibold px-3 py-1 rounded-full">Library</span>
      </div>
      <div class="p-5">
        <h3 class="font-display text-lg font-semibold text-gray-900 mb-1">Engineers Club Library</h3>
        <p class="text-xs text-gray-400 font-medium mb-4 flex items-center gap-1">
          <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"/></svg>
          January 2025
        </p>
        <a href="#" class="inline-flex items-center gap-1.5 text-sm font-semibold text-brand-500 hover:text-brand-700 transition-colors group">
          Read More
          <svg class="w-4 h-4 transition-transform group-hover:translate-x-0.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/></svg>
        </a>
      </div>
    </article>

    <article class="card-item events bg-white rounded-2xl overflow-hidden shadow-card cursor-pointer">
      <div class="relative h-52 overflow-hidden">
        <img src="https://images.unsplash.com/photo-1509062522246-3755977927d7?auto=format&fit=crop&w=800&q=80" alt="School Library Training" class="w-full h-full object-cover transition-transform duration-500 hover:scale-105">
        <div class="absolute inset-0 bg-gradient-to-t from-black/30 to-transparent"></div>
        <span class="absolute top-3 left-3 bg-navy-900/90 backdrop-blur-sm text-white text-xs font-semibold px-3 py-1 rounded-full">Event</span>
      </div>
      <div class="p-5">
        <h3 class="font-display text-lg font-semibold text-gray-900 mb-1">School Library Training</h3>
        <p class="text-xs text-gray-400 font-medium mb-4 flex items-center gap-1">
          <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"/></svg>
          April 2025
        </p>
        <a href="#" class="inline-flex items-center gap-1.5 text-sm font-semibold text-brand-500 hover:text-brand-700 transition-colors group">
          Read More
          <svg class="w-4 h-4 transition-transform group-hover:translate-x-0.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/></svg>
        </a>
      </div>
    </article>

    <article class="card-item events bg-white rounded-2xl overflow-hidden shadow-card cursor-pointer">
      <div class="relative h-52 overflow-hidden">
        <img src="https://images.unsplash.com/photo-1522202176988-66273c2fd55f?auto=format&fit=crop&w=800&q=80" alt="Cultural Competition" class="w-full h-full object-cover transition-transform duration-500 hover:scale-105">
        <div class="absolute inset-0 bg-gradient-to-t from-black/30 to-transparent"></div>
        <span class="absolute top-3 left-3 bg-navy-900/90 backdrop-blur-sm text-white text-xs font-semibold px-3 py-1 rounded-full">Event</span>
      </div>
      <div class="p-5">
        <h3 class="font-display text-lg font-semibold text-gray-900 mb-1">Cultural Competition</h3>
        <p class="text-xs text-gray-400 font-medium mb-4 flex items-center gap-1">
          <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"/></svg>
          March 2025
        </p>
        <a href="#" class="inline-flex items-center gap-1.5 text-sm font-semibold text-brand-500 hover:text-brand-700 transition-colors group">
          Read More
          <svg class="w-4 h-4 transition-transform group-hover:translate-x-0.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/></svg>
        </a>
      </div>
    </article>

  </div>

  <!-- ── APPLICATION FORM ── -->
  <div class="max-w-4xl mx-auto mt-16 mb-20 px-4">
    <div class="bg-white rounded-3xl shadow-card border border-gray-100 overflow-hidden">

      <!-- Form Header -->
      <div class="bg-gradient-to-r from-brand-500 to-brand-700 px-8 py-8">
        <div class="flex items-center gap-3 mb-2">
          <div class="w-0.5 h-8 bg-white/40 rounded-full"></div>
          <h2 class="font-display text-2xl font-semibold text-white tracking-tight">Apply to Volunteer</h2>
        </div>
        <p class="text-brand-100 text-sm ml-3.5 pl-1">Fill in the form below and we'll get back to you shortly.</p>
      </div>

      <!-- Form Body -->
      <form id="volunteerForm" class="p-8">
        <div class="grid grid-cols-1 md:grid-cols-2 gap-5">

          <!-- Name -->
          <div class="flex flex-col gap-1.5">
            <label for="name" class="text-sm font-semibold text-gray-700">Full Name</label>
            <input id="name" name="name" type="text" required placeholder="Your full name"
              class="w-full px-4 py-3 rounded-xl border border-gray-200 bg-gray-50 text-gray-900 text-sm placeholder-gray-400 transition-all duration-200">
          </div>

          <!-- Email -->
          <div class="flex flex-col gap-1.5">
            <label for="email" class="text-sm font-semibold text-gray-700">Email Address</label>
            <input id="email" name="email" type="email" required placeholder="you@example.com"
              class="w-full px-4 py-3 rounded-xl border border-gray-200 bg-gray-50 text-gray-900 text-sm placeholder-gray-400 transition-all duration-200">
          </div>

          <!-- Phone -->
          <div class="flex flex-col gap-1.5">
            <label for="phone" class="text-sm font-semibold text-gray-700">Phone Number</label>
            <input id="phone" name="phone" type="text" required placeholder="+20 100 000 0000"
              class="w-full px-4 py-3 rounded-xl border border-gray-200 bg-gray-50 text-gray-900 text-sm placeholder-gray-400 transition-all duration-200">
          </div>

          <!-- Available Days -->
          <div class="flex flex-col gap-1.5">
            <label for="availableDays" class="text-sm font-semibold text-gray-700">Available Days</label>
            <input id="availableDays" name="available_days" type="text" required placeholder="e.g. Sundays and Tuesdays"
              class="w-full px-4 py-3 rounded-xl border border-gray-200 bg-gray-50 text-gray-900 text-sm placeholder-gray-400 transition-all duration-200">
          </div>

          <!-- Period Type -->
          <div class="flex flex-col gap-1.5">
            <label for="periodType" class="text-sm font-semibold text-gray-700">Period Type</label>
            <select id="periodType" name="period_type" required
              class="w-full px-4 py-3 rounded-xl border border-gray-200 bg-gray-50 text-gray-900 text-sm transition-all duration-200 appearance-none">
              <option value="">Choose period type</option>
              <option value="summer vacation">Summer Vacation</option>
              <option value="specific month">Specific Month</option>
            </select>
          </div>

          <!-- Month (hidden by default) -->
          <div id="monthField" class="flex flex-col gap-1.5 hidden">
            <label for="month" class="text-sm font-semibold text-gray-700">Month</label>
            <input id="month" name="month" type="text" placeholder="e.g. July"
              class="w-full px-4 py-3 rounded-xl border border-gray-200 bg-gray-50 text-gray-900 text-sm placeholder-gray-400 transition-all duration-200">
          </div>

          <!-- Hours Per Day -->
          <div class="flex flex-col gap-1.5">
            <label for="hoursPerDay" class="text-sm font-semibold text-gray-700">Hours Per Day</label>
            <input id="hoursPerDay" name="hours_per_day" type="number" min="1" step="0.5" required placeholder="e.g. 4"
              class="w-full px-4 py-3 rounded-xl border border-gray-200 bg-gray-50 text-gray-900 text-sm placeholder-gray-400 transition-all duration-200">
          </div>

          <!-- Preferred Time -->
          <div class="flex flex-col gap-1.5">
            <label for="timeOfDay" class="text-sm font-semibold text-gray-700">Preferred Time Of Day</label>
            <select id="timeOfDay" name="time_of_day" required
              class="w-full px-4 py-3 rounded-xl border border-gray-200 bg-gray-50 text-gray-900 text-sm transition-all duration-200 appearance-none">
              <option value="">Choose a time</option>
              <option value="morning">Morning</option>
              <option value="afternoon">Afternoon</option>
              <option value="flexible">Flexible</option>
            </select>
          </div>

          <!-- Shift Start -->
          <div class="flex flex-col gap-1.5">
            <label for="shiftStart" class="text-sm font-semibold text-gray-700">Shift Start</label>
            <input id="shiftStart" name="shift_start" type="time"
              class="w-full px-4 py-3 rounded-xl border border-gray-200 bg-gray-50 text-gray-900 text-sm transition-all duration-200">
          </div>

          <!-- Shift End -->
          <div class="flex flex-col gap-1.5">
            <label for="shiftEnd" class="text-sm font-semibold text-gray-700">Shift End</label>
            <input id="shiftEnd" name="shift_end" type="time"
              class="w-full px-4 py-3 rounded-xl border border-gray-200 bg-gray-50 text-gray-900 text-sm transition-all duration-200">
          </div>

          <!-- Message (full width) -->
          <div class="md:col-span-2 flex flex-col gap-1.5">
            <label for="message" class="text-sm font-semibold text-gray-700">Message</label>
            <textarea id="message" name="message" required rows="5" placeholder="Tell us about your motivation and experience..."
              class="w-full px-4 py-3 rounded-xl border border-gray-200 bg-gray-50 text-gray-900 text-sm placeholder-gray-400 resize-vertical transition-all duration-200"></textarea>
          </div>

        </div>

        <!-- Submit -->
        <div class="mt-6 flex items-center justify-between flex-wrap gap-4">
          <p class="text-xs text-gray-400">We'll respond within 2–3 business days.</p>
          <button type="submit"
            class="inline-flex items-center gap-2 px-7 py-3 bg-brand-500 hover:bg-brand-600 text-white text-sm font-semibold rounded-xl shadow-btn transition-all duration-200 hover:shadow-lg hover:-translate-y-0.5 active:translate-y-0">
            Submit Application
            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M14 5l7 7m0 0l-7 7m7-7H3"/></svg>
          </button>
        </div>

        <!-- Feedback message -->
        <div id="formMessage" class="hidden mt-5 px-4 py-3 rounded-xl text-sm font-medium"></div>
      </form>
    </div>
  </div>

<script>
  function filterCards(category, btn) {
    document.querySelectorAll('.filter-btn').forEach(b => b.classList.remove('active'));
    btn.classList.add('active');
    document.querySelectorAll('.card-item').forEach(card => {
      if (category === 'all' || card.classList.contains(category)) {
        card.style.display = '';
      } else {
        card.style.display = 'none';
      }
    });
  }

  document.getElementById('periodType').addEventListener('change', function() {
    const monthField = document.getElementById('monthField');
    const monthInput = document.getElementById('month');
    const isSpecific = this.value === 'specific month';
    monthField.classList.toggle('hidden', !isSpecific);
    monthInput.required = isSpecific;
    if (!isSpecific) monthInput.value = '';
  });

  document.getElementById('volunteerForm').addEventListener('submit', async function(e) {
    e.preventDefault();
    const msg = document.getElementById('formMessage');
    try {
      const response = await fetch('volunteer.php', { method: 'POST', body: new FormData(this) });
      const payload = await response.json();
      msg.className = payload.success
        ? 'mt-5 px-4 py-3 rounded-xl text-sm font-medium bg-green-50 text-green-700 border border-green-200'
        : 'mt-5 px-4 py-3 rounded-xl text-sm font-medium bg-red-50 text-red-700 border border-red-200';
      msg.textContent = payload.message;
      if (payload.success) this.reset();
    } catch {
      msg.className = 'mt-5 px-4 py-3 rounded-xl text-sm font-medium bg-red-50 text-red-700 border border-red-200';
      msg.textContent = 'Unable to submit the application right now.';
    }
  });
</script>
<?php render_botpress_webchat(); ?>
</body>
</html>
