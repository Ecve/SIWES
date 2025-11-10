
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
                <h5 style="display:inline">Manage Candidates</h5>
            </div>
            <div class="card-body">
               <table class="table table-striped table-sm">
                <thead>
                    <tr>
                        <th>#</th>
                        <th>Photo</th>
                        <th>Candidate Name</th>
                        <th>Position</th>
                        <th>Status</th>
                        <th>Action</th>
                    </tr>
                </thead>
                <tbody>
                    <?php
                        require_once '../../voters/controllers/config/db_connect.php';
                        $getCandidates = $conn->query("SELECT * FROM candidates JOIN positions ON candidates.position_id = positions.position_id JOIN voters ON candidates.user_id = voters.voter_id");
                        if($getCandidates){
                            if($getCandidates->num_rows > 0){
                                $counter = 1;
                                while($row = $getCandidates->fetch_assoc()){?>
                                    <tr>
                                        <td><?=$counter?></td>
                                        <td><img src="../../voters/public/uploads/<?=$row['candidate_image']?>" alt="" width="50" height="50" class="rounded-circle"></td>
                                        <td><?=$row['first_name'].' '.$row['last_name']?></td>
                                        <td><?=$row['position_name']?></td>
                                        <td><?=($row['status']== "Pending"? '<span class="badge bg-info">'.$row['status'].'</span>':($row['status']== "Approved"? '<span class="badge bg-success">'.$row['status'].'</span>' : '<span class="badge bg-danger">'.$row['status'].'</span>'))?></td>
                                        <td style="text-align: center;">
                                            <?php
                                                if($row['status'] == 'Pending'){?>
                                                    <button class="btn btn-success btn-sm w-28" data-bs-toggle="modal" data-bs-target="#approveModal-<?=$row['id']?>">Approve</button>
                                                    <button class="btn btn-danger btn-sm w-25" data-bs-toggle="modal" data-bs-target="#rejectModal-<?=$row['id']?>">Reject</button>
                                            <?php }
                                                elseif($row['status'] == 'Approved'){
                                                    echo '<button class="btn btn-success btn-sm w-75 disabled">Approved</button>';
                                                }else{
                                                    echo '<button class="btn btn-danger btn-sm w-75 disabled">Rejected</button>';
                                                }
                                            ?>
                                            
                                        </td>
                                    </tr>

                                        <!-- Approve Modal -->
                                        <div class="modal fade" id="approveModal-<?=$row['id']?>" data-bs-backdrop="static" data-bs-keyboard="false" tabindex="-1" aria-labelledby="approveLabel-<?=$row['id']?>" aria-hidden="true">
                                            <div class="modal-dialog">
                                                <div class="modal-content">
                                                    <div class="modal-header bg-secondary text-light">
                                                        <h1 class="modal-title fs-5" id="approveLabel-<?=$row['id']?>">Approve Candidate</h1>
                                                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                                                    </div>
                                                    <div class="modal-body">
                                                        <h5>Do you want to approve the candidacy of 
                                                            <span class="text-success"><?=$row['first_name'].' '.$row['last_name']?></span> 
                                                            as <span class="text-danger"><?=$row['position_name']?></span>?
                                                        </h5>
                                                        <hr>
                                                        <center>
                                                            <a href="../controllers/crud.php?action=candidateStatus&step=approve&candidateID=<?=$row['id']?>">
                                                                <button class="btn btn-success w-25">Yes, Approve</button>
                                                            </a>
                                                            <button type="button" class="btn btn-secondary w-25" data-bs-dismiss="modal">Close</button>
                                                        </center>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>

                                        <!-- Reject Modal -->
                                        <div class="modal fade" id="rejectModal-<?=$row['id']?>" data-bs-backdrop="static" data-bs-keyboard="false" tabindex="-1" aria-labelledby="rejectLabel-<?=$row['id']?>" aria-hidden="true">
                                            <div class="modal-dialog">
                                                <div class="modal-content">
                                                    <div class="modal-header bg-secondary text-light">
                                                        <h1 class="modal-title fs-5" id="rejectLabel-<?=$row['id']?>">Reject Candidate</h1>
                                                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                                                    </div>
                                                    <div class="modal-body">
                                                        <h5>Do you want to reject the candidacy of 
                                                            <span class="text-success"><?=$row['first_name'].' '.$row['last_name']?></span> 
                                                            as <span class="text-danger"><?=$row['position_name']?></span>?
                                                        </h5>
                                                        <hr>
                                                        <center>
                                                            <a href="../controllers/crud.php?action=candidateStatus&step=reject&candidateID=<?=$row['id']?>">
                                                                <button class="btn btn-danger w-25">Yes, Reject</button>
                                                            </a>
                                                            <button type="button" class="btn btn-secondary w-25" data-bs-dismiss="modal">Close</button>
                                                        </center>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                            <?php        $counter++;
                                }
                            }
                            else{
                                echo '
                                    <tr>
                                        <td colspan="5" class="text-center">No candidates found.</td>
                                    </tr>
                                ';
                            }
                        }
                        else{
                            echo '
                                <tr>
                                    <td colspan="5" class="text-center">Error fetching candidates.</td>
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

