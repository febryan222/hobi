@extends('frontend.layouts.app')

@section('title', 'Event - HOBI')
@section('description', 'Event dan Lomba di bawah Himpunan Orkes Barisan Indonesia (HOBI)')

@section('content')
    <!-- Hero Section -->
    <section class="hero-section" style="background: linear-gradient(135deg, #1E40AF 0%, #3B82F6 100%); min-height: 40vh; padding: 120px 0 60px;">
        <div class="container">
            <div class="row justify-content-center text-center">
                <div class="col-lg-8">
                    <h1 class="text-white mb-4">Event HOBI</h1>
                    <p class="text-white-75 mb-0">
                        Kegiatan kompetisi orkes barisan dengan sistem terstruktur dan berstandar nasional
                    </p>
                </div>
            </div>
        </div>
    </section>

     <!-- Upcoming Events - Data dari Database -->
 
@include('frontend.events.upcoming', ['events' => $events])

    <!-- Introduction Section -->
    <section class="section-padding" style="padding: 80px 0 40px;">
        <div class="container">
            <div class="row justify-content-center">
                <div class="col-lg-10">
                    <div class="text-center mb-5">
                        <h2 class="mb-3" style="color: #1E40AF;">EVENT</h2>
                        <p class="lead text-muted">
                            Himpunan Orkes Barisan Indonesia (HOBI) menyelenggarakan dan bekerja sama dalam berbagai
                            kegiatan event dan lomba orkes barisan yang dilaksanakan melalui mekanisme yang terstruktur,
                            transparan, dan berkelanjutan.
                        </p>
                        <p class="text-muted">
                            Untuk menjaga kejelasan peran dan tanggung jawab, kegiatan event dan lomba di bawah HOBI
                            diklasifikasikan ke dalam dua kategori utama.
                        </p>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Event Classification -->
    <section class="section-padding bg-light" style="padding: 60px 0;">
        <div class="container">
            <div class="row justify-content-center mb-5">
                <div class="col-lg-10 text-center">
                    <h3 class="mb-4" style="color: #1E40AF;">Klasifikasi Event HOBI</h3>
                    <p class="text-muted">Memahami perbedaan jenis event untuk partisipasi yang tepat</p>
                </div>
            </div>

            <div class="row justify-content-center g-4">
                <!-- Event Resmi HOBI -->
                <div class="col-lg-6">
                    <div class="card border-0 shadow-sm h-100">
                        <div class="card-body p-5">
                            <div class="text-center mb-4">
                                <div class="bg-primary text-white rounded-circle d-inline-flex align-items-center justify-content-center mb-3" style="width: 100px; height: 100px;">
                                    <i class="fas fa-home fa-3x"></i>
                                </div>
                                <h3 class="mb-3" style="color: #1E40AF;">Event Resmi HOBI</h3>
                            </div>
                            
                            <div class="event-features mb-4">
                                <div class="d-flex mb-3">
                                    <div class="flex-shrink-0">
                                        <i class="fas fa-check-circle text-success me-3 fa-lg"></i>
                                    </div>
                                    <div class="flex-grow-1">
                                        <p class="mb-0 text-muted">
                                            Kegiatan yang diselenggarakan langsung oleh HOBI sebagai penyelenggara utama.
                                        </p>
                                    </div>
                                </div>
                                
                                <div class="d-flex mb-3">
                                    <div class="flex-shrink-0">
                                        <i class="fas fa-check-circle text-success me-3 fa-lg"></i>
                                    </div>
                                    <div class="flex-grow-1">
                                        <p class="mb-0 text-muted">
                                            Perencanaan, pelaksanaan, sistem lomba, serta penjurian berada di bawah kendali dan tanggung jawab organisasi.
                                        </p>
                                    </div>
                                </div>
                                
                                <div class="d-flex">
                                    <div class="flex-shrink-0">
                                        <i class="fas fa-check-circle text-success me-3 fa-lg"></i>
                                    </div>
                                    <div class="flex-grow-1">
                                        <p class="mb-0 text-muted">
                                            Dapat menjadi bagian dari jalur kurasi nasional sesuai kebijakan dan ketentuan yang berlaku.
                                        </p>
                                    </div>
                                </div>
                            </div>
                            
                            <div class="mt-4 pt-4 border-top">
                                <div class="badge bg-primary-subtle text-primary p-3">
                                    <i class="fas fa-shield-alt me-2"></i>Penanggung Jawab Utama: HOBI
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Event Mitra HOBI -->
                <div class="col-lg-6">
                    <div class="card border-0 shadow-sm h-100">
                        <div class="card-body p-5">
                            <div class="text-center mb-4">
                                <div class="bg-success text-white rounded-circle d-inline-flex align-items-center justify-content-center mb-3" style="width: 100px; height: 100px;">
                                    <i class="fas fa-handshake fa-3x"></i>
                                </div>
                                <h3 class="mb-3" style="color: #1E40AF;">Event Mitra HOBI</h3>
                            </div>
                            
                            <div class="event-features mb-4">
                                <div class="d-flex mb-3">
                                    <div class="flex-shrink-0">
                                        <i class="fas fa-check-circle text-success me-3 fa-lg"></i>
                                    </div>
                                    <div class="flex-grow-1">
                                        <p class="mb-0 text-muted">
                                            Kegiatan yang diselenggarakan oleh Event Organizer daerah atau pihak lain dalam skema kemitraan dengan HOBI.
                                        </p>
                                    </div>
                                </div>
                                
                                <div class="d-flex mb-3">
                                    <div class="flex-shrink-0">
                                        <i class="fas fa-check-circle text-success me-3 fa-lg"></i>
                                    </div>
                                    <div class="flex-grow-1">
                                        <p class="mb-0 text-muted">
                                            HOBI berperan sebagai mitra strategis yang menyediakan sistem lomba, dewan juri, serta mekanisme kurasi.
                                        </p>
                                    </div>
                                </div>
                                
                                <div class="d-flex">
                                    <div class="flex-shrink-0">
                                        <i class="fas fa-check-circle text-success me-3 fa-lg"></i>
                                    </div>
                                    <div class="flex-grow-1">
                                        <p class="mb-0 text-muted">
                                            Penyelenggara tetap memiliki tanggung jawab operasional atas pelaksanaan event.
                                        </p>
                                    </div>
                                </div>
                            </div>
                            
                            <div class="mt-4 pt-4 border-top">
                                <div class="badge bg-success-subtle text-success p-3">
                                    <i class="fas fa-users me-2"></i>Kerjasama Strategis
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Sistem dan Penjurian Section -->
    <section class="section-padding" style="padding: 80px 0;">
        <div class="container">
            <div class="row justify-content-center">
                <div class="col-lg-10">
                    <div class="row align-items-center">
                        <div class="col-lg-4 text-center mb-5 mb-lg-0">
                            <div class="bg-warning text-white rounded-circle d-inline-flex align-items-center justify-content-center" style="width: 150px; height: 150px;">
                                <i class="fas fa-balance-scale-right fa-4x"></i>
                            </div>
                        </div>
                        <div class="col-lg-8">
                            <h3 class="mb-4" style="color: #1E40AF;">Sistem dan Penjurian</h3>
                            <p class="text-muted mb-4">
                                Setiap event dan lomba yang berada dalam skema HOBI dilaksanakan dengan sistem penjurian
                                yang mengedepankan objektivitas, integritas, dan kualitas penilaian.
                            </p>
                            <div class="bg-light-yellow p-4 rounded">
                                <h6 class="mb-3"><i class="fas fa-cogs text-warning me-2"></i>Mekanisme Pengelolaan</h6>
                                <p class="text-muted small mb-0">
                                    Pengelolaan sistem penjurian dilakukan melalui mekanisme yang dirancang untuk menjaga
                                    konsistensi proses, transparansi hasil, serta pengembangan kapasitas dewan juri.
                                </p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Kurasi dan Klasifikasi Section -->
    <section class="section-padding bg-light" style="padding: 80px 0;">
        <div class="container">
            <div class="row justify-content-center">
                <div class="col-lg-10">
                    <div class="row align-items-center">
                        <div class="col-lg-8 mb-5 mb-lg-0">
                            <h3 class="mb-4" style="color: #1E40AF;">Kurasi dan Klasifikasi</h3>
                            <p class="text-muted mb-4">
                                HOBI menerapkan mekanisme kurasi untuk memastikan kualitas dan kesesuaian kegiatan event
                                dan lomba dengan kebijakan organisasi.
                            </p>
                            <div class="bg-light-blue p-4 rounded">
                                <h6 class="mb-3"><i class="fas fa-filter text-primary me-2"></i>Prinsip Kurasi</h6>
                                <p class="text-muted small mb-0">
                                    Kurasi dilakukan berdasarkan sistem, pelaksanaan, dan hasil kegiatan, tanpa menghilangkan
                                    karakter dan kekhasan masing-masing event.
                                </p>
                            </div>
                        </div>
                        <div class="col-lg-4 text-center">
                            <div class="bg-info text-white rounded-circle d-inline-flex align-items-center justify-content-center" style="width: 150px; height: 150px;">
                                <i class="fas fa-sliders-h fa-4x"></i>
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
                                <h5 class="alert-heading mb-3">Catatan Penting</h5>
                                <p class="mb-0">
                                    Klasifikasi event, sistem lomba, serta mekanisme kurasi disesuaikan dengan kebutuhan dan
                                    konteks kegiatan, serta tidak mengurangi peran dan identitas penyelenggara mitra.
                                </p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>


    <style>
        .bg-light-yellow {
            background-color: rgba(245, 158, 11, 0.1) !important;
            border-left: 4px solid #F59E0B;
        }
        .bg-light-blue {
            background-color: rgba(59, 130, 246, 0.1) !important;
            border-left: 4px solid #3B82F6;
        }
        .bg-primary-subtle {
            background-color: rgba(59, 130, 246, 0.15) !important;
        }
        .bg-success-subtle {
            background-color: rgba(34, 197, 94, 0.15) !important;
        }
        .card {
            transition: transform 0.3s ease, box-shadow 0.3s ease;
        }
        .card:hover {
            transform: translateY(-5px);
            box-shadow: 0 10px 25px rgba(0, 0, 0, 0.1) !important;
        }
        .event-features i {
            min-width: 24px;
        }
        .date-badge {
            width: 70px;
            display: inline-block;
        }
        .event-image img {
            transition: transform 0.3s ease;
        }
        .event-image:hover img {
            transform: scale(1.05);
        }
        .event-image .fa-calendar-alt {
            opacity: 0.5;
        }
    </style>
@endsection