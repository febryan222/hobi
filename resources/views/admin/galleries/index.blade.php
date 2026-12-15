@extends('admin.layouts.app')

@section('title', 'Kelola Galeri - HOBI')

@section('breadcrumb')
    <li class="breadcrumb-item active">Galeri</li>
@endsection

@section('content')
<div class="container-fluid">
    <div class="card card-hobi">
        <div class="card-header d-flex justify-content-between align-items-center">
            <h5 class="mb-0"><i class="fas fa-images me-2"></i>Daftar Galeri</h5>
            <a href="{{ route('galleries.create') }}" class="btn btn-light btn-sm">
                <i class="fas fa-plus me-1"></i> Upload Foto
            </a>
        </div>
        <div class="card-body">
            @if($galleries->count() > 0)
                <div class="table-responsive">
                    <table class="table table-bordered align-middle">
                        <thead>
                            <tr>
                                <th style="width: 50px;">#</th>
                                <th style="width: 100px;">Foto</th>
                                <th>Judul</th>
                                <th>Kategori</th>
                                <th style="width: 80px;">Urutan</th>
                                <th style="width: 100px;">Status</th>
                                <th style="width: 150px;">Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($galleries as $gallery)
                            <tr>
                                <td>{{ $loop->iteration }}</td>
                                <td>
                                    <img src="{{ $gallery->image_url }}" alt="{{ $gallery->alt_text ?? $gallery->title }}"
                                         class="img-thumbnail" style="width: 80px; height: 60px; object-fit: cover;">
                                </td>
                                <td>
                                    <strong>{{ $gallery->title }}</strong>
                                    <span class="badge bg-light text-dark border ms-1">
                                        {{ max($gallery->images_count, $gallery->image_path ? 1 : 0) }} foto
                                    </span>
                                    @if($gallery->location || $gallery->event_date)
                                        <div class="small text-muted">
                                            @if($gallery->location)
                                                <i class="fas fa-map-marker-alt me-1"></i>{{ $gallery->location }}
                                            @endif
                                            @if($gallery->location && $gallery->event_date) · @endif
                                            @if($gallery->event_date)
                                                <i class="far fa-calendar me-1"></i>{{ $gallery->event_date->format('d M Y') }}
                                            @endif
                                        </div>
                                    @endif
                                    @if($gallery->description)
                                        <div class="small text-muted text-truncate" style="max-width: 280px;">
                                            {{ strip_tags($gallery->description) }}
                                        </div>
                                    @endif
                                </td>
                                <td>
                                    @php
                                        $categoryLabels = [
                                            'official_event' => ['label' => 'Event Resmi HOBI', 'class' => 'bg-primary'],
                                            'partner_event' => ['label' => 'Event Mitra', 'class' => 'bg-info'],
                                            'education' => ['label' => 'Edukasi & Pelatihan', 'class' => 'bg-warning text-dark'],
                                            'other' => ['label' => 'Lainnya', 'class' => 'bg-secondary'],
                                        ];
                                        $cat = $categoryLabels[$gallery->category] ?? ['label' => $gallery->category, 'class' => 'bg-secondary'];
                                    @endphp
                                    <span class="badge {{ $cat['class'] }}">{{ $cat['label'] }}</span>
                                </td>
                                <td>{{ $gallery->order }}</td>
                                <td>
                                    <span class="badge {{ $gallery->is_active ? 'bg-success' : 'bg-secondary' }}">
                                        {{ $gallery->is_active ? 'Aktif' : 'Nonaktif' }}
                                    </span>
                                </td>
                                <td>
                                    <a href="{{ route('galleries.show', $gallery->id) }}" class="btn btn-sm btn-info text-white" title="Detail">
                                        <i class="fas fa-eye"></i>
                                    </a>
                                    <a href="{{ route('galleries.edit', $gallery->id) }}" class="btn btn-sm btn-warning" title="Edit">
                                        <i class="fas fa-edit"></i>
                                    </a>
                                    <form action="{{ route('galleries.destroy', $gallery->id) }}" method="POST" class="d-inline">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="btn btn-sm btn-danger" onclick="return confirm('Hapus foto ini?')" title="Hapus">
                                            <i class="fas fa-trash"></i>
                                        </button>
                                    </form>
                                </td>
                            </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            @else
                <div class="text-center py-4">
                    <p class="text-muted">Belum ada foto di galeri.</p>
                    <a href="{{ route('galleries.create') }}" class="btn btn-primary">
                        <i class="fas fa-plus me-1"></i> Upload Foto Pertama
                    </a>
                </div>
            @endif
        </div>
    </div>
</div>
@endsection
