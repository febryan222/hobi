@extends('admin.layouts.app')

@section('title', 'Detail Event - HOBI')

@section('breadcrumb')
    <li class="breadcrumb-item"><a href="{{ route('events.index') }}">Event</a></li>
    <li class="breadcrumb-item active">Detail Event</li>
@endsection

@section('content')
<div class="container-fluid">
    <div class="card card-hobi">
        <div class="card-header d-flex justify-content-between align-items-center">
            <h5 class="mb-0"><i class="fas fa-calendar-alt me-2"></i>{{ $event->title }}</h5>
            <div>
                <a href="{{ route('events.edit', $event->id) }}" class="btn btn-warning btn-sm">
                    <i class="fas fa-edit me-1"></i> Edit
                </a>
                <a href="{{ route('events.index') }}" class="btn btn-light btn-sm">
                    <i class="fas fa-arrow-left me-1"></i> Kembali
                </a>
            </div>
        </div>
        <div class="card-body">
            <div class="row">
                @if($event->image)
                    <div class="col-md-4 mb-3">
                        <img src="{{ asset('storage/' . $event->image) }}" alt="{{ $event->title }}"
                             class="img-fluid rounded shadow-sm">
                    </div>
                @endif
                <div class="{{ $event->image ? 'col-md-8' : 'col-12' }}">
                    <table class="table table-borderless">
                        <tr>
                            <th style="width: 180px;">Tipe</th>
                            <td>
                                @if($event->type === 'official')
                                    <span class="badge bg-primary">Resmi HOBI</span>
                                @else
                                    <span class="badge bg-info">Mitra</span>
                                @endif
                            </td>
                        </tr>
                        <tr>
                            <th>Status</th>
                            <td>
                                <span class="badge {{ $event->is_active ? 'bg-success' : 'bg-secondary' }}">
                                    {{ $event->is_active ? 'Aktif' : 'Nonaktif' }}
                                </span>
                                @if($event->is_featured)
                                    <span class="badge bg-warning text-dark ms-1">Unggulan</span>
                                @endif
                            </td>
                        </tr>
                        <tr>
                            <th>Tanggal</th>
                            <td>
                                {{ $event->start_date ? $event->start_date->format('d M Y') : '-' }}
                                @if($event->end_date)
                                    s/d {{ $event->end_date->format('d M Y') }}
                                @endif
                            </td>
                        </tr>
                        <tr>
                            <th>Lokasi</th>
                            <td>{{ $event->location ?? '-' }}</td>
                        </tr>
                        <tr>
                            <th>Penyelenggara</th>
                            <td>{{ $event->organizer ?? '-' }}</td>
                        </tr>
                    </table>

                    @if($event->short_description)
                        <p class="text-muted"><strong>Ringkasan:</strong> {{ $event->short_description }}</p>
                    @endif

                    <hr>
                    <h6>Deskripsi</h6>
                    <div>{!! nl2br(e($event->description)) !!}</div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
