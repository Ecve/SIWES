<?php 
    require_once '../controllers/session/mysession.php';
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>eVoting System</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-sRIl4kxILFvY47J16cr9ZwB07vP4J8+LH7qKQnuqkuIAvNWLzeN8tE5YBujZqJLB" crossorigin="anonymous">
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js" integrity="sha384-FKyoEForCGlyvwx9Hj09JcYn3nv7wiPVlz7YYwJrWVcXK/BmnVDxM+D2scQbITxI" crossorigin="anonymous"></script>
</head>
<body>
    <div class="container-fluid">
        <nav class="navbar navbar-expand-lg mt-2 bg-success">
            <div class="container-fluid">
                <h1 class="navbar-brand text-light">e-Voting</h1>
                <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarSupportedContent" aria-controls="navbarSupportedContent" aria-expanded="false" aria-label="Toggle navigation">
                    <span class="navbar-toggler-icon"></span>
                </button>
                <div class="collapse navbar-collapse" id="navbarSupportedContent">
                    <ul class="navbar-nav me-auto mb-2 mb-lg-0">
                        <li class="nav-item">
                            <a class="nav-link active text-light" aria-current="page" href="dashboard.php" style="font-weight:bolder">Dashboard</a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link text-light" href="contest.php" style="font-weight:bolder">Contest</a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link text-light" href="vote.php" style="font-weight:bolder">Vote</a>
                        </li>
                    </ul>
                    <span><a href="../controllers/auth.php?action=logout" class="btn btn-danger">Logout</a></span>
                </div>
            </div>
        </nav>