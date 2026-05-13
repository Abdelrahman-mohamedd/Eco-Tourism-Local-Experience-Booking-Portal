<?php
require_once '../controller/DBController.php';
require_once '../controller/check_auth.php';
include_once 'navbar.php';

$db = DBController::getInstance();
$guide_id = 134; 

$message = "";

if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['add_experience'])) {
   
    $description = $_POST['description'];
    $location = $_POST['location'];
    $price = $_POST['price'];
    $tier = $_POST['tier'];
    $capacity = $_POST['capacity'];
    $available_seats = $capacity; 
    $sustainability_score = $_POST['sustainability_score'];
    $itinerary_details = $_POST['itinerary_details'];
    $cancellation_policy = $_POST['cancellation_policy'];
    $category = $_POST['category'];
    $season = $_POST['season'];
    $required_resources = $_POST['required_resources'];
    $start_date = $_POST['start_date'];
    $end_date = $_POST['end_date'];
    $image_url = $_POST['image_url'];
    $tags = $_POST['tags'];
    

    $approval_status = 'pending';
    $is_active = 1;

   
    $sql = "INSERT INTO experiences (
                guide_id, description, location, price, tier, capacity, 
                available_seats, sustainability_score, itinerary_details, 
                cancellation_policy, category, season, required_resources, 
                start_date, end_date, image_url, approval_status, tags, is_active
            ) VALUES (
                '$guide_id', '$description', '$location', '$price', '$tier', '$capacity', 
                '$available_seats', '$sustainability_score', '$itinerary_details', 
                '$cancellation_policy', '$category', '$season', '$required_resources', 
                '$start_date', '$end_date', '$image_url', '$approval_status', '$tags', '$is_active'
            )";

  
    if ($db->getConnection()->query($sql)) {
        $message = "<div class='alert alert-success'>Experience added successfully and is pending approval!</div>";
    } else {
        $message = "<div class='alert alert-danger'>Error: " . $db->getConnection()->error . "</div>";
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>TerraNova | Add New Experience</title>
    <link href="https://fonts.googleapis.com/css2?family=DM+Sans:wght@400;500;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="../assets/css/guide-dashboard.css">
    <style>
        .form-container { max-width: 800px; margin: 40px auto; background: white; padding: 30px; border-radius: 12px; box-shadow: 0 4px 15px rgba(0,0,0,0.1); }
        .form-grid { display: grid; grid-template-columns: 1fr 1fr; gap: 20px; }
        .form-group { margin-bottom: 15px; }
        .form-group label { display: block; margin-bottom: 5px; font-weight: bold; color: #4d7c5f; }
        .form-group input, .form-group textarea, .form-group select { width: 100%; padding: 10px; border: 1px solid #ddd; border-radius: 8px; font-family: inherit; }
        .full-width { grid-column: span 2; }
        .btn-submit { background: #00b894; color: white; border: none; padding: 15px 30px; border-radius: 8px; cursor: pointer; font-weight: bold; font-size: 1rem; width: 100%; transition: 0.3s; }
        .btn-submit:hover { background: #009475; }
        .alert { padding: 15px; border-radius: 8px; margin-bottom: 20px; text-align: center; }
        .alert-success { background: #e6f7f0; color: #2ecc71; border: 1px solid #2ecc71; }
        .alert-danger { background: #fff0f0; color: #e74c3c; border: 1px solid #e74c3c; }
    </style>
</head>
<body>
    <div class="form-container">
        <h2>🌿 Create New Experience</h2>
        <p>Fill in the details to list your tour on TerraNova</p>
        <hr style="margin-bottom: 25px; border: 0; border-top: 1px solid #eee;">

        <?php echo $message; ?>

        <form action="" method="POST" class="form-grid">
            <!-- الأساسيات -->
            <div class="form-group full-width">
                <label>Experience Description</label>
                <textarea name="description" rows="3" placeholder="Describe the tour..." required></textarea>
            </div>

            <div class="form-group">
                <label>Location</label>
                <input type="text" name="location" placeholder="e.g. Siwa Oasis, Egypt" required>
            </div>

            <div class="form-group">
                <label>Price ($)</label>
                <input type="number" name="price" step="0.01" required>
            </div>

            <div class="form-group">
                <label>Tier</label>
                <select name="tier">
                    <option value="Bronze">Bronze</option>
                    <option value="Silver">Silver</option>
                    <option value="Gold">Gold</option>
                </select>
            </div>

            <div class="form-group">
                <label>Capacity (Total Seats)</label>
                <input type="number" name="capacity" required>
            </div>

            <div class="form-group">
                <label>Sustainability Score (1-10)</label>
                <input type="number" name="sustainability_score" step="0.1" min="0" max="10" value="9.9">
            </div>

            <div class="form-group">
                <label>Category</label>
                <input type="text" name="category" placeholder="e.g. Eco-Tourism, Desert Trek">
            </div>

            <!-- تفاصيل إضافية -->
            <div class="form-group full-width">
                <label>Itinerary Details</label>
                <textarea name="itinerary_details" rows="3" placeholder="Day 1: ... Day 2: ..."></textarea>
            </div>

            <div class="form-group full-width">
                <label>Cancellation Policy</label>
                <textarea name="cancellation_policy" rows="2" placeholder="Rules for refunding..."></textarea>
            </div>

            <div class="form-group">
                <label>Season</label>
                <select name="season">
                    <option value="All Year">All Year</option>
                    <option value="Winter">Winter</option>
                    <option value="Spring">Spring</option>
                    <option value="Summer">Summer</option>
                    <option value="Autumn">Autumn</option>
                </select>
            </div>

            <div class="form-group">
                <label>Image URL</label>
                <input type="text" name="image_url" placeholder="http://image-link.com/photo.jpg">
            </div>

            <div class="form-group">
                <label>Start Date</label>
                <input type="date" name="start_date">
            </div>

            <div class="form-group">
                <label>End Date</label>
                <input type="date" name="end_date">
            </div>

            <div class="form-group full-width">
                <label>Required Resources</label>
                <textarea name="required_resources" placeholder="e.g. Hiking boots, water bottle..."></textarea>
            </div>

            <div class="form-group full-width">
                <label>Tags (Comma separated)</label>
                <input type="text" name="tags" placeholder="Eco, Nature, Adventure">
            </div>

            <div class="form-group full-width">
                <button type="submit" name="add_experience" class="btn-submit">List Experience</button>
                <a href="guide-dashboard.php" style="display:block; text-align:center; margin-top:15px; color:#666; text-decoration:none;">Back to Dashboard</a>
            </div>
        </form>
    </div>
</body>
</html>