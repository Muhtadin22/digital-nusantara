<?php
$page_title = "Home | PT. Digital Nusantara";
$page_css = "css/home.css"; 
include 'components/header.php';
?>

<section class="hero-section d-flex align-items-center position-relative">
    <div class="container position-relative z-index-1">
        <div class="row align-items-center">
            <div class="col-lg-6 text-center text-lg-start mb-5 mb-lg-0">
                
                <h1 class="display-4 fw-bolder mb-3 text-dark">
                    Transformasi Digital untuk <span class="text-primary">Masa Depan</span> Bisnis Anda
                </h1>
                <p class="lead text-secondary mb-4">
                    Kami membantu perusahaan merancang, mengembangkan, dan meluncurkan produk digital inovatif dengan teknologi terkini.
                </p>
                <div class="d-flex gap-3 justify-content-center justify-content-lg-start">
                    <a href="#cta" class="btn btn-primary btn-lg rounded-pill px-4 fw-semibold shadow-sm btn-hover">Pelajari Lebih Lanjut</a>
                    <a href="kontak.php" class="btn btn-outline-dark btn-lg rounded-pill px-4 fw-semibold btn-hover">Hubungi Kami</a>
                </div>
            </div>
            <div class="col-lg-6">
                <img src="assets/img/img1.jpg" alt="Ilustrasi Teknologi" class="img-fluid rounded-4 shadow-lg w-100" style="height: 400px; object-fit: cover;">
            </div>
        </div>
    </div>
</section>

<section class="py-4 py-md-5 bg-white">
    <div class="container py-4 py-md-5">
        <div class="row align-items-center">
            <div class="col-lg-6 mb-4 mb-lg-0">
                <img src="assets/img/img5.jpg" alt="Tentang Digital Nusantara" class="img-fluid rounded-4 w-100 shadow-sm" style="height: 350px; object-fit: cover;">
            </div>
            <div class="col-lg-6 ps-lg-5">
                <h6 class="text-primary fw-bold text-uppercase tracking-wide">Tentang Kami</h6>
                <h2 class="fw-bold mb-4">Siapa PT. Digital Nusantara?</h2>
                <p class="text-secondary mb-3">Kami adalah mitra teknologi terpercaya yang fokus pada penciptaan solusi digital cerdas. Sejak berdiri, kami telah membantu berbagai skala bisnis, dari startup hingga enterprise, untuk mendigitalisasi proses kerja mereka.</p>
                <p class="text-secondary mb-4"><strong>Nilai Kami:</strong> Inovasi Berkelanjutan, Integritas, dan Kualitas Tanpa Kompromi.</p>
                <a href="tentang.php" class="btn btn-link text-primary fw-bold text-decoration-none p-0 d-inline-flex align-items-center">
                    Baca Selengkapnya 
                    <svg width="1.2em" height="1.2em" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="ms-1"><line x1="5" y1="12" x2="19" y2="12"/><polyline points="12 5 19 12 12 19"/></svg>
                </a>
            </div>
        </div>
    </div>
</section>

<section class="py-4 py-md-5 bg-light">
    <div class="container py-4 py-md-5">
        <div class="text-center mb-5">
            <h6 class="text-primary fw-bold text-uppercase">Layanan Utama</h6>
            <h2 class="fw-bold">Apa yang Kami Lakukan</h2>
        </div>
        <div class="row g-4">
            <div class="col-md-4">
                <div class="card h-100 border-0 shadow-sm p-3 p-md-4 service-card rounded-4">
                    <div class="icon-box bg-primary bg-opacity-10 text-primary rounded-circle d-flex align-items-center justify-content-center mb-3 fs-3">
                        <svg  xmlns="http://www.w3.org/2000/svg" width="24" height="24"  
