<?php
session_start();
require '../db/connect.php';

$error = "";
$success = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $full_name = trim($_POST['full_name']);
    $email = trim($_POST['email']);
    $password = $_POST['password'];
    $role = $_POST['role'];

    if (empty($full_name) || empty($email) || empty($password) || empty($role)) {
        $error = "Please fill all fields.";
    } else {
        $sql_check = "SELECT * FROM register WHERE email = ?";
        $stmt = $conn->prepare($sql_check);
        $stmt->bind_param("s", $email);
        $stmt->execute();
        $result = $stmt->get_result();

        if ($result->num_rows > 0) {
            $error = "This email is already registered.";
        } else {
            $hashed_password = password_hash($password, PASSWORD_DEFAULT);
            $sql = "INSERT INTO register (fullname, email, password, role) VALUES (?, ?, ?, ?)";
            $stmt = $conn->prepare($sql);

            if ($stmt) {
                $stmt->bind_param("ssss", $full_name, $email, $hashed_password, $role);
                if ($stmt->execute()) {
                    $success = "Registration successful! <a href='login.php' style='color:#ffd166;'>Login here</a>";
                } else {
                    $error = "Error: " . $stmt->error;
                }
            } else {
                $error = "Database error: " . $conn->error;
            }
        }
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Register | SkillLink</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Fredoka:wght@600&family=Nunito:wght@400;700&display=swap" rel="stylesheet">
    <style>
        body { 
            font-family: 'Nunito', sans-serif; 
            background: radial-gradient(circle at top right, #1a3a1a, #0d1a0d);
            color: white;
            min-height: 100vh;
            display: flex;
            align-items: center;
            padding: 40px 0;
        }

        .card {
            background: rgba(255, 255, 255, 0.05);
            backdrop-filter: blur(15px);
            border: 1px solid rgba(255, 255, 255, 0.1);
            border-radius: 30px;
        }

        .navbar-brand {
            font-family: 'Fredoka', sans-serif;
            font-size: 2.2rem;
            text-decoration: none;
            display: block;
            text-align: center;
            margin-bottom: 10px;
        }
        .logo-skill { color: #28a745; }
        .logo-link { color: white; }

        .form-label {
            font-weight: 600;
            color: rgba(255,255,255,0.8);
            margin-left: 5px;
        }

        .form-control, .form-select {
            background: rgba(255, 255, 255, 0.1);
            border: 1px solid rgba(255, 255, 255, 0.2);
            border-radius: 15px;
            color: white;
            padding: 12px;
        }

        .form-control:focus, .form-select:focus {
            background: rgba(255, 255, 255, 0.15);
            border-color: #28a745;
            color: white;
            box-shadow: 0 0 15px rgba(40, 167, 69, 0.3);
        }

        /* Styling for the dropdown arrow and options */
        .form-select option { background: #132a13; color: white; }

        .btn-main {
            background: linear-gradient(45deg, #28a745, #1e7e34);
            color: white;
            border: none;
            padding: 14px;
            border-radius: 50px;
            font-weight: 700;
            transition: 0.3s;
            margin-top: 15px;
        }
        .btn-main:hover {
            transform: scale(1.03);
            box-shadow: 0 8px 20px rgba(40, 167, 69, 0.4);
            color: white;
        }

        a { color: #28a745; text-decoration: none; font-weight: bold; }
        a:hover { color: #d1f7d6; }

        .alert { border-radius: 15px; border: none; }
    </style>
</head>
<body>

<div class="container">
    <div class="row justify-content-center">
        <div class="col-md-5">
            <a href="../index.php" class="navbar-brand">
                <span class="logo-skill">Skill</span><span class="logo-link">Link</span><span style="color:#ffc107;">.</span>
            </a>

            <div class="card shadow-lg">
                <div class="card-body p-4 p-md-5">
                    <h4 class="text-center mb-4 fw-bold" style="color: #d1f7d6; font-family: 'Fredoka', sans-serif;">
                        Create Account ✨
                    </h4>

                    <?php if ($error): ?>
                        <div class="alert alert-danger" style="background: rgba(220, 53, 69, 0.2); color: #ff8c94;">
                            <?php echo $error; ?>
                        </div>
                    <?php endif; ?>

                    <?php if ($success): ?>
                        <div class="alert alert-success" style="background: rgba(40, 167, 69, 0.2); color: #d1f7d6;">
                            <?php echo $success; ?>
                        </div>
                    <?php endif; ?>

                    <form method="POST">
                        <div class="mb-3">
                            <label class="form-label">Full Name</label>
                            <input type="text" name="full_name" class="form-control" placeholder="John Doe" required>
                        </div>

                        <div class="mb-3">
                            <label class="form-label">Email Address</label>
                            <input type="email" name="email" class="form-control" placeholder="john@example.com" required>
                        </div>

                        <div class="mb-3">
                            <label class="form-label">Password</label>
                            <input type="password" name="password" class="form-control" placeholder="••••••••" required>
                        </div>

                        <div class="mb-4">
                            <label class="form-label">I am a...</label>
                            <select name="role" class="form-select" required>
                                <option value="" disabled selected>Select your role</option>
                                <option value="student">Student (Looking for work)</option>
                                <option value="hr">Company HR (Looking to hire)</option>
                            </select>
                        </div>

                        <button type="submit" class="btn btn-main w-100">Create My Account</button>
                    </form>

                    <div class="mt-4 text-center">
                        <p class="small text-white-50">Already have an account? <a href="login.php">Log In</a></p>
                    </div>
                </div>
            </div>

            <div class="text-center mt-4">
                <a href="../index.php" class="text-white-50 small">← Back to Home</a>
            </div>
        </div>
    </div>
</div>

</body>
</html>
<?php $conn->close(); ?>