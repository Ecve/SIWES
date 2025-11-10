<?php session_start() ?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>E-Voting System</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-sRIl4kxILFvY47J16cr9ZwB07vP4J8+LH7qKQnuqkuIAvNWLzeN8tE5YBujZqJLB" crossorigin="anonymous">
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js" integrity="sha384-FKyoEForCGlyvwx9Hj09JcYn3nv7wiPVlz7YYwJrWVcXK/BmnVDxM+D2scQbITxI" crossorigin="anonymous"></script>
</head>
<body>
    <div class="container">
        <center>
            <h1 class="text-danger mt-5 mb-5">eVoting System</h1>
            <?php
                if (isset($_SESSION['msg'])):
                    echo '<div class="alert alert-' . $_SESSION['msg_type'] . ' alert-dismissible w-25">
                            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                            ' . $_SESSION['msg'] . '
                        </div>';
                    unset($_SESSION['msg']);
                endif;
            ?>
        </center>
        <div class="col-sm-7 offset-3">
            <div class="card">
                <div class="card-header bg-success text-light">
                    <h2>Login Here</h2>
                </div>
                <div class="card-body">
                    <form method="POST" action="../controllers/auth.php?action=login">
                        <div class="input-group mb-3">
                            <span class="input-group-text">Email</span>
                            <input type="email" class="form-control" name="email_address" id="email_Address" required>
                        </div>
                        <div class="input-group mb-3">
                            <span class="input-group-text">Password</span>
                            <input type="password" class="form-control" name="user_password" id="user_password" required>
                        </div>
                        <div class="form-group">
                            <button class="btn btn-success w-100">Login</button>
                        </div>
                    </form>
                </div>
                <div class="card-footer">
                    <span class="float-end">You do not have an account? <a href="index.php">Register Here</a></span> 
                </div>
            </div>
        </div>
    </div>
</body>
</html>