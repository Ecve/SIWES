<?php
    session_start();
    require_once '../../voters/controllers/config/db_connect.php';
    include '../../voters/controllers/functions/appfunctions.php';

$action = $_GET['action'] ?? $_POST['action'] ?? null;
$step = $_GET['step'] ?? $_POST['step'] ?? null;
$candidateID = $_GET['candidateID'] ?? $_POST['candidateID'] ?? null;

    //Create post
    if($action == 'createPost'){
        $postName = mysqli_real_escape_string($conn, checkInput($_POST['position']));
        //Save into the database table positions 
        $savePosition = $conn->query("INSERT INTO positions (position_name) VALUE('$postName')");
        if($savePosition){
            $_SESSION['msg'] = "Position/Post saved successfully";
            $_SESSION['msg_type'] = "success";
            header('location: ../views/manage_positions.php');
            exit;
        }
        else{
            $_SESSION['msg'] = "SQL error ".$conn->error;
            $_SESSION['msg_type'] = "danger";
            header('location: ../views/manage_positions.php');
            exit;
        }
    }

    //approve or reject candidate
    if($action === 'candidateStatus'){
        $candidateID = $_GET['candidateID'];
        $step = $_GET['step'];
        $step === 'approve'? $candidateStatus = $conn->query("UPDATE candidates SET status = 'Approved' WHERE id = '$candidateID'"):$candidateStatus = $conn->query("UPDATE candidates SET status = 'Rejected' WHERE id = '$candidateID'");
        if($candidateStatus){
            $_SESSION['msg'] = $step=== 'approved'? "Candidate Approved Successfully":"Candidate Rejected Successfully";
            $_SESSION['msg_type'] = "success";
            header('location: ../views/manage_candidates.php');
            exit;
        }
        else{
            $_SESSION['msg'] = "SQL error ".$conn->error;
            $_SESSION['msg_type'] = "danger";
            header('location: ../views/manage_candidates.php');
            exit;
        }
    }   