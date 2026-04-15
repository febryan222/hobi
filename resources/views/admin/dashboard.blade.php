@extends('admin.layouts.app')

@section('title', 'Dashboard Admin - HOBI')

@section('breadcrumb')
    <li class="breadcrumb-item active">Dashboard</li>
@endsection

@section('content')
<div class="container-fluid">
    <!-- Stats Cards -->
    <div class="row">
        <div class="col-xl-3 col-md-6 mb-4">
            <div class="stat-card pages">
                <div class="d-flex justify-content-between align-items-center">
                    <div>
                        <h5 class="mb-0">Halaman</h5>
                        <h2 class="mb-0">{{ $stats['pages'] }}</h2>
                        <small>Total Halaman</small>
                    </div>
                    <div class="icon">
                        <i class="fas fa-file-alt fa-3x opacity-50"></i>
                    </div>
                </div>
                <div class="mt-3">
                    <a href="{{ route('pages.index') }}" class="text-white">
                        Lihat semua <i class="fas fa-arrow-right ms-1"></i>
                    </a>
                </div>
            </div>
        </div>
        
        <div class="col-xl-3 col-md-6 mb-4">
            <div class="stat-card events">
                <div class="d-flex justify-content-between align-items-center">
                    <div>
                        <h5 class="mb-0">Event</h5>
                        <h2 class="mb-0">{{ $stats['events'] }}</h2>
                        <small>Total Event</small>
                    </div>
                    <div class="icon">
                        <i class="fas fa-calendar-alt fa-3x opacity-50"></i>
                    </div>
                </div>
                <div class="mt-3">
                    <a href="{{ route('events.index') }}" class="text-white">
                        Lihat semua <i class="fas fa-arrow-right ms-1"></i>
                    </a>
                </div>
            </div>
        </div>
        
        <div class="col-xl-3 col-md-6 mb-4">
            <div class="stat-card gallery">
                <div class="d-flex justify-content-between align-items-center">
                    <div>
                        <h5 class="mb-0">Galeri</h5>
                        <h2 class="mb-0">{{ $stats['galleries'] }}</h2>
                        <small>Total Foto</small>
                    </div>
                    <div class="icon">
                        <i class="fas fa-images fa-3x opacity-50"></i>
                    </div>
                </div>
                <div class="mt-3">
                    <a href="{{ route('galleries.index') }}" class="text-white">
                        Lihat semua <i class="fas fa-arrow-right ms-1"></i>
                    </a>
                </div>
            </div>
        </div>
        
        <div class="col-xl-3 col-md-6 mb-4">
            <div class="stat-card partners">
                <div class="d-flex justify-content-between align-items-center">
                    <div>
                        <h5 class="mb-0">Kemitraan</h5>
                        <h2 class="mb-0">{{ $stats['partnerships'] }}</h2>
                        <small>Total Mitra</small>
                    </div>
                    <div class="icon">
                        <i class="fas fa-handshake fa-3x opacity-50"></i>
                    </div>
                </div>
                <div class="mt-3">
                    <a href="{{ route('partnerships.index') }}" class="text-white">
                        Lihat semua <i class="fas fa-arrow-right ms-1"></i>
                    </a>
                </div>
            </div>
        </div>
    </div>
    
    <!-- Recent Events & Quick Actions -->
    <div class="row">
        <!-- Recent Events -->
        <div class="col-lg-8 mb-4">
            <div class="card card-hobi">
                <div class="card-header d-flex justify-content-between align-items-center">
                    <h5 class="mb-0"><i class="fas fa-calendar-check me-2"></i>Event Terbaru</h5>
                    <a href="{{ route('events.index') }}" class="btn btn-sm btn-hobi">
                        Lihat Semua
                    </a>
                </div>
                <div class="card-body">
                    @if($recent_events->count() > 0)
                        <div class="table-responsive">
                            <table class="table table-hover">
                                <thead>
                                    <tr>
                                        <th>Nama Event</th>
                                        <th>Tipe</th>
                                        <th>Tanggal</th>
                                        <th>Status</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach($recent_events as $event)
                                    <tr>
                                        <td>
                                            <a href="{{ route('events.edit', $event->id) }}">
                                                {{ Str::limit($event->title, 30) }}
                                            </a>
                                        </td>
                                        <td>
                                            @if($event->type == 'official')
                                                <span class="badge bg-primary">Resmi HOBI</span>
                                            @else
                                                <span class="badge bg-info">Mitra</span>
                                            @endif
                                        </td>
                                        <td>{{ $event->start_date ? $event->start_date->format('d M Y') : '-' }}</td>
                                        <td>
                                            @if($event->is_featured)
                                                <span class="badge bg-warning">Featured</span>
                                            @endif
                                            @if($event->is_active)
                                                <span class="badge bg-success">Aktif</span>
                                            @else
                                                <span class="badge bg-secondary">Nonaktif</span>
                                            @endif
                                        </td>
                                    </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>
                    @else
                        <div class="text-center py-4">
                            <i class="fas fa-calendar-times fa-3x text-muted mb-3"></i>
                            <p class="text-muted">Belum ada event</p>
                            <a href="{{ route('events.create') }}" class="btn btn-hobi">
                                <i class="fas fa-plus me-2"></i>Tambah Event
                            </a>
                        </div>
                    @endif
                </div>
            </div>
        </div>
        
        <!-- Quick Actions -->
        <div class="col-lg-4 mb-4">
            <div class="card card-hobi">
                <div class="card-header">
                    <h5 class="mb-0"><i class="fas fa-bolt me-2"></i>Aksi Cepat</h5>
                </div>
                <div class="card-body">
                    <div class="d-grid gap-2">
                        <a href="{{ route('pages.create') }}" class="btn btn-hobi mb-2">
                            <i class="fas fa-file-alt me-2"></i>Tambah Halaman
                        </a>
                        <a href="{{ route('events.create') }}" class="btn btn-hobi mb-2">
                            <i class="fas fa-calendar-plus me-2"></i>Tambah Event
                        </a>
                        <a href="{{ route('galleries.create') }}" class="btn btn-hobi mb-2">
                            <i class="fas fa-image me-2"></i>Upload Foto
                        </a>
                        <a href="{{ route('partnerships.create') }}" class="btn btn-hobi">
                            <i class="fas fa-handshake me-2"></i>Tambah Mitra
                        </a>
                    </div>
                    
                    <hr class="my-4">
                    
                    <div class="text-center">
                        <small class="text-muted">
                            <i class="fas fa-info-circle me-1"></i>
                            HOBI Admin Panel v1.0
                        </small>
                    </div>
                </div>
            </div>
        </div>
    </div>
    
    <!-- Welcome Message -->
    <div class="row">
        <div class="col-12">
            <div class="card card-hobi">
                <div class="card-header">
                    <h5 class="mb-0"><i class="fas fa-info-circle me-2"></i>Selamat Datang di Admin HOBI</h5>
                </div>
                <div class="card-body">
                    <div class="row align-items-center">
                        <div class="col-md-8">
                            <h5>Himpunan Orkes Barisan Indonesia</h5>
                            <p class="mb-0">
                                Anda login sebagai <strong>{{ auth()->user()->name }}</strong>. 
                                Gunakan panel admin ini untuk mengelola konten website HOBI.
                            </p>
                        </div>
                        <div class="col-md-4 text-end">
                            <div class="bg-primary text-white p-3 rounded">
                                <small>Login Terakhir</small>
                                <div class="h5 mb-0">{{ now()->format('d M Y H:i') }}</div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection