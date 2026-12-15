<footer class="footer-hobi">
    <div class="container">
        <div class="row">
            <!-- Logo & About -->
            <div class="col-lg-4 col-md-6 mb-5">
                <div class="footer-logo mb-4">
                    <div class="d-flex align-items-center mb-3">
                        <!-- Logo Image -->
                        <div class="me-2">
                            <img src="{{ asset('image/logo/logo.webp') }}" 
                                alt="HOBI Logo" 
                                width="50" 
                                height="50"
                                class="d-inline-block align-top">
                        </div>
                        <div>
                            <div class="fw-bold fs-4 text-white">HOBI</div>
                            <div class="text-light" style="font-size: 0.9rem;">Himpunan Orkes Barisan Indonesia</div>
                        </div>
                    </div>
                </div>
                <p class="text-light mb-4">
                    Organisasi Nasional yang berfokus pada Pengembangan Ekosistem Orkes Barisan (Marching Band) di Indonesia.
                </p>
                <div class="social-icons">
                    <a href="#" title="Facebook"><i class="fab fa-facebook-f"></i></a>
                    <a href="#" title="Instagram"><i class="fab fa-instagram"></i></a>
                    <a href="#" title="YouTube"><i class="fab fa-youtube"></i></a>
                    <a href="#" title="Twitter"><i class="fab fa-twitter"></i></a>
                </div>
            </div>
            
            <!-- Quick Links -->
            <div class="col-lg-2 col-md-6 mb-5">
                <h5 class="footer-title">Menu Cepat</h5>
                <ul class="footer-links">
                    <li><a href="{{ url('/') }}">Beranda</a></li>
                    <li><a href="{{ url('/tentang-hobi') }}">Tentang HOBI</a></li>
                    <li><a href="{{ url('/struktur-organisasi') }}">Struktur Organisasi</a></li>
                    <li><a href="{{ url('/bidang-program') }}">Bidang & Program</a></li>
                    <li><a href="{{ url('/event-lomba') }}">Event</a></li>
                    <li><a href="{{ route('login') }}">Login</a></li>
                </ul>
            </div>
            
            <!-- Additional Links -->
            <div class="col-lg-2 col-md-6 mb-5">
                <h5 class="footer-title">Lainnya</h5>
                <ul class="footer-links">
                    <li><a href="{{ url('/galeri') }}">Galeri Foto</a></li>
                    <li><a href="{{ url('/kemitraan') }}">Kemitraan</a></li>
                    <li><a href="{{ url('/kontak') }}">Kontak Kami</a></li>
                    <!-- <li><a href="{{ url('/login') }}">Admin Login</a></li> -->
                    <li><a href="#">Privacy Policy</a></li>
                </ul>
            </div>
            
            <!-- Contact Info -->
            <div class="col-lg-4 col-md-6 mb-5">
                <h5 class="footer-title">Kontak</h5>
                <ul class="footer-links">
                    <li class="mb-3">
                        <i class="fas fa-envelope me-2 text-warning"></i>
                        <a href="mailto:orkesbarisanindonesia@gmail.com">orkesbarisanindonesia@gmail.com</a>
                    </li>
                    <li class="mb-3">
                        <i class="fas fa-globe me-2 text-warning"></i>
                        <span>Indonesia</span>
                    </li>
                    <li class="mb-3">
                        <i class="fas fa-clock me-2 text-warning"></i>
                        <span>Senin - Jumat: 09.00 - 17.00 WIB</span>
                    </li>
                </ul>
                
                <!-- Newsletter -->
                <div class="mt-4">
                    <!-- <h6 class="text-white mb-3">Berlangganan Newsletter</h6> -->
                    <div class="input-group">
                       <!--  <input type="email" class="form-control bg-dark border-secondary text-light" 
                               placeholder="Email Anda" aria-label="Email">
                        <button class="btn btn-warning" type="button">
                            <i class="fas fa-paper-plane"></i>
                        </button> -->
                    </div>
                    <!-- <small class="text-muted">Dapatkan info event terbaru dari HOBI</small> -->
                </div>
            </div>
        </div>
        
        <!-- Copyright -->
        <div class="row">
            <div class="col-12">
                <div class="copyright">
                    <p class="mb-0">
                        &copy; {{ date('Y') }} Himpunan Orkes Barisan Indonesia (HOBI). All rights reserved.
                        <span class="d-block d-md-inline mt-2 mt-md-0">
                            Developed with <i class="fas fa-heart text-danger"></i> for Indonesian Marching Band Community
                        </span>
                    </p>
                </div>
            </div>
        </div>
    </div>
</footer>