@extends('frontend.layouts.app')

@section('title', 'Sejarah HOBI - Himpunan Orkes Barisan Indonesia')
@section('description', 'Sejarah berdirinya Himpunan Orkes Barisan Indonesia (HOBI)')

@push('styles')
<style>
    /* Hero Section */
    .history-hero {
        background: linear-gradient(135deg, 
            rgba(30, 64, 175, 0.95) 0%, 
            rgba(59, 130, 246, 0.9) 100%), 
            url('https://images.unsplash.com/photo-1511671782779-c97d3d27a1d4?ixlib=rb-1.2.1&auto=format&fit=crop&w=1920&q=80');
        background-size: cover;
        background-position: center;
        background-attachment: fixed;
        min-height: 60vh;
        display: flex;
        align-items: center;
        position: relative;
        overflow: hidden;
    }
    
    .history-hero::before {
        content: '';
        position: absolute;
        top: 0;
        left: 0;
        right: 0;
        bottom: 0;
        background: url("data:image/svg+xml,%3Csvg width='100' height='100' viewBox='0 0 100 100' xmlns='http://www.w3.org/2000/svg'%3E%3Cpath d='M11 18c3.866 0 7-3.134 7-7s-3.134-7-7-7-7 3.134-7 7 3.134 7 7 7zm48 25c3.866 0 7-3.134 7-7s-3.134-7-7-7-7 3.134-7 7 3.134 7 7 7zm-43-7c1.657 0 3-1.343 3-3s-1.343-3-3-3-3 1.343-3 3 1.343 3 3 3zm63 31c1.657 0 3-1.343 3-3s-1.343-3-3-3-3 1.343-3 3 1.343 3 3 3zM34 90c1.657 0 3-1.343 3-3s-1.343-3-3-3-3 1.343-3 3 1.343 3 3 3zm56-76c1.657 0 3-1.343 3-3s-1.343-3-3-3-3 1.343-3 3 1.343 3 3 3zM12 86c2.21 0 4-1.79 4-4s-1.79-4-4-4-4 1.79-4 4 1.79 4 4 4zm28-65c2.21 0 4-1.79 4-4s-1.79-4-4-4-4 1.79-4 4 1.79 4 4 4zm23-11c2.76 0 5-2.24 5-5s-2.24-5-5-5-5 2.24-5 5 2.24 5 5 5zm-6 60c2.21 0 4-1.79 4-4s-1.79-4-4-4-4 1.79-4 4 1.79 4 4 4zm29 22c2.76 0 5-2.24 5-5s-2.24-5-5-5-5 2.24-5 5 2.24 5 5 5zM32 63c2.76 0 5-2.24 5-5s-2.24-5-5-5-5 2.24-5 5 2.24 5 5 5zm57-13c2.76 0 5-2.24 5-5s-2.24-5-5-5-5 2.24-5 5 2.24 5 5 5zm-9-21c1.105 0 2-.895 2-2s-.895-2-2-2-2 .895-2 2 .895 2 2 2zM60 91c1.105 0 2-.895 2-2s-.895-2-2-2-2 .895-2 2 .895 2 2 2zM35 41c1.105 0 2-.895 2-2s-.895-2-2-2-2 .895-2 2 .895 2 2 2zM12 60c1.105 0 2-.895 2-2s-.895-2-2-2-2 .895-2 2 .895 2 2 2z' fill='%23ffffff' fill-opacity='0.05' fill-rule='evenodd'/%3E%3C/svg%3E");
        opacity: 0.3;
    }
    
    .hero-content {
        position: relative;
        z-index: 2;
    }
    
    /* Main Content */
    .history-content {
        padding: 100px 0;
    }
    
    .history-card {
        background: white;
        border-radius: 20px;
        padding: 50px;
        box-shadow: 0 20px 60px rgba(0, 0, 0, 0.08);
        position: relative;
        overflow: hidden;
    }
    
    .history-card::before {
        content: '';
        position: absolute;
        top: 0;
        left: 0;
        width: 100%;
        height: 6px;
        background: linear-gradient(90deg, #1E40AF, #3B82F6);
    }
    
    .section-title {
        font-size: 2.5rem;
        font-weight: 700;
        margin-bottom: 2rem;
        position: relative;
        padding-bottom: 1rem;
    }
    
    .section-title::after {
        content: '';
        position: absolute;
        bottom: 0;
        left: 0;
        width: 80px;
        height: 4px;
        background: linear-gradient(90deg, #1E40AF, #3B82F6);
        border-radius: 2px;
    }
    
    .section-title.text-center::after {
        left: 50%;
        transform: translateX(-50%);
    }
    
    /* Timeline Section - NEW FIXED DESIGN */
    .timeline-section {
        position: relative;
        padding: 80px 0;
        background: #F8FAFC;
        margin: 60px 0;
    }
    
    .timeline-container {
        position: relative;
        max-width: 800px;
        margin: 0 auto;
        padding: 20px 0;
    }
    
    .timeline-container::before {
        content: '';
        position: absolute;
        left: 50%;
        transform: translateX(-50%);
        width: 4px;
        height: 100%;
        background: linear-gradient(180deg, #1E40AF, #3B82F6);
        border-radius: 2px;
    }
    
    .timeline-item {
        display: flex;
        justify-content: center;
        align-items: flex-start;
        margin-bottom: 60px;
        position: relative;
        width: 100%;
    }
    
    .timeline-item:last-child {
        margin-bottom: 0;
    }
    
    .timeline-dot {
        position: absolute;
        left: 50%;
        transform: translateX(-50%);
        width: 50px;
        height: 50px;
        background: white;
        border: 4px solid #1E40AF;
        border-radius: 50%;
        display: flex;
        align-items: center;
        justify-content: center;
        z-index: 2;
        box-shadow: 0 5px 15px rgba(30, 64, 175, 0.2);
    }
    
    .timeline-dot i {
        font-size: 1.2rem;
        color: #1E40AF;
    }
    
    .timeline-dot.highlight {
        background: #1E40AF;
        border-color: #3B82F6;
        width: 60px;
        height: 60px;
    }
    
    .timeline-dot.highlight i {
        color: white;
        font-size: 1.4rem;
    }
    
    .timeline-content {
        width: 45%;
        position: relative;
    }
    
    .timeline-item:nth-child(odd) .timeline-content {
        margin-right: auto;
        padding-right: 80px;
        text-align: right;
    }
    
    .timeline-item:nth-child(even) .timeline-content {
        margin-left: auto;
        padding-left: 80px;
        text-align: left;
    }
    
    .timeline-date {
        font-size: 1.1rem;
        font-weight: 700;
        color: #1E40AF;
        margin-bottom: 10px;
        display: inline-flex;
        align-items: center;
        gap: 8px;
        background: white;
        padding: 6px 15px;
        border-radius: 20px;
        box-shadow: 0 3px 10px rgba(0, 0, 0, 0.1);
    }
    
    .timeline-item:nth-child(odd) .timeline-date {
        float: right;
    }
    
    .timeline-item:nth-child(even) .timeline-date {
        float: left;
    }
    
    .timeline-card {
        background: white;
        border-radius: 16px;
        padding: 25px;
        box-shadow: 0 10px 30px rgba(0, 0, 0, 0.08);
        border: 1px solid #E5E7EB;
        position: relative;
        overflow: hidden;
    }
    
    .timeline-card::before {
        content: '';
        position: absolute;
        top: 0;
        left: 0;
        width: 100%;
        height: 4px;
        background: linear-gradient(90deg, #1E40AF, #3B82F6);
    }
    
    .timeline-card.highlight {
        border: 2px solid #1E40AF;
        box-shadow: 0 15px 40px rgba(30, 64, 175, 0.15);
    }
    
    .timeline-card.highlight::before {
        height: 6px;
        background: linear-gradient(90deg, #1E40AF, #10B981);
    }
    
    .timeline-card h4 {
        color: #1E40AF;
        margin-bottom: 12px;
        font-size: 1.25rem;
    }
    
    .timeline-card.highlight h4 {
        color: #10B981;
    }
    
    .timeline-card p {
        line-height: 1.6;
        color: #4B5563;
        font-size: 0.95rem;
    }
    
    /* Arrow for timeline cards */
    .timeline-item:nth-child(odd) .timeline-card::after {
        content: '';
        position: absolute;
        top: 30px;
        right: -10px;
        width: 20px;
        height: 20px;
        background: white;
        transform: rotate(45deg);
        border-right: 1px solid #E5E7EB;
        border-top: 1px solid #E5E7EB;
    }
    
    .timeline-item:nth-child(even) .timeline-card::after {
        content: '';
        position: absolute;
        top: 30px;
        left: -10px;
        width: 20px;
        height: 20px;
        background: white;
        transform: rotate(45deg);
        border-left: 1px solid #E5E7EB;
        border-bottom: 1px solid #E5E7EB;
    }
    
    .timeline-card.highlight::after {
        border-color: #1E40AF;
    }
    
    /* Responsive Timeline */
    @media (max-width: 768px) {
        .timeline-container::before {
            left: 30px;
        }
        
        .timeline-dot {
            left: 30px;
            transform: translateX(0);
            width: 40px;
            height: 40px;
        }
        
        .timeline-dot i {
            font-size: 1rem;
        }
        
        .timeline-dot.highlight {
            width: 50px;
            height: 50px;
        }
        
        .timeline-content {
            width: calc(100% - 70px);
            margin-left: 70px !important;
            padding-left: 30px !important;
            padding-right: 30px !important;
            text-align: left !important;
        }
        
        .timeline-item:nth-child(odd) .timeline-content,
        .timeline-item:nth-child(even) .timeline-content {
            margin-left: 70px;
            margin-right: 0;
            padding-right: 30px;
        }
        
        .timeline-date {
            float: left !important;
            margin-bottom: 15px;
        }
        
        .timeline-item:nth-child(odd) .timeline-card::after,
        .timeline-item:nth-child(even) .timeline-card::after {
            left: -10px;
            right: auto;
            border-left: 1px solid #E5E7EB;
            border-bottom: 1px solid #E5E7EB;
            border-right: none;
            border-top: none;
        }
    }
    
    /* Content Cards */
    .content-card {
        background: white;
        border-radius: 16px;
        padding: 30px;
        margin-bottom: 30px;
        box-shadow: 0 10px 30px rgba(0, 0, 0, 0.08);
        border: 1px solid #E5E7EB;
    }
    
    .content-card h3 {
        color: #1E40AF;
        margin-bottom: 20px;
        font-size: 1.5rem;
    }
    
    /* Note Section */
    .note-section {
        background: linear-gradient(135deg, #F1F5F9 0%, #E2E8F0 100%);
        border-radius: 16px;
        padding: 30px;
        margin-top: 50px;
        border-left: 4px solid #1E40AF;
    }
    
    /* Typography */
    .lead-text {
        font-size: 1.1rem;
        line-height: 1.8;
        color: #4B5563;
    }
    
    .highlight-text {
        background: linear-gradient(120deg, #DBEAFE 0%, #EFF6FF 100%);
        padding: 2px 8px;
        border-radius: 4px;
        font-weight: 600;
    }
    
    /* Responsive */
    @media (max-width: 768px) {
        .history-hero {
            min-height: 50vh;
            background-attachment: scroll;
        }
        
        .section-title {
            font-size: 2rem;
        }
        
        .history-content {
            padding: 60px 0;
        }
        
        .history-card {
            padding: 30px;
        }
    }
    
    /* Animation */
    @keyframes fadeInUp {
        from {
            opacity: 0;
            transform: translateY(30px);
        }
        to {
            opacity: 1;
            transform: translateY(0);
        }
    }
    
    .animate-fade-in {
        animation: fadeInUp 0.6s ease forwards;
    }
</style>
@endpush

@section('content')
    <!-- Hero Section -->
    <section class="history-hero">
        <div class="container">
            <div class="row justify-content-center">
                <div class="col-lg-10 text-center hero-content">
                    <h1 class="display-4 fw-bold text-white mb-4">SEJARAH BERDIRINYA HOBI</h1>
                    <p class="lead text-white mb-0" style="font-size: 1.3rem;">
                        Perjalanan Kolaborasi Menuju Organisasi Nasional Orkes Barisan
                    </p>
                </div>
            </div>
        </div>
    </section>

    <!-- Main Content -->
    <section class="history-content">
        <div class="container">
            <div class="row justify-content-center">
                <div class="col-lg-10">
                    <div class="history-card animate-fade-in">
                        <h2 class="section-title mb-5">Latar Belakang Pembentukan</h2>
                        
                        <div class="content-card">
                            <p class="lead-text mb-4">
                                Himpunan Orkes Barisan Indonesia (HOBI) lahir dari proses kolaborasi panjang para pelaku kegiatan orkes barisan dan marching band di Indonesia. Jaringan kerja sama ini telah terbangun sejak tahun 2017, terutama melalui keterlibatan berbagai Event Organizer dan pelaku kegiatan dalam penyelenggaraan kompetisi dan program pengembangan di tingkat nasional maupun internasional.
                            </p>
                            
                            <div class="row align-items-center mt-4">
                                <div class="col-md-6 mb-4 mb-md-0">
                                    <div class="bg-light rounded p-4 h-100">
                                        <h4 class="mb-3" style="color: #1E40AF;">
                                            <i class="fas fa-users me-2"></i>Kolaborasi Awal
                                        </h4>
                                        <p class="text-muted mb-0">
                                            Inisiasi kerja sama antar Event Organizer marching band mulai berkembang sejak 2017, membentuk fondasi jaringan nasional yang solid.
                                        </p>
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="bg-light rounded p-4 h-100">
                                        <h4 class="mb-3" style="color: #1E40AF;">
                                            <i class="fas fa-globe-asia me-2"></i>Jaringan Internasional
                                        </h4>
                                        <p class="text-muted mb-0">
                                            Keterlibatan dalam kegiatan Asian Marching Band Confederation (AMBC) memperluas wawasan dan standar secara global.
                                        </p>
                                    </div>
                                </div>
                            </div>
                        </div>

                        

                        <!-- International Collaboration -->
                        <div class="content-card">
                            <h3 class="mb-4">Kolaborasi Internasional dengan AMBC</h3>
                            <p class="lead-text mb-4">
                                Dalam perjalanannya, kolaborasi tersebut juga terhubung dengan organisasi internasional 
                                <span class="highlight-text">Asian Marching Band Confederation (AMBC)</span>, 
                                khususnya dalam penyelenggaraan kegiatan kompetisi, pelatihan juri, dan program pengembangan kapasitas. 
                                Pada periode ini, berbagai inisiatif dilakukan untuk mendukung Event Organizer dan komunitas 
                                marching band di Indonesia, termasuk pelaksanaan kegiatan secara daring pada masa pandemi.
                            </p>
                            
                            <div class="row g-4 mt-4">
                                <div class="col-md-4">
                                    <div class="text-center p-4 border rounded h-100">
                                        <div class="mb-3">
                                            <i class="fas fa-trophy fa-2x" style="color: #1E40AF;"></i>
                                        </div>
                                        <h5>Kompetisi Internasional</h5>
                                        <p class="text-muted small mb-0">Partisipasi dalam kompetisi AMBC dan standarisasi penjurian</p>
                                    </div>
                                </div>
                                <div class="col-md-4">
                                    <div class="text-center p-4 border rounded h-100">
                                        <div class="mb-3">
                                            <i class="fas fa-graduation-cap fa-2x" style="color: #1E40AF;"></i>
                                        </div>
                                        <h5>Pelatihan Juri</h5>
                                        <p class="text-muted small mb-0">Program sertifikasi juri sesuai standar internasional</p>
                                    </div>
                                </div>
                                <div class="col-md-4">
                                    <div class="text-center p-4 border rounded h-100">
                                        <div class="mb-3">
                                            <i class="fas fa-exchange-alt fa-2x" style="color: #1E40AF;"></i>
                                        </div>
                                        <h5>Pertukaran Pengetahuan</h5>
                                        <p class="text-muted small mb-0">Sharing best practices dengan negara-negara Asia</p>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <!-- Formation Process -->
                        <div class="content-card">
                            <h3 class="mb-4">Proses Pendirian Organisasi</h3>
                            <p class="lead-text mb-4">
                                Pengalaman tersebut kemudian mendorong para pelaku kegiatan untuk membentuk sebuah 
                                organisasi nasional yang terdaftar secara resmi di Indonesia, guna memperkuat koordinasi, 
                                sistem, dan keberlanjutan kerja sama yang telah berjalan. Proses ini berujung pada pendirian 
                                <span class="highlight-text">Himpunan Orkes Barisan Indonesia (HOBI)</span> sebagai organisasi berbadan hukum.
                            </p>
                            
                            <div class="alert alert-primary border-0 mt-4" style="background: #EFF6FF;">
                                <div class="d-flex align-items-start">
                                    <div class="me-3 flex-shrink-0">
                                        <i class="fas fa-bullhorn fa-2x" style="color: #1E40AF;"></i>
                                    </div>
                                    <div>
                                        <h4 class="mb-2">Deklarasi Yogyakarta</h4>
                                        <p class="mb-0">
                                            HOBI secara resmi dideklarasikan pada tanggal <strong>18 Oktober 2024 di Yogyakarta</strong> 
                                            sebagai wadah kolaborasi nasional bagi pengembangan ekosistem orkes barisan dan 
                                            marching band di Indonesia.
                                        </p>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <!-- Commitment -->
                        <div class="content-card">
                            <h3 class="mb-4">Komitmen dan Visi Ke Depan</h3>
                            <p class="lead-text mb-4">
                                Sejak berdiri, HOBI berkomitmen untuk menjalankan perannya melalui pendekatan 
                                <span class="highlight-text">kolaboratif, terstruktur, dan adaptif</span> terhadap dinamika kegiatan 
                                di berbagai daerah, dengan tetap menghargai keberagaman karakter dan kreativitas lokal.
                            </p>
                            
                            <div class="row g-4 mt-4">
                                <div class="col-md-4">
                                    <div class="p-4 border rounded h-100 text-center">
                                        <div class="mb-3">
                                            <div class="rounded-circle bg-light d-inline-flex align-items-center justify-content-center" style="width: 60px; height: 60px;">
                                                <i class="fas fa-users fa-lg" style="color: #1E40AF;"></i>
                                            </div>
                                        </div>
                                        <h5 class="mb-2">Kolaboratif</h5>
                                        <p class="text-muted small mb-0">Bekerja sama dengan semua pemangku kepentingan</p>
                                    </div>
                                </div>
                                <div class="col-md-4">
                                    <div class="p-4 border rounded h-100 text-center">
                                        <div class="mb-3">
                                            <div class="rounded-circle bg-light d-inline-flex align-items-center justify-content-center" style="width: 60px; height: 60px;">
                                                <i class="fas fa-sitemap fa-lg" style="color: #1E40AF;"></i>
                                            </div>
                                        </div>
                                        <h5 class="mb-2">Terstruktur</h5>
                                        <p class="text-muted small mb-0">Sistem dan standar yang jelas dan konsisten</p>
                                    </div>
                                </div>
                                <div class="col-md-4">
                                    <div class="p-4 border rounded h-100 text-center">
                                        <div class="mb-3">
                                            <div class="rounded-circle bg-light d-inline-flex align-items-center justify-content-center" style="width: 60px; height: 60px;">
                                                <i class="fas fa-sync-alt fa-lg" style="color: #1E40AF;"></i>
                                            </div>
                                        </div>
                                        <h5 class="mb-2">Adaptif</h5>
                                        <p class="text-muted small mb-0">Responsif terhadap perkembangan dan kebutuhan</p>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <!-- Note Section -->
                        <div class="note-section">
                            <div class="d-flex align-items-start">
                                <div class="me-3 flex-shrink-0">
                                    <i class="fas fa-sticky-note fa-2x" style="color: #1E40AF;"></i>
                                </div>
                                <div>
                                    <h5 class="mb-2">Catatan</h5>
                                    <p class="mb-0 text-muted">
                                        Sejarah ini disusun berdasarkan perjalanan pembentukan organisasi dan dapat diperbarui 
                                        seiring perkembangan kegiatan dan program HOBI.
                                    </p>
                                </div>
                            </div>
                        </div>

                        
                    </div>
                </div>
            </div>
        </div>
    </section>

@endsection

@push('scripts')
<script>
    // Timeline animation
    document.addEventListener('DOMContentLoaded', function() {
        // Animate timeline cards on scroll
        const timelineCards = document.querySelectorAll('.timeline-card');
        
        const observer = new IntersectionObserver((entries) => {
            entries.forEach(entry => {
                if (entry.isIntersecting) {
                    entry.target.style.animation = 'fadeInUp 0.6s ease forwards';
                    entry.target.style.opacity = '1';
                    entry.target.style.transform = 'translateY(0)';
                    observer.unobserve(entry.target);
                }
            });
        }, {
            threshold: 0.1,
            rootMargin: '0px 0px -50px 0px'
        });
        
        timelineCards.forEach(card => {
            card.style.opacity = '0';
            card.style.transform = 'translateY(30px)';
            observer.observe(card);
        });
        
        // Smooth scroll for anchor links
        document.querySelectorAll('a[href^="#"]').forEach(anchor => {
            anchor.addEventListener('click', function(e) {
                e.preventDefault();
                const targetId = this.getAttribute('href');
                if (targetId === '#') return;
                
                const targetElement = document.querySelector(targetId);
                if (targetElement) {
                    window.scrollTo({
                        top: targetElement.offsetTop - 80,
                        behavior: 'smooth'
                    });
                }
            });
        });
    });
    
    // Parallax effect for hero
    window.addEventListener('scroll', function() {
        const scrolled = window.pageYOffset;
        const hero = document.querySelector('.history-hero');
        if (hero) {
            hero.style.backgroundPositionY = scrolled * 0.5 + 'px';
        }
    });
</script>
@endpush