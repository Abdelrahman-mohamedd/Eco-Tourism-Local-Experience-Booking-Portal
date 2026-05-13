<?php
require_once '../controller/DBController.php';
require_once '../controller/check_auth.php';
include_once 'navbar.php';
$db = new DBController();


$tours = $db->select("SELECT * FROM experiences WHERE approval_status = 'approved' AND is_active = 1 ORDER BY sustainability_score DESC LIMIT 3");$toursCountData = $db->select("SELECT COUNT(*) as total FROM experiences WHERE approval_status = 'approved'");
$toursCount = $toursCountData[0]['total'] ?? 0;

$guidesCountData = $db->select("SELECT COUNT(*) as total FROM guides");
$guidesCount = $guidesCountData[0]['total'] ?? 0;
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>TerraNova | Eco-Tourism Home</title>
  <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@400;500;600;700;900&family=DM+Sans:wght@300;400;500;600;700&family=DM+Mono:wght@400;500&display=swap" rel="stylesheet">
  <link rel="stylesheet" href="../assets/css/home.css">
</head>
<body>
   <!-- <nav class="navbar">
    <div class="nav-logo">
      <div class="logo-icon">🌿</div>
      <span class="logo-text">Terra<span>Nova</span></span>
    </div>
    <ul class="nav-links">
      <li><a class="active" href="home.php">Home</a></li>
      <li><a href="tours.php" >Tours</a></li>
      <li><a href="../user/booking.php">Booking</a></li>
      <li><a href="user-profile.php">Profile</a></li> -->
      <!-- <li><a href="user-profile.php">Profile</a></li>
      <li><a href="guide-dashboard.php">Guide</a></li>
      <li><a href="admin-panel.php">Admin</a></li> -->
    <!-- </ul> -->
    <!-- <div class="nav-actions">
      <button class="btn-ghost">Sign In</button>
      <button class="btn-primary">Become a Guide</button>
    </div> -->
    <!-- <div class="nav-user">
    <?php if (isset($_SESSION['userName'])): ?>
        <span>👋 <?= htmlspecialchars($_SESSION['userName']) ?></span>
        <a href="../Auth/logout.php" style="margin-left:10px;color:#ef4444;">Sign out</a>
    <?php endif; ?>
</div>
  </nav> -->

  <section class="hero">
    <div class="hero-left">
      <div class="hero-badge">🌍 Verified Eco-Tourism Platform</div>
      <h1 class="hero-headline">Travel That<br><em>Gives Back</em><br>to the Earth</h1>
      <p class="hero-subtitle">Connect with certified local guides offering authentic, sustainable experiences. Every booking funds conservation.</p>
      <div class="hero-cta">
        <button class="btn-hero" onclick="scrollToTours()">🌿 Explore Experiences</button>
        <button class="btn-hero-outline">Learn Our Impact →</button>
      </div>
      
      <div class="hero-stats">
          <div class="stat-item">
              <span class="stat-num"><?php echo $toursCount; ?>+</span>
              <span class="stat-label">Eco Experiences</span>
          </div>
          <div class="stat-item">
              <span class="stat-num"><?php echo $guidesCount; ?></span>
              <span class="stat-label">Verified Guides</span>
          </div>
          <div class="stat-item">
              <span class="stat-num">83</span> 
              <span class="stat-label">Countries</span>
          </div>
      </div>
    </div>
    <div class="hero-right">
      <div class="hero-mosaic">
        <div class="mosaic-cell">🌳</div><div class="mosaic-cell">🏔️</div>
        <div class="mosaic-cell">🌊</div><div class="mosaic-cell">🌾</div>
        <div class="mosaic-cell">🦋</div><div class="mosaic-cell">🌺</div>
      </div>
      <div class="eco-float-card"><div class="eco-card-label">Eco-Leaf Rating</div><div class="eco-leaves">🌿🌿🌿🌿🌿</div><div class="eco-score-label">Platinum Certified · 96/100</div></div>
    </div>
  </section>

  <section class="section" id="tours-section">
    <div class="section-header">
        <div>
            <div class="section-eyebrow">Featured Experiences</div>
          <h2 class="section-title">Highest Rated: The Sustainability Champions</h2>
        </div>
    </div>
    <div class="experiences-grid" id="toursGrid">
        <?php if (!empty($tours)): ?>
            <?php foreach ($tours as $tour): ?>
                <div class="experience-card">
                    <div class="card-image">
                        <img src="../assets/images/<?php echo !empty($tour['image_url']) ? $tour['image_url'] : 'default.jpg'; ?>" alt="Tour Image">
                        <div class="card-badge">Rating: <?php echo $tour['sustainability_score']; ?>/100</div>
                    </div>
                    <div class="card-info">
                        <h3 class="card-title"><?php echo $tour['name']; ?></h3>
                        <p class="card-location">📍 <?php echo $tour['location']; ?></p>
                        <div class="card-footer">
                            <span class="card-price">$<?php echo $tour['price']; ?></span>
                            <a href="tour-details.php?id=<?php echo $tour['id']; ?>" class="btn-details">View Details</a>
                        </div>
                    </div>
                </div>
            <?php endforeach; ?>


<div class="view-all-wrapper">
<a href="tours.php" class="view-all-btn">View All Tours</a>
</div>
        <?php else: ?>
            <p>No experiences found. Add some in the database!</p>
        <?php endif; ?>
    </div>
  </section>


  <script>
    function scrollToTours() {
        const target = document.getElementById('tours-section');
        target.scrollIntoView({ behavior: 'smooth' });
    }
  </script>
   <?php include "../views/footer.php"; ?>
</body>
</html>