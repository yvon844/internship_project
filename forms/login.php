<?php
session_start();
require '../db/connect.php';

$error = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $email = trim($_POST['email']);
    $password = $_POST['password'];

    $sql = "SELECT id, password, role FROM register WHERE email = ?";
    $stmt = $conn->prepare($sql);

    if (!$stmt) {
        die("Database error: " . $conn->error);
    }

    $stmt->bind_param("s", $email);
    $stmt->execute();
    $result = $stmt->get_result();

    if ($result->num_rows == 1) {
        $row = $result->fetch_assoc();

        if (password_verify($password, $row['password'])) {
            $_SESSION['user_id'] = $row['id'];
            $role = strtolower(trim($row['role']));
            $_SESSION['role'] = $role;

            switch ($role) {
                case 'student':
                    header("Location: ../dashboards/student_dashboard.php");
                    exit();
                case 'hr':
                    header("Location: ../dashboards/hr_dashboard.php");
                    exit();
                case 'admin': 
                    header("Location: ../dashboards/admin_dashboard.php");
                    exit();
                default:
                    $error = "Access Denied: Role not recognized.";
                    break;
            }
        } else {
            $error = "Invalid password!";
        }
    } else {
        $error = "No user found with this email!";
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login | SkillLink</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Fredoka:wght@600&family=Nunito:wght@400;700&display=swap" rel="stylesheet">
    <style>
        body { 
            font-family: 'Nunito', sans-serif; 
            
            background: radial-gradient(circle at top right, #1a3a1a, #0d1a0d);
            color: white;
            height: 100vh;
            display: flex;
            align-items: center;
        }


        .card {
            background: rgba(255, 255, 255, 0.05);
            backdrop-filter: blur(15px);
            border: 1px solid rgba(255, 255, 255, 0.1);
            border-radius: 30px;
            padding: 20px;
        }

        .navbar-brand {
            font-family: 'Fredoka', sans-serif;
            font-size: 2rem;
            text-decoration: none;
            display: block;
            text-align: center;
            margin-bottom: 20px;
        }

        .logo-skill { color: #28a745; }
        .logo-link { color: white; }

        .form-label {
            font-weight: 600;
            color: rgba(255,255,255,0.8);
        }

        
        .form-control {
            background: rgba(255, 255, 255, 0.1);
            border: 1px solid rgba(255, 255, 255, 0.2);
            border-radius: 15px;
            color: white;
            padding: 12px;
        }

        .form-control:focus {
            background: rgba(255, 255, 255, 0.15);
            border-color: #28a745;
            color: white;
            box-shadow: 0 0 15px rgba(40, 167, 69, 0.3);
        }

        
        .btn-main {
            background: linear-gradient(45deg, #28a745, #1e7e34);
            color: white;
            border: none;
            padding: 12px;
            border-radius: 50px;
            font-weight: 700;
            transition: 0.3s;
            margin-top: 10px;
        }

        .btn-main:hover {
            transform: scale(1.03);
            box-shadow: 0 8px 20px rgba(40, 167, 69, 0.4);
            color: white;
        }

        a {
            color: #28a745;
            text-decoration: none;
            font-weight: bold;
        }

        a:hover {
            color: #d1f7d6;
        }
    </style>
</head>
<body>

<div class="container">
    <div class="row justify-content-center">
        <div class="col-md-4">
            <a href="../index.php" class="navbar-brand">
                <span class="logo-skill">Skill</span><span class="logo-link">Link</span><span style="color:#ffc107;">.</span>
            </a>

            <div class="card shadow-lg">
                <div class="card-body">
                   <h4 class="text-center mb-4 fw-bold" style="color: #d1f7d6; font-family: 'Fredoka', sans-serif;">
    Welcome Back! 👋</h4>


                    <?php if (!empty($error)): ?>
                        <div class="alert alert-danger border-0 text-center" style="background: rgba(220, 53, 69, 0.2); color: #ff8c94; border-radius: 15px;">
                            <?php echo $error; ?>
                        </div>
                    <?php endif; ?>

                    <form method="POST" action="<?php echo htmlspecialchars($_SERVER["PHP_SELF"]); ?>">
                        <div class="mb-3">
                            <label class="form-label">Email Address</label>
                            <input type="email" name="email" class="form-control" placeholder="name@example.com" required>
                        </div>

                        <div class="mb-4">
                            <label class="form-label">Password</label>
                            <input type="password" name="password" class="form-control" placeholder="••••••••" required>
                        </div>

                        <button type="submit" class="btn btn-main w-100">Login to Dashboard</button>

                        <div class="mt-3 text-center">
                          <a href="forgot_password.php" class="text-white-50 small">Forgot your password?</a>
                            </div>  
                    </form>

                    <div class="mt-4 text-center">
                        <p class="small text-white-50">Don't have an account? <a href="register.php">Sign Up</a></p>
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