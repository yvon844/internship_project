<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Reset Password | SkillLink</title>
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
            border-radius: 30px;
            padding: 40px;
        }
        .form-control {
            background: rgba(255, 255, 255, 0.1);
            border: 1px solid rgba(255, 255, 255, 0.2);
            color: white; border-radius: 15px; padding: 12px;
        }
        .form-control:focus { background: rgba(255, 255, 255, 0.15); color: white; border-color: #28a745; box-shadow: none; }
        .btn-cute {
            background: linear-gradient(45deg, #28a745, #1e7e34);
            border: none; border-radius: 50px; padding: 12px;
            font-weight: 700; color: white; width: 100%;
        }
        h2 { font-family: 'Fredoka', sans-serif; color: #d1f7d6; }
    </style>
</head>
<body>

<div class="container">
    <div class="row justify-content-center">
        <div class="col-md-5">
            <div class="glass-card shadow-lg text-center">
                <h2>Reset Password 🔑</h2>
                <p class="text-white-50 mb-4">Enter your registered email to reset your password.</p>

                <form action="reset_new_password.php" method="POST">
                    <div class="mb-4 text-start">
                        <label class="form-label">Email Address</label>
                        <input type="email" name="email" class="form-control" placeholder="name@example.com" required>
                    </div>
                    
                    <button type="submit" class="btn-cute">Send Reset Link</button>
                </form>

                <div class="mt-4">
                    <a href="login.php" class="text-success text-decoration-none small">← Back to Login</a>
                </div>
            </div>
        </div>
    </div>
</div>

</body>
</html>