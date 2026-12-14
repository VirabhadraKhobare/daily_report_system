<?php
include("dal_db.php");
include("dal_load_data.php");

$con = mysqli_connect($host, $user, $pass, $db);

if (isset($_POST["get_reports"])) {
    //echo "SELECT id, employee_id, project_id, activity_name, particular, work_percent, date_from, date_to FROM daily_reports ORDER BY id DESC";
    $output  = '<table id="documentTable" class="display w3-table w3-striped w3-bordered"><thead><tr><th>No records found</th></tr></thead><tbody></tbody></table>';
    $records = get_data("id, employee_id, project_id, activity_name, particular, work_percent, date_from, date_to", "daily_reports ORDER BY id DESC");

    if (isset($records)) {
        $output = '<table id="documentTable" class="display w3-table w3-striped w3-bordered">
        <thead>
          <tr>
            <th class="w3-hide">id</th>
            <th>Employee ID</th>
            <th>Project ID</th>
            <th>Activity</th>
            <th>Particular</th>
            <th>Work %</th>
            <th>From Date &amp; Time</th>
            <th>To Date &amp; Time</th>
            <th>Actions</th>
          </tr>
        </thead>
        <tbody>';
        while ($row = mysqli_fetch_array($records)) {
            $id = (int)$row["id"];
            $output .= '<tr id="' . $id . '">
                <td class="w3-hide" id="rep_id_' . $id . '">' . $id . '</td>
                <td id="rep_emp_' . $id . '">' . htmlspecialchars($row["employee_id"]) . '</td>
                <td id="rep_proj_' . $id . '">' . htmlspecialchars($row["project_id"]) . '</td>
                <td id="rep_act_' . $id . '">' . htmlspecialchars($row["activity_name"]) . '</td>
                <td id="rep_part_' . $id . '">' . htmlspecialchars($row["particular"]) . '</td>
                <td id="rep_pct_' . $id . '" data-val="' . htmlspecialchars($row["work_percent"]) . '">' . htmlspecialchars($row["work_percent"]) . '%</td>
                <td id="rep_from_' . $id . '">' . htmlspecialchars($row["date_from"]) . '</td>
                <td id="rep_to_' . $id . '">' . htmlspecialchars($row["date_to"]) . '</td>
                <td><button class="w3-button w3-small w3-blue" title="Edit Report" onclick="edit_report(' . $id . ')"><i class="fa fa-pencil fa-fw"></i></button></td>
            </tr>';
        }
        $output .= '</tbody></table>';
    }
    echo $output;
    mysqli_close($con);
    exit;
}

if (isset($_POST["save_report"])) {
    $report_id = (int)$_POST["reportId"];
    $emp_sql   = mysqli_real_escape_string($con, trim($_POST["employee_id"]));
    $proj_sql  = mysqli_real_escape_string($con, trim($_POST["project_id"]));
    $act_sql   = mysqli_real_escape_string($con, trim($_POST["activity_name"]));
    $part_sql  = mysqli_real_escape_string($con, trim($_POST["particular"]));
    $pct_sql   = (float)trim($_POST["work_percent"]);

    $date_from = str_replace("T", " ", trim($_POST["date_from"]));
    $date_to   = str_replace("T", " ", trim($_POST["date_to"]));
    if (strlen($date_from) == 16) $date_from .= ":00";
    if (strlen($date_to) == 16)   $date_to   .= ":00";

    $from_sql = mysqli_real_escape_string($con, $date_from);
    $to_sql   = mysqli_real_escape_string($con, $date_to);

    // 1. Direct Edit from table row button
    if ($report_id != 0) {
        $overlap_sql = "SELECT id FROM daily_reports WHERE employee_id = '$emp_sql' AND id != $report_id AND date_from < '$to_sql' AND date_to > '$from_sql' LIMIT 1";
        //echo $overlap_sql;
        $overlap = mysqli_query($con, $overlap_sql);
        if ($overlap && mysqli_num_rows($overlap) > 0) {
            echo "overlap";
            mysqli_close($con);
            exit;
        }
        $sql = "UPDATE daily_reports SET employee_id = '$emp_sql', project_id = '$proj_sql', activity_name = '$act_sql', particular = '$part_sql', work_percent = '$pct_sql', date_from = '$from_sql', date_to = '$to_sql' WHERE id = $report_id";
        //echo $sql;
        echo mysqli_query($con, $sql) ? "1" : "0";
        mysqli_close($con);
        exit;
    }

    // 2. Exact duplicate time period -> Warning & Update
    $exact_sql = "SELECT id FROM daily_reports WHERE employee_id = '$emp_sql' AND project_id = '$proj_sql' AND date_from = '$from_sql' AND date_to = '$to_sql' LIMIT 1";
    //echo $exact_sql;
    $exact = mysqli_query($con, $exact_sql);
    if ($exact && mysqli_num_rows($exact) > 0) {
        $existing = mysqli_fetch_assoc($exact);
        $edit_id  = (int)$existing["id"];
        $upd      = "UPDATE daily_reports SET activity_name = '$act_sql', particular = '$part_sql', work_percent = '$pct_sql' WHERE id = $edit_id";
        //echo $upd;
        echo mysqli_query($con, $upd) ? "warning" : "0";
        mysqli_close($con);
        exit;
    }

    // 3. Cross-project time-span overlap check
    $overlap_sql = "SELECT id FROM daily_reports WHERE employee_id = '$emp_sql' AND date_from < '$to_sql' AND date_to > '$from_sql' LIMIT 1";
    //echo $overlap_sql;
    $overlap = mysqli_query($con, $overlap_sql);
    if ($overlap && mysqli_num_rows($overlap) > 0) {
        echo "overlap";
        mysqli_close($con);
        exit;
    }

    // 4. Insert new record
    $ins = "INSERT INTO daily_reports (employee_id, project_id, activity_name, particular, work_percent, date_from, date_to) VALUES ('$emp_sql', '$proj_sql', '$act_sql', '$part_sql', '$pct_sql', '$from_sql', '$to_sql')";
    //echo $ins;
    echo mysqli_query($con, $ins) ? "1" : "0";
    mysqli_close($con);
    exit;
}
?>