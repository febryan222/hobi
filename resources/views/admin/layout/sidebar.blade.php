<div id="sidebar">
    <!-- Logo & Brand -->
    <div class="sidebar-header text-center">
        <h4 class="mb-0">
            <i class="fas fa-drum text-warning"></i>
            <span class="ms-2">HOBI Admin</span>
        </h4>
        <small class="text-white-50">Himpunan Orkes Barisan Indonesia</small>
    </div>
    
    <!-- Menu -->
    <div class="sidebar-menu">
        <ul class="nav flex-column">
            <li class="nav-item">
                <a href="{{ route('admin.dashboard') }}" 
                   class="nav-link @if(request()->routeIs('admin.dashboard')) active @endif">
                    <i class="fas fa-tachometer-alt"></i>
                    Dashboard
                </a>
            </li>
            
            <li class="nav-item">
                <a href="{{ route('pages.index') }}" 
                   class="nav-link @if(request()->routeIs('pages.*')) active @endif">
                    <i class="fas fa-file-alt"></i>
                    Halaman
                </a>
            </li>
            
            <li class="nav-item">
                <a href="{{ route('events.index') }}" 
                   class="nav-link @if(request()->routeIs('events.*')) active @endif">
                    <i class="fas fa-calendar-alt"></i>
                    Event
                </a>
            </li>
            
            <li class="nav-item">
                <a href="{{ route('galleries.index') }}" 
                   class="nav-link @if(request()->routeIs('galleries.*')) active @endif">
                    <i class="fas fa-images"></i>
                    Galeri Foto
                </a>
            </li>
            
            <li class="nav-item">
                <a href="{{ route('partnerships.index') }}" 
                   class="nav-link @if(request()->routeIs('partnerships.*')) active @endif">
                    <i class="fas fa-handshake"></i>
                    Kemitraan
                </a>
            </li>
            
            <li class="nav-item">
                <a href="#" class="nav-link">
                    <i class="fas fa-cog"></i>
                    Pengaturan
                </a>
            </li>
            
            <hr class="bg-white-50 my-3">
            
            <li class="nav-item">
                <a href="{{ route('logout') }}" 
                   onclick="event.preventDefault(); document.getElementById('logout-form').submit();"
                   class="nav-link text-danger">
                    <i class="fas fa-sign-out-alt"></i>
                    Logout
                </a>
                <form id="logout-form" action="{{ route('logout') }}" method="POST" class="d-none">
                    @csrf
                </form>
            </li>
        </ul>
    </div>
</div>