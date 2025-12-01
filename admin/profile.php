<?php include "includes/header.php"; ?>

<div id="wrapper">

    <?php include "includes/navigation.php"; ?>

    <div id="page-wrapper">
        <div class="container-fluid">

            <div class="row">
                <div class="col-lg-12">
                    <h1 class="page-header">
                        Profile
                        <small>Admin Information</small>
                    </h1>

                    <?php
                    // نجيب أي أدمن واحد من جدول admins (اللي استخدمناه في الفيدباك)
                    $query = "SELECT * FROM admins LIMIT 1";
                    $result = mysqli_query($connection, $query);
                    $admin = mysqli_fetch_assoc($result);
                    ?>

                    <?php if ($admin): ?>
                        <table class="table table-bordered">
                            <tr>
                                <th>ID</th>
                                <td><?php echo $admin['id']; ?></td>
                            </tr>
                            <tr>
                                <th>Name</th>
                                <td><?php echo htmlspecialchars($admin['name']); ?></td>
                            </tr>
                            <tr>
                                <th>Username</th>
                                <td><?php echo htmlspecialchars($admin['username']); ?></td>
                            </tr>
                        </table>
                    <?php else: ?>
                        <div class="alert alert-info">
                            No admin information found.
                        </div>
                    <?php endif; ?>

                </div>
            </div>

        </div>
    </div>

</div>

<?php include "includes/footer.php"; ?>
