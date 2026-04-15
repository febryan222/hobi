@extends('frontend.layouts.app')

@section('title', 'Hubungan Kemitraan - HOBI')
@section('description', 'Program kemitraan dan kerja sama Himpunan Orkes Barisan Indonesia')

@push('styles')
<style>
    .hero-section {
        background: linear-gradient(135deg, #1E40AF 0%, #3B82F6 100%) !important;
        min-height: 40vh;
        padding: 120px 0 60px !important;
    }
    
    .section-padding {
        padding: 80px 0 !important;
    }
    
    .partner-card {
        border: none;
        border-radius: 16px;
        transition: all 0.3s ease;
        height: 100%;
        overflow: hidden;
    }
    
    .partner-card:hover {
        transform: translateY(-8px);
        box-shadow: 0 20px 40px rgba(0, 0, 0, 0.1) !important;
    }
    
    .partner-logo {
        height: 80px;
        width: 100%;
        display: flex;
        align-items: center;
        justify-content: center;
        background: #F8FAFC;
        border-radius: 12px;
        padding: 20px;
        margin-bottom: 1rem;
    }
    
    .partner-logo img {
        max-height: 50px;
        max-width: 100%;
        object-fit: contain;
    }
    
    .benefit-icon {
        width: 50px;
        height: 50px;
        background: #EFF6FF;
        border-radius: 12px;
        display: flex;
        align-items: center;
        justify-content: center;
        margin-bottom: 1rem;
    }
    
    .form-card {
        border: 2px solid #E5E7EB;
        border-radius: 16px;
        transition: all 0.3s ease;
    }
    
    .form-card:hover {
        border-color: #3B82F6;
        box-shadow: 0 10px 25px rgba(59, 130, 246, 0.1);
    }
    
    @media (max-width: 768px) {
        .hero-section {
            padding: 100px 0 50px !important;
        }
        
        .section-padding {
            padding: 50px 0 !important;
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
                    <h1 class="text-white mb-4 display-5 fw-bold">Hubungan Kemitraan</h1>
                    <p class="text-white-75 fs-5 mb-0">
                        Membangun kerja sama strategis untuk pengembangan ekosistem orkes barisan Indonesia
                    </p>
                </div>
            </div>
        </div>
    </section>

    <!-- Partnership Content -->
    <section class="section-padding">
        <div class="container">
            <!-- Introduction -->
            <div class="row mb-5">
                <div class="col-lg-10 mx-auto">
                    <div class="card border-0 shadow-sm">
                        <div class="card-body p-4 p-md-5">
                            <h2 class="mb-4 text-center" style="color: #1E40AF;">Bersama Membangun Ekosistem Orkes Barisan</h2>
                            <p class="text-muted mb-4">
                                HOBI membuka peluang kemitraan dengan berbagai pihak, baik pemerintah, swasta, 
                                lembaga pendidikan, media, maupun komunitas untuk bersama-sama mengembangkan ekosistem 
                                orkes barisan di Indonesia yang lebih terstruktur, berkualitas, dan berkelanjutan.
                            </p>
                            <div class="row g-4 mt-4">
                                <div class="col-md-4 text-center">
                                    <div class="benefit-icon mx-auto">
                                        <i class="fas fa-handshake fa-lg text-primary"></i>
                                    </div>
                                    <h5 class="mb-2">Kolaborasi Strategis</h5>
                                    <p class="text-muted small">Sinergi untuk mencapai tujuan bersama</p>
                                </div>
                                <div class="col-md-4 text-center">
                                    <div class="benefit-icon mx-auto">
                                        <i class="fas fa-chart-line fa-lg text-primary"></i>
                                    </div>
                                    <h5 class="mb-2">Pengembangan Bersama</h5>
                                    <p class="text-muted small">Pertumbuhan ekosistem yang berkelanjutan</p>
                                </div>
                                <div class="col-md-4 text-center">
                                    <div class="benefit-icon mx-auto">
                                        <i class="fas fa-users fa-lg text-primary"></i>
                                    </div>
                                    <h5 class="mb-2">Dampak Sosial</h5>
                                    <p class="text-muted small">Memberi manfaat bagi komunitas yang lebih luas</p>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Partnership Programs -->
            <div class="row mb-5">
                <div class="col-12">
                    <h3 class="mb-4 text-center" style="color: #1E40AF;">Program Kemitraan</h3>
                </div>
                
                <div class="col-md-6 col-lg-4">
                    <div class="partner-card shadow-sm border-0">
                        <div class="card-body p-4">
                            <div class="partner-logo">
                                <i class="fas fa-globe fa-3x text-primary"></i>
                            </div>
                            <h5 class="mb-3">Kemitraan Internasional</h5>
                            <p class="text-muted small mb-0">
                               HOBI juga menjalin kerjasama dengan organisasi internasional dalam rangka pertukaran pengetahuan, pengembangan sistem, dan penguatan kualitas ekosistem orkes barisan di Indonesia.
                            </p>
                        </div>
                    </div>
                </div>
                
                <div class="col-md-6 col-lg-4">
                    <div class="partner-card shadow-sm border-0">
                        <div class="card-body p-4">
                            <div class="partner-logo">
                                <i class="fas fa-university fa-3x text-primary"></i>
                            </div>
                            <h5 class="mb-3">Kemitraan Nasional</h5>
                            <p class="text-muted small mb-0">
                                HOBI menjalin kemitraan dengan Event Organizer, komunitas, lembaga, dan pihak terkait di berbagai daerah di Indonesia.
                            </p>
                        </div>
                    </div>
                </div>
                
                <div class="col-md-6 col-lg-4">
                    <div class="partner-card shadow-sm border-0">
                        <div class="card-body p-4">
                            <div class="partner-logo">
                                <i class="fas fa-handshake fa-3x text-primary"></i>
                            </div>
                            <h5 class="mb-3">Bentuk Kerja Sama</h5>
                            <p class="text-muted small mb-0">
                                Bentuk kerjasama yang dapat dilakukan melalui kemitraan HOBI antara lain : 
                                Kolaborasi penyelenggaraan kegiatan, Dukungan Sistem Penjurian, Pertukaran Pengetahuan & Pengalaman, Program Edukasi & Pengembangan kapasitas.
                            </p>
                        </div>
                    </div>
                </div>
                
             <!--    <div class="col-md-6 col-lg-4">
                    <div class="partner-card shadow-sm border-0">
                        <div class="card-body p-4">
                            <div class="partner-logo">
                                <i class="fas fa-newspaper fa-3x text-primary"></i>
                            </div>
                            <h5 class="mb-3">Kemitraan Media</h5>
                            <p class="text-muted small mb-0">
                                Kolaborasi dengan media untuk publikasi, dokumentasi, dan promosi 
                                kegiatan orkes barisan kepada masyarakat luas.
                            </p>
                        </div>
                    </div>
                </div>
                
                <div class="col-md-6 col-lg-4">
                    <div class="partner-card shadow-sm border-0">
                        <div class="card-body p-4">
                            <div class="partner-logo">
                                <i class="fas fa-music fa-3x text-primary"></i>
                            </div>
                            <h5 class="mb-3">Kemitraan Industri Musik</h5>
                            <p class="text-muted small mb-0">
                                Kerja sama dengan produsen alat musik, penerbit musik, dan industri 
                                terkait untuk pengembangan kualitas musik orkes barisan.
                            </p>
                        </div>
                    </div>
                </div>
                
                <div class="col-md-6 col-lg-4">
                    <div class="partner-card shadow-sm border-0">
                        <div class="card-body p-4">
                            <div class="partner-logo">
                                <i class="fas fa-university fa-3x text-primary"></i>
                            </div>
                            <h5 class="mb-3">Kemitraan Internasional</h5>
                            <p class="text-muted small mb-0">
                                Kerja sama dengan organisasi marching band internasional untuk 
                                pertukaran pengetahuan, standarisasi, dan kompetisi global.
                            </p>
                        </div>
                    </div>
                </div>-->
            </div> 

            <!-- Current Partners -->
            <div class="row mb-5">
                <div class="col-12">
                    <h3 class="mb-4 text-center" style="color: #1E40AF;">Mitra Kami</h3>
                    <p class="text-muted text-center mb-5">
                        Beberapa mitra yang telah bekerja sama dengan HOBI
                    </p>
                    
                    <div class="row g-4 justify-content-center">
                        <div class="col-6 col-md-4 col-lg-2">
                            <div class="partner-logo bg-white border">
                                <span class="fw-bold text-primary">KEMENPORA</span>
                            </div>
                        </div>
                        <div class="col-6 col-md-4 col-lg-2">
                            <div class="partner-logo bg-white border">
                                <span class="fw-bold text-primary">DISDIK</span>
                            </div>
                        </div>
                        <div class="col-6 col-md-4 col-lg-2">
                            <div class="partner-logo bg-white border">
                                <span class="fw-bold text-primary">TVRI</span>
                            </div>
                        </div>
                        <div class="col-6 col-md-4 col-lg-2">
                            <div class="partner-logo bg-white border">
                                <span class="fw-bold text-primary">YAMAHA</span>
                            </div>
                        </div>
                        <div class="col-6 col-md-4 col-lg-2">
                            <div class="partner-logo bg-white border">
                                <span class="fw-bold text-primary">UNJ</span>
                            </div>
                        </div>
                        <div class="col-6 col-md-4 col-lg-2">
                            <div class="partner-logo bg-white border">
                                <span class="fw-bold text-primary">DLL</span>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Partnership Form -->
            <!-- <div class="row">
                <div class="col-lg-8 mx-auto">
                    <div class="form-card p-4 p-md-5">
                        <h3 class="mb-4 text-center" style="color: #1E40AF;">Ajukan Proposal Kemitraan</h3>
                        <p class="text-muted text-center mb-4">
                            Tertarik untuk bermitra dengan HOBI? Isi formulir berikut dan kami akan menghubungi Anda.
                        </p>
                        
                        <form id="partnershipForm">
                            <div class="row g-3">
                                <div class="col-md-6">
                                    <label for="name" class="form-label">Nama Lengkap *</label>
                                    <input type="text" class="form-control" id="name" required>
                                </div>
                                <div class="col-md-6">
                                    <label for="organization" class="form-label">Nama Organisasi/Perusahaan *</label>
                                    <input type="text" class="form-control" id="organization" required>
                                </div>
                                <div class="col-md-6">
                                    <label for="email" class="form-label">Email *</label>
                                    <input type="email" class="form-control" id="email" required>
                                </div>
                                <div class="col-md-6">
                                    <label for="phone" class="form-label">Telepon/WhatsApp *</label>
                                    <input type="tel" class="form-control" id="phone" required>
                                </div>
                                <div class="col-12">
                                    <label for="partnershipType" class="form-label">Jenis Kemitraan *</label>
                                    <select class="form-select" id="partnershipType" required>
                                        <option value="" selected disabled>Pilih jenis kemitraan</option>
                                        <option value="corporate">Kemitraan Korporasi</option>
                                        <option value="education">Kemitraan Pendidikan</option>
                                        <option value="government">Kemitraan Pemerintah</option>
                                        <option value="media">Kemitraan Media</option>
                                        <option value="music">Kemitraan Industri Musik</option>
                                        <option value="international">Kemitraan Internasional</option>
                                        <option value="other">Lainnya</option>
                                    </select>
                                </div>
                                <div class="col-12">
                                    <label for="proposal" class="form-label">Deskripsi Proposal Kemitraan *</label>
                                    <textarea class="form-control" id="proposal" rows="4" required 
                                              placeholder="Jelaskan proposal kemitraan Anda secara singkat..."></textarea>
                                </div>
                                <div class="col-12">
                                    <div class="form-check">
                                        <input class="form-check-input" type="checkbox" id="agree" required>
                                        <label class="form-check-label" for="agree">
                                            Saya setuju dengan <a href="#" class="text-primary">syarat dan ketentuan</a> kemitraan
                                        </label>
                                    </div>
                                </div>
                                <div class="col-12 text-center">
                                    <button type="submit" class="btn btn-primary px-5 py-3">
                                        <i class="fas fa-paper-plane me-2"></i>Ajukan Proposal
                                    </button>
                                </div>
                            </div>
                        </form>
                    </div>
                </div>
            </div> -->
        </div>
    </section>
@endsection

@push('scripts')
<script>
    document.getElementById('partnershipForm').addEventListener('submit', function(e) {
        e.preventDefault();
        
        // Validasi sederhana
        const name = document.getElementById('name').value;
        const email = document.getElementById('email').value;
        const phone = document.getElementById('phone').value;
        
        if (!name || !email || !phone) {
            alert('Harap isi semua field yang wajib diisi!');
            return;
        }
        
        // Simulasi pengiriman
        alert('Terima kasih! Proposal kemitraan Anda telah berhasil dikirim. Tim HOBI akan menghubungi Anda dalam 1-3 hari kerja.');
        
        // Reset form
        this.reset();
    });
</script>
@endpush