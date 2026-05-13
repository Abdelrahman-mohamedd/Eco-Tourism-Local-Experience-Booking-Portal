<?php
require_once '../controller/DBController.php'; 
session_start();

$db = DBController::getInstance();
$connection = $db->getConnection(); 

if ($_SERVER["REQUEST_METHOD"] == "POST") {
   
    if (empty($_SESSION['userId'])) {
        die("Error: User ID is missing in session. Please login again.");
    }

    $user_id = $_SESSION['userId'];
    $bio = mysqli_real_escape_string($connection, $_POST['bio']);
    $experience = (int)$_POST['experience'];
    
    $languages_string = isset($_POST['languages']) ? implode(", ", $_POST['languages']) : "";


    $image_name = time() . "_" . basename($_FILES["profile_image"]["name"]);
    move_uploaded_file($_FILES["profile_image"]["tmp_name"], "../Uploads/Profiles/" . $image_name);


    $sql = "INSERT INTO guides (user_id, profile_image, languages, bio, years_of_experience) 
            VALUES ('$user_id', '$image_name', '$languages_string', '$bio', '$experience')
            ON DUPLICATE KEY UPDATE 
            profile_image = '$image_name', 
            languages = '$languages_string', 
            bio = '$bio', 
            years_of_experience = '$experience'";

    if ($connection->query($sql)) {
      
        
        
        session_unset();
        session_destroy(); 

      
        header("Location: ../auth/login.php?message=setup_complete");
        exit(); 
        
    } else {
        echo "Error: " . $connection->error;
    }
}
?>