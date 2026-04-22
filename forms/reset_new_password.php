<?php
session_start();

if (!isset($_SESSION['reset_email'])) {
    header("Location: forgot_password.php");
    exit();
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Set New Password | SkillLink</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Fredoka:wght@600&family=Nunito:wght@400;700&display=swap" rel="stylesheet">
    <style>
        body { 
            font-family: 'Nunito', sans-serif; 
            background: radial-gradient(circle at top right, #1a3a1a, #0d1a0d);
            color: white; height: 100vh; display: flex; align-items: center;
        }
        .glass-card {
            background: rgba(255, 255, 255, 0.05);
            backdrop-filter: blur(15px);
            border: 1px solid rgba(255, 255, 255, 0.1);
            border-radius: 30px; padding: 40px;
        }
        .form-control {
            background: rgba(255, 255, 255, 0.1); border: 1px solid rgba(255, 255, 255, 0.2);
            color: white; border-radius: 15px; padding: 12px;
        }
        .btn-cute {
            background: linear-gradient(45deg, #28a745, #1e7e34);
            border: none; border-radius: 50px; padding: 12px;
            font-weight: 700; color: white; width: 100%;
        }
    </style>
</head>
<body>

<div class="container">
    <div class="row justify-content-center">
        <div class="col-md-5">
            <div class="glass-card shadow-lg">
                <h2 class="text-center mb-4" style="font-family: 'Fredoka'; color: #d1f7d6;">New Password 🔒</h2>
                <p class="text-center text-white-50 small">Resetting for: <?php echo $_SESSION['reset_email']; ?></p>

                <form action="../processes/process_update_password.php" method="POST">
                    <div class="mb-3">
                        <label class="form-label">New Password</label>
                        <input type="password" name="new_password" class="form-control" placeholder="" required>
                    </div>
                    <div class="mb-4">
                        <label class="form-label">Confirm New Password</label>
                        <input type="password" name="confirm_password" class="form-control" placeholder="" required>
                    </div>
                    
                    <button type="submit" class="btn-cute">Update Password ✨</button>
                </form>
            </div>
        </div>
    </div>
</div>

</body>
</html>