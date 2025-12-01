<?php

// جلب بيانات الطالب
if (isset($_GET['student_id'])) {

    $student_id = (int) $_GET['student_id'];

    $query  = "SELECT * FROM students WHERE student_id = {$student_id}";
    $result = mysqli_query($connection, $query);

    if (!$result) {
        die("QUERY FAILED: " . mysqli_error($connection));
    }

    $row = mysqli_fetch_assoc($result);

    if ($row) {
        $student_username = $row['student_username'];
        $student_email    = $row['student_email'];
        $student_password = $row['student_password'];
    } else {
        echo "<div class='alert alert-danger'>Student not found.</div>";
    }
}

// تحديث بيانات الطالب
if (isset($_POST['update_student'])) {

    $new_username = $_POST['student_username'];
    $new_email    = $_POST['student_email'];
    $new_password = $_POST['student_password'];

    $query  = "UPDATE students SET 
                student_username = '{$new_username}',
                student_email    = '{$new_email}',
                student_password = '{$new_password}'
               WHERE student_id = {$student_id}";

    $update_query = mysqli_query($connection, $query);

    if (!$update_query) {
        die("UPDATE FAILED: " . mysqli_error($connection));
    }

    echo "<div class='alert alert-success'>Student Updated Successfully.</div>";
    echo "<a href='students.php' class='btn btn-primary'>Back to Students</a><br><br>";
}

?>

<h2>Edit Student</h2>

<form action="" method="post">

    <div class="form-group">
        <label>Username</label>
        <input type="text" name="student_username" class="form-control"
               value="<?php echo $student_username; ?>" required>
    </div>

    <div class="form-group">
        <label>Email</label>
        <input type="email" name="student_email" class="form-control"
               value="<?php echo $student_email; ?>" required>
    </div>

    <div class="form-group">
        <label>Password</label>
        <input type="text" name="student_password" class="form-control"
               value="<?php echo $student_password; ?>" required>
    </div>

    <button type="submit" name="update_student" class="btn btn-success">
        Update Student
    </button>

</form>
