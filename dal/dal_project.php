<?php
include("dal_db.php");
include("dal_load_data.php");

if (isset($_POST["get_next_proj_id"])) {
    $sql = "SELECT project_id FROM projects WHERE project_id LIKE 'PROJ%' ORDER BY project_id DESC LIMIT 1";
    //echo $sql;
    $res = mysqli_query($con, $sql);
    $next_num = 1;
    if ($res && mysqli_num_rows($res) > 0) {
        $row = mysqli_fetch_assoc($res);
        $num = (int)preg_replace('/[^0-9]/', '', $row["project_id"]);
        $next_num = $num + 1;
    }
    echo "PROJ" . str_pad($next_num, 3, "0", STR_PAD_LEFT);
    // mysqli_close($con);
    exit;
}

if (isset($_POST["get_projects"])) {
    //echo "SELECT id, project_id, project_name, client_name FROM projects ORDER BY project_id ASC";
    $project_output  = '<table id="documentTable" class="display w3-table w3-striped w3-bordered"><thead><tr><th>No records found</th></tr></thead><tbody></tbody></table>';
    $project_records = get_data("id, project_id, project_name, client_name", "projects ORDER BY project_id ASC");

    if (isset($project_records)) {
        $project_output = '<table id="documentTable" class="display w3-table w3-striped w3-bordered">
        <thead>
          <tr>
            <th class="w3-hide">id</th>
            <th>Project ID</th>
            <th>Project Name</th>
            <th>Client Name</th>
            <th>Actions</th>
          </tr>
        </thead>
        <tbody>';
        while ($row = mysqli_fetch_array($project_records)) {
            $id = (int)$row["id"];
            $project_output .= '<tr id="' . $id . '">
                <td class="w3-hide" id="id_' . $id . '">' . $id . '</td>
                <td id="proj_id_' . $id . '">' . htmlspecialchars($row["project_id"]) . '</td>
                <td id="proj_name_' . $id . '">' . htmlspecialchars($row["project_name"]) . '</td>
                <td id="client_name_' . $id . '">' . htmlspecialchars($row["client_name"]) . '</td>
                <td><button class="w3-button w3-small w3-blue" title="Edit Project" onclick="edit_project(' . $id . ')"><i class="fa fa-pencil fa-fw"></i></button></td>
            </tr>';
        }
        $project_output .= '</tbody></table>';
    }
    echo $project_output;
    // mysqli_close($con);
    exit;
}

if (isset($_POST["save_project"])) {
    $edit_id      = (int)$_POST["editId"];
    $project_id   = strtoupper(mysqli_real_escape_string($con, trim($_POST["project_id"])));
    $project_name = mysqli_real_escape_string($con, trim($_POST["project_name"]));
    $client_name  = mysqli_real_escape_string($con, trim($_POST["client_name"]));

    if ($edit_id != 0) {
        $sql = "UPDATE projects SET project_id = '$project_id', project_name = '$project_name', client_name = '$client_name' WHERE id = $edit_id";
        //echo $sql;
        echo mysqli_query($con, $sql) ? "1" : "0";
    } else {
        $chk_sql = "SELECT id FROM projects WHERE project_id = '$project_id' LIMIT 1";
        //echo $chk_sql;
        $chk = mysqli_query($con, $chk_sql);
        if ($chk && mysqli_num_rows($chk) > 0) {
            echo "duplicate";
            // mysqli_close($con);
            exit;
        }
        $sql = "INSERT INTO projects (project_id, project_name, client_name) VALUES ('$project_id', '$project_name', '$client_name')";
        //echo $sql;
        echo mysqli_query($con, $sql) ? "1" : "0";
    }
    // mysqli_close($con);
    exit;
}
?>