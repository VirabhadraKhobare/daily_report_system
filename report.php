<?php
include("dal/dal_db.php");
if (!isset($_SESSION["user_id"])) {
    header("Location: login.php");
    exit;
}
<<<<<<< HEAD
=======

$is_admin = (isset($_SESSION["user_role"]) && $_SESSION["user_role"] === "admin");

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    header("Content-Type: application/json");

    $employee_id   = isset($_POST["employee_id"]) ? trim($_POST["employee_id"]) : "";
    $project_id    = isset($_POST["project_id"]) ? trim($_POST["project_id"]) : "";
    $activity_name = isset($_POST["activity_name"]) ? trim($_POST["activity_name"]) : "";
    $particular    = isset($_POST["particular"]) ? trim($_POST["particular"]) : "";
    $work_percent  = isset($_POST["work_percent"]) ? (float)trim($_POST["work_percent"]) : 0;
    $date_from     = isset($_POST["date_from"]) ? str_replace("T", " ", trim($_POST["date_from"])) : "";
    $date_to       = isset($_POST["date_to"]) ? str_replace("T", " ", trim($_POST["date_to"])) : "";

    if (
        $employee_id == "" || $project_id == "" || $activity_name == "" || $particular == ""
        || $work_percent <= 0 || $date_from == "" || $date_to == ""
    ) {
        echo json_encode(array("status" => "error", "message" => "All fields are required."));
        exit;
    }

    $emp_sql  = mysqli_real_escape_string($con, $employee_id);
    $proj_sql = mysqli_real_escape_string($con, $project_id);
    $act_sql  = mysqli_real_escape_string($con, $activity_name);
    $part_sql = mysqli_real_escape_string($con, $particular);
    $pct_sql  = mysqli_real_escape_string($con, $work_percent);
    $from_sql = mysqli_real_escape_string($con, $date_from);
    $to_sql   = mysqli_real_escape_string($con, $date_to);

    $exact_sql = "SELECT id FROM daily_reports
                  WHERE employee_id = '$emp_sql'
                    AND project_id = '$proj_sql'
                    AND date_from = '$from_sql'
                    AND date_to = '$to_sql'
                  LIMIT 1";
    $exact_res = mysqli_query($con, $exact_sql);

    if ($exact_res && mysqli_num_rows($exact_res) > 0) {
        $row = mysqli_fetch_assoc($exact_res);
        $edit_id = (int)$row["id"];

        $update_sql = "UPDATE daily_reports
                       SET activity_name = '$act_sql',
                           particular = '$part_sql',
                           work_percent = '$pct_sql'
                       WHERE id = $edit_id";

        if (mysqli_query($con, $update_sql)) {
            mysqli_close($con);
            echo json_encode(array(
                "status" => "warning",
                "message" => "Warning: Duplicate time period found for $employee_id on $project_id. Existing record updated."
            ));
        } else {
            mysqli_close($con);
            echo json_encode(array("status" => "error", "message" => "Error updating existing record."));
        }
        exit;
    }

    $overlap_sql = "SELECT id, project_id, date_from, date_to FROM daily_reports
                    WHERE employee_id = '$emp_sql'
                      AND date_from < '$to_sql'
                      AND date_to > '$from_sql'
                    LIMIT 1";
    $overlap_res = mysqli_query($con, $overlap_sql);

    if ($overlap_res && mysqli_num_rows($overlap_res) > 0) {
        $busy = mysqli_fetch_assoc($overlap_res);
        mysqli_close($con);
        echo json_encode(array(
            "status" => "error",
            "message" => "Employee $employee_id is already assigned to Project " . $busy["project_id"] . " from " . $busy["date_from"] . " to " . $busy["date_to"] . ". Start the next task after that time period ends."
        ));
        exit;
    }

    $insert_sql = "INSERT INTO daily_reports
                   (employee_id, project_id, activity_name, particular, work_percent, date_from, date_to)
                   VALUES
                   ('$emp_sql', '$proj_sql', '$act_sql', '$part_sql', '$pct_sql', '$from_sql', '$to_sql')";

    if (mysqli_query($con, $insert_sql)) {
        mysqli_close($con);
        echo json_encode(array(
            "status" => "success",
            "message" => "Report saved successfully for Employee ID: $employee_id"
        ));
    } else {
        mysqli_close($con);
        echo json_encode(array("status" => "error", "message" => "Error while saving report."));
    }
    exit;
}

$table_sql = "SELECT employee_id, project_id, activity_name, particular, work_percent, date_from, date_to
              FROM daily_reports
              ORDER BY id DESC";