fill="#e4e4e4ff" viewBox="0 0 24 24" >
<path d="M9.71 16.29 5.41 12l4.3-4.29-1.42-1.42L2.59 12l5.7 5.71zm6 1.42 5.7-5.71-5.7-5.71-1.42 1.42 4.3 4.29-4.3 4.29z"></path>
</svg>
                    </div>
                    <h5 class="fw-bold">Web Development</h5>
                    <p class="text-secondary small">Pembuatan website responsif, cepat, dan aman menggunakan teknologi terbaru (Laravel, React, Node.js).</p>
                </div>
            </div>
            <div class="col-md-4">
                <div class="card h-100 border-0 shadow-sm p-3 p-md-4 service-card rounded-4">
                    <div class="icon-box bg-primary bg-opacity-10 text-primary rounded-circle d-flex align-items-center justify-content-center mb-3 fs-3">
                        <svg  xmlns="http://www.w3.org/2000/svg" width="24" height="24"  
fill="#f3f3f3ff" viewBox="0 0 24 24" >
<path d="M7 22h10c1.1 0 2-.9 2-2V4c0-1.1-.9-2-2-2H7c-1.1 0-2 .9-2 2v16c0 1.1.9 2 2 2M7 4h10v16H7z"></path><path d="M12 17a1 1 0 1 0 0 2 1 1 0 1 0 0-2"></path>
</svg>
                    </div>
                    <h5 class="fw-bold">Mobile App Development</h5>
                    <p class="text-secondary small">Aplikasi native dan cross-platform (iOS & Android) yang memberikan pengalaman pengguna terbaik.</p>
                </div>
            </div>
            <div class="col-md-4">
                <div class="card h-100 border-0 shadow-sm p-3 p-md-4 service-card rounded-4">
                    <div class="icon-box bg-primary bg-opacity-10 text-primary rounded-circle d-flex align-items-center justify-content-center mb-3 fs-3">
                        <svg  xmlns="http://www.w3.org/2000/svg" width="24" height="24"  
fill="#e9e9e9ff" viewBox="0 0 24 24" >
<path d="M7 7a1 1 0 1 0 0 2 1 1 0 1 0 0-2m6.5 1-3 4L9 10l-3 4h12z"></path><path d="M20.5 3h-17C2.67 3 2 3.67 2 4.5v12c0 .83.67 1.5 1.5 1.5H11v2H8v2h8v-2h-3v-2h7.5c.83 0 1.5-.67 1.5-1.5v-12c0-.83-.67-1.5-1.5-1.5M20 16H4V5h16z"></path>
</svg>
                    </div>
                    <h5 class="fw-bold">UI/UX Design</h5>
                    <p class="text-secondary small">Desain antarmuka yang intuitif dan berpusat pada pengguna untuk meningkatkan konversi produk Anda.</p>
                </div>
            </div>
        </div>
        <div class="text-center mt-5">
            <a href="layanan.php" class="btn btn-outline-primary rounded-pill px-4 fw-semibold">Lihat Semua Layanan</a>
        </div>
    </div>
</section>

