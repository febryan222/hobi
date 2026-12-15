<section class="py-5" style="background:#f8f9fa;">
    <div class="container">

        <!-- JUDUL EVENT MENDATANG -->
        <div class="text-center mb-4">
            <h2 class="fw-bold" style="color:#1E40AF;">
                Event Mendatang
            </h2>
            <p class="text-muted">
                Informasi kegiatan dan event terbaru HOBI
            </p>
        </div>

        <div class="row justify-content-center g-4">
            @forelse($events as $event)
                <div class="col-lg-10">
                    <div class="card border-0 shadow-sm overflow-hidden">
                        <div class="row g-0">
                            <!-- GAMBAR SEBELAH KIRI -->
                            <div class="col-md-4">
                                <div class="h-100 d-flex align-items-center justify-content-center p-3"
                                     style="background:#e8efff; min-height:350px;">
                                    @if($event->image && file_exists(public_path('storage/' . $event->image)))
                                        <img src="{{ asset('storage/' . $event->image) }}"
                                             alt="{{ $event->title }}"
                                             class="img-fluid"
                                             style="width:100%; height:350px; object-fit:contain;">
                                    @else
                                        <div class="text-center text-muted">
                                            <i class="fas fa-calendar-alt fa-4x text-primary opacity-50 mb-2"></i>
                                            <div class="small">Poster belum tersedia</div>
                                        </div>
                                    @endif
                                </div>
                            </div>

                            <!-- INFORMASI SEBELAH KANAN -->
                            <div class="col-md-8">
                                <div class="p-4 p-lg-5">
                                    <span class="badge {{ $event->type === 'official' ? 'bg-success' : 'bg-primary' }} mb-3">
                                        {{ $event->type === 'official' ? 'Event Resmi HOBI' : 'Event Mitra HOBI' }}
                                    </span>

                                    <h3 class="fw-bold mb-3" style="color:#1E40AF;">
                                        {{ $event->title }}
                                    </h3>

                                    @if($event->short_description)
                                        <p class="text-secondary mb-3">{{ $event->short_description }}</p>
                                    @endif

                                    @if($event->start_date)
                                        <p class="mb-2">
                                            <i class="fas fa-calendar-alt text-primary me-2"></i>
                                            {{ $event->start_date->format('d M Y') }}
                                            @if($event->end_date && $event->end_date != $event->start_date)
                                                – {{ $event->end_date->format('d M Y') }}
                                            @endif
                                        </p>
                                    @endif

                                    @if($event->location)
                                        <p class="mb-2">
                                            <i class="fas fa-map-marker-alt text-primary me-2"></i>
                                            {{ $event->location }}
                                        </p>
                                    @endif

                                    @if($event->organizer)
                                        <p class="mb-3">
                                            <i class="fas fa-users text-primary me-2"></i>
                                            {{ $event->organizer }}
                                        </p>
                                    @endif

                                    <p class="text-muted mb-4" style="line-height:1.7;">
                                        {{ Str::limit(strip_tags($event->description), 200) }}
                                    </p>

                                    <div class="d-flex flex-wrap gap-2">
                                        <button type="button"
                                                class="btn btn-primary px-4 py-2"
                                                data-bs-toggle="modal"
                                                data-bs-target="#modalEvent{{ $event->id }}">
                                            <i class="fas fa-info-circle me-2"></i>
                                            Lihat Detail Event
                                        </button>
                                        <a href="{{ route('frontend.events.show', $event->id) }}"
                                           class="btn btn-outline-primary px-3 py-2">
                                            <i class="fas fa-external-link-alt me-1"></i>
                                            Buka Halaman
                                        </a>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- MODAL DETAIL EVENT -->
                <div class="modal fade" id="modalEvent{{ $event->id }}" tabindex="-1" aria-hidden="true">
                    <div class="modal-dialog modal-lg modal-dialog-centered modal-dialog-scrollable">
                        <div class="modal-content border-0 shadow">
                            <div class="modal-header text-white" style="background:#1E40AF;">
                                <h5 class="modal-title fw-bold">{{ $event->title }}</h5>
                                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
                            </div>
                            <div class="modal-body p-4">
                                @if($event->image && file_exists(public_path('storage/' . $event->image)))
                                    <div class="mb-3">
                                        <img src="{{ asset('storage/' . $event->image) }}"
                                             alt="{{ $event->title }}"
                                             class="img-fluid rounded shadow-sm"
                                             style="max-height: 280px;">
                                    </div>
                                @endif

                                @if($event->short_description)
                                    <h6 class="fw-bold" style="color:#1E40AF;">{{ $event->short_description }}</h6>
                                    <hr>
                                @endif

                                <div class="text-muted lh-lg mb-3">
                                    {!! nl2br(e($event->description)) !!}
                                </div>

                                <div class="bg-light rounded p-3 small">
                                    @if($event->start_date)
                                        <div><strong>Tanggal:</strong> {{ $event->start_date->format('d M Y') }}@if($event->end_date && $event->end_date != $event->start_date) – {{ $event->end_date->format('d M Y') }}@endif</div>
                                    @endif
                                    @if($event->location)
                                        <div><strong>Lokasi:</strong> {{ $event->location }}</div>
                                    @endif
                                    @if($event->organizer)
                                        <div><strong>Penyelenggara:</strong> {{ $event->organizer }}</div>
                                    @endif
                                </div>
                            </div>
                            <div class="modal-footer">
                                <a href="{{ route('frontend.events.show', $event->id) }}" class="btn btn-outline-primary">
                                    Buka Halaman Penuh
                                </a>
                                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Tutup</button>
                            </div>
                        </div>
                    </div>
                </div>
            @empty
                <div class="col-lg-10">
                    <div class="card border-0 shadow-sm">
                        <div class="card-body p-5 text-center text-muted">
                            Belum ada event aktif saat ini.
                        </div>
                    </div>
                </div>
            @endforelse
        </div>

        @if($events->hasPages())
            <div class="mt-4 d-flex justify-content-center">
                {{ $events->links('vendor.pagination.bootstrap-5') }}
            </div>
        @endif
    </div>
</section>
