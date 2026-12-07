window.onload = function () {
  if (typeof $ !== "undefined" && $.fn.DataTable) {
    $("#reportsTable").DataTable({
      order: [],
      pageLength: 10,
      lengthMenu: [5, 10, 25, 50],
    });
  }

  var workPercent = document.getElementById("work_percent");
  var dateTo = document.getElementById("date_to");

  if (workPercent) {
    workPercent.onblur = checkWorkPercent;
  }
  if (dateTo) {
    dateTo.onchange = checkDateRange;
  }

  var saveBtn = document.getElementById("saveBtn");
  if (saveBtn) {
    saveBtn.onclick = onSubmit;
  }
};

function checkWorkPercent() {
  var input = document.getElementById("work_percent");
  var val = input.value.trim();
  if (val === "") {
    return false;
  }

  var num = parseFloat(val);
  var min = parseFloat(input.min);
  var max = parseFloat(input.max);

  if (isNaN(num) || num < min || num > max) {
    showMessage("Work % must be between " + min + "% and " + max + "%.");
    return false;
  }
  return true;
}

function checkDateRange() {
  var fromVal = document.getElementById("date_from").value.trim();
  var toVal = document.getElementById("date_to").value.trim();
  if (fromVal === "" || toVal === "") {
    return false;
  }

  if (new Date(toVal).getTime() <= new Date(fromVal).getTime()) {
    showMessage("To Date & Time must be greater than From Date & Time.");
    return false;
  }
  return true;
}

function onSubmit() {
  var section = document.getElementById("reportSection");
  var controls = section.querySelectorAll("input, select, textarea");
  var formData = new FormData();

  for (var i = 0; i < controls.length; i++) {
    var field = controls[i];
    var val = field.value.trim();
    if (val === "") {
      showMessage("Please fill in all fields before saving.");
      field.focus();
      return;
    }
    formData.append(field.id, val);
  }

  if (!checkWorkPercent() || !checkDateRange()) {
    return;
  }

  showMessage("Saving...");

  fetch(window.location.href, {
    method: "POST",
    body: formData,
  })
    .then(function (response) {
      return response.json();
    })
    .then(function (data) {
      if (data.status === "success") {
        showMessage(data.message);
        setTimeout(function () {
          location.reload();
        }, 900);
      } else if (data.status === "warning") {
        showMessage(data.message);
        setTimeout(function () {
          location.reload();
        }, 1400);
      } else {
        showMessage(data.message);
      }
    })
    .catch(function () {
      showMessage("Error connecting to server.");
    });
}

function showMessage(text) {
  alert(text);
}
