@extends('frontend.layouts.app')

@section('title', 'HOBI - Himpunan Orkes Barisan Indonesia')
@section('description', 'Organisasi Nasional yang berfokus pada Pengembangan Ekosistem Orkes Barisan (Marching Band) Indonesia')

@section('content')
    <!-- Hero Section -->
    <section class="hero-section">
        <div class="container">
            <div class="row align-items-center">
                <div class="col-lg-8">
                    <h1 class="hero-title fade-in-up">
                        HIMPUNAN ORKES BARISAN INDONESIA
                    </h1>
                    <p class="hero-subtitle fade-in-up" style="animation-delay: 0.2s">
                        Organisasi Nasional yang berfokus pada Pengembangan Ekosistem Orkes Barisan (Marching Band) di Indonesia melalui pendekatan terstruktur, inklusif, dan berkelanjutan.
                    </p>
                    <div class="mt-4 fade-in-up" style="animation-delay: 0.4s">
                        <a href="#tentang-kami" class="btn btn-hobi me-3">
                            <i class="fas fa-info-circle me-2"></i>Pelajari Lebih Lanjut
                        </a>
                        <a href="{{ route('events') }}" class="btn btn-outline-hobi">
                            <i class="fas fa-calendar-alt me-2"></i>Lihat Event
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- About Section -->
    <section id="tentang-kami" class="section-padding bg-light">
        <div class="container">
            <div class="row align-items-center">
                <div class="col-lg-6 mb-5 mb-lg-0">
                    <div class="position-relative">
                        <div class="bg-primary rounded-circle position-absolute" 
                             style="width: 300px; height: 300px; top: -30px; left: -30px; opacity: 0.1;"></div>
                        <div class="bg-warning rounded-circle position-absolute" 
                             style="width: 200px; height: 200px; bottom: -20px; right: -20px; opacity: 0.1;"></div>
                        <img src="https://images.unsplash.com/photo-1571974599782-87624638275b?ixlib=rb-4.0.3&auto=format&fit=crop&w=800&q=80" 
                             alt="Marching Band" 
                             class="img-fluid rounded-3 shadow position-relative"
                             style="z-index: 1;">
                    </div>
                </div>
                <div class="col-lg-6">
                    <span class="badge bg-primary mb-3">Tentang Kami</span>
                    <h2 class="section-title mb-4">HOBI</h2>
                    <h5 class="mb-4" style="color: #1E40AF;">
                        Himpunan Orkes Barisan Indonesia
                    </h5>
                    
                    <div class="mb-4">
                        <p class="mb-3">
                            HOBI merupakan organisasi yang berfokus pada pengembangan ekosistem orkes barisan, yaitu aktivitas musik kolektif yang disajikan dalam formasi barisan atau pergerakan terstruktur, yang dikenal secara luas dalam praktik sebagai marching band dan drum band.
                        </p>
                        <p class="mb-0">
                            HOBI berperan sebagai penyelenggara kegiatan, mitra strategis event daerah, serta pengelola sistem dan standar dalam penyelenggaraan kegiatan lomba dan program pengembangan di bidang orkes barisan di Indonesia.
                        </p>
                    </div>
                    
                    <div class="row mt-5">
                        <div class="col-md-6 mb-3">
                            <div class="d-flex align-items-start">
                                <div class="bg-primary rounded-circle p-2 me-3">
                                    <i class="fas fa-flag text-white"></i>
                                </div>
                                <div>
                                    <h6 class="fw-bold mb-1">Event Nasional</h6>
                                    <p class="text-muted mb-0">Menyelenggarakan event resmi tingkat nasional</p>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-6 mb-3">
                            <div class="d-flex align-items-start">
                                <div class="bg-primary rounded-circle p-2 me-3">
                                    <i class="fas fa-users text-white"></i>
                                </div>
                                <div>
                                    <h6 class="fw-bold mb-1">Kemitraan Strategis</h6>
                                    <p class="text-muted mb-0">Bekerja sama dengan Event Organizer daerah</p>
                                </div>
                            </div>
                        </div>
                    </div>
                    
                    <a href="{{ route('about') }}" class="btn btn-hobi mt-3">
                        <i class="fas fa-book-open me-2"></i>Baca Selengkapnya
                    </a>
                </div>
            </div>
        </div>
    </section>

    <!-- Peran dan Fungsi -->
    <section class="section-padding">
        <div class="container">
            <div class="text-center mb-5">
                <span class="badge bg-warning mb-3">Peran & Fungsi</span>
                <h2 class="section-title">Peran dan Fungsi HOBI</h2>
                <p class="section-subtitle mx-auto">
                    Dalam menjalankan mandat organisasinya, HOBI memiliki beberapa peran utama
                </p>
            </div>
            
            <div class="row g-4">
                <div class="col-lg-3 col-md-6">
                    <div class="card-hobi p-4 text-center h-100">
                        <div class="card-icon mx-auto">
                            <i class="fas fa-calendar-check"></i>
                        </div>
                        <h5 class="mb-3">Event & Program</h5>
                        <p class="text-muted">
                            Menyelenggarakan event dan program resmi HOBI serta mendukung event daerah melalui kemitraan.
                        </p>
                    </div>
                </div>
                
                <div class="col-lg-3 col-md-6">
                    <div class="card-hobi p-4 text-center h-100">
                        <div class="card-icon mx-auto">
                            <i class="fas fa-gavel"></i>
                        </div>
                        <h5 class="mb-3">Sistem Penjuran</h5>
                        <p class="text-muted">
                            Menyediakan sistem lomba dan dewan juri sesuai standar yang ditetapkan.
                        </p>
                    </div>
                </div>
                
                <div class="col-lg-3 col-md-6">
                    <div class="card-hobi p-4 text-center h-100">
                        <div class="card-icon mx-auto">
                            <i class="fas fa-chart-line"></i>
                        </div>
                        <h5 class="mb-3">Pengelolaan Kualitas</h5>
                        <p class="text-muted">
                            Mengelola dan menjaga kualitas penjuran serta integritas proses penilaian.
                        </p>
                    </div>
                </div>
                
                <div class="col-lg-3 col-md-6">
                    <div class="card-hobi p-4 text-center h-100">
                        <div class="card-icon mx-auto">
                            <i class="fas fa-graduation-cap"></i>
                        </div>
                        <h5 class="mb-3">Pengembangan SDM</h5>
                        <p class="text-muted">
                            Mendukung pengembangan sumber daya manusia melalui program edukasi dan pengembangan.
                        </p>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Featured Events -->
    @if($featured_events->count() > 0)
    <section class="section-padding bg-light">
        <div class="container">
            <div class="d-flex justify-content-between align-items-center mb-5">
                <div>
                    <span class="badge bg-danger mb-3">Event Unggulan</span>
                    <h2 class="section-title mb-0">Event Resmi HOBI</h2>
                </div>
                <a href="{{ route('events') }}" class="btn btn-outline-hobi">
                    Lihat Semua Event <i class="fas fa-arrow-right ms-2"></i>
                </a>
            </div>
            
            <div class="row g-4">
                @foreach($featured_events as $event)
                <div class="col-lg-4 col-md-6">
                    <div class="card-hobi">
                        <div class="position-relative">
                            <img src="{{ $event->image ? asset('storage/' . $event->image) : 'https://images.unsplash.com/photo-1540039155733-5bb30b53aa14?ixlib=rb-4.0.3&auto=format&fit=crop&w=800&q=80' }}" 
                                 class="card-img-top" 
                                 alt="{{ $event->title }}"
                                 style="height: 200px; object-fit: cover;">
                            <div class="position-absolute top-0 end-0 m-3">
                                @if($event->type == 'official')
                                    <span class="badge bg-primary">Resmi HOBI</span>
                                @else
                                    <span class="badge bg-info">Event Mitra</span>
                                @endif
                            </div>
                        </div>
                        <div class="card-body p-4">
                            <div class="d-flex justify-content-between align-items-start mb-3">
                                <div>
                                    <span class="badge bg-warning text-dark mb-2">
                                        <i class="fas fa-calendar me-1"></i>
                                        {{ $event->start_date ? $event->start_date->format('d M Y') : 'TBA' }}
                                    </span>
                                    <h5 class="card-title mb-2">{{ $event->title }}</h5>
                                </div>
                            </div>
                            <p class="card-text text-muted mb-4">
                                {{ Str::limit($event->short_description ?? $event->description, 100) }}
                            </p>
                            <div class="d-flex justify-content-between align-items-center">
                                <span class="text-muted">
                                    <i class="fas fa-map-marker-alt me-1"></i>
                                    {{ $event->location ?? 'Online' }}
                                </span>
                                <a href="#" class="btn btn-sm btn-hobi">Detail</a>
                            </div>
                        </div>
                    </div>
                </div>
                @endforeach
            </div>
        </div>
    </section>
    @endif

    <!-- Event Categories -->
    <section class="section-padding">
        <div class="container">
            <div class="text-center mb-5">
                <span class="badge bg-success mb-3">Klasifikasi Event</span>
                <h2 class="section-title">Event & Program</h2>
                <p class="section-subtitle mx-auto">
                    Kegiatan yang berada di bawah payung HOBI diklasifikasikan sebagai berikut
                </p>
            </div>
            
            <div class="row g-4">
                <div class="col-lg-6">
                    <div class="card-hobi p-4 h-100">
                        <div class="d-flex align-items-start">
                            <div class="bg-primary rounded-circle p-3 me-4">
                                <i class="fas fa-crown text-white fs-4"></i>
                            </div>
                            <div>
                                <h4 class="mb-3">Event Resmi HOBI</h4>
                                <p class="text-muted mb-3">
                                    Kegiatan yang diselenggarakan langsung oleh HOBI, dengan sistem lomba dan penjuran di bawah kendali organisasi.
                                </p>
                                <ul class="list-unstyled text-muted">
                                    <li class="mb-2"><i class="fas fa-check-circle text-success me-2"></i>Perencanaan dan pelaksanaan oleh HOBI</li>
                                    <li class="mb-2"><i class="fas fa-check-circle text-success me-2"></i>Sistem lomba terstandarisasi</li>
                                    <li class="mb-2"><i class="fas fa-check-circle text-success me-2"></i>Dewan juri bersertifikasi HOBI</li>
                                    <li><i class="fas fa-check-circle text-success me-2"></i>Jalur kurasi nasional</li>
                                </ul>
                            </div>
                        </div>
                    </div>
                </div>
                
                <div class="col-lg-6">
                    <div class="card-hobi p-4 h-100">
                        <div class="d-flex align-items-start">
                            <div class="bg-info rounded-circle p-3 me-4">
                                <i class="fas fa-handshake text-white fs-4"></i>
                            </div>
                            <div>
                                <h4 class="mb-3">Event Mitra HOBI</h4>
                                <p class="text-muted mb-3">
                                    Kegiatan yang diselenggarakan oleh Event Organizer daerah dalam kemitraan dan kurasi HOBI.
                                </p>
                                <ul class="list-unstyled text-muted">
                                    <li class="mb-2"><i class="fas fa-check-circle text-info me-2"></i>Diselenggarakan oleh mitra daerah</li>
                                    <li class="mb-2"><i class="fas fa-check-circle text-info me-2"></i>Dukungan sistem dari HOBI</li>
                                    <li class="mb-2"><i class="fas fa-check-circle text-info me-2"></i>Juri dari dewan juri HOBI</li>
                                    <li><i class="fas fa-check-circle text-info me-2"></i>Kurasi sesuai standar organisasi</li>
                                </ul>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- CTA Section -->
    <section class="section-padding" style="background: linear-gradient(135deg, #1E40AF 0%, #1e3a8a 100%);">
        <div class="container">
            <div class="row align-items-center text-center text-lg-start">
                <div class="col-lg-8">
                    <h2 class="text-white mb-3">Bergabung dengan Komunitas HOBI</h2>
                    <p class="text-light mb-0">
                        Jadilah bagian dari pengembangan ekosistem orkes barisan Indonesia yang sehat, terstruktur, dan berkelanjutan.
                    </p>
                </div>
                <div class="col-lg-4 text-lg-end mt-4 mt-lg-0">
                    <a href="{{ route('contact') }}" class="btn btn-light btn-lg me-3">
                        <i class="fas fa-envelope me-2"></i>Hubungi Kami
                    </a>
                    <a href="{{ route('partnership') }}" class="btn btn-outline-light btn-lg">
                        <i class="fas fa-handshake me-2"></i>Jadi Mitra
                    </a>
                </div>
            </div>
        </div>
    </section>
@endsection