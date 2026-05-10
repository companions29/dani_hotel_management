<?php
session_start();
include('config.php');

if (isset($_POST['guest_login'])) {
    $room = mysqli_real_escape_string($conn, $_POST['room_number']);
    $lname = mysqli_real_escape_string($conn, $_POST['last_name']);

    
    $query = "SELECT * FROM guests WHERE room_number = ? AND last_name = ?";
    $stmt = mysqli_prepare($conn, $query);
    mysqli_stmt_bind_param($stmt, "ss", $room, $lname);
    mysqli_stmt_execute($stmt);
    $result = mysqli_stmt_get_result($stmt);

    if ($row = mysqli_fetch_assoc($result)) {
      
        $_SESSION['guest_id'] = $row['room_number'];
        $_SESSION['guest_name'] = $row['first_name'] . " " . $row['last_name'];
        
       
        header("Location: guest_dashboard.php");
        exit();
    } else {
    
        echo "<script>alert('Invalid Room Number or Last Name!'); window.location='guest_login.php';</script>";
    }
    mysqli_stmt_close($stmt);
}
?>