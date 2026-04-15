@extends('frontend.layouts.app')

@section('title', 'Struktur Organisasi - HOBI')
@section('description', 'Struktur organisasi Himpunan Orkes Barisan Indonesia (HOBI)')

@section('content')
    <!-- Hero Section -->
    <section class="hero-section" style="background: linear-gradient(135deg, #1E40AF 0%, #3B82F6 100%); min-height: 40vh; padding: 120px 0 60px;">
        <div class="container">
            <div class="row justify-content-center text-center">
                <div class="col-lg-8">
                    <h1 class="text-white mb-4">Struktur Organisasi HOBI</h1>
                    <p class="text-white-75 mb-0">
                        Kenali struktur kepengurusan dan mekanisme kerja Himpunan Orkes Barisan Indonesia
                    </p>
                </div>
            </div>
        </div>
    </section>

    <!-- Structure Content -->
    <section class="section-padding" style="padding: 80px 0;">
        <div class="container">
            <div class="row justify-content-center">
                <div class="col-lg-10">
                    <div class="card border-0 shadow-sm mb-5">
                        <div class="card-body p-5">
                            <div class="text-center mb-5">
                                <h2 class="mb-3" style="color: #1E40AF;">STRUKTUR ORGANISASI</h2>
                                <p class="text-muted">
                                    Struktur organisasi Himpunan Orkes Barisan Indonesia (HOBI) disusun dan ditetapkan sesuai 
                                    dengan akta pendirian organisasi sebagai dasar tata kelola dan pelaksanaan kegiatan.
                                </p>
                            </div>

                            <!-- Organizational Structure Diagram -->
                            <div class="structure-diagram mb-5">
                                <!-- Dewan Pengawas -->
                                <div class="text-center mb-5">
                                    <div class="position-relative">
                                        <div class="bg-danger text-white rounded-circle d-inline-flex align-items-center justify-content-center mb-3" style="width: 100px; height: 100px;">
                                            <i class="fas fa-eye fa-2x"></i>
                                        </div>
                                        <h5 class="mb-2">Dewan Pengawas</h5>
                                        <p class="mb-1"><strong>Sehat Kurniawan Saiman</strong></p>
                                        <p class="text-muted small">Melakukan pengawasan terhadap pelaksanaan kebijakan, tata kelola organisasi, serta penggunaan kewenangan pengurus</p>
                                    </div>
                                </div>

                                <!-- Connecting Line -->
                                <div class="d-flex justify-content-center mb-4">
                                    <div class="vertical-line" style="height: 50px; width: 2px; background-color: #dee2e6;"></div>
                                </div>

                                <!-- Ketua Umum -->
                                <div class="text-center mb-5">
                                    <div class="position-relative">
                                        <div class="bg-primary text-white rounded-circle d-inline-flex align-items-center justify-content-center mb-3" style="width: 90px; height: 90px;">
                                            <i class="fas fa-crown fa-lg"></i>
                                        </div>
                                        <h5 class="mb-2">Ketua Umum</h5>
                                        <p class="mb-1"><strong>Nancy Sambow</strong></p>
                                        <p class="text-muted small">Memimpin organisasi secara keseluruhan, menetapkan arah kebijakan strategis, serta mewakili HOBI</p>
                                    </div>
                                </div>

                                <!-- Wakil Ketua -->
                                <div class="row justify-content-center mb-5">
                                    <div class="col-md-4 mb-4">
                                        <div class="text-center">
                                            <div class="bg-success text-white rounded-circle d-inline-flex align-items-center justify-content-center mb-3" style="width: 80px; height: 80px;">
                                                <i class="fas fa-calendar-alt"></i>
                                            </div>
                                            <h6 class="mb-2">Wakil Ketua I (Event)</h6>
                                            <p class="mb-1"><strong>Ibar Budi Cahyono</strong></p>
                                            <p class="text-muted small">Mengkoordinasikan perencanaan dan pelaksanaan event resmi HOBI</p>
                                        </div>
                                    </div>
                                    <div class="col-md-4 mb-4">
                                        <div class="text-center">
                                            <div class="bg-info text-white rounded-circle d-inline-flex align-items-center justify-content-center mb-3" style="width: 80px; height: 80px;">
                                                <i class="fas fa-gavel"></i>
                                            </div>
                                            <h6 class="mb-2">Wakil Ketua II (Penjurian)</h6>
                                            <p class="mb-1"><strong>Ginanjar Kamil</strong></p>
                                            <p class="text-muted small">Mengkoordinasikan pengembangan dan pelaksanaan sistem penjurian HOBI</p>
                                        </div>
                                    </div>
                                    <div class="col-md-4 mb-4">
                                        <div class="text-center">
                                            <div class="bg-warning text-white rounded-circle d-inline-flex align-items-center justify-content-center mb-3" style="width: 80px; height: 80px;">
                                                <i class="fas fa-laptop-code"></i>
                                            </div>
                                            <h6 class="mb-2">Wakil Ketua III (Administrasi Sistem)</h6>
                                            <p class="mb-1"><strong>Shindu Saksono</strong></p>
                                            <p class="text-muted small">Mengelola dan mengoordinasikan sistem administrasi serta pendukung digital</p>
                                        </div>
                                    </div>
                                
                               <!-- Connecting Line -->
                                <div class="d-flex justify-content-center mb-4">
                                    <div class="vertical-line" style="height: 50px; width: 2px; background-color: #dee2e6;"></div>
                                </div>
                                <!-- Edukasi & Pengembangan -->
                                <div class="row justify-content-center mb-5">
                                    
                                    <div class="col-md-4 mb-4">
                                        <div class="text-center">
                                            <div class="bg-info text-white rounded-circle d-inline-flex align-items-center justify-content-center mb-3" style="width: 80px; height: 80px;">
                                                <i class="fas fa-gavel"></i>
                                            </div>
                                            <h6 class="mb-2">Koordinator Program</h6>
                                            <p class="mb-1"><strong>Dhiya'ul Fajri</strong></p>
                                            <p class="text-muted small">Mengkoordinasikan pemrograman HOBI serta Edukasi</p>
                                        </div>
                                    </div>
                                    
                                </div>

                                </div>

                                <!-- Sekretaris & Bendahara -->
                                <div class="row justify-content-center">
                                    <div class="col-md-6 mb-4">
                                        <div class="text-center">
                                            <div class="bg-purple text-white rounded-circle d-inline-flex align-items-center justify-content-center mb-3" style="width: 80px; height: 80px; background-color: #8B5CF6;">
                                                <i class="fas fa-file-alt"></i>
                                            </div>
                                            <h6 class="mb-2">Sekretaris</h6>
                                            <p class="mb-1"><strong>Nyoman Yudhana</strong></p>
                                            <p class="text-muted small">Mengelola administrasi organisasi, korespondensi resmi, dan dokumentasi</p>
                                        </div>
                                    </div>
                                    <div class="col-md-6 mb-4">
                                        <div class="text-center">
                                            <div class="bg-pink text-white rounded-circle d-inline-flex align-items-center justify-content-center mb-3" style="width: 80px; height: 80px; background-color: #EC4899;">
                                                <i class="fas fa-money-bill-alt"></i>
                                            </div>
                                            <h6 class="mb-2">Bendahara</h6>
                                            <p class="mb-1"><strong>Nur Rahmansyah</strong></p>
                                            <p class="text-muted small">Mengelola keuangan organisasi secara transparan dan akuntabel</p>
                                        </div>
                                    </div>
                                </div>
                            </div>

                        </div>
                    </div>

                    <!-- Catatan -->
                    <div class="alert alert-info border-0 shadow-sm">
                        <div class="d-flex">
                            <div class="flex-shrink-0">
                                <i class="fas fa-info-circle fa-lg mt-1"></i>
                            </div>
                            <div class="flex-grow-1 ms-3">
                                <h5 class="alert-heading mb-2">Catatan</h5>
                                <p class="mb-0">
                                    Struktur organisasi ini merupakan struktur resmi HOBI sebagaimana tercantum dalam akta pendirian organisasi.
                                </p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <style>
        .vertical-line {
            position: relative;
        }
        .vertical-line:before {
            content: '';
            position: absolute;
            top: -10px;
            left: 50%;
            transform: translateX(-50%);
            width: 10px;
            height: 10px;
            background-color: #dee2e6;
            border-radius: 50%;
        }
        .vertical-line:after {
            content: '';
            position: absolute;
            bottom: -10px;
            left: 50%;
            transform: translateX(-50%);
            width: 10px;
            height: 10px;
            background-color: #dee2e6;
            border-radius: 50%;
        }
        .structure-diagram .rounded-circle {
            transition: transform 0.3s ease;
        }
        .structure-diagram .rounded-circle:hover {
            transform: scale(1.05);
        }
    </style>
@endsection