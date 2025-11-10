<?php
require "mysql.php";

function checkinput($data){
    $data=trim(htmlspecialchars(stripslashes($data)));
    return $data;
}
if(isset($_POST["submit"])){
$name = checkinput($_POST["name"]);
$email = checkinput($_POST["email"]);
$phone = checkinput($_POST["phone"]);
$phone2 = checkinput($_POST["phone2"]);

$sql = "INSERT INTO contact_info (name, email, phone_number, phone_number2) VALUES ('$name', '$email', '$phone', '$phone2')";
$res = $conn -> query($sql);
if ($res){
    $success_msg = "Contact added successfully";
    header('location: index.php');
    exit;
}
else{
    echo "error: ". $conn->error;
}
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Add Contacts</title>
    <link rel="stylesheet" href='style.css'>
</head>
<body>
    <div class="container">
        <h3 class="telt">New Contact</h3>
        <form action="add.php" method="POST">
            <div class="mb-3">
            <input type="text" name="name" placeholder="Name" required>
            </div>
            <div class="mb-3">
            <input type="email" name="email" placeholder="Email" required>
            </div>
            <div class="mb-3">
            <input type="text" name="phone" placeholder="add Phone" required>
            </div>
            <div class="mb-3">
                <input type="text" name="phone2" placeholder="add phone">
            </div>
            <br><button type="submit" name="submit" class='submit-btn'>submit</button>
        </form>
    </div>  
</body>
</html>