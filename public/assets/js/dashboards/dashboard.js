document.addEventListener("DOMContentLoaded", function () {

    // Semua chart dinonaktifkan karena tidak digunakan
    // Tidak ada document.querySelector("#profit")
    // Tidak ada document.querySelector("#test")
    // Tidak ada document.querySelector("#grade")

    // Toaster Js (aman dari error)
    setTimeout(() => {
        const toast = document.getElementById('dismiss-toast');
        if (toast) {
            toast.classList.add('hs-removing');
            toast.classList.remove('show-toast');
            setTimeout(() => {
                toast.remove();
            }, 300);
        }
    }, 5000);

    setTimeout(() => {
        const toast = document.getElementById('dismiss-toast');
        if (toast) {
            toast.classList.add('show-toast');
        }
    }, 1000);

});
