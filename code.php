<?php
$con = new mysqli('localhost', 'root','','school_database');
?>

<?php

function checkDuplicates($con,$name, $email){
    $insert_query = "SELECT * FROM tbl_students WHERE name='$name' OR email='$email'";
    $result = $con->query($insert_query);

    if($result->num_rows > 0){
        echo"Name or email has already been used";
        return true;
    }
    return false;
}

if(isset($_POST["submit_student"])){ 
    $name = $_POST["name"];
    $email = $_POST["email"];
    $contact = $_POST["contact"];
    $course = $_POST["course"];

    if(checkDuplicates($con,$name, $email)){}
    else{
        if(empty($name)||empty($email)||empty($contact)||empty($course)){
            echo "All fields is required";
        }
        else{
            $query = "INSERT INTO tbl_students (name,email,contact,course) VALUES ('$name','$email','$contact','$course')";
            $result = $con->query($query);
            if($result){
                echo "Student information has been submited successfully";
            }
        }
    }

    
}

function showStudents($con){
    $con->query("SELECT * FROM tbl_students;");
}









?>
