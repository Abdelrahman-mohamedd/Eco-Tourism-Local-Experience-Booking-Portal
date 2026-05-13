<?php
require_once '../controller/check_auth.php';
include_once '../views/navbar.php';
if (session_status() === PHP_SESSION_NONE) { session_start(); }
ini_set('display_errors', 1); error_reporting(E_ALL);

require_once __DIR__ . '/../controller/BookingController.php';

$message  = "";
$msgType  = "info";
$pricing  = null;
$result   = null;

$db = DBController::getInstance()->getConnection();


$expId = null;
if(isset($_GET['experience_id']))  $expId = (int)$_GET['experience_id'];
elseif(isset($_GET['id']))         $expId = (int)$_GET['id'];
if(isset($_POST['experience_id'])) $expId = (int)$_POST['experience_id'];


$experience = null;
if($expId && $db){
    $eid = $db->real_escape_string($expId);
    $res = $db->query("SELECT * FROM experiences WHERE id=$eid AND is_active=1");
    if($res) $experience = $res->fetch_assoc();
}

$defaultGroupSize = isset($_GET['group_size']) ? (int)$_GET['group_size'] : 1;


if($_SERVER['REQUEST_METHOD']=='POST' && isset($_POST['confirm_booking'])){
    if(!isset($_SESSION['userId'])){
        $message = "⚠️ Please sign in first to complete your booking.";
        $msgType = "error";
    } else {
        $controller = new BookingController();
        $gSize = (int)$_POST['group_size'];
        if($experience){
            $pricing = $controller->calculateFinalPrice($experience['price'], $gSize);
        }
        $result = $controller->processBooking($_SESSION['userId'], $expId, $gSize);
        if($result['status']=='waitlisted'){
            $message = "⏳ Tour is full. You have been added to the waitlist!";
            $msgType = "warning";
        } elseif($result['status']=='confirmed'){
            $message = "✅ Booking confirmed! Payment held in Escrow until tour completion.";
            $msgType = "success";
        } else {
            $message = "❌ " . ($result['message'] ?? 'Something went wrong.');
            $msgType = "error";
        }
    }
}


if($_SERVER['REQUEST_METHOD']=='POST' && isset($_POST['cancel_booking'])){
    if(isset($_SESSION['userId'])){
        $controller = new BookingController();
        $cancelResult = $controller->cancelBooking((int)$_POST['booking_id']);
        if(isset($cancelResult['status'])){
            $message = "🔄 " . $cancelResult['message'];
            $msgType = "info";
        } else {
            $message = "❌ " . ($cancelResult['error'] ?? 'Cancellation failed.');
            $msgType = "error";
        }
    }
}


$myBookings = [];
if(isset($_SESSION['userId']) && $db){
    $uid  = $db->real_escape_string($_SESSION['userId']);
    $bRes = $db->query(
        "SELECT b.*, e.name as exp_name, e.price as exp_price, e.start_date
         FROM bookings b
         JOIN experiences e ON b.experience_id = e.id
         WHERE b.user_id = $uid
         ORDER BY b.created_at DESC"
    );
    if($bRes) $myBookings = $bRes->fetch_all(MYSQLI_ASSOC);
}
$latestBooking = !empty($myBookings) ? $myBookings[0] : null;


function getRefundPreview($startDate, $finalPrice){
    if(!$startDate) return null;
    $now  = new DateTime();
    $tour = new DateTime($startDate);
    $hrs  = ($tour->getTimestamp() - $now->getTimestamp()) / 3600;
    if($hrs > 48) return ['pct'=>100, 'hrs'=>round($hrs,1)];
    if($hrs > 24) return ['pct'=>50,  'hrs'=>round($hrs,1)];
    return ['pct'=>0, 'hrs'=>round($hrs,1)];
}

$expPrice     = $experience['price']        ?? 89;
$expSeats     = $experience['available_seats'] ?? 20;
$expStartDate = $experience['start_date']   ?? '';
$tourDateVal  = $expStartDate ? date('Y-m-d', strtotime($expStartDate)) : '';
$minDate      = date('Y-m-d', strtotime('+1 day'));
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>TerraNova | Booking</title>
  <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@400;500;600;700;900&family=DM+Sans:wght@300;400;500;600;700&display=swap" rel="stylesheet">
  <link rel="stylesheet" href="../assets/css/booking.css">
