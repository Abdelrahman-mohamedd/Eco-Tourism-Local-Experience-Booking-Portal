<?php
if (session_status() === PHP_SESSION_NONE) { session_start(); }

require_once __DIR__ . '/../models/BaseModel.php';
require_once __DIR__ . '/../models/Users.php';
require_once __DIR__ . '/../controller/AuthController.php';

$err_msg = ""; 

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    if (!empty($_POST['email']) && !empty($_POST['password'])) {
        $user = new Users();
        $auth = new AuthController();
        
        $user->email = $_POST['email'];
        $user->password = $_POST['password'];

        if ($auth->login($user)) {
            $role = $_SESSION["userRole"];
            if ($role == "admin") {
                header("location: ../views/admin-panel.php");
            } else if ($role == "guide") {
                header("location: ../views/guide-dashboard.php");
            } else {
                header("location: ../views/home.php");
            }
            exit();
        } else {
            $err_msg = isset($_SESSION["errMsg"]) ? $_SESSION["errMsg"] : "Invalid Email or Password!";
            unset($_SESSION["errMsg"]);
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
  <title>TerraNova | Login</title>
  <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@400;500;600;700;900&family=DM+Sans:wght@300;400;500;600;700&family=DM+Mono:wght@400;500&display=swap" rel="stylesheet">
  <link rel="stylesheet" href="../assets/css/login.css">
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
        <div class="auth-icon">🌿</div>
        <h1>Welcome Back</h1>
        <p>Sign in to continue your eco-adventure</p>
      </div>

      <form id="loginForm" action="login.php" method="POST" onsubmit="return valLogin(event)">
        <?php if(!empty($err_msg)): ?>
            <div class="alert-box">
                <span class="alert-icon">⚠️</span>
                <span class="alert-text"><?php echo $err_msg; ?></span>
            </div>
        <?php endif; ?>

        <div class="input-group">
            <label>Email Address</label>
            <input type="email" name="email" id="loginEmail" value="<?php echo isset($_POST['email']) ? htmlspecialchars($_POST['email']) : ''; ?>">
            <span class="error-msg" id="loginEmailError"></span>
        </div> 

        <div class="input-group">
            <label>Password</label>
            <div class="password-wrapper">
                <input type="password" name="password" id="loginPassword">
                <span class="toggle-password" onclick="togglePassword('loginPassword')">👁️</span>
            </div>
            <span class="error-msg" id="loginPassError"></span>
        </div>

        <div class="auth-options">
            <label class="remember-me">
                <input type="checkbox" name="remember"> 
                <span>Remember me</span>
            </label>
            <a href="forgot_password.php" class="forgot-link">Forgot password?</a>
        </div>

        <button type="submit" class="btn-auth">Sign In →</button>

        <div class="auth-footer">
            Don't have an account? <a href="register.php">Sign up</a>
        </div>
      </form>
    </div>
  </div>

  <div id="toast" class="toast"></div>
  <script src="../assets/java/login.js"></script>

 
  <?php include "../views/footer.php"; ?>

</body>
</html>