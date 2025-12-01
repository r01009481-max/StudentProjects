<?php include "includes/header.php"; ?>

<div id="wrapper">

    <?php include "includes/navigation.php"; ?>

    <div id="page-wrapper">
        <div class="container-fluid">

            <div class="row">
                <div class="col-lg-12">

                    <h1 class="page-header">
                        Students
                        <small>Manage Students</small>
                    </h1>

                    <!-- زر إضافة طالب -->
                    <a href="students.php?source=add_student" class="btn btn-success" style="margin-bottom:15px;">
                        Add Student
                    </a>

                    <?php
                    if (isset($_GET['source'])) {
                        $source = $_GET['source'];
                    } else {
                        $source = '';
                    }

                    switch ($source) {

                        case 'add_student':
                            include "includes/add_students.php";   
                            break;

                        case 'edit_student':
                            include "includes/edit_students.php";  
                            break;

                        default:
                            include "includes/view_all_students.php";
                            break;
                    }
                    ?>

                </div>
            </div>

        </div>
    </div>

</div>

<?php include "includes/footer.php"; ?>
