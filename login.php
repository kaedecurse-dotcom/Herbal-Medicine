<?php
session_start();
include 'db.php';
$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $username = $conn->real_escape_string($_POST['username']);
    $password = $_POST['password'];

    $result = $conn->query("SELECT * FROM admin_accounts WHERE username='$username'");
    if ($result->num_rows === 1) {
        $row = $result->fetch_assoc();
        if (password_verify($password, $row['password'])) {
            $_SESSION['admin_logged_in'] = true;
            $_SESSION['admin_username'] = $username;
            header("Location: admin.php");
            exit;
        } else {
            $error = "Invalid password!";
        }
    } else {
        $error = "Invalid username!";
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>🌿 Herbal Admin Login</title>
<link href="https://fonts.googleapis.com/css2?family=Poppins&display=swap" rel="stylesheet">
<style>
body {
    margin: 0;
    padding: 0;
    font-family: 'Poppins', sans-serif;
    height: 100vh;
    display: flex;
    justify-content: center;
    align-items: center;
    background-image: url("new1.jfif");
    background-size: cover;
    background-position: center;
    background-repeat: no-repeat;
}

/* Login box container */
.login-container {
    background: rgba(255, 255, 255, 0.15);
    backdrop-filter: blur(12px);
    border-radius: 25px;
    padding: 50px 50px;
    width: 450px;
    max-width: 90%;
    text-align: center;
    color: white;
    box-shadow: 0 10px 30px rgba(0, 0, 0, 0.35);
    display: flex;
    flex-direction: column;
    gap: 25px;
    align-items: center;
}

/* Heading */
.login-container h2 {
    margin: 0;
    font-size: 32px;
}

/* Inputs */
.login-container input[type="text"],
.login-container input[type="password"] {
    width: 100%;
    padding: 15px;
    margin: 10px 0;
    border: none;
    border-radius: 12px;
    outline: none;
    font-size: 16px;
    background: rgba(255,255,255,0.8);
    box-sizing: border-box;
}

/* Show password checkbox */
.show-password {
    display: flex;
    align-items: center;
    gap: 8px;
    font-size: 15px;
    color: white;
    justify-content: flex-start;
    width: 100%;
    margin-bottom: 15px;
}

/* Login button */
.login-container button {
    width: 100%;
    padding: 15px;
    border: none;
    border-radius: 12px;
    background: linear-gradient(135deg, #1b5e20, #2e7d32);
    color: white;
    font-size: 18px;
    font-weight: bold;
    cursor: pointer;
    transition: 0.3s;
}

.login-container button:hover {
    background: linear-gradient(135deg, #145214, #1e5a25);
    transform: scale(1.03);
}

/* Error message */
.error {
    color: #ff8080;
    font-weight: bold;
    font-size: 14px;
}

/* Go back link */
.back-link {
    display: inline-block;
    margin-top: 20px;
    color: #ffffff;
    font-weight: bold;
    text-decoration: none;
    font-size: 15px;
    transition: color 0.3s;
}

.back-link:hover {
    color: #c8ffc8;
    text-decoration: underline;
}
</style>
</head>
<body>

<div class="login-container">
    <h2>HERBAL ADMIN LOGIN</h2>

    <?php if ($error): ?>
        <div class="error"><?= $error ?></div>
    <?php endif; ?>

    <form method="POST">
        <input type="text" name="username" placeholder="Username" required>
        <input type="password" name="password" placeholder="Password" id="password" required>
        
        <div class="show-password">
            <input type="checkbox" id="showPassword"> Show Password
        </div>

        <button type="submit">Login</button>

        <!-- Go back to main page -->
        <a href="main.php" class="back-link">← Go Back to Main Page</a>
    </form>
</div>

<script>
// Toggle password visibility
const passwordInput = document.getElementById('password');
const showPasswordCheckbox = document.getElementById('showPassword');

showPasswordCheckbox.addEventListener('change', function() {
    passwordInput.type = this.checked ? 'text' : 'password';
});
</script>

</body>
</html>
