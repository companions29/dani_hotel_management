<?php
session_start();
include('config.php');


if (isset($_SESSION['guest_id'])) {
    header("Location: guest_dashboard.php");
    exit();
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Guest Portal - Dani International Hotel</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <style>
        body { font-family: 'Segoe UI', sans-serif; background: #2c3e50; display: flex; justify-content: center; align-items: center; height: 100vh; margin: 0; }
        .login-box { background: white; padding: 40px; border-radius: 15px; box-shadow: 0 15px 35px rgba(0,0,0,0.2); width: 380px; text-align: center; border-top: 5px solid #e74c3c; }
        h2 { color: #2c3e50; margin-bottom: 20px; }
        p { color: #7f8c8d; font-size: 14px; margin-bottom: 30px; }
        .input-group { position: relative; margin-bottom: 20px; }
        .input-group i { position: absolute; left: 15px; top: 15px; color: #95a5a6; }
        input { width: 100%; padding: 12px 12px 12px 45px; border: 1px solid #ddd; border-radius: 8px; box-sizing: border-box; outline: none; transition: 0.3s; }
        input:focus { border-color: #e74c3c; }
        .btn { width: 100%; padding: 12px; background: #e74c3c; color: white; border: none; border-radius: 8px; cursor: pointer; font-size: 16px; font-weight: bold; transition: 0.3s; }
        .btn:hover { background: #c0392b; }
        .back-home { display: inline-block; margin-top: 20px; color: #3498db; text-decoration: none; font-size: 14px; }
    </style>
</head>
<body>
    <div class="login-box">
        <i class="fas fa-key fa-3x" style="color: #e74c3c; margin-bottom: 15px;"></i>
        <h2>Guest Portal</h2>
        <p>Please enter your room details to log in</p>
        
        <form action="guest_login_action.php" method="POST">
            <div class="input-group">
                <i class="fas fa-door-open"></i>
                <input type="text" name="room_number" placeholder="Room Number (e.g. 101)" required>
            </div>
            <div class="input-group">
                <i class="fas fa-user"></i>
                <input type="text" name="last_name" placeholder="Last Name" required>
            </div>
            <button type="submit" name="guest_login" class="btn">Login to Portal</button>
        </form>
        
        <a href="index.php" class="back-home">← Back to Main Page</a>
    </div>
</body>
</html>