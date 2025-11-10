<?php
require "mysql.php";
$sql = "SELECT id, name, email, phone_number, phone_number2 FROM contact_info ORDER BY name ASC";
$res = mysqli_query($conn, $sql);

?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Contact list</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <header>
        <div class="edit1">
        <a href="add.php"><button class="edit-btn"><h1 style="margin: 0;">+</h1></button></a>
        </div>
        <br>
</header>
<h2>All Contacts</h2>
<?php
        if (mysqli_num_rows($res) > 0){
            while($row = mysqli_fetch_assoc($res)){
                echo "<p><a href='view.php?id=" .$row['id'] . "' class='name'>". htmlspecialchars($row['name'])."</a></p><hr>";
            }
        }
        else{
            echo "<p>No Contact Found.</p>";
        }
        mysqli_close($conn);
        ?>
</body>
</html>