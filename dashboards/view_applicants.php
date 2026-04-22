<?php
session_start();
require '../db/connect.php';

if (!isset($_SESSION['user_id']) || $_SESSION['role'] != 'hr') {
    header("Location: ../forms/login.php");
    exit();
}

$hr_id = $_SESSION['user_id'];

$sql = "SELECT 
            a.id AS app_id, 
            a.status, 
            u.email AS student_name, 
            u.email AS student_email,
            i.title AS internship_title,
            (SELECT GROUP_CONCAT(CONCAT(title, ': ', github_link) SEPARATOR ' | ') 
             FROM projects WHERE student_id = u.id) AS student_projects
        FROM applications a
        JOIN internships i ON a.internship_id = i.id
        JOIN register u ON a.student_id = u.id
        WHERE 1
        ORDER BY a.status DESC";

$stmt = $conn->prepare($sql);

if (!$stmt) {
    die("Database Error: " . $conn->error);
}


 

$stmt->execute();
$result = $stmt->get_result();
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Manage Applicants | SkillLink</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">

<nav class="navbar navbar-dark bg-primary px-3">
    <a class="navbar-brand" href="hr_dashboard.php">SkillLink HR</a>
    <a href="hr_dashboard.php" class="btn btn-outline-light btn-sm">Back to Dashboard</a>
</nav>

<div class="container mt-5">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h2>Student Applications</h2>
        <?php if (isset($_GET['msg'])): ?>
            <div class="alert alert-success py-1 px-3 mb-0">Status Updated!</div>
        <?php endif; ?>
    </div>

    <div class="card shadow-sm border-0">
        <div class="card-body p-0">
            <table class="table table-hover align-middle mb-0">
                <thead class="table-dark">
                    <tr>
                        <th>Student (Email)</th>
                        <th>Applied For</th>
                        <th>Proof of Work (Projects)</th>
                        <th>Status</th>
                        <th>Action</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if ($result->num_rows > 0): ?>
                        <?php while($row = $result->fetch_assoc()): ?>
                            <tr>
                                <td>
                                    <strong><?php echo htmlspecialchars($row['student_name']); ?></strong>
                                </td>
                                <td><?php echo htmlspecialchars($row['internship_title']); ?></td>
                                <td>
                                    <?php if (!empty($row['student_projects'])): ?>
                                        <div class="small">
                                            <?php 
                                            $projs = explode(' | ', $row['student_projects']);
                                            foreach ($projs as $p) {
                                                echo "• " . htmlspecialchars($p) . "<br>";
                                            }
                                            ?>
                                        </div>
                                    <?php else: ?>
                                        <span class="text-muted small"><i>No projects uploaded</i></span>
                                    <?php endif; ?>
                                </td>
                                <td>
                                    <?php 
                                        $badge = 'bg-warning text-dark';
                                        if($row['status'] == 'accepted') $badge = 'bg-success';
                                        if($row['status'] == 'declined') $badge = 'bg-danger';
                                    ?>
                                    <span class="badge <?php echo $badge; ?>">
                                        <?php echo ucfirst($row['status']); ?>
                                    </span>
                                </td>
                                <td>
                                    <?php if ($row['status'] == 'pending'): ?>
                                        <div class="btn-group">
                                            <a href="update_app.php?id=<?php echo $row['app_id']; ?>&status=accepted" 
                                               class="btn btn-success btn-sm">Accept</a>
                                            <a href="update_app.php?id=<?php echo $row['app_id']; ?>&status=declined" 
                                               class="btn btn-danger btn-sm"
                                               onclick="return confirm('Decline this applicant?')">Decline</a>
                                        </div>
                                    <?php else: ?>
                                        <span class="text-muted small">Processed</span>
                                    <?php endif; ?>
                                </td>
                            </tr>
                        <?php endwhile; ?>
                    <?php else: ?>
                        <tr>
                            <td colspan="5" class="text-center py-5 text-muted">
                                No students have applied for your internships yet. <br>
                                <small>(Check if your <b>hr_id</b> in the internships table matches your <b>user_id</b>)</small>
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