@extends('admin.layouts.app')

@section('title', 'Profil Admin - HOBI')

@section('breadcrumb')
    <li class="breadcrumb-item active">Profil</li>
@endsection

@section('content')
<div class="container-fluid">
    <div class="row">
        <div class="col-lg-4 mb-4">
            <div class="card card-hobi h-100">
                <div class="card-header">
                    <h5 class="mb-0"><i class="fas fa-id-badge me-2"></i>Info Akun</h5>
                </div>
                <div class="card-body text-center py-4">
                    <div class="bg-primary bg-opacity-10 text-primary rounded-circle d-inline-flex align-items-center justify-content-center mb-3" style="width: 88px; height: 88px;">
                        <i class="fas fa-user-shield fa-3x"></i>
                    </div>
                    <h5 class="fw-bold mb-1">{{ $user->name }}</h5>
                    <p class="text-muted mb-2">{{ $user->email }}</p>
                    <span class="badge bg-primary text-uppercase">{{ $user->role }}</span>
                    <hr class="my-4">
                    <div class="text-start small text-muted">
                        <div class="d-flex justify-content-between mb-2">
                            <span>Status Akun</span>
                            <span class="text-success fw-semibold">Aktif</span>
                        </div>
                        <div class="d-flex justify-content-between">
                            <span>Terdaftar Sejak</span>
                            <span>{{ $user->created_at?->format('d M Y') ?? '-' }}</span>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-lg-8 mb-4">
            <div class="card card-hobi h-100">
                <div class="card-header d-flex justify-content-between align-items-center">
                    <h5 class="mb-0"><i class="fas fa-user-edit me-2"></i>Edit Profil Admin</h5>
                    <a href="{{ route('admin.settings') }}" class="btn btn-light btn-sm">
                        <i class="fas fa-key me-1"></i> Reset Password
                    </a>
                </div>
                <div class="card-body">
                    @if($errors->any())
                        <div class="alert alert-danger">
                            <ul class="mb-0">
                                @foreach($errors->all() as $error)
                                    <li>{{ $error }}</li>
                                @endforeach
                            </ul>
                        </div>
                    @endif

                    <form action="{{ route('admin.profile.update') }}" method="POST">
                        @csrf
                        @method('PUT')

                        <div class="mb-3">
                            <label for="name" class="form-label">Nama Admin <span class="text-danger">*</span></label>
                            <input type="text" class="form-control @error('name') is-invalid @enderror"
                                   id="name" name="name" value="{{ old('name', $user->name) }}" required>
                        </div>

                        <div class="mb-4">
                            <label for="email" class="form-label">Email <span class="text-danger">*</span></label>
                            <input type="email" class="form-control @error('email') is-invalid @enderror"
                                   id="email" name="email" value="{{ old('email', $user->email) }}" required>
                        </div>

                        <div class="d-flex justify-content-end gap-2">
                            <a href="{{ route('admin.dashboard') }}" class="btn btn-secondary">Kembali</a>
                            <button type="submit" class="btn btn-primary">
                                <i class="fas fa-save me-1"></i> Simpan Profil
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
