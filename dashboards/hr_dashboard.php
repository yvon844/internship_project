<?php
session_start();
require '../db/connect.php';

// Security Check
if (!isset($_SESSION['user_id']) || $_SESSION['role'] != 'hr') {
    header("Location: ../login.php");
    exit();
}

$hr_id = $_SESSION['user_id'];

// Fetch Stats - Using 'hr_id' as verified in your previous fix
$count_internships = $conn->query("SELECT COUNT(*) AS total FROM internships WHERE hr_id = $hr_id")->fetch_assoc()['total'];
$count_apps = $conn->query("SELECT COUNT(*) AS total FROM applications a JOIN internships i ON a.internship_id = i.id WHERE i.hr_id = $hr_id")->fetch_assoc()['total'];
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>HR Dashboard | SkillLink</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Fredoka:wght@600&family=Nunito:wght@400;700&display=swap" rel="stylesheet">
    <style>
        body { 
            font-family: 'Nunito', sans-serif; 
            background: radial-gradient(circle at top right, #1a3a1a, #0d1a0d);
            color: white;
            min-height: 100vh;
        }

        /* --- GLASS DESIGN --- */
        .glass-card {
            background: rgba(255, 255, 255, 0.05);
            backdrop-filter: blur(15px);
            border: 1px solid rgba(255, 255, 255, 0.1);
            border-radius: 25px;
            padding: 25px;
            margin-bottom: 30px;
        }

        .navbar {
            background: rgba(255, 255, 255, 0.03);
            backdrop-filter: blur(10px);
            border-bottom: 1px solid rgba(255, 255, 255, 0.1);
        }

        .navbar-brand { font-family: 'Fredoka', sans-serif; font-size: 1.8rem; }
        .logo-skill { color: #28a745; }

        .stat-number { font-family: 'Fredoka', sans-serif; font-size: 3rem; color: #d1f7d6; }

        /* --- BUTTONS --- */
        .btn-cute {
            background: linear-gradient(45deg, #28a745, #1e7e34);
            border: none; border-radius: 50px; padding: 12px 25px;
            font-weight: 700; color: white; transition: 0.3s;
            text-decoration: none;
            display: inline-block;
        }
        .btn-cute:hover { transform: scale(1.05); color: white; box-shadow: 0 8px 20px rgba(40, 167, 69, 0.3); }

        /* --- MODAL STYLING --- */
        .modal-content {
            background: #132a13;
            border: 1px solid #28a745;
            border-radius: 30px;
            color: white;
        }
        .form-control {
            background: rgba(255,255,255,0.1);
            border: 1px solid rgba(255,255,255,0.2);
            color: white; border-radius: 12px;
        }
        .form-control:focus { background: rgba(255,255,255,0.15); color: white; border-color: #28a745; box-shadow: none; }
        
        .badge-status { border: 1px solid rgba(255,255,255,0.2); }
    </style>
</head>
<body>

<nav class="navbar navbar-expand-lg navbar-dark px-4 py-3">
    <div class="container-fluid">
        <a class="navbar-brand" href="../index.php">
            <span class="logo-skill">Skill</span>Link<span style="color:#ffc107;">.</span>
        </a>
        <div class="ms-auto">
            <a href="../logout.php" class="btn btn-outline-danger btn-sm rounded-pill px-3">Logout</a>
        </div>
    </div>
</nav>

<div class="container mt-5">
    <div class="row align-items-center mb-5">
        <div class="col-md-8">
            <h2 style="font-family: 'Fredoka';">HR Manager Dashboard ✨</h2>
            <p class="opacity-75">Welcome back! Manage your talent pool and internship posts.</p>
        </div>
        <div class="col-md-4 text-md-end">
            <button class="btn-cute" data-bs-toggle="modal" data-bs-target="#postModal">
                + Create New Post
            </button>
        </div>
    </div>

    <div class="row g-4 mb-5 text-center">
        <div class="col-md-6">
            <div class="glass-card h-100">
                <div class="opacity-50 small">Active Internships</div>
                <div class="stat-number"><?php echo $count_internships; ?></div>
            </div>
        </div>
        <div class="col-md-6">
            <div class="glass-card h-100">
                <div class="opacity-50 small">Student Applicants</div>
                <div class="stat-number"><?php echo $count_apps; ?></div>
            </div>
        </div>
    </div>

    <div class="row">
        <div class="col-md-12">
            <div class="glass-card">
                <h4 class="mb-4" style="font-family: 'Fredoka'; color: #d1f7d6;">Recent Applicants 📩</h4>
                <div class="table-responsive">
                    <table class="table table-borderless align-middle" style="color: white;">
                        <thead>
                            <tr class="text-white-50 border-bottom border-secondary">
                                <th>Student Name</th>
                                <th>Applied For</th>
                                <th>Proof of Work</th>
                                <th>Status</th>
                                <th>Action</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php
                            

$app_query = "SELECT 
                a.id as app_id, 
                r.fullname, 
                i.title, 
                p.github_link, 
                a.status 
              FROM applications a 
              JOIN internships i ON a.internship_id = i.id 
              JOIN register r ON a.student_id = r.id 
              JOIN projects p ON a.student_id = p.student_id 
              WHERE i.hr_id = $hr_id 
              ORDER BY a.id DESC";

                                  $apps = $conn->query($app_query);


                            if ($apps && $apps->num_rows > 0):
                                while($row = $apps->fetch_assoc()):
                            ?>
                            <tr>
                                <td class="fw-bold"><?php echo htmlspecialchars($row['fullname']); ?></td>
                                <td><span class="badge bg-dark text-success border border-success"><?php echo htmlspecialchars($row['title']); ?></span></td>
                                <td>
                                    <a href="<?php echo htmlspecialchars($row['github_link']); ?>" target="_blank" class="text-info text-decoration-none small">
                                        View Work 🔗
                                    </a>
                                </td>
                                <td>
                                    <span class="badge rounded-pill badge-status <?php echo ($row['status'] == 'pending') ? 'bg-warning text-dark' : 'bg-success'; ?>">
                                        <?php echo ucfirst($row['status']); ?>
                                    </span>
                                </td>
                                <td>
                                    <button class="btn btn-sm btn-outline-success rounded-pill px-3">Manage</button>
                                </td>
                            </tr>
                            <?php 
                                endwhile; 
                            else: 
                            ?>
                            <tr>
                                <td colspan="5" class="text-center opacity-50 py-5">No applications received yet.</td>
                            </tr>
                            <?php endif; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>

<div class="modal fade" id="postModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content shadow-lg">
            <div class="modal-body p-5">
                <h3 class="text-center mb-4" style="font-family: 'Fredoka'; color: #d1f7d6;">Post Internship</h3>
                
                <form action="../processes/process_post.php" method="POST">
                    <div class="mb-3">
                        <label class="form-label small opacity-75">Job Title</label>
                        <input type="text" name="title" class="form-control" placeholder="e.g. Junior Web Developer" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label small opacity-75">Full Description</label>
                        <textarea name="description" class="form-control" rows="4" placeholder="What will the student do?" required></textarea>
                    </div>
                    <div class="mb-3">
                        <label class="form-label small opacity-75">Skills Needed (Tags)</label>
                        <input type="text" name="tags" class="form-control" placeholder="PHP, GitHub, CSS">
                    </div>
                    <div class="mb-4">
                        <label class="form-label small opacity-75">Location</label>
                        <input type="text" name="location" class="form-control" placeholder="Remote or City Name" required>
                    </div>
                    
                    <button type="submit" class="btn-cute w-100">Publish Listing 🚀</button>
                    <button type="button" class="btn btn-link w-100 text-white-50 mt-2 text-decoration-none small" data-bs-dismiss="modal">Cancel</button>
                </form>
            </div>
        </div>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>