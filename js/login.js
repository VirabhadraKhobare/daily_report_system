function onLoginClick() {
  var username = document.getElementById("username").value.trim();
  var password = document.getElementById("password").value.trim();

  if (username === "") {
    showLoginMessage("Please enter Employee ID or Username.");
    document.getElementById("username").focus();
    return;
  }

  if (password === "") {
    showLoginMessage("Please enter Password.");
    document.getElementById("password").focus();
    return;
  }

  showLoginMessage("Checking credentials...");

  var formData = new FormData();
  formData.append("action", "login");
  formData.append("username", username);
  formData.append("password", password);

  fetch("dal/dal_login.php", {
    method: "POST",
    body: formData,
  })
    .then(function (response) {
      return response.json();
    })
    .then(function (data) {
      if (data.status === "success") {
        showLoginMessage(data.message);
        window.location.href = "index.php";
      } else {
        showLoginMessage(data.message);
      }
    })
    .catch(function () {
      showLoginMessage("Server connection error.");
    });
}

function onLogoutClick() {
  var formData = new FormData();
  formData.append("action", "logout");

  fetch("dal/dal_login.php", {
    method: "POST",
    body: formData,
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

function showLoginMessage(text) {
  alert(text);
}
