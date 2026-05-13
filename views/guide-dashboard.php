<?php

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}


require_once '../controller/DBController.php';
include_once 'navbar.php';

require_once '../controller/check_auth.php'; 
include_once 'navbar.php';


if (!isset($_SESSION['userRole']) || $_SESSION['userRole'] !== 'guide') {
    header('Location: ../auth/login.php');
    exit;
}

$db = DBController::getInstance();
$conn = $db->getConnection(); 

$guide_id = isset($_SESSION['userId']) ? (int)$_SESSION['userId'] : 134; 


$stats = $db->select("SELECT 
    COUNT(*) as total_tours, 
    AVG(sustainability_score) as avg_score,
    SUM(price) as potential_revenue 
    FROM experiences WHERE guide_id = $guide_id");


$myTours = $db->select("SELECT * FROM experiences WHERE guide_id = $guide_id ORDER BY created_at DESC");


$totalRevenue = $stats[0]['potential_revenue'] ?? 0;
$netRevenue = $totalRevenue * 0.85; 
$ecoScore = isset($stats[0]['avg_score']) ? round($stats[0]['avg_score'], 1) : 0;
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>TerraNova | Guide Dashboard</title>

    <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@400;700&family=DM+Sans:wght@400;500;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="../assets/css/guide-dashboard.css">
    
    <style>
        :root { --primary-green: #4d7c5f; --accent-green: #00b894; --bg-light: #f8f9fa; }
        body { font-family: 'DM Sans', sans-serif; background-color: var(--bg-light); margin: 0; }
        .dashboard-wrapper { max-width: 1200px; margin: 40px auto; padding: 0 20px; }
        .stats-grid { display: grid; grid-template-columns: repeat(auto-fit, minmax(200px, 1fr)); gap: 20px; margin-bottom: 30px; }
        .stat-card { background: white; padding: 25px; border-radius: 15px; box-shadow: 0 4px 6px rgba(0,0,0,0.05); text-align: center; }
        .stat-value { font-size: 1.8rem; font-weight: bold; color: var(--primary-green); margin-bottom: 5px; }
        .dashboard-grid { display: grid; grid-template-columns: 2fr 1fr; gap: 30px; }
        .card { background: white; padding: 25px; border-radius: 15px; box-shadow: 0 4px 6px rgba(0,0,0,0.05); margin-bottom: 20px; }
        .tour-card-item { border-bottom: 1px solid #eee; padding: 15px 0; display: flex; justify-content: space-between; align-items: center; }
        .tier-Gold { color: #ffd700; font-weight: bold; }
        .tier-Silver { color: #c0c0c0; font-weight: bold; }
        .tier-Bronze { color: #cd7f32; font-weight: bold; }
        .status-pending { background: #fff3cd; color: #856404; padding: 4px 10px; border-radius: 6px; font-size: 0.8em; }
        .status-approved { background: #d4edda; color: #155724; padding: 4px 10px; border-radius: 6px; font-size: 0.8em; }
        .withdraw-form { display: flex; gap: 10px; margin-top: 15px; }
        .btn-withdraw-action { background: var(--primary-green); color: white; border: none; padding: 12px 20px; border-radius: 8px; cursor: pointer; font-weight: bold; flex-grow: 1; }
        .alert { padding: 15px; border-radius: 10px; margin-bottom: 20px; text-align: center; border: 1px solid transparent; }
        .alert-success { background: #e6f7f0; color: #2ecc71; border-color: #2ecc71; }
        .alert-danger { background: #fff0f0; color: #e74c3c; border-color: #e74c3c; }
        .btn-add { background: var(--accent-green); color: white; border: none; padding: 12px; border-radius: 8px; font-weight: bold; width: 100%; cursor: pointer; text-decoration: none; display: block; text-align: center; margin-top: 20px; }
    </style>
</head>
<body>

    <!-- <nav class="navbar" style="background: white; padding: 15px 50px; display: flex; justify-content: space-between; align-items: center; box-shadow: 0 2px 5px rgba(0,0,0,0.1);">
      <div class="nav-logo">
      <div class="logo-icon">🌿</div>
      <span class="logo-text">Terra<span>Nova</span></span> -->
    <!-- </div>
       <ul class="nav-links">
        <li><a href="home.php">Home</a></li>
        <li><a href="tours.php">Tours</a></li>
        <li><a href="../user/booking.php">Booking</a></li>
         <li><a href="guide-dashboard.php"class="active">Dashboard</a></li>
        <li><a href="guide-profile.php" >Profile</a></li>
       
    </ul> -->
         <!-- <div class="nav-user"> -->
    <!-- <?php if (isset($_SESSION['userName'])): ?>
        <span>👋 <?= htmlspecialchars($_SESSION['userName']) ?></span>
        <a href="../Auth/logout.php" style="margin-left:10px;color:#ef4444;">Sign out</a>
    <?php endif; ?> -->
    <!-- </nav> -->

    <div class="dashboard-wrapper">
        <div class="dashboard-header" style="margin-bottom: 30px;">
            <h1 style="font-family: 'Playfair Display', serif; color: #2d3436;">Guide Dashboard</h1>
            <p style="color: #636e72;">Manage your eco-tours and track your earnings</p>
        </div>


        <?php if(isset($_GET['msg'])): ?>
            <?php if($_GET['msg'] == 'request_sent'): ?>
                <div class="alert alert-success">✅ Your withdrawal request has been submitted successfully!</div>
            <?php elseif($_GET['msg'] == 'invalid_amount'): ?>
                <div class="alert alert-danger">❌ Error: Invalid amount or insufficient balance.</div>
            <?php endif; ?>
        <?php endif; ?>


        <div class="stats-grid">
            <div class="stat-card">
                <div class="stat-value">$<?php echo number_format($netRevenue, 2); ?></div>
                <div style="color: #666; font-size: 0.9em;">Net Revenue (85%)</div>
            </div>
            <div class="stat-card">
                <div class="stat-value"><?php echo count($myTours ?: []); ?></div>
                <div style="color: #666; font-size: 0.9em;">Tours Listed</div>
            </div>
            <div class="stat-card">
                <div class="stat-value">⭐ 4.9</div>
                <div style="color: #666; font-size: 0.9em;">Average Rating</div>
            </div>
            <div class="stat-card">
                <div class="stat-value">🌿 <?php echo $ecoScore; ?></div>
                <div style="color: #666; font-size: 0.9em;">Eco-Sustainability Score</div>
            </div>
        </div>

        <div class="dashboard-grid">
         
            <div class="card">
                <h3 style="margin-top: 0; color: var(--primary-green); border-bottom: 2px solid #f0f0f0; padding-bottom: 10px;">🎫 My Experiences</h3>
                <div class="tours-list">
                    <?php if ($myTours): ?>
                        <?php foreach ($myTours as $tour): ?>
                            <div class="tour-card-item">
                                <div>
                                    <strong style="font-size: 1.1em;"><?php echo htmlspecialchars($tour['description']); ?></strong>
                                    <span class="tier-<?php echo $tour['tier']; ?>"> (<?php echo $tour['tier']; ?>)</span>
                                    <br>
                                    <small style="color: #777;">
                                        📍 <?php echo htmlspecialchars($tour['location'] ?: 'Location TBD'); ?> | 
                                        💰 $<?php echo number_format($tour['price'], 2); ?> | 
                                        👥 Max: <?php echo $tour['capacity']; ?>
                                    </small>
                                </div>
                                <div style="text-align: right;">
                                    <span class="status-<?php echo $tour['approval_status']; ?>">
                                        <?php echo ucfirst($tour['approval_status']); ?>
                                    </span>
                                    <br>
                                    <small style="display: block; margin-top: 5px; color: #999; font-size: 0.7em;">
                                        Created: <?php echo date('M d, Y', strtotime($tour['created_at'])); ?>
                                    </small>
                                </div>
                            </div>
                        <?php endforeach; ?>
                    <?php else: ?>
                        <p style="text-align: center; color: #999; padding: 20px;">You haven't added any tours yet.</p>
                    <?php endif; ?>
                </div>
                <a href="add_experience.php" class="btn-add">+ Add New Experience</a>
            </div>

        
            <div class="side-column">
                <div class="card">
                    <h3 style="margin-top: 0; color: var(--primary-green);">📊 Payouts</h3>
                    <p style="font-size: 0.9em; color: #666;">Withdraw your earnings to your bank account or wallet.</p>
                    <div style="background: #f8f9fa; padding: 15px; border-radius: 10px; margin: 15px 0;">
                        <span style="display: block; color: #777; font-size: 0.8em;">Available for withdrawal</span>
                        <span style="font-size: 1.5rem; font-weight: bold; color: var(--primary-green);">$<?php echo number_format($netRevenue, 2); ?></span>
                    </div>
                    
                    
                    <form action="/eco_tourisem/front/controller/WithdrawalController.php" method="POST" class="withdraw-form">
                        <input type="number" name="amount" placeholder="Amount" step="0.01" max="<?php echo $netRevenue; ?>" required 
                               style="width: 80px; padding: 10px; border: 1px solid #ddd; border-radius: 8px;">
                        <button type="submit" name="request_withdrawal" class="btn-withdraw-action">Request Payout</button>
                    </form>
                </div>

                <div class="card">
                    <h3 style="margin-top: 0; color: var(--primary-green);">🌿 Verification</h3>
                    <div style="font-size: 0.9em;">
                        <p>✅ <strong>Identity:</strong> Verified</p>
                        <p>⏳ <strong>Sustainability Cert:</strong> Under Review</p>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <footer style="text-align: center; padding: 40px; color: #999; font-size: 0.9em;">
        &copy; 2026 TerraNova Eco-Tourism Platform. All rights reserved.
    </footer>
 <?php include "../views/footer.php"; ?>
</body>
</html>
     


