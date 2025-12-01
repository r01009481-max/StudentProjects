<?php include "../includes/db.php"; ?>

<?php
// =====================================================
// إحضار الإحصائيات من قاعدة البيانات
// =====================================================

// 1) عدد الطلاب
$query = "SELECT COUNT(*) AS total FROM students";
$select_all_students = mysqli_query($connection, $query);
$row = mysqli_fetch_assoc($select_all_students);
$students_count = (int)$row['total'];

// 2) عدد المشاريع
$query = "SELECT COUNT(*) AS total FROM projects";
$select_all_projects = mysqli_query($connection, $query);
$row = mysqli_fetch_assoc($select_all_projects);
$projects_count = (int)$row['total'];

// 3) عدد الفيدباك
$query = "SELECT COUNT(*) AS total FROM feedback";
$select_all_feedback = mysqli_query($connection, $query);
$row = mysqli_fetch_assoc($select_all_feedback);
$feedback_count = (int)$row['total'];

?>
<!DOCTYPE html>
<html lang="en">

<head>

    <meta charset="utf-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="description" content="">
    <meta name="author" content="">

    <title>Projects Admin Dashboard</title>

    <link href="css/bootstrap.min.css" rel="stylesheet">
    <link href="css/sb-admin.css" rel="stylesheet">
    <link href="font-awesome/css/font-awesome.min.css" rel="stylesheet" type="text/css">

    <script type="text/javascript" src="https://www.gstatic.com/charts/loader.js"></script>

</head>

<body>

<div id="wrapper">

    <nav class="navbar navbar-inverse navbar-fixed-top" role="navigation">

        <div class="navbar-header">
            <button type="button" class="navbar-toggle" data-toggle="collapse" data-target=".navbar-ex1-collapse">
                <span class="sr-only">Toggle navigation</span>
                <span class="icon-bar"></span>
                <span class="icon-bar"></span>
                <span class="icon-bar"></span>
            </button>
            <a class="navbar-brand" href="index.php">Admin Dashboard</a>
        </div>

        <!-- باقي التمبلت كما هو -->
        <ul class="nav navbar-right top-nav">
            <li class="dropdown">
                <a href="#" class="dropdown-toggle" data-toggle="dropdown"><i class="fa fa-envelope"></i> <b class="caret"></b></a>
                <!-- محتوى الرسائل كما هو -->
            </li>

            <li class="dropdown">
                <a href="#" class="dropdown-toggle" data-toggle="dropdown"><i class="fa fa-bell"></i> <b class="caret"></b></a>
                <!-- محتوى التنبيهات كما هو -->
            </li>

            <li class="dropdown">
                <a href="#" class="dropdown-toggle" data-toggle="dropdown">
                    <i class="fa fa-user"></i> Admin <b class="caret"></b>
                </a>
                <!-- قائمة المستخدم كما هي -->
            </li>
        </ul>

        <div class="collapse navbar-collapse navbar-ex1-collapse">
            <ul class="nav navbar-nav side-nav">
                <li class="active"><a href="index.php"><i class="fa fa-fw fa-dashboard"></i> Dashboard</a></li>
                <li><a href="students.php"><i class="fa fa-fw fa-users"></i> Students</a></li>
                <li><a href="projects.php"><i class="fa fa-fw fa-file"></i> Projects</a></li>
                <li><a href="feedback.php"><i class="fa fa-fw fa-comment"></i> Feedback</a></li>
            </ul>
        </div>

    </nav>

    <div id="page-wrapper">
        <div class="container-fluid">

            <div class="row">
                <div class="col-lg-12">
                    <h1 class="page-header">
                        Dashboard <small>Overview</small>
                    </h1>
                </div>
            </div>

            <div class="row">

                <!-- الطلاب -->
                <div class="col-lg-4 col-md-6">
                    <div class="panel panel-primary">
                        <div class="panel-heading">
                            <div class="row">
                                <div class="col-xs-3">
                                    <i class="fa fa-users fa-5x"></i>
                                </div>
                                <div class="col-xs-9 text-right">
                                    <div class="huge"><?php echo $students_count; ?></div>
                                    <div>Students</div>
                                </div>
                            </div>
                        </div>
                        <a href="students.php">
                            <div class="panel-footer">
                                <span class="pull-left">View Students</span>
                                <span class="pull-right"><i class="fa fa-arrow-circle-right"></i></span>
                                <div class="clearfix"></div>
                            </div>
                        </a>
                    </div>
                </div>

                <!-- المشاريع -->
                <div class="col-lg-4 col-md-6">
                    <div class="panel panel-green">
                        <div class="panel-heading">
                            <div class="row">
                                <div class="col-xs-3">
                                    <i class="fa fa-file-text fa-5x"></i>
                                </div>
                                <div class="col-xs-9 text-right">
                                    <div class="huge"><?php echo $projects_count; ?></div>
                                    <div>Projects</div>
                                </div>
                            </div>
                        </div>
                        <a href="projects.php">
                            <div class="panel-footer">
                                <span class="pull-left">View Projects</span>
                                <span class="pull-right"><i class="fa fa-arrow-circle-right"></i></span>
                                <div class="clearfix"></div>
                            </div>
                        </a>
                    </div>
                </div>

                <!-- الفيدباك -->
                <div class="col-lg-4 col-md-6">
                    <div class="panel panel-red">
                        <div class="panel-heading">
                            <div class="row">
                                <div class="col-xs-3">
                                    <i class="fa fa-comments fa-5x"></i>
                                </div>
                                <div class="col-xs-9 text-right">
                                    <div class="huge"><?php echo $feedback_count; ?></div>
                                    <div>Feedback</div>
                                </div>
                            </div>
                        </div>
                        <a href="feedback.php">
                            <div class="panel-footer">
                                <span class="pull-left">View Feedback</span>
                                <span class="pull-right"><i class="fa fa-arrow-circle-right"></i></span>
                                <div class="clearfix"></div>
                            </div>
                        </a>
                    </div>
                </div>

            </div>

            <!-- رسم بياني -->
            <?php
                $element_text  = ['Students', 'Projects', 'Feedback'];
                $element_count = [$students_count, $projects_count, $feedback_count];
            ?>

            <div class="row">
                <div class="col-lg-12">

                    <script type="text/javascript">
                        google.charts.load('current', {'packages':['bar']});
                        google.charts.setOnLoadCallback(drawChart);

                        function drawChart() {

                            var data = google.visualization.arrayToDataTable([
                                ['Data', 'Count'],
                                <?php
                                for ($i = 0; $i < 3; $i++) {
                                    echo "['{$element_text[$i]}', {$element_count[$i]}],";
                                }
                                ?>
                            ]);

                            var options = {
                                chart: {title: '', subtitle: ''},
                            };

                            var chart = new google.charts.Bar(document.getElementById('columnchart_material'));
                            chart.draw(data, google.charts.Bar.convertOptions(options));
                        }
                    </script>

                    <div id="columnchart_material" style="width: 100%; height: 500px;"></div>

                </div>
            </div>

        </div>
    </div>

</div>

<script src="js/jquery.js"></script>
<script src="js/bootstrap.min.js"></script>

</body>
</html>


