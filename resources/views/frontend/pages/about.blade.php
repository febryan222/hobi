@extends('frontend.layouts.app')

@section('title', 'Tentang HOBI - Himpunan Orkes Barisan Indonesia')
@section('description', 'Tentang HOBI, organisasi nasional yang berfokus pada pengembangan ekosistem orkes barisan (marching band) di Indonesia')

@section('content')
    <!-- Hero Section -->
    <section class="hero-section" style="min-height: 60vh; padding: 150px 0 80px;">
        <div class="container">
            <div class="row">
                <div class="col-lg-8">
                    <h1 class="hero-title">Tentang HOBI</h1>
                    <p class="hero-subtitle">
                        Himpunan Orkes Barisan Indonesia (HOBI) adalah organisasi nasional yang bergerak di bidang orkes barisan, 
                        yaitu aktivitas musik kolektif yang disajikan dalam formasi barisan atau pergerakan terstruktur, yang dalam praktiknya dikenal secara luas sebagai marching band dan drumband.
                    </p>
                </div>
            </div>
        </div>
    </section>

    <!-- About Content -->
    <section class="section-padding">
        <div class="container">
            <div class="row">
                <div class="col-lg-8">
                    <div class="mb-5">
                        <h2 class="mb-4" style="color: #1E40AF;">Himpunan Orkes Barisan Indonesia (HOBI)</h2>
                        <p class="mb-4">
                            HOBI dibentuk sebagai ruang kolaborasi untuk memperkuat ekosistem orkes barisan di Indonesia 
                            melalui pendekatan yang terstruktur, inklusif, dan berkelanjutan.
                        </p>
                    </div>

                    <!-- Latar Belakang -->
                    <div class="mb-5">
                        <h3 class="mb-4" style="color: #1E40AF;">Latar Belakang</h3>
                        <p class="mb-4">
                            Perkembangan kegiatan orkes barisan di Indonesia tumbuh dengan beragam karakter, bentuk, 
                            dan penyelenggaraan di berbagai daerah. Kondisi ini memerlukan wadah yang mampu menjembatani 
                            kebutuhan koordinasi, standardisasi, serta pengembangan kualitas kegiatan tanpa menghilangkan 
                            kekhasan lokal.
                        </p>
                        <p>
                            HOBI hadir untuk menjawab kebutuhan tersebut dengan membangun sistem, standar, dan mekanisme 
                            kerja yang dapat digunakan bersama oleh berbagai pemangku kepentingan, baik dalam penyelenggaraan 
                            event, penjurian, maupun pengembangan sumber daya manusia.
                        </p>
                    </div>

                    <!-- Mandat dan Peran -->
                    <div class="mb-5">
                        <h3 class="mb-4" style="color: #1E40AF;">Mandat dan Peran</h3>
                        <div class="row g-4">
                            <div class="col-md-6">
                                <div class="card-hobi p-4 h-100">
                                    <div class="card-icon">
                                        <i class="fas fa-calendar-alt"></i>
                                    </div>
                                    <h5 class="mb-3">Penyelenggaraan Event</h5>
                                    <p class="text-muted mb-0">
                                        Menyelenggaraan program dan event resmi HOBI
                                    </p>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="card-hobi p-4 h-100">
                                    <div class="card-icon">
                                        <i class="fas fa-handshake"></i>
                                    </div>
                                    <h5 class="mb-3">Kemitraan</h5>
                                    <p class="text-muted mb-0">
                                        Membangun kemitraan dengan Event Organizer dan komunitas daerah
                                    </p>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="card-hobi p-4 h-100">
                                    <div class="card-icon">
                                        <i class="fas fa-gavel"></i>
                                    </div>
                                    <h5 class="mb-3">Sistem Penjurian</h5>
                                    <p class="text-muted mb-0">
                                        Mengembangkan dan menjaga sistem serta standar penjurian
                                    </p>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="card-hobi p-4 h-100">
                                    <div class="card-icon">
                                        <i class="fas fa-graduation-cap"></i>
                                    </div>
                                    <h5 class="mb-3">Pengembangan SDM</h5>
                                    <p class="text-muted mb-0">
                                        Mendukung peningkatan kualitas kegiatan dan sumber daya manusia
                                    </p>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Pendekatan Organisasi -->
                    <div class="mb-5">
                        <h3 class="mb-4" style="color: #1E40AF;">Pendekatan Organisasi</h3>
                        <p class="mb-4">
                            HOBI menjalankan pendekatan kolaboratif dan terbuka, dengan menghormati keberagaman bentuk kegiatan 
                            serta kreativitas daerah. Setiap kerja sama dan program dikembangkan dengan prinsip transparansi, 
                            konsistensi standar, dan keberlanjutan jangka panjang.
                        </p>
                        <div class="row g-3">
                            <div class="col-md-4">
                                <div class="bg-light p-3 rounded text-center">
                                    <i class="fas fa-users fs-2 text-primary mb-2"></i>
                                    <h6 class="mb-0">Kolaboratif</h6>
                                </div>
                            </div>
                            <div class="col-md-4">
                                <div class="bg-light p-3 rounded text-center">
                                    <i class="fas fa-eye fs-2 text-primary mb-2"></i>
                                    <h6 class="mb-0">Transparan</h6>
                                </div>
                            </div>
                            <div class="col-md-4">
                                <div class="bg-light p-3 rounded text-center">
                                    <i class="fas fa-infinity fs-2 text-primary mb-2"></i>
                                    <h6 class="mb-0">Berkelanjutan</h6>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Legalitas -->
                    <div class="mb-5">
                        <h3 class="mb-4" style="color: #1E40AF;">Legalitas</h3>
                        <p class="mb-4">
                            HOBI merupakan organisasi berbadan hukum yang didirikan dan dijalankan sesuai dengan ketentuan 
                            peraturan perundang-undangan yang berlaku di Indonesia, dengan struktur kepengurusan dan mekanisme 
                            kerja yang ditetapkan berdasarkan akta pendirian organisasi.
                        </p>
                        <div class="alert alert-primary">
                            <div class="d-flex">
                                <i class="fas fa-file-contract fs-3 me-3 text-primary"></i>
                                <div>
                                    <h5 class="mb-1">Organisasi Berbadan Hukum</h5>
                                    <p class="mb-0">HOBI didirikan secara resmi sesuai dengan peraturan perundang-undangan Indonesia</p>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Sidebar -->
                <div class="col-lg-4">
                    <!-- Navigation -->
                    <!-- <div class="card-hobi mb-4">
                        <div class="card-body">
                            <h5 class="card-title mb-4" style="color: #1E40AF;">Menu Tentang HOBI</h5>
                            <ul class="list-unstyled mb-0">
                                <li class="mb-3">
                                    <a href="{{ route('about') }}" class="d-flex align-items-center text-decoration-none">
                                        <i class="fas fa-info-circle me-3 text-primary"></i>
                                        <span>Tentang HOBI</span>
                                    </a>
                                </li>
                                <li class="mb-3">
                                    <a href="{{ route('history') }}" class="d-flex align-items-center text-decoration-none">
                                        <i class="fas fa-history me-3 text-primary"></i>
                                        <span>Sejarah HOBI</span>
                                    </a>
                                </li>
                                <li class="mb-3">
                                    <a href="{{ route('timeline') }}" class="d-flex align-items-center text-decoration-none">
                                        <i class="fas fa-stream me-3 text-primary"></i>
                                        <span>Timeline</span>
                                    </a>
                                </li>
                                <li class="mb-3">
                                    <a href="{{ route('structure') }}" class="d-flex align-items-center text-decoration-none">
                                        <i class="fas fa-sitemap me-3 text-primary"></i>
                                        <span>Struktur Organisasi</span>
                                    </a>
                                </li>
                                <li>
                                    <a href="{{ route('program') }}" class="d-flex align-items-center text-decoration-none">
                                        <i class="fas fa-tasks me-3 text-primary"></i>
                                        <span>Bidang & Program</span>
                                    </a>
                                </li>
                            </ul>
                        </div>
                    </div> -->

                    <!-- Komitmen -->
                    <!-- <div class="card-hobi mb-4">
                        <div class="card-body">
                            <h5 class="card-title mb-3" style="color: #1E40AF;">Komitmen HOBI</h5>
                            <p class="text-muted mb-0">
                                HOBI berkomitmen untuk menjaga transparansi, konsistensi standar, serta keberlanjutan program, 
                                dengan tetap menghargai keberagaman karakter dan kreativitas kegiatan di berbagai daerah.
                            </p>
                        </div>
                    </div> -->

                    <!-- Contact Info -->
                    <!-- <div class="card-hobi">
                        <div class="card-body">
                            <h5 class="card-title mb-3" style="color: #1E40AF;">Informasi Kontak</h5>
                            <ul class="list-unstyled mb-0">
                                <li class="mb-3">
                                    <i class="fas fa-envelope text-primary me-2"></i>
                                    <span>info@hobi.or.id</span>
                                </li>
                                <li class="mb-3">
                                    <i class="fas fa-globe text-primary me-2"></i>
                                    <span>Indonesia</span>
                                </li>
                                <li>
                                    <i class="fas fa-clock text-primary me-2"></i>
                                    <span>Senin - Jumat: 09.00 - 17.00 WIB</span>
                                </li>
                            </ul>
                            <a href="{{ route('contact') }}" class="btn btn-hobi w-100 mt-4">
                                <i class="fas fa-paper-plane me-2"></i>Hubungi Kami
                            </a>
                        </div>
                    </div> -->
                </div>
            </div>
        </div>
    </section>
@endsection