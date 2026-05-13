<?php
require_once __DIR__ . '/../models/Users.php';

class AuthController {

public function login(Users $user) {
  
    $query = "SELECT * FROM users WHERE email = '$user->email'";
    $result = $user->executeQuery($query);

    if ($result && $result->num_rows > 0) {
        $row = $result->fetch_assoc();
        
       
        if (password_verify($user->password, $row['password'])) {
            
           
            if ($row['is_blocked'] == 1) {
                $_SESSION["errMsg"] = "Your account has been blocked. Please contact the administrator for further information.";
                return false;
            }

           
            $_SESSION["userId"] = $row["id"];
            $_SESSION["userName"] = $row["name"];
            $_SESSION["userRole"] = $row["role"];
            return true;
        }
    }
    
    $_SESSION["errMsg"] = "Invalid email or password!";
    return false;
}


    public function register(Users $user, $role) {
    if (session_status() === PHP_SESSION_NONE) { session_start(); }

    
    if (empty($user->name) || strlen($user->name) < 3 || is_numeric($user->name)) {
        $_SESSION["err_msg"] = "Name must be at least 3 characters and not a number.";
        return false;
    }

    
    if (!filter_var($user->email, FILTER_VALIDATE_EMAIL)) {
        $_SESSION["err_msg"] = "Invalid email format.";
        return false;
    }

   
    $check = $user->executeQuery("SELECT id FROM users WHERE email = '$user->email'");
    if ($check && $check->num_rows > 0) {
        $_SESSION["err_msg"] = "Email already exists!";
        return false;
    }

    
    $pass = $user->password;
    if (!preg_match('@[A-Z]@', $pass) || !preg_match('@[0-9]@', $pass) || !preg_match('@[^\w]@', $pass) || strlen($pass) < 8) {
        $_SESSION["err_msg"] = "Password must be 8+ chars with uppercase, number, and symbol.";
        return false;
    }

   
    $hashed = password_hash($user->password, PASSWORD_DEFAULT);
    $query = "INSERT INTO users (name, email, password, role) VALUES ('$user->name', '$user->email', '$hashed', '$role')";
    
    return $user->executeQuery($query);
}

}