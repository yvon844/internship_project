<?php
error_reporting(E_ALL);
ini_set('display_errors', 1);


session_start();


if (!isset($_POST['title'])) {
    die("File reached, but no data was sent. Make sure your form uses method='POST'.");
}


$db_path = '../db/connect.php';
if (!file_exists($db_path)) {
    die("CRITICAL ERROR: The file $db_path was not found. Check your folder names!");
}
require $db_path;


if (!isset($_SESSION['user_id'])) {
    die("Error: Session 'user_id' is missing. Please log out and log back in.");
}

$user_id = $_SESSION['user_id'];


$title = $_POST['title'] ?? '';
$desc  = $_POST['description'] ?? '';
$tags  = $_POST['tags'] ?? '';
$loc   = $_POST['location'] ?? '';

$sql = "INSERT INTO internships (hr_id, title, description, required_skills, location) VALUES (?, ?, ?, ?, ?)";
$stmt = $conn->prepare($sql);

if (!$stmt) {
    die("Database Error: " . $conn->error);
}

$stmt->bind_param("issss", $user_id, $title, $desc, $tags, $loc);

if ($stmt->execute()) {
    
    echo "
    <div style='background:#1a3a1a; color:#d1f7d6; padding:50px; text-align:center; height:100vh; font-family:sans-serif;'>
        <h1>Post Successful! ✨</h1>
        <p>Your internship has been listed.</p>
        <a href='../dashboards/hr_dashboard.php' style='color:#28a745; font-weight:bold;'>Return to Dashboard</a>
    </div>";
} else {
    echo "Execution failed: " . $stmt->error;
}

$stmt->close();
$conn->close();
?>