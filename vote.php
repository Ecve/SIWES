<?php require 'layout/header.php'?>
    <section style="min-height: 80vh;">
        <?php
        require_once '../../voters/controllers/config/db_connect.php';
        
        $voter_id = $userid;
        if (isset ($_POST['votes'])){
            $candidateid =(int) $_POST['votes'];

            $position_id = $conn->query("SELECT position_id FROM candidates WHERE id=$candidateid")
            ->fetch_assoc()['position_id'];

             $checkvote = $conn->query("SELECT * FROM votes_cast WHERE voters_id = $voter_id AND position_id = $position_id");
             
             if ($checkvote && $checkvote->num_rows == 0){
                 $sql = "UPDATE candidates SET votes = votes + 1 WHERE id = $candidateid";

                if($conn->query($sql)=== TRUE){
                    $conn->query("INSERT INTO votes_cast(voters_id, position_id, user_id)VALUES($voter_id, $position_id, $candidateid)");
                    echo "<div class='alert alert-success'>vote added!</div>";
                }else{
                    echo "<div class='alert alert-danger'>Error updating votes</div>";
                }
             }else{
                echo "<div class='alert alert-danger'>You have already voted for this position</div>";
             }
            }
        ?>
       <?php
            //get all candidates by their position and display them, cast vote for only one candidate per position
            require_once '../../voters/controllers/config/db_connect.php';
            $getCandiate = $conn->query("SELECT * FROM candidates JOIN positions ON candidates.position_id = positions.position_id JOIN voters ON candidates.user_id = voters.voter_id WHERE candidates.status = 'Approved' GROUP BY candidates.position_id ORDER BY positions.position_id ASC");
            if($getCandiate){
                if($getCandiate->num_rows > 0){
                    while($row = $getCandiate->fetch_assoc()){?>
                        <div class="card m-3">
                            <div class="card-header bg-secondary text-light">
                                <h5 style="display:inline"><?=$row['position_name']?></h5>
                            </div>
                            <div class="card-body">
                                <div class="row">
                                    <?php
                                        $position_id = $row['position_id'];
                                        $votecheck = $conn->query("SELECT user_id FROM votes_cast WHERE voters_id = $voter_id AND position_id = $position_id");
                                        $alreadyvoted = false;
                                        $votecandidate = null;
                                        if ($votecheck && $votecheck->num_rows>0){
                                            $alreadyvoted = true;
                                            $votecandidate = $votecheck->fetch_assoc()['user_id'];
                                        }
                                        $getCandidates = $conn->query("SELECT * FROM candidates JOIN positions ON candidates.position_id = positions.position_id JOIN voters ON candidates.user_id = voters.voter_id WHERE candidates.status = 'Approved' AND candidates.position_id = '$position_id'");
                                        if($getCandidates){
                                            if($getCandidates->num_rows > 0){
                                                while($candidate = $getCandidates->fetch_assoc()){?>
                                                    <div class="col-sm-3 text-center">
                                                        <form method='post' action='vote.php'>
                                                        <img src="./uploads/<?=$candidate['candidate_image']?>" alt="" width="100" height="100" class="rounded-circle"><br>
                                                        <span><?=$candidate['first_name'].' '.$candidate['last_name']?></span><br>
                                                        <?php if($alreadyvoted):?>
                                                            <?php if ($candidate['id']== $votecandidate):?>
                                                        <button name='votes' type='submit' class="btn btn-primary btn-sm mt-2 voteBtn" value="<?=$candidate['id']?>" data-bs-toggle="modal" data-bs-target="#voteModal" disabled>Voted</button>
                                                        <?php endif;?>
                                                        <?php else:?>
                                                            <button name='votes' type='submit' class="btn btn-primary btn-sm mt-2 voteBtn" value="<?=$candidate['id']?>" data-bs-toggle="modal" data-bs-target="#voteModal">Vote</button>
                                                            <?php endif;?>
                                                </form>
                                                    </div>
                                      <?php  }
                                            }else{
                                                echo '<div class="alert alert-warning">No candidate found for this position</div>';
                                            }
                                        }else{
                                            echo '<div class="alert alert-danger">Error fetching candidates: '.$conn->error.'</div>';
                                        }
                                    ?>
                                </div>
                            </div>
                        </div>
               <?php }
                }else{
                    echo '<div class="alert alert-warning m-3">No positions found</div>';
                }
            }else{
                echo '<div class="alert alert-danger m-3">Error fetching positions: '.$conn->error.'</div>';
            }
       ?>
    </section>
<?php require 'layout/footer.php'?>
        