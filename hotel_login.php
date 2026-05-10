<?php
session_start();
include('config.php');


if (isset($_SESSION['admin_id'])) {
    header("Location: admin_dashboard.php");
    exit();
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dani International Hotel - Staff Login</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <style>
        body { font-family: 'Segoe UI', sans-serif; background: #f0f2f5; display: flex; justify-content: center; align-items: center; height: 100vh; margin: 0; }
        .login-card { background: white; padding: 40px; border-radius: 15px; box-shadow: 0 10px 25px rgba(0,0,0,0.1); width: 350px; text-align: center; }
        h2 { color: #c0392b; margin-bottom: 25px; }
        input { width: 100%; padding: 12px; margin: 10px 0; border: 1px solid #ddd; border-radius: 8px; box-sizing: border-box; }
        .btn { width: 100%; padding: 12px; background: #c0392b; color: white; border: none; border-radius: 8px; cursor: pointer; font-weight: bold; margin-top: 10px; transition: 0.3s; }
        .btn:hover { background: #a93226; }
        .footer-text { margin-top: 20px; font-size: 14px; color: #7f8c8d; }
        .footer-text a { color: #3498db; text-decoration: none; }
    </style>
</head>
<body>
    <div class="login-card">
        <i class="fas fa-hotel fa-3x" style="color: #c0392b; margin-bottom: 10px;"></i>
        <h2>Staff Login</h2>
        <!-- መረጃውን ወደ login_action.php ይልከዋል -->
        <form action="login_action.php" method="POST">
            <input type="text" name="username" placeholder="Staff Username" required>
            <input type="password" name="password" placeholder="Password" required>
            <button type="submit" name="staff_login" class="btn">Login to System</button>
        </form>
        <p class="footer-text"><a href="index.php">← Back to Home</a></p>
    </div>
</body>
</html>