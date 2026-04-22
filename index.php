<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>SkillLink | Show Your Work</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Fredoka:wght@400;600&family=Nunito:wght@400;700;800&display=swap" rel="stylesheet">
    <style>
        :root {
            --primary-green: #28a745;
            --dark-emerald: #183a18;
            --mid-emerald: #1a3a1a;
            --soft-mint: #dcfce7;
            --accent-yellow: #ffc107;
        }

        body { 
            font-family: 'Nunito', sans-serif; 
            background-color: var(--dark-emerald);
            color: white;
            overflow-x: hidden;
        }

    
        .navbar-brand {
            font-family: 'Fredoka', sans-serif;
            font-size: 1.8rem !important;
            font-weight: 600;
        }
        .logo-skill { color: var(--primary-green); }
        .logo-link { color: white; }
        .logo-dot { color: var(--accent-yellow); font-size: 2.2rem; vertical-align: middle; }

        
        .navbar {
            background: rgba(19, 42, 19, 0.8);
            backdrop-filter: blur(15px);
            border-bottom: 1px solid rgba(255,255,255,0.1);
        }

        
        .hero-section {
            background: radial-gradient(circle at top right, #1a3a1a, #0d1a0d);
            padding: 100px 0;
            border-radius: 0 0 80px 80px;
        }

        .hero-title {
            font-size: 3.5rem;
            font-weight: 800;
            line-height: 1.2;
        }

        .highlight {
            color: var(--primary-green);
            text-shadow: 0 0 20px rgba(40, 167, 69, 0.4);
        }

        
        .btn-main {
            background: linear-gradient(45deg, #28a745, #1e7e34);
            color: white;
            border: none;
            padding: 14px 35px;
            border-radius: 50px;
            font-weight: 700;
            transition: 0.3s;
        }
        .btn-main:hover {
            transform: scale(1.05);
            box-shadow: 0 10px 20px rgba(40, 167, 69, 0.3);
            color: white;
        }

        .btn-outline {
            border: 2px solid var(--primary-green);
            color: white;
            padding: 12px 35px;
            border-radius: 50px;
            font-weight: 700;
            transition: 0.3s;
        }
        .btn-outline:hover {
            background: var(--primary-green);
            color: white;
        }

        
        .feature-card {
            background: rgba(255, 255, 255, 0.05);
            border: 1px solid rgba(255, 255, 255, 0.1);
            border-radius: 30px;
            padding: 40px;
            transition: 0.3s;
            height: 100%;
        }
        .feature-card:hover {
            background: rgba(255, 255, 255, 0.1);
            transform: translateY(-10px);
            border-color: var(--primary-green);
        }

        .icon-box {
            width: 70px;
            height: 70px;
            background: var(--mid-emerald);
            border-radius: 20px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 2rem;
            margin-bottom: 20px;
            color: var(--primary-green);
            box-shadow: 0 8px 15px rgba(0,0,0,0.2);
        }

        footer {
            padding: 50px 0;
            background: #0d1a0d;
            border-top: 1px solid rgba(255,255,255,0.05);
            color: rgba(255,255,255,0.5);
        }
    </style>
</head>
<body>

<nav class="navbar navbar-expand-lg navbar-dark sticky-top">
    <div class="container">
        <a class="navbar-brand" href="#">
            <span class="logo-skill">Skill</span><span class="logo-link">Link</span><span class="logo-dot">.</span>
        </a>
        <div class="ms-auto d-flex align-items-center">
            <a href="forms/login.php" class="nav-link text-white me-4 fw-bold">Login</a>
            <a href="forms/register.php" class="btn-main">Get Started</a>
        </div>
    </div>
</nav>

<header class="hero-section text-center">
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-lg-10">
                <h1 class="hero-title mb-4">
                    Stop building resumes.<br>
                    Start showing <span class="highlight">Proof.</span>
                </h1>
                <p class="lead mb-5 text-white-50 px-md-5">
                    SkillLink is a modern space where students showcase GitHub projects 
                    and HR find talent based on actual code, not just words.
                </p>
                <div class="d-flex justify-content-center gap-3">
                    <a href="forms/register.php" class="btn-main btn-lg">I'm a Student</a>
                    <a href="forms/register.php" class="btn-outline btn-lg">I'm an Employer</a>
                </div>
            </div>
        </div>
    </div>
</header>

<section class="py-5">
    <div class="container py-5">
        <div class="row g-4">
            <div class="col-md-4">
                <div class="feature-card text-center">
                    <div class="icon-box mx-auto">🚀</div>
                    <h4 class="fw-bold mb-3">Live Portfolio</h4>
                    <p class="text-white-50">Turn your GitHub repositories into a professional digital showcase that HR can explore instantly.</p>
                </div>
            </div>
            <div class="col-md-4">
                <div class="feature-card text-center">
                    <div class="icon-box mx-auto">🛡️</div>
                    <h4 class="fw-bold mb-3">Verified Skills</h4>
                    <p class="text-white-50">Let your projects speak for you. HR managers can verify your tech stack through real code evidence.</p>
                </div>
            </div>
            <div class="col-md-4">
                <div class="feature-card text-center">
                    <div class="icon-box mx-auto">🤝</div>
                    <h4 class="fw-bold mb-3">Direct Hire</h4>
                    <p class="text-white-50">Skip the line. Apply to internships and get feedback directly on your dashboard in real-time.</p>
                </div>
            </div>
        </div>
    </div>
</section>

<footer>
    <div class="container text-center">
        <p class="mb-2">Designed for the next generation of developers.</p>
        <small>&copy; 2026 SkillLink Platform. All rights reserved.</small>
    </div>
</footer>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>