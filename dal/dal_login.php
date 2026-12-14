<?php
include("dal_db.php");
include("dal_load_data.php");

$con = mysqli_connect($host, $user, $pass, $db);

if (isset($_POST["logout_user"])) {
    $_SESSION = array();
    session_unset();
    session_destroy();
    mysqli_close($con);
    echo "1";
    exit;
}

if (isset($_POST["login_user"])) {
    $username = mysqli_real_escape_string($con, trim($_POST["username"]));
    $password = trim($_POST["password"]);

    //echo "SELECT employee_id, employee_name, password, is_active FROM tbl_employee WHERE (employee_id = '$username' OR employee_name = '$username') LIMIT 1";
    $records = get_data(
        "employee_id, employee_name, password, is_active",
        "tbl_employee WHERE (employee_id = '$username' OR employee_name = '$username') LIMIT 1"
    );

    if (isset($records)) {
        $row = mysqli_fetch_assoc($records);

        if ((int)$row["is_active"] !== 1) {
            mysqli_close($con);
            echo "inactive";
            exit;
        }

        if ($password === $row["password"] || password_verify($password, $row["password"])) {
            $_SESSION["user_id"]   = $row["employee_id"];
            $_SESSION["user_name"] = $row["employee_name"];
            $_SESSION["user_role"] = (strtolower(trim($row["employee_id"])) === "admin") ? "admin" : "user";

            mysqli_close($con);
            echo $_SESSION["user_role"];
            exit;
        }
    }

    mysqli_close($con);
    echo "invalid";
    exit;
}
?>