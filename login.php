<?php
// simple admin login (plaintext password)
session_start();
require_once 'db.php';

$message = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $username = $_POST['username'] ?? '';
    $password = $_POST['password'] ?? '';

    $stmt = $conn->prepare('SELECT * FROM admins WHERE username = ? LIMIT 1');
    $stmt->bind_param('s', $username);
    $stmt->execute();
    $res = $stmt->get_result();
    $user = $res->fetch_assoc();

    if ($user && $password === $user['password']) {
        $_SESSION['admin_logged'] = true;
        $_SESSION['admin_name'] = $user['name'] ?? $user['username'];
        header('Location: dashboard.php');
        exit;
    } else {
        $message = 'Login gagal: username atau password salah.';
    }
}
?>
<!DOCTYPE html>
<html>
<head>
<meta charset="utf-8">
<title>Admin Login</title>
<style>
    body {
        font-family: Arial, sans-serif;
        background: linear-gradient(135deg, #3a7bd5, #3a6073);
        display: flex;
        justify-content: center;
        align-items: center;
        height: 100vh;
        margin: 0;
    }
    .login-container {
        background: #fff;
        padding: 25px;
        border-radius: 12px;
        box-shadow: 0 4px 20px rgba(0,0,0,0.2);
        width: 320px;
        text-align: center;
        animation: fadeIn 0.5s ease-in-out;
    }
    .login-container img {
        width: 80px;
        margin-bottom: 10px;
    }
    h2 {
        margin-bottom: 15px;
        color: #333;
    }
    .message {
        color: red;
        margin-bottom: 10px;
        font-size: 14px;
    }
    label {
        display: block;
        text-align: left;
        margin-bottom: 6px;
        color: #555;
        font-weight: bold;
    }
    input {
        width: 100%;
        padding: 8px;
        margin-bottom: 15px;
        border: 1px solid #ccc;
        border-radius: 8px;
        font-size: 14px;
        transition: border-color 0.2s;
    }
    input:focus {
        border-color: #3a7bd5;
        outline: none;
    }
    button {
        background: #3a7bd5;
        color: white;
        padding: 10px;
        border: none;
        width: 100%;
        border-radius: 8px;
        font-size: 16px;
        cursor: pointer;
        transition: background 0.3s;
    }
    button:hover {
        background: #2e5c9a;
    }
    @keyframes fadeIn {
        from {opacity: 0; transform: translateY(-10px);}
        to {opacity: 1; transform: translateY(0);}
    }
</style>
</head>
<body>
<div class="login-container">
    <img src="https://kemenkescorpu.kemkes.go.id/_nuxt/img/logo-corpu.76f2f73.png" alt="Logo"> <!-- ganti logo.png dengan file logo -->
    <h2>Admin Login</h2>
    <?php if($message): ?>
        <div class="message"><?= htmlspecialchars($message) ?></div>
    <?php endif; ?>
    <form method="post">
        <label>Username</label>
        <input name="username" required>
        
        <label>Password</label>
        <input name="password" type="password" required>
        
        <button type="submit">Login</button>
    </form>
</div>
</body>
</html>
