$(document).ready(function () {
    get_reports();
});

function validate_and_save_report() {
    const reportId     = document.getElementById("reportid");
    const employeeId   = document.getElementById("employee_id");
    const projectId    = document.getElementById("project_id");
    const activityName = document.getElementById("activity_name");
    const particular   = document.getElementById("particular");
    const workPercent  = document.getElementById("work_percent");
    const dateFrom     = document.getElementById("date_from");
    const dateTo       = document.getElementById("date_to");

    if (employeeId.value.trim() === "") {
        alert("Please select Employee ID.");
        employeeId.focus();
        return;
    }
    if (projectId.value.trim() === "") {
        alert("Please select Project ID.");
        projectId.focus();
        return;
    }
    if (activityName.value.trim() === "") {
        alert("Activity is required.");
        activityName.focus();
        return;
    }
    if (particular.value.trim() === "") {
        alert("Particular is required.");
        particular.focus();
        return;
    }

    const pct = parseFloat(workPercent.value);
    if (isNaN(pct) || pct < 0.1 || pct > 100) {
        alert("Work % must be between 0.1% and 100%.");
        workPercent.focus();
        return;
    }

    if (dateFrom.value.trim() === "" || dateTo.value.trim() === "") {
        alert("From Date & Time and To Date & Time are required.");
        dateFrom.focus();
        return;
    }

    if (new Date(dateTo.value).getTime() <= new Date(dateFrom.value).getTime()) {
        alert("To Date & Time must be greater than From Date & Time.");
        dateTo.focus();
        return;
    }

    $.ajax({
        type: 'post',
        url: 'dal/dal_report.php',
        data: {
            save_report: 'save_report',
            reportId: reportId.value,
            employee_id: employeeId.value.trim(),
            project_id: projectId.value.trim(),
            activity_name: activityName.value.trim(),
            particular: particular.value.trim(),
            work_percent: pct,
            date_from: dateFrom.value.trim(),
            date_to: dateTo.value.trim()
        },
        success: function (response) {
            var res = response.trim();
            if (res === "warning") {
                alert("Warning: Duplicate time period found. Existing record updated.");
                clear_modal_controls();
                location.reload();
            } else if (res === "overlap") {
                alert("You cannot add another task in an overlapping time period.");
            } else if (res === "1") {
                alert("Record saved successfully.");
                clear_modal_controls();
                location.reload();
            } else {
                alert("Error saving report.");
            }
        }
    });
}

function get_reports() {
    $.ajax({
        type: 'post',
        url: 'dal/dal_report.php',
        data: { get_reports: 'get_reports' },
        success: function (response) {
            if (response != '') {
                document.getElementById('documentTableWrapper').innerHTML = response;
                $('#documentTable').DataTable({ responsive: true });
            }
        }
    });
}

function edit_report(id) {
    document.getElementById("reportid").value      = document.getElementById("rep_id_" + id).innerHTML;
    document.getElementById("employee_id").value   = document.getElementById("rep_emp_" + id).innerHTML;
    document.getElementById("project_id").value    = document.getElementById("rep_proj_" + id).innerHTML;
    document.getElementById("activity_name").value = document.getElementById("rep_act_" + id).innerHTML;
    document.getElementById("particular").value    = document.getElementById("rep_part_" + id).innerHTML;
    document.getElementById("work_percent").value  = document.getElementById("rep_pct_" + id).getAttribute("data-val");

    var fromStr = document.getElementById("rep_from_" + id).innerHTML.replace(" ", "T").substring(0, 16);
    var toStr   = document.getElementById("rep_to_" + id).innerHTML.replace(" ", "T").substring(0, 16);
    document.getElementById("date_from").value = fromStr;
    document.getElementById("date_to").value   = toStr;

    document.getElementById('modal').style.display = 'block';
}

function clear_modal_controls() {
    document.getElementById('modal').style.display = 'none';
    document.getElementById("reportid").value      = 0;
    document.getElementById("employee_id").value   = "";
    document.getElementById("project_id").value    = "";
    document.getElementById("activity_name").value = "";
    document.getElementById("particular").value    = "";
    document.getElementById("work_percent").value  = "";
    document.getElementById("date_from").value     = "";
    document.getElementById("date_to").value       = "";
}