<?php
session_start();
include('config.php');

if (!isset($_SESSION['admin_id'])) { header("Location: hotel_login.php"); exit(); }

if (isset($_POST['register_guest'])) {
    $first_name = mysqli_real_escape_string($conn, $_POST['first_name']);
    $last_name = mysqli_real_escape_string($conn, $_POST['last_name']);
    $room_num = mysqli_real_escape_string($conn, $_POST['room_number']);
    $room_type = mysqli_real_escape_string($conn, $_POST['room_type']);
    $deposit = mysqli_real_escape_string($conn, $_POST['balance']);

    $sql = "INSERT INTO guests (first_name, last_name, room_number, room_type, balance) 
            VALUES ('$first_name', '$last_name', '$room_num', '$room_type', '$deposit')";
    
    if(mysqli_query($conn, $sql)) {
        echo "<script>alert('Guest Checked-in Successfully!'); window.location.href='admin_dashboard.php';</script>";
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Guest Registration - Dani Hotel</title>
    <style>
        body, html {
            height: 100%;
            margin: 0;
            font-family: -apple-system, BlinkMacSystemFont, "Segoe UI", Roboto, Helvetica, Arial, sans-serif;
            background-color: #f0f3f5;
            display: flex;
            justify-content: center;
            align-items: center;
        }

        .registration-container {
            width: 90%;
            max-width: 1100px;
            background: #ffffff;
            border-radius: 12px;
            box-shadow: 0 10px 25px rgba(0,0,0,0.05);
            padding: 30px 60px 60px 60px;
        }

        .nav-back {
            display: flex;
            align-items: center;
            text-decoration: none;
            color: #3182ce;
            font-size: 14px;
            font-weight: 500;
            margin-bottom: 30px;
        }

        .header-area {
            color: #1e3a5f;
            display: flex;
            align-items: center;
            margin-bottom: 12px;
        }

        .header-area h1 {
            font-size: 24px;
            font-weight: 700;
            margin: 0;
        }

        .accent-line {
            height: 2px;
            background-color: #e53e3e;
            width: 100%;
            margin-bottom: 40px;
        }

        /* Form Grid Styling */
        .registration-form {
            display: grid;
            grid-template-columns: 1fr 1fr; /* Two columns */
            gap: 25px;
        }

        .input-group {
            display: flex;
            flex-direction: column;
        }

        .full-width {
            grid-column: span 2;
        }

        label {
            color: #718096;
            font-size: 12px;
            text-transform: uppercase;
            letter-spacing: 0.05em;
            margin-bottom: 8px;
            font-weight: 600;
        }

        input, select {
            padding: 12px;
            border: 1px solid #e2e8f0;
            border-radius: 6px;
            font-size: 15px;
            color: #1a202c;
            background-color: #f8fafc;
            transition: border-color 0.2s;
        }

        input:focus, select:focus {
            outline: none;
            border-color: #3182ce;
            background-color: #fff;
        }

        .btn-submit {
            background-color: #1e3a5f;
            color: white;
            padding: 15px;
            border: none;
            border-radius: 6px;
            font-size: 16px;
            font-weight: 600;
            cursor: pointer;
            transition: all 0.2s ease;
            margin-top: 10px;
        }

        .btn-submit:hover {
            background-color: #2d4a6e;
            transform: translateY(-1px);
        }

        @media (max-width: 768px) {
            .registration-container { padding: 20px; }
            .registration-form { grid-template-columns: 1fr; }
            .full-width { grid-column: span 1; }
        }
    </style>
</head>
<body>

    <div class="registration-container">
        
        <a href="admin_dashboard.php" class="nav-back">
            <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" style="margin-right: 8px;">
                <line x1="19" y1="12" x2="5" y2="12"></line>
                <polyline points="12 19 5 12 12 5"></polyline>
            </svg>
            Back to Admin Dashboard
        </a>

        <div class="header-area">
            <svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" style="margin-right: 12px; opacity: 0.7;">
                <path d="M16 21v-2a4 4 0 0 0-4-4H5a4 4 0 0 0-4 4v2"></path>
                <circle cx="8.5" cy="7" r="4"></circle>
                <line x1="20" y1="8" x2="20" y2="14"></line>
                <line x1="23" y1="11" x2="17" y2="11"></line>
            </svg>
            <h1>Check-in New Guest</h1>
        </div>
        <div class="accent-line"></div>

        <form class="registration-form" method="POST">
            <div class="input-group">
                <label>First Name</label>
                <input type="text" name="first_name" placeholder="Enter first name" required>
            </div>

            <div class="input-group">
                <label>Last Name</label>
                <input type="text" name="last_name" placeholder="Enter last name" required>
            </div>

            <div class="input-group">
                <label>Room Number</label>
                <input type="text" name="room_number" placeholder="e.g. 101" required>
            </div>

            <div class="input-group">
                <label>Room Type</label>
                <select name="room_type">
                    <option value="Single">Single Room</option>
                    <option value="Double">Double Room</option>
                    <option value="Suite">VIP Suite</option>
                </select>
            </div>

            <div class="input-group">
                <label>Initial Deposit ($)</label>
                <input type="number" name="balance" step="0.01" placeholder="0.00" required>
            </div>

            <div class="input-group" style="justify-content: flex-end;">
                <button type="submit" name="register_guest" class="btn-submit">Register & Check-in</button>
            </div>
        </form>
    </div>

</body>
</html>