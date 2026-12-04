@extends('admin.template')

@section('title', 'Detail - ' . $project->title)

@push('styles')
<style>
    .detail-wrapper-box {
        background-color: #171717 !important;
        border: 1px solid #2d2d2d !important;
        border-radius: 14px;
    }

    .detail-card-dark {
        background-color: #121212 !important;
        border: 1px solid #2b2b2b !important;
        border-radius: 10px;
    }

    .detail-tariff-box {
        background-color: #121212 !important;
        border-left: 4px solid #ff6600 !important;
        border-top: 1px solid #2b2b2b !important;
        border-right: 1px solid #2b2b2b !important;
        border-bottom: 1px solid #2b2b2b !important;
        border-radius: 10px;
    }

    .detail-muted {
        color: #a3a3a3 !important;
    }
</style>
@endpush

@section('content')
<div class="container-fluid p-0">

    <div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-3">
        <a href="{{ route('admin.projects.index') }}" class="btn btn-sm btn-outline-light px-3">
            <i class="bi bi-arrow-left me-1"></i> Kembali ke Data Project
        </a>
        <a href="{{ route('admin.projects.edit', $project->id) }}" class="btn btn-sm btn-warning fw-semibold px-3">
            <i class="bi bi-pencil-square me-1"></i> Edit Data
        </a>
    </div>

    <div class="detail-wrapper-box p-3 p-md-4 shadow-sm">
        <div class="row g-4 align-items-start">

            <!-- Kiri: Foto Unit / Konten + Tombol Kembali -->
            <div class="col-12 col-lg-5">
                <div class="position-relative overflow-hidden rounded-3 border border-secondary-subtle bg-dark mb-3" style="aspect-ratio: 4 / 3;">
                    @if ($project->image)
                        <img src="{{ asset('storage/' . $project->image) }}"
                             alt="{{ $project->title }}"
                             class="w-100 h-100 object-fit-cover">
                    @else
                        <div class="w-100 h-100 d-flex flex-column align-items-center justify-content-center text-secondary">
                            <i class="bi bi-bus-front fs-1 mb-2"></i>
                            <span class="small">Belum ada foto unit/konten</span>
                        </div>
                    @endif

                    <span class="position-absolute top-0 end-0 m-3 badge bg-dark bg-opacity-90 border border-warning text-warning px-3 py-2">
                        <i class="bi bi-shield-check me-1"></i> Unit Terverifikasi
                    </span>
                </div>

                <a href="{{ route('admin.projects.index') }}" class="btn btn-dark border-secondary text-white w-100 py-2 fw-semibold rounded-3">
                    &larr; Lihat Pilihan Data Lainnya
                </a>
            </div>

            <!-- Kanan: Spesifikasi & Detail -->
            <div class="col-12 col-lg-7">
                <div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-2">
                    <span class="badge bg-orange text-white px-3 py-2 rounded-3 fw-semibold">
                        <i class="bi bi-stars me-1"></i> {{ $project->technology ?: 'Executive Class' }}
                    </span>
                    <span class="badge bg-dark border border-success text-success px-3 py-2 rounded-pill">
                        <i class="bi bi-check-circle-fill me-1"></i> {{ $project->status }}
                    </span>
                </div>

                <h2 class="fw-bold text-white mb-1">{{ $project->title }}</h2>

                @if (!empty($project->plat_nomor))
                    <div class="small detail-muted mb-3">
                        <i class="bi bi-credit-card-2-front me-1 text-orange"></i> Nomor Polisi / Plat: <strong class="text-white">{{ $project->plat_nomor }}</strong>
                    </div>
                @else
                    <div class="mb-3"></div>
                @endif

                <div class="row g-3 mb-3">
                    <div class="col-12 col-sm-6">
                        <div class="detail-card-dark p-3 h-100">
                            <div class="small text-orange fw-semibold mb-1">
                                <i class="bi bi-signpost-split me-1"></i> Rute Perjalanan:
                            </div>
                            <div class="fw-bold text-white">
                                {{ $project->rute ?? 'Layanan Antar Kota PO. 27 Trans' }}
                            </div>
                        </div>
                    </div>

                    <div class="col-12 col-sm-6">
                        <div class="detail-card-dark p-3 h-100">
                            <div class="small text-orange fw-semibold mb-1">
                                <i class="bi bi-people me-1"></i> Kapasitas Kursi:
                            </div>
                            <div class="fw-bold text-white">
                                {{ $project->kapasitas ?? 'Menyesuaikan Kelas Armada' }}
                            </div>
                        </div>
                    </div>
                </div>

                <div class="detail-card-dark p-3 mb-3">
                    <div class="small text-orange fw-semibold mb-1">
                        <i class="bi bi-award me-1"></i> Fasilitas Utama:
                    </div>
                    <div class="text-white small">
                        {{ $project->fasilitas ?? 'AC, Reclining Seat, Leg Rest, USB Charger, Layanan Kru Ramah' }}
                    </div>
                </div>

                @if ($project->description)
                    <div class="detail-card-dark p-3 mb-3">
                        <div class="small text-orange fw-semibold mb-1">
                            <i class="bi bi-card-text me-1"></i> Keterangan Tambahan:
                        </div>
                        <div class="text-white small lh-lg" style="white-space: pre-line;">
                            {{ $project->description }}
                        </div>
                    </div>
                @endif

                <div class="detail-tariff-box p-3 d-flex flex-wrap justify-content-between align-items-center gap-2">
                    <div>
                        <div class="small detail-muted">Harga Tiket Perjalanan:</div>
                        <div class="fs-4 fw-bold text-orange">
                            {{ $project->harga ?? 'Hubungi Layanan Resmi' }}
                        </div>
                    </div>
                    <span class="badge bg-dark border border-secondary text-light px-3 py-2">
                        Tarif Resmi
                    </span>
                </div>
            </div>

        </div>
    </div>

</div>
@endsection