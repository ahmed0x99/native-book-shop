<?php
declare(strict_types=1);

require_once dirname(__DIR__) . '/includes/helpers.php';
require_once dirname(__DIR__) . '/includes/mailer.php';
require_once dirname(__DIR__) . '/includes/botpress.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $senderName = clean_input($_POST['sender_name'] ?? '', 150);
    $senderEmail = filter_var(trim((string) ($_POST['sender_email'] ?? '')), FILTER_VALIDATE_EMAIL) ?: '';
    $subject = clean_input($_POST['subject'] ?? '', 255);
    $message = clean_input($_POST['message'] ?? '', 4000);

    if ($senderName === '' || $senderEmail === '' || $subject === '' || $message === '') {
        json_response([
            'success' => false,
            'message' => 'All contact fields are required.',
        ], 422);
    }

    db_execute(
        'INSERT INTO contact_messages (sender_name, sender_email, subject, message, status) VALUES (?, ?, ?, ?, ?)',
        [$senderName, $senderEmail, $subject, $message, 'unread']
    );

    $mailResult = send_library_admin_mail(
        'Library Contact: ' . $subject,
        '<h2>New Contact Message</h2>'
        . '<p><strong>Sender:</strong> ' . e($senderName) . '</p>'
        . '<p><strong>Email:</strong> ' . e($senderEmail) . '</p>'
        . '<p><strong>Subject:</strong> ' . e($subject) . '</p>'
        . '<p><strong>Message:</strong><br>' . nl2br(e($message)) . '</p>',
        "New Contact Message\n"
        . "Sender: {$senderName}\n"
        . "Email: {$senderEmail}\n"
        . "Subject: {$subject}\n"
        . "Message:\n{$message}"
    );

    json_response([
        'success' => true,
        'message' => $mailResult['success']
            ? 'Message sent successfully.'
            : 'Message saved successfully, but email delivery could not be completed: ' . $mailResult['message'],
        'email_sent' => $mailResult['success'],
        'mail_error' => $mailResult['success'] ? null : $mailResult['message'],
    ], 201);
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0"/>
  <title>Contact Us</title>
  <link href="https://fonts.googleapis.com/css2?family=Merriweather:wght@400;700&family=Open+Sans:wght@400;600&display=swap" rel="stylesheet"/>
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css"/>
  <style>
    *{box-sizing:border-box;margin:0;padding:0}
    :root{--navy:#1a2535;--blue:#2d5fa6;--blue2:#3a6bc4;--light:#f4f6f9;--white:#fff;--border:#d0d8e4;--text:#2c3e50;--muted:#6b7c93;--star-bg:#0d1b2e}
    body{font-family:'Open Sans',sans-serif;color:var(--text);background:var(--white)}
    nav{background:var(--navy);display:flex;align-items:center;justify-content:space-between;padding:0 2rem;height:64px}
    .nav-brand,.nav-links a{color:var(--white);text-decoration:none}
    .nav-brand{font-family:'Merriweather',serif;font-size:1.2rem;font-weight:700}
    .nav-links{display:flex;gap:1.4rem;list-style:none}
    .page-hero{background:linear-gradient(135deg,var(--navy) 0%,#243656 100%);padding:2.5rem 3rem}
    .page-hero h1{color:var(--white);font-family:'Merriweather',serif;font-size:1.8rem}
    .page-hero p{color:#cbd7eb;margin-top:.6rem;max-width:700px}
    .contact-wrapper{max-width:1200px;margin:3rem auto;padding:0 2rem 4rem;display:grid;grid-template-columns:1fr 320px;gap:2.5rem;align-items:start}
    .form-card,.info-card{border:1px solid var(--border);border-radius:14px;box-shadow:0 10px 30px rgba(0,0,0,.06)}
    .form-card{background:var(--white);padding:2.5rem}
    .info-card{background:var(--light);padding:2rem}
    h2,h3{font-family:'Merriweather',serif;color:var(--navy)}
    .form-card p,.info-card p{color:var(--muted)}
    .form-grid{display:grid;gap:1.2rem;margin-top:1.5rem}
    label{display:block;font-size:.85rem;font-weight:600;margin-bottom:.45rem}
    input,textarea{width:100%;border:1px solid var(--border);border-radius:8px;padding:.8rem .95rem;font:inherit;background:#fafbfd}
    textarea{resize:vertical;min-height:160px}
    .btn-send{background:var(--blue);color:var(--white);border:none;padding:.9rem 1.4rem;border-radius:8px;font-weight:600;cursor:pointer}
    .btn-send:hover{background:var(--blue2)}
    .msg{display:none;margin-top:1rem;padding:.9rem 1rem;border-radius:10px}
    .msg.show{display:block}
    .msg.success{background:#dcfce7;color:#166534}
    .msg.error{background:#fee2e2;color:#991b1b}
    .info-list{display:grid;gap:1rem;margin-top:1.2rem}
    .info-item{display:flex;gap:.8rem;align-items:flex-start;color:var(--text)}
    .info-item i{color:var(--blue);margin-top:.15rem}
    @media(max-width:860px){.contact-wrapper{grid-template-columns:1fr}.nav-links{display:none}}
  </style>
</head>
<body>
  <nav>
    <a class="nav-brand" href="../index.php">Library</a>
    <ul class="nav-links">
      <li><a href="./index.php">Home</a></li>
      <li><a href="./about.php">About</a></li>
      <li><a href="./services.php">Services</a></li>
      <li><a href="./projects.php">Projects</a></li>
    </ul>
  </nav>

  <section class="page-hero">
    <h1>Contact the Library</h1>
    <p>Send a message to the library team. Your message is saved in the system and forwarded to the library admin email through PHPMailer.</p>
  </section>

  <main class="contact-wrapper">
    <section class="form-card">
      <h2>Send a Message</h2>
      <p>We review incoming requests and reply through the department’s communication channels.</p>
      <form id="contactForm" class="form-grid">
        <div>
          <label for="senderName">Sender Name</label>
          <input id="senderName" name="sender_name" type="text" required>
        </div>
        <div>
          <label for="senderEmail">Sender Email</label>
          <input id="senderEmail" name="sender_email" type="email" required>
        </div>
        <div>
          <label for="subject">Subject</label>
          <input id="subject" name="subject" type="text" required>
        </div>
        <div>
          <label for="message">Message</label>
          <textarea id="message" name="message" required></textarea>
        </div>
        <div>
          <button class="btn-send" type="submit">Send Message</button>
        </div>
        <div id="contactMessage" class="msg"></div>
      </form>
    </section>

    <aside class="info-card">
      <h3>Library Contact Info</h3>
      <p>The contact form stores your message for staff follow-up and sends an admin notification.</p>
      <div class="info-list">
        <div class="info-item"><i class="fa-solid fa-envelope"></i><span><?= e(library_admin_email()) ?></span></div>
        <div class="info-item"><i class="fa-solid fa-location-dot"></i><span>Department of Library, Information and Archival Studies</span></div>
        <div class="info-item"><i class="fa-solid fa-clock"></i><span>Sunday to Thursday, 9:00 AM to 4:00 PM</span></div>
      </div>
    </aside>
  </main>

  <script>
    document.getElementById('contactForm').addEventListener('submit', async (event) => {
      event.preventDefault();
      const form = event.currentTarget;
      const messageBox = document.getElementById('contactMessage');

      try {
        const response = await fetch('contact.php', {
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
        messageBox.textContent = 'The contact message could not be submitted right now.';
      }
    });
  </script>
  <?php render_botpress_webchat(); ?>
</body>
</html>
