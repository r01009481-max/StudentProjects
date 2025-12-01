<?php include "../includes/db.php"; ?>

<?php
// =====================================================
// MODE A: صفحة مشروع معيّن: admin/feedback.php?project_id=XXXX
// MODE B: صفحة كل الفيدباك: admin/feedback.php
// =====================================================

// دالة تجيب لنا id لأي أدمن موجود، أو تنشئ أدمن افتراضي لو ما فيه أحد
function get_instructor_id($connection) {
    // نحاول نجيب أول أدمن
    $query = "SELECT id FROM admins ORDER BY id ASC LIMIT 1";
    $result = mysqli_query($connection, $query);

    if ($row = mysqli_fetch_assoc($result)) {
        return (int)$row['id'];
    }

    // لو ما فيه أدمن، ننشئ واحد افتراضي
    $create_query = "
        INSERT INTO admins (name, username, password)
        VALUES ('Default Admin', 'admin', 1234)
    ";
    mysqli_query($connection, $create_query);

    return mysqli_insert_id($connection);
}

// لو داخلين على مشروع معيّن
$project_id = isset($_GET['project_id']) ? (int)$_GET['project_id'] : 0;
$feedback_saved = false;
$error_message = "";
$project = null;
$feedback_row = null;

// لو فيه project_id نجيب بيانات المشروع
if ($project_id > 0) {
    $project_q = "SELECT * FROM projects WHERE proj_id = {$project_id} LIMIT 1";
    $project_res = mysqli_query($connection, $project_q);
    $project = mysqli_fetch_assoc($project_res);

    // نجيب الفيدباك الحالي (لو موجود)
    $feedback_q = "SELECT * FROM feedback WHERE project_id = {$project_id} LIMIT 1";
    $feedback_res = mysqli_query($connection, $feedback_q);
    $feedback_row = mysqli_fetch_assoc($feedback_res);
}

// حفظ / تعديل الفيدباك لمشروع معيّن
if ($project_id > 0 && isset($_POST['save_feedback'])) {

    $message = mysqli_real_escape_string($connection, $_POST['feedback_message']);
    $instructor_id = get_instructor_id($connection);   // هنا نضمن أن الـ id موجود في admins

    if ($feedback_row) {
        // تعديل الفيدباك الموجود
        $fb_id = (int)$feedback_row['id'];
        $query = "
            UPDATE feedback
            SET message = '{$message}', instructor_id = {$instructor_id}
            WHERE id = {$fb_id}
        ";
    } else {
        // إضافة فيدباك جديد
        $query = "
            INSERT INTO feedback (project_id, instructor_id, message)
            VALUES ({$project_id}, {$instructor_id}, '{$message}')
        ";
    }

    $result = mysqli_query($connection, $query);

    if (!$result) {
        $error_message = "INSERT/UPDATE FAILED (FEEDBACK): " . mysqli_error($connection);
    } else {
        $feedback_saved = true;

        // نعيد تحميل الفيدباك بعد الحفظ
        $feedback_q = "SELECT * FROM feedback WHERE project_id = {$project_id} LIMIT 1";
        $feedback_res = mysqli_query($connection, $feedback_q);
        $feedback_row = mysqli_fetch_assoc($feedback_res);
    }
}

?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <title>Feedback Management</title>
    <link href="css/bootstrap.min.css" rel="stylesheet">
    <link href="css/sb-admin.css" rel="stylesheet">
    <link href="font-awesome/css/font-awesome.min.css" rel="stylesheet" type="text/css">
</head>
<body>

<div id="wrapper">

    <!-- نفس النافجيشن الأساسية -->
    <?php include "includes/navigation.php"; ?>

    <div id="page-wrapper">
        <div class="container-fluid">

            <?php if ($project_id > 0 && $project): ?>

                <!-- ====== حالة مشروع معيّن ====== -->
                <div class="row">
                    <div class="col-lg-12">
                        <h1 class="page-header">
                            Feedback
                            <small>Manage Project Feedback</small>
                        </h1>

                        <?php if ($feedback_saved): ?>
                            <div class="alert alert-success">
                                Feedback saved successfully.
                            </div>
                        <?php endif; ?>

                        <?php if ($error_message !== ""): ?>
                            <div class="alert alert-danger">
                                <?php echo $error_message; ?>
                            </div>
                        <?php endif; ?>

                        <h3>Project: <?php echo htmlspecialchars($project['title']); ?></h3>

                        <p><strong>Student ID:</strong> <?php echo $project['student_id']; ?></p>
                        <p><strong>Upload Date:</strong> <?php echo $project['upload_date']; ?></p>
                        <p><strong>File:</strong> <?php echo htmlspecialchars($project['file_path']); ?></p>

                        <form action="" method="post">
                            <div class="form-group">
                                <label for="feedback_message">Feedback Message</label>
                                <textarea name="feedback_message" id="feedback_message" class="form-control" rows="6"><?php
                                    echo $feedback_row ? htmlspecialchars($feedback_row['message']) : '';
                                ?></textarea>
                            </div>
                            <button type="submit" name="save_feedback" class="btn btn-success">Save Feedback</button>
                            <a href="projects.php" class="btn btn-default">Back to Projects</a>
                        </form>

                    </div>
                </div>

            <?php else: ?>

                <!-- ====== قائمة كل الفيدباك ====== -->
                <div class="row">
                    <div class="col-lg-12">
                        <h1 class="page-header">
                            Feedback
                            <small>Projects Feedback Management</small>
                        </h1>

                        <?php
                        // نجيب كل سجلات الفيدباك مع بيانات المشروع
                        $fb_list_q = "
                            SELECT f.id, f.message, f.project_id,
                                   p.title, p.student_id, p.upload_date, p.file_path
                            FROM feedback f
                            JOIN projects p ON f.project_id = p.proj_id
                            ORDER BY f.id DESC
                        ";
                        $fb_list_res = mysqli_query($connection, $fb_list_q);
                        ?>

                        <?php if (mysqli_num_rows($fb_list_res) == 0): ?>

                            <div class="alert alert-info">
                                No feedback has been added yet.
                            </div>

                        <?php else: ?>

                            <table class="table table-bordered table-hover">
                                <thead>
                                    <tr>
                                        <th>ID</th>
                                        <th>Project</th>
                                        <th>Student ID</th>
                                        <th>Upload Date</th>
                                        <th>File</th>
                                        <th>Feedback Message</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php while($row = mysqli_fetch_assoc($fb_list_res)): ?>
                                        <tr>
                                            <td><?php echo $row['id']; ?></td>
                                            <td><?php echo htmlspecialchars($row['title']); ?></td>
                                            <td><?php echo $row['student_id']; ?></td>
                                            <td><?php echo $row['upload_date']; ?></td>
                                            <td><?php echo htmlspecialchars($row['file_path']); ?></td>
                                            <td><?php echo htmlspecialchars($row['message']); ?></td>
                                        </tr>
                                    <?php endwhile; ?>
                                </tbody>
                            </table>

                        <?php endif; ?>

                    </div>
                </div>

            <?php endif; ?>

        </div>
    </div>

</div>

<script src="js/jquery.js"></script>
<script src="js/bootstrap.min.js"></script>
</body>
</html>
