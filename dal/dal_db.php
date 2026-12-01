<?php
$host = "localhost";
$user = "root";
$pass = "";
$db   = "daily_report_db";

$con = mysqli_connect($host, $user, $pass, $db);

if (!$con) {
    die("Database connection failed: " . mysqli_connect_error());
}

mysqli_query($con, "set character_set_results='utf8'");
?>