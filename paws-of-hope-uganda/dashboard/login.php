<?php
require_once __DIR__ . '/auth.php';

$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $username = trim($_POST['username'] ?? '');
    $password = $_POST['password'] ?? '';

    if (attempt_login($username, $password)) {
        header('Location: index.php');
        exit;
    }
    $error = 'Incorrect username or password. Please try again.';
}

if (is_logged_in()) {
    header('Location: index.php');
    exit;
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Sign In — Paws of Hope Uganda Dashboard</title>
<link rel="preconnect" href="https://fonts.googleapis.com">
<link href="https://fonts.googleapis.com/css2?family=Fraunces:wght@600;700&family=Inter:wght@400;500;600&display=swap" rel="stylesheet">
<style>
  :root{ --deepblue:#1E3A5F; --deepblue2:#142a47; --orange:#F4A261; --orange2:#e08b45; --lightgray:#F5F5F5; }
  *{box-sizing:border-box;}
  body{
    margin:0; min-height:100vh; display:flex; align-items:center; justify-content:center;
    font-family:'Inter', sans-serif; background:linear-gradient(135deg, var(--deepblue), var(--deepblue2));
    padding:24px;
  }
  .card{
    background:#fff; border-radius:24px; padding:40px; width:100%; max-width:380px;
    box-shadow:0 30px 60px rgba(0,0,0,0.25);
  }
  .logo{ font-family:'Fraunces', serif; font-weight:700; font-size:22px; color:var(--deepblue); margin-bottom:4px; display:flex; align-items:center; gap:8px; }
  .subtitle{ font-size:13px; color:#6b7280; margin-bottom:28px; }
  label{ display:block; font-size:13px; font-weight:600; color:#374151; margin-bottom:6px; }
  input{
    width:100%; padding:12px 14px; border:1px solid #e2e2e2; border-radius:12px;
    font-size:14px; margin-bottom:18px; outline:none; transition:border-color .2s ease;
  }
  input:focus{ border-color:var(--orange); }
  button{
    width:100%; background:var(--orange); color:var(--deepblue2); font-weight:700;
    font-size:15px; padding:13px; border:none; border-radius:12px; cursor:pointer;
    transition:background .2s ease;
  }
  button:hover{ background:var(--orange2); }
  .error{
    background:#fef2f2; color:#b91c1c; font-size:13px; padding:10px 14px;
    border-radius:10px; margin-bottom:18px;
  }
  .hint{ margin-top:20px; font-size:12px; color:#9ca3af; text-align:center; line-height:1.6; }
</style>
</head>
<body>
  <div class="card">
    <div class="logo">🐾 Paws of Hope Uganda</div>
    <div class="subtitle">Owner Dashboard — sign in to manage site images</div>

    <?php if ($error): ?>
      <div class="error"><?= htmlspecialchars($error) ?></div>
    <?php endif; ?>

    <form method="post" action="login.php" novalidate>
      <label for="username">Username</label>
      <input type="text" id="username" name="username" autocomplete="username" required autofocus>

      <label for="password">Password</label>
      <input type="password" id="password" name="password" autocomplete="current-password" required>

      <button type="submit">Sign In</button>
    </form>

    <p class="hint">Default login is <strong>admin</strong> / <strong>PawsOfHope2026</strong>.<br>Change this in config.php before going live.</p>
  </div>
</body>
</html>
