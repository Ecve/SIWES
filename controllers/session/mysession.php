<?php
    session_start();
    require_once '../controllers/config/db_connect.php';
    $currentUser = $_SESSION['loggedInUser'];
    $checkUser = $conn->query("SELECT * FROM voters WHERE email_address = '$currentUser'");
    if($checkUser){
        if($checkUser->num_rows > 0){
            $user = $checkUser->fetch_assoc();
            $username = $user['first_name'].' '.$user['last_name'];
            $useremail = $user['email_address'];
            $userid = $user['voter_id'];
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