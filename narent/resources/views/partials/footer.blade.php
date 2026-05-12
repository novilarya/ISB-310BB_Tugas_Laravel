<footer class="main-footer">
    <div class="container py-5">
        <div class="row gy-4">
            <div class="col-lg-3 col-md-6">
                <img src="{{ asset('assets/logo.png') }}" alt="Logo" class="mb-3" style="max-height: 50px;">
                <p class="fw-bold mb-1">PT. MS Group</p>
                <div class="office-info mt-4">
                    <p class="fw-bold mb-1">Kantor Pusat :</p>
                    <p class="small">Solo Indonesia<br>Phone | +62 83896711234</p>
                </div>
            </div>
            <div class="col-lg-2 col-md-6">
                <h6 class="fw-bold mb-3">NA Rent</h6>
                <ul class="list-unstyled footer-links">
                    <li><a href="{{ route('home') }}">Beranda</a></li>
                    <li><a href="#tentang">Tentang Kami</a></li>
                    <li><a href="#bantuan">Hubungi Kami</a></li>
                </ul>
                <h6 class="fw-bold mb-3 mt-4">Layanan Kami</h6>
                <ul class="list-unstyled footer-links">
                    <li><a href="#">Big Bus</a></li>
                    <li><a href="#">Medium Bus</a></li>
                    <li><a href="#">Micro Bus</a></li>
                </ul>
            </div>
            <div class="col-lg-2 col-md-6">
                <h6 class="fw-bold mb-3">Armada Kami</h6>
                <ul class="list-unstyled footer-links">
                    <li><a href="{{ route('armada.grand_priority') }}">Grand Priority Class</a></li>
                    <li><a href="#">Priority Class</a></li>
                    <li><a href="#">Pioneer</a></li>
                </ul>
            </div>
            <div class="col-lg-2 col-md-6">
                <h6 class="fw-bold mb-3">Bantuan</h6>
                <ul class="list-unstyled footer-links">
                    <li><a href="#">FAQ</a></li>
                    <li><a href="#">Syarat &amp; Ketentuan</a></li>
                    <li><a href="#">Kebijakan Privasi</a></li>
                </ul>
            </div>
            <div class="col-lg-3 col-md-12">
                <h6 class="fw-bold mb-3">Metode Pembayaran</h6>
                <img src="{{ asset('assets/footer-payment.png') }}" alt="Metode Pembayaran">
                <h6 class="fw-bold mb-3 mt-4">Ikuti Kami</h6>
                <ul class="list-unstyled footer-links">
                    <li><a href="https://instagram.com/msgroup" class="text-white text-decoration-none"><i class="bi bi-instagram me-2"></i>@msgroup</a></li>
                </ul>
            </div>
        </div>
    </div>
    <div class="footer-bottom py-3 border-top border-secondary">
        <div class="container d-flex flex-column flex-md-row justify-content-between align-items-center">
            <p class="mb-0 small">© {{ date('Y') }} PT. MS Group. All Rights Reserved.</p>
            <p class="mb-0 small"><i class="bi bi-telephone-fill me-2"></i>Call Center 021 38967112</p>
        </div>
    </div>
</footer>