<section class="py-4 py-md-5 bg-white">
    <div class="container py-4 py-md-5">
        <div class="row align-items-center">
            <div class="col-lg-5 mb-4 mb-lg-0">
                <h6 class="text-primary fw-bold text-uppercase">Keunggulan Kami</h6>
                <h2 class="fw-bold mb-4">Kenapa Memilih Kami?</h2>
                <p class="text-secondary">Kami tidak hanya sekadar menulis kode. Kami memastikan produk yang kami bangun memiliki nilai bisnis yang tinggi, scalable, dan aman.</p>
            </div>
            <div class="col-lg-7">
                <div class="row g-4">
                    <div class="col-sm-6">
                        <div class="d-flex align-items-start gap-3">
                            <div class="fs-2 text-primary">
                                <svg width="1em" height="1em" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M17 21v-2a4 4 0 0 0-4-4H5a4 4 0 0 0-4 4v2"/><circle cx="9" cy="7" r="4"/><path d="M23 21v-2a4 4 0 0 0-3-3.87"/><path d="M16 3.13a4 4 0 0 1 0 7.75"/></svg>
                            </div>
                            <div>
                                <h6 class="fw-bold mb-1">Tim Profesional</h6>
                                <p class="text-secondary small">Developer tersertifikasi dan berpengalaman.</p>
                            </div>
                        </div>
                    </div>
                    <div class="col-sm-6">
                        <div class="d-flex align-items-start gap-3">
                            <div class="fs-2 text-primary">
                                <svg width="1em" height="1em" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><circle cx="12" cy="8" r="7"/><polyline points="8.21 13.89 7 23 12 20 17 23 15.79 13.88"/></svg>
                            </div>
                            <div>
                                <h6 class="fw-bold mb-1">Pengalaman Luas</h6>
                                <p class="text-secondary small">Menangani 100+ proyek skala enterprise.</p>
                            </div>
                        </div>
                    </div>
                    <div class="col-sm-6">
                        <div class="d-flex align-items-start gap-3">
                            <div class="fs-2 text-primary">
                                <svg width="1em" height="1em" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="4" y="4" width="16" height="16" rx="2" ry="2"/><rect x="9" y="9" width="6" height="6"/><line x1="9" y1="1" x2="9" y2="4"/><line x1="15" y1="1" x2="15" y2="4"/><line x1="9" y1="20" x2="9" y2="23"/><line x1="15" y1="20" x2="15" y2="23"/><line x1="20" y1="9" x2="23" y2="9"/><line x1="20" y1="14" x2="23" y2="14"/><line x1="1" y1="9" x2="4" y2="9"/><line x1="1" y1="14" x2="4" y2="14"/></svg>
                            </div>
                            <div>
                                <h6 class="fw-bold mb-1">Teknologi Terbaru</h6>
                                <p class="text-secondary small">Selalu *up-to-date* dengan *tech-stack* modern.</p>
                            </div>
                        </div>
                    </div>
                    <div class="col-sm-6">
                        <div class="d-flex align-items-start gap-3">
                            <div class="fs-2 text-primary">
                                <svg width="1em" height="1em" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><line x1="12" y1="1" x2="12" y2="23"/><path d="M17 5H9.5a3.5 3.5 0 0 0 0 7h5a3.5 3.5 0 0 1 0 7H6"/></svg>
                            </div>
                            <div>
                                <h6 class="fw-bold mb-1">Harga Kompetitif</h6>
                                <p class="text-secondary small">Solusi premium dengan budget yang masuk akal.</p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>



<section class="py-4 py-md-5 bg-white">
    <div class="container py-4 py-md-5 text-center">
        <h6 class="text-primary fw-bold text-uppercase">Testimoni Klien</h6>
        <h2 class="fw-bold mb-5">Apa Kata Mereka?</h2>
        <div class="row justify-content-center">
            <div class="col-md-8">
                <div class="card bg-light border-0 rounded-4 p-3 p-md-4 p-lg-5">
                    <p class="fs-5 fst-italic text-secondary mb-4">"Kerja sama dengan Digital Nusantara sangat menyenangkan. Timnya solutif, hasil kerjanya rapi, dan aplikasi kami berjalan lancar tanpa kendala."</p>
                    <div class="d-flex align-items-center justify-content-center gap-3">
                        <div class="rounded-circle bg-primary text-white d-flex align-items-center justify-content-center fw-bold" style="width: 50px; height: 50px;">SM</div>
                        <div class="text-start">
                            <h6 class="fw-bold mb-0">SABILUL MUHTADIN</h6>
                            <small class="text-muted">CEO DIGITAL NUSANTARA</small>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<section id="cta" class="py-4 py-md-5 bg-primary text-white text-center mb-0">
    <div class="container py-4 py-md-5">
        <h2 class="fw-bold mb-3">Siap Memulai Transformasi Digital Anda?</h2>
        <p class="lead mb-4 opacity-75">Dapatkan konsultasi gratis dengan ahli teknologi kami hari ini.</p>
        <a href="kontak.php" class="btn btn-light btn-lg text-primary fw-bold rounded-pill px-5 shadow">Hubungi Kami Sekarang</a>
    </div>
</section>

<?php include 'components/footer.php'; ?>