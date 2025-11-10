<?php
    session_start();
    require_once 'config/db_connect.php';
    include 'functions/appfunctions.php';

    $action = $_GET['action'];
    if($action == 'register'){
       $firstname =  mysqli_real_escape_string($conn, checkInput($_POST['first_name']));
       $lastname =  mysqli_real_escape_string($conn, checkInput($_POST['last_name']));
       $email =  mysqli_real_escape_string($conn, checkInput($_POST['email_address']));
       $phone =  mysqli_real_escape_string($conn, checkInput($_POST['phone_number']));
       $gender =  mysqli_real_escape_string($conn, checkInput($_POST['gender']));
       $state_of_origin =  mysqli_real_escape_string($conn, checkInput($_POST['state_of_origin']));
       $date_of_birth =  mysqli_real_escape_string($conn, checkInput($_POST['date_of_birth']));
       $password =  password_hash(mysqli_real_escape_string($conn, checkInput($_POST['user_password'])), PASSWORD_DEFAULT);
        $applicantImage = $_FILES['user_pic']['name'];
         $imageTemp = $_FILES['user_pic']['tmp_name'];
        $imageSize = $_FILES['user_pic']['size'];
         $imageExt = strtolower(pathinfo($applicantImage, PATHINFO_EXTENSION));
         $validExt = array('png', 'jpg', 'jpeg', 'gif');
         $finalImage = rand(1000, 1000000).$applicantImage;
         if(in_array($imageExt, $validExt)){
            if($imageSize < 1000000){
                  move_uploaded_file($imageTemp, '../public/uploads/'.$finalImage);
       //check email address and phone number
        $res = $conn->query("SELECT * FROM voters WHERE email_address = '$email' OR phone_number = '$phone'");
        if($res){
            if($res->num_rows > 0){
                $row = $res->fetch_assoc();
                if($row['email_address'] == $email){
                    $_SESSION['msg'] = "Email Address already exists";
                    $_SESSION['msg_type'] = "danger";
                    header('location: ../public/index.php');
                    exit;
                }                
                if($row['phone_number'] == $phone){
                    $_SESSION['msg'] = "Phone number already exists";
                    $_SESSION['msg_type'] = "danger";
                    header('location: ../public/index.php');
                    exit;
                }          
                
            }
        }
    }
    }
        $res = $conn->query("INSERT INTO voters (first_name, last_name, gender, phone_number, email_address, state_of_origin, date_of_birth, voter_pic, user_password)
        VALUES('$firstname', '$lastname', '$gender', '$phone', '$email', '$state_of_origin', '$date_of_origin', '$voter_pic', '$password')");
        if($res){
            $_SESSION['msg'] = "Profile saved successfully";
            $_SESSION['msg_type'] = "success";
            header('location: ../public/index.php');
            exit;
        }
        else{
            $_SESSION['msg'] = "Profile failed to save";
            $_SESSION['msg_type'] = "danger";
            header('location: ../public/index.php');
            exit;
        }
    }

   if($action == 'login'){
        $email = mysqli_real_escape_string($conn, checkInput($_POST['email_address']));
        $password = mysqli_real_escape_string($conn, checkInput($_POST['user_password']));
        //sql for login
        $sql = "SELECT * FROM voters WHERE email_address = '$email'";
        $result = $conn->query($sql);
        if($result){
            if($row = $result->fetch_assoc()){
                if($password == password_verify($password, $row['user_password'] )){
                    $_SESSION['loggedInUser'] = $row['email_address'];
                    $_SESSION['voter_id'] = $row['voter_id'];
                    header('location: ../public/dashboard.php');
                }
                else{
                    $_SESSION['msg'] = "Invalid login details";
                    $_SESSION['msg_type'] = "warning";
                    header('location: ../public/login.php' );
                    exit;
                }
            }
            else{
                $_SESSION['msg'] = "There is no account found for this email address";
                $_SESSION['msg_type'] = "warning";
                header('location: ../public/login.php');
                exit;
            }
        }
        else{
            $_SESSION['msg'] = "There is SQL error";
            $_SESSION['msg_type'] = "warning";
            header('location: ../public/login.php');
            exit;
        }
    }

    //logout
    if($action == 'logout'){
        session_destroy();
        unset($_SESSION);
        header('location: ../public/login.php');
    }