<?php
session_start();
require '../db/connect.php';


if (!isset($_SESSION['user_id']) || $_SESSION['role'] != 'student') {
    header("Location: ../forms/login.php");
    exit();
}

$student_id = $_SESSION['user_id'];


$count_projects = $conn->query("SELECT COUNT(*) AS total FROM projects WHERE student_id = $student_id")->fetch_assoc()['total'];
$count_applied = $conn->query("SELECT COUNT(*) AS total FROM applications WHERE student_id = $student_id")->fetch_assoc()['total'];
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Student Dashboard | SkillLink</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Fredoka:wght@600&family=Nunito:wght@400;700&display=swap" rel="stylesheet">
    <style>
        body { 
            font-family: 'Nunito', sans-serif; 
            background: #0d1a0d; 
            background: radial-gradient(circle at top right, #1a3a1a, #0d1a0d);
            color: white;
            min-height: 100vh;
        }

        
        .navbar {
            background: rgba(255, 255, 255, 0.05);
            backdrop-filter: blur(15px);
            border-bottom: 1px solid rgba(255, 255, 255, 0.1);
        }
        .navbar-brand { font-family: 'Fredoka', sans-serif; font-size: 1.5rem; }
        .logo-skill { color: #28a745; }

        
        .glass-card {
            background: rgba(255, 255, 255, 0.05);
            backdrop-filter: blur(10px);
            border: 1px solid rgba(255, 255, 255, 0.1);
            border-radius: 25px;
            padding: 25px;
            transition: 0.3s;
        }
        .glass-card:hover {
            background: rgba(255, 255, 255, 0.08);
            transform: translateY(-5px);
        }

        
        .stat-number {
            font-family: 'Fredoka', sans-serif;
            font-size: 2.5rem;
            color: #d1f7d6;
        }

        
        .btn-cute {
            background: linear-gradient(45deg, #28a745, #1e7e34);
            border: none;
            border-radius: 15px;
            padding: 10px 20px;
            font-weight: 700;
            color: white;
            text-decoration: none;
            display: inline-block;
        }
        .btn-cute:hover {
            box-shadow: 0 5px 15px rgba(40, 167, 69, 0.4);
            color: white;
        }

        .btn-logout {
            background: rgba(220, 53, 69, 0.15);
            border: 1px solid rgba(220, 53, 69, 0.3);
            color: #ff8c94;
            border-radius: 12px;
        }

        h2, h4 { font-family: 'Fredoka', sans-serif; color: #d1f7d6; }
    </style>
</head>
<body>

<nav class="navbar navbar-expand-lg navbar-dark px-4 py-3">
    <div class="container-fluid">
        <a class="navbar-brand" href="../index.php">
            <span class="logo-skill">Skill</span>Link<span style="color:#ffc107;">.</span>
        </a>
        <div class="ms-auto d-flex align-items-center">
            <span class="me-3 d-none d-md-inline opacity-75">Hi, Student 👋</span>
            <a href="../logout.php" class="btn btn-logout btn-sm">Logout</a>
        </div>
    </div>
</nav>

<div class="container mt-5">
    <div class="row mb-5">
        <div class="col-md-12">
            <h2>Your Portfolio ✨</h2>
            <p class="text-white-50">Showcase your GitHub projects and track your internship applications.</p>
        </div>
    </div>

    <div class="row g-4 mb-5 text-center">
        <div class="col-md-6">
            <div class="glass-card">
                <div class="text-white-50 small mb-2">Projects Uploaded</div>
                <div class="stat-number"><?php echo $count_projects; ?></div>
            </div>
        </div>
        <div class="col-md-6">
            <div class="glass-card">
                <div class="text-white-50 small mb-2">Applications Sent</div>
                <div class="stat-number"><?php echo $count_applied; ?></div>
            </div>
        </div>
    </div>

    <div class="row g-4 text-center">
        <div class="col-md-4">
            <div class="glass-card h-100">
                <div class="fs-1 mb-2">📁</div>
                <h4>My Projects</h4>
                <p class="text-white-50 small">Add or edit your GitHub repository links.</p>
                <a href="manage_projects.php" class="btn btn-cute mt-2">Manage Links</a>
            </div>
        </div>
        <div class="col-md-4">
            <div class="glass-card h-100">
                <div class="fs-1 mb-2">🔍</div>
                <h4>Find Internships</h4>
                <p class="text-white-50 small">Browse available roles and apply with your work.</p>
                <a href="view_internships.php" class="btn btn-cute mt-2">Browse Now</a>
            </div>
        </div>
        <div class="col-md-4">
            <div class="glass-card h-100">
                <div class="fs-1 mb-2">📩</div>
                <h4>Application Status</h4>
                <p class="text-white-50 small">Check if HR has accepted your application.</p>
                <a href="my_applications.php" class="btn btn-cute mt-2">Check Status</a>
            </div>
        </div>
    </div>
</div>

</body>
</html>