<?php
session_start();
session_unset();
session_destroy();
header('Location: login.php'); // هنا كذلك يتغير حسب الباث ^_^🔴🔴🔴
exit;
