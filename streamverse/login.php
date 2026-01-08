<?php
// login.php
require_once __DIR__ . '/includes/db.php';
require_once __DIR__ . '/includes/functions.php';

$err = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $username = $_POST['username'] ?? '';
    $password = $_POST['password'] ?? '';

    $stmt = $pdo->prepare("SELECT id, username, password_hash FROM users WHERE username = :u LIMIT 1");
    $stmt->execute([':u' => $username]);
    $user = $stmt->fetch();

    if ($user && password_verify($password, $user['password_hash'])) {
        // login success
        session_regenerate_id(true);
        $_SESSION['user_id'] = $user['id'];
        $_SESSION['username'] = $user['username'];
        header('Location: /streamverse/admin.php');
        exit;
    } else {
        $err = 'Invalid username or password';
    }
}
?>
<!doctype html>
<html lang="en">
<head>
  <meta charset="utf-8">
  <title>Login — Stream Verse</title>
  <meta name="viewport" content="width=device-width,initial-scale=1">
  <link rel="stylesheet" href="/streamverse/assets/style.css">
</head>
<body>
  <header class="nav">
    <div class="logo"><div class="mark">STREAM VERSE</div></div>
  </header>

  <main class="container" style="margin-top:100px">
    <div class="form-card" style="max-width:520px;margin:0 auto">
      <h2>Login</h2>
      <?php if ($err): ?>
        <div style="color:#ffb3b3;margin-bottom:12px"><?= esc($err) ?></div>
      <?php endif; ?>
      <form method="post" action="login.php">
        <div class="form-row">
          <label>Username</label>
          <input class="input" name="username" required>
        </div>
        <div class="form-row">
          <label>Password</label>
          <input type="password" class="input" name="password" required>
        </div>
        <div class="form-row">
          <button class="btn-primary" type="submit">Login</button>
        </div>
      </form>
      <div style="color:#777">Admin default: <strong>admin</strong> / <strong>admin123</strong></div>
    </div>
  </main>
</body>
</html>
