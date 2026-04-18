<?php
session_start();
$page_title = "Hubungi Kami | PT. Digital Nusantara";
$page_css = "css/kontak.css";
$page_js = "js/kontak.js";
include 'components/header.php';
?>

<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/animate.css/4.1.1/animate.min.css"/>

<style>
    .form-label-custom {
        font-size: 0.85rem;
        letter-spacing: 1px;
        text-transform: uppercase;
        color: #64748b;
    }
    .custom-input-wrapper {
        background-color: #f8fafc;
        border: 2px solid #e2e8f0;
        border-radius: 1rem;
        transition: all 0.3s cubic-bezier(0.25, 0.8, 0.25, 1);
        overflow: hidden;
    }
    .custom-input-wrapper:focus-within {
        background-color: #ffffff;
        border-color: #0d6efd;
        box-shadow: 0 10px 25px rgba(13, 110, 253, 0.15) !important;
        transform: translateY(-3px);
    }
    .custom-input-wrapper .input-group-text {
        background: transparent;
        border: none;
        color: #94a3b8;
        transition: color 0.3s ease;
    }
    .custom-input-wrapper:focus-within .input-group-text {
        color: #0d6efd;
    }
    .custom-input-wrapper .form-control {
        background: transparent;
        border: none;
        box-shadow: none;
        padding-left: 0;
        font-weight: 500;
        color: #334155;
    }
    .custom-input-wrapper .form-control::placeholder {
        color: #cbd5e1;
        font-weight: 400;
    }
    .btn-submit-premium {
        background: linear-gradient(135deg, #0d6efd, #0dcaf0);
        border: none;
        background-size: 200% auto;
        transition: all 0.4s ease;
    }
    .btn-submit-premium:hover {
        background-position: right center;
        box-shadow: 0 15px 30px rgba(13, 110, 253, 0.3) !important;
        transform: translateY(-3px);
    }
</style>

<section class="contact-hero bg-dark text-white text-center d-flex align-items-center position-relative overflow-hidden">
    <div class="position-absolute top-0 start-0 w-100 h-100 bg-grid-dark opacity-25"></div>
    <div class="container position-relative z-index-1 py-4 py-md-5">
        <span class="badge bg-primary bg-opacity-25 text-light border border-primary rounded-pill px-4 py-2 mb-3 fw-bold tracking-wide">SOLUSI DIGITAL BISNIS ANDA</span>

        <h1 class="display-4 fw-bold mb-3">Hubungi Kami</h1>
        <p class="lead fw-light w-75 mx-auto opacity-75">
            Kami siap membantu Anda. Jangan ragu untuk menghubungi kami untuk konsultasi gratis atau pertanyaan seputar layanan digital kami.
        </p>
    </div>
</section>

<section class="bg-light pb-5 position-relative z-index-2" style="margin-top: -80px;">
    <div class="container">
        <div class="row g-4 g-lg-5">
            <div class="col-lg-5">
                <div class="card border-0 shadow-sm rounded-4 p-4 p-md-5 h-100 bg-white contact-info-card">
                    <h3 class="fw-bold mb-4 text-dark">Informasi Kontak</h3>
                    
                    <div class="d-flex align-items-start mb-4">
                        <div class="icon-circle bg-primary bg-opacity-10 text-primary d-flex align-items-center justify-content-center rounded-3 flex-shrink-0 me-3 fs-5">
                            <i class="bi bi-geo-alt"></i>
                        </div>
                        <div>
                            <h6 class="fw-bold mb-1">Alamat Kantor</h6>
                            <p class="text-secondary small mb-0">Jl. Prof. Joko Sutono SH No.1 2A, Jakarta Selatan</p>
                        </div>
                    </div>

                    <div class="d-flex align-items-start mb-4">
                        <div class="icon-circle bg-primary bg-opacity-10 text-primary d-flex align-items-center justify-content-center rounded-3 flex-shrink-0 me-3 fs-5">
                            <i class="bi bi-envelope"></i>
                        </div>
                        <div>
                            <h6 class="fw-bold mb-1">Email Residen</h6>
                            <p class="text-secondary small mb-0">hello@digitalnusantara.com</p>
                        </div>
                    </div>

                    <hr class="text-secondary opacity-25 mb-4">
                    <h6 class="fw-bold text-dark mb-3">Ikuti Sosial Media Kami</h6>
                    <div class="d-flex gap-3">
                        <a href="#" class="social-btn instagram shadow-sm">
                            <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" fill="#ff0000" viewBox="0 0 24 24">
                                <path d="M11.999 7.377a4.623 4.623 0 1 0 0 9.248 4.623 4.623 0 0 0 0-9.248m0 7.627a3.004 3.004 0 1 1 0-6.008 3.004 3.004 0 0 1 0 6.008M16.806 6.129a1.078 1.078 0 1 0 0 2.156 1.078 1.078 0 1 0 0-2.156"/><path d="M20.533 6.111A4.6 4.6 0 0 0 17.9 3.479a6.6 6.6 0 0 0-2.186-.42c-.963-.042-1.268-.054-3.71-.054s-2.755 0-3.71.054a6.6 6.6 0 0 0-2.184.42 4.6 4.6 0 0 0-2.633 2.632 6.6 6.6 0 0 0-.419 2.186c-.043.962-.056 1.267-.056 3.71s0 2.753.056 3.71c.015.748.156 1.486.419 2.187a4.6 4.6 0 0 0 2.634 2.632 6.6 6.6 0 0 0 2.185.45c.963.042 1.268.055 3.71.055s2.755 0 3.71-.055a6.6 6.6 0 0 0 2.186-.419 4.61 4.61 0 0 0 2.633-2.633c.263-.7.404-1.438.419-2.186.043-.962.056-1.267.056-3.71s0-2.753-.056-3.71a6.6 6.6 0 0 0-.421-2.217m-1.218 9.532a5 5 0 0 1-.311 1.688 2.99 2.99 0 0 1-1.712 1.711 5 5 0 0 1-1.67.311c-.95.044-1.218.055-3.654.055-2.438 0-2.687 0-3.655-.055a5 5 0 0 1-1.669-.311 2.99 2.99 0 0 1-1.719-1.711 5.1 5.1 0 0 1-.311-1.669c-.043-.95-.053-1.218-.053-3.654s0-2.686.053-3.655a5 5 0 0 1 .311-1.687c.305-.789.93-1.41 1.719-1.712a5 5 0 0 1 1.669-.311c.951-.043 1.218-.055 3.655-.055s2.687 0 3.654.055a5 5 0 0 1 1.67.311 3 3 0 0 1 1.712 1.712 5.1 5.1 0 0 1 .311 1.669c.043.951.054 1.218.054 3.655s0 2.698-.043 3.654z"/>
                            </svg>
                        </a>
                        <a href="#" class="social-btn facebook shadow-sm">
                            <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" fill="#ff0000" viewBox="0 0 24 24">
                                <path d="M13.397 20.997v-8.196h2.765l.411-3.209h-3.176V7.548c0-.926.258-1.56 1.587-1.56h1.684V3.127A22 22 0 0 0 14.201 3c-2.444 0-4.122 1.492-4.122 4.231v2.355H7.332v3.209h2.753v8.202z"/>
                            </svg>
                        </a>
                        <a href="#" class="social-btn twitter shadow-sm">
                            <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" fill="#ff0000" viewBox="0 0 24 24">
                                <path d="M21.593 7.203a2.5 2.5 0 0 0-1.762-1.766C18.265 5.007 12 5 12 5s-6.264-.007-7.831.404a2.56 2.56 0 0 0-1.766 1.778c-.413 1.566-.417 4.814-.417 4.814s-.004 3.264.406 4.814c.23.857.905 1.534 1.763 1.765 1.582.43 7.83.437 7.83.437s6.265.007 7.831-.403a2.52 2.52 0 0 0 1.767-1.763c.414-1.565.417-4.812.417-4.812s.02-3.265-.407-4.831M9.996 15.005l.005-6 5.207 3.005z"/>
                            </svg>
                        </a>
                    </div>
                </div>
            </div>

            <div class="col-lg-7">
                <div class="card border-0 shadow-lg rounded-4 p-4 p-md-5 bg-white">
                    <div class="mb-5">
                        <h3 class="fw-bold text-dark mb-2">Kirimkan Pesan</h3>
                        <p class="text-secondary small">Ceritakan kebutuhan bisnis Anda, dan tim ahli kami akan segera menghubungi kembali.</p>
                    </div>
                    
                    <form id="formKontak" action="proses_kontak.php" method="POST">
                        <div class="row g-4">
                            
                            <div class="col-md-6">
                                <label class="form-label fw-bold form-label-custom">Nama Lengkap <span class="text-danger">*</span></label>
                                <div class="custom-input-wrapper d-flex shadow-sm">
                                    <span class="input-group-text px-3"><i class="bi bi-person fs-5"></i></span>
                                    <input type="text" class="form-control form-control-lg" name="nama" id="nama" placeholder="Contoh: John Doe" required>
                                </div>
                            </div>
                            
                            <div class="col-md-6">
                                <label class="form-label fw-bold form-label-custom">Alamat Email <span class="text-danger">*</span></label>
                                <div class="custom-input-wrapper d-flex shadow-sm">
                                    <span class="input-group-text px-3"><i class="bi bi-envelope fs-5"></i></span>
                                    <input type="email" class="form-control form-control-lg" name="email" id="email" placeholder="contoh@email.com" required>
                                </div>
                            </div>
                            
                            <div class="col-md-12">
                                <label class="form-label fw-bold form-label-custom">Subjek Pesan <span class="text-danger">*</span></label>
                                <div class="custom-input-wrapper d-flex shadow-sm">
                                    <span class="input-group-text px-3"><i class="bi bi-chat-left-text fs-5"></i></span>
                                    <input type="text" class="form-control form-control-lg" name="subjek" id="subjek" placeholder="Topik diskusi atau konsultasi" required>
                                </div>
                            </div>
                            
                            <div class="col-12">
                                <label class="form-label fw-bold form-label-custom">Detail Pesan <span class="text-danger">*</span></label>
                                <div class="custom-input-wrapper d-flex shadow-sm">
                                    <span class="input-group-text px-3 align-items-start pt-3"><i class="bi bi-pencil-square fs-5"></i></span>
                                    <textarea class="form-control form-control-lg py-3" name="pesan" id="pesan" rows="5" placeholder="Tuliskan detail kebutuhan atau pertanyaan Anda di sini..." required></textarea>
                                </div>
                            </div>
                            
                            <div class="col-12 mt-4 pt-2">
                                <button type="submit" id="btnSubmit" class="btn btn-primary btn-lg w-100 fw-bold rounded-pill btn-submit-premium text-white d-flex justify-content-center align-items-center gap-2">
                                    Kirim Pesan Sekarang <i class="bi bi-send-fill"></i>
                                </button>
                            </div>
                            
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</section>

<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

<?php if(isset($_SESSION['status']) && $_SESSION['status'] == 'success'): ?>
<script>
    Swal.fire({
        title: 'Pesan Terkirim!',
        text: '<?= strip_tags($_SESSION['pesan']); ?>',
        icon: 'success',
        confirmButtonColor: '#0d6efd',
        showClass: { popup: 'animate__animated animate__fadeInDown' },
        hideClass: { popup: 'animate__animated animate__fadeOutUp' }
    });
</script>
<?php unset($_SESSION['status']); unset($_SESSION['pesan']); ?>
<?php endif; ?>

<?php include 'components/footer.php'; ?>