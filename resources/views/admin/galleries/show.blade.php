@extends('admin.layouts.app')

@section('title', 'Detail Galeri - HOBI')

@section('breadcrumb')
    <li class="breadcrumb-item"><a href="{{ route('galleries.index') }}">Galeri</a></li>
    <li class="breadcrumb-item active">Detail Foto</li>
@endsection

@section('content')
<div class="container-fluid">
    <div class="card card-hobi">
        <div class="card-header d-flex justify-content-between align-items-center">
            <h5 class="mb-0"><i class="fas fa-image me-2"></i>{{ $gallery->title }}</h5>
            <div>
                <a href="{{ route('galleries.edit', $gallery->id) }}" class="btn btn-warning btn-sm">
                    <i class="fas fa-edit me-1"></i> Edit
                </a>
                <a href="{{ route('galleries.index') }}" class="btn btn-light btn-sm">
                    <i class="fas fa-arrow-left me-1"></i> Kembali
                </a>
            </div>
        </div>
        <div class="card-body">
            <div class="row mb-4">
                <div class="col-12">
                    <table class="table table-borderless">
                        <tr>
                            <th style="width: 150px;">Slug</th>
                            <td><code>{{ $gallery->slug }}</code></td>
                        </tr>
                        <tr>
                            <th>Kategori</th>
                            <td>{{ $gallery->category }}</td>
                        </tr>
                        <tr>
                            <th>Tempat</th>
                            <td>{{ $gallery->location ?? '-' }}</td>
                        </tr>
                        <tr>
                            <th>Tanggal</th>
                            <td>{{ $gallery->event_date ? $gallery->event_date->format('d M Y') : $gallery->created_at->format('d M Y') }}</td>
                        </tr>
                        <tr>
                            <th>Penulis</th>
                            <td>{{ $gallery->author ?: 'Tim Redaksi HOBI' }}</td>
                        </tr>
                        <tr>
                            <th>Urutan</th>
                            <td>{{ $gallery->order }}</td>
                        </tr>
                        <tr>
                            <th>Status</th>
                            <td>
                                <span class="badge {{ $gallery->is_active ? 'bg-success' : 'bg-secondary' }}">
                                    {{ $gallery->is_active ? 'Aktif' : 'Nonaktif' }}
                                </span>
                            </td>
                        </tr>
                        <tr>
                            <th>Alt Text</th>
                            <td>{{ $gallery->alt_text ?? '-' }}</td>
                        </tr>
                    </table>

                    <hr>
                    <h6>Deskripsi</h6>
                    <div>{!! $gallery->description ? strip_tags($gallery->description, '<p><br><strong><b><em><i><u><s><h1><h2><h3><h4><ul><ol><li><blockquote><a><span><sub><sup><pre><code><img><iframe>') : '-' !!}</div>
                </div>
            </div>

            <hr>
            <h6 class="mb-3">Foto dalam Galeri ({{ $gallery->images->count() > 0 ? $gallery->images->count() : ($gallery->image_path ? 1 : 0) }})</h6>
            <div class="row g-3">
                @if($gallery->images->count() > 0)
                    @foreach($gallery->images as $img)
                        <div class="col-6 col-md-4 col-lg-3">
                            <a href="{{ $img->image_url }}" target="_blank">
                                <img src="{{ $img->image_url }}" alt="{{ $gallery->alt_text ?? $gallery->title }}"
                                     class="img-fluid rounded shadow-sm w-100" style="height: 180px; object-fit: cover;">
                            </a>
                        </div>
                    @endforeach
                @elseif($gallery->image_path)
                    <div class="col-6 col-md-4 col-lg-3">
                        <a href="{{ $gallery->image_url }}" target="_blank">
                            <img src="{{ $gallery->image_url }}" alt="{{ $gallery->alt_text ?? $gallery->title }}"
                                 class="img-fluid rounded shadow-sm w-100" style="height: 180px; object-fit: cover;">
                        </a>
                    </div>
                @endif
            </div>
        </div>
    </div>
</div>
@endsection
