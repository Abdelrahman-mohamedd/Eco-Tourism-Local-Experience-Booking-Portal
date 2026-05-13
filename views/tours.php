<?php
require_once '../controller/check_auth.php';
require_once '../Models/Experience.php'; 
include_once 'navbar.php';
$expObject = new Experience();

$loc = isset($_GET['location']) ? $_GET['location'] : '';
$cat = isset($_GET['category']) ? $_GET['category'] : '';
$pri = isset($_GET['price']) ? $_GET['price'] : '';

$all_tours = $expObject->getAllTours($loc, $cat, $pri);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>TerraNova | Tours</title>
    <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@700&family=DM+Sans:wght@400;500;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="../assets/css/tours.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
</head>
<body>



    <div class="search-section">
        <span class="search-label">FIND YOUR NEXT ECO-ADVENTURE</span>
        <form class="search-bar" action="tours.php" method="GET">
            <div class="search-field">
                <span class="search-field-label">Destination</span>
                <input type="text" name="location" placeholder="Where to?" value="<?php echo htmlspecialchars($loc); ?>">
            </div>
            
            <div class="search-field">
                <span class="search-field-label">Category</span>
                <select name="category">
                    <option value="">All Categories</option>
                    <option value="Hiking" <?php if($cat == 'Hiking') echo 'selected'; ?>>Hiking</option>
                    <option value="Wildlife" <?php if($cat == 'Wildlife') echo 'selected'; ?>>Wildlife</option>
                    <option value="Historical" <?php if($cat == 'Historical') echo 'selected'; ?>>Historical</option>
                </select>
            </div>

            <div class="search-field">
                <span class="search-field-label">Budget</span>
                <input type="number" name="price" placeholder="Max Price" value="<?php echo htmlspecialchars($pri); ?>">
            </div>
            
            <button type="submit" class="search-btn">Search</button>
        </form>
    </div>

    <div class="tours-container">
        <div class="header-section">
            <h1>Handpicked by Our Sustainability Team</h1>
        </div>

        <div class="tours-grid">
            <?php if (!empty($all_tours)): ?>
                <?php foreach ($all_tours as $tour): ?>
                    <div class="tour-card">
                        <img src="../assets/images/<?php echo $tour['image_url']; ?>" class="tour-img" alt="<?php echo $tour['name']; ?>">
                        <div class="tour-content">
                            <h3 class="tour-title"><?php echo htmlspecialchars($tour['name']); ?></h3>
                            <p class="location"><i class="fas fa-map-marker-alt"></i> <?php echo $tour['location']; ?></p>
                            <div class="tour-footer">
                                <span class="price">$<?php echo $tour['price']; ?></span>
                                <a href="tour-details.php?id=<?php echo $tour['id']; ?>" class="btn-details">Details</a>
                            </div>
                        </div>
                    </div>
                <?php endforeach; ?>
            <?php else: ?>
                <p class="no-results">No experiences found for your search.</p>
            <?php endif; ?>
        </div>
    </div>
 <?php include "../views/footer.php"; ?>
</body>
</html>