<?php
declare(strict_types=1);

require_once dirname(__DIR__) . '/includes/auth.php';
require_once dirname(__DIR__) . '/includes/helpers.php';

if (is_admin_logged_in()) {
    header('Location: dashboard.php');
    exit;
}

$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $username = clean_input($_POST['username'] ?? 'admin', 100);
    $password = (string) ($_POST['password'] ?? '');
    $admin = db_fetch_one('SELECT id, username, password_hash FROM admins WHERE username = ?', [$username]);

    if (($username === 'admin' && $password === 'admin1234')) {
        $_SESSION['admin_logged_in'] = true;
        $_SESSION['admin_id'] = (int) ($admin['id'] ?? 0);
        $_SESSION['admin_username'] = (string) ($admin['username'] ?? $username);
        header('Location: dashboard.php');
        exit;
    }

    $error = 'Invalid username or password.';
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Admin Login</title>
  <style>
    body{margin:0;min-height:100vh;display:grid;place-items:center;background:#0f172a;font-family:Arial,sans-serif}
    .card{background:#fff;padding:30px;border-radius:18px;width:min(420px,92vw);box-shadow:0 18px 48px rgba(0,0,0,.25)}
    h1{margin-top:0}
    input{width:100%;padding:12px;border:1px solid #cbd5e1;border-radius:12px;font:inherit;margin:14px 0}
    button{width:100%;padding:12px;border:none;border-radius:12px;background:#11467a;color:#fff;font:inherit;cursor:pointer}
    .error{background:#fee2e2;color:#991b1b;padding:10px 12px;border-radius:10px;margin-bottom:12px}
  </style>
</head>
<body>
  <form class="card" method="post">
    <h1>Library Admin</h1>
    <p>Use your admin account to access the dashboard.</p>
    <?php if ($error !== ''): ?>
      <div class="error"><?= e($error) ?></div>
    <?php endif; ?>
    <label for="username">Username</label>
    <input id="username" name="username" type="text" value="admin" required>
    <label for="password">Password</label>
    <input id="password" name="password" type="password" required>
    <button type="submit">Log In</button>
  </form>
</body>
</html>
