<?php
require 'db_connect.php';
$error = '';
$success = '';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $username = trim($_POST['username']);
    $password_raw = trim($_POST['password']);
    $password = password_hash($password_raw, PASSWORD_DEFAULT);
    $role = $_POST['role'];
    $email = trim($_POST['email']);
    $phone = trim($_POST['phone']);

    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $error = "Invalid email format.";
    } elseif (!preg_match('/^[6-9]\d{9}$/', $phone)) {
        $error = "Invalid phone number. Enter a 10-digit number starting with 6-9.";
    } elseif (!preg_match('/^(?=.*[A-Za-z])(?=.*\d)(?=.*[@$!%*#?&])[A-Za-z\d@$!%*#?&]{8,}$/', $password_raw)) {
        $error = "Password must be at least 8 characters long and include at least 1 letter, 1 number, and 1 special character.";
    } else {
        $stmt = $conn->prepare("INSERT INTO users (username, password, role, email, phone) VALUES (?, ?, ?, ?, ?)");
        $stmt->bind_param("sssss", $username, $password, $role, $email, $phone);
        if ($stmt->execute()) {
            $success = "Registered! <a href='index.php'>Login here</a>";
        } else {
            $error = "Username or Email already exists.";
        }
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Register</title>
    <style>
        body {
            background-color: #ceb87e;
;
            font-family: 'Segoe UI', sans-serif;
        }
        .register-container {
            background: rgba(255, 255, 255, 0.9);
            padding: 30px;
            border-radius: 12px;
            max-width: 400px;
            margin: 60px auto;
            box-shadow: 0 0 15px rgba(0,0,0,0.2);
        }
        h2 {
            text-align: center;
            color: #444;
        }
        input, select, button {
            width: 100%;
            padding: 10px;
            margin: 10px 0;
            border: 1px solid #ccc;
            border-radius: 6px;
        }
        .password-wrapper {
            position: relative;
        }
        .eye-icon {
            position: absolute;
            right: 10px;
            top: 36%;
            cursor: pointer;
            user-select: none;
        }
        button {
            background-color: #cc8800;
            color: white;
            font-weight: bold;
        }
        .msg { text-align: center; color: green; }
        .error { text-align: center; color: red; }
        a { color: #cc8800; text-decoration: none; }
    </style>
</head>
<body>
    <div class="register-container">
        <h2>Register</h2>
        <?php
            if ($success) echo "<p class='msg'>$success</p>";
            if ($error) echo "<p class='error'>$error</p>";
        ?>
        <form method="post">
            <input name="username" placeholder="Username" required>

            <div class="password-wrapper">
                <input name="password" id="password" type="password" placeholder="Password (min 8 chars, special char, number)" required>
                <span class="eye-icon" onclick="togglePassword()">👁️</span>
            </div>

            <select name="role" required>
                <option value="">Select Role</option>
                <option value="buyer">Buyer</option>
                <option value="seller">Seller</option>
            </select>
            <input name="email" type="email" placeholder="Email" required>
            <input name="phone" placeholder="Phone (10 digits)" required pattern="[6-9]{1}[0-9]{9}" title="Enter a valid 10-digit Indian mobile number">
            <button type="submit">Register</button>
        </form>
        <p style="text-align:center;"><a href="index.php">← Back to Login</a></p>
    </div>

    <script>
        function togglePassword() {
            const pwdField = document.getElementById("password");
            pwdField.type = pwdField.type === "password" ? "text" : "password";
        }
    </script>
</body>
</html>

