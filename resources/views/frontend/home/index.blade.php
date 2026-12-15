@extends('frontend.layouts.app')

@section('title', 'HOBI - Himpunan Orkes Barisan Indonesia')
@section('description', 'Organisasi Nasional yang berfokus pada Pengembangan Ekosistem Orkes Barisan (Marching Band)')

@push('styles')
<style>
    /* Hero Section */
    .hero-section {
        background: linear-gradient(135deg, rgba(30, 64, 175, 0.95) 0%, rgba(59, 130, 246, 0.9) 100%), 
                    url('https://images.unsplash.com/photo-1511379938547-c1f69419868d?ixlib=rb-1.2.1&auto=format&fit=crop&w=1920&q=80');
        background-size: cover;
        background-position: center;
        background-attachment: fixed;
        min-height: 100vh;
        display: flex;
        align-items: center;
        position: relative;
        overflow: hidden;
    }
    
    .hero-section::before {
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
    
    .hero-title {
        font-size: 3.5rem;
        font-weight: 800;
        line-height: 1.2;
        margin-bottom: 1.5rem;
        text-shadow: 2px 2px 4px rgba(0, 0, 0, 0.3);
    }
    
    .hero-subtitle {
        font-size: 1.8rem;
        font-weight: 600;
        margin-bottom: 2rem;
        color: rgba(255, 255, 255, 0.95);
    }
    
    /* Section Styling */
    .section-padding {
        padding: 100px 0;
    }
    
    .section-title {
        font-size: 2.5rem;
        font-weight: 700;
        margin-bottom: 3rem;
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
    
    /* Card Styling */
    .role-card {
        background: white;
        border: none;
        border-radius: 16px;
        padding: 2rem;
        height: 100%;
        transition: all 0.3s ease;
        box-shadow: 0 10px 30px rgba(0, 0, 0, 0.08);
        position: relative;
        overflow: hidden;
    }
    
    .role-card::before {
        content: '';
        position: absolute;
        top: 0;
        left: 0;
        width: 100%;
        height: 4px;
        background: linear-gradient(90deg, #1E40AF, #3B82F6);
    }
    
    .role-card:hover {
        transform: translateY(-10px);
        box-shadow: 0 20px 40px rgba(0, 0, 0, 0.15);
    }
    
    .role-icon {
        width: 70px;
        height: 70px;
        background: linear-gradient(135deg, #EFF6FF, #DBEAFE);
        border-radius: 16px;
        display: flex;
        align-items: center;
        justify-content: center;
        margin-bottom: 1.5rem;
    }
    
    .role-icon i {
        font-size: 1.8rem;
        color: #1E40AF;
    }
    
    /* Event Cards */
    .event-card {
        border: none;
        border-radius: 16px;
        overflow: hidden;
        transition: all 0.3s ease;
        height: 100%;
        box-shadow: 0 10px 30px rgba(0, 0, 0, 0.08);
    }
    
    .event-card:hover {
        transform: translateY(-5px);
        box-shadow: 0 15px 35px rgba(0, 0, 0, 0.12);
    }
    
    .event-header {
        padding: 2rem;
        color: white;
        text-align: center;
    }
    
    .event-body {
        padding: 2rem;
    }
    
    /* Commitment Section */
    .commitment-section {
        background: linear-gradient(135deg, #F8FAFC 0%, #F1F5F9 100%);
        position: relative;
        overflow: hidden;
    }
    
    .commitment-section::before {
        content: '';
        position: absolute;
        top: 0;
        left: 0;
        right: 0;
        bottom: 0;
        background: url("data:image/svg+xml,%3Csvg width='60' height='60' viewBox='0 0 60 60' xmlns='http://www.w3.org/2000/svg'%3E%3Cg fill='none' fill-rule='evenodd'%3E%3Cg fill='%231e40af' fill-opacity='0.03'%3E%3Cpath d='M36 34v-4h-2v4h-4v2h4v4h2v-4h4v-2h-4zm0-30V0h-2v4h-4v2h4v4h2V6h4V4h-4zM6 34v-4H4v4H0v2h4v4h2v-4h4v-2H6zM6 4V0H4v4H0v2h4v4h2V6h4V4H6z'/%3E%3C/g%3E%3C/g%3E%3C/svg%3E");
    }
    
    .commitment-content {
        position: relative;
        z-index: 2;
        background: white;
        border-radius: 20px;
        padding: 3rem;
        box-shadow: 0 20px 60px rgba(30, 64, 175, 0.1);
    }
    
    /* Button Styling */
    .btn-hobi {
        background: linear-gradient(135deg, #1E40AF, #3B82F6);
        color: white;
        border: none;
        padding: 12px 30px;
        border-radius: 10px;
        font-weight: 600;
        transition: all 0.3s ease;
        box-shadow: 0 5px 15px rgba(30, 64, 175, 0.3);
    }
    
    .btn-hobi:hover {
        transform: translateY(-3px);
        box-shadow: 0 8px 25px rgba(30, 64, 175, 0.4);
        color: white;
    }
    
    /* Responsive */
    @media (max-width: 768px) {
        .hero-title {
            font-size: 2.5rem;
        }
        
        .hero-subtitle {
            font-size: 1.3rem;
        }
        
        .section-padding {
            padding: 60px 0;
        }
        
        .section-title {
            font-size: 2rem;
        }
    }
    
    @media (max-width: 576px) {
        .hero-title {
            font-size: 2rem;
        }
        
        .hero-subtitle {
            font-size: 1.1rem;
        }
    }
</style>
@endpush

@section('content')
    <!-- Hero Section -->
    <section class="hero-section">
        <div class="container">
            <div class="row align-items-center">
                <div class="col-lg-8 mx-auto text-center hero-content">
                    <h1 class="hero-title text-white mb-3">{{ $heroData['title'] }}</h1>
                    <center><h2 class="hero-subtitle">{{ $heroData['subtitle'] }}</h2></center>
                    
                    <div class="mb-5">
                        <p class="lead text-white-75 mb-4" style="font-size: 1.2rem; line-height: 1.6;">
                            Himpunan Orkes Barisan Indonesia (HOBI) merupakan organisasi yang berfokus pada pengembangan ekosistem orkes barisan, yaitu aktivitas musik kolektif yang disajikan dalam formasi barisan atau pergerakan terstruktur, yang dikenal secara luas dalam praktik sebagai marching band dan drum band.
                        </p>
                    </div>
                    
                    <div class="d-flex flex-wrap justify-content-center gap-3">
                        <a href="{{ route('about') }}" class="btn btn-hobi">
                            <i class="fas fa-info-circle me-2"></i>Tentang HOBI
                        </a>
                        <a href="{{ route('program') }}" class="btn btn-outline-light">
                            <i class="fas fa-tasks me-2"></i>Program & Kegiatan
                        </a>
                        <a href="{{ route('contact') }}" class="btn btn-outline-light">
                            <i class="fas fa-envelope me-2"></i>Hubungi Kami
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- About Summary -->
    <section class="section-padding">
        <div class="container">
            <div class="row align-items-center">
                <div class="col-lg-10 mx-auto">
                    <div class="card border-0 shadow-lg">
                        <div class="card-body p-5">
                            <h3 class="mb-4" style="color: #1E40AF;">Visi dan Misi HOBI</h3>
                            <p class="lead text-muted mb-4" style="font-size: 1.1rem; line-height: 1.8;">
                                HOBI berperan sebagai penyelenggara kegiatan, mitra strategis event daerah, serta pengelola sistem dan standar dalam penyelenggaraan kegiatan lomba dan program pengembangan di bidang orkes barisan di Indonesia.
                            </p>
                            <p class="text-muted">
                                HOBI hadir sebagai ruang kolaborasi nasional untuk mendorong pertumbuhan orkes barisan (marching band) Indonesia secara sehat, terstruktur, dan berkelanjutan.
                            </p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Peran dan Fungsi HOBI -->
    <section class="section-padding bg-light">
        <div class="container">
            <center><h2 class="section-title text-center mb-5">Peran dan Fungsi HOBI</h2></center>
            <p class="text-center text-muted mb-5" style="font-size: 1.1rem;">
                Dalam menjalankan mandat organisasinya, HOBI memiliki beberapa peran utama, antara lain:
            </p>
            
            <div class="row g-4">
                @foreach($roles as $role)
                <div class="col-md-6 col-lg-4">
                    <div class="role-card">
                        <div class="role-icon">
                            <i class="fas {{ $role['icon'] }}"></i>
                        </div>
                        <h4 class="mb-3">{{ $role['title'] }}</h4>
                        <p class="text-muted mb-0">{{ $role['description'] }}</p>
                    </div>
                </div>
                @endforeach
            </div>
        </div>
    </section>

    <!-- Event dan Program -->
    <section class="section-padding">
        <div class="container">
            <center><h2 class="section-title text-center mb-5">Event dan Program</h2></center>
            <p class="text-center text-muted mb-5" style="font-size: 1.1rem;">
                Kegiatan yang berada di bawah payung HOBI diklasifikasikan sebagai berikut:
            </p>
            
            <div class="row g-5">
                @foreach($events as $event)
                <div class="col-lg-6">
                    <div class="event-card">
                        <div class="event-header" style="background: {{ $event['color'] }};">
                            <div class="mb-3">
                                <i class="fas {{ $event['icon'] }} fa-3x text-white"></i>
                            </div>
                            <h3 class="text-white mb-0">{{ $event['type'] }}</h3>
                        </div>
                        <div class="event-body">
                            <p class="lead text-muted" style="line-height: 1.8;">
                                {{ $event['description'] }}
                            </p>
                            <p class="text-muted small mb-0">
                                Setiap kategori memiliki peran, tanggung jawab, dan jalur kurasi yang jelas sesuai kebijakan organisasi.
                            </p>
                        </div>
                    </div>
                </div>
                @endforeach
            </div>
        </div>
    </section>

    <!-- Komitmen -->
    <section class="section-padding commitment-section">
        <div class="container">
            <div class="row justify-content-center">
                <div class="col-lg-10">
                    <div class="commitment-content">
                        <center><h2 class="section-title text-center mb-5">Komitmen HOBI</h2></center>
                        
                        <div class="text-center mb-4">
                            <i class="fas fa-handshake fa-3x mb-4" style="color: #1E40AF;"></i>
                        </div>
                        
                        <div class="row align-items-center">
                            <div class="col-lg-10 mx-auto">
                                <p class="lead text-center text-muted mb-4" style="font-size: 1.2rem; line-height: 1.8;">
                                    HOBI berkomitmen untuk menjaga transparansi, konsistensi standar, serta keberlanjutan program, dengan tetap menghargai keberagaman karakter dan kreativitas kegiatan di berbagai daerah.
                                </p>
                                
                                <div class="row g-4 mt-5">
                                    <div class="col-md-4 text-center">
                                        <div class="role-icon mx-auto">
                                            <i class="fas fa-eye"></i>
                                        </div>
                                        <h5 class="mt-3">Transparansi</h5>
                                    </div>
                                    <div class="col-md-4 text-center">
                                        <div class="role-icon mx-auto">
                                            <i class="fas fa-balance-scale"></i>
                                        </div>
                                        <h5 class="mt-3">Konsistensi Standar</h5>
                                    </div>
                                    <div class="col-md-4 text-center">
                                        <div class="role-icon mx-auto">
                                            <i class="fas fa-infinity"></i>
                                        </div>
                                        <h5 class="mt-3">Keberlanjutan</h5>
                                    </div>
                                </div>
                                
                                <div class="text-center mt-5">
                                    <a href="{{ route('about') }}" class="btn btn-hobi px-5">
                                        <i class="fas fa-book-open me-2"></i>Pelajari Lebih Lanjut
                                    </a>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- CTA Section -->
    <section class="section-padding" style="background: linear-gradient(135deg, #1E40AF 0%, #3B82F6 100%);">
        <div class="container">
            <div class="row justify-content-center text-center">
                <div class="col-lg-8">
                    <h2 class="text-white mb-4">Bergabunglah dengan Komunitas HOBI</h2>
                    <p class="text-white-75 mb-5 lead">
                        Mari bersama-sama membangun ekosistem orkes barisan Indonesia yang lebih baik, profesional, dan berkelanjutan.
                    </p>
                    
                    <div class="d-flex flex-wrap justify-content-center gap-3">
                        <a href="{{ route('contact') }}" class="btn btn-light btn-lg px-5">
                            <i class="fas fa-user-plus me-2"></i>Bergabung Sekarang
                        </a>
                        <a href="{{ route('program') }}" class="btn btn-outline-light btn-lg px-5">
                            <i class="fas fa-calendar-alt me-2"></i>Lihat Kegiatan
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- POPUP SLIDESHOW HOBI -->
    <div class="modal fade" id="popupHobi" tabindex="-1"
         aria-hidden="true">

        <div class="modal-dialog modal-dialog-centered"
             style="max-width: 550px;">

            <div class="modal-content bg-transparent border-0">

                <div class="text-end mb-2">
                    <button type="button"
                            class="btn-close btn-close-white bg-white p-2"
                            data-bs-dismiss="modal">
                    </button>
                </div>

                <div class="modal-body p-0">

                    <div id="slideHobi" class="carousel slide"
                         data-bs-ride="carousel"
                         data-bs-interval="5000">

                        <div class="carousel-inner rounded shadow">

                            <!-- POSTER INDONESIA -->
                            <div class="carousel-item active">
                                <a href="{{ url('/event-lomba') }}"
                                   title="Lihat Detail Event HOBI">
                                    <img src="{{ asset('image/popup-hobi-id.jpeg') }}"
                                         class="d-block w-100"
                                         alt="Poster HOBI Indonesia"
                                         style="cursor:pointer;">
                                </a>
                            </div>

                           <!-- POSTER ENGLISH -->
                            <div class="carousel-item">
                                <a href="{{ url('/event-lomba') }}"
                                   title="View HOBI Event Details">
                                    <img src="{{ asset('image/popup-hobi-en.jpeg') }}"
                                         class="d-block w-100"
                                         alt="HOBI English Poster"
                                         style="cursor:pointer;">
                                </a>
                            </div>

                        <!-- Tombol sebelumnya -->
                        <button class="carousel-control-prev"
                                type="button"
                                data-bs-target="#slideHobi"
                                data-bs-slide="prev">
                            <span class="carousel-control-prev-icon"></span>
                        </button>

                        <!-- Tombol berikutnya -->
                        <button class="carousel-control-next"
                                type="button"
                                data-bs-target="#slideHobi"
                                data-bs-slide="next">
                            <span class="carousel-control-next-icon"></span>
                        </button>

                    </div>

                </div>
            </div>
        </div>
    </div>

@endsection

@push('scripts')
<script>
    // Animasi scroll smooth
    document.addEventListener('DOMContentLoaded', function() {
        // Add animation to cards on scroll
        const observerOptions = {
            threshold: 0.1,
            rootMargin: '0px 0px -50px 0px'
        };

        const observer = new IntersectionObserver(function(entries) {
            entries.forEach(entry => {
                if (entry.isIntersecting) {
                    entry.target.classList.add('animate__animated', 'animate__fadeInUp');
                }
            });
        }, observerOptions);

        // Observe all cards
        document.querySelectorAll('.role-card, .event-card').forEach(card => {
            observer.observe(card);
        });

        // Smooth scrolling for anchor links
        document.querySelectorAll('a[href^="#"]').forEach(anchor => {
            anchor.addEventListener('click', function (e) {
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

    // Parallax effect for hero section
    window.addEventListener('scroll', function() {
        const scrolled = window.pageYOffset;
        const hero = document.querySelector('.hero-section');
        if (hero) {
            hero.style.backgroundPositionY = scrolled * 0.5 + 'px';
        }
    });
</script>

<!-- JAVASCRIPT POPUP HOBI -->
<script>
document.addEventListener('DOMContentLoaded', function () {

    const popupElement = document.getElementById('popupHobi');

    if (!popupElement || !window.bootstrap) return;

    const popup = new bootstrap.Modal(popupElement);

    popup.show();

});
</script>


<!-- Include Animate.css for animations -->
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/animate.css/4.1.1/animate.min.css">
@endpush