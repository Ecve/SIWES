
<?php require_once 'pageLayout/adminHeader.php'?>;
    <div class="col-sm-9" style="min-height: 80vh;">
        <div class="card mt-5">
            <div class="card-header bg-secondary text-light">
                <h5>Manage Voters</h5>
            </div>
            <div class="card-body">
               <table class="table table-striped table-hover">
                <thead>
                    <tr>
                        <th>#</th>
                        <th>Full Name</th>
                        <th>Email Address</th>
                        <th>Phone Number</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    <?php
                        require_once '../../voters/controllers/config/db_connect.php';
                        $getVoters = $conn->query("SELECT * FROM voters");
                        if($getVoters){
                            if($getVoters->num_rows > 0){
                                $counter = 1;
                                while($row = $getVoters->fetch_assoc()){
                                    echo '
                                        <tr>
                                            <td>'.$counter.'</td>
                                            <td>'.$row['first_name'].' '.$row['last_name'].'</td>
                                            <td>'.$row['email_address'].'</td>
                                            <td>'.$row['phone_number'].'</td>
                                            <td>
                                                <a href="../controllers/manage_voters.php?action=delete&id='.$row['voter_id'].'" class="btn btn-danger btn-sm" onclick="return confirm(\'Are you sure you want to delete this voter?\')">Delete</a>
                                            </td>
                                        </tr>
                                    ';
                                    $counter++;
                                }
                            }
                            else{
                                echo '
                                    <tr>
                                        <td colspan="5" class="text-center">No voters found.</td>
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
<?php require_once 'pageLayout/adminFooter.php'?>;