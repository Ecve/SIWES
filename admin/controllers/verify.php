<?php
    session_start();
    require_once '../../voters/controllers/config/db_connect.php';
    include '../../voters/controllers/functions/appfunctions.php';

    $action = $_GET['action'];

    //login
    if($action == 'login'){
        $email = mysqli_real_escape_string($conn, checkInput($_POST['email_address']));
        $password = mysqli_real_escape_string($conn, checkInput($_POST['user_password']));
        //sql for login
        $sql = "SELECT * FROM admins WHERE email_address = '$email'";
        $result = $conn->query($sql);
        if($result){
            if($row = $result->fetch_assoc()){
                if($password == password_verify($password, $row['user_password'] )){
                    if($row['access_status'] == '0'){
                        $_SESSION['msg'] = "Your account has been disabled. Please contact the system administrator.";
                        $_SESSION['msg_type'] = "warning";
                        header('location: ../views/login.php');
                        exit;
                    }
                    else{
                        $_SESSION['loggedAdminUser'] = $row['email_address'];
                        header('location: ../views/home.php');
                    }
                }
                else{
                    $_SESSION['msg'] = "Invalid login details";
                    $_SESSION['msg_type'] = "warning";
                    header('location: ../views/login.php');
                    exit;
                }
            }
            else{
                $_SESSION['msg'] = "There is no account found for this email address";
                $_SESSION['msg_type'] = "warning";
                header('location: ../views/login.php');
                exit;
            }
        }
        else{
            $_SESSION['msg'] = "There is SQL error";
            $_SESSION['msg_type'] = "warning";
            header('location: ../views/login.php');
            exit;
        }
    }
     //logout
    if($action == 'logout'){
        session_destroy();
        unset($_SESSION);
        header('location: ../views/login.php');
    }