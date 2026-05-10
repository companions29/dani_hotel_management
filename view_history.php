<?php
session_start();
include('config.php');


if (!isset($_SESSION['guest_id'])) {
    header("Location: guest_login.php");
    exit();
}

$room_num = $_SESSION['guest_id'];


$guest_query = mysqli_query($conn, "SELECT id FROM guests WHERE room_number = '$room_num'");
$guest_data = mysqli_fetch_assoc($guest_query);
$guest_db_id = $guest_data['id'];


$history_query = mysqli_query($conn, "SELECT * FROM hotel_transactions WHERE guest_id = '$guest_db_id' ORDER BY transaction_date DESC");
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Service History - Dani Hotel</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <style>
        body { font-family: 'Segoe UI', sans-serif; background: #f4f7f6; margin: 0; padding: 20px; }
        .container { max-width: 900px; margin: auto; background: white; padding: 30px; border-radius: 15px; box-shadow: 0 5px 20px rgba(0,0,0,0.1); }
        h2 { color: #2c3e50; border-bottom: 2px solid #e74c3c; padding-bottom: 10px; }
        table { width: 100%; border-collapse: collapse; margin-top: 20px; }
        th, td { padding: 15px; text-align: left; border-bottom: 1px solid #ddd; }
        th { background: #f8f9fa; color: #34495e; }
        .type-deposit { color: #27ae60; font-weight: bold; }
        .type-charge { color: #e74c3c; font-weight: bold; }
        .back-btn { display: inline-block; margin-bottom: 20px; text-decoration: none; color: #3498db; font-weight: bold; }
        .no-data { text-align: center; padding: 40px; color: #95a5a6; }
    </style>
</head>
<body>

<div class="container">
    <a href="guest_dashboard.php" class="back-btn"><i class="fas fa-arrow-left"></i> Back to Dashboard</a>
    
    <h2><i class="fas fa-history"></i> Your Service & Payment History</h2>
    <p>Room Number: <b><?php echo $room_num; ?></b></p>

    <table>
        <thead>
            <tr>
                <th>Date & Time</th>
                <th>Service Type</th>
                <th>Amount</th>
                <th>Status</th>
            </tr>
        </thead>
        <tbody>
            <?php 
            if(mysqli_num_rows($history_query) > 0) {
                while($row = mysqli_fetch_assoc($history_query)) { 
                    $is_deposit = ($row['service_type'] == 'Deposit');
            ?>
                <tr>
                    <td><?php echo date('M d, Y - h:i A', strtotime($row['transaction_date'])); ?></td>
                    <td><?php echo htmlspecialchars($row['service_type']); ?></td>
                    <td class="<?php echo $is_deposit ? 'type-deposit' : 'type-charge'; ?>">
                        <?php echo $is_deposit ? '+' : '-'; ?> $<?php echo number_format($row['amount'], 2); ?>
                    </td>
                    <td><span style="color: #27ae60;"><i class="fas fa-check-circle"></i> Completed</span></td>
                </tr>
            <?php 
                } 
            } else {
                echo "<tr><td colspan='4' class='no-data'>No transaction history found.</td></tr>";
            }
            ?>
        </tbody>
    </table>
</div>

</body>
</html>