<?php
include("dal/dal_db.php");

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

if (!isset($_SESSION["user_id"])) {
    header("Location: login.php");
    exit;
}

$is_admin = (isset($_SESSION["user_role"]) && $_SESSION["user_role"] === "admin");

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

$emp_dropdown  = mysqli_query($con, "SELECT employee_id FROM employees ORDER BY employee_id ASC");
$proj_dropdown = mysqli_query($con, "SELECT project_id FROM projects ORDER BY project_id ASC");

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
    <link rel="stylesheet" href="https://www.w3schools.com/w3css/4/w3.css">
    <link rel="stylesheet" href="https://cdn.datatables.net/1.13.6/css/jquery.dataTables.min.css">
    <script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
    <script src="https://cdn.datatables.net/1.13.6/js/jquery.dataTables.min.js"></script>
</head>

<body class="w3-light-grey">

    <!-- Navbar -->
    <div class="w3-bar w3-indigo w3-padding-small">
        <span class="w3-bar-item"><b>Daily Report System</b></span>
        <?php if ($is_admin) { ?>
            <a href="index.php" class="w3-bar-item w3-button">Home</a>
            <a href="report.php" class="w3-bar-item w3-button w3-white w3-text-indigo w3-round-large">Daily Report</a>
            <a href="employees.php" class="w3-bar-item w3-button">Employees</a>
            <a href="projects.php" class="w3-bar-item w3-button">Projects</a>
            <span class="w3-bar-item w3-right w3-hide-small">Admin: <b><?php echo htmlspecialchars($_SESSION["user_name"]); ?></b></span>
        <?php } else { ?>
            <span class="w3-bar-item w3-right w3-hide-small">User: <b><?php echo htmlspecialchars($_SESSION["user_name"]); ?></b></span>
        <?php } ?>
        <button type="button" onclick="onLogoutClick()" class="w3-bar-item w3-button w3-red w3-round-large w3-right">Logout</button>
    </div>

    <div class="w3-container" style="max-width: 1100px; margin: auto;">

        <div class="w3-margin-top">
            <h3 class="w3-text-indigo" style="margin-bottom:4px;">Daily Work Report</h3>
            <p class="w3-text-grey" style="margin-top:0;">Add daily work entries and view all saved reports.</p>
        </div>

        <div id="status-box" class="w3-panel w3-white w3-border w3-round" style="font-weight: bold;"></div>

        <!-- Add entry form -->
        <div id="reportSection" class="w3-card-2 w3-white w3-round-large w3-padding">
            <h4 class="w3-text-indigo">Add Daily Work Entry</h4>

            <div class="w3-row-padding" style="margin:0 -16px;">
                <div class="w3-half w3-margin-bottom">
                    <label class="w3-text-grey"><b>Employee ID</b></label>
                    <select id="employee_id" class="w3-select w3-border w3-round-large">
                        <option value="">-- Select Employee ID --</option>
                        <?php
                        if ($emp_dropdown && mysqli_num_rows($emp_dropdown) > 0) {
                            while ($e = mysqli_fetch_assoc($emp_dropdown)) {
                                $eid = htmlspecialchars($e["employee_id"]);
                                echo "<option value='$eid'>$eid</option>";
                            }
                        }
                        ?>
                    </select>
                </div>

                <div class="w3-half w3-margin-bottom">
                    <label class="w3-text-grey"><b>Project ID</b></label>
                    <select id="project_id" class="w3-select w3-border w3-round-large">
                        <option value="">-- Select Project ID --</option>
                        <?php
                        if ($proj_dropdown && mysqli_num_rows($proj_dropdown) > 0) {
                            while ($p = mysqli_fetch_assoc($proj_dropdown)) {
                                $pid = htmlspecialchars($p["project_id"]);
                                echo "<option value='$pid'>$pid</option>";
                            }
                        }
                        ?>
                    </select>
                </div>
            </div>

            <div class="w3-row-padding" style="margin:0 -16px;">
                <div class="w3-half w3-margin-bottom">
                    <label class="w3-text-grey"><b>Activity</b></label>
                    <input type="text" id="activity_name" class="w3-input w3-border w3-round-large" placeholder="e.g. API Development">
                </div>

                <div class="w3-half w3-margin-bottom">
                    <label class="w3-text-grey"><b>Work %</b></label>
                    <input type="number" id="work_percent" class="w3-input w3-border w3-round-large" step="0.1" min="0.1" max="100">
                </div>
            </div>

            <div class="w3-margin-bottom">
                <label class="w3-text-grey"><b>Particular (Work Details)</b></label>
                <textarea id="particular" class="w3-input w3-border w3-round-large" rows="3"></textarea>
            </div>

            <div class="w3-row-padding" style="margin:0 -16px;">
                <div class="w3-half w3-margin-bottom">
                    <label class="w3-text-grey"><b>From Date &amp; Time</b></label>
                    <input type="datetime-local" id="date_from" class="w3-input w3-border w3-round-large">
                </div>

                <div class="w3-half w3-margin-bottom">
                    <label class="w3-text-grey"><b>To Date &amp; Time</b></label>
                    <input type="datetime-local" id="date_to" class="w3-input w3-border w3-round-large">
                </div>
            </div>

            <button type="button" id="saveBtn" class="w3-button w3-green w3-round-large w3-margin-top">Save Report</button>
            <?php if ($is_admin) { ?>
                <a href="index.php" class="w3-button w3-light-grey w3-border w3-round-large w3-margin-top w3-margin-left">Back to Home</a>
            <?php } ?>
        </div>

        <!-- Saved reports table -->
        <div class="w3-card-2 w3-white w3-round-large w3-padding w3-margin-top w3-margin-bottom">
            <h4 class="w3-text-indigo">Saved Reports</h4>

            <div class="w3-responsive">
                <table id="reportsTable" class="w3-table-all w3-hoverable display" style="width:100%;">
                    <thead>
                        <tr class="w3-indigo w3-text-white">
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
                        }
                        ?>
                    </tbody>
                </table>
            </div>
        </div>

    </div>

    <?php mysqli_close($con); ?>
    <script>
        window.onload = function() {
            if (typeof $ !== "undefined" && $.fn.DataTable) {
                $("#reportsTable").DataTable({
                    order: [],
                    pageLength: 10,
                    lengthMenu: [5, 10, 25, 50]
                });
            }

            var workPercent = document.getElementById("work_percent");
            var dateTo = document.getElementById("date_to");

            if (workPercent) {
                workPercent.onblur = checkWorkPercent;
            }
            if (dateTo) {
                dateTo.onchange = checkDateRange;
            }

            var saveBtn = document.getElementById("saveBtn");
            if (saveBtn) {
                saveBtn.onclick = onSubmit;
            }
        };

        function checkWorkPercent() {
            var input = document.getElementById("work_percent");
            var val = input.value.trim();
            if (val === "") {
                return false;
            }

            var num = parseFloat(val);
            var min = parseFloat(input.min);
            var max = parseFloat(input.max);

            if (isNaN(num) || num < min || num > max) {
                showMessage("w3-text-red", "Work % must be between " + min + "% and " + max + "%.");
                return false;
            }
            showMessage("", "");
            return true;
        }

        function checkDateRange() {
            var fromVal = document.getElementById("date_from").value.trim();
            var toVal = document.getElementById("date_to").value.trim();
            if (fromVal === "" || toVal === "") {
                return false;
            }

            if (new Date(toVal).getTime() <= new Date(fromVal).getTime()) {
                showMessage("w3-text-red", "To Date & Time must be greater than From Date & Time.");
                return false;
            }
            showMessage("", "");
            return true;
        }

        function onSubmit() {
            var section = document.getElementById("reportSection");
            var controls = section.querySelectorAll("input, select, textarea");
            var formData = new FormData();

            for (var i = 0; i < controls.length; i++) {
                var field = controls[i];
                var val = field.value.trim();
                if (val === "") {
                    showMessage("w3-text-red", "Please fill in all fields before saving.");
                    field.focus();
                    return;
                }
                formData.append(field.id, val);
            }

            if (!checkWorkPercent() || !checkDateRange()) {
                return;
            }

            showMessage("w3-text-blue", "Saving...");

            fetch(window.location.href, {
                    method: "POST",
                    body: formData
                })
                .then(function(response) {
                    return response.json();
                })
                .then(function(data) {
                    if (data.status === "success") {
                        showMessage("w3-text-green", data.message);
                        setTimeout(function() {
                            location.reload();
                        }, 900);
                    } else if (data.status === "warning") {
                        showMessage("w3-text-orange", data.message);
                        setTimeout(function() {
                            location.reload();
                        }, 1400);
                    } else {
                        showMessage("w3-text-red", data.message);
                    }
                })
                .catch(function() {
                    showMessage("w3-text-red", "Error connecting to server.");
                });
        }

        function showMessage(w3ColorClass, text) {
            var box = document.getElementById("status-box");
            box.className = "w3-panel w3-white w3-border w3-round " + w3ColorClass;
            box.innerHTML = text;
        }
    </script>

    <script src="js/login.js"></script>
</body>

</html>