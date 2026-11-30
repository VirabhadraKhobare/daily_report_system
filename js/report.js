var testEmployees = [
    { id: "EMP01", name: "Rohan Deshmukh" },
    { id: "EMP02", name: "Sneha Kulkarni" },
    { id: "EMP03", name: "Amit Patil" },
    { id: "EMP04", name: "Pooja Joshi" }
];

window.onload = function () {
    var selectBox = document.getElementById("testEmployeeSelect");
    var empIdBox = document.getElementById("employee_id");
    var empNameBox = document.getElementById("employee_name");
    var form = document.getElementById("reportForm");
    var statusBox = document.getElementById("status-box");

    if (selectBox) {
        for (var i = 0; i < testEmployees.length; i++) {
            var opt = document.createElement("option");
            opt.value = testEmployees[i].id;
            opt.text = testEmployees[i].id + " - " + testEmployees[i].name;
            opt.setAttribute("data-name", testEmployees[i].name);
            selectBox.appendChild(opt);
        }

        selectBox.onchange = function () {
            var chosen = selectBox.options[selectBox.selectedIndex];
            if (chosen.value !== "") {
                empIdBox.value = chosen.value;
                empNameBox.value = chosen.getAttribute("data-name");
            }
        };
    }

    form.onsubmit = function (event) {
        event.preventDefault();

        statusBox.style.color = "black";
        statusBox.innerHTML = "Saving...";

        var formData = new FormData(form);

        fetch("report.php", {
            method: "POST",
            body: formData
        })
        .then(function (response) {
            return response.json();
        })
        .then(function (data) {
            var empResult = " (Saved Employee ID: " + data.employee_id + ", Name: " + data.employee_name + ")";

            if (data.status === "success") {
                statusBox.style.color = "green";
                statusBox.innerHTML = data.message + empResult;
                form.reset();
                setTimeout(function () {
                    location.reload();
                }, 1000);
            } else if (data.status === "warning") {
                statusBox.style.color = "orange";
                statusBox.innerHTML = data.message + empResult;
                setTimeout(function () {
                    location.reload();
                }, 1500);
            } else {
                statusBox.style.color = "red";
                statusBox.innerHTML = data.message + empResult;
            }
        })
        .catch(function () {
            statusBox.style.color = "red";
            statusBox.innerHTML = "Something went wrong while sending data.";
        });
    };
};