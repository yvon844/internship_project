<?php
session_start();
require '../db/connect.php';


if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'student') {
    header("Location: ../forms/login.php");
    exit();
}

$message = "";
$student_id = $_SESSION['user_id'];

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $title = trim($_POST['title']);
    $description = trim($_POST['description']);
    $github_link = trim($_POST['github_link']);
    $tech_stack = trim($_POST['tech_stack']);

    $sql = "INSERT INTO projects (student_id, title, description, github_link, tech_stack) VALUES (?, ?, ?, ?, ?)";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("issss", $student_id, $title, $description, $github_link, $tech_stack);

    if ($stmt->execute()) {
        $message = "<div class='alert alert-success'>Project uploaded successfully!</div>";
    } else {
        $message = "<div class='alert alert-danger'>Error: " . $conn->error . "</div>";
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Upload Project | SkillLink</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">
    <div class="container mt-5">
        <div class="row justify-content-center">
            <div class="col-md-6">
               <a href="../dashboards/student_dashboard.php" class="btn btn-secondary mb-3">← Back to Dashboard</a>
                <div class="card shadow">
                    <div class="card-header bg-primary text-white">
                        <h4 class="mb-0">Showcase Your Work</h4>
                    </div>
                    <div class="card-body">
                        <?php echo $message; ?>
                        <form method="POST">
                            <div class="mb-3">
                                <label class="form-label">Project Title</label>
                                <input type="text" name="title" class="form-control" placeholder="e.g. E-commerce Website" required>
                            </div>
                            <div class="mb-3">
                                <label class="form-label">Description</label>
                                <textarea name="description" class="form-control" rows="3" placeholder="What did you build?"></textarea>
                            </div>
                            <div class="mb-3">
                                <label class="form-label">GitHub or Drive Link</label>
                                <input type="url" name="github_link" class="form-control" placeholder="https://github.com/yourusername/repo" required>
                            </div>
                            <div class="mb-3">
                                <label class="form-label">Tech Stack (comma separated)</label>
                                <input type="text" name="tech_stack" class="form-control" placeholder="PHP, MySQL, Bootstrap">
                            </div>
                            <button type="submit" class="btn btn-success w-100">Post Project</button>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>
</body>
</html>