<?php

error_reporting(E_ALL);
ini_set('display_errors', 1);

require '../db/connect.php'; 

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $email = trim($_POST['email']);

    
    $stmt = $conn->prepare("SELECT id FROM register WHERE email = ?");
    if (!$stmt) { die("SQL Error: " . $conn->error); }
    
    $stmt->bind_param("s", $email);
    $stmt->execute();
    $result = $stmt->get_result();

    if ($result->num_rows > 0) {
        session_start();
        $_SESSION['reset_email'] = $email;

        header("Location: reset_new_password.php");
        exit(); 
    } else {
        echo "<script>alert('Email not found in our database!'); window.location='forgot_password.php';</script>";
    }
} else {
    echo "No data received. Make sure you clicked the button!";
}
?>