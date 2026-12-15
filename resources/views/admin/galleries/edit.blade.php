@extends('admin.layouts.app')

@section('title', 'Edit Foto Galeri - HOBI')

@section('breadcrumb')
    <li class="breadcrumb-item"><a href="{{ route('galleries.index') }}">Galeri</a></li>
    <li class="breadcrumb-item active">Edit Foto</li>
@endsection

@section('content')
<div class="container-fluid">
    <div class="card card-hobi">
        <div class="card-header d-flex justify-content-between align-items-center">
            <h5 class="mb-0"><i class="fas fa-edit me-2"></i>Edit Foto Galeri</h5>
            <a href="{{ route('galleries.index') }}" class="btn btn-light btn-sm">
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

            <form action="{{ route('galleries.update', $gallery->id) }}" method="POST" enctype="multipart/form-data">
                @csrf
                @method('PUT')

                <div class="row">
                    <div class="col-md-8 mb-3">
                        <label for="title" class="form-label">Judul Foto <span class="text-danger">*</span></label>
                        <input type="text" class="form-control @error('title') is-invalid @enderror"
                               id="title" name="title" value="{{ old('title', $gallery->title) }}" required>
                    </div>

                    <div class="col-md-4 mb-3">
                        <label for="category" class="form-label">Kategori <span class="text-danger">*</span></label>
                        <select class="form-select @error('category') is-invalid @enderror" id="category" name="category" required>
                            <option value="official_event" {{ old('category', $gallery->category) === 'official_event' ? 'selected' : '' }}>Event Resmi HOBI</option>
                            <option value="partner_event" {{ old('category', $gallery->category) === 'partner_event' ? 'selected' : '' }}>Event Mitra</option>
                            <option value="education" {{ old('category', $gallery->category) === 'education' ? 'selected' : '' }}>Edukasi & Pelatihan</option>
                            <option value="other" {{ old('category', $gallery->category) === 'other' ? 'selected' : '' }}>Lainnya</option>
                        </select>
                    </div>
                </div>

                <div class="row">
                    <div class="col-md-5 mb-3">
                        <label for="location" class="form-label">Tempat / Lokasi</label>
                        <input type="text" class="form-control @error('location') is-invalid @enderror"
                               id="location" name="location" value="{{ old('location', $gallery->location) }}"
                               placeholder="Contoh: Jember, Jawa Timur">
                    </div>

                    <div class="col-md-3 mb-3">
                        <label for="event_date" class="form-label">Tanggal Galeri</label>
                        <input type="date" class="form-control @error('event_date') is-invalid @enderror"
                               id="event_date" name="event_date"
                               value="{{ old('event_date', $gallery->event_date?->format('Y-m-d')) }}">
                    </div>

                    <div class="col-md-4 mb-3">
                        <label for="author" class="form-label">Penulis</label>
                        <input type="text" class="form-control @error('author') is-invalid @enderror"
                               id="author" name="author" value="{{ old('author', $gallery->author ?: 'Tim Redaksi HOBI') }}">
                    </div>
                </div>

                <div class="mb-3">
                    <label for="description" class="form-label">Deskripsi</label>
                    @include('admin.galleries._editor', ['value' => old('description', $gallery->description)])
                </div>

                <div class="mb-3">
                    <label class="form-label">Foto Saat Ini</label>
                    @if($gallery->images->count() > 0)
                        <div class="row g-3 mb-2">
                            @foreach($gallery->images as $img)
                                <div class="col-6 col-md-3 col-lg-2">
                                    <div class="border rounded p-2 text-center bg-light">
                                        <img src="{{ $img->image_url }}" alt="{{ $gallery->title }}"
                                             class="img-fluid rounded mb-2" style="height: 100px; width: 100%; object-fit: cover;">
                                        <div class="form-check form-check-inline">
                                            <input class="form-check-input" type="checkbox" name="delete_images[]"
                                                   value="{{ $img->id }}" id="del_img_{{ $img->id }}">
                                            <label class="form-check-label small text-danger" for="del_img_{{ $img->id }}">
                                                Hapus
                                            </label>
                                        </div>
                                    </div>
                                </div>
                            @endforeach
                        </div>
                    @elseif($gallery->image_path)
                        <div class="mb-2">
                            <img src="{{ $gallery->image_url }}" alt="{{ $gallery->alt_text ?? $gallery->title }}"
                                 class="img-thumbnail" style="max-height: 150px;">
                        </div>
                    @else
                        <p class="text-muted small">Belum ada foto.</p>
                    @endif
                </div>

                <div class="row">
                    <div class="col-md-6 mb-3">
                        <label for="images" class="form-label">Tambah Foto Baru (Bisa pilih beberapa)</label>
                        <input type="file" class="form-control @error('images') is-invalid @enderror @error('images.*') is-invalid @enderror"
                               id="images" name="images[]" accept="image/jpeg,image/png,image/jpg,image/gif" multiple>
                        <small class="text-muted">Pilih satu atau lebih foto untuk ditambahkan ke galeri ini. Maksimal 5MB per foto.</small>
                        <div id="imagePreview" class="d-flex flex-wrap gap-2 mt-2"></div>
                    </div>

                    <div class="col-md-4 mb-3">
                        <label for="alt_text" class="form-label">Alt Text (SEO)</label>
                        <input type="text" class="form-control @error('alt_text') is-invalid @enderror"
                               id="alt_text" name="alt_text" value="{{ old('alt_text', $gallery->alt_text) }}">
                    </div>

                    <div class="col-md-2 mb-3">
                        <label for="order" class="form-label">Urutan</label>
                        <input type="number" class="form-control @error('order') is-invalid @enderror"
                               id="order" name="order" value="{{ old('order', $gallery->order) }}" min="0">
                    </div>
                </div>

                <div class="mb-4">
                    <div class="form-check form-switch">
                        <input class="form-check-input" type="checkbox" id="is_active" name="is_active" value="1"
                               {{ old('is_active', $gallery->is_active) ? 'checked' : '' }}>
                        <label class="form-check-label" for="is_active">Aktif / Tampilkan di Galeri</label>
                    </div>
                </div>

                <div class="d-flex justify-content-end gap-2">
                    <a href="{{ route('galleries.index') }}" class="btn btn-secondary">Batal</a>
                    <button type="submit" class="btn btn-primary">
                        <i class="fas fa-save me-1"></i> Perbarui Foto
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
    document.getElementById('images').addEventListener('change', function (e) {
        const preview = document.getElementById('imagePreview');
        preview.innerHTML = '';

        Array.from(e.target.files).forEach(function (file) {
            if (!file.type.startsWith('image/')) return;
            const reader = new FileReader();
            reader.onload = function (ev) {
                const img = document.createElement('img');
                img.src = ev.target.result;
                img.className = 'img-thumbnail';
                img.style.width = '80px';
                img.style.height = '80px';
                img.style.objectFit = 'cover';
                preview.appendChild(img);
            };
            reader.readAsDataURL(file);
        });
    });
</script>
@endpush
