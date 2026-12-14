$(document).ready(function () {
    $(document).ajaxStart(function () {
        $("#imgLoading").show();
    }).ajaxStop(function () {
        $("#imgLoading").hide();
    });
});

function onLoginClick() {
    const username = document.getElementById("username");
    const password = document.getElementById("password");

    if (username.value.trim() === "") {
        alert("Username is required.");
        username.focus();
        return;
    }

    if (password.value.trim() === "") {
        alert("Password is required.");
        password.focus();
        return;
    }

    $.ajax({
        type: 'post',
        url: 'dal/dal_login.php',
        data: {
            login_user: 'login_user',
            username: username.value.trim(),
            password: password.value.trim()
        },
        success: function (response) {
            var res = response.trim();
            if (res === "admin") {
                window.location.href = "index.php";
            } else if (res === "user") {
                window.location.href = "report.php";
            } else if (res === "inactive") {
                alert("Your account is inactive. Please contact Admin.");
            } else {
                alert("Invalid Username or Password.");
            }
        }
    });
}

function onLogoutClick() {
    $.ajax({
        type: 'post',
        url: 'dal/dal_login.php',
        data: {
            logout_user: 'logout_user'
        },
        success: function () {
            window.location.href = "login.php";
        }
    });
}