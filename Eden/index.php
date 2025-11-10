<?php
require "mysql.php";

$sql = "SELECT item_name, image_url, link_url FROM new_additions ORDER BY id DESC LIMIT 3";
$result = $conn->query($sql);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="index2.css">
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
            <a class="nav-link" href="explore.php">Shop</a>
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
    <div class="upper"><h1>New Additions</h1></div>
    <div class="table-container">
    <?php
    if ($result->num_rows > 0) {
    while ($row = $result->fetch_assoc()) {
      echo '
      <div class="table">
        <a href="' . $row["link_url"] . '" target="_blank">
          <img src="' . $row["image_url"] . '" alt="' . $row["item_name"] . '" class="table-image">
        </a>
        <div class="table-text">
          <h2>' . $row["item_name"] . '</h2>
        </div>
      </div>';
    }
  } else {
    echo "<p>No new additions found.</p>";
  }
  ?>
</div>

<div class="footer">
  <a href="explore.php"><button class="explore-button">Explore More</button></a>
  <p>&copy; 2024 Eden. All rights reserved.</p>
  <div class="social-icons">
            <a href="#"><img src="facebook-icon.png" alt="Facebook"></a>
            <a href="#"><img src="twitter-icon.png" alt="Twitter"></a>
            <a href="#"><img src="instagram-icon.png" alt="Instagram"></a>
        </div>
</div>

<?php
$conn->close();
?>
</body>
</html>