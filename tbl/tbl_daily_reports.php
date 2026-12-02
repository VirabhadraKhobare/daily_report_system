<?php
if (file_exists("dal/dal_db.php")) {
    include_once("dal/dal_db.php");
} else {
    include_once("../dal/dal_db.php");
}

$sql = "SELECT * FROM daily_reports ORDER BY id DESC";
$result = mysqli_query($con, $sql);
?>

<table border="1" cellpadding="8" cellspacing="0">
    <tr>
        <th>ID</th>
        <th>Employee ID</th>
        <th>Project ID</th>
        <th>Activity</th>
        <th>Particular</th>
        <th>Work %</th>
        <th>From Date &amp; Time</th>
        <th>To Date &amp; Time</th>
    </tr>
    <?php
    if ($result && mysqli_num_rows($result) > 0) {
        while ($r = mysqli_fetch_assoc($result)) {
            echo "<tr>";
            echo "<td>" . $r["id"] . "</td>";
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
        echo "<tr><td colspan='8'>No data found.</td></tr>";
    }
    ?>
</table>