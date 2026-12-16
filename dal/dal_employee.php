<?php
include("dal_db.php");
include("dal_load_data.php");

if (isset($_POST["get_next_emp_id"])) {
    $sql = "SELECT employee_id FROM tbl_employee WHERE employee_id LIKE 'EMP%' ORDER BY employee_id DESC LIMIT 1";
    //echo $sql;
    $res = mysqli_query($con, $sql);
    $next_num = 1;
    if ($res && mysqli_num_rows($res) > 0) {
        $row = mysqli_fetch_assoc($res);
        $num = (int)preg_replace('/[^0-9]/', '', $row["employee_id"]);
        $next_num = $num + 1;
    }
    echo "EMP" . str_pad($next_num, 3, "0", STR_PAD_LEFT);
    // mysqli_close($con);
    exit;
}

if (isset($_POST["get_employees"])) {
    //echo "SELECT employee_id, employee_name, password, is_active FROM tbl_employee ORDER BY employee_id ASC";
    $employee_output  = '<table id="documentTable" class="display w3-table w3-striped w3-bordered"><thead><tr><th>No records found</th></tr></thead><tbody></tbody></table>';
    $employee_records = get_data("employee_id, employee_name, password, is_active", "tbl_employee ORDER BY employee_id ASC");


    if (isset($employee_records)) {
        $employee_output = '<table id="documentTable" class="display w3-table w3-striped w3-bordered">
        <thead>
          <tr>
            <th>Employee ID</th>
            <th>Employee Name</th>
            <th class="w3-hide">Password</th>
            <th>Status</th>
            <th>Actions</th>
          </tr>
        </thead>
        <tbody>';
        while ($row = mysqli_fetch_array($employee_records)) {
            $eid    = htmlspecialchars($row["employee_id"]);
            $status = ((int)$row["is_active"] === 1) ? "Active" : "Inactive";
            $employee_output .= '<tr>
                <td id="emp_id_' . $eid . '">' . $eid . '</td>
                <td id="emp_name_' . $eid . '">' . htmlspecialchars($row["employee_name"]) . '</td>
                <td class="w3-hide" id="emp_pass_' . $eid . '">' . htmlspecialchars($row["password"]) . '</td>
                <td id="emp_active_' . $eid . '" data-val="' . (int)$row["is_active"] . '">' . $status . '</td>
                <td><button class="w3-button w3-small w3-blue" title="Edit Employee" onclick="edit_employee(\'' . $eid . '\')"><i class="fa fa-pencil fa-fw"></i></button></td>
            </tr>';
        }
        $employee_output .= '</tbody></table>';
    }
    echo $employee_output;
    // mysqli_close($con);
    exit;
}

if (isset($_POST["save_employee"])) {
    $mode     = (int)$_POST["mode"];
    $emp_id   = strtoupper(mysqli_real_escape_string($con, trim($_POST["employee_id"])));
    $emp_name = mysqli_real_escape_string($con, trim($_POST["employee_name"]));
    $pass     = mysqli_real_escape_string($con, trim($_POST["password"]));
    $active   = (int)$_POST["isActive"];

    if ($mode === 2) {
        $chk_name_sql = "SELECT employee_id FROM tbl_employee WHERE employee_name = '$emp_name' AND employee_id != '$emp_id' LIMIT 1";
        //echo $chk_name_sql;
        $chk_name = mysqli_query($con, $chk_name_sql);
        if ($chk_name && mysqli_num_rows($chk_name) > 0) {
            echo "duplicate_name";
            // mysqli_close($con);
            exit;
        }

        $sql = "UPDATE tbl_employee SET employee_name = '$emp_name', password = '$pass', is_active = $active WHERE employee_id = '$emp_id'";
        //echo $sql;
        echo mysqli_query($con, $sql) ? "1" : "0";
    } else {
        $chk_sql = "SELECT employee_id FROM tbl_employee WHERE employee_id = '$emp_id' LIMIT 1";
        //echo $chk_sql;
        $chk = mysqli_query($con, $chk_sql);
        if ($chk && mysqli_num_rows($chk) > 0) {
            echo "duplicate";
            // mysqli_close($con);
            exit;
        }

        $chk_name_sql = "SELECT employee_id FROM tbl_employee WHERE employee_name = '$emp_name' LIMIT 1";
        //echo $chk_name_sql;
        $chk_name = mysqli_query($con, $chk_name_sql);
        if ($chk_name && mysqli_num_rows($chk_name) > 0) {
            echo "duplicate_name";
            // mysqli_close($con);
            exit;
        }

        $sql = "INSERT INTO tbl_employee (employee_id, employee_name, password, is_active) VALUES ('$emp_id', '$emp_name', '$pass', $active)";
        //echo $sql;
        echo mysqli_query($con, $sql) ? "1" : "0";
    }
    // mysqli_close($con);
    exit;
}
?>