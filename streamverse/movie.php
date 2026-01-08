<?php
// movie.php
require_once __DIR__ . '/includes/db.php';
require_once __DIR__ . '/includes/functions.php';

$id = isset($_GET['id']) ? (int)$_GET['id'] : 0;
if ($id <= 0) {
    header('Location: /streamverse/index.php');
    exit;
}

$stmt = $pdo->prepare("SELECT * FROM movies WHERE id = :id LIMIT 1");
$stmt->execute([':id' => $id]);
$movie = $stmt->fetch();

if (!$movie) {
    header('Location: /streamverse/index.php');
    exit;
}
?>
<!doctype html>
<html lang="en">
<head>
  <meta charset="utf-8">
  <title><?= esc($movie['title']) ?> — Stream Verse</title>
  <meta name="viewport" content="width=device-width,initial-scale=1">
  <link rel="stylesheet" href="/streamverse/assets/style.css">
</head>
<body>
  <header class="nav">
    <div class="logo"><div class="mark">STREAM VERSE</div></div>
    <div class="actions">
      <a class="search" href="/streamverse/index.php">Home</a>
      <?php if (is_logged_in()): ?>
        <a class="search" href="/streamverse/admin.php">Admin</a>
        <a class="search" href="/streamverse/logout.php">Logout</a>
      <?php else: ?>
        <a class="search" href="/streamverse/login.php">Login</a>
      <?php endif; ?>
    </div>
  </header>

  <main class="container" style="margin-top:100px">
    <div style="display:flex;gap:20px;align-items:flex-start;flex-wrap:wrap">
      <div style="width:260px">
        <img src="<?= esc($movie['poster_svg']) ?>" alt="<?= esc($movie['title']) ?> poster" style="width:100%;border-radius:8px">
      </div>
      <div style="flex:1">
        <h2><?= esc($movie['title']) ?></h2>
        <p style="color:#ddd"><?= nl2br(esc($movie['description'])) ?></p>
        <div style="margin-top:18px">
          <button class="btn play" onclick="alert('Demo only — no playback')">▶ Play</button>
          <a href="/streamverse/index.php" style="margin-left:12px" class="btn more">Back</a>
        </div>
      </div>
    </div>
  </main>

  <footer>
    <div style="max-width:1100px;margin:0 auto">Stream Verse demo</div>
  </footer>
</body>
</html>
