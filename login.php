<?php
session_start();
require 'config/db.php';

if (isset($_SESSION['user_id'])) {
    header("Location: dashboard.php");
    exit();
}

$error = "";
$remembered_email = isset($_COOKIE['last_login']) ? $_COOKIE['last_login'] : '';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $email    = trim($_POST['email']);
    $password = trim($_POST['password']);

    if (empty($email) || empty($password)) {
        $error = "All fields are required.";
    } else {
        $stmt = $pdo->prepare("SELECT * FROM users WHERE email = ?");
        $stmt->execute([$email]);
        $user = $stmt->fetch();

        if ($user && password_verify($password, $user['password'])) {
            $_SESSION['user_id']  = $user['id'];
            $_SESSION['username'] = $user['username'];

            if (isset($_POST['remember'])) {
                setcookie('last_login', $email, time() + 60 * 60 * 24 * 30, '/');
            } else {
                setcookie('last_login', '', time() - 3600, '/');
            }

            header("Location: dashboard.php");
            exit();
        } else {
            $error = "Invalid email or password.";
        }
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login – Hotel System</title>
    <style>
        * { margin: 0; padding: 0; box-sizing: border-box; }

        body {
            font-family: Arial, sans-serif;
            background: #fce4ec;
            display: flex;
            justify-content: center;
            align-items: center;
            min-height: 100vh;
        }

        .card {
            background: #fff0f5;
            padding: 40px;
            border-radius: 16px;
            box-shadow: 0 4px 20px rgba(244, 143, 177, 0.35);
            width: 100%;
            max-width: 400px;
            border: 1px solid #f7c5d8;
        }

        .logo {
            text-align: center;
            font-size: 36px;
            margin-bottom: 6px;
        }

        h2 {
            text-align: center;
            color: #ad1457;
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
            color: #ad1457;
            margin-bottom: 5px;
        }

        input[type="email"],
        input[type="password"] {
            width: 100%;
            padding: 10px 14px;
            border: 1.5px solid #f48fb1;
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

        .remember-row {
            display: flex;
            align-items: center;
            gap: 8px;
            margin-bottom: 20px;
            font-size: 13px;
            color: #ad1457;
        }

        .remember-row input[type="checkbox"] {
            width: 15px;
            height: 15px;
            accent-color: #e91e8c;
            margin: 0;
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

        button:hover { background: #ad1457; }

        .error {
            background: #fce4ec;
            color: #ad1457;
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
    <p class="subtitle">Sign in to your account</p>

    <?php if ($error): ?>
        <div class="error"><?= htmlspecialchars($error) ?></div>
    <?php endif; ?>

    <form method="POST">
        <label>Email Address</label>
        <input type="email" name="email" value="<?= htmlspecialchars($remembered_email) ?>" placeholder="Enter your email" required>

        <label>Password</label>
        <input type="password" name="password" placeholder="Enter your password" required>

        <div class="remember-row">
            <input type="checkbox" name="remember" id="remember" <?= $remembered_email ? 'checked' : '' ?>>
            <label for="remember" style="margin:0; font-weight:normal; cursor:pointer;">Remember Me</label>
        </div>

        <button type="submit">Login</button>
    </form>

    <div class="footer-link">
        No account yet? <a href="register.php">Register here</a>
    </div>
</div>
</body>
</html>