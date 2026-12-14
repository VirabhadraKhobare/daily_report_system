<?php
include("dal/dal_db.php");
if (!isset($_SESSION["user_id"])) {
    header("Location: login.php");
    exit;
}
mysqli_query($con, "CREATE TABLE IF NOT EXISTS daily_reports (
    id INT AUTO_INCREMENT PRIMARY KEY,
    employee_id VARCHAR(50) NOT NULL,
    project_id VARCHAR(50) NOT NULL,
    activity_name VARCHAR(120) NOT NULL,
    particular TEXT NOT NULL,
    work_percent DECIMAL(5,2) NOT NULL,
    date_from DATETIME NOT NULL,
    date_to DATETIME NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
)");
mysqli_close($con);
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
</html>