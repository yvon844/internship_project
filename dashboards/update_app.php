<?php
session_start();
require '../db/connect.php';

if (isset($_GET['id']) && isset($_GET['status'])) {
    $app_id = $_GET['id'];
    $status = $_GET['status'];

    
    if (in_array($status, ['accepted', 'declined'])) {
        $sql = "UPDATE applications SET status = ? WHERE id = ?";
        $stmt = $conn->prepare($sql);
        $stmt->bind_param("si", $status, $app_id);

        if ($stmt->execute()) {
            header("Location: view_applicants.php?msg=updated");
            exit();
        }
    }
}
header("Location: view_applicants.php");
?>