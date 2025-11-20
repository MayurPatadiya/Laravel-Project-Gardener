// --------------------------------------------
// GLOBAL SWEET ALERT HELPERS
// --------------------------------------------

// Toast Mixin
const Toast = Swal.mixin({
    toast: true,
    position: "top-end",
    showConfirmButton: false,
    timer: 2000,
    timerProgressBar: true,
});

// --------------------------------------------
// 1) TOAST: Success
// --------------------------------------------
function successMsg(message) {
    Toast.fire({
        icon: "success",
        title: message,
    });
}

// --------------------------------------------
// 2) TOAST: Error
// --------------------------------------------
function errorMsg(message) {
    Toast.fire({
        icon: "error",
        title: message,
    });
}

// --------------------------------------------
// 3) ALERT: Simple popup
// --------------------------------------------
function alertBox(title, message, icon = "info") {
    Swal.fire({
        title: title,
        text: message,
        icon: icon,
    });
}

// --------------------------------------------
// 4) Confirm Dialog (reusable)
// callback() will run if confirmed
// --------------------------------------------
function confirmBox(message, callback) {
    Swal.fire({
        title: "Are you sure?",
        text: message,
        icon: "warning",
        showCancelButton: true,
        confirmButtonColor: "#3085d6",
        cancelButtonColor: "#d33",
        confirmButtonText: "Yes, continue",
    }).then((result) => {
        if (result.isConfirmed) callback();
    });
}

// --------------------------------------------
// 5) Open modal with HTML content
// Pass HTML string | loaded partial view
// --------------------------------------------
function showHtmlModal(html, title = "Details") {
    Swal.fire({
        title: title,
        html: html,
        width: "700px",
        showCancelButton: false,
    });
}

// --------------------------------------------
// 6) FORM MODAL (AJAX submit inside Swal)
// Loads a form via URL (GET)
// Submits using AJAX (POST)
// --------------------------------------------
function openFormModal(url, title, onSuccess = null) {
    $.get(url, function (html) {
        Swal.fire({
            title: title,
            html: html,
            width: "700px",
            showCancelButton: true,
            confirmButtonText: "Save",
            focusConfirm: false,
            preConfirm: () => {
                let form = $("#swalForm"); // form id inside modal
                let formData = new FormData(form[0]);

                return $.ajax({
                    url: form.attr("action"),
                    method: "POST",
                    data: formData,
                    processData: false,
                    contentType: false,
                })
                    .then((res) => {
                        if (res.status === "success") {
                            successMsg(res.message);
                            if (typeof onSuccess === "function") onSuccess(res);
                            return true;
                        } else {
                            errorMsg(res.message);
                            return false;
                        }
                    })
                    .catch(() => {
                        errorMsg("Server error");
                        return false;
                    });
            },
        });
    });
}
