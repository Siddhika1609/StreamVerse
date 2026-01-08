<?php
// admin.php
require_once __DIR__ . '/includes/db.php';
require_once __DIR__ . '/includes/functions.php';
require_login();

$success = '';
$errors = [];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $title = trim($_POST['title'] ?? '');
    $description = trim($_POST['description'] ?? '');
    $poster_svg = trim($_POST['poster_svg'] ?? '');

    if ($title === '') $errors[] = 'Title is required.';
    if ($poster_svg === '') $errors[] = 'Poster (SVG data URL) is required.';

    if (empty($errors)) {
        $stmt = $pdo->prepare("INSERT INTO movies (title, description, poster_svg) VALUES (:title, :desc, :svg)");
        $stmt->execute([
            ':title' => $title,
            ':desc'  => $description,
            ':svg'   => $poster_svg
        ]);
        $success = 'Movie added successfully.';
    }
}

// function to provide small sample SVGs (to auto-fill)
function sample_svg($which) {
    $list = [
        'neon' => "data:image/svg+xml;utf8,<svg xmlns='http://www.w3.org/2000/svg' width='300' height='450'><defs><linearGradient id='g3' x1='0' x2='1'><stop offset='0' stop-color='%2300c6ff'/><stop offset='1' stop-color='%23b800ff'/></linearGradient></defs><rect rx='12' ry='12' width='100%' height='100%' fill='url(%23g3)'/><text x='18' y='60' font-family='Arial' font-weight='700' font-size='22' fill='%23000300'>Neon Edge</text></svg>",
        'horizon' => "data:image/svg+xml;utf8,<svg xmlns='http://www.w3.org/2000/svg' width='300' height='450'><rect rx='12' ry='12' width='100%' height='100%' fill='%231a1a1a'/><circle cx='230' cy='100' r='70' fill='%23ffd166' opacity='0.95'/><text x='18' y='180' font-family='Arial' font-weight='700' font-size='20' fill='%23fff'>Last Horizon</text></svg>"
    ];
    return $list[$which] ?? '';
}
?>
<!doctype html>
<html lang="en">
<head>
  <meta charset="utf-8">
  <title>Admin — Stream Verse</title>
  <meta name="viewport" content="width=device-width,initial-scale=1">
  <link rel="stylesheet" href="/streamverse/assets/style.css">
  <script>
    function fillSample(which) {
      const samples = {
        neon: "<?= addslashes(sample_svg('neon')) ?>",
        horizon: "<?= addslashes(sample_svg('horizon')) ?>"
      };
      document.getElementById('poster_svg').value = samples[which];
      document.getElementById('title').value = which === 'neon' ? 'Neon Edge' : 'Last Horizon';
      document.getElementById('description').value = which === 'neon' ? 'A neon-lit cyber-thriller.' : 'A poetic voyage to the last horizon.';
    }
  </script>
</head>
<body>
  <header class="nav">
    <div class="logo"><div class="mark">STREAM VERSE</div></div>
    <div class="actions">
      <a class="search" href="/streamverse/index.php">Home</a>
      <a class="search" href="/streamverse/logout.php">Logout</a>
    </div>
  </header>

  <main class="container" style="margin-top:80px">
    <div style="display:flex;gap:20px;flex-wrap:wrap">
      <div style="flex:1;min-width:320px">
        <div class="form-card">
          <h3>Add Movie</h3>
          <?php if ($success): ?>
            <div style="color:#b9ffb9;margin-bottom:12px"><?= esc($success) ?></div>
          <?php endif; ?>
          <?php if ($errors): ?>
            <div style="color:#ffb3b3;margin-bottom:12px">
              <?= esc(implode(' | ', $errors)) ?>
            </div>
          <?php endif; ?>

          <form method="post" action="">
            <div class="form-row">
              <label>Title</label>
              <input id="title" name="title" class="input" value="">
            </div>
            <div class="form-row">
              <label>Description</label>
              <textarea id="description" name="description" class="input"></textarea>
            </div>
            <div class="form-row">
              <label>Poster (paste full data URL SVG here)</label>
              <textarea id="poster_svg" name="poster_svg" class="input" placeholder="data:image/svg+xml;utf8,&lt;svg ...&gt;"></textarea>
            </div>
            <div class="form-row">
              <button class="btn-primary" type="submit">Add Movie</button>
            </div>
          </form>

          <div style="margin-top:8px">
            <strong>Quick samples:</strong>
            <button class="btn more" style="margin-left:8px" onclick="fillSample('neon')">Neon Edge</button>
            <button class="btn more" style="margin-left:8px" onclick="fillSample('horizon')">Last Horizon</button>
          </div>
        </div>
      </div>

      <div style="width:360px">
        <div class="form-card">
          <h3>Manage Movies</h3>
          <div style="color:#ccc">
            Below are the latest movies. To remove or edit, use a DB client (phpMyAdmin) or ask me to add an edit/remove UI.
          </div>
          <ul style="margin-top:12px;list-style:none;padding-left:0">
            <?php
            $r = $pdo->query("SELECT id, title FROM movies ORDER BY created_at DESC LIMIT 10")->fetchAll();
            foreach ($r as $row) {
                echo "<li style='padding:8px 0;border-bottom:1px solid rgba(255,255,255,0.03)'><strong>" . esc($row['title']) . "</strong><div style='font-size:12px;color:#888'>ID: " . (int)$row['id'] . "</div></li>";
            }
            ?>
          </ul>
        </div>
      </div>
    </div>
  </main>
</body>
</html>
