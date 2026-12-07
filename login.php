<?php
if (isset($_SESSION["user_id"])) {
    if (isset($_SESSION["user_role"]) && $_SESSION["user_role"] === "admin") {
        header("Location: index.php");
    } else {
        header("Location: report.php");
    }
    exit;
}
?>
<!DOCTYPE html>
<html>

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Login - Daily Employee Report</title>
    <link rel="stylesheet" href="https://www.w3schools.com/w3css/4/w3.css">
</head>

<body class="w3-light-grey">

    <div class="w3-container" style="max-width: 420px; margin: 8% auto;">

        <div class="w3-card-4 w3-white w3-round-xlarge">
            <div class="w3-container w3-indigo w3-center w3-round-xlarge" style="border-radius: 8px 8px 0 0; padding: 24px;">
                <h4 style="margin:0 0 8px 0;"><b>Daily Work Report System</b></h4>
            </div>

            <div class="w3-container w3-padding-24">
                <form onsubmit="return false;">
                    <label class="w3-text-grey"><b>Employee ID / Username</b></label>
                    <input type="text" id="username" name="username" autocomplete="username"
                        class="w3-input w3-border w3-round-large w3-margin-bottom" placeholder="Enter Employee ID or Name">

                    <label class="w3-text-grey"><b>Password</b></label>
                    <input type="password" id="password" name="password" autocomplete="current-password"
                        class="w3-input w3-border w3-round-large w3-margin-bottom" placeholder="Enter Password">

                    <button type="button" id="loginBtn" onclick="onLoginClick()"
                        class="w3-button w3-indigo w3-round-large w3-block w3-margin-top">Login</button>
                </form>
            </div>
        </div>

        <p class="w3-center w3-text-grey w3-small w3-margin-top">Daily Employee Work Report System</p>
    </div>

    <script src="js/login.js?v=2"></script>
</body>

</html>