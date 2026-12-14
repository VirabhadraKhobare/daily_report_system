<?php
include("dal/dal_db.php");
if (!isset($_SESSION["user_id"])) {
    header("Location: login.php");
    exit;
}
if (!isset($_SESSION["user_role"]) || $_SESSION["user_role"] !== "admin") {
    header("Location: report.php");
    exit;
}
mysqli_close($con);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <?php include 'header.php'; ?>
</head>
<body class="w3-light-grey">
    <?php include 'menu.php'; ?>

    <div class="w3-container w3-margin-top" style="max-width: 1000px; margin: 20px auto;">
        <h3 class="w3-center">Admin Dashboard</h3>

        <div class="w3-row-padding w3-margin-top">
            <div class="w3-third w3-margin-bottom">
                <div class="w3-card-4 w3-white w3-padding-large w3-center">
                    <h4><b>Employees</b></h4>
                    <p>Create and manage Employee IDs &amp; logins.</p>
                    <a href="employees.php" class="w3-button w3-indigo w3-block">Open Employees</a>
                </div>
            </div>

            <div class="w3-third w3-margin-bottom">
                <div class="w3-card-4 w3-white w3-padding-large w3-center">
                    <h4><b>Projects</b></h4>
                    <p>Create and manage Project IDs.</p>
                    <a href="projects.php" class="w3-button w3-teal w3-block">Open Projects</a>
                </div>
            </div>

            <div class="w3-third w3-margin-bottom">
                <div class="w3-card-4 w3-white w3-padding-large w3-center">
                    <h4><b>Daily Work Report</b></h4>
                    <p>Add, edit, and view daily work entries.</p>
                    <a href="report.php" class="w3-button w3-green w3-block">Open Reports</a>
                </div>
            </div>
        </div>
    </div>
</body>
</html>