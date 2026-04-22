<?php

session_start();
require '../db/connect.php';

if (!isset($_SESSION['user_id']) || $_SESSION['role'] != 'hr') {
    header("Location: login.php"); 
    exit();
}

$error = "";
$success = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $hr_id = $_SESSION['user_id'];
    $title = trim($_POST['title']);
    $desc = trim($_POST['description']);
    $loc = trim($_POST['location']);
    
    $skills = trim($_POST['tags']); 

    if (!empty($title) && !empty($desc)) {
        $sql = "INSERT INTO internships (hr_id, title, description, location, required_skills) VALUES (?, ?, ?, ?, ?)";
        $stmt = $conn->prepare($sql);
        $stmt->bind_param("issss", $hr_id, $title, $desc, $loc, $skills);

        if ($stmt->execute()) {
            
            header("Location: ../dashboards/hr_dashboard.php?success=1");
            exit();
        } else {
            $error = "Database Error: " . $conn->error;
        }
    } else {
        $error = "Please fill in all required fields.";
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Post an Internship | SkillLink</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">

<nav class="navbar navbar-expand-lg navbar-dark bg-primary mb-4">
    <div class="container">
        <a class="navbar-brand" href="#">SkillLink</a>
        <div class="navbar-nav ms-auto">
            <a class="nav-link" href="../dashboards/hr_dashboard.php">Dashboard</a>
            <a class="nav-link" href="../logout.php">Logout</a>
        </div>
    </div>
</nav>

<div class="container pb-5">
    <div class="row justify-content-center">
        <div class="col-md-8">
            
            <?php if($error): ?>
                <div class="alert alert-danger"><?php echo $error; ?></div>
            <?php endif; ?>

            <div class="card shadow border-0">
                <div class="card-header bg-white py-3">
                    <h5 class="mb-0 text-primary">Post New Internship</h5>
                </div>
                <div class="card-body p-4">
                    <form action="" method="POST">
                        
                        <div class="mb-3">
                            <label for="title" class="form-label">Internship Title</label>
                            <input type="text" class="form-control" id="title" name="title" placeholder="e.g. Junior Web Developer" required>
                        </div>

                        <div class="row">
                            <div class="col-md-12 mb-3">
                                <label for="location" class="form-label">Location</label>
                                <input type="text" class="form-control" name="location" placeholder="e.g. Kigali or Remote" required>
                            </div>
                        </div>

                        <div class="mb-3">
                            <label for="tags" class="form-label">Technical Tags (Required Skills)</label>
                            <input type="text" class="form-control" name="tags" placeholder="e.g. PHP, MySQL, CSS" required>
                            <div class="form-text">Separate tags with commas.</div>
                        </div>

                        <div class="mb-4">
                            <label for="description" class="form-label">Detailed Description</label>
                            <textarea class="form-control" name="description" rows="5" placeholder="Describe the roles and requirements..." required></textarea>
                        </div>

                        <div class="d-grid">
                            <button type="submit" class="btn btn-primary btn-lg">Publish Internship</button>
                        </div>

                    </form>
                </div>
            </div>
        </div>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>