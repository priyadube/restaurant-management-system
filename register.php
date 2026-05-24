<?php
session_start();
require_once __DIR__ . '/db/db.php';

$msg = "";

if (isset($_POST['register'])) {
    $u = mysqli_real_escape_string($conn, $_POST['username']);
    $p = mysqli_real_escape_string($conn, $_POST['password']);

    $check = mysqli_query($conn, "SELECT * FROM users WHERE username='$u'");
    if (mysqli_num_rows($check) > 0) {
        $msg = "❌ Username already taken.";
    } else {
        mysqli_query($conn, "INSERT INTO users(username, password) VALUES('$u', '$p')");
        header("Location: /restaurant/login.php");
        exit();
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Register – Restaurant</title>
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
        .msg { margin-top: 12px; font-size: 14px; color: red; }
        .login-box a { color: #e23744; font-size: 14px; }
    </style>
</head>
<body>
<div class="login-wrap">
    <div class="login-box">
        <h2>📝 Register</h2>
        <form method="POST" action="/restaurant/register.php">
            <input type="text"     name="username" placeholder="Choose Username" required>
            <input type="password" name="password" placeholder="Choose Password" required>
            <button type="submit" name="register">Register</button>
        </form>
        <?php if ($msg): ?>
            <p class="msg"><?php echo $msg; ?></p>
        <?php endif; ?>
        <br>
        <a href="/restaurant/login.php">Already have an account? Login</a>
    </div>
</div>
</body>
</html>