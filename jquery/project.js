$(document).ready(function () {
    get_projects();
});

function open_project_modal() {
    clear_modal_controls();
    $.ajax({
        type: 'post',
        url: 'dal/dal_project.php',
        data: { get_next_proj_id: 'get_next_proj_id' },
        success: function (nextId) {
            document.getElementById("project_id").value = nextId.trim();
            document.getElementById('modal').style.display = 'block';
        }
    });
}

function validate_and_save_project() {
    const editId      = document.getElementById("editId");
    const projectId   = document.getElementById("project_id");
    const projectName = document.getElementById("project_name");
    const clientName  = document.getElementById("client_name");

    const projVal = projectId.value.trim().toUpperCase();
    if (!/^PROJ\d{3,}$/.test(projVal)) {
        alert("Project ID must follow format PROJ001, PROJ002, etc.");
        projectId.focus();
        return;
    }
    if (projectName.value.trim() === "") {
        alert("Project Name is required.");
        projectName.focus();
        return;
    }
    if (clientName.value.trim() === "") {
        alert("Client Name is required.");
        clientName.focus();
        return;
    }

    $.ajax({
        type: 'post',
        url: 'dal/dal_project.php',
        data: {
            save_project: 'save_project',
            editId: editId.value,
            project_id: projVal,
            project_name: projectName.value.trim(),
            client_name: clientName.value.trim()
        },
        success: function (response) {
            var res = response.trim();
            if (res === "duplicate") {
                alert("Project ID already exists.");
            } else if (res === "1") {
                alert("Record saved successfully.");
                clear_modal_controls();
                location.reload();
            } else {
                alert("Error saving project record.");
            }
        }
    });
}

function get_projects() {
    $.ajax({
        type: 'post',
        url: 'dal/dal_project.php',
        data: { get_projects: 'get_projects' },
        success: function (response) {
            if (response != '') {
                document.getElementById('documentTableWrapper').innerHTML = response;
                $('#documentTable').DataTable({ responsive: true });
            }
        }
    });
}

function edit_project(id) {
    document.getElementById("editId").value       = document.getElementById("id_" + id).innerHTML;
    document.getElementById("project_id").value   = document.getElementById("proj_id_" + id).innerHTML;
    document.getElementById("project_name").value = document.getElementById("proj_name_" + id).innerHTML;
    document.getElementById("client_name").value  = document.getElementById("client_name_" + id).innerHTML;
    document.getElementById('modal').style.display = 'block';
}

function clear_modal_controls() {
    document.getElementById('modal').style.display = 'none';
    document.getElementById("editId").value        = 0;
    document.getElementById("project_id").value    = "";
    document.getElementById("project_name").value  = "";
    document.getElementById("client_name").value   = "";
}