<?php
session_start();

$usersFile = __DIR__ . '/../databases/users.json';
$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $gmail = trim($_POST['gmail'] ?? '');
    $password = $_POST['password'] ?? '';

    $users = file_exists($usersFile) ? json_decode(file_get_contents($usersFile), true) : [];
    foreach ($users as $user) {
        if ($user['gmail'] === $gmail && password_verify($password, $user['password'])) {
            $_SESSION['user_id'] = $user['gmail'];
            $_SESSION['username'] = $user['username'];
            header('Location: ../index.php');
            exit;
        }
    }
    $error = "Invalid Gmail or password.";
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Login - KENISINTECH</title>
    <link rel="stylesheet" href="index.css">
</head>
<body>
<div class="container">
    <div class="bee-emoji">🐝</div>
    <h2>Login</h2>
    <?php if (isset($_SESSION['success'])): ?>
        <div class="success"><?php echo $_SESSION['success']; unset($_SESSION['success']); ?></div>
    <?php endif; ?>
    <?php if ($error): ?>
        <div class="error"><?php echo $error; ?></div>
    <?php endif; ?>
    <form method="post">
        <input type="email" name="gmail" placeholder="Gmail" required>
        <input type="password" name="password" placeholder="Password" required>
        <button class="btn" type="submit">Login</button>
    </form>
    <p>Don't have an account? <a href="register.php">Register</a></p>
</div>
</body>
</html>