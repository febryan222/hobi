@extends('frontend.layouts.app')

@section('title', 'Galeri - HOBI')
@section('description', 'Galeri foto dan video kegiatan Himpunan Orkes Barisan Indonesia')

@push('styles')
<style>
    .hero-section {
        background: linear-gradient(135deg, #1E40AF 0%, #3B82F6 100%) !important;
        min-height: 40vh;
        padding: 120px 0 60px !important;
    }
    
    .gallery-card {
        border: none;
        border-radius: 16px;
        overflow: hidden;
        transition: all 0.3s ease;
        height: 100%;
    }
    
    .gallery-card:hover {
        transform: translateY(-8px);
        box-shadow: 0 20px 40px rgba(0, 0, 0, 0.15) !important;
    }
    
    .gallery-img {
        height: 250px;
        object-fit: cover;
        width: 100%;
    }
    
    .category-badge {
        position: absolute;
        top: 15px;
        right: 15px;
        background: rgba(30, 64, 175, 0.9);
        color: white;
        padding: 6px 12px;
        border-radius: 20px;
        font-size: 0.8rem;
        font-weight: 500;
    }
    
    .gallery-overlay {
        position: absolute;
        bottom: 0;
        left: 0;
        right: 0;
        background: linear-gradient(transparent, rgba(0, 0, 0, 0.8));
        color: white;
        padding: 20px;
    }
    
    .btn-active {
        background-color: #1E40AF !important;
        color: white !important;
    }
    
    .search-box {
        max-width: 500px;
        margin: 0 auto 30px;
    }
</style>
@endpush

@section('content')
    <!-- Hero Section -->
    <section class="hero-section">
        <div class="container">
            <div class="row justify-content-center text-center">
                <div class="col-lg-8">
                    <h1 class="text-white mb-4 display-5 fw-bold">Galeri Kegiatan</h1>
                    <p class="text-white-75 fs-5 mb-0">
                        Dokumentasi foto dan video kegiatan Himpunan Orkes Barisan Indonesia
                    </p>
                </div>
            </div>
        </div>
    </section>

    <!-- Gallery Content -->
    <section class="section-padding" style="padding: 80px 0;">
        <div class="container">
            <!-- Search Box -->
            <div class="row mb-4">
                <div class="col-12">
                    <form action="{{ route('gallery.search') }}" method="GET" class="search-box">
                        <div class="input-group">
                            <input type="text" 
                                   name="search" 
                                   class="form-control form-control-lg" 
                                   placeholder="Cari dokumentasi..." 
                                   value="{{ request('search') }}">
                            <button class="btn btn-primary btn-lg" type="submit">
                                <i class="fas fa-search"></i>
                            </button>
                        </div>
                    </form>
                </div>
            </div>

            <!-- Gallery Navigation -->
            <div class="row mb-5">
                <div class="col-12">
                    <div class="d-flex flex-wrap gap-3 justify-content-center">
                        @php
                            $currentRoute = request()->route()->getName();
                            $currentCategory = request()->segment(2) ?? null;
                        @endphp
                        
                        <a href="{{ route('gallery.index') }}" 
                           class="btn {{ $currentRoute == 'gallery.index' && !$currentCategory ? 'btn-primary' : 'btn-outline-primary' }} px-4 py-2 rounded-pill">
                            <i class="fas fa-th me-2"></i>Semua Galeri
                        </a>
                        <a href="{{ route('gallery.category', ['category' => 'official_event']) }}" 
                           class="btn {{ $currentCategory == 'official_event' ? 'btn-primary' : 'btn-outline-primary' }} px-4 py-2 rounded-pill">
                            <i class="fas fa-camera me-2"></i>Event Resmi HOBI
                        </a>
                        <a href="{{ route('gallery.category', ['category' => 'partner_event']) }}" 
                           class="btn {{ $currentCategory == 'partner_event' ? 'btn-primary' : 'btn-outline-primary' }} px-4 py-2 rounded-pill">
                            <i class="fas fa-camera me-2"></i>Event Mitra HOBI
                        </a>
                        <a href="{{ route('gallery.category', ['category' => 'education']) }}" 
                           class="btn {{ $currentCategory == 'education' ? 'btn-primary' : 'btn-outline-primary' }} px-4 py-2 rounded-pill">
                            <i class="fas fa-trophy me-2"></i>Edukasi &amp; Pengembangan
                        </a>
                        <a href="{{ route('gallery.category', ['category' => 'other']) }}" 
                           class="btn {{ $currentCategory == 'other' ? 'btn-primary' : 'btn-outline-primary' }} px-4 py-2 rounded-pill">
                            <i class="fas fa-graduation-cap me-2"></i>Lainnya
                        </a>
                    </div>
                </div>
            </div>

            <!-- Hasil Pencarian -->
            @if(request()->has('search'))
            <div class="row mb-4">
                <div class="col-12">
                    <div class="alert alert-info">
                        <i class="fas fa-search me-2"></i>
                        Menampilkan hasil pencarian untuk: <strong>"{{ request('search') }}"</strong>
                        <a href="{{ route('gallery.index') }}" class="float-end">
                            <i class="fas fa-times"></i> Hapus pencarian
                        </a>
                    </div>
                </div>
            </div>
            @endif

            <!-- Gallery Grid -->
            @if($galleries->count() > 0)
            <div class="row g-4">
                @foreach($galleries as $gallery)
                <div class="col-md-6 col-lg-4 col-xl-3">
                    <div class="gallery-card shadow-sm">
                        <a href="{{ route('gallery.show', $gallery->slug) }}" class="text-decoration-none">
                            <div class="position-relative">
                                <img src="{{ $gallery->thumbnail_url }}" 
                                     class="gallery-img" 
                                     alt="{{ $gallery->alt_text }}" 
                                     loading="lazy"
                                     onerror="this.src='{{ asset('images/default-gallery.jpg') }}'">
                                <span class="category-badge">
                                    {{ $gallery->category_formatted }}
                                </span>
                                <div class="gallery-overlay">
                                    <h5 class="mb-1 text-white">{{ Str::limit($gallery->title, 40) }}</h5>
                                    @if($gallery->description)
                                    <small class="text-white-75 d-block mt-1">
                                        {{ Str::limit(strip_tags($gallery->description), 60) }}
                                    </small>
                                    @endif
                                </div>
                            </div>
                            <div class="card-body p-3">
                                <div class="d-flex justify-content-between align-items-center">
                                    <span class="text-muted small">
                                        <i class="far fa-calendar me-1"></i> 
                                        {{ ($gallery->event_date ?? $gallery->created_at)->format('d M Y') }}
                                    </span>
                                    <span class="text-primary">
                                        <i class="fas fa-external-link-alt"></i>
                                    </span>
                                </div>
                            </div>
                        </a>
                    </div>
                </div>
                @endforeach
            </div>
            
            <!-- Pagination -->
            @if($galleries->hasPages())
            <div class="row mt-5">
                <div class="col-12">
                    <nav aria-label="Page navigation">
                        {{ $galleries->links('vendor.pagination.bootstrap-5') }}
                    </nav>
                </div>
            </div>
            @endif
            
            @else
            <!-- No Galleries Found -->
            <div class="row">
                <div class="col-12 text-center py-5">
                    <i class="fas fa-images fa-4x text-muted mb-4"></i>
                    <h4 class="text-muted">
                        @if(request()->has('search'))
                            Tidak ditemukan dokumentasi untuk "{{ request('search') }}"
                        @else
                            Belum ada galeri tersedia
                        @endif
                    </h4>
                    <p class="text-muted">Silakan coba dengan kata kunci lain atau kategori yang berbeda</p>
                    <a href="{{ route('gallery.index') }}" class="btn btn-outline-primary">
                        <i class="fas fa-arrow-left me-2"></i> Kembali ke Semua Galeri
                    </a>
                </div>
            </div>
            @endif

            <!-- Info Section -->
            <div class="row mt-5">
                <div class="col-lg-8 mx-auto">
                    <div class="card border-0 bg-light">
                        <div class="card-body p-4 text-center">
                            <h5 class="mb-3" style="color: #1E40AF;">Ingin Mengunggah Dokumentasi?</h5>
                            <p class="text-muted mb-4">
                                Jika Anda memiliki foto atau video kegiatan orkes barisan yang ingin dibagikan,
                                silakan hubungi kami untuk proses kurasi dan pengunggahan.
                            </p>
                            <a href="{{ route('contact') }}" class="btn btn-primary px-4">
                                <i class="fas fa-share-alt me-2"></i>Bagikan Dokumentasi
                            </a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>
@endsection