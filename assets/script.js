
function konfirmasiHapus() {
    return confirm("Yakin ingin menghapus data ini?");
}

document.addEventListener("DOMContentLoaded", function () {

    const loginForm = document.getElementById("loginForm");

    if (loginForm) {
        loginForm.addEventListener("submit", function (event) {
            const username = document.getElementById("username").value.trim();
            const password = document.getElementById("password").value.trim();

            if (username === "" || password === "") {
                event.preventDefault();
                alert("Username dan password harus diisi!");
            }
        });
    }

    const logout = document.querySelector(".dashboard-logout");

    if (logout) {
        logout.addEventListener("click", function (event) {
            const yakin = confirm("Apakah kamu yakin ingin logout?");

            if (!yakin) {
                event.preventDefault();
            }
        });
    }

});