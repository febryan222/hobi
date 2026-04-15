@extends('frontend.layouts.app')

@section('title', 'Bidang & Program - HOBI')
@section('description', 'Bidang dan Program Himpunan Orkes Barisan Indonesia (HOBI)')

@section('content')
    <!-- Hero Section -->
    <section class="hero-section" style="background: linear-gradient(135deg, #1E40AF 0%, #3B82F6 100%); min-height: 40vh; padding: 120px 0 60px;">
        <div class="container">
            <div class="row justify-content-center text-center">
                <div class="col-lg-8">
                    <h1 class="text-white mb-4">Bidang & Program HOBI</h1>
                    <p class="text-white-75 mb-0">
                        Program-program strategis untuk pengembangan ekosistem orkes barisan di Indonesia
                    </p>
                </div>
            </div>
        </div>
    </section>

    <!-- Introduction Section -->
    <section class="section-padding" style="padding: 80px 0 40px;">
        <div class="container">
            <div class="row justify-content-center">
                <div class="col-lg-10">
                    <div class="text-center mb-5">
                        <h2 class="mb-3" style="color: #1E40AF;">BIDANG & PROGRAM</h2>
                        <p class="lead text-muted">
                            Himpunan Orkes Barisan Indonesia (HOBI) menjalankan berbagai bidang dan program 
                            sebagai bagian dari fungsi operasional organisasi untuk mendukung pengembangan 
                            ekosistem orkes barisan di Indonesia.
                        </p>
                        <p class="text-muted">
                            Bidang dan program ini dirancang untuk menjaga kualitas kegiatan, konsistensi standar, 
                            serta keberlanjutan pengembangan sumber daya manusia.
                        </p>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Bidang Section -->
    <section class="section-padding bg-light" style="padding: 60px 0;">
        <div class="container">
            <div class="row justify-content-center">
                <div class="col-lg-10">
                    <!-- Bidang 1: Event & Kompetisi -->
                    <div class="card border-0 shadow-sm mb-5">
                        <div class="card-body p-5">
                            <div class="row align-items-center">
                                <div class="col-lg-3 text-center mb-4 mb-lg-0">
                                    <div class="bg-primary text-white rounded-circle d-inline-flex align-items-center justify-content-center" style="width: 120px; height: 120px;">
                                        <i class="fas fa-trophy fa-3x"></i>
                                    </div>
                                </div>
                                <div class="col-lg-9">
                                    <h3 class="mb-3" style="color: #1E40AF;">Event & Kompetisi</h3>
                                    <p class="text-muted mb-4">
                                        Bidang Event & Kompetisi berfokus pada perencanaan, penyelenggaraan, dan koordinasi
                                        kegiatan lomba yang berada di bawah payung HOBI, baik yang diselenggarakan langsung oleh
                                        HOBI maupun yang dilaksanakan melalui kerja sama dengan Event Organizer daerah.
                                    </p>
                                    <div class="bg-light-blue p-4 rounded">
                                        <h6 class="mb-2"><i class="fas fa-check-circle text-success me-2"></i>Fungsi Utama</h6>
                                        <p class="text-muted small mb-0">
                                            Bidang ini memastikan setiap event berjalan sesuai sistem, standar, dan arah kebijakan
                                            organisasi, serta memiliki klasifikasi dan jalur kurasi yang jelas.
                                        </p>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Bidang 2: Penjurian & Kualitas -->
                    <div class="card border-0 shadow-sm mb-5">
                        <div class="card-body p-5">
                            <div class="row align-items-center">
                                <div class="col-lg-3 text-center mb-4 mb-lg-0 order-lg-2">
                                    <div class="bg-success text-white rounded-circle d-inline-flex align-items-center justify-content-center" style="width: 120px; height: 120px;">
                                        <i class="fas fa-balance-scale fa-3x"></i>
                                    </div>
                                </div>
                                <div class="col-lg-9 order-lg-1">
                                    <h3 class="mb-3" style="color: #1E40AF;">Penjurian & Kualitas</h3>
                                    <p class="text-muted mb-4">
                                        Bidang Penjurian & Kualitas bertanggung jawab atas pengembangan dan penerapan sistem
                                        penjurian HOBI, termasuk standar penilaian, mekanisme kerja dewan juri, serta penjagaan
                                        integritas proses penilaian dan pengembangan kapasitas dewan juri.
                                    </p>
                                    <div class="bg-light-green p-4 rounded">
                                        <h6 class="mb-2"><i class="fas fa-star text-warning me-2"></i>Fondasi Kualitas</h6>
                                        <p class="text-muted small mb-0">
                                            Bidang ini menjadi fondasi objektivitas dan kualitas dalam setiap event resmi HOBI
                                            maupun event mitra yang berada dalam skema kurasi HOBI.
                                        </p>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Bidang 3: Edukasi & Pengembangan -->
                    <div class="card border-0 shadow-sm mb-5">
                        <div class="card-body p-5">
                            <div class="row align-items-center">
                                <div class="col-lg-3 text-center mb-4 mb-lg-0">
                                    <div class="bg-warning text-white rounded-circle d-inline-flex align-items-center justify-content-center" style="width: 120px; height: 120px;">
                                        <i class="fas fa-graduation-cap fa-3x"></i>
                                    </div>
                                </div>
                                <div class="col-lg-9">
                                    <h3 class="mb-3" style="color: #1E40AF;">Edukasi & Pengembangan</h3>
                                    <p class="text-muted mb-4">
                                        Bidang Edukasi & Pengembangan berfokus pada kegiatan edukasi, pelatihan, dan pengembangan
                                        kapasitas sumber daya manusia di bidang orkes barisan.
                                    </p>
                                    <div class="bg-light-yellow p-4 rounded">
                                        <h6 class="mb-2"><i class="fas fa-book text-info me-2"></i>Program Edukasi</h6>
                                        <p class="text-muted small mb-0">
                                            Program edukasi dirancang untuk mendukung peningkatan kompetensi teknis, pemahaman
                                            sistem dan standar, serta penguatan peran pelaku orkes barisan di berbagai daerah.
                                        </p>
                                    </div>
                                    
                                    <!-- Koordinator Program -->
                                    <div class="mt-4 pt-4 border-top">
                                        <div class="d-flex align-items-center">
                                            <div class="flex-shrink-0">
                                                <div class="bg-purple text-white rounded-circle d-flex align-items-center justify-content-center" style="width: 60px; height: 60px;">
                                                    <i class="fas fa-user-tie"></i>
                                                </div>
                                            </div>
                                            <div class="flex-grow-1 ms-3">
                                                <h6 class="mb-1">Koordinator Program</h6>
                                                <p class="mb-0 text-muted"><strong>Dhiya'ul Fajri</strong></p>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Catatan Section -->
    <section class="section-padding" style="padding: 60px 0;">
        <div class="container">
            <div class="row justify-content-center">
                <div class="col-lg-8">
                    <div class="alert alert-info border-0 shadow-sm">
                        <div class="d-flex">
                            <div class="flex-shrink-0">
                                <i class="fas fa-info-circle fa-2x mt-1"></i>
                            </div>
                            <div class="flex-grow-1 ms-4">
                                <h5 class="alert-heading mb-3">Catatan</h5>
                                <p class="mb-0">
                                    Bidang dan program merupakan ruang kerja operasional organisasi yang dibentuk sesuai
                                    kebutuhan HOBI dan tidak selalu mencerminkan struktur kepengurusan formal sebagaimana
                                    tercantum dalam akta pendirian organisasi.
                                </p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <style>
        .bg-light-blue {
            background-color: rgba(59, 130, 246, 0.1) !important;
            border-left: 4px solid #3B82F6;
        }
        .bg-light-green {
            background-color: rgba(34, 197, 94, 0.1) !important;
            border-left: 4px solid #22C55E;
        }
        .bg-light-yellow {
            background-color: rgba(245, 158, 11, 0.1) !important;
            border-left: 4px solid #F59E0B;
        }
        .bg-purple {
            background-color: #8B5CF6;
        }
        .card {
            transition: transform 0.3s ease;
        }
        .card:hover {
            transform: translateY(-5px);
        }
    </style>
@endsection