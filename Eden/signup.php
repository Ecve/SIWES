<?php
require 'mysql.php';

function checkinput($data){
$data = trim(htmlspecialchars(stripslashes($data)));
return $data;
}

if (isset($_POST['signup'])){
    $email = mysqli_real_escape_string($conn, checkinput($_POST['email']));
    $username = mysqli_real_escape_string($conn, checkinput($_POST['username']));
    $password = mysqli_real_escape_string($conn, checkinput($_POST['password']));
    $password = password_hash($password, PASSWORD_DEFAULT);

    $result = $conn->query("SELECT * FROM students_info WHERE email = '$email'");
    $res = $conn->query("SELECT * FROM students_info WHERE username = '$username'");
    if ($result->num_rows > 0 ){
        $error_msg = '<p class="error" style="color:red;">Email already exists</p>';
    }
    elseif ($res-> num_rows > 0) {
        $error_msg = '<p style="color:red;">username already exists</p>';
    }
    else{
        $sql = "INSERT INTO students_info(email, username, password)VALUES('$email', '$username', '$password')";
        $res = $conn -> query($sql);
        if ($res){
            $success_msg = "Signup successful";
            header('location: login.php');
            exit;
        }else{
            echo "error: " . $conn->error;
        }
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="login_signup.css">
    <title>Document</title>
</head>
<body>
    <div class='container'>
        <?php echo isset($error_msg)? $error_msg:'';?>
        <img src="logo.png" alt="Eden Logo" class="logo" >
        <form action="signup.php" method="post">
            <input type="email" class="glass" name="email" placeholder="E-mail" value="<?php if (isset ($_POST['email'])){echo $email;}?>"><br>
            <input type="text" class="glass" name="username" placeholder="Username" value="<?php if (isset($_POST['username'])){echo $username;}?>"><br>
            <input type ="password" class="glass" name="password" placeholder="password"><br>
            <button type="submit" name="signup" class="glass_btn">Signup</button>
            <p>Already have an account?<a href="login.php" class="other">Login</a></p>
        </form>
    </div>
</body>
</html>