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
        <div class="login-form-wrapper">
            <div class="login-form" style="align-items:center;">
                <h2>Welcome, <?php echo htmlspecialchars($_SESSION['username']); ?>!</h2>
                <p style="margin-bottom:24px;">You've successfully logged in.</p>
                <a href="public/logout.php" class="btn logout" style="text-align:center;">Logout</a>
            </div>
        </div>
    </div>
</body>
</html>