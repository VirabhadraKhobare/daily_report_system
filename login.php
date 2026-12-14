<?php
include("dal/dal_db.php");

if (isset($_SESSION["user_id"])) {
    if (isset($_SESSION["user_role"]) && $_SESSION["user_role"] === "admin") {
        header("Location: index.php");
    } else {
        header("Location: report.php");
    }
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
    <div id="imgLoading" class="w3-overlay w3-text-aqua w3-container" style="display:none;">
        <i id="gif" class="fa fa-spinner w3-spin w3-display-middle" style="font-size:64px"></i>
    </div>

    <div class="w3-container w3-blue w3-padding">
        <h2>Daily Employee Work Report System</h2>
    </div>

    <div class="w3-container w3-margin-top" style="max-width: 450px; margin: auto;">
        <div id="loginForm" class="w3-card-4 w3-white w3-padding-large w3-round" onsubmit="return false;">
            <h3 class="w3-text-blue">Employee Login</h3>

            <label for="username"><b>Employee ID / Username</b></label>
            <input class="w3-input w3-border w3-margin-bottom" type="text" id="username" name="username" autocomplete="username">

            <label for="password"><b>Password</b></label>
            <input class="w3-input w3-border w3-margin-bottom" type="password" id="password" name="password" autocomplete="current-password">

            <button type="button" class="w3-button w3-blue w3-block" onclick="onLoginClick()">
                <i class="fa fa-sign-in fa-fw"></i> Login
            </button>
        </div>
    </div>
</body>
</html>