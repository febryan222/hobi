@extends('frontend.layouts.app')

@section('title', 'Kontak - HOBI')
@section('description', 'Hubungi Himpunan Orkes Barisan Indonesia')

@push('styles')
<style>
    .hero-section {
        background: linear-gradient(135deg, #1E40AF 0%, #3B82F6 100%) !important;
        min-height: 40vh;
        padding: 120px 0 60px !important;
    }
    
    .contact-card {
        border: none;
        border-radius: 16px;
        transition: all 0.3s ease;
        height: 100%;
    }
    
    .contact-card:hover {
        transform: translateY(-5px);
        box-shadow: 0 15px 30px rgba(0, 0, 0, 0.1) !important;
    }
    
    .contact-icon {
        width: 60px;
        height: 60px;
        background: #EFF6FF;
        border-radius: 12px;
        display: flex;
        align-items: center;
        justify-content: center;
        margin-bottom: 1rem;
    }
    
    .social-icon {
        width: 40px;
        height: 40px;
        background: #F3F4F6;
        border-radius: 10px;
        display: flex;
        align-items: center;
        justify-content: center;
        transition: all 0.3s ease;
    }
    
    .social-icon:hover {
        background: #1E40AF;
        color: white !important;
        transform: translateY(-3px);
    }
    
    .map-container {
        border-radius: 16px;
        overflow: hidden;
        height: 300px;
    }
    
    @media (max-width: 768px) {
        .hero-section {
            padding: 100px 0 50px !important;
        }
    }
</style>
@endpush

@section('content')
    <!-- Hero Section -->
    <section class="hero-section">
        <div class="container">
            <div class="row justify-content-center text-center">
                <div class="col-lg-8">
                    <h1 class="text-white mb-4 display-5 fw-bold">Hubungi Kami</h1>
                    <p class="text-white-75 fs-5 mb-0">
                        Hubungi HOBI untuk informasi, pertanyaan, atau kerja sama
                    </p>
                </div>
            </div>
        </div>
    </section>

    <!-- Contact Content -->
    <section class="section-padding" style="padding: 80px 0;">
        <div class="container">
            <!-- Contact Info Cards -->
            <div class="row mb-5">
                <div class="col-md-6 col-lg-3 mb-4">
                    <div class="contact-card shadow-sm p-4 text-center">
                        <div class="contact-icon mx-auto">
                            <i class="fas fa-envelope fa-lg text-primary"></i>
                        </div>
                        <h5 class="mb-3">Email</h5>
                        <p class="text-muted mb-2">{{ $contactInfo['email'] }}</p>
                        <a href="mailto:{{ $contactInfo['email'] }}" class="btn btn-outline-primary btn-sm mt-2">
                            <i class="fas fa-paper-plane me-1"></i>Kirim Email
                        </a>
                    </div>
                </div>
                
                <div class="col-md-6 col-lg-3 mb-4">
                    <div class="contact-card shadow-sm p-4 text-center">
                        <div class="contact-icon mx-auto">
                            <i class="fas fa-phone fa-lg text-primary"></i>
                        </div>
                        <h5 class="mb-3">Telepon</h5>
                        <p class="text-muted mb-2">{{ $contactInfo['phone'] }}</p>
                        <a href="tel:{{ str_replace(' ', '', $contactInfo['phone']) }}" class="btn btn-outline-primary btn-sm mt-2">
                            <i class="fas fa-phone-alt me-1"></i>Telepon Sekarang
                        </a>
                    </div>
                </div>
                
                <div class="col-md-6 col-lg-3 mb-4">
                    <div class="contact-card shadow-sm p-4 text-center">
                        <div class="contact-icon mx-auto">
                            <i class="fas fa-map-marker-alt fa-lg text-primary"></i>
                        </div>
                        <h5 class="mb-3">Alamat Kantor</h5>
                        <p class="text-muted small mb-2">{{ $contactInfo['address'] }}</p>
                        <a href="{{ route('contact.location') }}" class="btn btn-outline-primary btn-sm mt-2">
                            <i class="fas fa-directions me-1"></i>Lihat Peta
                        </a>
                    </div>
                </div>
                
                <div class="col-md-6 col-lg-3 mb-4">
                    <div class="contact-card shadow-sm p-4 text-center">
                        <div class="contact-icon mx-auto">
                            <i class="fas fa-clock fa-lg text-primary"></i>
                        </div>
                        <h5 class="mb-3">Jam Operasional</h5>
                        <p class="text-muted mb-2">{{ $contactInfo['working_hours'] }}</p>
                        <a href="{{ route('contact.faq') }}" class="btn btn-outline-primary btn-sm mt-2">
                            <i class="fas fa-question-circle me-1"></i>Lihat FAQ
                        </a>
                    </div>
                </div>
            </div>

            <!-- Contact Form & Map -->
            <div class="row g-5">
                <!-- Contact Form -->
                <div class="col-lg-7">
                    <div class="card border-0 shadow-sm">
                        <div class="card-body p-4 p-md-5">
                            <h3 class="mb-4" style="color: #1E40AF;">Kirim Pesan kepada HOBI</h3>
                            <p class="text-muted mb-4">
                                Isi formulir di bawah ini dan kami akan segera menghubungi Anda.
                            </p>
                            
                            <form action="{{ route('contact.store') }}" method="POST" id="contactForm">
                                @csrf
                                <div class="row g-3">
                                    <div class="col-md-6">
                                        <label for="name" class="form-label">Nama Lengkap *</label>
                                        <input type="text" class="form-control" id="name" name="name" required>
                                    </div>
                                    <div class="col-md-6">
                                        <label for="email" class="form-label">Email *</label>
                                        <input type="email" class="form-control" id="email" name="email" required>
                                    </div>
                                    <div class="col-md-6">
                                        <label for="phone" class="form-label">Nomor Telepon</label>
                                        <input type="tel" class="form-control" id="phone" name="phone">
                                    </div>
                                    <div class="col-md-6">
                                        <label for="subject" class="form-label">Subjek *</label>
                                        <select class="form-select" id="subject" name="subject" required>
                                            <option value="" selected disabled>Pilih subjek</option>
                                            <option value="informasi">Permintaan Informasi</option>
                                            <option value="keanggotaan">Keanggotaan</option>
                                            <option value="kompetisi">Kompetisi & Event</option>
                                            <option value="kemitraan">Kemitraan & Sponsorship</option>
                                            <option value="pelatihan">Pelatihan & Workshop</option>
                                            <option value="lainnya">Lainnya</option>
                                        </select>
                                    </div>
                                    <div class="col-12">
                                        <label for="message" class="form-label">Pesan *</label>
                                        <textarea class="form-control" id="message" name="message" rows="5" required 
                                                  placeholder="Tulis pesan Anda di sini..."></textarea>
                                    </div>
                                    <div class="col-12">
                                        <!-- reCAPTCHA (jika diimplementasi) -->
                                        <div class="mb-3">
                                            <div class="g-recaptcha" data-sitekey="{{ config('services.recaptcha.site_key') }}"></div>
                                        </div>
                                    </div>
                                    <div class="col-12">
                                        <button type="submit" class="btn btn-primary px-5 py-3 w-100">
                                            <i class="fas fa-paper-plane me-2"></i>Kirim Pesan
                                        </button>
                                    </div>
                                </div>
                            </form>
                        </div>
                    </div>
                </div>

                <!-- Map & Social Media -->
                <div class="col-lg-5">
                    <!-- Google Maps -->
                    <div class="card border-0 shadow-sm mb-4">
                        <div class="card-body p-0">
                            <h5 class="card-title p-4 mb-0" style="color: #1E40AF;">Lokasi Kantor HOBI</h5>
                            <div class="map-container">
                                <!-- Ganti dengan embed Google Maps yang sesungguhnya -->
                                <div style="width: 100%; height: 300px; background: #F3F4F6; display: flex; align-items: center; justify-content: center;">
                                    <div class="text-center">
                                        <i class="fas fa-map-marker-alt fa-3x text-primary mb-3"></i>
                                        <p class="text-muted">Peta lokasi akan ditampilkan di sini</p>
                                        <a href="{{ route('contact.location') }}" class="btn btn-outline-primary btn-sm">
                                            Lihat Peta Lengkap
                                        </a>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Social Media -->
                    <div class="card border-0 shadow-sm">
                        <div class="card-body p-4">
                            <h5 class="card-title mb-3" style="color: #1E40AF;">Ikuti Kami di Media Sosial</h5>
                            <p class="text-muted mb-4">
                                Dapatkan informasi terbaru tentang kegiatan dan program HOBI
                            </p>
                            <div class="d-flex justify-content-center gap-3">
                                <a href="{{ $contactInfo['social_media']['facebook'] }}" target="_blank" class="social-icon text-primary">
                                    <i class="fab fa-facebook-f"></i>
                                </a>
                                <a href="{{ $contactInfo['social_media']['instagram'] }}" target="_blank" class="social-icon text-danger">
                                    <i class="fab fa-instagram"></i>
                                </a>
                                <a href="{{ $contactInfo['social_media']['youtube'] }}" target="_blank" class="social-icon text-danger">
                                    <i class="fab fa-youtube"></i>
                                </a>
                                <a href="{{ $contactInfo['social_media']['twitter'] }}" target="_blank" class="social-icon text-info">
                                    <i class="fab fa-twitter"></i>
                                </a>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>
@endsection

@push('scripts')
<!-- Google reCAPTCHA -->
<script src="https://www.google.com/recaptcha/api.js" async defer></script>

<script>
    document.getElementById('contactForm').addEventListener('submit', function(e) {
        // Validasi client-side sederhana
        const name = document.getElementById('name').value;
        const email = document.getElementById('email').value;
        const message = document.getElementById('message').value;
        
        if (!name || !email || !message) {
            e.preventDefault();
            alert('Harap isi semua field yang wajib diisi!');
            return false;
        }
        
        // Validasi email
        const emailRegex = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;
        if (!emailRegex.test(email)) {
            e.preventDefault();
            alert('Format email tidak valid!');
            return false;
        }
        
        // Tampilkan loading
        const submitBtn = this.querySelector('button[type="submit"]');
        const originalText = submitBtn.innerHTML;
        submitBtn.innerHTML = '<i class="fas fa-spinner fa-spin me-2"></i>Mengirim...';
        submitBtn.disabled = true;
        
        // Form akan dikirim secara normal
        return true;
    });
    
    // Reset form jika halaman direfresh
    if (window.history.replaceState) {
        window.history.replaceState(null, null, window.location.href);
    }
</script>
@endpush