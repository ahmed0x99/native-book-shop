<?php require_once __DIR__ . '/includes/botpress.php'; ?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Library Services</title>

<link href="https://fonts.googleapis.com/css2?family=Cairo:wght@400;600;700&display=swap" rel="stylesheet">

<style>
*{
  margin:0;
  padding:0;
  box-sizing:border-box;
  font-family:'Cairo', sans-serif;
}

body{
  background:#f5f7fb;
  color:#1f2937;
}

/* NAV */
nav{
  background:#1a2e4a;
  padding:15px 30px;
  display:flex;
  justify-content:space-between;
  color:#fff;
}

nav a{
  color:#fff;
  text-decoration:none;
  margin-left:15px;
}

/* HERO */
.hero{
  height:50vh;
  background:url('https://images.unsplash.com/photo-1521587760476-6c12a4b040da') center/cover;
  display:flex;
  align-items:center;
  justify-content:center;
  color:#fff;
  text-align:center;
}

.hero h1{
  font-size:40px;
  background:rgba(0,0,0,0.5);
  padding:15px 25px;
  border-radius:10px;
}

/* SERVICES */
.container{
  max-width:1200px;
  margin:auto;
  padding:50px 20px;
}

.grid{
  display:grid;
  grid-template-columns:repeat(3,1fr);
  gap:25px;
}

.card{
  background:#fff;
  border-radius:15px;
  overflow:hidden;
  box-shadow:0 10px 25px rgba(0,0,0,0.1);
  transition:0.3s;
}

.card:hover{
  transform:translateY(-10px);
}

.card img{
  width:100%;
  height:180px;
  object-fit:cover;
}

.card-content{
  padding:20px;
}

.card h3{
  color:#1d4e8f;
  margin-bottom:10px;
}

.card p{
  font-size:14px;
  color:#555;
}

/* BUTTON */
.btn{
  display:inline-block;
  margin-top:10px;
  padding:8px 15px;
  background:#1d4e8f;
  color:#fff;
  border-radius:8px;
  text-decoration:none;
}

/* FOOTER */
footer{
  background:#1a2e4a;
  color:#fff;
  text-align:center;
  padding:20px;
  margin-top:40px;
}

/* RESPONSIVE */
@media(max-width:900px){
  .grid{
    grid-template-columns:1fr 1fr;
  }
}

@media(max-width:600px){
  .grid{
    grid-template-columns:1fr;
  }
}
</style>
</head>

<body>

<nav>
  <div>Library</div>
  <div>
    <a href="index.php">Home</a>
    <a href="about.php">About</a>
    <a href="contact.php">Contact</a>
  </div>
</nav>

<div class="hero">
  <h1>Library Services</h1>
</div>

<div class="container">
  <div class="grid">

    <!-- Service 1 -->
    <div class="card">
      <img src="https://images.unsplash.com/photo-1519682337058-a94d519337bc">
      <div class="card-content">
        <h3>Electronic Access 24/7</h3>
        <p>Access all library resources anytime through digital systems.</p>
      </div>
    </div>

    <!-- Service 2 -->
    <div class="card">
      <img src="https://images.unsplash.com/photo-1454165804606-c3d57bc86b40">
      <div class="card-content">
        <h3>Training & Qualification</h3>
        <p>Workshops and training programs for students and graduates.</p>
      </div>
    </div>

    <!-- Service 3 -->
    <div class="card">
      <img src="https://images.unsplash.com/photo-1524995997946-a1c2e315a42f">
      <div class="card-content">
        <h3>Internal Access</h3>
        <p>Access library resources for students and staff inside campus.</p>
      </div>
    </div>

    <!-- Service 4 -->
    <div class="card">
      <img src="https://images.unsplash.com/photo-1535905748047-14b2415c77d5">
      <div class="card-content">
        <h3>External Borrowing</h3>
        <p>Borrow books for a limited period outside the library.</p>
      </div>
    </div>

    <!-- Service 5 -->
    <div class="card">
      <img src="https://images.unsplash.com/photo-1519389950473-47ba0277781c">
      <div class="card-content">
        <h3>Photocopying</h3>
        <p>Copy academic materials within allowed limits.</p>
      </div>
    </div>

    <!-- Service 6 -->
    <div class="card">
      <img src="https://images.unsplash.com/photo-1503428593586-e225b39bddfe">
      <div class="card-content">
        <h3>Conferences & Seminars</h3>
        <p>Participate in academic events and research discussions.</p>
      </div>
    </div>

    <!-- Service 7 -->
    <div class="card">
      <img src="https://images.unsplash.com/photo-1492724441997-5dc865305da7">
      <div class="card-content">
        <h3>Online Communication</h3>
        <p>Stay connected with library updates and announcements.</p>
      </div>
    </div>

    <!-- Service 8 -->
    <div class="card">
      <img src="https://images.unsplash.com/photo-1516321318423-f06f85e504b3">
      <div class="card-content">
        <h3>Ask a Librarian</h3>
        <p>Get help from library specialists anytime online.</p>
        <a href="#" class="btn">Ask Now</a>
      </div>
    </div>

    <!-- Service 9 -->
    <div class="card">
      <img src="https://images.unsplash.com/photo-1456513080510-7bf3a84b82f8">
      <div class="card-content">
        <h3>Research Support</h3>
        <p>Help in academic research and finding reliable sources.</p>
      </div>
    </div>

  </div>
</div>

<footer>
  <p>© 2026 Library | All Rights Reserved</p>
</footer>

<script>
// Animation on scroll
const cards = document.querySelectorAll(".card");

window.addEventListener("scroll", () => {
  cards.forEach(card => {
    const top = card.getBoundingClientRect().top;
    if(top < window.innerHeight - 50){
      card.style.opacity = "1";
      card.style.transform = "translateY(0)";
    }
  });
});

// initial style
cards.forEach(card => {
  card.style.opacity = "0";
  card.style.transform = "translateY(50px)";
  card.style.transition = "0.5s";
});
</script>
<?php render_botpress_webchat(); ?>
</body>
</html>
