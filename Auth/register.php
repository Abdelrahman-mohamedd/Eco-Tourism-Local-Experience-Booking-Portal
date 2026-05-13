<?php
if (session_status() === PHP_SESSION_NONE) { session_start(); }

require_once __DIR__ . '/../models/BaseModel.php';
require_once __DIR__ . '/../models/Users.php';
require_once __DIR__ . '/../controller/AuthController.php';

$err_msg = ""; 

if (isset($_POST['name'], $_POST['email'], $_POST['password'], $_POST['conf_pass'])) {

    if (!empty($_POST['name']) && !empty($_POST['email']) && !empty($_POST['password']) && !empty($_POST['conf_pass'])) {
        
      
        if ($_POST['password'] !== $_POST['conf_pass']) {
            $err_msg = "Passwords do not match!";
        } else {
            $user = new Users();
            $auth = new AuthController();
            
            $user->name = $_POST['name'];
            $user->email = $_POST['email'];
            $user->password = $_POST['password']; 


      

            
            $selectedRole = isset($_POST['role']) ? $_POST['role'] : "user";

            
            if ($auth->register($user, $selectedRole)) { 


            $_SESSION['userId'] = $user->db->insert_id;
                
                
                $role = $selectedRole;

                if ($role == "admin") {
                    header("location: ../admin/admin-panel.php"); 
                } else if ($role == "guide") {
                    header("location: ../Auth/guide_setup.php");
                } else {
                  header("location: ../auth/login.php?message=user_registered");
        exit();
                }
                exit();
            } else {
               
                $err_msg = isset($_SESSION["err_msg"]) ? $_SESSION["err_msg"] : "Registration failed! Please try again.";
                unset($_SESSION["err_msg"]); 
            }
        }
    } else {
        $err_msg = "Please fill all the fields!";
    }
}
?>



<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>TerraNova | Sign Up</title>
  <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@400;500;600;700;900&family=DM+Sans:wght@300;400;500;600;700&family=DM+Mono:wght@400;500&display=swap" rel="stylesheet">
  <link rel="stylesheet" href="../assets/css/register.css">
</head>


<body>
  <nav class="navbar">
    <div class="nav-logo">
      <div class="logo-icon">🌿</div>
      <span class="logo-text">Terra<span>Nova</span></span>
    </div>
  
  </nav>


  <div class="auth-container">
    <div class="auth-card">
      <div class="auth-header">
        <div class="auth-icon">🌱</div>
        <h1>Join TerraNova</h1>
        <p>Start your sustainable travel journey</p>
      </div>

 <form id="registerForm" action="register.php" method="POST" onsubmit="return val(event)">
  <?php if($err_msg != ""): ?>
      <div style="color: red; background: #ffeeee; padding: 10px; border-radius: 5px; margin-bottom: 15px;">
          <?php echo $err_msg; ?>
      </div>
  <?php endif; ?>


  <div class="input-group">
  <label>Full Name</label>
  <input type="text" name="name" id="regName" placeholder="Enter your full name" value="<?php echo isset($_POST['name']) ? htmlspecialchars($_POST['name']) : ''; ?>" required  >
  <span class="error-msg" id="nameError"></span> </div>

  <div class="input-group">
  <label>Email Address</label>
  <input type="email" name="email" id="regEmail" placeholder="hello@terranova.com" value="<?php echo isset($_POST['email']) ? htmlspecialchars($_POST['email']) : ''; ?>" required>
  <span class="error-msg" id="emailError"></span>
</div>

  


<div class="input-group">
    <label>Password</label>
    <div class="password-wrapper" style="position: relative;">
        <input type="password" name="password" id="regPassword" placeholder="••••••••">
        <span class="toggle-password" onclick="togglePassword('regPassword')">👁️</span>
    </div>
    <span class="error-msg" id="passError"></span>
</div>

  

 <div class="input-group">
  <label>Confirm Password</label>
  <input type="password" name="conf_pass" id="regConfirmPassword" placeholder="Confirm password">
  <span class="error-msg" id="confError"></span>
</div>


  <div class="input-group">
  <label>Account Type :</label>
  <div class="radio-group" style="display: flex; gap: 50px; margin-top: 20px;">
    <label class="radio-option">
      <input type="radio" name="role" value="user" checked> 🌿 Traveler
    </label>
    <label class="radio-option">
      <input type="radio" name="role" value="guide"> 🗺️ Local Guide
    </label>
  </div>
</div>

  <button type="submit" class="btn-auth">Create Account →</button>
</form>


      <div class="auth-footer">
        Already have an account? <a href="login.php">Sign in</a>
      </div>
    </div>

    <div class="auth-info">
      <div class="info-card">
        <h3>✨ What you get</h3>
        <ul>
          <li>✓ 10% off your first booking</li>
          <li>✓ Carbon offset credits</li>
          <li>✓ Verified eco-certified tours</li>
          <li>✓ 24/7 sustainable travel support</li>
        </ul>
        <div class="eco-promise">
          <p>🌍 For every new member, we plant a tree.</p>
        </div>
      </div>
    </div>
  </div>

  <div id="toast" class="toast"></div>
  <script src="../assets/java/register.js"></script>
  <div id="toast" class="toast" style="display:none; position:fixed; top:20px; right:20px; padding:15px; color:white; border-radius:8px; z-index:1000;"></div>
    <?php include "../views/footer.php"; ?>

</body>
</html>