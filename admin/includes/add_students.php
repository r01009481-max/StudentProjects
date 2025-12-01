<?php

if (isset($_POST['create_student'])) {

    $username = $_POST['student_username'];
    $email    = $_POST['student_email'];
    $password = $_POST['student_password'];

    $query = "INSERT INTO students (student_username, student_email, student_password) 
              VALUES ('{$username}', '{$email}', '{$password}')";

    $run = mysqli_query($connection, $query);

    if (!$run) {
        die("QUERY FAILED: " . mysqli_error($connection));
    }

    echo "<div class='alert alert-success'>Student Added Successfully</div>";
    echo "<a href='students.php' class='btn btn-primary'>Back to Students</a>";
}

?>

<h2>Add New Student</h2>

<form action="" method="post">

    <div class="form-group">
        <label>Username</label>
        <input type="text" name="student_username" class="form-control" required>
    </div>

    <div class="form-group">
        <label>Email</label>
        <input type="email" name="student_email" class="form-control" required>
    </div>

    <div class="form-group">
        <label>Password</label>
        <input type="text" name="student_password" class="form-control" required>
    </div>

    <button type="submit" name="create_student" class="btn btn-success">Add Student</button>
</form>
