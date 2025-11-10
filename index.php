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
        <div class="col-sm-10 offset-1">
            <div class="card">
                <div class="card-header bg-success text-light">
                    <h2>Register Here</h2>
                </div>
                <div class="card-body">
                    <form method="POST" action="../controllers/auth.php?action=register">
                        <div class="form-group mb-3">
                            <label for="">First Name</label>
                            <input type="text" class="form-control" name="first_name" id="first_name" required>
                        </div>
                        <div class="form-group mb-3">
                            <label for="">Last Name</label>
                            <input type="text" class="form-control" name="last_name" id="last_name" required>
                        </div>
                        <div class="form-group mb-3">
                            <label for="">Phone Number</label>
                            <input type="number" class="form-control" name="phone_number" id="phone_number" required>
                        </div>
                        <div class="form-group mb-3">
                            <label for="">Gender</label>
                            <select name="gender" id="gender" class="form-control" required>
                                <option value=""></option>
                                <option value="Male">Male</option>
                                <option value="Female">Female</option>
                            </select>
                        </div>
                        <div class="form-group mb-3">
                            <label for="">Email Address</label>
                            <input type="email" class="form-control" name="email_address" id="email_address" required>
                        </div>
                        <div class="form-group mb-3">
                            <label for="">Date of birth</label>
                            <input type="date" class="form-control" name="state_of_origin" id="state_of_origin" required>
                        </div>
                        <div class="form-group mb-3">
                            <label for="">State of origin</label>
                            <input type="text" name="state_of_origin" class="form-control"required>
                        </div>
                        <div class="form-group mb-3">
                             <label for="">Uplaod Your Photo</label>
                                <input type="file" name="user_photo" class="form-control" required>
                        </div>
                        <div class="form-group mb-3">
                            <label for="">Password</label>
                            <input type="password" class="form-control" name="user_password" id="user_password" required>
                        </div>
                        <div class="form-group">
                            <button class="btn btn-success w-100">Submit Profile</button>
                        </div>
                    </form>
                </div>
                <div class="card-footer">
                    <span class="float-end">Do you have an account? <a href="login.php">Login Here</a></span> 
                </div>
            </div>
        </div>
    </div>
</body>
</html>