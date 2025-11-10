<?php
require "mysql.php";
?>
<!DOCTYPE html>
<html lang='en'>
<head>
    <meta charset='UTF-8'>
    <meta name='viewport' content='width=device-width, initial-scale=1.0'>
    <title>View Contact</title>
    <link rel='stylesheet' href='style.css'>
</head>
<body>
<?php
if (isset($_GET['id'])) {
    $id = intval($_GET['id']);
    $sql = "SELECT * FROM contact_info WHERE id = $id";
    $result = mysqli_query($conn, $sql);

    if ($row = mysqli_fetch_assoc($result)) {
        echo "<h2>" . htmlspecialchars($row['name']) . "</h2>";
        echo "<p>Email: " . htmlspecialchars($row['email']) . "</p>";
        echo "<p>Phone: " . htmlspecialchars($row['phone_number']) . "</p>";
         echo "<p>Phone: " . htmlspecialchars($row['phone_number2']) . "</p>";
    } else {
        echo "<p>Contact not found.</p>";
    }
} else {
    echo "<p>No contact selected.</p>";
}

mysqli_close($conn);
?>