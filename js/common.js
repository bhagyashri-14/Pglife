window.addEventListener("load", function () {

    /* ================= LOGIN ================= */
    var login_form = document.getElementById("login-form");
    if (login_form) {
        login_form.addEventListener("submit", function (event) {
            var XHR = new XMLHttpRequest();
            var form_data = new FormData(login_form);

            XHR.addEventListener("load", login_success);
            XHR.addEventListener("error", on_error);

            XHR.open("POST", "api/login_submit.php");
            XHR.send(form_data);

            document.getElementById("loading").style.display = 'block';
            event.preventDefault();
        });
    }

});

/* ================= LOGIN SUCCESS ================= */
var login_success = function (event) {
    document.getElementById("loading").style.display = 'none';

    var response = JSON.parse(event.target.responseText);
    if (response.success) {
        location.reload();
    } else {
        alert(response.message || "Login failed");
    }
};

/* ================= ERROR HANDLER ================= */
var on_error = function () {
    document.getElementById("loading").style.display = 'none';
    alert("Oops! Something went wrong.");
};
