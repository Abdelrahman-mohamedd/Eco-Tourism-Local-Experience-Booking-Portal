<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
$role = $_SESSION['userRole'] ?? 'guest';


$current_dir = basename(dirname($_SERVER['PHP_SELF']));
$prefix = ($current_dir == 'user') ? '../views/' : ''; 
$user_prefix = ($current_dir == 'views') ? '../user/' : '';
?>

<nav class="navbar">
<div class="nav-logo">
    <div class="logo-icon">🌿</div>
    <span class="logo-text">Terra<span>Nova</span></span>
</div>

  <ul class="nav-links">
    <li><a href="<?= $prefix ?>home.php">Home</a></li>

    <?php if ($role === 'admin'): ?>
      <li><a href="<?= $prefix ?>admin-panel.php">Dashboard</a></li>
      <li><a href="<?= $prefix ?>tours.php">Tours</a></li>

    <?php elseif ($role === 'guide'): ?>
      <li><a href="<?= $prefix ?>guide-dashboard.php">Dashboard</a></li>
      <li><a href="<?= $prefix ?>tours.php">Tours</a></li>
      <li><a href="<?= $prefix ?>guide-profile.php">Profile</a></li>

    <?php elseif ($role === 'user'): ?>
      <li><a href="<?= $user_prefix ?>booking.php">Booking</a></li>
      <li><a href="<?= $prefix ?>tours.php">Tours</a></li>
      <li><a href="<?= $prefix ?>user-profile.php">Profile</a></li>

    <?php else: ?>
      <li><a href="<?= $prefix ?>tours.php">Tours</a></li>
    <?php endif; ?>
  </ul>

  <div class="nav-user">
    <?php if ($role !== 'guest'): ?>
      <span>👋 <?= htmlspecialchars($_SESSION['userName'] ?? 'User') ?></span>
      <a href="../Auth/logout.php" style="margin-left:15px; color:#ef4444;">Log out</a>
    <?php else: ?>
      <a href="../Auth/login.php" class="btn-ghost">Login</a>
    <?php endif; ?>
  </div>
</nav>