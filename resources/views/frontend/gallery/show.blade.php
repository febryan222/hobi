@extends('frontend.layouts.app')

@section('title', 'Detail Galeri - HOBI')

@section('content')
<section class="hero-section" style="background: linear-gradient(135deg, #1E40AF 0%, #3B82F6 100%); min-height: 40vh; padding: 120px 0 60px;">
    <div class="container">
        <div class="row justify-content-center text-center">
            <div class="col-lg-8">
                <h1 class="text-white mb-4">{{ $gallery['title'] ?? 'Detail Galeri' }}</h1>
                <p class="text-white-75 mb-0">
                    {{ $gallery['description'] ?? 'Detail galeri kegiatan' }}
                </p>
            </div>
        </div>
    </div>
</section>

<section class="section-padding">
    <div class="container">
        <div class="row">
            <div class="col-12">
                <div class="card border-0 shadow-sm">
                    <div class="card-body p-5 text-center">
                        <h3 class="mb-4" style="color: #1E40AF;">Halaman Detail Galeri</h3>
                        <p class="text-muted mb-4">
                            Halaman detail galeri sedang dalam pengembangan.
                        </p>
                        <a href="{{ route('gallery.index') }}" class="btn btn-primary">
                            <i class="fas fa-arrow-left me-2"></i>Kembali ke Galeri
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>
@endsection