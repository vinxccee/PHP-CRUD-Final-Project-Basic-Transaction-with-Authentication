<?php
session_start();
require 'config/db.php';

if (isset($_SESSION['user_id'])) {
    header("Location: dashboard.php");
    exit();
}

$error   = "";
$success = "";

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $username = trim($_POST['username']);
    $email    = trim($_POST['email']);
    $password = trim($_POST['password']);
    $confirm  = trim($_POST['confirm_password']);

    if (empty($username) || empty($email) || empty($password) || empty($confirm)) {
        $error = "All fields are required.";
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $error = "Invalid email format.";
    } elseif (strlen($password) < 6) {
        $error = "Password must be at least 6 characters.";
    } elseif ($password !== $confirm) {
        $error = "Passwords do not match.";
    } else {
        $check = $pdo->prepare("SELECT id FROM users WHERE email = ?");
        $check->execute([$email]);
        if ($check->fetch()) {
            $error = "Email already registered. Please login.";
        } else {
            $hashed = password_hash($password, PASSWORD_DEFAULT);
            $stmt = $pdo->prepare("INSERT INTO users (username, email, password) VALUES (?, ?, ?)");
            $stmt->execute([$username, $email, $hashed]);
            $success = "Registration successful! You can now login.";
        }
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Register – Hotel System</title>
    <style>
        * { margin: 0; padding: 0; box-sizing: border-box; }

        body {
            font-family: Arial, sans-serif;
            background: #fde8f0;
            display: flex;
            justify-content: center;
            align-items: center;
            min-height: 100vh;
        }

        .card {
            background: #fff0f5;
            padding: 40px;
            border-radius: 16px;
            box-shadow: 0 4px 20px rgba(255, 182, 210, 0.4);
            width: 100%;
            max-width: 430px;
            border: 1px solid #f7c5d8;
        }

        .logo {
            text-align: center;
            font-size: 36px;
            margin-bottom: 6px;
        }

        h2 {
            text-align: center;
            color: #c2185b;
            font-size: 22px;
            margin-bottom: 4px;
        }

        .subtitle {
            text-align: center;
            color: #e991b5;
            font-size: 13px;
            margin-bottom: 26px;
        }

        label {
            display: block;
            font-size: 13px;
            font-weight: bold;
            color: #c2185b;
            margin-bottom: 5px;
        }

        input[type="text"],
        input[type="email"],
        input[type="password"] {
            width: 100%;
            padding: 10px 14px;
            border: 1.5px solid #f4aac8;
            border-radius: 8px;
            font-size: 14px;
            margin-bottom: 16px;
            background: #fff8fb;
            color: #7b1f4e;
            outline: none;
            transition: border-color 0.2s;
        }

        input:focus {
            border-color: #e91e8c;
            background: #fff;
        }

        button {
            width: 100%;
            padding: 12px;
            background: #e91e8c;
            color: #fff;
            border: none;
            border-radius: 8px;
            font-size: 15px;
            cursor: pointer;
            transition: background 0.2s;
        }

        button:hover { background: #c2185b; }

        .error {
            background: #fce4ec;
            color: #c2185b;
            padding: 10px 14px;
            border-radius: 8px;
            font-size: 13px;
            margin-bottom: 16px;
            border: 1px solid #f48fb1;
        }

        .success {
            background: #fce4f0;
            color: #880e4f;
            padding: 10px 14px;
            border-radius: 8px;
            font-size: 13px;
            margin-bottom: 16px;
            border: 1px solid #f48fb1;
        }

        .footer-link {
            text-align: center;
            margin-top: 18px;
            font-size: 13px;
            color: #e991b5;
        }

        .footer-link a {
            color: #e91e8c;
            text-decoration: none;
            font-weight: bold;
        }

        .footer-link a:hover { text-decoration: underline; }
    </style>
</head>
<body>
<div class="card">
    <div class="logo">🏨</div>
    <h2>Hotel del Luna</h2>
    <p class="subtitle">Create your account</p>

    <?php if ($error): ?>
        <div class="error"><?= htmlspecialchars($error) ?></div>
    <?php endif; ?>
    <?php if ($success): ?>
        <div class="success"><?= htmlspecialchars($success) ?></div>
    <?php endif; ?>

    <form method="POST">
        <label>Username</label>
        <input type="text" name="username" value="<?= htmlspecialchars($_POST['username'] ?? '') ?>" placeholder="Enter your username" required>

        <label>Email Address</label>
        <input type="email" name="email" value="<?= htmlspecialchars($_POST['email'] ?? '') ?>" placeholder="Enter your email" required>

        <label>Password</label>
        <input type="password" name="password" placeholder="Minimum 6 characters" required>

        <label>Confirm Password</label>
        <input type="password" name="confirm_password" placeholder="Re-enter your password" required>

        <button type="submit">Register</button>
    </form>

    <div class="footer-link">
        Already have an account? <a href="login.php">Login here</a>
    </div>
</div>
</body>
</html>