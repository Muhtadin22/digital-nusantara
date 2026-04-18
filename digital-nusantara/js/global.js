/**
 * GLOBAL JAVASCRIPT - PT. Digital Nusantara
 * Berisi skrip untuk interaktivitas UI secara global (berlaku di semua halaman).
 */

document.addEventListener("DOMContentLoaded", function () {
    
    // 1. NAVBAR SCROLL EFFECT (Glassmorphism & Shrink)
    // Membuat header mengecil dan transparan saat user men-scroll ke bawah
    const mainNav = document.getElementById("mainNav");
    const navbar = mainNav.querySelector(".navbar");

    window.addEventListener("scroll", function () {
        if (window.scrollY > 50) {
            // Jika scroll lebih dari 50px ke bawah
            navbar.classList.add("navbar-scrolled");
        } else {
            // Jika kembali ke paling atas
            navbar.classList.remove("navbar-scrolled");
        }
    });

    // 2. AUTO-CLOSE MOBILE MENU
    // Menutup menu hamburger secara otomatis saat layar diperlebar (Desktop)
    // Mencegah bug visual menu terbuka saat rotasi layar HP ke Landscape
    const navbarCollapse = document.getElementById("navbarNav");
    const bsCollapse = new bootstrap.Collapse(navbarCollapse, {
        toggle: false
    });

    window.addEventListener('resize', function() {
        if (window.innerWidth >= 992) { // 992px adalah breakpoint lg di Bootstrap
            if (navbarCollapse.classList.contains('show')) {
                bsCollapse.hide();
            }
        }
    });

    // 3. OPTIONAL: INIT TOOLTIPS/POPOVERS BOOTSTRAP (Jika nanti digunakan)
    const tooltipTriggerList = [].slice.call(document.querySelectorAll('[data-bs-toggle="tooltip"]'))
    const tooltipList = tooltipTriggerList.map(function (tooltipTriggerEl) {
        return new bootstrap.Tooltip(tooltipTriggerEl)
    });

    console.log("Enterprise Global UI Scripts Loaded Successfully 🚀");
});