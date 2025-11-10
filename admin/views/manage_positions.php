
<?php 
    require_once 'pageLayout/adminHeader.php';
?>
    <div class="col-sm-9" style="min-height: 80vh;">
        <center>
            <?php
                if (isset($_SESSION['msg'])):
                    echo '<div class="alert alert-' . $_SESSION['msg_type'] . ' alert-dismissible w-75">
                            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                            ' . $_SESSION['msg'] . '
                        </div>';
                    unset($_SESSION['msg']);
                endif;
            ?>
        </center>
        <div class="card mt-5">
            <div class="card-header bg-secondary text-light">
                <h5 style="display:inline">Manage Positions</h5>
                <!-- Button trigger modal -->
                <button type="button" class="btn btn-danger float-end" data-bs-toggle="modal" data-bs-target="#staticBackdrop">
                    Add Position
                </button>
            </div>
            <div class="card-body">
               <table class="table table-striped table-sm">
                    <thead>
                        <tr>
                            <th>#</th>
                            <th>Position Name</th>
                            <th>Action</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php
                            require_once '../../voters/controllers/config/db_connect.php';
                            $getPositions = $conn->query("SELECT * FROM positions");
                            if($getPositions){
                                if($getPositions->num_rows > 0){
                                    $counter = 1;
                                    while($row = $getPositions->fetch_assoc()){
                                        echo '
                                            <tr>
                                                <td>'.$counter.'</td>
                                                <td>'.$row['position_name'].'</td>
                                                <td>
                                                    <button class="btn btn-success btn-sm">Update</button>
                                                    <a href="../controllers/manage_positions.php?action=delete&id='.$row['position_id'].'" class="btn btn-danger btn-sm" onclick="return confirm(\'Are you sure you want to delete this voter?\')">Delete</a>
                                                </td>
                                            </tr>
                                        ';
                                        $counter++;
                                    }
                                }
                                else{
                                    echo '
                                        <tr>
                                            <td colspan="5" class="text-center">No positions found.</td>
                                        </tr>
                                    ';
                                }
                            }
                            else{
                                echo '
                                    <tr>
                                        <td colspan="5" class="text-center">Error fetching voters.</td>
                                    </tr>
                                ';
                            }
                        ?>
                    </tbody>
               </table>
            </div>
        </div>
    </div>
    <!-- Modal -->
    <div class="modal fade" id="staticBackdrop" data-bs-backdrop="static" data-bs-keyboard="false" tabindex="-1" aria-labelledby="staticBackdropLabel" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">
        <div class="modal-header bg-secondary text-light">
            <h1 class="modal-title fs-5" id="staticBackdropLabel">Add Position</h1>
            <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
        </div>
        <div class="modal-body">
           <form action="../controllers/crud.php?action=createPost" method="POST">
            <div class="form-group">
                <label for="">Position Name/Post</label>
                <input type="text" class="form-control" name="position" required>
            </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                <button type="submit" class="btn btn-primary">Save</button>
            </div>
         </form>
        </div>
    </div>
    </div>
<?php require_once 'pageLayout/adminFooter.php'?>;