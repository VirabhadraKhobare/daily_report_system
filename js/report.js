window.onload = function () {
    var saveBtn = document.getElementById("saveBtn");
    var workPercent = document.getElementById("work_percent");
    var dateTo = document.getElementById("date_to");

    if (workPercent) {
        workPercent.onblur = checkWorkPercent;
    }
    if (dateTo) {
        dateTo.onchange = checkDateRange;
    }
    if (saveBtn) {
        saveBtn.onclick = onSubmit;
    }
};

function checkWorkPercent() {
    var input = document.getElementById("work_percent");
    var val   = input.value.trim();

    if (val === "") {
        return false;
        showMessage("w3-text-red", "Work % is required.");
    }

    var num = parseFloat(val);
    var min = parseFloat(input.min);
    var max = parseFloat(input.max);

    if (isNaN(num) || num < min || num > max) {
        showMessage("w3-text-red", "Work % must be between " + min + "% and " + max + "%.");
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

    if (new Date(toVal).getTime() <= new Date(fromVal).getTime()) {
        showMessage("w3-text-red", "To Date & Time must be greater than From Date & Time.");
        return false;
    }

    showMessage("", "");
    return true;
}

function onSubmit() {
    var section  = document.getElementById("reportSection");
    var controls = section.querySelectorAll("input, select, textarea");
    var formData = new FormData();

    // 1. Dynamically read, trim, and check every field inside #reportSection
    for (var i = 0; i < controls.length; i++) {
        var field = controls[i];
        var val   = field.value.trim();

        if (val === "") {
            showMessage("w3-text-red", "Please fill in all fields before saving.");
            field.focus();
            return;
        }

        formData.append(field.id, val);
    }

    // 2. Run range and date-order checks
    if (!checkWorkPercent() || !checkDateRange()) {
        return;
    }

    // 3. Send to report.php for MySQL duplicate/overlap validation and saving
    showMessage("w3-text-blue", "Saving...");

    fetch(window.location.href, {
        method: "POST",
        body: formData
    })
    .then(function (response) {
        return response.json();
    })
    .then(function (data) {
        if (data.status === "success") {
            showMessage("w3-text-green", data.message);
            setTimeout(function () {
                location.reload();
            }, 900);
        } else if (data.status === "warning") {
            showMessage("w3-text-orange", data.message);
            setTimeout(function () {
                location.reload();
            }, 1400);
        } else {
            showMessage("w3-text-red", data.message);
        }
    })
    .catch(function () {
        showMessage("w3-text-red", "Error connecting to server.");
    });
}

function showMessage(w3ColorClass, text) {
    var box = document.getElementById("status-box");
    box.className = "w3-panel w3-white w3-border w3-round " + w3ColorClass;
    box.innerHTML = text;
}