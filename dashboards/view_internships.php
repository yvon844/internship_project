<?php
session_start();
require '../db/connect.php';


if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'student') {
    header("Location: ../forms/login.php");
    exit();
}

$student_id = $_SESSION['user_id'];


$sql = "SELECT i.*, a.status AS app_status 
        FROM internships i 
        LEFT JOIN applications a ON i.id = a.internship_id AND a.student_id = ?
        WHERE i.status = 'open' 
        ORDER BY i.created_at DESC";

$stmt = $conn->prepare($sql);
$stmt->bind_param("i", $student_id);
$stmt->execute();
$result = $stmt->get_result();
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Available Internships | SkillLink</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">

<nav class="navbar navbar-dark bg-success px-3">
    <a class="navbar-brand" href="student_dashboard.php">SkillLink Student</a>
    <a href="student_dashboard.php" class="btn btn-outline-light btn-sm">Back to Dashboard</a>
</nav>

<div class="container mt-5">
    <h2 class="mb-4">Available Internships</h2>

    <?php if ($result->num_rows > 0): ?>
        <div class="row">
            <?php while($row = $result->fetch_assoc()): ?>
                <div class="col-md-6 mb-4">
                    <div class="card shadow-sm border-0">
                        <div class="card-body">
                            <div class="d-flex justify-content-between">
                                <h5 class="card-title text-primary"><?php echo htmlspecialchars($row['title']); ?></h5>
                                <span class="badge bg-info text-dark"><?php echo htmlspecialchars($row['location']); ?></span>
                            </div>
                            
                            <p class="card-text mt-2 text-muted">
                                <?php echo nl2br(htmlspecialchars($row['description'])); ?>
                            </p>

                            <div class="mb-3">
                                <strong>Required Skills:</strong>
                                <span class="text-success"><?php echo htmlspecialchars($row['required_skills']); ?></span>
                            </div>

                            <?php if ($row['app_status']): ?>
                                <button class="btn btn-secondary w-100" disabled>
                                    Already Applied (<?php echo ucfirst($row['app_status']); ?>)
                                </button>
                            <?php else: ?>
                                <a href="apply_process.php?id=<?php echo $row['id']; ?>" 
                                   class="btn btn-success w-100" 
                                   onclick="return confirm('Are you sure you want to apply for this position?')">
                                   Apply Now
                                </a>
                            <?php endif; ?>
                        </div>
                    </div>
                </div>
            <?php endwhile; ?>
        </div>
    <?php else: ?>
        <div class="alert alert-warning">No internships are currently available. Check back later!</div>
    <?php endif; ?>
</div>

</body>
</html>