<?php
session_start();
include('config.php');

if (!isset($_SESSION['guest_id'])) { header("Location: guest_login.php"); exit(); }

$room_num = $_SESSION['guest_id'];
$safe_room_num = mysqli_real_escape_string($conn, $room_num);
$query = mysqli_query($conn, "SELECT * FROM guests WHERE room_number = '$safe_room_num'");
$data = mysqli_fetch_assoc($query);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Guest Dashboard - Dani Hotel</title>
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

        .dashboard-container {
            width: 90%; /* Responsive width */
            max-width: 1100px; /* Increased from 800px to make it wider */
            background: #ffffff;
            border-radius: 12px;
            box-shadow: 0 10px 25px rgba(0,0,0,0.05);
            padding: 30px 60px 60px 60px; /* Increased internal padding for breathing room */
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

        .nav-back:hover {
            text-decoration: underline;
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
            height: 2px; /* Slightly thicker for the wider layout */
            background-color: #e53e3e;
            width: 100%;
            margin-bottom: 40px;
        }

        .welcome-text {
            color: #4a5568;
            font-size: 18px;
            margin-bottom: 35px;
        }

        .info-panel {
            background-color: #f8fafc; /* Very light tint to define the space */
            border: 1px solid #e2e8f0;
            border-radius: 8px;
            padding: 30px;
            margin-bottom: 40px;
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(200px, 1fr)); /* Spreads info horizontally */
            gap: 20px;
        }

        .info-group {
            display: flex;
            flex-direction: column;
        }

        .info-label {
            color: #718096;
            font-size: 12px;
            text-transform: uppercase;
            letter-spacing: 0.05em;
            margin-bottom: 8px;
        }

        .info-value {
            color: #1a202c;
            font-size: 16px;
            font-weight: 600;
        }

        .info-value.balance {
            color: #2f855a;
            font-size: 20px;
        }

        .btn-group {
            display: flex;
            gap: 15px;
            justify-content: flex-start;
        }

        .btn {
            padding: 12px 28px;
            border-radius: 6px;
            text-decoration: none;
            font-size: 15px;
            font-weight: 600;
            transition: all 0.2s ease;
        }

        .btn-primary {
            background-color: #1e3a5f;
            color: white;
            border: 1px solid #1e3a5f;
        }

        .btn-primary:hover {
            background-color: #2d4a6e;
            transform: translateY(-1px);
        }

        .btn-logout {
            color: #e53e3e;
            border: 1px solid #e53e3e;
            background-color: transparent;
        }

        .btn-logout:hover {
            background-color: #fff5f5;
        }

        @media (max-width: 768px) {
            .dashboard-container { padding: 20px; }
            .info-panel { grid-template-columns: 1fr; }
        }
    </style>
</head>
<body>

    <div class="dashboard-container">
        
        <a href="index.php" class="nav-back">
            <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" style="margin-right: 8px;">
                <line x1="19" y1="12" x2="5" y2="12"></line>
                <polyline points="12 19 5 12 12 5"></polyline>
            </svg>
            Back to Dashboard
        </a>

        <div class="header-area">
            <svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" style="margin-right: 12px; opacity: 0.7;">
                <path d="M3 9l9-7 9 7v11a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2z"></path>
                <polyline points="9 22 9 12 15 12 15 22"></polyline>
            </svg>
            <h1>Guest Overview</h1>
        </div>
        <div class="accent-line"></div>

        <p class="welcome-text">Hello, <b><?php echo htmlspecialchars($data['first_name']); ?></b>. Welcome to your stay at Dani Hotel.</p>

        <div class="info-panel">
            <div class="info-group">
                <span class="info-label">Room Number</span>
                <span class="info-value">#<?php echo htmlspecialchars($data['room_number']); ?></span>
            </div>
            <div class="info-group">
                <span class="info-label">Room Type</span>
                <span class="info-value"><?php echo htmlspecialchars($data['room_type']); ?></span>
            </div>
            <div class="info-group">
                <span class="info-label">Outstanding Balance</span>
                <span class="info-value balance">$<?php echo number_format($data['balance'], 2); ?></span>
            </div>
        </div>

        <div class="btn-group">
            <a href="view_history.php" class="btn btn-primary">View Service History</a>
            <a href="logout.php" class="btn btn-logout">Logout</a>
        </div>
    </div>

</body>
</html>