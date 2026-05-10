<?php
session_start();
include('config.php');


if (!isset($_SESSION['admin_id'])) {
    header("Location: hotel_login.php");
    exit();
}


if (isset($_POST['process_transaction'])) {
    $guest_id = $_POST['guest_id'];
    $type = $_POST['transaction_type']; // 'Deposit' ወይም 'Charge'
    $amount = $_POST['amount'];

    
    $res = mysqli_query($conn, "SELECT balance FROM guests WHERE id = '$guest_id'");
    $guest = mysqli_fetch_assoc($res);
    $current_balance = $guest['balance'];

    
    if ($type == 'Charge' && $amount > $current_balance) {
        echo "<script>alert('Error: እንግዳው በቂ ተቀማጭ ሂሳብ የለውም!');</script>";
    } else {
        
        $new_balance = ($type == 'Deposit') ? ($current_balance + $amount) : ($current_balance - $amount);
        
       
        mysqli_query($conn, "UPDATE guests SET balance = '$new_balance' WHERE id = '$guest_id'");
        
        
        mysqli_query($conn, "INSERT INTO hotel_transactions (guest_id, service_type, amount) VALUES ('$guest_id', '$type', '$amount')");

        echo "<script>alert('Transaction Successful!'); window.location='transactions.php';</script>";
    }
}


$guests = mysqli_query($conn, "SELECT id, first_name, last_name, room_number FROM guests");
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Room Charges - Dani Hotel</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <style>
        body { font-family: 'Segoe UI', sans-serif; margin: 0; display: flex; background: #f4f7f6; }
        .sidebar { width: 260px; height: 100vh; background: #1a1a2e; color: white; padding: 25px 15px; position: fixed; }
        .sidebar a { display: block; color: #a2a2a2; text-decoration: none; padding: 12px 15px; margin-bottom: 5px; border-radius: 8px; transition: 0.3s; }
        .sidebar a:hover { background: #16213e; color: #e74c3c; }
        .sidebar i { margin-right: 12px; width: 20px; text-align: center; }
        .main-content { margin-left: 260px; padding: 40px; flex: 1; }
        .card { background: white; padding: 30px; border-radius: 12px; box-shadow: 0 4px 15px rgba(0,0,0,0.05); max-width: 500px; margin: auto; }
        h1 { color: #1a1a2e; text-align: center; }
        label { font-weight: bold; display: block; margin-top: 15px; color: #555; }
        select, input { width: 100%; padding: 12px; margin-top: 5px; border: 1px solid #ddd; border-radius: 8px; box-sizing: border-box; font-size: 14px; }
        .btn { background: #e74c3c; color: white; border: none; padding: 15px; width: 100%; border-radius: 8px; font-weight: bold; cursor: pointer; margin-top: 20px; transition: 0.3s; }
        .btn:hover { background: #c0392b; }
    </style>
</head>
<body>

<div class="sidebar">
    <h2>Dani Hotel</h2>
    <a href="admin_dashboard.php"><i class="fas fa-home"></i> Dashboard</a>
    <a href="manage_customers.php"><i class="fas fa-users"></i> Guest List</a>
    <a href="transactions.php" style="color: white; background: #16213e; border-left: 4px solid #e74c3c;"><i class="fas fa-file-invoice-dollar"></i> Room Charges</a>
    <a href="logout.php" style="color: #e74c3c; margin-top: 30px;"><i class="fas fa-sign-out-alt"></i> Logout</a>
</div>

<div class="main-content">
    <h1><i class="fas fa-exchange-alt"></i> Guest Billing & Charges</h1>
    
    <div class="card">
        <form method="POST">
            <label><i class="fas fa-user"></i> Select Guest:</label>
            <select name="guest_id" required>
                <option value="">-- Choose Guest --</option>
                <?php while($row = mysqli_fetch_assoc($guests)) { ?>
                    <option value="<?php echo $row['id']; ?>">
                        <?php echo htmlspecialchars($row['first_name'] . " " . $row['last_name'] . " [Room: " . $row['room_number'] . "]"); ?>
                    </option>
                <?php } ?>
            </select>

            <label><i class="fas fa-list"></i> Charge Type:</label>
            <select name="transaction_type" required>
                <option value="Deposit">Deposit </option>
                <option value="Charge">Room/Service Charge </option>
            </select>

            <label><i class="fas fa-dollar-sign"></i> Amount:</label>
            <input type="number" step="0.01" name="amount" placeholder="0.00" required>

            <button type="submit" name="process_transaction" class="btn">
                <i class="fas fa-check-circle"></i> Update Guest Balance
            </button>
        </form>
    </div>
</div>

</body>
</html>