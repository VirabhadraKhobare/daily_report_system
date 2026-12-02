<?php
include("dal/dal_db.php");

// 6 Sample Employee IDs (IDs only)
$employees = array("EMP01", "EMP02", "EMP03", "EMP04", "EMP05", "EMP06");

// 6 Sample Project IDs (IDs only)
$projects = array("PROJ101", "PROJ102", "PROJ103", "PROJ104", "PROJ105", "PROJ106");

// Handle AJAX Save / Update
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    header("Content-Type: application/json");

    $employee_id   = isset($_POST["employee_id"]) ? trim($_POST["employee_id"]) : "";
    $project_id    = isset($_POST["project_id"]) ? trim($_POST["project_id"]) : "";
    $activity_name = isset($_POST["activity_name"]) ? trim($_POST["activity_name"]) : "";
    $particular    = isset($_POST["particular"]) ? trim($_POST["particular"]) : "";
    $work_percent  = isset($_POST["work_percent"]) ? (float)trim($_POST["work_percent"]) : 0;
    $date_from     = isset($_POST["date_from"]) ? str_replace("T", " ", trim($_POST["date_from"])) : "";
    $date_to       = isset($_POST["date_to"]) ? str_replace("T", " ", trim($_POST["date_to"])) : "";

    if (strlen($date_from) == 16) {
        $date_from .= ":00";
    }
    if (strlen($date_to) == 16) {
        $date_to .= ":00";
    }

    // Sanitize inputs before SQL queries
    $emp_sql  = mysqli_real_escape_string($con, $employee_id);
    $proj_sql = mysqli_real_escape_string($con, $project_id);
    $act_sql  = mysqli_real_escape_string($con, $activity_name);
    $part_sql = mysqli_real_escape_string($con, $particular);
    $pct_sql  = mysqli_real_escape_string($con, $work_percent);
    $from_sql = mysqli_real_escape_string($con, $date_from);
    $to_sql   = mysqli_real_escape_string($con, $date_to);

    // 1. Exact duplicate check -> Warning & Update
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

    // 2. Time-span overlap check across ALL projects for the same employee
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

    // 3. Insert new employee row into MySQL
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

// Fetch saved rows
$table_sql = "SELECT employee_id, project_id, activity_name, particular, work_percent, date_from, date_to
              FROM daily_reports
              ORDER BY id DESC";
$table_result = mysqli_query($con, $table_sql);

?>


<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Daily Employee Report</title>
    <!-- W3.CSS Link -->
    <link rel="stylesheet" href="https://www.w3schools.com/w3css/4/w3.css">
</head>
<body class="w3-light-grey">

    <!-- Top Header Bar -->
    <div class="w3-container w3-blue w3-padding">
        <h2>Daily Employee Work Report</h2>
    </div>

    <div class="w3-container w3-margin-top">

        <!-- Status Message Area -->
        <div id="status-box" class="w3-panel w3-white w3-border w3-round" style="font-weight: bold;"></div>

        <!-- Employee Input Card (No <form> tag) -->
        <div id="reportSection" class="w3-card-4 w3-white w3-padding-large w3-round">
            <h4 class="w3-text-blue">Add Daily Work Entry</h4>

            <div class="w3-row-padding" style="margin:0 -16px;">
                <div class="w3-half w3-margin-bottom">
                    <label><b>Employee ID:</b></label>
                    <select id="employee_id" class="w3-select w3-border w3-round">
                        <option value="">-- Select Employee ID --</option>
                        <?php foreach ($employees as $emp_id) { ?>
                            <option value="<?php echo $emp_id; ?>"><?php echo $emp_id; ?></option>
                        <?php } ?>
                    </select>
                </div>

                <div class="w3-half w3-margin-bottom">
                    <label><b>Project ID:</b></label>
                    <select id="project_id" class="w3-select w3-border w3-round">
                        <option value="">-- Select Project ID --</option>
                        <?php foreach ($projects as $proj_id) { ?>
                            <option value="<?php echo $proj_id; ?>"><?php echo $proj_id; ?></option>
                        <?php } ?>
                    </select>
                </div>
            </div>

            <div class="w3-row-padding" style="margin:0 -16px;">
                <div class="w3-half w3-margin-bottom">
                    <label><b>Activity:</b></label>
                    <input type="text" id="activity_name" class="w3-input w3-border w3-round" placeholder="e.g. API Development">
                </div>

                <div class="w3-half w3-margin-bottom">
                    <label><b>Work % (0.1% to 100%):</b></label>
                    <input type="number" id="work_percent" class="w3-input w3-border w3-round" step="0.1" min="0.1" max="100">
                </div>
            </div>

            <div class="w3-margin-bottom">
                <label><b>Particular (Work Details):</b></label>
                <textarea id="particular" class="w3-input w3-border w3-round" rows="3"></textarea>
            </div>

            <div class="w3-row-padding" style="margin:0 -16px;">
                <div class="w3-half w3-margin-bottom">
                    <label><b>From Date &amp; Time:</b></label>
                    <input type="datetime-local" id="date_from" class="w3-input w3-border w3-round">
                </div>

                <div class="w3-half w3-margin-bottom">
                    <label><b>To Date &amp; Time:</b></label>
                    <input type="datetime-local" id="date_to" class="w3-input w3-border w3-round">
                </div>
            </div>

            <button type="button" id="saveBtn" class="w3-button w3-green w3-round w3-margin-top">Save Report</button>
        </div>

        <!-- Saved Reports Table -->
        <div class="w3-card-4 w3-white w3-padding-large w3-round w3-margin-top w3-margin-bottom">
            <h4 class="w3-text-blue">Saved Reports</h4>

            <div class="w3-responsive">
                <table class="w3-table-all w3-hoverable">
                    <thead>
                        <tr class="w3-blue">
                            <th>Employee ID</th>
                            <th>Project ID</th>
                            <th>Activity</th>
                            <th>Particular</th>
                            <th>Work %</th>
                            <th>From Date &amp; Time</th>
                            <th>To Date &amp; Time</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php
                        if ($table_result && mysqli_num_rows($table_result) > 0) {
                            while ($r = mysqli_fetch_assoc($table_result)) {
                                echo "<tr>";
                                echo "<td>" . htmlspecialchars($r["employee_id"]) . "</td>";
                                echo "<td>" . htmlspecialchars($r["project_id"]) . "</td>";
                                echo "<td>" . htmlspecialchars($r["activity_name"]) . "</td>";
                                echo "<td>" . htmlspecialchars($r["particular"]) . "</td>";
                                echo "<td>" . htmlspecialchars($r["work_percent"]) . "%</td>";
                                echo "<td>" . htmlspecialchars($r["date_from"]) . "</td>";
                                echo "<td>" . htmlspecialchars($r["date_to"]) . "</td>";
                                echo "</tr>";
                            }
                        } else {
                            echo "<tr><td colspan='7'>No data found.</td></tr>";
                        }
                        ?>
                    </tbody>
                </table>
            </div>
        </div>

    </div>

    <?php mysqli_close($con); ?>
    <script src="js/report.js"></script>
</body>
</html>