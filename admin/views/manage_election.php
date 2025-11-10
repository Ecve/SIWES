<?php 
    require_once 'pageLayout/adminHeader.php';
?>
 <div class="col-sm-9" style="min-height: 80vh;">
        <div class="card mt-5">
            <div class="card-header bg-secondary text-light">
                <h5>Manage Election</h5>
            </div>
            <div class="card-body">
               <table class="table table-striped table-hover">
                <thead>
                    <tr>
                        <th>#</th>
                        <th>position</th>
                        <th>candidate</th>
                        <th>No_of_votes</th>
                    </tr>
                </thead>
                <tbody>
                    <?php
                        require_once '../../voters/controllers/config/db_connect.php';
                        $getvotes = $conn->query("SELECT * FROM candidates c JOIN voters v ON c.user_id = v.voter_id JOIN positions p ON p.position_id = c.position_id");
                        if($getvotes){
                            if($getvotes->num_rows > 0){
                                $counter = 1;
                                while($row = $getvotes->fetch_assoc()){
                                    echo '
                                        <tr>
                                            <td>'.$counter.'</td>
                                            <td>'.$row['position_name'].'</td>
                                            <td>'.$row['first_name'].' '.$row['last_name'].'</td>
                                            <td>'.$row['votes'].'</td>
                                        </tr>
                                    ';
                                    $counter++;
                                }
                            }
                        }
