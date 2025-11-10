<?php
session_start();
require_once "mysql.php";
$inpass="";
if (isset($_GET['success'])) {
  $inpass = "<p class='others'>Account created successfully! Please login.</p>";
}
if ($_SERVER["REQUEST_METHOD"]=="POST"){
if(isset($_POST["login"])){
    $input_username = $_POST['username'];
    $input_password = $_POST['password'];
    $input_password = trim($input_password);

    
    $sql= "SELECT * FROM studes_info WHERE username = '$input_username'";
    $result = $conn -> query($sql);
    if ($result -> num_rows > 0){ 
        $row = $result -> fetch_assoc();
        if (password_verify($input_password, $row["password"])){
            $_SESSION['username'] = $input_username ;
            header("location: index.php");
            exit;
        } else{
            $inpass = '<p style="color:red;">Incorrect password</p>';
        }
    } else{
        $inpass = '<p style="color:red;">No user found</p>';
    }
    }
}

?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="loginsign.css">
    <title>Document</title>
</head>
<body>
    <h1>Welcome!</h1>

        <div class="form-box login" >
            <?php echo isset($inpass)? $inpass:'';?>
            <h3>LOG IN</h3>
                <form action="login.php" method="POST">
                    <input class="input-1" type="text" name="username" placeholder="👤username" required>
                    <input class="input-1" type="password" name="password" placeholder="🔒Password" required><br>
                    <h6><a href=".php" class="other">Forgot Password?</a></h6><br>
                    <button class="login_btn" name="login" type="submit">Log In</button>
                </form>
                <br>
                <h6>Don't have an account?<a href="signup.php" class="other">Sign Up</a></h6>
        </div>

</body>
</html>