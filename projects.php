<?php
include("dal/dal_db.php");
if (!isset($_SESSION["user_id"]) || $_SESSION["user_role"] !== "admin") {
    header("Location: report.php");
    exit;
}
mysqli_query($con, "CREATE TABLE IF NOT EXISTS projects (
    id INT AUTO_INCREMENT PRIMARY KEY,
    project_id VARCHAR(50) NOT NULL UNIQUE,
    project_name VARCHAR(120) NOT NULL,
    client_name VARCHAR(100) NOT NULL
)");
mysqli_close($con);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <?php include 'header.php'; ?>
    <style>
        .table-container { max-width: 900px; margin: 20px auto; }
        #documentTable_wrapper { margin-top: 20px; }
    </style>
    <script src="jquery/project.js"></script>
</head>
<body>
    <div id="imgLoading" class="w3-overlay w3-text-aqua w3-container" style="display:none;">
        <i id="gif" class="fa fa-spinner w3-spin w3-display-middle" style="font-size:64px"></i>
    </div>
    <?php include 'menu.php'; ?>

    <div class="table-container">
        <h3 class="w3-center">Projects</h3>
        <div>
            <button class="w3-margin-bottom w3-button w3-small w3-green w3-right" title="Add" onclick="open_project_modal()">
                <i class="fa fa-plus fa-fw"></i> Create Project
            </button>
        </div>
        <div id="documentTableWrapper"></div>

        <div id="modal" class="w3-modal">
            <div class="w3-modal-content w3-card-4 w3-animate-zoom" style="max-width:500px">
                <header class="w3-container w3-black w3-bar w3-bottombar">
                    <span onclick="clear_modal_controls()" class="w3-bar-item w3-button w3-xlarge w3-display-topright">&times;</span>
                    <span class="w3-bar-item w3-xlarge">Project Form</span>
                </header>
                <div class="w3-container">
                    <input type="hidden" id="editId" value="0">

                    <label for="project_id">Project ID</label>
                    <input class="w3-input w3-border" type="text" id="project_id" name="project_id">

                    <label for="project_name">Project Name</label>
                    <input class="w3-input w3-border" type="text" id="project_name" name="project_name">

                    <label for="client_name">Client Name</label>
                    <input class="w3-input w3-border" type="text" id="client_name" name="client_name">

                    <div class="w3-margin-top w3-margin-bottom">
                        <button type="button" class="w3-button w3-green" onclick="validate_and_save_project()"><i class="fa fa-check fa-fw"></i> Submit</button>
                        <button type="button" onclick="clear_modal_controls()" class="w3-button w3-red"><i class="fa fa-times fa-fw"></i> Cancel</button>
                    </div>
                </div>
            </div>
        </div>
    </div>
</body>
</html>