<?php
session_start();
include('config.php');

if (isset($_POST['staff_login'])) {
   
    $user = mysqli_real_escape_string($conn, $_POST['username']);
    $pass = $_POST['password'];

    
    $query = "SELECT * FROM admins WHERE admin_name = ?";
    $stmt = mysqli_prepare($conn, $query);
    mysqli_stmt_bind_param($stmt, "s", $user);
    mysqli_stmt_execute($stmt);
    $result = mysqli_stmt_get_result($stmt);

    if ($row = mysqli_fetch_assoc($result)) {
       
        if ($pass === $row['password']) {
            // ስህተቱ የነበረው እዚህ አካባቢ ነው
            $_SESSION['admin_id'] = $row['id'];
            $_SESSION['admin_name'] = $row['admin_name'];
            
           
            header("Location: admin_dashboard.php");
            exit();
        } else {
            echo "<script>alert('Invalid Password!'); window.location='hotel_login.php';</script>";
        }
    } else {
        echo "<script>alert('Staff Member Not Found!'); window.location='hotel_login.php';</script>";
    }
    mysqli_stmt_close($stmt);
}
?>