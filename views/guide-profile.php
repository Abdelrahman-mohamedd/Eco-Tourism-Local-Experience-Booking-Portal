<?php

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

require_once '../controller/check_auth.php';
include_once 'navbar.php';

if (!isset($_SESSION['userRole']) || ($_SESSION['userRole'] !== 'guide' && $_SESSION['userRole'] !== 'admin')) {
    header('Location: ../auth/login.php');
    exit;
}


$host = "localhost";
$user = "root";
$pass = "";
$dbname = "ecotourisem"; 

$conn = new mysqli($host, $user, $pass, $dbname);

if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}


$user_id = $_SESSION['userId'] ?? 0;

if ($user_id === 0) {
    header('Location: ../auth/login.php');
    exit;
}


$sql = "SELECT g.*, u.name FROM guides g JOIN users u ON g.user_id = u.id WHERE g.user_id = ?";
$stmt = $conn->prepare($sql);
$stmt->bind_param("i", $user_id);
$stmt->execute();
$result = $stmt->get_result();

if ($result->num_rows === 0) {
    die("<div style='text-align:center; margin-top:50px; font-family:sans-serif;'>
            <h3>Profile not found!</h3>
            <p>Please complete your setup first.</p> 
            <a href='../auth/guide_setup.php'>Go to Setup</a>
         </div>");
}

$guideData = $result->fetch_assoc();


$langsArray = array_filter(array_map('trim', explode(",", $guideData['languages'])));

$profile_img = "https://via.placeholder.com/150/1a3a2a/ffffff?text=No+Image"; 
$db_image_name = $guideData['profile_image']; 

if (!empty($db_image_name)) {

    $target_path = "../Uploads/Profiles/" . $db_image_name;
    
    if (file_exists($target_path)) {
        $profile_img = $target_path . "?t=" . time(); 
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo htmlspecialchars($guideData['name']); ?> - Profile</title>
    
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@700&family=DM+Sans:wght@400;500;700&display=swap" rel="stylesheet">
      <link rel="stylesheet" href="../assets/css/guide-profile.css">
 
</head>
<body>



<div class="container profile-container mb-5">
    <div class="profile-header-card">
        <div class="profile-cover"></div>
        
        <div class="profile-avatar-wrapper">
            <img src="<?php echo htmlspecialchars($profile_img); ?>" alt="Guide Avatar" class="profile-avatar">
            <h1 class="guide-name">
                <?php echo htmlspecialchars($guideData['name']); ?>
                <?php if($guideData['verification_status'] === 'verified'): ?>
                    <span title="Verified" style="color: #2e7d32; font-size: 24px;">✓</span>
                <?php endif; ?>
            </h1>
            
            <div class="stats-badge d-inline-block">
                <?php if($guideData['is_available'] == 1): ?>
                    <span style="color: #2d5a27;">● Available</span>
                <?php else: ?>
                    <span style="color: #9e2a2b;">● Busy</span>
                <?php endif; ?>
                &nbsp; | &nbsp; 🏆 <?php echo htmlspecialchars($guideData['badges']); ?> 
                &nbsp; | &nbsp; ⭐ <?php echo number_format($guideData['rating'], 1); ?>
            </div>
        </div>

        <div class="info-section">
            <div class="row mb-5">
                <div class="col-md-4 mb-3">
                    <div class="stat-box">
                        <h6>Experience</h6>
                        <h4><?php echo htmlspecialchars($guideData['years_of_experience']); ?> Yrs</h4>
                    </div>
                </div>
                <div class="col-md-4 mb-3">
                    <div class="stat-box">
                        <h6>Earnings Share</h6>
                        <h4><?php echo (floatval($guideData['commission_rate']) * 100); ?>%</h4>
                    </div>
                </div>
                <div class="col-md-4 mb-3">
                    <div class="stat-box">
                        <h6>Status Score</h6>
                        <h4 style="color: <?php echo ($guideData['strike_count'] > 0) ? '#9e2a2b' : 'var(--forest)'; ?>;">
                            <?php echo $guideData['strike_count'] == 0 ? 'Perfect' : $guideData['strike_count'] . ' Strikes'; ?>
                        </h4>
                    </div>
                </div>
            </div>

            <div class="row">
                <div class="col-md-12 mb-4">
                    <h5 class="section-title">Professional Bio</h5>
                    <p class="bio-text text-secondary" style="line-height: 1.8;">
                        <?php echo nl2br(htmlspecialchars($guideData['bio'])); ?>
                    </p>
                </div>

                <div class="col-md-12">
                    <h5 class="section-title">Languages</h5>
                    <div class="d-flex flex-wrap">
                        <?php foreach($langsArray as $lang): ?>
                            <span class="lang-badge"><?php echo htmlspecialchars($lang); ?></span>
                        <?php endforeach; ?>
                    </div>
                </div>
            </div>
            
            <div class="text-center mt-5">
                <a href="../auth/guide_setup.php" class="btn btn-edit shadow">Update My Profile</a>
            </div>
        </div>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
  <?php include "../views/footer.php"; ?>

</body>
</html>