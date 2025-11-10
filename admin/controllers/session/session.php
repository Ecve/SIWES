<?php
    session_start();
    require_once '../../voters/controllers/config/db_connect.php';
    $currentAdmin = $_SESSION['loggedAdminUser'];
    $checkAdmin = $conn->query("SELECT * FROM admins WHERE email_address = '$currentAdmin'");
    if($checkAdmin){
        if($checkAdmin->num_rows > 0){
            $admin = $checkAdmin->fetch_assoc();
            $admin = $admin['full_name'];
            // $adminemail = $admin['email_address'];
        }
        else{
            $_SESSION['msg'] = "Please login to gain access";
            $_SESSION['msg_type'] = "danger";
            header('location: login.php');
            exit;
        }

    }
    else{
        header('location:login.php');
    }