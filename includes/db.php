<?php
$host = 'localhost'; //
$user = 'root';    //  
$pass = ''; //
$db   = 'proj_db';   

$connection = mysqli_connect($host, $user, $pass, $db);

if (!$connection) {
    die("DATABASE CONNECTION FAILED: " . mysqli_connect_error());
}

// NOTE: Change $host ,$user, $pass, when moving to hosting server 
// الي بترفع على السيرفر تغير values حقت الهوست و اليوزر و الباس 

?>