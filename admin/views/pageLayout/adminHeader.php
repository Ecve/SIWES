<?php
    require_once '../controllers/session/session.php';
?>
    <!DOCTYPE html>
    <html lang="en">
    <head>
        <meta charset="UTF-8">
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <title>Admin Panel</title>
        <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-sRIl4kxILFvY47J16cr9ZwB07vP4J8+LH7qKQnuqkuIAvNWLzeN8tE5YBujZqJLB" crossorigin="anonymous">
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js" integrity="sha384-FKyoEForCGlyvwx9Hj09JcYn3nv7wiPVlz7YYwJrWVcXK/BmnVDxM+D2scQbITxI" crossorigin="anonymous"></script>
    <style>
        a{
            text-decoration: none;
        }
        li{
            padding: 10px 0;
            background-color: #111211ff;
            margin-bottom: 10px;
            border-radius: 5px;
            padding-left: 10px;
        }
    </style>
    </head>
    <body>
        <nav class="navbar navbar-expand-lg bg-body-tertiary">
            <div class="container-fluid">
                <a class="navbar-brand" href="#">Admin Panel</a>
                <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNavAltMarkup" aria-controls="navbarNavAltMarkup" aria-expanded="false" aria-label="Toggle navigation">
                <span class="navbar-toggler-icon"></span>
                </button>
                <div class="collapse navbar-collapse" id="navbarNavAltMarkup">

                </div>
            </div>
        </nav>
        <div class="row">
            <div class="col-sm-2" style="min-height: 80vh;">
                <aside class="bg-secondary text-light p-3" style="min-height: 80vh;">
                    <ul style="list-style-type: none; padding-left: 0;">
                        <li><a href="home.php" class="text-light">Dashboard</a></li>
                        <li><a href="manage_voters.php" class="text-light">Manage Voters</a></li>
                        <li><a href="manage_candidates.php" class="text-light">Manage Candidates</a></li>
                        <li><a href="manage_positions.php" class="text-light">Manage Positions</a></li>
                        <li><a href="manage_admins.php" class="text-light">Manage Admins</a></li>
                        <li><a href="manage_election.php" class="text-light">Manage Election</a></li>
                        <li class="bg-danger"><a href="../controllers/verify.php?action=logout" class="text-light">Logout</a></li>
                </aside>
            </div>