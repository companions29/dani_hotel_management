<?php
session_start();
include('config.php');


if (!isset($_SESSION['admin_id'])) {
    header("Location: hotel_login.php");
    exit();
}


$guest_count_query = mysqli_query($conn, "SELECT COUNT(*) AS total FROM guests");
$guest_data = mysqli_fetch_assoc($guest_count_query);
$total_guests = $guest_data['total'];


$staff_count_query = mysqli_query($conn, "SELECT COUNT(*) AS total FROM admins");
$staff_data = mysqli_fetch_assoc($staff_count_query);
$total_staff = $staff_data['total'];
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Dani Hotel - Admin Dashboard</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <style>
        body { font-family: 'Segoe UI', sans-serif; margin: 0; display: flex; background: #f4f7f6; }
        .sidebar { width: 260px; height: 100vh; background: #2c3e50; color: white; padding: 20px 0; position: fixed; }
        .sidebar h2 { padding: 0 20px; font-size: 1.5rem; margin-bottom: 25px; border-bottom: 1px solid #34495e; padding-bottom: 15px; color: #e74c3c; }
        .sidebar a { display: block; color: #adb5bd; text-decoration: none; padding: 12px 25px; transition: 0.3s; }
        .sidebar a:hover, .sidebar a.active { background: #34495e; color: white; border-left: 4px solid #e74c3c; }
        .sidebar i { margin-right: 10px; width: 20px; }
        .main-content { margin-left: 260px; padding: 40px; flex: 1; }
        .stats-container { display: grid; grid-template-columns: repeat(auto-fit, minmax(250px, 1fr)); gap: 20px; }
        .stat-card { background: white; padding: 25px; border-radius: 12px; box-shadow: 0 4px 6px rgba(0,0,0,0.05); border-top: 4px solid #e74c3c; }
        .stat-card .number { font-size: 2.5rem; font-weight: bold; color: #2c3e50; }
        .logout-link { color: #e74c3c !important; margin-top: 50px; }
    </style>
</head>
<body>

<div class="sidebar">
    <h2>Dani Hotel</h2>
    <a href="admin_dashboard.php" class="active"><i class="fas fa-tachometer-alt"></i> Dashboard</a>
    <a href="registrar_guest.php"><i class="fas fa-user-plus"></i> Check-in Guest</a>
    <a href="manage_customers.php"><i class="fas fa-users"></i> Guest List</a>
    <a href="transactions.php"><i class="fas fa-file-invoice-dollar"></i> Room Charges</a>
    <a href="settings.php"><i class="fas fa-cog"></i> Settings</a>
    <a href="logout.php" class="logout-link"><i class="fas fa-sign-out-alt"></i> Logout</a>
</div>

<div class="main-content">
    <h1>Welcome, <?php echo $_SESSION['admin_name']; ?>!</h1>
    <p>Dani International Hotel Management System</p>

    <div class="stats-container">
        <div class="stat-card">
            <i class="fas fa-users" style="font-size: 2rem; color: #e74c3c; float: right; opacity: 0.3;"></i>
            <h3>Total Guests</h3>
            <div class="number"><?php echo $total_guests; ?></div>
            <p>Active Stayers</p>
        </div>

        <div class="stat-card" style="border-top-color: #2ecc71;">
            <i class="fas fa-user-shield" style="font-size: 2rem; color: #2ecc71; float: right; opacity: 0.3;"></i>
            <h3>Total Staff</h3>
            <div class="number"><?php echo $total_staff; ?></div>
            <p>System Users</p>
        </div>
    </div>

    <div class="stat-card" style="margin-top: 30px; border-top-color: #f1c40f;">
        <h3>System Status</h3>
        <p><b>Date:</b> <?php echo date("l, F j, Y"); ?></p>
        <p><b>Status:</b> <span style="color: green;">Hotel System is Online</span></p>
    </div>
</div>

</body>
</html>