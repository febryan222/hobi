<nav class="navbar navbar-hobi navbar-expand-lg">
    <div class="container">
        <!-- Logo -->
        <a class="navbar-brand" href="{{ url('/') }}">
            <div class="d-flex align-items-center">
                <!-- Logo Image -->
                <div class="me-2">
                    <img src="{{ asset('image/logo/logo.webp') }}" 
                        alt="HOBI Logo" 
                        width="50" 
                        height="40"
                        class="d-inline-block align-top">
                </div>
                <div>
                    <div class="fw-bold fs-5" style="color: #1E40AF;">HOBI</div>
                    <div class="text-muted" style="font-size: 0.75rem;">Himpunan Orkes Barisan Indonesia</div>
                </div>
            </div>
        </a>
        
        <!-- Mobile Toggle -->
        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
            <span class="navbar-toggler-icon"></span>
        </button>
        
        <!-- Menu -->
        <div class="collapse navbar-collapse" id="navbarNav">
            <ul class="navbar-nav ms-auto">
                <li class="nav-item">
                    <a class="nav-link" href="{{ route('home') }}">Beranda</a>
                </li>
                
                <!-- Tentang HOBI Dropdown -->
                <li class="nav-item dropdown">
                    <a class="nav-link dropdown-toggle {{ request()->is('tentang-hobi*') ? 'active' : '' }}" 
                       href="#" role="button" data-bs-toggle="dropdown">
                        Tentang HOBI
                    </a>
                    <ul class="dropdown-menu">
                        <li><a class="dropdown-item" href="{{ url('/tentang-hobi') }}">Tentang HOBI</a></li>
                        <li><a class="dropdown-item" href="{{ url('/sejarah') }}">Sejarah HOBI</a></li>
                        <li><a class="dropdown-item" href="{{ url('/timeline') }}">Timeline</a></li>
                    </ul>
                </li>
                
                <li class="nav-item">
                    <a class="nav-link {{ request()->is('struktur-organisasi*') ? 'active' : '' }}" 
                       href="{{ url('/struktur-organisasi') }}">Struktur Organisasi</a>
                </li>
                
                <li class="nav-item">
                    <a class="nav-link {{ request()->is('bidang-program*') ? 'active' : '' }}" 
                       href="{{ url('/bidang-program') }}">Bidang & Program</a>
                </li>
                
                <li class="nav-item">
                    <a class="nav-link {{ request()->is('event-lomba*') ? 'active' : '' }}" 
                       href="{{ url('/event-lomba') }}">Event</a>
                </li>
                
                <li class="nav-item">
                    <a class="nav-link {{ request()->is('galeri*') ? 'active' : '' }}" 
                       href="{{ url('/galeri') }}">Galeri</a>
                </li>
                
                <li class="nav-item">
                    <a class="nav-link {{ request()->is('kemitraan*') ? 'active' : '' }}" 
                       href="{{ url('/kemitraan') }}">Kemitraan</a>
                </li>
                
                <li class="nav-item">
                    <a class="nav-link {{ request()->is('kontak*') ? 'active' : '' }}" 
                       href="{{ url('/kontak') }}">Kontak</a>
                </li>
                
                <!-- Admin Login (visible to all) -->
                <!-- <li class="nav-item ms-lg-2">
                    <a class="btn btn-outline-hobi btn-sm" href="{{ url('/login') }}">
                        <i class="fas fa-sign-in-alt me-1"></i> Admin Login
                    </a>
                </li> -->
            </ul>
        </div>
    </div>
</nav>