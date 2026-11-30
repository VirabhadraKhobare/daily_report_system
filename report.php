<?php
include("dal/dal_report.php");

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    header("Content-Type: application/json");

    $emp_id = "";
    if (isset($_POST["employee_id"])) {
        $emp_id = trim($_POST["employee_id"]);
    }

    $emp_name = "";
    if (isset($_POST["employee_name"])) {
        $emp_name = trim($_POST["employee_name"]);
    }

    $project_name = "";
    if (isset($_POST["project_name"])) {
        $project_name = trim($_POST["project_name"]);
    }

    $activity_name = "";
    if (isset($_POST["activity_name"])) {
        $activity_name = trim($_POST["activity_name"]);
    }

    $particular = "";
    if (isset($_POST["particular"])) {
        $particular = trim($_POST["particular"]);
    }

    $work_percent = 0;
    if (isset($_POST["work_percent"])) {
        $work_percent = $_POST["work_percent"];
    }

    $date_from = "";
    if (isset($_POST["date_from"])) {
        $date_from = trim($_POST["date_from"]);
    }

    $date_to = "";
    if (isset($_POST["date_to"])) {
        $date_to = trim($_POST["date_to"]);
    }

    if (
        $emp_id == "" || $emp_name == "" || $project_name == "" ||
        $activity_name == "" || $particular == "" || $date_from == "" || $date_to == ""
    ) {
        echo json_encode(array(
            "status" => "error",
            "message" => "Please fill all fields.",
            "employee_id" => $emp_id,
            "employee_name" => $emp_name
        ));
        exit;
    }

    if ($date_to < $date_from) {
        echo json_encode(array(
            "status" => "error",
            "message" => "To Date cannot be smaller than From Date.",
            "employee_id" => $emp_id,
            "employee_name" => $emp_name
        ));
        exit;
    }

    $emp_id_sql = mysqli_real_escape_string($con, $emp_id);
    $emp_name_sql = mysqli_real_escape_string($con, $emp_name);
    $project_sql = mysqli_real_escape_string($con, $project_name);
    $activity_sql = mysqli_real_escape_string($con, $activity_name);
    $particular_sql = mysqli_real_escape_string($con, $particular);
    $percent_sql = mysqli_real_escape_string($con, $work_percent);
    $from_sql = mysqli_real_escape_string($con, $date_from);
    $to_sql = mysqli_real_escape_string($con, $date_to);

    $check_exact = mysqli_query(
        $con,
        "SELECT id FROM daily_reports
         WHERE (LOWER(employee_id) = LOWER('$emp_id_sql') OR LOWER(employee_name) = LOWER('$emp_name_sql'))
           AND LOWER(project_name) = LOWER('$project_sql')
           AND date_from = '$from_sql'
           AND date_to = '$to_sql'
         LIMIT 1"
    );

    if ($check_exact && mysqli_num_rows($check_exact) > 0) {
        $row = mysqli_fetch_assoc($check_exact);
        $id = $row["id"];

        $update_query = "UPDATE daily_reports
                         SET employee_id = '$emp_id_sql',
                             employee_name = '$emp_name_sql',
                             activity_name = '$activity_sql',
                             particular = '$particular_sql',
                             work_percent = '$percent_sql'
                         WHERE id = $id";

        if (mysqli_query($con, $update_query)) {
            mysqli_close($con);
            echo json_encode(array(
                "status" => "warning",
                "message" => "Warning: Duplicate entry found. Existing data updated.",
                "employee_id" => $emp_id,
                "employee_name" => $emp_name
            ));
        } else {
            mysqli_close($con);
            echo json_encode(array(
                "status" => "error",
                "message" => "Error while updating record.",
                "employee_id" => $emp_id,
                "employee_name" => $emp_name
            ));
        }
        exit;
    }

    $check_overlap = mysqli_query(
        $con,
        "SELECT id FROM daily_reports
         WHERE (LOWER(employee_id) = LOWER('$emp_id_sql') OR LOWER(employee_name) = LOWER('$emp_name_sql'))
           AND LOWER(project_name) = LOWER('$project_sql')
           AND date_from <= '$to_sql'
           AND date_to >= '$from_sql'
         LIMIT 1"
    );

    if ($check_overlap && mysqli_num_rows($check_overlap) > 0) {
        mysqli_close($con);
        echo json_encode(array(
            "status" => "error",
            "message" => "You do not log two different activity in same date.",
            "employee_id" => $emp_id,
            "employee_name" => $emp_name
        ));
        exit;
    }

    $insert_query = "INSERT INTO daily_reports
                     (employee_id, employee_name, project_name, activity_name, particular, work_percent, date_from, date_to)
                     VALUES
                     ('$emp_id_sql', '$emp_name_sql', '$project_sql', '$activity_sql', '$particular_sql', '$percent_sql', '$from_sql', '$to_sql')";

    if (mysqli_query($con, $insert_query)) {
        mysqli_close($con);
        echo json_encode(array(
            "status" => "success",
            "message" => "Report saved successfully.",
            "employee_id" => $emp_id,
            "employee_name" => $emp_name
        ));
    } else {
        mysqli_close($con);
        echo json_encode(array(
            "status" => "error",
            "message" => "Error while saving report.",
            "employee_id" => $emp_id,
            "employee_name" => $emp_name
        ));
    }
    exit;
}