</head>
<body>

  <!-- <nav class="navbar">
    <div class="nav-logo">
      <div class="logo-icon">🌿</div>
      <span class="logo-text">Terra<span>Nova</span></span>
    </div>
    <ul class="nav-links">
      <li><a href="../views/home.php">Home</a></li>
      <li><a href="../views/tours.php" >Tours</a></li>
      <li><a href="../user/booking.php"class="active">Booking</a></li>
      <li><a href="../views/user-profile.php">Profile</a></li>
     
    </ul>
  
  
 <div class="nav-user">
    <?php if (isset($_SESSION['userName'])): ?>
        <span>👋 <?= htmlspecialchars($_SESSION['userName']) ?></span>
        <a href="../Auth/logout.php" style="margin-left:10px;color:#ef4444;">Sign out</a>
    <?php endif; ?>
</nav> -->

<div class="booking-wrapper">
  <h1 class="page-title">🌿 Complete Your Booking</h1>
  <p class="page-sub">Secure, escrow-protected payment for sustainable eco-adventures</p>

  <?php if($message): ?>
    <div class="alert alert-<?php echo $msgType; ?>"><?php echo $message; ?></div>
  <?php endif; ?>

  <?php if(!isset($_SESSION['userId'])): ?>

  <div class="no-login-box">
    <h3>Sign in to book a tour</h3>
    <p>You need an account to make a booking and access your travel history.</p>
    <a href="../Auth/login.php" class="btn-login">Sign In →</a>
    <a href="../Auth/register.php" class="btn-register">Create Account</a>
  </div>

  <?php else: ?>

  <div class="booking-layout">
    <div class="booking-form">

      <?php if($experience): ?>
      <div class="tour-summary-box">
        <h3>🌿 <?php echo htmlspecialchars($experience['name']); ?></h3>
        <p>
          📍 <?php echo htmlspecialchars($experience['location'] ?? 'TBA'); ?>
          &nbsp;|&nbsp; 👥 <?php echo $expSeats; ?> seats left
          <?php if(!empty($experience['tier'])): ?>&nbsp;|&nbsp; <?php echo htmlspecialchars($experience['tier']); ?><?php endif; ?>
        </p>
      </div>
      <?php else: ?>
      <div class="form-card">
        <h3>🌿 Select a Tour</h3>
        <p class="no-tour-msg">No tour selected. <a href="../views/tours.php">Browse tours →</a></p>
      </div>
      <?php endif; ?>

      <form method="POST" action="booking.php" id="bookingForm">
        <input type="hidden" name="experience_id" value="<?php echo $expId ?? ''; ?>">

        <div class="form-card">
          <h3>📅 Travel Date</h3>
          <input type="date" name="booking_date" class="form-input"
                 min="<?php echo $minDate; ?>"
                 <?php if($tourDateVal && $tourDateVal >= $minDate): ?>max="<?php echo $tourDateVal; ?>"<?php endif; ?>
                 value="<?php echo $tourDateVal ?: $minDate; ?>"
                 required>
          <?php if($tourDateVal): ?>
            <p class="date-note">📌 Tour start: <?php echo date('d M Y', strtotime($expStartDate)); ?></p>
          <?php endif; ?>
        </div>

        <div class="form-card">
          <h3>👥 Group Size</h3>
          <input type="number" name="group_size" id="groupSize" class="form-input"
                 value="<?php echo $defaultGroupSize; ?>" min="1"
                 max="<?php echo $expSeats ?: 20; ?>"
                 oninput="calcPrice(BASE)">
          <p class="discount-hint">🎁 5+ → 10% off &nbsp;|&nbsp; 7+ → 15% off &nbsp;|&nbsp; 10+ → 25% off</p>
        </div>

        <div class="price-breakdown" id="priceBreakdown">
          <h4>💰 Price Breakdown</h4>
          <div class="pb-row"><span>Base price / person</span><span id="pb_base">$<?php echo number_format($expPrice, 2); ?></span></div>
          <div class="pb-row"><span>Group size</span><span id="pb_group">× <?php echo $defaultGroupSize; ?> person<?php echo $defaultGroupSize > 1 ? 's' : ''; ?></span></div>
          <div class="pb-row discount" id="pb_disc_row" style="display:none;">
            <span>Group discount <span class="disc-badge" id="pb_disc_pct"></span></span>
            <span id="pb_disc_amt"></span>
          </div>
          <div class="pb-row total"><span>Total</span><span id="pb_total">$<?php echo number_format($expPrice * $defaultGroupSize, 2); ?></span></div>
        </div>

        <?php if($latestBooking && $latestBooking['status'] == 'confirmed'): ?>
        <div class="escrow-box">
          <h4>🔒 Escrow — Funds Locked</h4>
          <div class="escrow-row"><span>Amount held</span><span><strong>$<?php echo number_format($latestBooking['final_price'],2); ?></strong></span></div>
          <div class="escrow-row"><span>Status</span><span class="badge badge-pending">🔒 In Vault</span></div>
          <div class="escrow-row"><span>Released to guide</span><span>After tour completion</span></div>
          <div class="escrow-row"><span>Booking #</span><span><?php echo $latestBooking['id']; ?></span></div>
        </div>
        <?php endif; ?>

        <?php if($result && $result['status']=='waitlisted'): ?>
        <div class="escrow-box waitlist-highlight">
          <h4>⏳ You're on the Waitlist</h4>
          <div class="escrow-row"><span>Status</span><span class="badge badge-waitlist">Waitlisted</span></div>
          <div class="escrow-row"><span>Next step</span><span>Auto-notified if spot opens</span></div>
        </div>
        <?php endif; ?>

        <div class="form-card">
          <h3>📜 Cancellation & Refund Policy</h3>
          <div class="policy-tiers">
            <div class="pt"><div class="pt-dot green"></div><span><strong>48+ hours before</strong> → Full refund (100%)</span></div>
            <div class="pt"><div class="pt-dot amber"></div><span><strong>24–48 hours before</strong> → 50% refund</span></div>
            <div class="pt"><div class="pt-dot red"></div><span><strong>Less than 24 hours</strong> → No refund (0%)</span></div>
          </div>
        </div>

        <?php if($experience): ?>
        <button type="submit" name="confirm_booking" class="btn-confirm" id="confirmBtn">
          🔒 Confirm & Pay — $<?php echo number_format($expPrice * $defaultGroupSize, 2); ?> (Escrow Protected)
        </button>
        <?php endif; ?>
      </form>
    </div>

    <div class="sidebar">
      <div class="sidebar-card escrow-card">
        <h3>🔒 Escrow Vault</h3>
        <p>Your payment is held securely in our vault until your tour is verified as completed. Funds are released to the guide only after you return.</p>
        <div class="vault-icon">🏦</div>
      </div>

      <div class="sidebar-card waitlist-card">
        <h3>⏳ Waitlist System</h3>
        <p>If a tour is full, you'll be automatically queued. When someone cancels, you'll be promoted to confirmed instantly.</p>
      </div>

      <?php if(!empty($myBookings)): ?>
      <div class="sidebar-card">
        <h3>📋 Recent Bookings</h3>
        <?php foreach(array_slice($myBookings, 0, 3) as $b):
          $bc = match($b['status']){
            'confirmed'  => 'badge-confirmed',
            'waitlisted' => 'badge-waitlist',
            'cancelled'  => 'badge-cancelled',
            default      => 'badge-pending'
          };
        ?>
        <div class="recent-booking-item">
          <div class="recent-booking-top">
            <strong><?php echo htmlspecialchars($b['exp_name']); ?></strong>
            <span class="badge <?php echo $bc; ?>"><?php echo ucfirst($b['status']); ?></span>
          </div>
          <div class="recent-booking-meta">
            👥 <?php echo $b['group_size']; ?> &nbsp;|&nbsp;
            💰 $<?php echo number_format($b['final_price'],2); ?>
            <?php if($b['status']=='confirmed'): ?>&nbsp;<span class="escrow-tag">🔒 Escrow</span><?php endif; ?>
          </div>
        </div>
        <?php endforeach; ?>
        <a href="../views/user-profile.php" class="view-all-link">View all →</a>
      </div>
      <?php endif; ?>
    </div>
  </div>

  <?php if(!empty($myBookings)): ?>
  <div class="my-bookings-section">
    <h2>📋 My Bookings</h2>
    <?php foreach($myBookings as $b):
      $bc = match($b['status']){
        'confirmed'  => 'badge-confirmed',
        'waitlisted' => 'badge-waitlist',
        'cancelled'  => 'badge-cancelled',
        default      => 'badge-pending'
      };
      $rfPreview = ($b['status'] != 'cancelled') ? getRefundPreview($b['start_date'], $b['final_price']) : null;
    ?>
    <div class="booking-row">
      <div class="booking-info">
        <h4><?php echo htmlspecialchars($b['exp_name']); ?></h4>
        <p>
          👥 <?php echo $b['group_size']; ?> persons &nbsp;|&nbsp;
          💰 $<?php echo number_format($b['final_price'],2); ?> &nbsp;|&nbsp;
          📅 <?php echo date('d M Y', strtotime($b['created_at'])); ?>
          <?php if($b['status']=='pending'): ?>&nbsp; <span class="escrow-tag">🔒 Escrow</span><?php endif; ?>
          <?php if($b['status']=='waitlisted'): ?>&nbsp; <span class="waitlist-tag">⏳ Waitlisted</span><?php endif; ?>
        </p>
        <?php if($rfPreview): ?>
        <p class="refund-preview">
          ⏱️ <?php echo $rfPreview['hrs']; ?>h until tour &nbsp;|&nbsp;
          <?php if($rfPreview['pct']==100): ?><span class="refund-full">Cancel → 100% refund</span>
          <?php elseif($rfPreview['pct']==50): ?><span class="refund-half">Cancel → 50% refund ($<?php echo number_format($b['final_price']*.5,2); ?>)</span>
          <?php else: ?><span class="refund-none">Cancel → No refund</span>
          <?php endif; ?>
        </p>
        <?php endif; ?>
      </div>
      <div class="booking-actions">
        <span class="badge <?php echo $bc; ?>"><?php echo ucfirst($b['status']); ?></span>
        <?php if(in_array($b['status'],['pending','confirmed','waitlisted'])): ?>
        <form method="POST" action="booking.php" onsubmit="return confirm('Cancel this booking?')">
          <input type="hidden" name="booking_id" value="<?php echo $b['id']; ?>">
          <button type="submit" name="cancel_booking" class="btn-cancel-small">Cancel</button>
        </form>
        <?php endif; ?>
      </div>
    </div>
    <?php endforeach; ?>
  </div>
  <?php endif; ?>

  <?php endif; ?>
