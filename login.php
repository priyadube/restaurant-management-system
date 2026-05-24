<?php
// login.php is included from index.php which already called session_start()
// So do NOT call session_start() here again.

require_once __DIR__ . '/db/db.php';

$error = "";

if (isset($_POST['login'])) {
    $user = mysqli_real_escape_string($conn, $_POST['username']);
    $pass = mysqli_real_escape_string($conn, $_POST['password']);

    $res = mysqli_query($conn, "SELECT * FROM users WHERE username='$user' AND password='$pass'");

    if (mysqli_num_rows($res) > 0) {
        $_SESSION['user'] = $user;
        header("Location: /restaurant/index.php?page=dashboard");
        exit();
    } else {
        $error = "❌ Invalid username or password.";
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Login – Restaurant</title>
    <link rel="stylesheet" href="/restaurant/assets/css/style.css">
    <style>
        .login-wrap {
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            background: #f8f8f8;
        }
        .login-box {
            background: white;
            padding: 40px;
            border-radius: 12px;
            box-shadow: 0 4px 20px rgba(0,0,0,0.12);
            width: 100%;
            max-width: 380px;
            text-align: center;
        }
        .login-box h2 {
            margin-bottom: 24px;
            color: #e23744;
            font-size: 26px;
        }
        .login-box input {
            width: 100%;
            padding: 10px 14px;
            margin: 8px 0;
            border: 1px solid #ddd;
            border-radius: 6px;
            font-size: 15px;
            box-sizing: border-box;
        }
        .login-box button {
            width: 100%;
            padding: 12px;
            background: #e23744;
            color: white;
            border: none;
            border-radius: 6px;
            font-size: 16px;
            cursor: pointer;
            margin-top: 10px;
        }
        .login-box button:hover { background: #c0303d; }
        .error { color: red; margin-top: 10px; font-size: 14px; }
        .login-box a { color: #e23744; font-size: 14px; }
    </style>
</head>
<body>
<div class="login-wrap">
    <div class="login-box">
        <h2>🍽️ Restaurant Login</h2>
        <form method="POST">
            <input type="text"     name="username" placeholder="Username" required>
            <input type="password" name="password" placeholder="Password" required>
            <button type="submit" name="login">Login</button>
        </form>
        <?php if ($error): ?>
            <p class="error"><?php echo $error; ?></p>
        <?php endif; ?>
        <br>
        <a href="/restaurant/register.php">Don't have an account? Register</a>
    </div>
</div>
</body>
</html>