<?php
require_once '../controller/check_auth.php';
require_once '../controller/DBController.php';
include_once 'navbar.php';
$db = new DBController();

$tourId = $_GET['id'] ?? null;
if ($tourId) {
    $tourData = $db->select("SELECT * FROM experiences WHERE id = $tourId");
    
    if (!empty($tourData)) {
        $tour = $tourData[0]; 
    } else {
        echo "The trip doesn't exist";
        exit;
    }
} else {
    echo "Error: The trip hasn't been determined";
    exit;
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>TerraNova | <?php echo $tour['name']; ?></title>
  <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@400;500;600;700;900&family=DM+Sans:wght@300;400;500;600;700&family=DM+Mono:wght@400;500&display=swap" rel="stylesheet">
  <link rel="stylesheet" href="../assets/css/tour-details.css">
</head>
<body>
  <!-- <nav class="navbar">
    <div class="nav-logo">
      <div class="logo-icon">🌿</div>
      <span class="logo-text">Terra<span>Nova</span></span>
    </div>
    <ul class="nav-links">
      <li><a href="home.php">Home</a></li>
      <li><a href="tour-details.php" class="active">Tours</a></li>
      <li><a href="../user/booking.php">Booking</a></li>
      <li><a href="user-profile.php">Profile</a></li>
     
    </ul>
     <div class="nav-user">
    <?php if (isset($_SESSION['userName'])): ?>
        <span>👋 <?= htmlspecialchars($_SESSION['userName']) ?></span>
        <a href="../Auth/logout.php" style="margin-left:10px;color:#ef4444;">Sign out</a>
    <?php endif; ?>
  
  </nav> -->
  <div class="detail-container" id="tourDetail">
    <div class="tour-content-wrapper"> 
        <div class="tour-header">
            <h1><?php echo $tour['name']; ?></h1>
            <p class="location">📍 <?php echo $tour['location']; ?></p>
        </div>
        
        <div class="tour-main-content">
            <img src="../assets/images/<?php echo $tour['image_url']; ?>" alt="<?php echo $tour['name']; ?>" class="main-tour-img">
            
            <div class="tour-description">
                <h3>Description</h3>
                <p><?php echo $tour['description']; ?></p>
                <h3>Itinerary</h3>
                <p><?php echo $tour['itinerary_details']; ?></p>
            </div>
        </div>
    </div>
</div>

  <div class="info-sections">
    <div class="card">
      <h3>🌱 Sustainability Score Calculation</h3>
      <p>Based on: Waste Management, Local Hiring, Carbon Footprint, Wildlife Impact</p>
      <div class="score-bar">
          <div class="score-fill" id="scoreFill" style="width: <?php echo $tour['sustainability_score']; ?>%;"></div>
      </div>
      <p id="scoreDetails">Current Score: <strong><?php echo $tour['sustainability_score']; ?>/100</strong></p>
    </div>

    <div class="card">
      <h3>✨ Experience Variants</h3>
      <div class="variant-group">
        <button class="variant-btn" onclick="selectVariant('standard', <?php echo $tour['price']; ?>)">
            🌿 Standard ($<?php echo $tour['price']; ?>)<br><small>Group of 8 max</small>
        </button>
        <button class="variant-btn" onclick="selectVariant('luxury', <?php echo $tour['price'] * 2; ?>)">
            ✨ Eco-Luxury ($<?php echo $tour['price'] * 2; ?>)<br><small>Private group of 2</small>
        </button>
      </div>
    </div>

    <div class="card">
      <h3>📅 Seasonal Availability</h3>
      <p id="seasonalMsg">Best time to visit: <strong><?php echo $tour['season']; ?></strong></p>
      <p id="capacityMsg">Available Seats: <?php echo $tour['available_seats']; ?></p>
    </div>

    <div class="card">
      <h3>➕ Add-ons</h3>
      <label><input type="checkbox" id="carbonOffset" onchange="updateTotal()"> 🌳 Carbon Offset (+$4.20)</label>
      <label><input type="checkbox" id="photoPackage" onchange="updateTotal()"> 📸 Photo Package (+$15)</label>
      <label><input type="checkbox" id="mealAddon" onchange="updateTotal()"> 🍱 Local Meal (+$12)</label>
    </div>
    <button class="btn-book" id="bookNowBtn" onclick="window.location.href='../user/booking.php?id=<?php echo $tour['id']; ?>'">Book Now →</button>
  </div>

  <script>
    let selectedVariantPrice = <?php echo $tour['price']; ?>;
  </script>
  <script src="../assets/java/tour-details.js"></script>
   <?php include "../views/footer.php"; ?>

</body>
</html>