$all_reports = mysqli_query($con, "SELECT * FROM daily_reports ORDER BY id DESC");

?>

<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>Daily Report</title>
</head>
<body>
    <h2>Daily Employee Report</h2>

    <div id="status-box" style="margin-bottom: 12px; font-weight: bold;"></div>

    <label>Test Employee List (from report.js):</label>
    <select id="testEmployeeSelect">
        <option value="">-- Select Test Employee --</option>
    </select><br><br>

    <form id="reportForm">
        <label>Employee ID:</label>
        <input type="text" id="employee_id" name="employee_id" required><br><br>

        <label>Employee Name:</label>
        <input type="text" id="employee_name" name="employee_name" required><br><br>

        <label>Project Name:</label>
        <input type="text" name="project_name" required><br><br>

        <label>Activity:</label>
        <input type="text" name="activity_name" required><br><br>

        <label>Particular (Work Details):</label>
        <textarea name="particular" rows="3" required></textarea><br><br>

        <label>Work %:</label>
        <input type="number" step="0.01" min="0" max="100" name="work_percent" required><br><br>

        <label>From Date:</label>
        <input type="date" name="date_from" required><br><br>

        <label>To Date:</label>
        <input type="date" name="date_to" required><br><br>

        <button type="submit">Save Report</button>
    </form>

    <hr>

    <h3>Saved Reports</h3>
    <table border="1" cellpadding="8" cellspacing="0">
        <tr>
            <th>ID</th>
            <th>Employee ID</th>
            <th>Employee Name</th>
            <th>Project</th>
            <th>Activity</th>
            <th>Particular</th>
            <th>Work %</th>
            <th>From Date</th>
            <th>To Date</th>
        </tr>
        <?php
        if ($all_reports && mysqli_num_rows($all_reports) > 0) {
            while ($r = mysqli_fetch_assoc($all_reports)) {
                echo "<tr>";
                echo "<td>" . $r["id"] . "</td>";
                echo "<td>" . htmlspecialchars($r["employee_id"]) . "</td>";
                echo "<td>" . htmlspecialchars($r["employee_name"]) . "</td>";
                echo "<td>" . htmlspecialchars($r["project_name"]) . "</td>";
                echo "<td>" . htmlspecialchars($r["activity_name"]) . "</td>";
                echo "<td>" . htmlspecialchars($r["particular"]) . "</td>";
                echo "<td>" . $r["work_percent"] . "%</td>";
                echo "<td>" . $r["date_from"] . "</td>";
                echo "<td>" . $r["date_to"] . "</td>";
                echo "</tr>";
            }
        } else {
            echo "<tr><td colspan='9'>No data found.</td></tr>";
        }
        mysqli_close($con);
        ?>
    </table>

    <script src="js/report.js"></script>
</body>
</html>