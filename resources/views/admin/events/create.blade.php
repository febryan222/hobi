@extends('admin.layouts.app')

@section('title', 'Tambah Event - HOBI')

@section('breadcrumb')
    <li class="breadcrumb-item"><a href="{{ route('events.index') }}">Event</a></li>
    <li class="breadcrumb-item active">Tambah Event</li>
@endsection

@section('content')
<div class="container-fluid">
    <div class="card card-hobi">
        <div class="card-header d-flex justify-content-between align-items-center">
            <h5 class="mb-0"><i class="fas fa-calendar-plus me-2"></i>Tambah Event Baru</h5>
            <a href="{{ route('events.index') }}" class="btn btn-light btn-sm">
                <i class="fas fa-arrow-left me-1"></i> Kembali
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

            <form action="{{ route('events.store') }}" method="POST" enctype="multipart/form-data">
                @csrf

                <div class="row">
                    <div class="col-md-8 mb-3">
                        <label for="title" class="form-label">Judul Event <span class="text-danger">*</span></label>
                        <input type="text" class="form-control @error('title') is-invalid @enderror"
                               id="title" name="title" value="{{ old('title') }}" required>
                    </div>

                    <div class="col-md-4 mb-3">
                        <label for="type" class="form-label">Tipe Event <span class="text-danger">*</span></label>
                        <select class="form-select @error('type') is-invalid @enderror" id="type" name="type" required>
                            <option value="official" {{ old('type') === 'official' ? 'selected' : '' }}>Resmi HOBI</option>
                            <option value="partner" {{ old('type') === 'partner' ? 'selected' : '' }}>Mitra</option>
                        </select>
                    </div>
                </div>

                <div class="mb-3">
                    <label for="short_description" class="form-label">Ringkasan Singkat</label>
                    <input type="text" class="form-control @error('short_description') is-invalid @enderror"
                           id="short_description" name="short_description" value="{{ old('short_description') }}" maxlength="500">
                </div>

                <div class="mb-3">
                    <label for="description" class="form-label">Deskripsi Lengkap <span class="text-danger">*</span></label>
                    <textarea class="form-control @error('description') is-invalid @enderror"
                              id="description" name="description" rows="5" required>{{ old('description') }}</textarea>
                </div>

                <div class="row">
                    <div class="col-md-3 mb-3">
                        <label for="start_date" class="form-label">Tanggal Mulai</label>
                        <input type="date" class="form-control @error('start_date') is-invalid @enderror"
                               id="start_date" name="start_date" value="{{ old('start_date') }}">
                    </div>

                    <div class="col-md-3 mb-3">
                        <label for="end_date" class="form-label">Tanggal Selesai</label>
                        <input type="date" class="form-control @error('end_date') is-invalid @enderror"
                               id="end_date" name="end_date" value="{{ old('end_date') }}">
                    </div>

                    <div class="col-md-3 mb-3">
                        <label for="location" class="form-label">Lokasi</label>
                        <input type="text" class="form-control @error('location') is-invalid @enderror"
                               id="location" name="location" value="{{ old('location') }}">
                    </div>

                    <div class="col-md-3 mb-3">
                        <label for="organizer" class="form-label">Penyelenggara</label>
                        <input type="text" class="form-control @error('organizer') is-invalid @enderror"
                               id="organizer" name="organizer" value="{{ old('organizer') }}">
                    </div>
                </div>

                <div class="mb-3">
                    <label for="image" class="form-label">Poster / Gambar Event</label>
                    <input type="file" class="form-control @error('image') is-invalid @enderror"
                           id="image" name="image" accept="image/jpeg,image/png,image/jpg,image/gif">
                    <small class="text-muted">Format: JPG, PNG, GIF. Maksimal 2MB.</small>
                </div>

                <div class="row mb-4">
                    <div class="col-md-6">
                        <div class="form-check form-switch">
                            <input class="form-check-input" type="checkbox" id="is_featured" name="is_featured" value="1"
                                   {{ old('is_featured') ? 'checked' : '' }}>
                            <label class="form-check-label" for="is_featured">Tampilkan sebagai Event Unggulan</label>
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="form-check form-switch">
                            <input class="form-check-input" type="checkbox" id="is_active" name="is_active" value="1"
                                   {{ old('is_active', true) ? 'checked' : '' }}>
                            <label class="form-check-label" for="is_active">Aktif / Dipublikasikan</label>
                        </div>
                    </div>
                </div>

                <div class="d-flex justify-content-end gap-2">
                    <a href="{{ route('events.index') }}" class="btn btn-secondary">Batal</a>
                    <button type="submit" class="btn btn-primary">
                        <i class="fas fa-save me-1"></i> Simpan Event
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection
