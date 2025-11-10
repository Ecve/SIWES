<?php
   session_start();
    require_once 'config/db_connect.php';
    include 'functions/appfunctions.php';

    $action = $_GET['action'];
   
    // Save Post
    if($action == 'savePost'){
         $userid = mysqli_real_escape_string($conn, $_POST['user_id']);
         $userPost = mysqli_real_escape_string($conn, $_POST['position_id']);
         $applicantImage = $_FILES['candidate_photo']['name'];
         $imageTemp = $_FILES['candidate_photo']['tmp_name'];
        $imageSize = $_FILES['candidate_photo']['size'];
         $imageExt = strtolower(pathinfo($applicantImage, PATHINFO_EXTENSION));
         $validExt = array('png', 'jpg', 'jpeg', 'gif');
         $finalImage = rand(1000, 1000000).$applicantImage;
         if(in_array($imageExt, $validExt)){
            if($imageSize < 1000000){
                  move_uploaded_file($imageTemp, '../public/uploads/'.$finalImage);
                  $savePost = $conn->query("INSERT INTO candidates (user_id, position_id, candidate_image) VALUES ('$userid', '$userPost', '$finalImage')");
                  if($savePost){
                     $_SESSION['msg'] = "Your Application Has Been Submitted";
                     $_SESSION['msg_type'] = "success";
                     header('Location: ../public/contest.php');
                     exit();
                  }else{
                     $_SESSION['msg'] = "Something Went Wrong";
                     $_SESSION['msg_type'] = "warning";
                     header('Location: ../public/contest.php');
                     exit();
                  }
               }else{
                  $_SESSION['msg'] = "Image Size is Too Large";
                  $_SESSION['msg_type'] = "warning";
                  header('Location: ../public/contest.php');
                  exit();
               }
         }
         else{
            $_SESSION['msg'] = "Invalid Image Extension";
            $_SESSION['msg_type'] = "warning";
            header('Location: ../public/contest.php');
            exit();
         }
      
    }