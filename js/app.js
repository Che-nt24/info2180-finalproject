// Dolphin CRM - all page loads and form submits are done with fetch (no page refresh)

var passwordRegex = /^(?=.*\d)(?=.*[a-zA-Z])(?=.*[A-Z]).{8,}$/;

window.addEventListener("hashchange", loadPage);
document.addEventListener("DOMContentLoaded", loadPage);

// reloads the login screen or the main layout (used after login/logout)
function loadApp() {
    fetch("views/app.php")
        .then(function (res) { return res.text(); })
        .then(function (html) {
            document.getElementById("app").innerHTML = html;
            loadPage();
        });
}

// works out which page to show from the url hash e.g. #dashboard
function loadPage(onLoaded) {
    var content = document.getElementById("content");
    if (!content) return; // not logged in

    var hash = window.location.hash;
    var url = "";
    var nav = "";

    if (hash == "" || hash == "#dashboard") {
        url = "views/dashboard.php";
        nav = "dashboard";
    } else if (hash == "#new-contact") {
        url = "views/new_contact.php";
        nav = "new-contact";
    } else if (hash == "#users") {
        url = "views/users.php";
        nav = "users";
    } else if (hash == "#new-user") {
        url = "views/new_user.php";
        nav = "users";
    } else if (hash.startsWith("#contact/")) {
        var id = parseInt(hash.split("/")[1]);
        url = "views/contact.php?id=" + id;
        nav = "dashboard";
    } else {
        content.innerHTML = '<div class="alert alert-error">Page not found. <a href="#dashboard">Go back</a></div>';
        return;
    }

    fetch(url)
        .then(function (res) {
            if (res.status == 401) {
                loadApp(); // session ran out
                return null;
            }
            return res.text();
        })
        .then(function (html) {
            if (html === null) return;
            content.innerHTML = html;
            highlightNav(nav);
            if (typeof onLoaded === "function") onLoaded();
        })
        .catch(function () {
            content.innerHTML = '<div class="alert alert-error">Could not load the page.</div>';
        });
}

function highlightNav(name) {
    var links = document.querySelectorAll(".sidebar a[data-nav]");
    for (var i = 0; i < links.length; i++) {
        if (links[i].dataset.nav == name) {
            links[i].classList.add("active");
        } else {
            links[i].classList.remove("active");
        }
    }
}

// sends a POST and gives back the json (plus the status code)
function postData(url, data) {
    var res;
    return fetch(url, { method: "POST", body: data })
        .then(function (response) {
            res = response;
            return response.json();
        })
        .then(function (json) {
            json.status = res.status;
            return json;
        })
        .catch(function () {
            return { success: false, message: "Something went wrong, try again." };
        });
}


// ---------- forms ----------

document.addEventListener("submit", function (e) {
    var form = e.target;
    if (!form.dataset.api) return;
    e.preventDefault();

    clearErrors(form);

    var errors = checkForm(form);
    if (Object.keys(errors).length > 0) {
        showErrors(form, errors);
        showMessage(form, "Please fix the errors below.", "error");
        return;
    }

    var btn = form.querySelector("button[type=submit]");
    btn.disabled = true;

    postData(form.dataset.api, new FormData(form)).then(function (result) {
        btn.disabled = false;

        if (result.status == 401 && form.dataset.api != "api/login.php") {
            loadApp();
            return;
        }

        if (!result.success) {
            showErrors(form, result.errors || {});
            showMessage(form, result.message, "error");
            return;
        }

        if (form.dataset.onSuccess == "app") {
            // just logged in
            history.replaceState(null, "", "#dashboard");
            loadApp();
        } else if (form.dataset.onSuccess == "reload") {
            // added a note, redraw the contact page and show confirmation
            loadPage(function () {
                showFeedback(result.message, "success");
            });
        } else {
            form.reset();
            showMessage(form, result.message, "success");
        }
    });
});

