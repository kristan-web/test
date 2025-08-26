<?php 
include('includes/header.php');
?>

<div class="container mt-5">
    <div class="card">
        <div class="card-header">Adding Students
            <a href="index.php" class="btn btn-danger float-end">BACK</a>
        </div>
        <div class="card-body p-4 text-center">
            <form action="" method="POST">
                <div class="row">
                    <div class="col">
                        <label for="" class="form-label">Student Name: </label>
                        <input type="text"class="form-control" name="name">
                        <label for="" class="form-label">Contact No.: </label>
                        <input type="text"class="form-control" name="contact">
                    </div>
                    <div class="col">
                        <label for="" class="form-label">Email: </label>
                        <input type="email"class="form-control" name="email">
                        <label for="" class="form-label">Course: </label>
                        <input type="text"class="form-control" name="course">
                    </div>
                </div>  
                <button type="submit" class="btn btn-success btn-lg mt-5" name="submit_student">Submit</button>
            </form> 
        </div>
    </div>
</div>

<?php include('includes/footer.php')?>