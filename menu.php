<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

if (!isset($_SESSION["user_id"])) {
    header("Location: login.php");
    exit;
}

$is_admin     = (isset($_SESSION["user_role"]) && $_SESSION["user_role"] === "admin");
$current_page = basename($_SERVER["PHP_SELF"]);
?>
<div class="w3-bar w3-blue w3-padding">
    <?php if ($is_admin) { ?>
        <a href="index.php" class="w3-bar-item w3-button <?php echo ($current_page == 'index.php') ? 'w3-white w3-round' : ''; ?>"><b>Home</b></a>
        <a href="report.php" class="w3-bar-item w3-button <?php echo ($current_page == 'report.php') ? 'w3-white w3-round' : ''; ?>">Daily Report</a>
        <a href="employees.php" class="w3-bar-item w3-button <?php echo ($current_page == 'employees.php') ? 'w3-white w3-round' : ''; ?>">Employees</a>
        <a href="projects.php" class="w3-bar-item w3-button <?php echo ($current_page == 'projects.php') ? 'w3-white w3-round' : ''; ?>">Projects</a>
    <?php } else { ?>
        <a href="report.php" class="w3-bar-item w3-button w3-white w3-round"><b>Daily Report</b></a>
    <?php } ?>

    <button type="button" onclick="onLogoutClick()" class="w3-bar-item w3-button w3-red w3-round w3-right">
        <i class="fa fa-sign-out fa-fw"></i> Logout
    </button>
    <span class="w3-bar-item w3-right">
        <b><?php echo htmlspecialchars($_SESSION["user_name"]); ?></b>
    </span>
</div>