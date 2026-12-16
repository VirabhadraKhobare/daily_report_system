<?php
include("dal_db.php");
include("dal_load_data.php");

if (isset($_POST["logout_user"])) {
    $_SESSION = array();
    session_unset();
    session_destroy();
    echo "1";
    exit;
}

if (isset($_POST["login_user"])) {
    $username = mysqli_real_escape_string($con, trim($_POST["username"]));
    $password = trim($_POST["password"]);

    //echo "SELECT employee_id, employee_name, password, is_active FROM tbl_employee WHERE employee_name = '$username'";
    $employee_authentication_records = get_data(
        "employee_id, employee_name, password, is_active",
        "tbl_employee WHERE employee_name = '$username'"
    );

    if (isset($employee_authentication_records)) {
        $found_inactive = false;

        while ($row = mysqli_fetch_assoc($employee_authentication_records)) {
            if ($password === $row["password"]) {
                if ((int)$row["is_active"] !== 1) {
                    $found_inactive = true;
                    continue;
                }

                $_SESSION["user_id"]   = $row["employee_id"];
                $_SESSION["user_name"] = $row["employee_name"];
                $_SESSION["user_role"] = (strcasecmp(trim($row["employee_name"]), "Virbhadra") === 0) ? "admin" : "user";

                echo $_SESSION["user_role"];
                exit;
            }
        }

        if ($found_inactive) {
            echo "inactive";
            exit;
        }
    }

    echo "invalid";
    exit;
}
?>