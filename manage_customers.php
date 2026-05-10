<?php
session_start();
include('config.php');


if (!isset($_SESSION['admin_id'])) { 
    header("Location: hotel_login.php"); 
    exit(); 
}


$res = mysqli_query($conn, "SELECT * FROM guests ORDER BY id DESC");
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Guest List - Dani International Hotel</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <style>
        body { font-family: 'Segoe UI', sans-serif; margin: 0; display: flex; background: #f4f7f6; }
        /* Sidebar Styling */
        .sidebar { width: 260px; height: 100vh; background: #2c3e50; color: white; padding: 20px 0; position: fixed; }
        .sidebar h2 { padding: 0 20px; color: #e74c3c; border-bottom: 1px solid #34495e; padding-bottom: 15px; }
        .sidebar a { display: block; color: #adb5bd; text-decoration: none; padding: 12px 25px; transition: 0.3s; }
        .sidebar a:hover { background: #34495e; color: white; }
        .sidebar i { margin-right: 10px; width: 20px; }
        
        /* Main Content Styling[cite: 13] */
        .main-content { margin-left: 260px; padding: 40px; flex: 1; }
        .table-container { background: white; padding: 25px; border-radius: 12px; box-shadow: 0 4px 15px rgba(0,0,0,0.05); }
        table { width: 100%; border-collapse: collapse; margin-top: 20px; }
        th, td { padding: 15px; text-align: left; border-bottom: 1px solid #eee; }
        th { background: #f8f9fa; color: #2c3e50; font-weight: bold; text-transform: uppercase; font-size: 0.85rem; }
        tr:hover { background: #f9f9f9; }
        .badge { padding: 5px 10px; border-radius: 4px; font-size: 0.8rem; font-weight: bold; background: #eafaf1; color: #27ae60; }
    </style>
</head>
<body>

<div class="sidebar">
    <h2>Dani Hotel</h2>
    <a href="admin_dashboard.php"><i class="fas fa-tachometer-alt"></i> Dashboard</a>
    <a href="registrar_guest.php"><i class="fas fa-user-plus"></i> Check-in Guest</a>
    <a href="manage_customers.php" style="background: #34495e; color: white; border-left: 4px solid #e74c3c;"><i class="fas fa-users"></i> Guest List</a>
    <a href="transactions.php"><i class="fas fa-file-invoice-dollar"></i> Room Charges</a>
    <a href="logout.php" style="color: #e74c3c; margin-top: 50px;"><i class="fas fa-sign-out-alt"></i> Logout</a>
</div>

<div class="main-content">
    <h1><i class="fas fa-list"></i> Registered Guest List</h1>
    <p>Manage and view all guests currently staying at Dani International Hotel.</p>

    <div class="table-container">
        <table>
            <thead>
                <tr>
                    <th>ID</th>
                    <th>Full Name</th>
                    <th>Room Number</th>
                    <th>Room Type</th>
                    <th>Deposit/Balance</th>
                    <th>Status</th>
                </tr>
            </thead>
            <tbody>
                <?php while($row = mysqli_fetch_assoc($res)) { ?>
                    <tr>
                        <td>#<?php echo $row['id']; ?></td>
                        <td><?php echo htmlspecialchars($row['first_name'] . " " . $row['last_name']); ?></td>
                        <td><strong><?php echo htmlspecialchars($row['room_number']); ?></strong></td>
                        <td><?php echo htmlspecialchars($row['room_type']); ?></td>
                        <td style="font-weight: bold; color: #2c3e50;">
                            $<?php echo number_format($row['balance'], 2); ?>
                        </td>
                        <td><span class="badge">Checked-in</span></td>
                    </tr>
                <?php } ?>
                
                <?php if(mysqli_num_rows($res) == 0): ?>
                    <tr>
                        <td colspan="6" style="text-align: center; padding: 30px; color: #95a5a6;">
                            No guests found in the system.
                        </td>
                    </tr>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
</div>

</body>
</html>