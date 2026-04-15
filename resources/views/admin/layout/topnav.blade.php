<nav class="top-nav">
    <div class="d-flex justify-content-between align-items-center">
        <!-- Left: Menu Toggle & Breadcrumb -->
        <div class="d-flex align-items-center">
            <button class="btn btn-outline-primary me-3 d-md-none" onclick="toggleSidebar()">
                <i class="fas fa-bars"></i>
            </button>
            
            <nav style="--bs-breadcrumb-divider: '>';" aria-label="breadcrumb">
                <ol class="breadcrumb mb-0">
                    <li class="breadcrumb-item"><a href="{{ route('admin.dashboard') }}">Admin</a></li>
                    @if(isset($breadcrumb))
                        @foreach($breadcrumb as $item)
                            <li class="breadcrumb-item {{ $loop->last ? 'active' : '' }}">
                                @if($loop->last || !isset($item['url']))
                                    {{ $item['label'] }}
                                @else
                                    <a href="{{ $item['url'] }}">{{ $item['label'] }}</a>
                                @endif
                            </li>
                        @endforeach
                    @else
                        <li class="breadcrumb-item active">@yield('title', 'Dashboard')</li>
                    @endif
                </ol>
            </nav>
        </div>
        
        <!-- Right: User Info -->
        <div class="dropdown">
            <button class="btn btn-outline-primary dropdown-toggle d-flex align-items-center" 
                    type="button" data-bs-toggle="dropdown">
                <i class="fas fa-user-circle me-2"></i>
                <span>{{ Auth::user()->name }}</span>
            </button>
            <ul class="dropdown-menu dropdown-menu-end">
                <li>
                    <a class="dropdown-item" href="#">
                        <i class="fas fa-user me-2"></i>Profil
                    </a>
                </li>
                <li>
                    <a class="dropdown-item" href="#">
                        <i class="fas fa-cog me-2"></i>Pengaturan
                    </a>
                </li>
                <li><hr class="dropdown-divider"></li>
                <li>
                    <a class="dropdown-item text-danger" 
                       href="{{ route('logout') }}"
                       onclick="event.preventDefault(); document.getElementById('logout-form').submit();">
                        <i class="fas fa-sign-out-alt me-2"></i>Logout
                    </a>
                </li>
            </ul>
        </div>
    </div>
</nav>