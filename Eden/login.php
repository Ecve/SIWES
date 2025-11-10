<?php
require "mysql.php";
if (isset($_POST['login'])){
    $input_username = $_POST['username'];
    $input_password = $_POST['password'];

    $sql = "SELECT * FROM students_info WHERE username = '$input_username'";
    $result = $conn -> query($sql);
    if($result-> num_rows > 0){
        $row = $result -> fetch_assoc();
        if (password_verify($input_password, $row["password"])){
            header("location: index.php");
            exit;
        }
        else{
            $error = '<p class="error">Incorrect password</p>';
        }
    }
    else{
        $error = '<P class="errer">Username does not exist</p>';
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
        <?php echo isset($error)? $error:"";?>
        <img src="logo.png" alt="Eden Logo" class="logo" >
        <form action="login.php" method="post">
        <input type="text" class="glass" name="username" placeholder="Username"><br>
        <input type ='password' class="glass" name="password" placeholder="password"><br>
        <button type="submit" name='login' class="glass_btn">login</button>
        <p>Don't have an account? <a href='signup.php'class='other'>SignUp</a></p>
        </form>
    </div>
</body>
</html>