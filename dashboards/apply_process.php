<?php
session_start();
require '../db/connect.php';

if (isset($_GET['id']) && isset($_SESSION['user_id'])) {
    $internship_id = $_GET['id'];
    $student_id = $_SESSION['user_id'];

    
    $check = $conn->prepare("SELECT id FROM applications WHERE student_id = ? AND internship_id = ?");
    $check->bind_param("ii", $student_id, $internship_id);
    $check->execute();
    if ($check->get_result()->num_rows > 0) {
        header("Location: view_internships.php?error=already_applied");
        exit();
    }

    
    $sql = "INSERT INTO applications (student_id, internship_id, status) VALUES (?, ?, 'pending')";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("ii", $student_id, $internship_id);

    if ($stmt->execute()) {
        header("Location: my_applications.php?success=applied");
    } else {
        echo "Error: " . $conn->error;
    }
}
?>