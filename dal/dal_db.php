<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// $host = "localhost";
// $user = "root";
// $pass = "";
// $db   = "daily_report_db";

$host = "82.25.121.28";
$user = "u196873748_report";
$pass = "SkrmSpL61+";
$db   = "u196873748_reporting";

$con = mysqli_connect($host, $user, $pass, $db);

if (!$con) {
    die("Database connection failed: " . mysqli_connect_error());
}

mysqli_query($con, "set character_set_results='utf8'");
?>