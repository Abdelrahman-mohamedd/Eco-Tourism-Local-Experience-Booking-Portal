<?php
require_once '../controller/check_auth.php';
include_once 'navbar.php';
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Safety Guidelines | TerraNova</title>
    <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@700&family=DM+Sans:wght@400;500;700&display=swap" rel="stylesheet">
       <link rel="stylesheet" href="../assets/css/safety.css">

</head>
<body>
   

<div class="container">
    <div class="header">
        <h1>Safety First</h1>
        <p>Your well-being is our top priority. We ensure every eco-adventure is as safe as it is authentic.</p>
    </div>

    <div class="guidelines-grid">
        <!-- Card 1 -->
        <div class="guide-card">
            <div class="icon-box">🛡️</div>
            <h3>Verified Guides</h3>
            <ul>
                <li>All guides undergo strict background checks.</li>
                <li>Certification in First Aid and Wilderness Safety.</li>
                <li>Regular training on sustainable tourism protocols.</li>
            </ul>
        </div>

        <!-- Card 2 -->
        <div class="guide-card">
            <div class="icon-box">🧭</div>
            <h3>Smart Navigation</h3>
            <ul>
                <li>GPS-tracked routes for remote expeditions.</li>
                <li>Pre-defined safe zones and exit points.</li>
                <li>Real-time weather monitoring for all tours.</li>
            </ul>
        </div>

        <!-- Card 3 -->
        <div class="guide-card">
            <div class="icon-box">🥾</div>
            <h3>Gear & Prep</h3>
            <ul>
                <li>Detailed packing lists provided for every trip.</li>
                <li>Mandatory safety briefing before departure.</li>
                <li>High-quality, eco-friendly safety equipment.</li>
            </ul>
        </div>

        <!-- Card 4 -->
        <div class="guide-card">
            <div class="icon-box">🤝</div>
            <h3>Support 24/7</h3>
            <ul>
                <li>Dedicated emergency support line.</li>
                <li>Instant communication via our mobile app.</li>
                <li>Local authorities contact sync for every location.</li>
            </ul>
        </div>
    </div>

    <div class="emergency-banner">
        <div class="emergency-text">
            <h2>Need Immediate Assistance?</h2>
            <p>Our support team is available 24/7 to help you with any safety concerns.</p>
        </div>
        <div class="emergency-action">
            <span style="font-size: 1.5rem; font-weight: 700; border: 2px solid var(--accent-gold); padding: 10px 20px; border-radius: 10px;">
                📞 +20 123 456 789
            </span>
        </div>
    </div>

    <div style="text-align: center;">
        <a href="home.php" class="btn-home">Return to Homepage</a>
    </div>
</div>
 <?php include "../views/footer.php"; ?>
</body>
</html>