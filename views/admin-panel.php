<?php

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}


require_once '../controller/check_auth.php';


if (!isset($_SESSION['userRole']) || $_SESSION['userRole'] !== 'admin') {
    header('Location: ../auth/login.php');
    exit;
}


require_once '../controller/DBController.php';
require_once '../controller/AdminController.php';
include_once 'navbar.php'; 


$dbInstance = DBController::getInstance();
$conn       = $dbInstance->getConnection();
$admin      = new AdminController($conn);

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $id     = intval($_POST['id'] ?? 0);
    $action = $_POST['action'] ?? '';
    $tab    = $_POST['tab'] ?? 'tours';

    if ($id > 0) {
        match ($action) {
            'approve'        => $admin->updateTourStatus($id, 'approved'),
            'reject'         => $admin->updateTourStatus($id, 'rejected'),
            'toggle_block'   => $admin->toggleUserBlock($id),
            'strike'         => $admin->issueStrike($id, $_POST['reason'] ?? ''),
            'delete_review'  => $admin->deleteReview($id),
            default          => null
        };
    }

    header("Location: admin-panel.php?tab=$tab");
    exit;
}


$activeTab     = $_GET['tab'] ?? 'tours';
$pendingTours  = $admin->getPendingTours();
$allUsers      = $admin->getAllUsers();
$allGuides     = $admin->getAllGuides();
$allReviews    = $admin->getAllReviews();
$ecoReport     = $admin->getSustainabilityReport();
$totalBookings = $admin->getTotalBookings();
$totalRevenue  = $admin->getTotalRevenue();
$totalUsers    = $admin->getTotalUsers();
$avgEcoScore   = round((float)($ecoReport['avg_eco_score'] ?? 0), 1);
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>TerraNova | Admin Panel</title>
  <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@400;500;600;700;900&family=DM+Sans:wght@300;400;500;600;700&family=DM+Mono:wght@400;500&display=swap" rel="stylesheet">
  <link rel="stylesheet" href="../assets/css/admin-panel.css">