</div>

<script>
const BASE = <?php echo (float)$expPrice; ?>;

function calcPrice(base) {
    const size = parseInt(document.getElementById('groupSize').value) || 1;
    let disc = 0;
    if      (size >= 10) disc = 25;
    else if (size >= 7)  disc = 15;
    else if (size >= 5)  disc = 10;

    const pp    = base * (1 - disc / 100);
    const total = pp * size;
    const saved = (base * size) - total;

    document.getElementById('pb_base').textContent  = '$' + base.toFixed(2);
    document.getElementById('pb_group').textContent = '× ' + size + ' person' + (size > 1 ? 's' : '');
    document.getElementById('pb_total').textContent = '$' + total.toFixed(2);

    const dr = document.getElementById('pb_disc_row');
    if (disc > 0) {
        dr.style.display = 'flex';
        document.getElementById('pb_disc_pct').textContent = disc + '% OFF';
        document.getElementById('pb_disc_amt').textContent = '-$' + saved.toFixed(2);
    } else {
        dr.style.display = 'none';
    }

    const btn = document.getElementById('confirmBtn');
    if (btn) btn.textContent = '🔒 Confirm & Pay — $' + total.toFixed(2) + ' (Escrow Protected)';
}

document.addEventListener('DOMContentLoaded', function() {
    calcPrice(BASE);
});
</script>

 <?php include "../views/footer.php"; ?>

</body>
</html>