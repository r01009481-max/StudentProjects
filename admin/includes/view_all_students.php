<h3>All Students</h3>

<table class="table table-bordered table-hover">
    <thead>
        <tr>
            <th>ID</th>
            <th>Username</th>
            <th>Email</th>
            <th>Password</th>
            <th>Edit</th>
            <th>Delete</th>
        </tr>
    </thead>
    <tbody>
        <?php

        $query  = "SELECT * FROM students";
        $result = mysqli_query($connection, $query);

        if (!$result) {
            die("QUERY FAILED: " . mysqli_error($connection));
        }

        while ($row = mysqli_fetch_assoc($result)) {

            $id       = $row['student_id'];
            $username = $row['student_username'];
            $email    = $row['student_email'];
            $pass     = $row['student_password'];

            echo "<tr>";
            echo "<td>{$id}</td>";
            echo "<td>{$username}</td>";
            echo "<td>{$email}</td>";
            echo "<td>{$pass}</td>";

            // زر Edit: يفتح صفحة التعديل داخل students.php
            echo "<td><a href='students.php?source=edit_student&student_id={$id}' class='btn btn-primary'>Edit</a></td>";

            // زر Delete: يحذف الطالب
            echo "<td><a href='students.php?delete={$id}' class='btn btn-danger' ";
            echo "onclick=\"return confirm('Are you sure you want to delete this student?');\">Delete</a></td>";

            echo "</tr>";
        }

        ?>
    </tbody>
</table>

<?php
// حذف الطالب
if (isset($_GET['delete'])) {

    $the_id = (int) $_GET['delete'];

    $query = "DELETE FROM students WHERE student_id = {$the_id}";
    $delete_query = mysqli_query($connection, $query);

    if (!$delete_query) {
        die("DELETE FAILED: " . mysqli_error($connection));
    }

    // إعادة تحميل الصفحة بعد الحذف
    header("Location: students.php");
    exit;
}
?>