</head>
<body>
  <!-- <nav class="navbar">
  <div class="nav-logo">
      <div class="logo-icon">🌿</div>
      <span class="logo-text">Terra<span>Nova</span></span>
    </div>
    <ul class="nav-links">
      <li><a href="home.php">Home</a></li>
      <li><a href="tour-details.php">Tours</a></li>
      <li><a href="../user/booking.php">Booking</a></li>
      <li><a href="guide-dashboard.php">Guide</a></li>
      <li><a href="admin-panel.php" class="active">Admin</a></li>
    </ul> -->
    <!-- <div class="nav-actions">
      <button class="btn-ghost" onclick="alert('Demo Sign In')">Sign In</button>
      <button class="btn-primary" onclick="alert('Demo Guide Registration')">Become a Guide</button>
    </div> -->
     <!-- <div class="nav-user">
    <?php if (isset($_SESSION['userName'])): ?>
        <span>👋 <?= htmlspecialchars($_SESSION['userName']) ?></span>
        <a href="../Auth/logout.php" style="margin-left:10px;color:#ef4444;">Sign out</a>
    <?php endif; ?>
  </nav> -->

  <div class="admin-wrapper">
    <div class="admin-header">
      <h1>Admin Panel</h1>
      <p>Role: Super Admin · RBAC Active · Welcome, <?= htmlspecialchars($_SESSION['userName']) ?></p>
    </div>

    <div class="admin-tabs">
      <a href="?tab=tours"   class="admin-tab <?= $activeTab === 'tours'   ? 'active' : '' ?>">🎫 Approve Tours</a>
      <a href="?tab=reviews" class="admin-tab <?= $activeTab === 'reviews' ? 'active' : '' ?>">⭐ Moderate Reviews</a>
      <a href="?tab=reports" class="admin-tab <?= $activeTab === 'reports' ? 'active' : '' ?>">📊 Reports</a>
      <a href="?tab=strikes" class="admin-tab <?= $activeTab === 'strikes' ? 'active' : '' ?>">⚠️ Strike System</a>
      <a href="?tab=users"   class="admin-tab <?= $activeTab === 'users'   ? 'active' : '' ?>">👥 Manage Users</a>
    </div>

    <?php if ($activeTab === 'tours'): ?>
    <div id="toursTab" class="admin-tab-content active">
      <h2>Pending Tour Approvals (<?= count($pendingTours) ?>)</h2>
      <div class="admin-list">
        <?php if (empty($pendingTours)): ?>
          <p class="empty-state">No pending tours at the moment.</p>
        <?php else: ?>
          <?php foreach ($pendingTours as $tour): ?>
          <div class="admin-card">
            <div class="admin-card-info">
              <h3><?= htmlspecialchars($tour['name']) ?></h3>
              <p>📍 <?= htmlspecialchars($tour['location'] ?? 'N/A') ?></p>
              <p>👤 Guide: <?= htmlspecialchars($tour['guide_name']) ?></p>
              <p>💰 <?= number_format($tour['price'], 2) ?> EGP · 🌿 Eco Score: <?= $tour['sustainability_score'] ?></p>
              <p>🗓️ Submitted: <?= date('d M Y', strtotime($tour['created_at'])) ?></p>
            </div>
            <div class="admin-card-actions">
              <form method="POST">
                <input type="hidden" name="id"     value="<?= $tour['id'] ?>">
                <input type="hidden" name="action" value="approve">
                <input type="hidden" name="tab"    value="tours">
                <button type="submit" class="btn-admin btn-approve">✔ Approve</button>
              </form>
              <form method="POST">
                <input type="hidden" name="id"     value="<?= $tour['id'] ?>">
                <input type="hidden" name="action" value="reject">
                <input type="hidden" name="tab"    value="tours">
                <button type="submit" class="btn-admin btn-reject">✖ Reject</button>
              </form>
            </div>
          </div>
          <?php endforeach; ?>
        <?php endif; ?>
      </div>
    </div>

    <?php elseif ($activeTab === 'reviews'): ?>
    <div id="reviewsTab" class="admin-tab-content active">
      <h2>All Reviews (<?= count($allReviews) ?>)</h2>
      <div class="admin-list">
        <?php if (empty($allReviews)): ?>
          <p class="empty-state">No reviews yet.</p>
        <?php else: ?>
          <table class="users-table">
            <thead>
              <tr>
                <th>#</th>
                <th>User</th>
                <th>Experience</th>
                <th>Rating</th>
                <th>Eco Rating</th>
                <th>Comment</th>
                <th>Date</th>
                <th>Action</th>
              </tr>
            </thead>
            <tbody>
              <?php foreach ($allReviews as $review): ?>
              <tr>
                <td><?= $review['id'] ?></td>
                <td><?= htmlspecialchars($review['user_name']) ?></td>
                <td><?= htmlspecialchars($review['experience_name']) ?></td>
                <td>⭐ <?= $review['rating'] ?> / 5</td>
                <td>🌿 <?= $review['eco_rating'] ?> / 5</td>
                <td><?= htmlspecialchars($review['comment'] ?? '—') ?></td>
                <td><?= date('d M Y', strtotime($review['created_at'])) ?></td>
                <td>
                  <form method="POST" onsubmit="return confirm('Delete this review?')">
                    <input type="hidden" name="id"     value="<?= $review['id'] ?>">
                    <input type="hidden" name="action" value="delete_review">
                    <input type="hidden" name="tab"    value="reviews">
                    <button type="submit" class="btn-admin btn-reject">🗑 Delete</button>
                  </form>
                </td>
              </tr>
              <?php endforeach; ?>
            </tbody>
          </table>
        <?php endif; ?>
      </div>
    </div>

    <?php elseif ($activeTab === 'reports'): ?>
    <div id="reportsTab" class="admin-tab-content active">
      <h2>Platform Reports</h2>
      <div class="reports-grid">
        <div class="report-card">
          <h3>Total Users</h3>
          <div class="report-value"><?= number_format($totalUsers) ?></div>
        </div>
        <div class="report-card">
          <h3>Total Bookings</h3>
          <div class="report-value"><?= number_format($totalBookings) ?></div>
        </div>
        <div class="report-card">
          <h3>Total Revenue</h3>
          <div class="report-value"><?= number_format($totalRevenue, 2) ?> EGP</div>
        </div>
        <div class="report-card">
          <h3>Avg Eco Score</h3>
          <div class="report-value"><?= $avgEcoScore ?></div>
        </div>
        <div class="report-card">
          <h3>Total Experiences</h3>
          <div class="report-value"><?= number_format($ecoReport['total_experiences'] ?? 0) ?></div>
        </div>
        <div class="report-card">
          <h3>Approved Tours</h3>
          <div class="report-value"><?= number_format($ecoReport['approved_count'] ?? 0) ?></div>
        </div>
      </div>
    </div>

    <?php elseif ($activeTab === 'strikes'): ?>
    <div id="strikesTab" class="admin-tab-content active">
      <h2>Guide Strike System (<?= count($allGuides) ?> Guides)</h2>
      <div class="admin-list">
        <?php if (empty($allGuides)): ?>
          <p class="empty-state">No guides found.</p>
        <?php else: ?>
          <table class="users-table">
            <thead>
              <tr>
                <th>#</th>
                <th>Name</th>
                <th>Status</th>
                <th>Strikes</th>
                <th>Issue Strike</th>
              </tr>
            </thead>
            <tbody>
              <?php foreach ($allGuides as $guide): ?>
              <tr class="<?= $guide['is_blocked'] ? 'row-blocked' : '' ?>">
                <td><?= $guide['id'] ?></td>
                <td><?= htmlspecialchars($guide['name']) ?></td>
                <td>
                  <?php if ($guide['is_blocked']): ?>
                    <span class="badge-blocked">🚫 Blocked</span>
                  <?php else: ?>
                    <span class="badge-active">✅ Active</span>
                  <?php endif; ?>
                </td>
                <td>
                  <span class="<?= $guide['strike_count'] >= 3 ? 'badge-blocked' : 'badge-role' ?>">
                    ⚠️ <?= $guide['strike_count'] ?> / 3
                  </span>
                </td>
                <td>
                  <?php if (!$guide['is_blocked']): ?>
                  <form method="POST" style="display:flex; gap:8px; align-items:center;">
                    <input type="hidden" name="id"     value="<?= $guide['id'] ?>">
                    <input type="hidden" name="action" value="strike">
                    <input type="hidden" name="tab"    value="strikes">
                    <input type="text"   name="reason" placeholder="Reason..." style="padding:4px 8px; border-radius:4px; border:1px solid #ccc;">
                    <button type="submit" class="btn-admin btn-reject">⚠️ Strike</button>
                  </form>
                  <?php else: ?>
                    <span style="color:#999; font-size:13px;">Account blocked</span>
                  <?php endif; ?>
                </td>
              </tr>
              <?php endforeach; ?>
            </tbody>
          </table>
        <?php endif; ?>
      </div>
    </div>

    <?php elseif ($activeTab === 'users'): ?>
    <div id="usersTab" class="admin-tab-content active">
      <h2>Manage Users (<?= count($allUsers) ?>)</h2>
      <div class="admin-list">
        <?php if (empty($allUsers)): ?>
          <p class="empty-state">No users found.</p>
        <?php else: ?>
          <table class="users-table">
            <thead>
              <tr>
                <th>#</th>
                <th>Name</th>
                <th>Email</th>
                <th>Role</th>
                <th>Joined</th>
                <th>Status</th>
                <th>Action</th>
              </tr>
            </thead>
            <tbody>
              <?php foreach ($allUsers as $user): ?>
              <tr class="<?= $user['is_blocked'] ? 'row-blocked' : '' ?>">
                <td><?= $user['id'] ?></td>
                <td><?= htmlspecialchars($user['name']) ?></td>
                <td><?= htmlspecialchars($user['email']) ?></td>
                <td><span class="badge-role"><?= ucfirst($user['role']) ?></span></td>
                <td><?= date('d M Y', strtotime($user['created_at'])) ?></td>
                <td>
                  <?php if ($user['is_blocked']): ?>
                    <span class="badge-blocked">🚫 Blocked</span>
                  <?php else: ?>
                    <span class="badge-active">✅ Active</span>
                  <?php endif; ?>
                </td>
                <td>
                  <form method="POST">
                    <input type="hidden" name="id"     value="<?= $user['id'] ?>">
                    <input type="hidden" name="action" value="toggle_block">
                    <input type="hidden" name="tab"    value="users">
                    <button type="submit" class="btn-admin <?= $user['is_blocked'] ? 'btn-approve' : 'btn-reject' ?>">
                      <?= $user['is_blocked'] ? '🔓 Unblock' : '🔒 Block' ?>
                    </button>
                  </form>
                </td>
              </tr>
              <?php endforeach; ?>
            </tbody>
          </table>
        <?php endif; ?>
      </div>
    </div>
    <?php endif; ?>

  </div>
  <?php include "../views/footer.php"; ?>
  <script src="../assets/java/admin-panel.js"></script>
</body>
</html>
  


