@extends('frontend.layouts.app')

@section('title', 'Timeline HOBI - Himpunan Orkes Barisan Indonesia')
@section('description', 'Timeline perjalanan Himpunan Orkes Barisan Indonesia')

@push('styles')
<style>
    .timeline {
        position: relative;
        padding: 50px 0;
    }
    
    .timeline::before {
        content: '';
        position: absolute;
        left: 50%;
        top: 0;
        bottom: 0;
        width: 4px;
        background: linear-gradient(to bottom, #1E40AF, #D97706);
        transform: translateX(-50%);
        border-radius: 2px;
    }
    
    .timeline-item {
        position: relative;
        margin-bottom: 50px;
        width: 100%;
    }
    
    .timeline-item:nth-child(odd) .timeline-content {
        margin-left: auto;
        margin-right: 0;
        padding-left: 60px;
        padding-right: 30px;
    }
    
    .timeline-item:nth-child(even) .timeline-content {
        margin-right: auto;
        margin-left: 0;
        padding-right: 60px;
        padding-left: 30px;
        text-align: right;
    }
    
    .timeline-year {
        position: absolute;
        left: 50%;
        top: 0;
        transform: translateX(-50%);
        background: #1E40AF;
        color: white;
        padding: 8px 20px;
        border-radius: 20px;
        font-weight: 600;
        z-index: 1;
        white-space: nowrap;
    }
    
    .timeline-dot {
        position: absolute;
        left: 50%;
        top: 40px;
        transform: translateX(-50%);
        width: 20px;
        height: 20px;
        background: white;
        border: 4px solid #1E40AF;
        border-radius: 50%;
        z-index: 1;
    }
    
    .timeline-content {
        width: 45%;
        background: white;
        padding: 30px;
        border-radius: 10px;
        box-shadow: 0 10px 30px rgba(0,0,0,0.1);
        position: relative;
    }
    
    .timeline-content::before {
        content: '';
        position: absolute;
        top: 30px;
        width: 20px;
        height: 20px;
        background: white;
        transform: rotate(45deg);
    }
    
    .timeline-item:nth-child(odd) .timeline-content::before {
        right: -10px;
    }
    
    .timeline-item:nth-child(even) .timeline-content::before {
        left: -10px;
    }
    
    @media (max-width: 768px) {
        .timeline::before {
            left: 30px;
        }
        
        .timeline-year {
            left: 30px;
            transform: translateX(0);
        }
        
        .timeline-dot {
            left: 30px;
            transform: translateX(0);
        }
        
        .timeline-content {
            width: calc(100% - 80px);
            margin-left: 80px !important;
            margin-right: 0 !important;
            padding: 20px !important;
            text-align: left !important;
        }
        
        .timeline-content::before {
            left: -10px !important;
            right: auto !important;
        }
    }
</style>
@endpush

@section('content')
    <!-- Hero Section -->
    <section class="hero-section" style="min-height: 60vh; padding: 150px 0 80px;">
        <div class="container">
            <div class="row">
                <div class="col-lg-8">
                    <h1 class="hero-title">Timeline HOBI</h1>
                    <p class="hero-subtitle">
                        Perjalanan visual Himpunan Orkes Barisan Indonesia dari awal kolaborasi hingga menjadi organisasi nasional
                    </p>
                </div>
            </div>
        </div>
    </section>

    <!-- Timeline Section -->
    <section class="section-padding bg-light">
        <div class="container">
            <div class="text-center mb-5">
                <!-- <span class="badge bg-primary mb-3">Perjalanan</span> -->
                <h2 class="section-title">Timeline Sejarah HOBI</h2>
                <p class="section-subtitle mx-auto">
                    Melihat perjalanan HOBI dari tahun ke tahun dalam membangun ekosistem marching band Indonesia
                </p>
            </div>

            <div class="timeline">
                @foreach($timeline_data as $index => $item)
                <div class="timeline-item">
                    <div class="timeline-year">{{ $item['year'] }}</div>
                    <div class="timeline-dot"></div>
                    <div class="timeline-content fade-in-up" style="animation-delay: {{ $index * 0.2 }}s">
                        <h4 class="mb-3" style="color: #1E40AF;">{{ $item['title'] }}</h4>
                        <p class="text-muted mb-0">{{ $item['description'] }}</p>
                    </div>
                </div>
                @endforeach
            </div>
        </div>
    </section>

    <!-- Detailed Timeline -->
    <section class="section-padding">
        <div class="container">
            <h3 class="text-center mb-5" style="color: #1E40AF;">Detail Timeline</h3>
            
            <div class="row g-4">
                <!-- 2017 -->
                <div class="col-lg-6">
                    <div class="card-hobi p-4 h-100">
                        <div class="d-flex align-items-center mb-3">
                            <div class="bg-primary rounded-circle p-3 me-3">
                                <span class="text-white fw-bold fs-5">2017</span>
                            </div>
                            <div>
                                <h5 class="mb-0">Awal Kolaborasi</h5>
                            </div>
                        </div>
                        <p class="text-muted mb-3">
                            Sejak tahun 2017, sejumlah pelaku kegiatan orkes barisan (marching band di Indonesia) 
                            mulai membangun kolaborasi dalam penyelenggaraan event, program pengembangan, serta kerja sama lintas daerah.
                        </p>
                        <ul class="text-muted mb-0">
                            <li>Berbagai pengalaman dan jaringan diperluas</li>
                            <li>Fokus pada peningkatan kualitas penyelenggaraan kegiatan</li>
                            <li>Awal terbentuknya komunitas nasional</li>
                        </ul>
                    </div>
                </div>

                <!-- 2018-2019 -->
                <div class="col-lg-6">
                    <div class="card-hobi p-4 h-100">
                        <div class="d-flex align-items-center mb-3">
                            <div class="bg-primary rounded-circle p-3 me-3">
                                <span class="text-white fw-bold fs-5">2018-19</span>
                            </div>
                            <div>
                                <h5 class="mb-0">Penguatan Jaringan & Program</h5>
                            </div>
                        </div>
                        <p class="text-muted mb-3">
                            Kolaborasi berkembang melalui keterlibatan berbagai Event Organizer dan komunitas di sejumlah daerah.
                        </p>
                        <ul class="text-muted mb-0">
                            <li>Kebutuhan sistem yang lebih terstruktur mulai dirasakan</li>
                            <li>Fokus pada aspek penjuran dan manajemen lomba</li>
                            <li>Koordinasi kegiatan semakin intensif</li>
                        </ul>
                    </div>
                </div>

                <!-- 2020-2022 -->
                <div class="col-lg-6">
                    <div class="card-hobi p-4 h-100">
                        <div class="d-flex align-items-center mb-3">
                            <div class="bg-primary rounded-circle p-3 me-3">
                                <span class="text-white fw-bold fs-5">2020-22</span>
                            </div>
                            <div>
                                <h5 class="mb-0">Adaptasi & Inisiatif Daring</h5>
                            </div>
                        </div>
                        <p class="text-muted mb-3">
                            Pandemi mendorong perubahan signifikan dalam penyelenggaraan kegiatan orkes barisan.
                        </p>
                        <ul class="text-muted mb-0">
                            <li>Pelaksanaan Asian Virtual Championship (2020)</li>
                            <li>Pengembangan Asian Music Games (2021)</li>
                            <li>Pengalaman penyelenggaraan lintas negara secara daring</li>
                            <li>Fondasi pengembangan sistem lomba yang berkelanjutan</li>
                        </ul>
                    </div>
                </div>

                <!-- 2024 -->
                <div class="col-lg-6">
                    <div class="card-hobi p-4 h-100">
                        <div class="d-flex align-items-center mb-3">
                            <div class="bg-primary rounded-circle p-3 me-3">
                                <span class="text-white fw-bold fs-5">2024</span>
                            </div>
                            <div>
                                <h5 class="mb-0">Pembentukan Organisasi Nasional</h5>
                            </div>
                        </div>
                        <p class="text-muted mb-3">
                            Seiring dengan kebutuhan akan penguatan koordinasi dan keberlanjutan program.
                        </p>
                        <ul class="text-muted mb-0">
                            <li>HOBI dibentuk sebagai organisasi berbadan hukum</li>
                            <li>Dideklarasikan pada 18 Oktober 2024 di Yogyakarta</li>
                            <li>Wadah kolaborasi nasional bagi pengembangan marching band</li>
                            <li>Pendekatan kolaboratif, terstruktur, dan adaptif</li>
                        </ul>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Note Section -->
    <section class="section-padding bg-light">
        <div class="container">
            <div class="row justify-content-center">
                <div class="col-lg-8">
                    <div class="card-hobi">
                        <div class="card-body text-center p-5">
                            <i class="fas fa-history fa-3x text-primary mb-4"></i>
                            <h4 class="mb-3" style="color: #1E40AF;">Catatan Sejarah</h4>
                            <p class="text-muted mb-0">
                                Sejarah ini disusun sebagai gambaran umum perjalanan pembentukan HOBI dan dapat diperbarui 
                                seiring perkembangan organisasi. Setiap tahap merupakan fondasi penting untuk membangun 
                                ekosistem marching band Indonesia yang lebih baik.
                            </p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>
@endsection

@push('scripts')
<script>
    // Animate timeline on scroll
    $(window).scroll(function() {
        $('.timeline-content').each(function() {
            const elementTop = $(this).offset().top;
            const elementBottom = elementTop + $(this).outerHeight();
            const viewportTop = $(window).scrollTop();
            const viewportBottom = viewportTop + $(window).height();
            
            if (elementBottom > viewportTop && elementTop < viewportBottom) {
                $(this).addClass('animated');
            }
        });
    });
    
    $(window).trigger('scroll');
</script>
@endpush