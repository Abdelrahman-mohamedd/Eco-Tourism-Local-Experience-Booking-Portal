<?php



require_once 'DBController.php';

if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['request_withdrawal'])) {
    $db = DBController::getInstance();
    $amount = $_POST['amount'];

   
    
    if ($amount > 0) {

        header("Location: ../views/guide-dashboard.php?msg=request_sent");
    } else {
        header("Location: ../views/guide-dashboard.php?msg=invalid_amount");
    }
    exit();
} else {

    header("Location: ../views/guide-dashboard.php");
    exit();
}