// quick checks before sending (php checks everything again)
function checkForm(form) {
    var errors = {};
    var required = form.querySelectorAll("input[required], textarea[required]");

    for (var i = 0; i < required.length; i++) {
        if (required[i].value.trim() == "") {
            errors[required[i].name] = "This field is required.";
        }
    }

    var email = form.elements["email"];
    if (email && email.value.trim() != "" && !email.checkValidity()) {
        errors.email = "Enter a valid email address.";
    }

    var password = form.elements["password"];
    if (form.dataset.api == "api/add_user.php" && password.value != "" && !passwordRegex.test(password.value)) {
        errors.password = "Password must be at least 8 characters and include a number, a lowercase letter and a capital letter.";
    }
    
    var phone = form.elements["telephone"];
	if (phone && phone.value.trim() != "") {
    	  var digits = phone.value.replace(/\D/g, "") .length;
          if (!/^[0-9+\-()]{7,32}$/.test(phone.value.trim()) || digits < 7 || digits > 15) {
       		 errors.telephone = "Enter a valid telephone number, e.g. 876-999-9999.";
          }
    }  

    return errors;
}

function showMessage(form, text, type) {
    var box = form.querySelector(".form-alert");
    box.textContent = text;
    box.className = "form-alert alert alert-" + type;
    box.hidden = false;
}

function showErrors(form, errors) {
    for (var field in errors) {
        var spot = form.querySelector('[data-error-for="' + field + '"]');
        if (spot) spot.textContent = errors[field];
        if (form.elements[field]) form.elements[field].classList.add("invalid");
    }
}

function clearErrors(form) {
    var spots = form.querySelectorAll(".field-error");
    for (var i = 0; i < spots.length; i++) spots[i].textContent = "";

    var bad = form.querySelectorAll(".invalid");
    for (var j = 0; j < bad.length; j++) bad[j].classList.remove("invalid");

    form.querySelector(".form-alert").hidden = true;
}


// ---------- buttons and links ----------

document.addEventListener("click", function (e) {
    var filterBtn = e.target.closest("[data-filter]");
    if (filterBtn) {
        filterContacts(filterBtn);
        return;
    }

    var btn = e.target.closest("[data-action]");
    if (!btn) return;
    e.preventDefault();

    var action = btn.dataset.action;

    if (action == "logout") {
        postData("api/logout.php", new FormData()).then(function () {
            history.replaceState(null, "", window.location.pathname);
            loadApp();
        });
    } else if (action == "assign") {
        contactAction(btn, "api/assign_contact.php");
    } else if (action == "switch-type") {
        contactAction(btn, "api/switch_type.php");
    }
});

function filterContacts(btn) {
    var buttons = document.querySelectorAll("[data-filter]");
    for (var i = 0; i < buttons.length; i++) buttons[i].classList.remove("active");
    btn.classList.add("active");

    fetch("views/contacts_table.php?filter=" + btn.dataset.filter)
        .then(function (res) {
            if (res.status == 401) {
                loadApp();
                return null;
            }
            return res.text();
        })
        .then(function (html) {
            if (html !== null) document.getElementById("contacts-table").innerHTML = html;
        });
}

// "Assign to me" and "Switch to ..." buttons on the contact page
function contactAction(btn, url) {
    var data = new FormData();
    data.append("id", btn.dataset.id);
    btn.disabled = true;

    postData(url, data).then(function (result) {
        if (result.status == 401) {
            loadApp();
            return;
        }
        if (!result.success) {
            btn.disabled = false;
            showFeedback(result.message, "error");
            return;
        }
        // reload the page so the new type/assignee/updated date shows
        fetch("views/contact.php?id=" + btn.dataset.id)
            .then(function (res) {
                if (res.status == 401) {
                    loadApp();
                    return null;
                }
                return res.text();
            })
            .then(function (html) {
                if (html === null) return;
                document.getElementById("content").innerHTML = html;
                showFeedback(result.message, "success");
            });
    });
}

function showFeedback(text, type) {
    var box = document.querySelector(".action-feedback");
    if (!box) return;
    box.textContent = text;
    box.className = "action-feedback alert alert-" + type;
    box.hidden = false;
}