$table_result = mysqli_query($con, $table_sql);
>>>>>>> 0f35adbaf494d6ce096db34468e749063704a735
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <?php include 'header.php'; ?>
    <style>
        .table-container { max-width: 1100px; margin: 20px auto; }
        #documentTable_wrapper { margin-top: 20px; }
    </style>
    <script src="jquery/report.js"></script>
</head>
<body>
    <div id="imgLoading" class="w3-overlay w3-text-aqua w3-container" style="display:none;">
        <i id="gif" class="fa fa-spinner w3-spin w3-display-middle" style="font-size:64px"></i>
    </div>
    <?php
    include 'menu.php';
    include 'dal/dal_load_data.php';

    $employees = get_data("employee_id", "tbl_employee WHERE is_active = 1 ORDER BY employee_id ASC");
    $projects  = get_data("project_id", "projects ORDER BY project_id ASC");
    ?>

    <div class="table-container">
        <h3 class="w3-center">Daily Employee Work Reports</h3>
        <div>
            <button class="w3-margin-bottom w3-button w3-small w3-green w3-right" title="Add" onclick="document.getElementById('modal').style.display='block'">
                <i class="fa fa-plus fa-fw"></i> Add Work Report
            </button>
        </div>
        <div id="documentTableWrapper"></div>

        <!-- W3.CSS Modal Popup -->
        <div id="modal" class="w3-modal">
            <div class="w3-modal-content w3-card-4 w3-animate-zoom" style="max-width:550px">
                <header class="w3-container w3-black w3-bar w3-bottombar">
                    <span onclick="clear_modal_controls()" class="w3-bar-item w3-button w3-xlarge w3-display-topright">&times;</span>
                    <span class="w3-bar-item w3-xlarge">Daily Report Form</span>
                </header>
                <div class="w3-container">
                    <input type="hidden" id="reportid" name="reportid" value="0">

                    <label for="employee_id">Employee ID</label>
                    <select class="w3-select w3-border" id="employee_id" name="employee_id">
                        <option value="">-- Select Employee ID --</option>
                        <?php
                        if (isset($employees)) {
                            while ($emp = mysqli_fetch_array($employees)) {
                                $eid = htmlspecialchars($emp['employee_id']);
                                echo "<option value='$eid'>$eid</option>";
                            }
<<<<<<< HEAD
=======
                        } else {
                            $sample_emp = array("EMP001", "EMP002", "EMP003", "EMP004", "EMP005");
                            foreach ($sample_emp as $se) {
                                echo "<option value='$se'>$se</option>";
                            }
>>>>>>> 0f35adbaf494d6ce096db34468e749063704a735
                        }
                        ?>
                    </select>

                    <label for="project_id">Project ID</label>
                    <select class="w3-select w3-border" id="project_id" name="project_id">
                        <option value="">-- Select Project ID --</option>
                        <?php
                        if (isset($projects)) {
                            while ($proj = mysqli_fetch_array($projects)) {
                                $pid = htmlspecialchars($proj['project_id']);
                                echo "<option value='$pid'>$pid</option>";
                            }
<<<<<<< HEAD
=======
                        } else {
                            $sample_proj = array("PROJ001", "PROJ002", "PROJ003", "PROJ004", "PROJ005");
                            foreach ($sample_proj as $sp) {
                                echo "<option value='$sp'>$sp</option>";
                            }
>>>>>>> 0f35adbaf494d6ce096db34468e749063704a735
                        }
                        ?>
                    </select>

                    <label for="activity_name">Activity</label>
                    <input class="w3-input w3-border" type="text" id="activity_name" name="activity_name">

                    <label for="particular">Particular</label>
                    <textarea class="w3-input w3-border" id="particular" name="particular" rows="2"></textarea>

                    <label for="work_percent">Work % (0.1% to 100%)</label>
                    <input class="w3-input w3-border" type="number" id="work_percent" name="work_percent" step="0.1" min="0.1" max="100">

                    <label for="date_from">From Date &amp; Time</label>
                    <input class="w3-input w3-border" type="datetime-local" id="date_from" name="date_from">

                    <label for="date_to">To Date &amp; Time</label>
                    <input class="w3-input w3-border" type="datetime-local" id="date_to" name="date_to">

                    <div class="w3-margin-top w3-margin-bottom">
                        <button type="button" class="w3-button w3-green" onclick="validate_and_save_report()"><i class="fa fa-check fa-fw"></i> Submit</button>
                        <button type="button" onclick="clear_modal_controls()" class="w3-button w3-red"><i class="fa fa-times fa-fw"></i> Cancel</button>
                    </div>
                </div>
            </div>
        </div>
    </div>
</body>
<<<<<<< HEAD
</html>
=======

</html>
>>>>>>> 0f35adbaf494d6ce096db34468e749063704a735
