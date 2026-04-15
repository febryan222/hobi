@extends('admin.layouts.app')

@section('title', 'Detail Halaman - HOBI')

@section('content')
<div class="container-fluid">
    @php
        $breadcrumb = [
            ['label' => 'Admin', 'url' => route('admin.dashboard')],
            ['label' => 'Halaman', 'url' => route('pages.index')],
            ['label' => $page->title]
        ];
    @endphp
    @include('admin.layouts.topnav')
    
    <!-- Page Header -->
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h1 class="h3 mb-0"><i class="fas fa-file-alt me-2"></i>Detail Halaman</h1>
        <div class="btn-group">
            <a href="{{ route('pages.edit', $page->id) }}" class="btn btn-hobi">
                <i class="fas fa-edit me-2"></i>Edit
            </a>
            <a href="{{ route('pages.index') }}" class="btn btn-hobi-outline">
                <i class="fas fa-arrow-left me-2"></i>Kembali
            </a>
        </div>
    </div>
    
    <!-- Page Details -->
    <div class="row">
        <!-- Left Column - Page Info -->
        <div class="col-lg-4 mb-4">
            <div class="card card-hobi">
                <div class="card-header">
                    <h5 class="mb-0"><i class="fas fa-info-circle me-2"></i>Informasi Halaman</h5>
                </div>
                <div class="card-body">
                    <table class="table table-borderless">
                        <tr>
                            <th width="120">Judul:</th>
                            <td>{{ $page->title }}</td>
                        </tr>
                        <tr>
                            <th>Slug:</th>
                            <td><code>/{{ $page->slug }}</code></td>
                        </tr>
                        <tr>
                            <th>Status:</th>
                            <td>
                                @if($page->is_published)
                                    <span class="badge bg-success">Published</span>
                                @else
                                    <span class="badge bg-secondary">Draft</span>
                                @endif
                            </td>
                        </tr>
                        <tr>
                            <th>Urutan:</th>
                            <td>{{ $page->order }}</td>
                        </tr>
                        <tr>
                            <th>Dibuat:</th>
                            <td>{{ $page->created_at->format('d M Y H:i') }}</td>
                        </tr>
                        <tr>
                            <th>Diupdate:</th>
                            <td>{{ $page->updated_at->format('d M Y H:i') }}</td>
                        </tr>
                    </table>
                    
                    <!-- Action Buttons -->
                    <div class="d-grid gap-2 mt-4">
                        <a href="{{ route('pages.edit', $page->id) }}" class="btn btn-hobi">
                            <i class="fas fa-edit me-2"></i>Edit Halaman
                        </a>
                        <form action="{{ route('pages.destroy', $page->id) }}" method="POST" onsubmit="return confirm('Hapus halaman ini?')">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="btn btn-outline-danger w-100">
                                <i class="fas fa-trash me-2"></i>Hapus Halaman
                            </button>
                        </form>
                    </div>
                </div>
            </div>
            
            <!-- SEO Info -->
            <div class="card card-hobi mt-4">
                <div class="card-header">
                    <h5 class="mb-0"><i class="fas fa-search me-2"></i>Informasi SEO</h5>
                </div>
                <div class="card-body">
                    <h6>Meta Title:</h6>
                    <p class="text-muted">{{ $page->meta_title ?: 'Belum diisi' }}</p>
                    
                    <h6>Meta Description:</h6>
                    <p class="text-muted">{{ $page->meta_description ?: 'Belum diisi' }}</p>
                </div>
            </div>
        </div>
        
        <!-- Right Column - Page Content -->
        <div class="col-lg-8 mb-4">
            <div class="card card-hobi">
                <div class="card-header">
                    <h5 class="mb-0"><i class="fas fa-align-left me-2"></i>Konten Halaman</h5>
                </div>
                <div class="card-body">
                    <div class="page-content">
                        {!! $page->content !!}
                    </div>
                </div>
            </div>
            
            <!-- Preview Link -->
            <div class="card card-hobi mt-4">
                <div class="card-header">
                    <h5 class="mb-0"><i class="fas fa-external-link-alt me-2"></i>Preview</h5>
                </div>
                <div class="card-body">
                    <p>Link halaman di website:</p>
                    <div class="input-group">
                        <input type="text" 
                               class="form-control" 
                               value="{{ url('/') }}/{{ $page->slug }}"
                               readonly>
                        <button class="btn btn-outline-primary" 
                                type="button"
                                onclick="copyToClipboard('{{ url('/') }}/{{ $page->slug }}')">
                            <i class="fas fa-copy me-2"></i>Salin
                        </button>
                    </div>
                    <div class="mt-2">
                        <a href="{{ url('/') }}/{{ $page->slug }}" 
                           target="_blank" 
                           class="btn btn-sm btn-hobi">
                            <i class="fas fa-eye me-2"></i>Lihat di Website
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

@push('scripts')
<script>
    function copyToClipboard(text) {
        navigator.clipboard.writeText(text).then(function() {
            alert('Link berhasil disalin!');
        }, function(err) {
            console.error('Gagal menyalin: ', err);
        });
    }
    
    // Style page content in admin view
    document.addEventListener('DOMContentLoaded', function() {
        const content = document.querySelector('.page-content');
        content.style.fontFamily = 'Arial, sans-serif';
        content.style.lineHeight = '1.6';
        content.style.color = '#333';
        
        // Style headings
        const headings = content.querySelectorAll('h1, h2, h3, h4, h5, h6');
        headings.forEach(heading => {
            heading.style.marginTop = '1.5em';
            heading.style.marginBottom = '0.5em';
            heading.style.color = '#1E40AF';
        });
        
        // Style paragraphs
        const paragraphs = content.querySelectorAll('p');
        paragraphs.forEach(p => {
            p.style.marginBottom = '1em';
        });
        
        // Style links
        const links = content.querySelectorAll('a');
        links.forEach(link => {
            link.style.color = '#1E40AF';
            link.style.textDecoration = 'none';
        });
    });
</script>
@endpush
@endsection