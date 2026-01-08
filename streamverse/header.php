<?php
session_start();
?>
<header class="nav">
  <div class="logo"><div class="mark">STREAM VERSE</div></div>
  <nav class="links">
    <div>Home</div>
    <div>TV Shows</div>
    <div>Movies</div>
    <div>My List</div>
  </nav>
  <div class="actions">
    <div class="search">Search</div>
    <?php if (isset($_SESSION['user'])): ?>
      <div style="color:#ddd; margin-right:10px;">Hi, <?php echo htmlspecialchars($_SESSION['user']['name']); ?></div>
      <a href="logout.php" style="color:#fff; text-decoration:none;">Logout</a>
    <?php else: ?>
      <a href="login.php" style="color:#fff; text-decoration:none;">Login</a>
    <?php endif; ?>
  </div>
</header>
