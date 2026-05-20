<?php
session_start();
require_once '../../config/database.php';

if (isset($_SESSION['staff_id'])) {
    header("Location: ../../index.php");
    exit();
}

$error = '';
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $username = trim($_POST['username']);
    $password = $_POST['password'];

    if (empty($username) || empty($password)) {
        $error = "Credentials required.";
    } else {
        $stmt = $pdo->prepare("SELECT issued_by_id, staff_name, password_hash FROM library_staff WHERE username = :username");
        $stmt->execute(['username' => $username]);
        $user = $stmt->fetch();

        if ($user && password_verify($password, $user['password_hash'])) {
            session_regenerate_id(true); 
            $_SESSION['staff_id'] = $user['issued_by_id'];
            $_SESSION['staff_name'] = $user['staff_name'];
            header("Location: ../../index.php");
            exit();
        } else {
            $error = "Invalid Access.";
        }
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>LMS - Secure Login</title>
    <link href="https://fonts.googleapis.com/css2?family=Merriweather:wght@700&family=Nunito:wght@400;600&display=swap" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/animate.css/4.1.1/animate.min.css"/>
    
    <style>
        :root {
            --primary: #d97706; /* Golden Amber */
            --dark-slate: #0f172a;
        }

        body {
            font-family: 'Nunito', sans-serif;
            height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            background: linear-gradient(rgba(15, 23, 42, 0.8), rgba(15, 23, 42, 0.8)), 
                        url('https://images.unsplash.com/photo-1507842217343-583bb7270b66?ixlib=rb-1.2.1&auto=format&fit=crop&w=1920&q=80');
            background-size: cover;
            background-position: center;
            margin: 0;
            overflow: hidden;
        }

        .login-container {
            width: 100%;
            max-width: 420px;
            perspective: 1000px;
        }

        /* Glassmorphism Card Effect */
        .login-card {
            background: rgba(255, 255, 255, 0.95);
            backdrop-filter: blur(10px);
            border-radius: 20px;
            padding: 40px;
            box-shadow: 0 25px 50px -12px rgba(0, 0, 0, 0.5);
            border: 1px solid rgba(255, 255, 255, 0.3);
        }

        .brand-logo {
            color: var(--primary);
            font-family: 'Merriweather', serif;
            font-size: 2.5rem;
            margin-bottom: 5px;
        }

        .form-label { font-weight: 600; color: var(--dark-slate); font-size: 0.9rem; }

        .input-group {
            border-radius: 12px;
            overflow: hidden;
            border: 1.5px solid #e2e8f0;
            transition: all 0.3s ease;
        }

        .input-group:focus-within {
            border-color: var(--primary);
            box-shadow: 0 0 0 4px rgba(217, 119, 6, 0.1);
        }

        .input-group-text { background: transparent; border: none; color: #64748b; padding-left: 15px; }
        .form-control { border: none; padding: 12px 15px; font-weight: 400; }
        .form-control:focus { box-shadow: none; }

        .btn-login {
            background: linear-gradient(135deg, #d97706 0%, #b45309 100%);
            border: none;
            border-radius: 12px;
            padding: 14px;
            font-weight: 700;
            color: white;
            letter-spacing: 1px;
            text-transform: uppercase;
            transition: all 0.4s ease;
            margin-top: 20px;
        }

        .btn-login:hover {
            transform: translateY(-2px);
            box-shadow: 0 10px 15px -3px rgba(180, 83, 9, 0.4);
            filter: brightness(1.1);
        }

        .alert { border-radius: 12px; font-size: 0.9rem; border: none; }

        /* Custom Decoration */
        .divider {
            height: 1px;
            background: #e2e8f0;
            margin: 30px 0;
            position: relative;
        }
        .divider::after {
            content: 'Library Portal';
            position: absolute;
            top: 50%;
            left: 50%;
            transform: translate(-50%, -50%);
            background: white;
            padding: 0 15px;
            color: #94a3b8;
            font-size: 0.75rem;
            text-transform: uppercase;
            font-weight: 700;
        }
    </style>
</head>
<body>

<div class="login-container animate__animated animate__zoomIn">
    <div class="login-card animate__animated animate__fadeInUp animate__delay-1s">
        <div class="text-center">
            <div class="brand-logo"><i class="fas fa-book-reader"></i></div>
            <h4 class="fw-bold mb-1">Welcome Back</h4>
            <p class="text-muted small">Sign in to manage library resources</p>
        </div>

        <?php if($error): ?>
            <div class="alert alert-danger animate__animated animate__shakeX">
                <i class="fas fa-exclamation-circle me-2"></i> <?= htmlspecialchars($error) ?>
            </div>
        <?php endif; ?>

        <form method="POST" action="">
            <div class="mb-3">
                <label class="form-label">Username</label>
                <div class="input-group">
                    <span class="input-group-text"><i class="fas fa-user"></i></span>
                    <input type="text" name="username" class="form-control" placeholder="Enter staff username" required autofocus>
                </div>
            </div>

            <div class="mb-4">
                <label class="form-label">Password</label>
                <div class="input-group">
                    <span class="input-group-text"><i class="fas fa-lock"></i></span>
                    <input type="password" name="password" class="form-control" placeholder="••••••••" required>
                </div>
            </div>

            <button type="submit" class="btn btn-login w-100">
                Sign In <i class="fas fa-arrow-right ms-2"></i>
            </button>
        </form>

        <div class="divider"></div>
        
        <div class="text-center mt-3">
            <small class="text-muted">Problem logging in? Contact System Admin</small>
        </div>
    </div>
</div>

</body>
</html>