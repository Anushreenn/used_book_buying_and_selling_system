<?php
require 'db_connect.php';
$msg = '';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $username = trim($_POST['username']);
    $email = trim($_POST['email']);
    $new_password = password_hash($_POST['new_password'], PASSWORD_DEFAULT);

    $stmt = $conn->prepare("SELECT user_id FROM users WHERE username=? AND email=?");
    $stmt->bind_param("ss", $username, $email);
    $stmt->execute();
    $stmt->store_result();

    if ($stmt->num_rows == 1) {
        $stmt->bind_result($uid);
        $stmt->fetch();
        $update = $conn->prepare("UPDATE users SET password=? WHERE user_id=?");
        $update->bind_param("si", $new_password, $uid);
        $update->execute();
        $msg = "Password updated! <a href='index.php'>Login here</a>";
    } else {
        $msg = "No such user found.";
    }
}
?>
<!DOCTYPE html>
<html>
<head>
    <title>Reset Password</title>
    <style>
        body { background-color: #fef3e7; font-family: sans-serif; }
        .box {
            width: 400px; margin: 80px auto;
            background: #fff9f0; padding: 25px;
            border-radius: 10px; box-shadow: 0 0 10px rgba(0,0,0,0.2);
        }
        input, button { width: 100%; padding: 10px; margin: 10px 0; }
        .msg { color: green; text-align: center; }
    </style>
</head>
<body>
<div class="box">
    <h2 style="text-align:center;">Reset Password</h2>
    <?php if ($msg) echo "<p class='msg'>$msg</p>"; ?>
    <form method="post">
        <input name="username" placeholder="Username" required>
        <input name="email" type="email" placeholder="Registered Email" required>
        <input name="new_password" type="password" placeholder="New Password" required>
        <button type="submit">Reset Password</button>
    </form>
    <p style="text-align:center;"><a href="index.php">← Back to Login</a></p>
</div>
</body>
</html>
