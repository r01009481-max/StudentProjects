<h3>All Projects</h3>

<table class="table table-bordered table-hover">
    <thead>
        <tr>
            <th>ID</th>
            <th>Student ID</th>
            <th>Title</th>
            <th>File Path</th>
            <th>Description</th>
            <th>Upload Date</th>
            <th>Feedback</th>
            <th>Delete</th>
        </tr>
    </thead>
    <tbody>
        <?php

        // جلب كل المشاريع من جدول projects
        $query  = "SELECT * FROM projects";
        $result = mysqli_query($connection, $query);

        if (!$result) {
            die("QUERY FAILED: " . mysqli_error($connection));
        }

        while ($row = mysqli_fetch_assoc($result)) {

            $proj_id      = $row['proj_id'];
            $student_id   = $row['student_id'];
            $title        = $row['title'];
            $file_path    = $row['file_path'];
            $description  = $row['description'];
            $upload_date  = $row['upload_date'];

            echo "<tr>";
            echo "<td>{$proj_id}</td>";
            echo "<td>{$student_id}</td>";
            echo "<td>{$title}</td>";
            echo "<td><a href='{$file_path}' target='_blank'>{$file_path}</a></td>";
            echo "<td>{$description}</td>";
            echo "<td>{$upload_date}</td>";

            echo "<td><a href='feedback.php?project_id={$proj_id}' class='btn btn-info'>Feedback</a></td>";

            echo "<td><a href='projects.php?delete={$proj_id}' class='btn btn-danger' ";
            echo "onclick=\"return confirm('Are you sure you want to delete this project?');\">Delete</a></td>";

            echo "</tr>";
        }

        ?>
    </tbody>
</table>

<?php
// حذف المشروع مع الفيدباك
if (isset($_GET['delete'])) {

    $the_id = (int) $_GET['delete'];

    $del_fb = "DELETE FROM feedback WHERE project_id = {$the_id}";
    mysqli_query($connection, $del_fb);

    $query = "DELETE FROM projects WHERE proj_id = {$the_id}";
    $delete_query = mysqli_query($connection, $query);

    if (!$delete_query) {
        die("DELETE FAILED: " . mysqli_error($connection));
    }

    header("Location: projects.php");
    exit;
}
?>
