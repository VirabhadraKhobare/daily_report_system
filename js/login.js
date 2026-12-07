function onLoginClick() {
    var username = document.getElementById("username").value.trim();
    var password = document.getElementById("password").value.trim();

    if (username === "") {
        showLoginMessage("w3-text-red", "Please enter Employee ID or Username.");
        document.getElementById("username").focus();
        return;
    }

    if (password === "") {
        showLoginMessage("w3-text-red", "Please enter Password.");
        document.getElementById("password").focus();
        return;
    }

    showLoginMessage("w3-text-blue", "Checking credentials...");

    var formData = new FormData();
    formData.append("action", "login");
    formData.append("username", username);
    formData.append("password", password);

    fetch("dal/dal_login.php", {
        method: "POST",
        body: formData
    })
    .then(function (response) {
        return response.json();
    })
    .then(function (data) {
        if (data.status === "success") {
            showLoginMessage("w3-text-green", data.message);
            setTimeout(function () {
                window.location.href = data.redirect;
            }, 600);
        } else {
            showLoginMessage("w3-text-red", data.message);
        }
    })
    .catch(function () {
        showLoginMessage("w3-text-red", "Server connection error.");
    });
}

function onLogoutClick() {
    var formData = new FormData();
    formData.append("action", "logout");

    fetch("dal/dal_login.php", {
        method: "POST",
        body: formData
    })
    .then(function (response) {
        return response.json();
    })
    .then(function (data) {
        if (data.status === "success") {
            window.location.href = "login.php";
        }
    })
    .catch(function () {
        window.location.href = "login.php";
    });
}

function showLoginMessage(colorClass, text) {
    var box = document.getElementById("status-box");
    box.className = "w3-panel w3-white w3-border w3-round " + colorClass;
    box.innerHTML = text;
}