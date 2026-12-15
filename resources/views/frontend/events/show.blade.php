@extends('frontend.layouts.app')

@section('title', $event->title . ' - Event HOBI')
@section('description', $event->short_description ?? \Illuminate\Support\Str::limit(strip_tags($event->description), 150))

@section('content')
    <!-- Hero Section -->
    <section class="hero-section" style="background: linear-gradient(135deg, #1E40AF 0%, #3B82F6 100%); min-height: 32vh; padding: 110px 0 50px;">
        <div class="container">
            <div class="row justify-content-center">
                <div class="col-lg-10">
                    <div class="d-flex flex-wrap gap-2 mb-3">
                        <a href="{{ route('events') }}" class="btn btn-outline-light btn-sm">
                            <i class="fas fa-arrow-left me-1"></i> Kembali ke Event & Lomba
                        </a>
                        @if(auth()->check() && auth()->user()->role === 'admin')
                            <a href="{{ route('admin.dashboard') }}" class="btn btn-warning btn-sm text-dark fw-semibold">
                                <i class="fas fa-user-shield me-1"></i> Kembali ke Halaman Admin
                            </a>
                        @endif
                    </div>
                    <div class="mb-2">
                        @if($event->type === 'official')
                            <span class="badge bg-warning text-dark px-3 py-2">Event Resmi HOBI</span>
                        @else
                            <span class="badge bg-light text-primary px-3 py-2">Event Mitra HOBI</span>
                        @endif
                    </div>
                    <h1 class="text-white fw-bold mb-2">{{ $event->title }}</h1>
                    @if($event->short_description)
                        <p class="text-white-50 lead mb-0">{{ $event->short_description }}</p>
                    @endif
                </div>
            </div>
        </div>
    </section>

    <!-- Event Detail Content -->
    <section class="py-5" style="background: #f8f9fa;">
        <div class="container">
            <div class="row justify-content-center">
                <div class="col-lg-10">
                    <div class="card border-0 shadow-sm overflow-hidden">
                        <div class="row g-0">
                            <div class="col-md-5 bg-light d-flex align-items-center justify-content-center p-4">
                                @if($event->image && file_exists(public_path('storage/' . $event->image)))
                                    <img src="{{ asset('storage/' . $event->image) }}"
                                         alt="{{ $event->title }}"
                                         class="img-fluid rounded shadow-sm"
                                         style="max-height: 420px; object-fit: contain;">
                                @else
                                    <div class="text-center text-muted py-5">
                                        <i class="fas fa-calendar-alt fa-4x mb-3 text-primary opacity-50"></i>
                                        <p class="mb-0 small">Poster event belum tersedia</p>
                                    </div>
                                @endif
                            </div>

                            <div class="col-md-7">
                                <div class="card-body p-4 p-lg-5">
                                    <h4 class="fw-bold mb-4" style="color: #1E40AF;">Informasi Event</h4>

                                    <ul class="list-unstyled mb-4">
                                        <li class="mb-3 d-flex align-items-start">
                                            <i class="fas fa-calendar-alt text-primary me-3 mt-1"></i>
                                            <div>
                                                <div class="small text-muted">Tanggal Pelaksanaan</div>
                                                <strong>
                                                    {{ $event->start_date ? $event->start_date->format('d M Y') : 'Segera diumumkan' }}
                                                    @if($event->end_date && $event->end_date != $event->start_date)
                                                        – {{ $event->end_date->format('d M Y') }}
                                                    @endif
                                                </strong>
                                            </div>
                                        </li>

                                        <li class="mb-3 d-flex align-items-start">
                                            <i class="fas fa-map-marker-alt text-danger me-3 mt-1"></i>
                                            <div>
                                                <div class="small text-muted">Lokasi</div>
                                                <strong>{{ $event->location ?: 'Akan diumumkan' }}</strong>
                                            </div>
                                        </li>

                                        @if($event->organizer)
                                        <li class="mb-3 d-flex align-items-start">
                                            <i class="fas fa-users text-success me-3 mt-1"></i>
                                            <div>
                                                <div class="small text-muted">Penyelenggara</div>
                                                <strong>{{ $event->organizer }}</strong>
                                            </div>
                                        </li>
                                        @endif

                                        <li class="d-flex align-items-start">
                                            <i class="fas fa-eye text-secondary me-3 mt-1"></i>
                                            <div>
                                                <div class="small text-muted">Dilihat</div>
                                                <strong>{{ number_format($event->view_count) }} kali</strong>
                                            </div>
                                        </li>
                                    </ul>

                                    <hr>

                                    <h5 class="fw-bold mb-3" style="color: #1E40AF;">Deskripsi</h5>
                                    <div class="text-muted lh-lg">
                                        {!! nl2br(e($event->description)) !!}
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>
@endsection
