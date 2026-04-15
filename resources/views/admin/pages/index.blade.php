@extends('admin.layouts.app')

@section('title', 'Kelola Halaman - HOBI')

@section('breadcrumb')
    <li class="breadcrumb-item active">Halaman</li>
@endsection

@section('content')
<div class="container-fluid">
    <!-- Page Header -->
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h1 class="h3 mb-0"><i class="fas fa-file-alt me-2"></i>Kelola Halaman</h1>
        <a href="{{ route('pages.create') }}" class="btn btn-hobi">
            <i class="fas fa-plus me-2"></i>Tambah Halaman
        </a>
    </div>
    
    <!-- Pages Table -->
    <div class="card card-hobi">
        <div class="card-body">
            @if($pages->count() > 0)
                <div class="table-responsive">
                    <table class="table table-hover">
                        <thead>
                            <tr>
                                <th width="50">#</th>
                                <th>Judul Halaman</th>
                                <th>Slug</th>
                                <th>Status</th>
                                <th>Urutan</th>
                                <th>Dibuat</th>
                                <th width="150">Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($pages as $page)
                            <tr>
                                <td>{{ $loop->iteration }}</td>
                                <td>
                                    <strong>{{ $page->title }}</strong>
                                    @if($page->meta_title)
                                        <br><small class="text-muted">{{ Str::limit($page->meta_title, 50) }}</small>
                                    @endif
                                </td>
                                <td>
                                    <code>/{{ $page->slug }}</code>
                                </td>
                                <td>
                                    @if($page->is_published)
                                        <span class="badge bg-success">Published</span>
                                    @else
                                        <span class="badge bg-secondary">Draft</span>
                                    @endif
                                </td>
                                <td>{{ $page->order }}</td>
                                <td>{{ $page->created_at->format('d M Y') }}</td>
                                <td>
                                    <div class="btn-group" role="group">
                                        <a href="{{ route('pages.edit', $page->id) }}" 
                                           class="btn btn-sm btn-outline-primary" 
                                           title="Edit">
                                            <i class="fas fa-edit"></i>
                                        </a>
                                        <form action="{{ route('pages.destroy', $page->id) }}" 
                                              method="POST" 
                                              class="d-inline"
                                              onsubmit="return confirm('Hapus halaman ini?')">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" 
                                                    class="btn btn-sm btn-outline-danger" 
                                                    title="Hapus">
                                                <i class="fas fa-trash"></i>
                                            </button>
                                        </form>
                                    </div>
                                </td>
                            </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            @else
                <div class="text-center py-5">
                    <i class="fas fa-file-alt fa-4x text-muted mb-3"></i>
                    <h5 class="text-muted">Belum ada halaman</h5>
                    <p class="text-muted mb-4">Mulai dengan membuat halaman pertama Anda</p>
                    <a href="{{ route('pages.create') }}" class="btn btn-hobi">
                        <i class="fas fa-plus me-2"></i>Tambah Halaman Pertama
                    </a>
                </div>
            @endif
        </div>
    </div>
</div>
@endsection