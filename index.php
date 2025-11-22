<?php
session_start();

// Redirect to login if not authenticated
if (!isset($_SESSION['user_id'])) {
    header('Location: public/login.php');
    exit;
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Welcome</title>
    <link rel="stylesheet" href="public/index.css">
</head>
<body>
    <div class="container">
        <div class="bee-emoji">🐝</div>
        <h1>Welcome, <?php echo htmlspecialchars($_SESSION['username']); ?>!</h1>
        <p>You've successfully logged in to the Bee Hive!</p>
        <a href="public/logout.php" class="btn">Logout</a>
    </div>
</body>
</html>