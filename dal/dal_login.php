<?php
include("dal_db.php");
$con = mysqli_connect($host, $user, $pass, $db);

if (!$con) {
    die("Connection failed: " . mysqli_connect_error());
}

header("Content-Type: application/json");

$action = isset($_POST["action"]) ? trim($_POST["action"]) : "login";

// --- LOGOUT PROCESS ---
if ($action === "logout") {
    $_SESSION = array();
    session_unset();
    session_destroy();

    mysqli_close($con);
    echo json_encode(array(
        "status"  => "success",
        "message" => "Logged out successfully."
    ));
    exit;
}

// --- LOGIN PROCESS ---
$username = isset($_POST["username"]) ? trim($_POST["username"]) : "";
$password = isset($_POST["password"]) ? trim($_POST["password"]) : "";

if ($username == "" || $password == "") {
    echo json_encode(array("status" => "error", "message" => "Please enter Username and Password."));
    exit;
}

$user_sql = mysqli_real_escape_string($con, $username);

// Check employee credentials in tbl_employee
$sql = "SELECT employee_id, employee_name, password, is_active 
        FROM tbl_employee 
        WHERE (employee_id = '$user_sql' OR employee_name = '$user_sql') 
        LIMIT 1";

$res = mysqli_query($con, $sql);

if ($res && mysqli_num_rows($res) == 1) {
    $row = mysqli_fetch_assoc($res);

    if ((int)$row["is_active"] !== 1) {
        mysqli_close($con);
        echo json_encode(array("status" => "error", "message" => "Your account is inactive. Contact Admin."));
        exit;
    }

    $db_pass = $row["password"];

    if ($password === $db_pass || password_verify($password, $db_pass)) {
        $_SESSION["user_id"]   = $row["employee_id"];
        $_SESSION["user_name"] = $row["employee_name"];
        $_SESSION["user_role"] = (strtolower(trim($row["employee_id"])) === "admin") ? "admin" : "user";

        $redirect_page = ($_SESSION["user_role"] === "admin") ? "index.php" : "report.php";

        mysqli_close($con);
        echo json_encode(array(
            "status"   => "success",
            "redirect" => $redirect_page,
            "message"  => "Login successful! Welcome, " . $row["employee_name"]
        ));
        exit;
    } else {
        mysqli_close($con);
        echo json_encode(array("status" => "error", "message" => "Invalid password."));
        exit;
    }
}

mysqli_close($con);
echo json_encode(array("status" => "error", "message" => "Invalid username or employee not found."));
exit;
?>