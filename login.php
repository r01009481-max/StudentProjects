<?php include "includes/db.php"; // هنا بعد تنتبه للباث🔴 ?>
<?php session_start(); ?>

<?php
if (isset($_POST['login'])) {

    $username = mysqli_real_escape_string($connection, $_POST['username']);
    $password = mysqli_real_escape_string($connection, $_POST['password']);

    // 🔴 المتغير هذا عشان نعرف هل اليوزر موجود ولا لا
    $found = false;

    // -----------------------------
    // 1) Check Admin
    // -----------------------------
    $query_admin = "SELECT * FROM admins WHERE username = '{$username}'";
    $admin_result = mysqli_query($connection, $query_admin);

    if ($admin_row = mysqli_fetch_array($admin_result)) {

        $found = true; // لقينا يوزر في جدول الأدمن

        if ($password === $admin_row['password']) {   // (plain)
            $_SESSION['username']  = $admin_row['username'];
            $_SESSION['role']      = "admin";
            $_SESSION['admin_id']  = $admin_row['id'];
            //🔴
            header("Location: admin/index.php"); // الي تجمع الشغل تنتبه للباث هنا تحط صفحة شغل رقم 3 🔴🔴🔴
            exit();
        } else {
            // 🔴 كلمة السر غلط للأدمن
            $error = "Wrong password.";
        }
    }

    // -----------------------------
    // 2) Check Student
    // -----------------------------
    $query_student = "SELECT * FROM students WHERE student_username = '{$username}'";
    $student_result = mysqli_query($connection, $query_student);

    if ($student_row = mysqli_fetch_array($student_result)) {

        $found = true; // لقينا يوزر في جدول الطلاب

        if ($password === $student_row['student_password']) {
            $_SESSION['username']    = $student_row['student_username'];
            $_SESSION['role']        = "student";
            $_SESSION['student_id']  = $student_row['student_id'];
            //🔴
            header("Location: student/dashboard.php"); // الي تجمع الشغل تنتبه للباث هنا تحط صفحة شغل رقم 4 🔴🔴🔴
            exit();
        } else {
            // 🔴 كلمة السر غلط للطالب
            $error = "Wrong password.";
        }
        
    }

    // -----------------------------
    // If nothing matches
    // -----------------------------
    if (!$found) {
        // 🔴 اليوزر اصلاً غير موجود
        $error = "User not found.";
    }

}
?>


<!--HTML-->
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Students Projects Portal - Login</title>
<!--CSS Internal-->
    <style>
        *{
            box-sizing: border-box;
            margin: 0;
            padding: 0;
        }

        body{
            font-family: Arial, sans-serif;
            background-color: #f4f4f4;
        }

        /* -------- NAVBAR -------- */
.navbar-top {
    background-color: #222;   
    border-bottom: 1px solid #080808;
    color: #9d9d9d;
    padding: 0 40px;
    height: 50px;
    display: flex;
    align-items: center;
    justify-content: space-between;
}

.navbar-top .brand {
    font-size: 18px;
    font-weight: bold;
    color: #9d9d9d;
    text-decoration: none;
}

.navbar-top .brand:hover {
    color: #fff;
}

.navbar-top .nav-links {
    display: flex;
    gap: 20px;
}

.navbar-top .nav-links a {
    color: #9d9d9d;
    text-decoration: none;
    font-size: 14px;
    padding: 15px 0;
}

.navbar-top .nav-links a:hover {
    color: #fff;
}


        /* -------- MAIN LAYOUT -------- */
        .container{
            max-width: 1100px;
            margin: 30px auto;
            display: flex;
            gap: 25px;
        }

        .main-content{
            flex: 2;
            background-color: #fff;
            padding: 25px;
            border-radius: 5px;
            box-shadow: 0 0 5px rgba(0,0,0,0.06);
        }

        .main-content h1{
            font-size: 26px;
            margin-bottom: 10px;
        }

        .main-content .meta{
            color: #777;
            font-size: 13px;
            margin-bottom: 20px;
        }

        .main-content img{
            max-width: 100%;
            border-radius: 4px;
        }

        /* -------- SIDEBAR -------- */
        .sidebar{
            flex: 1;
            display: flex;
            flex-direction: column;
            gap: 20px;
        }

        .card{
            background-color: #fff;
            padding: 20px;
            border-radius: 5px;
            box-shadow: 0 0 5px rgba(0,0,0,0.06);
        }

        .card h3{
            margin-bottom: 15px;
            font-size: 18px;
        }

        /* -------- LOGIN FORM -------- */
        .login-card label{
            display: block;
            font-size: 13px;
            margin-bottom: 5px;
        }

        .login-card input[type="text"],
        .login-card input[type="password"]{
            width: 100%;
            padding: 8px 10px;
            margin-bottom: 12px;
            border: 1px solid #ccc;
            border-radius: 3px;
            font-size: 14px;
        }

        .login-card button{
            width: 100%;
            padding: 8px;
            background-color: #007bff;
            color: #fff;
            border: none;
            border-radius: 3px;
            cursor: pointer;
            font-size: 14px;
        }

        .login-card button:hover{
            background-color: #005fc7;
        }

        .error{
            color: red;
            font-size: 13px;
            margin-bottom: 10px;
            text-align: center;
        }

        /* -------- RESPONSIVE -------- */
        @media (max-width: 900px){
            .container{
                flex-direction: column;
                padding: 0 15px;
            }
        }
    </style>
</head>
<body>

    <!-- NAVBAR -->
    <div class="navbar">
        <div class="navbar-top">
    <a href="#" class="brand">Projects Portal</a>
    <div class="nav-links">
        <a href="#">Home</a>
        <a href="login.php">Login</a>
    </div>
</div>


    <!-- MAIN CONTENT -->
    <div class="container">

        <!-- LEFT SIDE  -->
        <div class="main-content">
            <h1>Welcome to the Projects Upload Portal</h1>
            <p class="meta">A simple platform for students to upload their projects and view feedback.</p>

            <!-- هنا صورة ^_^ -->
            <img src="fastupload.jpg" alt="Projects portal">
        </div>

        <!-- RIGHT SIDE (LOGIN) -->
        <div class="sidebar">
            <div class="card login-card">
                <h3>Login</h3>

                <?php
                // هذا يعتمد على متغير $error اللي عندك فوق في كود الـPHP
                if (!empty($error)) {
                    echo "<p class='error'>$error</p>";
                }
                ?>

                <form method="POST" action="">
                    <label>Username</label>
                    <input type="text" name="username" placeholder="Enter Username" required>

                    <label>Password</label>
                    <input type="password" name="password" placeholder="Enter Password" required>

                    <button type="submit" name="login">Login</button>
                </form>
            </div>

            <!-- كارد بس عشان اوضح واضافة اقدر احذفها -->
            <div class="card">
                <h3>Notice</h3>
                <p style="font-size: 13px; color:#555;">
                    Use your student account or admin account to log in and manage projects.
                </p>
            </div>
        </div>
    </div>

</body>
</html>

