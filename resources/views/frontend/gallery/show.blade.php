@extends('frontend.layouts.app')

@section('title', $gallery->title . ' - Galeri HOBI')
@section('description', $gallery->description ?? 'Dokumentasi kegiatan Himpunan Orkes Barisan Indonesia')

@push('styles')
<style>
    .gallery-detail-hero {
        background: linear-gradient(135deg, #1E40AF 0%, #2563EB 60%, #1E3A8A 100%);
        padding: 120px 0 60px;
        position: relative;
        overflow: hidden;
    }

    .gallery-meta-pill {
        display: inline-flex;
        align-items: center;
        gap: 6px;
        background: rgba(255, 255, 255, 0.16);
        backdrop-filter: blur(6px);
        color: #fff;
        padding: 6px 14px;
        border-radius: 999px;
        font-size: 0.875rem;
        font-weight: 500;
    }

    .photo-tile {
        position: relative;
        border-radius: 16px;
        overflow: hidden;
        background: #e2e8f0;
        cursor: pointer;
        box-shadow: 0 6px 20px rgba(15, 23, 42, 0.08);
        transition: transform 0.3s ease, box-shadow 0.3s ease;
        aspect-ratio: 4 / 3;
    }

    .photo-tile:hover {
        transform: translateY(-6px);
        box-shadow: 0 18px 36px rgba(30, 64, 175, 0.18);
    }

    .photo-tile img {
        width: 100%;
        height: 100%;
        object-fit: cover;
        transition: transform 0.45s ease;
    }

    .photo-tile:hover img {
        transform: scale(1.06);
    }

    .photo-tile-overlay {
        position: absolute;
        inset: 0;
        background: linear-gradient(to top, rgba(15, 23, 42, 0.65) 0%, rgba(15, 23, 42, 0) 55%);
        opacity: 0;
        transition: opacity 0.3s ease;
        display: flex;
        align-items: flex-end;
        justify-content: space-between;
        padding: 16px;
        color: #fff;
    }

    .photo-tile:hover .photo-tile-overlay {
        opacity: 1;
    }

    .related-card {
        border: none;
        border-radius: 14px;
        overflow: hidden;
        transition: transform 0.25s ease, box-shadow 0.25s ease;
    }

    .related-card:hover {
        transform: translateY(-4px);
        box-shadow: 0 14px 28px rgba(15, 23, 42, 0.12) !important;
    }

    .gallery-article-content p {
        margin-bottom: 1rem;
    }
    .gallery-article-content p:last-child {
        margin-bottom: 0;
    }
    .gallery-article-content .ql-align-center { text-align: center; }
    .gallery-article-content .ql-align-right { text-align: right; }
    .gallery-article-content .ql-align-justify { text-align: justify; }
    .gallery-article-content .ql-size-small { font-size: 0.8em; }
    .gallery-article-content .ql-size-large { font-size: 1.35em; }
    .gallery-article-content .ql-size-huge { font-size: 1.8em; }
    .gallery-article-content .ql-font-serif { font-family: Georgia, "Times New Roman", serif; }
    .gallery-article-content .ql-font-monospace { font-family: monospace; }
    .gallery-article-content .ql-indent-1 { padding-left: 2em; }
    .gallery-article-content .ql-indent-2 { padding-left: 4em; }
    .gallery-article-content .ql-indent-3 { padding-left: 6em; }
    .gallery-article-content img { max-width: 100%; height: auto; border-radius: 8px; }
    .gallery-article-content iframe { max-width: 100%; border-radius: 8px; }
    .gallery-article-content blockquote {
        border-left: 4px solid #1E40AF;
        padding-left: 1rem;
        color: #475569;
        margin: 1rem 0;
    }

    .lightbox-nav-btn {
        width: 44px;
        height: 44px;
        border-radius: 50%;
        display: inline-flex;
        align-items: center;
        justify-content: center;
    }
</style>
@endpush

@section('content')
@php
    $photos = $gallery->images->count() > 0
        ? $gallery->images->map(fn ($img) => $img->image_url)->values()
        : ($gallery->image_path ? collect([$gallery->image_url]) : collect());
@endphp

<!-- Hero Section -->
<section class="gallery-detail-hero">
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-lg-10">
                <div class="d-flex flex-wrap gap-2 mb-4">
                    <a href="{{ route('gallery.index') }}" class="btn btn-outline-light btn-sm rounded-pill px-3">
                        <i class="fas fa-arrow-left me-2"></i>Kembali ke Galeri
                    </a>
                    @if(auth()->check() && auth()->user()->role === 'admin')
                        <a href="{{ route('admin.dashboard') }}" class="btn btn-warning btn-sm rounded-pill px-3 text-dark fw-semibold">
                            <i class="fas fa-user-shield me-1"></i>Kembali ke Halaman Admin
                        </a>
                    @endif
                </div>

                <div class="d-flex flex-wrap gap-2 mb-3">
                    @php
                        $categoryMap = [
                            'official_event' => 'Event Resmi HOBI',
                            'partner_event' => 'Event Mitra HOBI',
                            'education' => 'Edukasi & Pelatihan',
                            'other' => 'Lainnya',
                        ];
                        $categoryLabel = $categoryMap[$gallery->category] ?? $gallery->category_formatted;
                    @endphp
                    <span class="gallery-meta-pill">
                        <i class="fas fa-tag"></i>{{ $categoryLabel }}
                    </span>
                    <span class="gallery-meta-pill">
                        <i class="fas fa-images"></i>{{ $photos->count() }} Foto
                    </span>
                    <span class="gallery-meta-pill">
                        <i class="far fa-calendar"></i>{{ ($gallery->event_date ?? $gallery->created_at)->format('d M Y') }}
                    </span>
                    @if($gallery->location)
                        <span class="gallery-meta-pill">
                            <i class="fas fa-map-marker-alt"></i>{{ $gallery->location }}
                        </span>
                    @endif
                    <span class="gallery-meta-pill">
                        <i class="fas fa-user-edit"></i>{{ $gallery->author ?: 'Tim Redaksi HOBI' }}
                    </span>
                </div>

                <h1 class="text-white fw-bold display-6 mb-0">{{ $gallery->title }}</h1>
            </div>
        </div>
    </div>
</section>

<!-- Photo Grid & Article -->
<section class="py-5" style="background: #f8fafc;">
    <div class="container py-3">
        @if($gallery->description)
            @php
                $rawDescription = trim($gallery->description);
                $paragraphs = preg_split("/\r\n\r\n|\n\n|\r\r/", $rawDescription);
                if (count($paragraphs) === 1 && strlen($rawDescription) > 400) {
                    $sentences = preg_split('/(?<=[.!?])\s+/', $rawDescription, -1, PREG_SPLIT_NO_EMPTY);
                    $paragraphs = array_map(
                        fn ($chunk) => implode(' ', $chunk),
                        array_chunk($sentences, 3)
                    );
                }
            @endphp
            <div class="row justify-content-center mb-5">
                <div class="col-lg-10">
                    <div class="card border-0 shadow-sm rounded-4">
                        <div class="card-body p-4 p-lg-5">
                            <div class="d-flex align-items-center mb-3">
                                <span class="bg-primary bg-opacity-10 text-primary rounded-3 p-2 me-3">
                                    <i class="fas fa-align-left"></i>
                                </span>
                                <h5 class="fw-bold mb-0" style="color: #1E40AF;">Ringkasan Kegiatan</h5>
                            </div>
                            <div class="text-secondary gallery-article-content" style="font-size: 1.05rem; line-height: 1.85;">
                                @if(preg_match('/<[a-z][\s\S]*>/i', $rawDescription))
                                    {!! strip_tags($rawDescription, '<p><br><strong><b><em><i><u><s><h1><h2><h3><h4><ul><ol><li><blockquote><a><span><sub><sup><pre><code><img><iframe>') !!}
                                @else
                                    @foreach($paragraphs as $paragraph)
                                        <p class="{{ $loop->last ? 'mb-0' : 'mb-3' }}">{!! nl2br(e(trim($paragraph))) !!}</p>
                                    @endforeach
                                @endif
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        @endif
        @if($photos->count() > 0)
            <div class="row g-4">
                @foreach($photos as $index => $photoUrl)
                    <div class="{{ $photos->count() === 1 ? 'col-lg-8 mx-auto' : 'col-sm-6 col-lg-4' }}">
                        <div class="photo-tile" onclick="openLightbox({{ $index }})">
                            <img src="{{ $photoUrl }}"
                                 alt="{{ $gallery->alt_text ?? $gallery->title }} ({{ $index + 1 }})"
                                 loading="lazy">
                            <div class="photo-tile-overlay">
                                <span class="small fw-medium">Foto {{ $index + 1 }} dari {{ $photos->count() }}</span>
                                <span class="badge bg-white text-primary rounded-pill px-3 py-2">
                                    <i class="fas fa-expand-alt me-1"></i>Lihat
                                </span>
                            </div>
                        </div>
                    </div>
                @endforeach
            </div>
        @else
            <div class="card border-0 shadow-sm rounded-4">
                <div class="card-body p-5 text-center text-muted">
                    <i class="fas fa-images fa-3x mb-3 opacity-50"></i>
                    <p class="mb-0">Belum ada foto pada galeri ini.</p>
                </div>
            </div>
        @endif

        @if(isset($relatedGalleries) && $relatedGalleries->count() > 0)
            <div class="mt-5 pt-4 border-top">
                <div class="d-flex justify-content-between align-items-center mb-4">
                    <h4 class="fw-bold mb-0" style="color: #1E40AF;">Galeri Terkait</h4>
                    <a href="{{ route('gallery.index') }}" class="btn btn-outline-primary btn-sm rounded-pill px-3">
                        Lihat Semua
                    </a>
                </div>
                <div class="row g-4">
                    @foreach($relatedGalleries as $related)
                        <div class="col-sm-6 col-lg-3">
                            <a href="{{ route('gallery.show', $related->slug) }}" class="text-decoration-none">
                                <div class="card related-card shadow-sm h-100">
                                    <img src="{{ $related->thumbnail_url }}"
                                         alt="{{ $related->alt_text ?? $related->title }}"
                                         class="card-img-top"
                                         style="height: 170px; object-fit: cover;">
                                    <div class="card-body">
                                        <h6 class="card-title text-dark fw-semibold mb-1">{{ Str::limit($related->title, 45) }}</h6>
                                        <small class="text-muted">
                                            <i class="far fa-calendar me-1"></i>{{ $related->created_at->format('d M Y') }}
                                        </small>
                                    </div>
                                </div>
                            </a>
                        </div>
                    @endforeach
                </div>
            </div>
        @endif
    </div>
</section>

<!-- Lightbox Modal -->
@if($photos->count() > 0)
<div class="modal fade" id="galleryLightboxModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered modal-xl">
        <div class="modal-content bg-dark border-0 rounded-4 overflow-hidden">
            <div class="modal-header border-0 text-white py-2 px-4">
                <span class="small text-white-50" id="lightboxCounter">1 / {{ $photos->count() }}</span>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body p-0 position-relative d-flex align-items-center justify-content-center" style="min-height: 60vh; background: #0f172a;">
                @if($photos->count() > 1)
                    <button type="button" class="btn btn-light lightbox-nav-btn position-absolute start-0 ms-3 shadow" onclick="changeSlide(-1)" aria-label="Sebelumnya">
                        <i class="fas fa-chevron-left"></i>
                    </button>
                @endif

                <img id="lightboxImage" src="" alt="{{ $gallery->title }}" class="img-fluid" style="max-height: 80vh; object-fit: contain;">

                @if($photos->count() > 1)
                    <button type="button" class="btn btn-light lightbox-nav-btn position-absolute end-0 me-3 shadow" onclick="changeSlide(1)" aria-label="Berikutnya">
                        <i class="fas fa-chevron-right"></i>
                    </button>
                @endif
            </div>
        </div>
    </div>
</div>
@endif
@endsection

@push('scripts')
@if($photos->count() > 0)
<script>
    const galleryPhotos = @json($photos);
    let currentPhotoIndex = 0;
    let lightboxModal = null;

    function updateLightbox() {
        document.getElementById('lightboxImage').src = galleryPhotos[currentPhotoIndex];
        document.getElementById('lightboxCounter').textContent = (currentPhotoIndex + 1) + ' / ' + galleryPhotos.length;
    }

    function openLightbox(index) {
        currentPhotoIndex = index;
        updateLightbox();
        if (!lightboxModal) {
            lightboxModal = new bootstrap.Modal(document.getElementById('galleryLightboxModal'));
        }
        lightboxModal.show();
    }

    function changeSlide(step) {
        currentPhotoIndex = (currentPhotoIndex + step + galleryPhotos.length) % galleryPhotos.length;
        updateLightbox();
    }

    document.addEventListener('keydown', function (e) {
        const modalEl = document.getElementById('galleryLightboxModal');
        if (!modalEl || !modalEl.classList.contains('show')) return;
        if (e.key === 'ArrowLeft') changeSlide(-1);
        if (e.key === 'ArrowRight') changeSlide(1);
    });
</script>
@endif
@endpush
