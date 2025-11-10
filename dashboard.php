<?php require 'layout/header.php'?>
    <section style="min-height: 80vh;">
        <div class="container mt-5">
            <div class="row">
                <div class="col-sm-8 offset-2">
                    <div class="card">
                        <div class="card-header bg-success text-light">
                            <h2>Welcome, <?php echo $username; ?></h2>
                        </div>
                        <div class="card-body">
                            <h4>Your Email Address: <?php echo $useremail; ?></h4>
                            
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>
<?php require 'layout/footer.php'?>
        