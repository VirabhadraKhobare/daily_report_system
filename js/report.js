// Client-side list storing saved reports in browser memory
var reportsList = [];

window.onload = function () {
    var saveBtn     = document.getElementById("saveBtn");
    var workPercent = document.getElementById("work_percent");
    var dateTo      = document.getElementById("date_to");

    if (workPercent) {
        workPercent.onblur = checkWorkPercent;
    }

    if (dateTo) {
        dateTo.onchange = checkDateRange;
    }

    if (saveBtn) {
        saveBtn.onclick = onSubmit;
    }

    renderTable();
};

// Sanitize text before printing into HTML table (prevents HTML/script injection)
function sanitizeText(text) {
    return String(text)
        .replace(/&/g, "&amp;")
        .replace(/</g, "&lt;")
        .replace(/>/g, "&gt;")
        .replace(/"/g, "&quot;")
        .replace(/'/g, "&#039;");
}

function formatDateTime(dt) {
    return dt.replace("T", " ");
}

function checkWorkPercent() {
    var val = document.getElementById("work_percent").value.trim();
    if (val === "") {
        return false;
    }
    var num = parseFloat(val);
    if (isNaN(num) || num < 0.1 || num > 100) {
        showMessage("red", "Work % must be between 0.1% and 100%.");
        return false;
    }
    showMessage("", "");
    return true;
}

function checkDateRange() {
    var fromVal = document.getElementById("date_from").value.trim();
    var toVal   = document.getElementById("date_to").value.trim();

    if (fromVal === "" || toVal === "") {
        return false;
    }

    var fromTime = new Date(fromVal).getTime();
    var toTime   = new Date(toVal).getTime();

    if (toTime <= fromTime) {
        showMessage("red", "To Date & Time must be greater than From Date & Time.");
        return false;
    }
    showMessage("", "");
    return true;
}

function onSubmit() {
    // 1. Read and sanitize (trim) inputs
    var employeeId   = document.getElementById("employee_id").value.trim();
    var projectId    = document.getElementById("project_id").value.trim();
    var activityName = document.getElementById("activity_name").value.trim();
    var particular   = document.getElementById("particular").value.trim();
    var workPercent  = document.getElementById("work_percent").value.trim();
    var dateFrom     = document.getElementById("date_from").value.trim();
    var dateTo       = document.getElementById("date_to").value.trim();

    // 2. Client-side required and range validations
    if (employeeId === "" || projectId === "" || activityName === "" || particular === "") {
        showMessage("red", "Please fill in all fields.");
        return;
    }

    if (!checkWorkPercent()) {
        if (workPercent === "") {
            showMessage("red", "Please enter Work % between 0.1% and 100%.");
        }
        return;
    }

    if (dateFrom === "" || dateTo === "") {
        showMessage("red", "Please select both From Date & Time and To Date & Time.");
        return;
    }

    if (!checkDateRange()) {
        return;
    }

    var percentNum  = parseFloat(workPercent);
    var newFromTime = new Date(dateFrom).getTime();
    var newToTime   = new Date(dateTo).getTime();

    // 3. Exact duplicate check (Employee ID + Project ID + same From & To date-time) -> Warning & Update
    for (var i = 0; i < reportsList.length; i++) {
        var row = reportsList[i];
        var sameEmp  = row.employee_id.toLowerCase() === employeeId.toLowerCase();
        var sameProj = row.project_id.toLowerCase() === projectId.toLowerCase();

        if (sameEmp && sameProj && row.date_from === dateFrom && row.date_to === dateTo) {
            reportsList[i].activity_name = activityName;
            reportsList[i].particular    = particular;
            reportsList[i].work_percent  = percentNum;

            renderTable();
            showMessage(
                "orange",
                "Warning: Duplicate period found for Employee ID " + employeeId + " on Project " + projectId + ". Existing record updated."
            );
            return;
        }
    }

    // 4. Time-span overlap check (e.g. 09:00 AM - 11:00 AM blocks 10:00 AM - 11:00 AM)
    for (var j = 0; j < reportsList.length; j++) {
        var existing = reportsList[j];
        var matchEmp  = existing.employee_id.toLowerCase() === employeeId.toLowerCase();
        var matchProj = existing.project_id.toLowerCase() === projectId.toLowerCase();

        if (matchEmp && matchProj) {
            var oldFromTime = new Date(existing.date_from).getTime();
            var oldToTime   = new Date(existing.date_to).getTime();

            if (oldFromTime < newToTime && oldToTime > newFromTime) {
                showMessage("red", "You cannot add another task in an overlapping time period.");
                return;
            }
        }
    }

    // 5. Add new record to client-side list and update table
    var nextId = reportsList.length > 0 ? reportsList[0].id + 1 : 1;

    var newRow = {
        id: nextId,
        employee_id: employeeId,
        project_id: projectId,
        activity_name: activityName,
        particular: particular,
        work_percent: percentNum,
        date_from: dateFrom,
        date_to: dateTo
    };

    reportsList.unshift(newRow);
    renderTable();
    clearInputs();
    showMessage("green", "Report saved successfully for Employee ID: " + employeeId);
}

function renderTable() {
    var tbody = document.getElementById("reportTableBody");
    if (!tbody) return;

    if (reportsList.length === 0) {
        tbody.innerHTML = "<tr><td colspan='8'>No data found.</td></tr>";
        return;
    }

    var html = "";
    for (var i = 0; i < reportsList.length; i++) {
        var r = reportsList[i];
        html += "<tr>";
        html += "<td>" + r.id + "</td>";
        html += "<td>" + sanitizeText(r.employee_id) + "</td>";
        html += "<td>" + sanitizeText(r.project_id) + "</td>";
        html += "<td>" + sanitizeText(r.activity_name) + "</td>";
        html += "<td>" + sanitizeText(r.particular) + "</td>";
        html += "<td>" + sanitizeText(r.work_percent) + "%</td>";
        html += "<td>" + sanitizeText(formatDateTime(r.date_from)) + "</td>";
        html += "<td>" + sanitizeText(formatDateTime(r.date_to)) + "</td>";
        html += "</tr>";
    }

    tbody.innerHTML = html;
}

function showMessage(color, text) {
    var box = document.getElementById("status-box");
    box.style.color = color;
    box.innerHTML = text;
}

function clearInputs() {
    document.getElementById("employee_id").value = "";
    document.getElementById("project_id").value = "";
    document.getElementById("activity_name").value = "";
    document.getElementById("particular").value = "";
    document.getElementById("work_percent").value = "";
    document.getElementById("date_from").value = "";
    document.getElementById("date_to").value = "";
}