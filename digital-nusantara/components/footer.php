</main>

<footer class="footer-complex bg-dark text-white pt-5 pb-3 mt-0 border-top border-primary border-5">
    <div class="container">
        
        <div class="row mb-5 pb-4 border-bottom border-secondary align-items-center">
            <div class="col-lg-6 mb-3 mb-lg-0">
                <h4 class="fw-bold mb-1">Berlangganan Newsletter Kami</h4>
                <p class="text-secondary small mb-0">Dapatkan update terbaru seputar teknologi dan penawaran eksklusif bulanan.</p>
            </div>
            <div class="col-lg-6">
                <form class="d-flex gap-2">
                    <input type="email" class="form-control form-control-lg bg-dark text-white border-secondary" placeholder="Alamat Email Anda" required>
                    <button class="btn btn-primary px-4 fw-bold shadow-sm" type="button">Subscribe</button>
                </form>
            </div>
        </div>

        <div class="row g-4 mb-4">
            
            <div class="col-lg-4 col-md-6 pe-lg-5">
                <h4 class="fw-bold text-white mb-4">Digital Nusantara<span class="text-primary">.</span></h4>
                <p class="text-secondary small lh-lg mb-4">
                    Mitra transformasi digital terpercaya Anda. Kami menggabungkan strategi bisnis, desain UI/UX, dan rekayasa perangkat lunak untuk menciptakan produk yang berdampak.
                </p>
                <div class="d-flex gap-3">
                    <a href="#" class="social-icon bg-secondary bg-opacity-25 text-white rounded-circle d-flex align-items-center justify-content-center text-decoration-none">in</a>
                    <a href="#" class="social-icon bg-secondary bg-opacity-25 text-white rounded-circle d-flex align-items-center justify-content-center text-decoration-none">ig</a>
                    <a href="#" class="social-icon bg-secondary bg-opacity-25 text-white rounded-circle d-flex align-items-center justify-content-center text-decoration-none">fb</a>
                    <a href="#" class="social-icon bg-secondary bg-opacity-25 text-white rounded-circle d-flex align-items-center justify-content-center text-decoration-none">yt</a>
                </div>
            </div>

            <div class="col-lg-2 col-md-6">
                <h6 class="fw-bold text-white mb-4 text-uppercase tracking-wide small">Perusahaan</h6>
                <ul class="list-unstyled footer-links">
                    <li class="mb-2"><a href="index.php">HOME</a></li>
                    <li class="mb-2"><a href="tentang.php">ABOUT</a></li>
                    <li class="mb-2"><a href="layanan.php">LAYANAN</a></li>
                    <li class="mb-2"><a href="kontak.php">Hubungi Kami</a></li>
                </ul>
            </div>

            <div class="col-lg-3 col-md-6">
                <h6 class="fw-bold text-white mb-4 text-uppercase tracking-wide small">Layanan IT</h6>
                <ul class="list-unstyled footer-links">
                    <li class="mb-2"><a href="layanan.php">Web Development</a></li>
                    <li class="mb-2"><a href="layanan.php">Mobile App Development</a></li>
                    <li class="mb-2"><a href="layanan.php">UI/UX Design</a></li>
                    <li class="mb-2"><a href="layanan.php">CYBER SECURITY</a></li>
                    <li class="mb-2"><a href="layanan.php">IT SUPPORT</a></li>

                    <li class="mb-2"><a href="layanan.php">DEKSTOP DEVELOPMENT</a></li>
                </ul>
            </div>

            <div class="col-lg-3 col-md-6">
                <h6 class="fw-bold text-white mb-4 text-uppercase tracking-wide small">Hubungi Cepat</h6>
                <ul class="list-unstyled text-secondary small">
                    <li class="mb-3 d-flex align-items-start gap-3">
                        <span class="fs-5 mt-n1">📍</span>
                        <span>Gedung Inovasi Lt. 5<br>Jl. Teknologi No. 99, Jakarta</span>
                    </li>
                    <li class="mb-3 d-flex align-items-center gap-3">
                        <span class="fs-5">📞</span>
                        <span>+62 21 8000 9000</span>
                    </li>
                    <li class="d-flex align-items-center gap-3">
                        <span class="fs-5">✉️</span>
                        <span>info@digitalnusantara.com</span>
                    </li>
                </ul>
            </div>
        </div>

        <div class="row pt-4 border-top border-secondary align-items-center mt-2">
            <div class="col-md-6 text-center text-md-start mb-3 mb-md-0">
                <p class="text-secondary small mb-0">&copy; 2026 PT. Digital Nusantara. All rights reserved.</p>
            </div>
            <div class="col-md-6 text-center text-md-end">
                <ul class="list-inline mb-0 small">
                    <li class="list-inline-item"><a href="#" class="text-secondary text-decoration-none footer-bottom-link">Privacy Policy</a></li>
                    <li class="list-inline-item text-secondary px-2">|</li>
                    <li class="list-inline-item"><a href="#" class="text-secondary text-decoration-none footer-bottom-link">Terms of Service</a></li>
                    <li class="list-inline-item text-secondary px-2">|</li>
                    <li class="list-inline-item"><a href="#" class="text-secondary text-decoration-none footer-bottom-link">Sitemap</a></li>
                </ul>
            </div>
        </div>
    </div>
</footer>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>

<script src="https://unpkg.com/boxicons@2.1.4/dist/boxicons.js"></script>
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

<script type="module" src="js/global.js"></script>
<script type="module" src="js/kontak.js"></script>

<?php if(isset($page_js)): ?>
    <script src="<?= $page_js; ?>"></script>
<?php endif; ?>

</body>
</html>