@extends('admin.layouts.app')

@section('title', 'Kelola Event - HOBI')

@section('content')
<div class="container-fluid">
    <h1>Kelola Event</h1>
    
    @if(session('success'))
        <div class="alert alert-success">
            {{ session('success') }}
        </div>
    @endif
    
    <div class="card">
        <div class="card-header">
            <h5 class="mb-0">Daftar Event</h5>
        </div>
        <div class="card-body">
            <div class="mb-3">
                <a href="{{ route('events.create') }}" class="btn btn-primary">
                    <i class="fas fa-plus"></i> Tambah Event
                </a>
            </div>
            
            @if($events->count() > 0)
                <table class="table table-bordered">
                    <thead>
                        <tr>
                            <th>#</th>
                            <th>Judul</th>
                            <th>Tipe</th>
                            <th>Tanggal</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($events as $event)
                        <tr>
                            <td>{{ $loop->iteration }}</td>
                            <td>{{ $event->title }}</td>
                            <td>
                                @if($event->type == 'official')
                                    <span class="badge bg-primary">Resmi HOBI</span>
                                @else
                                    <span class="badge bg-info">Mitra</span>
                                @endif
                            </td>
                            <td>{{ $event->start_date ? $event->start_date->format('d M Y') : '-' }}</td>
                            <td>
                                <a href="{{ route('events.show', $event->id) }}" class="btn btn-sm btn-info text-white" title="Detail">
                                    <i class="fas fa-eye"></i>
                                </a>
                                <a href="{{ route('events.edit', $event->id) }}" class="btn btn-sm btn-warning" title="Edit">
                                    <i class="fas fa-edit"></i>
                                </a>
                                <form action="{{ route('events.destroy', $event->id) }}" method="POST" class="d-inline">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn btn-sm btn-danger" onclick="return confirm('Hapus event?')" title="Hapus">
                                        <i class="fas fa-trash"></i>
                                    </button>
                                </form>
                            </td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            @else
                <div class="text-center py-4">
                    <p class="text-muted">Belum ada event</p>
                    <a href="{{ route('events.create') }}" class="btn btn-primary">
                        <i class="fas fa-plus"></i> Tambah Event Pertama
                    </a>
                </div>
            @endif
        </div>
    </div>
</div>
@endsection