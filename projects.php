<?php
include("dal/dal_db.php");

if (!isset($_SESSION["user_id"])) {
    header("Location: login.php");
    exit;
}

if (!isset($_SESSION["user_role"]) || $_SESSION["user_role"] !== "admin") {
    header("Location: report.php");
    exit;
}

$status_msg   = "";
$status_class = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $project_id   = isset($_POST["project_id"]) ? trim($_POST["project_id"]) : "";
    $project_name = isset($_POST["project_name"]) ? trim($_POST["project_name"]) : "";
    $client_name  = isset($_POST["client_name"]) ? trim($_POST["client_name"]) : "";

    if ($project_id == "" || $project_name == "" || $client_name == "") {
        $status_msg   = "Please fill in all project fields.";
        $status_class = "w3-red";
    } else {
        $id_sql     = mysqli_real_escape_string($con, $project_id);
        $name_sql   = mysqli_real_escape_string($con, $project_name);
        $client_sql = mysqli_real_escape_string($con, $client_name);

        $check = mysqli_query($con, "SELECT id FROM projects WHERE project_id = '$id_sql' LIMIT 1");
        if ($check && mysqli_num_rows($check) > 0) {
            $status_msg   = "Project ID $project_id already exists.";
            $status_class = "w3-red";
        } else {
            $sql = "INSERT INTO projects (project_id, project_name, client_name) VALUES ('$id_sql', '$name_sql', '$client_sql')";
            if (mysqli_query($con, $sql)) {
                $status_msg   = "Project $project_id created successfully.";
                $status_class = "w3-green";
            } else {
                $status_msg   = "Error creating project.";
                $status_class = "w3-red";
            }
        }
    }
}

$proj_result = mysqli_query($con, "SELECT project_id, project_name, client_name FROM projects ORDER BY id DESC");
?>
<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Project Creation</title>
    <link rel="stylesheet" href="https://www.w3schools.com/w3css/4/w3.css">
    <link rel="stylesheet" href="https://cdn.datatables.net/1.13.6/css/jquery.dataTables.min.css">
    <script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
    <script src="https://cdn.datatables.net/1.13.6/js/jquery.dataTables.min.js"></script>
</head>
<body class="w3-light-grey">

    <!-- Navbar -->
    <div class="w3-bar w3-indigo w3-padding-small">
        <span class="w3-bar-item"><b>Daily Report System</b></span>
        <a href="index.php" class="w3-bar-item w3-button">Home</a>
        <a href="report.php" class="w3-bar-item w3-button">Daily Report</a>
        <a href="employees.php" class="w3-bar-item w3-button">Employees</a>
        <a href="projects.php" class="w3-bar-item w3-button w3-white w3-text-indigo w3-round-large">Projects</a>
        <span class="w3-bar-item w3-right w3-hide-small">Admin: <b><?php echo htmlspecialchars($_SESSION["user_name"]); ?></b></span>
        <button type="button" onclick="onLogoutClick()" class="w3-bar-item w3-button w3-red w3-round-large w3-right">Logout</button>
    </div>

    <div class="w3-container" style="max-width: 1100px; margin: auto;">

        <div class="w3-margin-top">
            <h3 class="w3-text-indigo" style="margin-bottom:4px;">Project Management</h3>
            <p class="w3-text-grey" style="margin-top:0;">Create new projects and view the registered project list.</p>
        </div>

        <?php if ($status_msg != "") { ?>
            <div class="w3-panel w3-padding w3-round-large <?php echo $status_class; ?> w3-text-white">
                <?php echo htmlspecialchars($status_msg); ?>
            </div>
        <?php } ?>

        <!-- Create project form -->
        <div class="w3-card-2 w3-white w3-round-large w3-padding">
            <h4 class="w3-text-teal">Create New Project</h4>

            <form method="POST" action="projects.php">
                <div class="w3-row-padding" style="margin:0 -16px;">
                    <div class="w3-third w3-margin-bottom">
                        <label class="w3-text-grey"><b>Project ID</b></label>
                        <input type="text" name="project_id" class="w3-input w3-border w3-round-large" placeholder="e.g. PROJ101" required>
                    </div>

                    <div class="w3-third w3-margin-bottom">
                        <label class="w3-text-grey"><b>Project Name</b></label>
                        <input type="text" name="project_name" class="w3-input w3-border w3-round-large" placeholder="e.g. Employee Portal" required>
                    </div>

                    <div class="w3-third w3-margin-bottom">
                        <label class="w3-text-grey"><b>Client Name</b></label>
                        <input type="text" name="client_name" class="w3-input w3-border w3-round-large" placeholder="e.g. Internal HR" required>
                    </div>
                </div>

                <button type="submit" class="w3-button w3-teal w3-round-large">Save Project</button>
                <a href="index.php" class="w3-button w3-light-grey w3-border w3-round-large w3-margin-left">Back to Home</a>
            </form>
        </div>

        <!-- Project list -->
        <div class="w3-card-2 w3-white w3-round-large w3-padding w3-margin-top w3-margin-bottom">
            <h4 class="w3-text-teal">Project List</h4>
            <div class="w3-responsive">
                <table id="projTable" class="w3-table-all w3-hoverable display" style="width:100%;">
                    <thead>
                        <tr class="w3-teal w3-text-white">
                            <th>Project ID</th>
                            <th>Project Name</th>
                            <th>Client Name</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php
                        if ($proj_result && mysqli_num_rows($proj_result) > 0) {
                            while ($r = mysqli_fetch_assoc($proj_result)) {
                                echo "<tr>";
                                echo "<td>" . htmlspecialchars($r["project_id"]) . "</td>";
                                echo "<td>" . htmlspecialchars($r["project_name"]) . "</td>";
                                echo "<td>" . htmlspecialchars($r["client_name"]) . "</td>";
                                echo "</tr>";
                            }
                        }
                        ?>
                    </tbody>
                </table>
            </div>
        </div>

        <p class="w3-center w3-text-grey w3-small w3-margin-bottom">Daily Employee Work Report System &copy; <?php echo date("Y"); ?></p>
    </div>

    <script src="js/login.js"></script>

    <?php mysqli_close($con); ?>
    <script>
        $(document).ready(function () {
            $("#projTable").DataTable({ order: [], pageLength: 10 });
        });
    </script>
</body>
</html>
