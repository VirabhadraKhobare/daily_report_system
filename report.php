<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>Daily Employee Report</title>
</head>
<body>
    <h2>Daily Employee Work Report</h2>

    <div id="status-box" style="margin-bottom: 12px; font-weight: bold;"></div>

    <div id="reportSection">
        <label>Employee ID:</label><br>
        <input type="text" id="employee_id" placeholder="e.g.EMP01"><br><br>

        <label>Project ID:</label><br>
        <input type="text" id="project_id" placeholder="e.g.PROJ101"><br><br>

        <label>Activity:</label><br>
        <input type="text" id="activity_name" placeholder="e.g.API Development"><br><br>

        <label>Particular (Work Details):</label><br>
        <textarea id="particular" rows="3"></textarea><br><br>

        <label>Work % (0.1% to 100%):</label><br>
        <input type="number" id="work_percent" step="0.1" min="0.1" max="100"><br><br>

        <label>From Date &amp; Time:</label><br>
        <input type="datetime-local" id="date_from"><br><br>

        <label>To Date &amp; Time:</label><br>
        <input type="datetime-local" id="date_to"><br><br>

        <button type="button" id="saveBtn">Save Report</button>
    </div>

    <hr>

    <h3>Saved Reports</h3>
    <table border="1" cellpadding="8" cellspacing="0">
        <thead>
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
        </thead>
        <tbody id="reportTableBody">
            <!-- Rows are rendered dynamically by js/report.js -->
        </tbody>
    </table>

    <script src="js/report.js"></script>
</body>
</html>