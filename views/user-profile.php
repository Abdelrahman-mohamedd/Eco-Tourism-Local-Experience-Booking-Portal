<?php
require_once '../controller/check_auth.php';
if (session_status() === PHP_SESSION_NONE) session_start();
require_once __DIR__ . '/../controller/DBController.php';
require_once __DIR__ . '/../controller/BookingController.php';
include_once 'navbar.php';

if (!isset($_SESSION['userId'])) {
    header("Location: ../Auth/login.php?redirect=profile");
    exit;
}

$db  = DBController::getInstance()->getConnection();
$uid = (int)$_SESSION['userId'];

$user = $db->query("SELECT * FROM users WHERE id=$uid")->fetch_assoc();


$cancelMsg = "";
if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['cancel_booking_id'])) {
    $ctrl      = new BookingController();
    $r         = $ctrl->cancelBooking((int)$_POST['cancel_booking_id']);
    $cancelMsg = $r['message'] ?? ($r['error'] ?? '');
}


$reviewMsg = "";
if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['submit_review'])) {

    $expId   = (int)$_POST['experience_id'];
    $comment = $db->real_escape_string($_POST['comment']);


    $rating  = 5;

    if ($expId > 0 && !empty($comment)) {

        $stmt = $db->prepare("
            INSERT INTO reviews (user_id, experience_id, comment, rating, eco_rating)
            VALUES (?, ?, ?, ?, ?)
        ");


        $stmt->bind_param("iisii", $uid, $expId, $comment, $rating, $rating);
        if ($stmt->execute()) {
            $reviewMsg = "Thank you! Your review has been shared.";
        } else {
            $reviewMsg = "Error: " . $stmt->error;
        }

        $stmt->close();
    }
}


$res = $db->query("
    SELECT b.*, e.id as exp_real_id, e.name as exp_name, e.location, e.start_date
    FROM bookings b
    JOIN experiences e ON b.experience_id = e.id
    WHERE b.user_id = $uid
    ORDER BY b.created_at DESC
");

$bookings = $res ? $res->fetch_all(MYSQLI_ASSOC) : [];

function refundLabel($startDate, $price) {
    if (!$startDate) return "<span class='refund-green'>Cancel → 100% refund</span>";

    $hrs = (strtotime($startDate) - time()) / 3600;

    if ($hrs > 48) return "<span class='refund-green'>Cancel → 100% refund</span>";
    if ($hrs > 24) return "<span class='refund-amber'>Cancel → 50% refund ($" . number_format($price * .5, 2) . ")</span>";
    return "<span class='refund-red'>Cancel → No refund</span>";
}

$badgeColor = [
    'pending'=>'#854d0e',
    'confirmed'=>'#166534',
    'waitlisted'=>'#6b21a8',
    'cancelled'=>'#991b1b'
];

$badgeBg = [
    'pending'=>'#fef9c3',
    'confirmed'=>'#dcfce7',
    'waitlisted'=>'#ede9fe',
    'cancelled'=>'#fee2e2'
];
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>My Profile – TerraNova</title>

<link rel="preconnect" href="https://fonts.googleapis.com">
<link href="https://fonts.googleapis.com/css2?family=DM+Sans:wght@400;500;600&family=Playfair+Display:wght@700&display=swap" rel="stylesheet">

<link rel="stylesheet" href="../assets/css/user-profile.css">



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
      <li><a href="user-profile.php"  class="active">Profile</a></li>
     
    </ul>
  
  

  <div class="nav-user">
    <?php if (isset($_SESSION['userName'])): ?>
        <span>👋 <?= htmlspecialchars($_SESSION['userName']) ?></span>
        <a href="../Auth/logout.php" style="margin-left:10px;color:#ef4444;">Sign out</a>
    <?php endif; ?>
</nav> -->

<div class="container">

<div class="profile-header">
  <div class="avatar">🌱</div>
  <h1><?= htmlspecialchars($user['name']) ?></h1>
  <p><?= htmlspecialchars($user['email']) ?></p>
</div>

<?php if ($cancelMsg || $reviewMsg): ?>
<div style="background:#dcfce7;color:#166534;padding:15px;border-radius:8px;margin-bottom:20px;">
  <?= htmlspecialchars($cancelMsg ?: $reviewMsg) ?>
</div>
<?php endif; ?>

<div id="bookings" class="tab-content active">

<?php if (empty($bookings)): ?>
<p>No bookings yet.</p>
<?php endif; ?>

<div class="booking-grid">

<?php foreach ($bookings as $b): ?>
<div class="booking-card">

<div class="booking-card-header">
  <h3><?= htmlspecialchars($b['exp_name']) ?></h3>
  <span class="booking-badge" style="background:<?= $badgeBg[$b['status']] ?>;color:<?= $badgeColor[$b['status']] ?>">
    <?= ucfirst($b['status']) ?>
  </span>
</div>

<p>📍 <?= htmlspecialchars($b['location']) ?></p>
<p>💰 $<?= number_format($b['final_price'],2) ?></p>
<p>📅 <?= date('d M Y', strtotime($b['start_date'])) ?></p>

<?php if ($b['status'] != 'cancelled'): ?>
<p><?= refundLabel($b['start_date'], $b['final_price']) ?></p>

<div class="booking-actions-row">

<form method="POST">
<input type="hidden" name="cancel_booking_id" value="<?= $b['id'] ?>">
<button class="btn-cancel-booking">Cancel</button>
</form>

<?php if ($b['status'] == 'confirmed'): ?>
<button class="btn-review-toggle" onclick="toggleForm('rev<?= $b['id'] ?>')">
Review
</button>
<?php endif; ?>

</div>

<div id="rev<?= $b['id'] ?>" class="mini-review-form">
<form method="POST">
<input type="hidden" name="experience_id" value="<?= $b['exp_real_id'] ?>">
<textarea name="comment" required></textarea>
<button name="submit_review" class="btn-submit-review">Submit</button>
</form>
</div>

<?php endif; ?>

</div>
<?php endforeach; ?>

</div>

</div>

</div>

<script>
function toggleForm(id){
  let el = document.getElementById(id);
  el.style.display = (el.style.display === "block") ? "none" : "block";
}
</script>
 <?php include "../views/footer.php"; ?>

</body>
</html>