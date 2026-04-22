<?php
session_start();
require '../db/connect.php';


if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'student') {
    header("Location: ../forms/login.php");
    exit();
}

$student_id = $_SESSION['user_id'];


$sql = "SELECT a.status, a.applied_at, i.title, i.location, i.required_skills 
        FROM applications a 
        JOIN internships i ON a.internship_id = i.id 
        WHERE a.student_id = ? 
        ORDER BY a.applied_at DESC";

$stmt = $conn->prepare($sql);
$stmt->bind_param("i", $student_id);
$stmt->execute();
$result = $stmt->get_result();
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>My Applications | SkillLink</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">

<nav class="navbar navbar-dark bg-success px-3">
    <a class="navbar-brand" href="student_dashboard.php">SkillLink Student</a>
    <a href="student_dashboard.php" class="btn btn-outline-light btn-sm">Back to Dashboard</a>
</nav>

<div class="container mt-5">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h2>My Application History</h2>
        <a href="view_internships.php" class="btn btn-primary">Find More Internships</a>
    </div>

    <?php if (isset($_GET['success'])): ?>
        <div class="alert alert-success">Application submitted successfully!</div>
    <?php endif; ?>

    <div class="card shadow-sm border-0">
        <div class="card-body p-0">
            <table class="table table-hover mb-0">
                <thead class="table-dark">
                    <tr>
                        <th>Internship Title</th>
                        <th>Location</th>
                        <th>Applied On</th>
                        <th>Status</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if ($result->num_rows > 0): ?>
                        <?php while($row = $result->fetch_assoc()): ?>
                            <tr>
                                <td class="fw-bold"><?php echo htmlspecialchars($row['title']); ?></td>
                                <td><?php echo htmlspecialchars($row['location']); ?></td>
                                <td><?php echo date('M d, Y', strtotime($row['applied_at'])); ?></td>
                                <td>
                                    <?php 
                                        $status = $row['status'];
                                        $badge_class = 'bg-warning text-dark'; 
                                        if ($status == 'accepted') $badge_class = 'bg-success';
                                        if ($status == 'declined') $badge_class = 'bg-danger';
                                    ?>
                                    <span class="badge <?php echo $badge_class; ?>">
                                        <?php echo ucfirst($status); ?>
                                    </span>
                                </td>
                            </tr>
                        <?php endwhile; ?>
                    <?php else: ?>
                        <tr>
                            <td colspan="4" class="text-center py-4 text-muted">
                                You haven't applied for any internships yet.
                            </td>
                        </tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>

</body>
</html>