<?php
// Database connection
require "mysql.php";

// Fetch all items
$sql = "SELECT * FROM new_additions ORDER BY id DESC";
$result = $conn->query($sql);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="explore.css">
    <!-- Latest compiled and minified CSS -->
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

<!-- Latest compiled JavaScript -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
    <title>Document</title>
</head>
<body>
    <header>
    <nav class="navbar navbar-expand-sm w-100">
  <div class="container-fluid">
    <img src="logo.png" alt='logo' class="logo" w-40>
        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#collapsibleNavbar">
        <span class="navbar-toggler-icon"></span>
        </button>
        <div class="collapse navbar-collapse" id="collapsibleNavbar">
        <ul class="navbar-nav ms-auto">
            <li class="nav-item">
            <a class="nav-link" href="index.php">Home</a>
            </li>
            <li class="nav-item">
            <a class="nav-link" href="shop.php">Shop</a>
            </li>
            <li class="nav-item">
            <a class="nav-link" href="about.php">About</a>
            </li>
            <li class="nav-item">
            <a class="nav-link" href="contact.php">Contact</a>
            </li>
        </ul>
        </div>
    </nav>
    </header><br>
  <title>Explore More | Eden</title>

  <div class="upper">
    <h1>All Items in Eden</h1>
  </div>

  <div class="table-container">
    <?php
    if ($result->num_rows > 0) {
      while ($row = $result->fetch_assoc()) {
        echo '
        <div class="table">
          <a href="' . $row["link_url"] . '" target="_blank">
            <img src="' . $row["image_url"] . '" alt="' . $row["item_name"] . '">
          </a>
          <div class="table-text">
            <h2>' . $row["item_name"] . '</h2>
          </div>
        </div>';
      }
    } else {
      echo "<p>No items found in the database.</p>";
    }
    ?>
  </div>

  <div class="footer">
    <p>&copy; 2024 Eden. All rights reserved.</p>
    <a href="index.php">← Back to Home</a>
  </div>
</body>
</html>

<?php
$conn->close();
?>