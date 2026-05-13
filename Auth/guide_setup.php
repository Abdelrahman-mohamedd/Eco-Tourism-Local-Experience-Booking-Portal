<?php
require_once '../controller/check_auth.php';
// include_once 'navbar.php';
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Complete Your Profile - TerraNova</title>
    
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@700&family=DM+Sans:wght@400;500;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="../assets/css/register.css">

    <link rel="stylesheet" href="../assets/css/guide_setup.css">

</head>
<body>



<div class="register-container">
    <div class="register-card">
        <div class="form-header text-center mb-4">
            <div class="auth-icon" style="font-size: 2rem;">🌱</div>
            <h2 style="
    font-family: 'DM Sans', sans-serif; 
    font-weight: 700; 
    color: #2d5a27; 
    font-size: 26px; 
    line-height: 1.4;
    text-align: center;
     background: linear-gradient(to right, #2d5a27, #4e9344);
     background-clip: text;
     -webkit-background-clip: text;
     -webkit-text-fill-color: transparent;">
    Complete your guide profile to start your journey!!
</h2>
            <p class="text-muted small"></p>
        </div>
        
        <form  id="guideForm" action="../models/save_guide_details.php" method="POST" enctype="multipart/form-data" onsubmit="return valGuideSetup(event) ">
            
            <div class="form-group mb-4">
                <label class="fw-bold small mb-2 d-block">Profile Picture:</label>
                <input type="file" name="profile_image" clss="form-control" accept=".jpg, .jpeg, .png" required>
                
                <span class="error-msg" id="picError"></span>
            </div>


            

            <div class="form-group mb-4">
                <label class="fw-bold small mb-2 d-block">Languages You Speak:</label>
                <div class="languages-grid" id="languagesBox">
                    <div class="form-check"><input class="form-check-input" type="checkbox" name="languages[]" value="Arabic" id="l1"><label class="form-check-label small" for="l1">Arabic</label></div>
                    <div class="form-check"><input class="form-check-input" type="checkbox" name="languages[]" value="English" id="l2"><label class="form-check-label small" for="l2">English</label></div>
                    <div class="form-check"><input class="form-check-input" type="checkbox" name="languages[]" value="French" id="l3"><label class="form-check-label small" for="l3">French</label></div>
                    <div class="form-check"><input class="form-check-input" type="checkbox" name="languages[]" value="German" id="l4"><label class="form-check-label small" for="l4">German</label></div>
                    <div class="form-check"><input class="form-check-input" type="checkbox" name="languages[]" value="Spanish" id="l5"><label class="form-check-label small" for="l5">Spanish</label></div>
                    <div class="form-check"><input class="form-check-input" type="checkbox" name="languages[]" value="Italian" id="l6"><label class="form-check-label small" for="l6">Italian</label></div>
                    <div class="form-check"><input class="form-check-input" type="checkbox" name="languages[]" value="Russian" id="l7"><label class="form-check-label small" for="l7">Russian</label></div>
                    <div class="form-check"><input class="form-check-input" type="checkbox" name="languages[]" value="Chinese" id="l8"><label class="form-check-label small" for="l8">Chinese</label></div>
               <span class="error-msg" id="langError"></span>
             </div>
            </div>

            <div class="form-group mb-4">
                <label class="fw-bold small mb-2 d-block">Short Bio:</label>
                <textarea name="bio" class="form-control" rows="3" placeholder="Tell travelers about yourself..." style="border-radius: 12px;" required></textarea>
           <span class="error-msg" id="bioError"></span>
         </div>

            <div class="experience-group">
                <label class="experience-label">Years of Experience:</label>
                <input type="number" name="experience" class="form-control experience-input" min="0" required>
                <span class="error-msg" id="expError"></span>
            </div>

            <button type="submit" class="btn-submit" >Finish Setup →</button>
        </form>
    </div>
</div>
    <script src="../assets/java/guide_setup.js" defer></script>

    
</body>
</html>