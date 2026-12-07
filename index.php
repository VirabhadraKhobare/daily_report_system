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

$emp_res    = mysqli_query($con, "SELECT COUNT(*) AS total FROM employees");
$proj_res   = mysqli_query($con, "SELECT COUNT(*) AS total FROM projects");
$report_res = mysqli_query($con, "SELECT COUNT(*) AS total FROM daily_reports");

$emp_count    = $emp_res ? mysqli_fetch_assoc($emp_res)["total"] : 0;
$proj_count   = $proj_res ? mysqli_fetch_assoc($proj_res)["total"] : 0;
$report_count = $report_res ? mysqli_fetch_assoc($report_res)["total"] : 0;

mysqli_close($con);
?>
<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Admin Home - Daily Employee Report System</title>
    <link rel="stylesheet" href="https://www.w3schools.com/w3css/4/w3.css">
</head>
<body class="w3-light-grey">

    <!-- Navbar -->
    <div class="w3-bar w3-indigo w3-padding-small">
        <span class="w3-bar-item"><b>Daily Report System</b></span>
        <a href="index.php" class="w3-bar-item w3-button w3-white w3-text-indigo w3-round-large">Home</a>
        <a href="report.php" class="w3-bar-item w3-button">Daily Report</a>
        <a href="employees.php" class="w3-bar-item w3-button">Employees</a>
        <a href="projects.php" class="w3-bar-item w3-button">Projects</a>
        <span class="w3-bar-item w3-right w3-hide-small">Admin: <b><?php echo htmlspecialchars($_SESSION["user_name"]); ?></b></span>
        <button type="button" onclick="onLogoutClick()" class="w3-bar-item w3-button w3-red w3-round-large w3-right">Logout</button>
    </div>

    <div class="w3-container" style="max-width: 1100px; margin: auto;">

        <!-- Welcome panel -->
        <div class="w3-panel w3-white w3-round-large w3-card-2 w3-padding">
            <h3 class="w3-text-indigo">Welcome, <?php echo htmlspecialchars($_SESSION["user_name"]); ?></h3>
            <p class="w3-text-grey" style="margin-top:0;">Select a module below to manage employees, projects, or daily work reports.</p>
        </div>

        <!-- Stat cards -->
        <div class="w3-row-padding w3-margin-bottom">

            <div class="w3-third w3-margin-bottom">
                <div class="w3-card-2 w3-white w3-round-large w3-center w3-padding">
                    <div class="w3-xxlarge w3-text-indigo"><b><?php echo $emp_count; ?></b></div>
                    <h4 class="w3-text-indigo"><b>Employees</b></h4>
                    <p class="w3-text-grey w3-small">Add new employees and view registered Employee IDs.</p>
                    <a href="employees.php" class="w3-button w3-indigo w3-round-large w3-block">Open Employee Page</a>
                </div>
            </div>

            <div class="w3-third w3-margin-bottom">
                <div class="w3-card-2 w3-white w3-round-large w3-center w3-padding">
                    <div class="w3-xxlarge w3-text-teal"><b><?php echo $proj_count; ?></b></div>
                    <h4 class="w3-text-teal"><b>Projects</b></h4>
                    <p class="w3-text-grey w3-small">Create new projects and view active Project IDs.</p>
                    <a href="projects.php" class="w3-button w3-teal w3-round-large w3-block">Open Project Page</a>
                </div>
            </div>

            <div class="w3-third w3-margin-bottom">
                <div class="w3-card-2 w3-white w3-round-large w3-center w3-padding">
                    <div class="w3-xxlarge w3-text-green"><b><?php echo $report_count; ?></b></div>
                    <h4 class="w3-text-green"><b>Daily Reports</b></h4>
                    <p class="w3-text-grey w3-small">Log daily employee work entries and track progress.</p>
                    <a href="report.php" class="w3-button w3-green w3-round-large w3-block">Open Report Page</a>
                </div>
            </div>

        </div>

        <p class="w3-center w3-text-grey w3-small w3-margin-bottom">Daily Employee Work Report System &copy; <?php echo date("Y"); ?></p>
    </div>

    <script src="js/login.js"></script>

</body>
</html>
