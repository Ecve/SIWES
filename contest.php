<?php 
    require 'layout/header.php';
    require '../controllers/config/db_connect.php';
?>
    <section style="min-height: 80vh;">
        <center>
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
        <?php
        //check if user has submitted application
            $checkMe = $conn->query("SELECT * FROM candidates JOIN positions ON candidates.position_id = positions.position_id WHERE user_id = '$userid'");
            if($checkMe){
                if($checkMe->num_rows > 0){
                $row = $checkMe->fetch_assoc()?>
                    <div class="card col-sm-4 offset-4 mt-5">
                        <div class="card-header">
                            <h5 style="display:inline">Submission Status</h5>
                            <?php
                                if($row['status'] === 'Approved'){
                                    echo '<span class="badge bg-success float-end">'.$row['status'].'</span>';
                                }
                                elseif($row['status'] === 'Rejected'){
                                    echo '<span class="badge bg-danger float-end">'.$row['status'].'</span>';
                                }
                                else{
                                    echo '<span class="badge bg-warning float-end">'.$row['status'].'</span>';
                                }
                            ?>
                            
                        </div>
                        <div class="card-body">
                            <h5 class="text-center">You Have Already Submitted Your Application</h5>
                            <hr>
                            <center><h3 class=" bg-info">Aspired Position: <?=$row['position_name']?></h3></center>
                            <hr>
                            <?php if($row['status'] === 'Pending'):?>
                            <p class="text-center">Please wait for the admin to review your application</p>
                            <?php endif?>
                        </div>
                    </div>
            <?php }
                else{?>
                    <div class="col-sm-4 offset-4">
                        <form action="../controllers/appcrud.php?action=savePost" method="POST" class="mt-5" enctype="multipart/form-data">
                            <input type="hidden" name="user_id" value="<?=$userid?>">
                            <div class="form-group">
                                <label for="">Select Position</label>
                                <select name="position_id" id="position_id" class="form-control" required>
                                    <option value="">Choose Position</option>
                                    <?php
                                        require_once '../../voters/controllers/config/db_connect.php';
                                        $get = $conn->query("SELECT * FROM positions ORDER BY position_id ASC");
                                        if($get){
                                            if($get->num_rows > 0){
                                                while($row = $get->fetch_assoc()){
                                                echo '<option value="'.$row['position_id'].'">'.$row['position_name'].'</option>';
                                                }
                                            }
                                        }
                                    ?>
                                </select>
                            </div>
                            <div class="form-group mt-5">
                                <label for="">Uplaod Your Photo</label>
                                <input type="file" name="candidate_photo" class="form-control" required>
                            </div>
                            <hr>
                            <center><button class="btn btn-success w-75 mt-5">Send Your Form</button></center>
                        </form>
                    </div>
        <?php   }
            }
        ?>
    </section>
<?php require 'layout/footer.php'?>
        