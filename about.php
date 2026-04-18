<?php require_once __DIR__ . '/includes/botpress.php'; ?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>About Library</title>
</head>

<body>
 <link href="https://fonts.googleapis.com/css2?family=Merriweather:wght@400;700&family=Open+Sans:wght@400;600&display=swap" rel="stylesheet"/>
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css"/>
  <style>
    *, *::before, *::after { box-sizing: border-box; margin: 0; padding: 0; }

    :root {
      --navy:   #1a2535;
      --blue:   #2d5fa6;
      --blue2:  #3a6bc4;
      --light:  #f4f6f9;
      --white:  #ffffff;
      --border: #d0d8e4;
      --text:   #2c3e50;
      --muted:  #6b7c93;
      --star-bg:#0d1b2e;
    }

    body {
      font-family: 'Open Sans', sans-serif;
      color: var(--text);
      background: var(--white);
    }

    /* ── NAV ── */
    nav {
      background: var(--navy);
      display: flex;
      align-items: center;
      justify-content: space-between;
      padding: 0 2rem;
      height: 64px;
      position: sticky; top: 0; z-index: 100;
    }
    .nav-brand {
      color: var(--white);
      font-family: 'Merriweather', serif;
      font-size: 1.2rem;
      font-weight: 700;
      text-decoration: none;
    }
    .nav-links { display: flex; gap: 1.8rem; list-style: none; }
    .nav-links a {
      color: #cdd6e8;
      text-decoration: none;
      font-size: .9rem;
      transition: color .2s;
    }
    .nav-links a:hover, .nav-links a.active { color: var(--white); }
    .nav-lang {
      color: #cdd6e8;
      font-size: .85rem;
      display: flex; align-items: center; gap: .4rem;
      cursor: pointer;
    }

    /* ── HERO BREADCRUMB ── */
    .page-hero {
      background: linear-gradient(135deg, var(--navy) 0%, #243656 100%);
      padding: 2.5rem 3rem;
      display: flex;
      justify-content: space-between;
      align-items: center;
    }
    .page-hero h1 {
      color: var(--white);
      font-family: 'Merriweather', serif;
      font-size: 1.6rem;
      letter-spacing: .05em;
    }
    .breadcrumb { color: #a0b2cc; font-size: .85rem; }
    .breadcrumb a { color: #a0b2cc; text-decoration: none; }
    .breadcrumb a:hover { color: var(--white); }

    /* ── MAIN LAYOUT ── */
    .contact-wrapper {
      max-width: 1200px;
      margin: 3rem auto;
      padding: 0 2rem 4rem;
      display: grid;
      grid-template-columns: 1fr 320px;
      gap: 2.5rem;
      align-items: start;
    }

    /* ── FORM CARD ── */
    .form-card {
      background: var(--white);
      border: 1px solid var(--border);
      border-radius: 10px;
      padding: 2.5rem;
      box-shadow: 0 4px 20px rgba(0,0,0,.06);
    }
    .form-card h2 {
      font-family: 'Merriweather', serif;
      font-size: 1.5rem;
      color: var(--navy);
      border-left: 4px solid var(--blue);
      padding-left: .8rem;
      margin-bottom: .5rem;
    }
    .form-card p {
      color: var(--muted);
      font-size: .9rem;
      margin-bottom: 2rem;
      padding-left: 1.1rem;
    }

    .form-row {
      display: grid;
      grid-template-columns: 1fr 1fr;
      gap: 1.2rem;
      margin-bottom: 1.2rem;
    }
    .form-group { display: flex; flex-direction: column; gap: .4rem; }
    .form-group.full { grid-column: 1 / -1; }

    label {
      font-size: .82rem;
      font-weight: 600;
      color: var(--text);
    }
    input, textarea {
      border: 1px solid var(--border);
      border-radius: 6px;
      padding: .65rem .9rem;
      font-size: .9rem;
      font-family: inherit;
      color: var(--text);
      background: #fafbfd;
      transition: border-color .2s, box-shadow .2s;
      width: 100%;
    }
    input:focus, textarea:focus {
      outline: none;
      border-color: var(--blue);
      box-shadow: 0 0 0 3px rgba(45,95,166,.12);
      background: var(--white);
    }
    textarea { resize: vertical; min-height: 150px; }

    .btn-send {
      background: var(--blue);
      color: var(--white);
      border: none;
      padding: .8rem 2.4rem;
      border-radius: 6px;
      font-size: .95rem;
      font-weight: 600;
      cursor: pointer;
      float: right;
      transition: background .2s, transform .15s;
    }
    .btn-send:hover { background: var(--blue2); transform: translateY(-1px); }

    /* ── INFO CARD ── */
    .info-card {
      background: var(--light);
      border: 1px solid var(--border);
      border-radius: 10px;
      padding: 2rem;
      box-shadow: 0 4px 20px rgba(0,0,0,.05);
    }
    .info-card h3 {
      font-family: 'Merriweather', serif;
      font-size: 1.1rem;
      color: var(--navy);
      margin-bottom: 1.4rem;
    }
    .info-item {
      display: flex;
      align-items: flex-start;
      gap: .8rem;
      margin-bottom: 1rem;
      font-size: .88rem;
      color: var(--text);
    }
    .info-item i {
      color: var(--blue);
      width: 16px;
      margin-top: 2px;
      flex-shrink: 0;
    }
    .info-item a { color: var(--text); text-decoration: none; }
    .info-item a:hover { color: var(--blue); }

    .social-row {
      display: flex;
      gap: .7rem;
      margin-top: 1.5rem;
    }
    .social-row a {
      width: 36px; height: 36px;
      border: 1px solid var(--border);
      border-radius: 6px;
      display: flex; align-items: center; justify-content: center;
      color: var(--muted);
      font-size: .85rem;
      text-decoration: none;
      transition: background .2s, color .2s;
    }
    .social-row a:hover { background: var(--blue); color: var(--white); border-color: var(--blue); }

    /* ── FOOTER ── */
    footer {
      background: var(--star-bg);
      color: #c8d6ea;
      padding: 3.5rem 3rem 2rem;
      position: relative;
      overflow: hidden;
    }
    /* Starfield */
    footer::before {
      content: '';
      position: absolute; inset: 0;
      background-image:
        radial-gradient(1px 1px at 10% 20%, rgba(255,255,255,.6) 0%, transparent 100%),
        radial-gradient(1px 1px at 30% 60%, rgba(255,255,255,.5) 0%, transparent 100%),
        radial-gradient(1px 1px at 50% 10%, rgba(255,255,255,.7) 0%, transparent 100%),
        radial-gradient(1px 1px at 70% 40%, rgba(255,255,255,.4) 0%, transparent 100%),
        radial-gradient(1px 1px at 85% 75%, rgba(255,255,255,.6) 0%, transparent 100%),
        radial-gradient(1px 1px at 20% 80%, rgba(255,255,255,.5) 0%, transparent 100%),
        radial-gradient(1px 1px at 60% 90%, rgba(255,255,255,.4) 0%, transparent 100%),
        radial-gradient(1px 1px at 90% 15%, rgba(255,255,255,.6) 0%, transparent 100%),
        radial-gradient(1px 1px at 45% 55%, rgba(255,255,255,.3) 0%, transparent 100%),
        radial-gradient(1px 1px at 75% 25%, rgba(255,255,255,.5) 0%, transparent 100%);
      pointer-events: none;
    }

    .footer-grid {
      display: grid;
      grid-template-columns: repeat(5, 1fr);
      gap: 2rem;
      position: relative; z-index: 1;
    }
    .footer-col h4 {
      font-family: 'Merriweather', serif;
      font-size: 1rem;
      color: var(--white);
      margin-bottom: 1.2rem;
    }
    .footer-col ul { list-style: none; }
    .footer-col ul li { margin-bottom: .6rem; }
    .footer-col ul li a {
      color: #a0b4cc;
      text-decoration: none;
      font-size: .85rem;
      transition: color .2s;
    }
    .footer-col ul li a:hover { color: var(--white); }

    .footer-col p {
      font-size: .85rem;
      color: #a0b4cc;
      line-height: 1.6;
    }

    .footer-contact-item {
      display: flex; align-items: center; gap: .5rem;
      font-size: .85rem; color: #a0b4cc;
      margin-bottom: .55rem;
    }
    .footer-contact-item i { color: #5b9bd5; width: 14px; }
    .footer-contact-item a { color: #a0b4cc; text-decoration: none; }
    .footer-contact-item a:hover { color: var(--white); }

    .faq-btn {
      display: inline-block;
      background: #1e9aaa;
      color: var(--white);
      padding: .6rem 1.2rem;
      border-radius: 6px;
      font-size: .85rem;
      font-weight: 600;
      text-decoration: none;
      transition: background .2s;
    }
    .faq-btn:hover { background: #17838f; }

    .footer-bottom {
      margin-top: 2.5rem;
      border-top: 1px solid rgba(255,255,255,.08);
      padding-top: 1.2rem;
      text-align: center;
      font-size: .8rem;
      color: #5a7090;
      position: relative; z-index: 1;
    }

    /* Accessibility buttons */
    .a11y-btns {
      position: fixed;
      top: 80px; right: 16px;
      display: flex; flex-direction: column; gap: .4rem;
      z-index: 200;
    }
    .a11y-btns button {
      width: 36px; height: 36px;
      border: none; border-radius: 6px;
      background: #1e9aaa;
      color: var(--white);
      font-size: .9rem; font-weight: 700;
      cursor: pointer;
      transition: background .2s;
    }
    .a11y-btns button:hover { background: #17838f; }

    /* Ask a Librarian FAB */
    .fab {
      position: fixed;
      bottom: 2rem; right: 2rem;
      background: var(--blue);
      color: var(--white);
      border: none;
      border-radius: 30px;
      padding: .7rem 1.4rem;
      font-size: .85rem;
      font-weight: 600;
      cursor: pointer;
      display: flex; align-items: center; gap: .5rem;
      box-shadow: 0 4px 16px rgba(45,95,166,.4);
      transition: background .2s, transform .2s;
      z-index: 300;
    }
    .fab:hover { background: var(--blue2); transform: translateY(-2px); }

    /* Success message */
    .success-msg {
      display: none;
      background: #d4edda;
      border: 1px solid #b8dfc2;
      color: #2d6a4f;
      border-radius: 6px;
      padding: .9rem 1.2rem;
      margin-top: 1rem;
      font-size: .9rem;
      clear: both;
    }

    @media (max-width: 900px) {
      .contact-wrapper { grid-template-columns: 1fr; }
      .footer-grid { grid-template-columns: repeat(2, 1fr); }
      .nav-links { display: none; }
    }
    @media (max-width: 600px) {
      .form-row { grid-template-columns: 1fr; }
      .footer-grid { grid-template-columns: 1fr; }
      .page-hero { flex-direction: column; gap: .5rem; }
    }
  </style>
</head>
<body>

<!-- NAV -->
<nav>
  <a class="nav-brand" href="index.php">Library</a>
  <ul class="nav-links">
  <li><a href="index.php">Home</a></li>
<li><a href="about.php">About</a></li>
<li><a href="services.php">Services</a></li>
<li><a href="watch.php">Watch and Learn</a></li>
<li><a href="faculty.php">Faculty Members</a></li>
<li><a href="volunteer.php">Volunteer</a></li>
<li><a href="contact.php" class="active">Contact</a></li>
  </ul>
  <div class="nav-lang"><i class="fa-solid fa-globe"></i> AR</div>
</nav>
<!DOCTYPE html><html lang="ar" dir="rtl">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>عن المكتبة | About the Library</title>
  <style>
    :root{
      --navy:#0f2b57;
      --navy-2:#183a74;
      --gold:#d9a441;
      --bg:#f7f4ef;
      --card:#ffffff;
      --text:#1f2937;
      --muted:#6b7280;
      --line:#e7e1d8;
      --shadow:0 12px 30px rgba(15,43,87,.12);
      --radius:24px;
    }
    *{box-sizing:border-box}
    html{scroll-behavior:smooth}
    body{
      margin:0;
      font-family:system-ui,-apple-system,BlinkMacSystemFont,"Segoe UI",Roboto,Arial,sans-serif;
      background:linear-gradient(180deg,#fff 0%, var(--bg) 100%);
      color:var(--text);
      line-height:1.75;
    }
    a{text-decoration:none;color:inherit}
    img{max-width:100%;display:block}
    .container{width:min(1180px,92%);margin-inline:auto}
    .topbar{
      position:sticky;top:0;z-index:50;
      background:rgba(15,43,87,.96);
      backdrop-filter:blur(10px);
      color:#fff;
      box-shadow:0 8px 24px rgba(0,0,0,.14);
    }
    .topbar .wrap{
      display:flex;align-items:center;justify-content:space-between;gap:16px;
      padding:14px 0;
    }
    .brand{display:flex;align-items:center;gap:12px;font-weight:800}
    .logo{
      width:44px;height:44px;border-radius:14px;display:grid;place-items:center;
      background:linear-gradient(135deg,#fff,#dbe8ff);color:var(--navy);font-weight:900;
      box-shadow:inset 0 0 0 1px rgba(255,255,255,.3)
    }
    .nav{display:flex;flex-wrap:wrap;gap:10px;align-items:center}
    .nav a,.lang-btn{
      padding:9px 14px;border-radius:999px;border:1px solid rgba(255,255,255,.14);
      background:rgba(255,255,255,.08);color:#fff;font-size:14px
    }
    .lang-btn{cursor:pointer}
    .hero{padding:36px 0 18px}
    .hero-card{
      border-radius:30px;overflow:hidden;box-shadow:var(--shadow);
      background:linear-gradient(135deg, rgba(15,43,87,.97), rgba(24,58,116,.92));
      color:#fff;display:grid;grid-template-columns:1.1fr .9fr;min-height:340px
    }
    .hero-content{padding:34px;display:flex;flex-direction:column;justify-content:center;gap:16px}
    .eyebrow{color:#ffd98b;font-weight:800;letter-spacing:.6px;text-transform:uppercase;font-size:13px}
    h1,h2,h3,p{margin:0}
    h1{font-size:clamp(2rem,4vw,3.45rem);line-height:1.12}
    .hero p{color:rgba(255,255,255,.9);max-width:68ch;font-size:1.03rem}
    .hero-actions{display:flex;flex-wrap:wrap;gap:12px;margin-top:6px}
    .btn{
      display:inline-flex;align-items:center;justify-content:center;min-height:48px;
      padding:0 18px;border-radius:14px;font-weight:800;border:1px solid transparent;
      transition:.2s ease
    }
    .btn:hover{transform:translateY(-1px)}
    .btn.primary{background:#fff;color:var(--navy)}
    .btn.secondary{background:transparent;color:#fff;border-color:rgba(255,255,255,.3)}
    .hero-visual{
      background:
        linear-gradient(0deg, rgba(15,43,87,.18), rgba(15,43,87,.18)),
        url('https://images.unsplash.com/photo-1505664063603-28e48ca204eb?auto=format&fit=crop&w=1400&q=80') center/cover no-repeat;
      min-height:300px
    }
    section{padding:18px 0}
    .section-title{margin-bottom:18px}
    .section-title h2{font-size:clamp(1.5rem,2vw,2.1rem);color:var(--navy)}
    .section-title .sub{margin-top:8px;color:var(--muted);font-size:.98rem}
    .grid-3{display:grid;grid-template-columns:repeat(3,1fr);gap:18px}
    .grid-2{display:grid;grid-template-columns:repeat(2,1fr);gap:18px}
    .card{
      background:var(--card);border:1px solid var(--line);border-radius:var(--radius);
      box-shadow:0 8px 20px rgba(0,0,0,.04);padding:22px
    }
    .card h3{color:var(--navy);margin-bottom:8px;font-size:1.15rem}
    .card p{color:var(--muted)}
    .icon{
      width:46px;height:46px;border-radius:14px;display:grid;place-items:center;
      background:linear-gradient(135deg,#eef4ff,#dfe9ff);color:var(--navy);margin-bottom:14px;font-size:22px;font-weight:800
    }
    .history{display:grid;grid-template-columns:.95fr 1.05fr;gap:18px;align-items:center}
    .history img,.story-img{
      width:100%;height:280px;object-fit:cover;border-radius:24px;box-shadow:var(--shadow)
    }
    .stack{display:grid;gap:18px}
    .muted{color:var(--muted)}
    ul.clean{margin:10px 0 0;padding:0 18px 0 0;color:var(--muted)}
    .cta-banner{
      background:linear-gradient(135deg,#0f2b57,#183a74);
      color:#fff;
      border-radius:30px;
      padding:26px;
      box-shadow:var(--shadow);
      display:flex;
      align-items:center;
      justify-content:space-between;
      gap:18px;
      flex-wrap:wrap
    }
    .cta-banner p{color:rgba(255,255,255,.88);max-width:75ch}
    .newsletter{
      background:linear-gradient(135deg,#fff, #f7f9ff)
    }
    .subscribe{display:flex;gap:10px;flex-wrap:wrap;margin-top:14px}
    input[type="email"]{
      flex:1 1 260px;min-height:52px;border-radius:14px;border:1px solid #d8deea;padding:0 16px;
      font-size:1rem;outline:none;background:#fff
    }
    input[type="email"]:focus{border-color:var(--navy);box-shadow:0 0 0 4px rgba(15,43,87,.08)}
    .footer{
      margin-top:26px;background:linear-gradient(180deg, #0f2b57, #0a2145);color:#fff;padding:22px 0 14px
    }
    .footer .small{color:rgba(255,255,255,.78);font-size:.95rem}
    .footer-links{display:flex;gap:16px;flex-wrap:wrap;margin-top:10px}
    .footer-links a{color:#fff;opacity:.9}
    .rtl{direction:rtl;text-align:right}
    .ltr{direction:ltr;text-align:left}
    @media (max-width: 900px){
      .hero-card,.history,.grid-3,.grid-2{grid-template-columns:1fr}
      .topbar .wrap{flex-direction:column;align-items:flex-start}
      .nav{justify-content:flex-start}
    }
  </style>
</head>
<body>
  <header class="topbar">
    <div class="container wrap">
      <div class="brand">
 
  </header>  <main class="container">
    <section class="hero">
      <div class="hero-card">
        <div class="hero-content rtl">
          <div class="eyebrow" id="eyebrow">عن المكتبة</div>
          <h1 id="heroTitle">مساحة أكاديمية تفتح لك أبواب المعرفة والبحث والخدمة</h1>
          <p id="heroDesc">تقدم المكتبة مصادر معلومات متنوعة، وخدمات دعم أكاديمي، وبيئة هادئة تساعد الطلاب والباحثين على الوصول السريع إلى المعرفة وتنظيمها والاستفادة منها بكفاءة.</p>
          <div class="hero-actions">
            <a class="btn primary" href="#contact" id="heroBtn1">تواصل معنا</a>
            <a class="btn secondary" href="#newsletter" id="heroBtn2">اشترك في النشرة</a>
          </div>
        </div>
        <div class="hero-visual" aria-hidden="true"></div>
      </div>
    </section>
    <section id="history">
  <div class="section-title rtl">
    <h2 id="historyTitle">تاريخ المكتبة</h2>
    <div class="sub" id="historySub">نبذة تاريخية عن المكتبة ودورها في خدمة التعلم والبحث العلمي عبر السنوات.</div>
  </div>
  <div class="history">
    <img src="https://images.unsplash.com/photo-1521587760476-6c12a4b040da?auto=format&fit=crop&w=1200&q=80" alt="Library interior" />
    <div class="card rtl stack">
      <p id="historyP1">منذ تأسيسها، كانت المكتبة مركزًا معرفيًا مهمًا يخدم الطلبة وأعضاء هيئة التدريس والباحثين. وقد تطورت خدماتها تدريجيًا لتواكب احتياجات المجتمع الأكاديمي، فجمعت بين المصادر الورقية والمصادر الرقمية في بيئة منظمة وهادئة.</p>
      <p id="historyP2">كما عملت المكتبة على تعزيز الوصول إلى المعرفة، ودعم مهارات البحث، وتوفير أدوات تساعد المستخدمين على الاستفادة من المعلومات بطريقة فعالة وآمنة وسهلة.</p>
    </div>
  </div>
</section>

<section id="mission">
  <div class="section-title rtl">
    <h2 id="missionTitle">الرسالة والرؤية والهدف</h2>
    <div class="sub" id="missionSub">ثلاثة عناصر أساسية توضّح اتجاه المكتبة ودورها.</div>
  </div>
  <div class="grid-3">
    <div class="card rtl">
      <div class="icon">📘</div>
      <h3 id="missionCardTitle">الرسالة</h3>
      <p id="missionCardDesc">دعم التعليم والبحث وتنظيم المعرفة من خلال توفير مصادر وخدمات معلومات عالية الجودة.</p>
    </div>
    <div class="card rtl">
      <div class="icon">🎯</div>
      <h3 id="visionCardTitle">الرؤية</h3>
      <p id="visionCardDesc">أن تكون المكتبة نموذجًا أكاديميًا متميزًا في دعم الطلاب والباحثين وتيسير الوصول إلى المعلومات.</p>
    </div>
    <div class="card rtl">
      <div class="icon">⭐</div>
      <h3 id="goalCardTitle">الهدف</h3>
      <ul class="clean" id="goalList">
        <li>دعم البحث العلمي.</li>
        <li>توفير مصادر معرفية متنوعة.</li>
        <li>نشر الثقافة المعلوماتية.</li>
        <li>تعزيز الوصول الرقمي للمعرفة.</li>
      </ul>
    </div>
  </div>
</section>

<section id="contact">
  <div class="cta-banner rtl">
    <div>
      <h2 id="contactTitle">تواصل معنا</h2>
      <p id="contactDesc">إذا كانت لديك أسئلة أو تحتاج إلى دعم أو ترغب في معرفة المزيد عن خدمات المكتبة، يمكنك الانتقال مباشرة إلى صفحة التواصل.</p>
    </div>
    <a class="btn primary" href="contact.php" id="contactBtn">اذهب إلى صفحة التواصل</a>
  </div>
</section>



<section id="newsletter">
  <div class="card newsletter rtl">
    <div class="section-title" style="margin-bottom:8px">
      <h2 id="newsletterTitle">النشرة البريدية</h2>
      <div class="sub" id="newsletterSub">اشترك لتصلك التحديثات الخاصة بالمكتبة والفعاليات والخدمات الجديدة.</div>
    </div>
    <form class="subscribe" onsubmit="event.preventDefault(); alert(document.documentElement.lang === 'ar' ? 'تم الاشتراك بنجاح!' : 'Subscribed successfully!');">
      <input type="email" id="emailInput" placeholder="أدخل بريدك الإلكتروني" required />
      <button class="btn primary" type="submit" id="subscribeBtn" style="min-width:160px">اشتراك</button>
    </form>
  </div>
</section>

<section id="policy">
  <div class="section-title rtl">
    <h2 id="policyTitle">سياسة الخصوصية وقواعد استخدام المكتبة</h2>
    <div class="sub" id="policySub">معلومات مختصرة وواضحة للحفاظ على الخصوصية وتنظيم الاستخدام.</div>
  </div>
  <div class="grid-2">
    <div class="card rtl">
      <div class="icon">🔒</div>
      <h3 id="privacyTitle">سياسة الخصوصية</h3>
      <p id="privacyDesc">نحترم خصوصيتك ونلتزم بحماية معلوماتك الشخصية عند استخدام الموقع أو الخدمات الرقمية المرتبطة بالمكتبة.</p>
    </div>
    <div class="card rtl">
      <div class="icon">📚</div>
      <h3 id="rulesTitle">قواعد استخدام المكتبة</h3>
      <p id="rulesDesc">يُتوقع من مستخدمي المكتبة الالتزام بالهدوء، واحترام الآخرين، والمحافظة على البيئة التعليمية داخل المكتبة.</p>
    </div>
  </div>
</section>

  </main>  <script>
    const translations = {
      ar: {
        dir: 'rtl',
        brandTitle: 'مكتبة الجامعة',
        brandSub: 'صفحة تعريفية بالمكتبة',
        navHistory: 'تاريخ المكتبة',
        navMission: 'الرسالة والرؤية',
        navContact: 'تواصل معنا',
        navDiscover: 'ساعد الآخرين في اكتشاف موقعنا',
        navNewsletter: 'النشرة',
        navPolicy: 'السياسات',
        eyebrow: 'عن المكتبة',
        heroTitle: 'مساحة أكاديمية تفتح لك أبواب المعرفة والبحث والخدمة',
        heroDesc: 'تقدم المكتبة مصادر معلومات متنوعة، وخدمات دعم أكاديمي، وبيئة هادئة تساعد الطلاب والباحثين على الوصول السريع إلى المعرفة وتنظيمها والاستفادة منها بكفاءة.',
        heroBtn1: 'تواصل معنا',
        heroBtn2: 'اشترك في النشرة',
        historyTitle: 'تاريخ المكتبة',
        historySub: 'نبذة تاريخية عن المكتبة ودورها في خدمة التعلم والبحث العلمي عبر السنوات.',
        historyP1: 'منذ تأسيسها، كانت المكتبة مركزًا معرفيًا مهمًا يخدم الطلبة وأعضاء هيئة التدريس والباحثين. وقد تطورت خدماتها تدريجيًا لتواكب احتياجات المجتمع الأكاديمي، فجمعت بين المصادر الورقية والمصادر الرقمية في بيئة منظمة وهادئة.',
        historyP2: 'كما عملت المكتبة على تعزيز الوصول إلى المعرفة، ودعم مهارات البحث، وتوفير أدوات تساعد المستخدمين على الاستفادة من المعلومات بطريقة فعالة وآمنة وسهلة.',
        missionTitle: 'الرسالة والرؤية والهدف',
        missionSub: 'ثلاثة عناصر أساسية توضّح اتجاه المكتبة ودورها.',
        missionCardTitle: 'الرسالة',
        missionCardDesc: 'دعم التعليم والبحث وتنظيم المعرفة من خلال توفير مصادر وخدمات معلومات عالية الجودة.',
        visionCardTitle: 'الرؤية',
        visionCardDesc: 'أن تكون المكتبة نموذجًا أكاديميًا متميزًا في دعم الطلاب والباحثين وتيسير الوصول إلى المعلومات.',
        goalCardTitle: 'الهدف',
        goalList: ['دعم البحث العلمي.', 'توفير مصادر معرفية متنوعة.', 'نشر الثقافة المعلوماتية.', 'تعزيز الوصول الرقمي للمعرفة.'],
        contactTitle: 'تواصل معنا',
        contactDesc: 'إذا كانت لديك أسئلة أو تحتاج إلى دعم أو ترغب في معرفة المزيد عن خدمات المكتبة، يمكنك الانتقال مباشرة إلى صفحة التواصل.',
        contactBtn: 'اذهب إلى صفحة التواصل',
        discoverTitle: 'ساعد الآخرين في اكتشاف موقعنا',
        discoverSub: 'شارك الموقع مع زملائك وساعدهم في الوصول إلى خدمات المكتبة والموارد المتاحة.',
        discoverDesc: 'يمكنك تعريف الآخرين بالمكتبة، وإرشادهم إلى الأقسام المهمة، وإخبارهم عن الخدمات الرقمية، والنشرات، والفعاليات الأكاديمية التي قد تفيدهم.',
        newsletterTitle: 'النشرة البريدية',
        newsletterSub: 'اشترك لتصلك التحديثات الخاصة بالمكتبة والفعاليات والخدمات الجديدة.',
        emailInput: 'أدخل بريدك الإلكتروني',
        subscribeBtn: 'اشتراك',
        policyTitle: 'سياسة الخصوصية وقواعد استخدام المكتبة',
        policySub: 'معلومات مختصرة وواضحة للحفاظ على الخصوصية وتنظيم الاستخدام.',
        privacyTitle: 'سياسة الخصوصية',
        privacyDesc: 'نحترم خصوصيتك ونلتزم بحماية معلوماتك الشخصية عند استخدام الموقع أو الخدمات الرقمية المرتبطة بالمكتبة.',
        rulesTitle: 'قواعد استخدام المكتبة',
        rulesDesc: 'يُتوقع من مستخدمي المكتبة الالتزام بالهدوء، واحترام الآخرين، والمحافظة على البيئة التعليمية داخل المكتبة.',
        footerTitle: 'مكتبة الجامعة',
        footerDesc: 'صفحة تعريفية منظمة للمكتبة، تجمع بين التاريخ والخدمات والسياسات ووسائل التواصل.',
        footerLink1: 'تاريخ المكتبة',
        footerLink2: 'الرسالة والرؤية',
        footerLink3: 'النشرة البريدية',
        langBtn: 'EN'
      },
      en: {
        dir: 'ltr',
        brandTitle: 'University Library',
        brandSub: 'Library profile page',
        navHistory: 'Library History',
        navMission: 'Mission & Vision',
        navContact: 'Contact Us',
        navDiscover: 'Help others discover our site',
        navNewsletter: 'Newsletter',
        navPolicy: 'Policies',
        eyebrow: 'About the Library',
        heroTitle: 'An academic space that opens the doors to knowledge, research, and service',
        heroDesc: 'The library offers diverse information resources, academic support services, and a quiet environment that helps students and researchers access, organize, and use knowledge efficiently.',
        heroBtn1: 'Contact Us',
        heroBtn2: 'Subscribe',
        historyTitle: 'Library History',
        historySub: 'A brief historical overview of the library and its role in supporting learning and research over the years.',
        historyP1: 'Since its founding, the library has served as an important knowledge hub for students, faculty members, and researchers. Its services have evolved gradually to meet academic needs, combining print and digital resources in an organized and calm environment.',
        historyP2: 'The library has also worked to improve access to knowledge, support research skills, and provide tools that help users benefit from information in an effective, safe, and easy way.',
        missionTitle: 'Mission, Vision, and Goal',
        missionSub: 'Three key elements that define the library’s direction and role.',
        missionCardTitle: 'Mission',
        missionCardDesc: 'To support education, research, and knowledge organization by providing high-quality information resources and services.',
        visionCardTitle: 'Vision',
        visionCardDesc: 'To be a distinguished academic model in supporting students and researchers and facilitating access to information.',
        goalCardTitle: 'Goal',
        goalList: ['Support academic research.', 'Provide diverse knowledge resources.', 'Promote information literacy.', 'Enhance digital access to knowledge.'],
        contactTitle: 'Contact Us',
        contactDesc: 'If you have questions, need support, or would like to learn more about library services, you can go directly to the contact page.',
        contactBtn: 'Go to Contact Page',
        discoverTitle: 'Help Others Discover Our Site',
        discoverSub: 'Share the site with your colleagues and help them access library services and available resources.',
        discoverDesc: 'You can introduce others to the library, guide them to important sections, and tell them about digital services, newsletters, and academic events that may benefit them.',
        newsletterTitle: 'Newsletter',
        newsletterSub: 'Subscribe to receive updates about the library, events, and new services.',
        emailInput: 'Enter your email',
        subscribeBtn: 'Subscribe',
        policyTitle: 'Privacy Policy and Library Usage Rules',
        policySub: 'Clear and concise information to protect privacy and organize use.',
        privacyTitle: 'Privacy Policy',
        privacyDesc: 'We respect your privacy and are committed to protecting your personal information when using the website or digital services related to the library.',
        rulesTitle: 'Library Usage Rules',
        rulesDesc: 'Users of the library are expected to maintain quiet, respect others, and preserve the educational environment inside the library.',
        footerTitle: 'University Library',
        footerDesc: 'A structured library profile page that combines history, services, policies, and contact options.',
        footerLink1: 'Library History',
        footerLink2: 'Mission & Vision',
        footerLink3: 'Newsletter',
        langBtn: 'AR'
      }
    };

    const els = {
      brandTitle: document.getElementById('brandTitle'),
      brandSub: document.getElementById('brandSub'),
      navHistory: document.getElementById('navHistory'),
      navMission: document.getElementById('navMission'),
      navContact: document.getElementById('navContact'),
      navDiscover: document.getElementById('navDiscover'),
      navNewsletter: document.getElementById('navNewsletter'),
      navPolicy: document.getElementById('navPolicy'),
      eyebrow: document.getElementById('eyebrow'),
      heroTitle: document.getElementById('heroTitle'),
      heroDesc: document.getElementById('heroDesc'),
      heroBtn1: document.getElementById('heroBtn1'),
      heroBtn2: document.getElementById('heroBtn2'),
      historyTitle: document.getElementById('historyTitle'),
      historySub: document.getElementById('historySub'),
      historyP1: document.getElementById('historyP1'),
      historyP2: document.getElementById('historyP2'),
      missionTitle: document.getElementById('missionTitle'),
      missionSub: document.getElementById('missionSub'),
      missionCardTitle: document.getElementById('missionCardTitle'),
      missionCardDesc: document.getElementById('missionCardDesc'),
      visionCardTitle: document.getElementById('visionCardTitle'),
      visionCardDesc: document.getElementById('visionCardDesc'),
      goalCardTitle: document.getElementById('goalCardTitle'),
      goalList: document.getElementById('goalList'),
      contactTitle: document.getElementById('contactTitle'),
      contactDesc: document.getElementById('contactDesc'),
      contactBtn: document.getElementById('contactBtn'),
      discoverTitle: document.getElementById('discoverTitle'),
      discoverSub: document.getElementById('discoverSub'),
      discoverDesc: document.getElementById('discoverDesc'),
      newsletterTitle: document.getElementById('newsletterTitle'),
      newsletterSub: document.getElementById('newsletterSub'),
      emailInput: document.getElementById('emailInput'),
      subscribeBtn: document.getElementById('subscribeBtn'),
      policyTitle: document.getElementById('policyTitle'),
      policySub: document.getElementById('policySub'),
      privacyTitle: document.getElementById('privacyTitle'),
      privacyDesc: document.getElementById('privacyDesc'),
      rulesTitle: document.getElementById('rulesTitle'),
      rulesDesc: document.getElementById('rulesDesc'),
      footerTitle: document.getElementById('footerTitle'),
      footerDesc: document.getElementById('footerDesc'),
      footerLink1: document.getElementById('footerLink1'),
      footerLink2: document.getElementById('footerLink2'),
      footerLink3: document.getElementById('footerLink3'),
      langBtn: document.getElementById('langBtn')
    };

    function setLanguage(lang){
      const t = translations[lang];
      document.documentElement.lang = lang;
      document.documentElement.dir = t.dir;
      document.body.className = lang === 'ar' ? 'rtl' : 'ltr';
      els.brandTitle.textContent = t.brandTitle;
      els.brandSub.textContent = t.brandSub;
      els.navHistory.textContent = t.navHistory;
      els.navMission.textContent = t.navMission;
      els.navContact.textContent = t.navContact;
      els.navDiscover.textContent = t.navDiscover;
      els.navNewsletter.textContent = t.navNewsletter;
      els.navPolicy.textContent = t.navPolicy;
      els.eyebrow.textContent = t.eyebrow;
      els.heroTitle.textContent = t.heroTitle;
      els.heroDesc.textContent = t.heroDesc;
      els.heroBtn1.textContent = t.heroBtn1;
      els.heroBtn2.textContent = t.heroBtn2;
      els.historyTitle.textContent = t.historyTitle;
      els.historySub.textContent = t.historySub;
      els.historyP1.textContent = t.historyP1;
      els.historyP2.textContent = t.historyP2;
      els.missionTitle.textContent = t.missionTitle;
      els.missionSub.textContent = t.missionSub;
      els.missionCardTitle.textContent = t.missionCardTitle;
      els.missionCardDesc.textContent = t.missionCardDesc;
      els.visionCardTitle.textContent = t.visionCardTitle;
      els.visionCardDesc.textContent = t.visionCardDesc;
      els.goalCardTitle.textContent = t.goalCardTitle;
      els.goalList.innerHTML = t.goalList.map(item => `<li>${item}</li>`).join('');
      els.contactTitle.textContent = t.contactTitle;
      els.contactDesc.textContent = t.contactDesc;
      els.contactBtn.textContent = t.contactBtn;
      els.discoverTitle.textContent = t.discoverTitle;
      els.discoverSub.textContent = t.discoverSub;
      els.discoverDesc.textContent = t.discoverDesc;
      els.newsletterTitle.textContent = t.newsletterTitle;
      els.newsletterSub.textContent = t.newsletterSub;
      els.emailInput.placeholder = t.emailInput;
      els.subscribeBtn.textContent = t.subscribeBtn;
      els.policyTitle.textContent = t.policyTitle;
      els.policySub.textContent = t.policySub;
      els.privacyTitle.textContent = t.privacyTitle;
      els.privacyDesc.textContent = t.privacyDesc;
      els.rulesTitle.textContent = t.rulesTitle;
      els.rulesDesc.textContent = t.rulesDesc;
      els.footerTitle.textContent = t.footerTitle;
      els.footerDesc.textContent = t.footerDesc;
      els.footerLink1.textContent = t.footerLink1;
      els.footerLink2.textContent = t.footerLink2;
      els.footerLink3.textContent = t.footerLink3;
      els.langBtn.textContent = t.langBtn;
    }

    setLanguage('ar');
    els.langBtn.addEventListener('click', () => {
      const next = document.documentElement.lang === 'ar' ? 'en' : 'ar';
      setLanguage(next);
    });
  </script><?php render_botpress_webchat(); ?></body>
</html>



<a href="index.php">⬅ Back to Home</a>

</body>
</html>
