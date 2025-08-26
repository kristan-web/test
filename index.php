<?php 
include('includes/header.php');
?>

<div class="container mt-5">
    <div class="card">
        <div class="card-header">Students
            <a href="add_students.php" class="btn btn-success float-end">ADD</a>
        </div>
        <div class="card-body p-4 text-center">
            <table class="table">
                <thead>
                    <tr>
                    <th scope="col">ID</th>
                    <th scope="col">Name</th>
                    <th scope="col">Email</th>
                    <th scope="col">Course</th>
                    </tr>
                </thead>
                <tbody>
                    <?php 
                        $insert_sql="SELECT * FROM tbl_users;";
                        $result=$con->query($insert_sql);
                    foreach($result as $student){
                    
                        if($result->num_rows>0){
                            ?>
                            <tr>
                                <th scope="row"><?= $student['id'] ?></th>
                                <td><?= $student['name'] ?></td>
                                <td><?= $student['email'] ?></td>
                                <td><?= $student['course'] ?></td>
                            </tr>
                            
                        <?php }
                        else{
                            echo 'No results found.';
                        }
                    }?>    
                </tbody>
            </table>
        </div>
    </div>
</div>

<?php include('includes/footer.php')?>