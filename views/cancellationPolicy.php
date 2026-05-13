<?php
require_once '../controller/check_auth.php';
// include_once 'navbar.php';
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Cancellation Policy | TerraNova</title>
    
    <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@700&family=DM+Sans:wght@400;500&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="../assets/css/cancellation.css">
    
    <style>
      
    </style>
</head>
<body>
   

    <div class="policy-container">
        <div class="policy-header">
            <h1>TerraNova</h1>
            <p>Our commitment to a fair and sustainable travel experience</p>
        </div>

        <div class="policy-card">
            <div class="policy-title">
                <span>📜</span> Cancellation & Refund Policy
            </div>

            <div class="policy-item">
                <div class="dot green-dot"></div>
                <div class="status-text">48+ hours before</div>
                <span class="refund-arrow">→</span>
                <div class="refund-detail">Full refund <strong>(100%)</strong></div>
            </div>

            <div class="policy-item">
                <div class="dot orange-dot"></div>
                <div class="status-text">24–48 hours before</div>
                <span class="refund-arrow">→</span>
                <div class="refund-detail">Partial refund <strong>(50%)</strong></div>
            </div>

            <div class="policy-item">
                <div class="dot red-dot"></div>
                <div class="status-text">Less than 24 hours</div>
                <span class="refund-arrow">→</span>
                <div class="refund-detail">No refund <strong>(0%)</strong></div>
            </div>
        </div>

        <div class="note-box">
            <strong>* Please note:</strong> All cancellation requests must be submitted through your dashboard. Transaction fees may apply depending on your payment provider.
        </div>

        <div style="text-align: center; margin-top: 30px;">
            <a href="home.php" style="color: var(--primary-green); text-decoration: none; font-weight: 500;">← Back to Home</a>
        </div>
    </div>

</body>
</html>