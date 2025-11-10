<?php
require 'mysql.php';
if($_SERVER['REQUEST_METHOD'] == 'POST'){
    if (isset($_POST['signup'])){
        function checkinput($data){
            $data = trim(stripslashes(htmlspecialchars($data)));
            return $data;
        }
        $surname = checkinput($_POST['surname']);
        $first_name = checkinput($_POST['first_name']);
        $usernam = checkinput($_POST['username']);
        $email = checkinput($_POST['email']);
        $matric = checkinput($_POST['matric']);
        $password = checkinput($_POST['password']);
        $pass = checkinput($_POST['pass']);
        if ($password !== $pass){
            $passmsg = "*Passwords do not match";
        } else{
            if ($surname == "" || empty($surname) || $first_name == "" || empty($first_name)|| $usernam == "" ||empty($usernam) ||$email == "" || empty($email) || $matric == "" || empty($matric)|| $password == "" || empty($password)|| $pass == ""){
                    $msg = "*All fields are required";
                } else{
                    if (!filter_var($email, FILTER_VALIDATE_EMAIL)){
                    $emsg = "*Invalid email format";
                    } else{
                        $password = password_hash($password, PASSWORD_DEFAULT);
                        $sql = "INSERT INTO students_info (surname, firstname, username, email, matric_no, password) VALUES ('$surname', '$first_name', '$usernam', '$email', '$matric', '$password')";
                        if ($conn->query($sql) === TRUE){
                            header("location: login.php? success=1");
                        }  else{
                            echo "Error: " . $sql . "<br>" . $conn->error;
                        }
                    }
                }
            }
        }
    }
$conn->close();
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
    
        <div class="form-box signup">
            <h3>SIGN UP</h3>
            <h2><?php echo isset($succmsg)? $succmsg : ''?></h2>
                <form action="signup.php" method="POST">
                    <input class="input-1" type="text" name="surname" placeholder="surname"  value="<?php if(isset($_POST['surname'])){echo $surname;}?>">
                    <input class="input-1" type="text" name="first_name" placeholder="First name"  value="<?php if(isset($_POST['first_name'])){ echo $first_name;}?>"><br>
                    <input class="input-1" type="text" name="username" placeholder="Username"  value="<?php if(isset($_POST['username'])){echo $usernam;}?>"><br>
                    <input class="input-1" type="email" name="email" placeholder="email"  value="<?php if(isset($_POST['email'])){ echo $email;}?>"><br>
                    <div class="other1"><h6><?php echo isset($emsg) ? $emsg : ''; ?></h6></div>
                    <input class="input-1" type="text" name="matric" placeholder="Matric Number"  value="<?php if(isset($_POST['matric'])){ echo $matric;}?>"><br>
                    <input class="input-1" type="password" name="password" placeholder="password" ><br>
                    <input class="input-1" type="password" name="pass" placeholder="Confirm password" ><br>
                    <div class="other1"><h6><?php echo isset($passmsg) ? $passmsg : ''; ?></h6></div>
                    <div class="other1"><h6><?php echo isset($msg) ? $msg : ''; ?></h6></div>
                    <button class="login_btn" name="signup" type="submit">Sign Up</button>
                </form>
                
                <br>
                <h6>Have an account?<a href="login.php" class="other" >Login</a></h6>
        </div>
    
</body>
</html>