<?php

session_start();

$usersFile = __DIR__ . '/../databases/users.json';
$errors = [];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $username = trim($_POST['username'] ?? '');
    $password = $_POST['password'] ?? '';
    $gmail = trim($_POST['gmail'] ?? '');

    // Basic validation
    if (!$username || !$password || !$gmail) {
        $errors[] = "All fields are required.";
    } elseif (!filter_var($gmail, FILTER_VALIDATE_EMAIL) || strpos($gmail, '@gmail.com') === false) {
        $errors[] = "Please enter a valid Gmail address.";
    } else {
        $users = file_exists($usersFile) ? json_decode(file_get_contents($usersFile), true) : [];
        foreach ($users as $user) {
            if ($user['gmail'] === $gmail) {
                $errors[] = "This Gmail address is already registered.";
                break;
            }
        }
        if (!$errors) {
            $users[] = [
                'username' => $username,
                'password' => password_hash($password, PASSWORD_DEFAULT),
                'gmail' => $gmail
            ];
            file_put_contents($usersFile, json_encode($users, JSON_PRETTY_PRINT));
            $_SESSION['success'] = "Registration successful! Please log in.";
            header('Location: login.php');
            exit;
        }
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Register - Bee Hive</title>
    <link rel="stylesheet" href="index.css">
</head>
<body>
<div class="container">
    <div class="bee-emoji">🐝</div>
    <h2>Register</h2>
    <?php if ($errors): ?>
        <div class="error"><?php echo implode('<br>', $errors); ?></div>
    <?php endif; ?>
    <form method="post">
        <input type="text" name="username" placeholder="Username" required>
        <input type="email" name="gmail" placeholder="Gmail" required>
        <input type="password" name="password" placeholder="Password" required>
        <button class="btn" type="submit">Register</button>
    </form>
    <p>Already have an account? <a href="login.php">Login</a></p>
</div>
</body>
</html>