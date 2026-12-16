$(document).ready(function () {
    get_employees();
});

function open_employee_modal() {
    clear_modal_controls();
    $.ajax({
        type: 'post',
        url: 'dal/dal_employee.php',
        data: { get_next_emp_id: 'get_next_emp_id' },
        success: function (nextId) {
            document.getElementById("employee_id").value = nextId.trim();
            document.getElementById('modal').style.display = 'block';
        }
    });
}

function validate_and_save_employee() {
    const mode            = document.getElementById("editMode");
    const employeeId      = document.getElementById("employee_id");
    const employeeName    = document.getElementById("employee_name");
    const password        = document.getElementById("password");
    const confirmPassword = document.getElementById("confirmPassword");
    const isActive        = document.getElementById("isActive");

    const empVal = employeeId.value.trim().toUpperCase();
    if (!/^EMP\d{3,}$/.test(empVal)) {
        alert("Employee ID must follow format EMP001, EMP002, etc.");
        employeeId.focus();
        return;
    }

    if (employeeName.value.trim() === "") {
        alert("Employee Name is required.");
        employeeName.focus();
        return;
    }

    if (password.value.trim() === "") {
        alert("Password is required.");
        password.focus();
        return;
    }

    if (password.value !== confirmPassword.value) {
        alert("Passwords do not match.");
        confirmPassword.focus();
        return;
    }

    const isActiveValue = isActive.checked ? 1 : 0;

    $.ajax({
        type: 'post',
        url: 'dal/dal_employee.php',
        data: {
            save_employee: 'save_employee',
            mode: mode.value,
            employee_id: empVal,
            employee_name: employeeName.value.trim(),
            password: password.value.trim(),
            isActive: isActiveValue
        },
        success: function (response) {
            var res = response.trim();
            if (res === "duplicate") {
                alert("Employee ID already exists.");
            } else if (res === "duplicate_name") {
                alert("Employee Name already exists. Please use a unique name.");
            } else if (res === "1") {
                alert("Record saved successfully.");
                clear_modal_controls();
                location.reload();
            } else {
                alert("Error saving employee record.");
            }
        }
    });
}

function get_employees() {
    $.ajax({
        type: 'post',
        url: 'dal/dal_employee.php',
        data: { get_employees: 'get_employees' },
        success: function (response) {
            if (response != '') {
                document.getElementById('documentTableWrapper').innerHTML = response;
                $('#documentTable').DataTable({ responsive: true });
            }
        }
    });
}

function edit_employee(id) {
    document.getElementById("editMode").value        = 2;
    document.getElementById("employee_id").value     = document.getElementById("emp_id_" + id).innerHTML;
    document.getElementById("employee_id").readOnly  = true;
    document.getElementById("employee_name").value   = document.getElementById("emp_name_" + id).innerHTML;
    document.getElementById("password").value        = document.getElementById("emp_pass_" + id).innerHTML;
    document.getElementById("confirmPassword").value = document.getElementById("emp_pass_" + id).innerHTML;
    document.getElementById("isActive").checked      = (document.getElementById("emp_active_" + id).getAttribute("data-val") == "1");

    document.getElementById('modal').style.display = 'block';
}

function clear_modal_controls() {
    document.getElementById('modal').style.display   = 'none';
    document.getElementById("editMode").value        = 1;
    document.getElementById("employee_id").value     = "";
    document.getElementById("employee_id").readOnly  = false;
    document.getElementById("employee_name").value   = "";
    document.getElementById("password").value        = "";
    document.getElementById("confirmPassword").value = "";
    document.getElementById("isActive").checked      = true;
}