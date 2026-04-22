<?php
session_start();
require '../db/connect.php';


if (!isset($_SESSION['reset_email'])) {
    header("Location: ../forms/forgot_password.php");
    exit();
}

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $email = $_SESSION['reset_email'];
    $new_pass = $_POST['new_password'];
    $confirm_pass = $_POST['confirm_password'];

    
    if ($new_pass !== $confirm_pass) {
        echo "<script>alert('Passwords do not match!'); window.history.back();</script>";
        exit();
    }

    
    $hashed_password = password_hash($new_pass, PASSWORD_BCRYPT);

    
    
    $stmt = $conn->prepare("UPDATE register SET password = ? WHERE email = ?");
    $stmt->bind_param("ss", $hashed_password, $email);

    if ($stmt->execute()) {
        
        unset($_SESSION['reset_email']);
        
        echo "<script>
                alert('Password updated successfully! Please login.');
                window.location.href='../login.php';
              </script>";
    } else {
        echo "Error updating password: " . $conn->error;
    }

    $stmt->close();
    $conn->close();
}
?>