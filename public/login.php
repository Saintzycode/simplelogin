<?php
session_start();

header("Cache-Control: no-store, no-cache, must-revalidate, max-age=0");
header("Cache-Control: post-check=0, pre-check=0", false);
header("Pragma: no-cache");

if (isset($_SESSION['user_id'])) {
    header('Location: ../index.php');
    exit;
}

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
    <div class="login-form-wrapper">
        <form class="login-form" method="post">
            <h2>Login</h2>
            <?php if (isset($_SESSION['success'])): ?>
                <div class="success"><?php echo $_SESSION['success']; unset($_SESSION['success']); ?></div>
            <?php endif; ?>
            <?php if ($error): ?>
                <div class="error"><?php echo $error; ?></div>
            <?php endif; ?>
            <input type="email" name="gmail" placeholder="Gmail" required>
            <input type="password" name="password" placeholder="Password" required>
            <button class="btn" type="submit">Login</button>
            <p>Don't have an account? <a href="register.php">Register</a></p>
        </form>
    </div>
</div>
</body>
</html>