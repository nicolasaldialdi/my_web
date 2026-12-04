@extends('admin.template')

@section('title', 'Dashboard Admin - PO. 27 Trans')

@push('styles')
<style>
    .dash-hero {
        background: linear-gradient(135deg, #1b1b1b 0%, #26180f 100%) !important;
        border: 1px solid rgba(255, 102, 0, 0.4) !important;
        border-radius: 14px;
    }

    .dash-card {
        background-color: #191919 !important;
        border: 1px solid #2e2e2e !important;
        border-radius: 14px;
        transition: transform 0.2s ease, border-color 0.2s ease, box-shadow 0.2s ease;
    }

    .dash-card:hover {
        transform: translateY(-3px);
        border-color: #ff6600 !important;
        box-shadow: 0 10px 24px rgba(0, 0, 0, 0.45);
    }

    .dash-icon {
        width: 46px;
        height: 46px;
        border-radius: 12px;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        background-color: rgba(255, 102, 0, 0.15);
        color: #ff6600;
        font-size: 1.3rem;
    }

    .dash-muted {
        color: #a8a8a8 !important;
    }

    .dash-pill {
        background-color: rgba(255, 102, 0, 0.16);
        color: #ff8533;
        border: 1px solid rgba(255, 102, 0, 0.35);
    }
</style>
@endpush

@section('content')
<div class="container-fluid p-0">

    <!-- Sambutan -->
    <div class="dash-hero p-4 mb-4 shadow-sm">
        <span class="badge dash-pill px-3 py-2 rounded-pill mb-2">
            <i class="bi bi-speedometer2 me-1"></i> Dashboard Admin
        </span>
        <h3 class="fw-bold text-white mb-1">Selamat Datang, Admin PO. 27 Trans</h3>
        <p class="dash-muted mb-0">
            Kelola data project, artikel berita, profil perusahaan, layanan, dan galeri PO. 27 Trans dari panel ini.
        </p>
    </div>

    <!-- Ringkasan Jumlah Data -->
    <div class="mb-4">
        <h5 class="fw-semibold text-white mb-3">
            <i class="bi bi-bar-chart-line text-orange me-2"></i>Ringkasan Jumlah Data
        </h5>
        <div class="row g-3">
            <div class="col-12 col-sm-6 col-xl-3">
                <div class="card dash-card h-100">
                    <div class="card-body p-4">
                        <div class="d-flex justify-content-between align-items-start mb-2">
                            <div>
                                <div class="small text-uppercase fw-semibold dash-muted">Total Users</div>
                                <div class="fs-2 fw-bold text-white mt-1">{{ $totalUsers ?? 0 }}</div>
                            </div>
                            <div class="dash-icon"><i class="bi bi-people-fill"></i></div>
                        </div>
                        <div class="small dash-muted">Akun terdaftar di sistem</div>
                    </div>
                </div>
            </div>

            <div class="col-12 col-sm-6 col-xl-3">
                <div class="card dash-card h-100">
                    <div class="card-body p-4">
                        <div class="d-flex justify-content-between align-items-start mb-2">
                            <div>
                                <div class="small text-uppercase fw-semibold dash-muted">Role Admin / User</div>
                                <div class="fs-2 fw-bold text-white mt-1">
                                    {{ $adminCount ?? 0 }} <span class="fs-6 fw-normal dash-muted">/ {{ $memberCount ?? 0 }}</span>
                                </div>
                            </div>
                            <div class="dash-icon"><i class="bi bi-shield-check"></i></div>
                        </div>
                        <div class="small dash-muted">Pembagian akun admin & user</div>
                    </div>
                </div>
            </div>

            <div class="col-12 col-sm-6 col-xl-3">
                <div class="card dash-card h-100">
                    <div class="card-body p-4">
                        <div class="d-flex justify-content-between align-items-start mb-2">
                            <div>
                                <div class="small text-uppercase fw-semibold dash-muted">Armada Bus</div>
                                <div class="fs-2 fw-bold text-white mt-1">
                                    {{ $totalBuses !== null ? $totalBuses : 'Aktif' }}
                                </div>
                            </div>
                            <div class="dash-icon"><i class="bi bi-bus-front-fill"></i></div>
                        </div>
                        <div class="small dash-muted">
                            {{ $totalBuses !== null ? 'Unit armada tercatat' : 'Layanan armada PO. 27 Trans' }}
                        </div>
                    </div>
                </div>
            </div>

            <div class="col-12 col-sm-6 col-xl-3">
                <div class="card dash-card h-100">
                    <div class="card-body p-4">
                        <div class="d-flex justify-content-between align-items-start mb-2">
                            <div>
                                <div class="small text-uppercase fw-semibold dash-muted">Status Sistem</div>
                                <div class="fs-2 fw-bold text-orange mt-1">Online</div>
                            </div>
                            <div class="dash-icon"><i class="bi bi-hdd-network"></i></div>
                        </div>
                        <div class="small dash-muted">Semua layanan berjalan normal</div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Menu Pengelolaan Sistem -->
    <div>
        <h5 class="fw-semibold text-white mb-3">
            <i class="bi bi-grid-1x2-fill text-orange me-2"></i>Menu Pengelolaan Sistem
        </h5>
        <div class="row g-3">
            <div class="col-12 col-md-6 col-lg-4">
                <div class="card dash-card h-100">
                    <div class="card-body p-4 d-flex flex-column justify-content-between">
                        <div>
                            <div class="d-flex align-items-center gap-3 mb-3">
                                <div class="dash-icon"><i class="bi bi-kanban"></i></div>
                                <div>
                                    <h6 class="fw-bold text-white mb-0">Data Project</h6>
                                    <small class="dash-muted">Konten & armada operasional</small>
                                </div>
                            </div>
                            <p class="small dash-muted mb-4">
                                Kelola daftar project, konten layanan, dan export laporan PDF PO. 27 Trans.
                            </p>
                        </div>
                        <a href="{{ route('admin.projects.index') }}" class="btn btn-orange w-100 fw-semibold">
                            Kelola Data Project <i class="bi bi-arrow-right ms-1"></i>
                        </a>
                    </div>
                </div>
            </div>

            <div class="col-12 col-md-6 col-lg-4">
                <div class="card dash-card h-100">
                    <div class="card-body p-4 d-flex flex-column justify-content-between">
                        <div>
                            <div class="d-flex align-items-center gap-3 mb-3">
                                <div class="dash-icon"><i class="bi bi-newspaper"></i></div>
                                <div>
                                    <h6 class="fw-bold text-white mb-0">Artikel & Berita</h6>
                                    <small class="dash-muted">Info rute & pengumuman</small>
                                </div>
                            </div>
                            <p class="small dash-muted mb-4">
                                Tambah, edit, dan publikasikan artikel berita terbaru seputar PO. 27 Trans.
                            </p>
                        </div>
                        <a href="{{ route('admin.articles.index') }}" class="btn btn-orange w-100 fw-semibold">
                            Kelola Artikel <i class="bi bi-arrow-right ms-1"></i>
                        </a>
                    </div>
                </div>
            </div>

            <div class="col-12 col-md-6 col-lg-4">
                <div class="card dash-card h-100">
                    <div class="card-body p-4 d-flex flex-column justify-content-between">
                        <div>
                            <div class="d-flex align-items-center gap-3 mb-3">
                                <div class="dash-icon"><i class="bi bi-grid"></i></div>
                                <div>
                                    <h6 class="fw-bold text-white mb-0">Produk & Layanan</h6>
                                    <small class="dash-muted">Kelas armada & paket</small>
                                </div>
                            </div>
                            <p class="small dash-muted mb-4">
                                Kelola daftar kelas layanan, tarif tiket, serta fasilitas unggulan armada.
                            </p>
                        </div>
                        <a href="{{ route('admin.services.index') }}" class="btn btn-orange w-100 fw-semibold">
                            Kelola Layanan <i class="bi bi-arrow-right ms-1"></i>
                        </a>
                    </div>
                </div>
            </div>

            <div class="col-12 col-md-6 col-lg-4">
                <div class="card dash-card h-100">
                    <div class="card-body p-4 d-flex flex-column justify-content-between">
                        <div>
                            <div class="d-flex align-items-center gap-3 mb-3">
                                <div class="dash-icon"><i class="bi bi-images"></i></div>
                                <div>
                                    <h6 class="fw-bold text-white mb-0">Galeri Armada</h6>
                                    <small class="dash-muted">Foto unit & kabin</small>
                                </div>
                            </div>
                            <p class="small dash-muted mb-4">
                                Unggah dan kelola dokumentasi foto eksterior maupun interior armada bus.
                            </p>
                        </div>
                        <a href="{{ route('admin.galleries.index') }}" class="btn btn-orange w-100 fw-semibold">
                            Kelola Galeri <i class="bi bi-arrow-right ms-1"></i>
                        </a>
                    </div>
                </div>
            </div>

            <div class="col-12 col-md-6 col-lg-4">
                <div class="card dash-card h-100">
                    <div class="card-body p-4 d-flex flex-column justify-content-between">
                        <div>
                            <div class="d-flex align-items-center gap-3 mb-3">
                                <div class="dash-icon"><i class="bi bi-building"></i></div>
                                <div>
                                    <h6 class="fw-bold text-white mb-0">Profil Perusahaan</h6>
                                    <small class="dash-muted">Identitas, visi misi & kontak</small>
                                </div>
                            </div>
                            <p class="small dash-muted mb-4">
                                Perbarui nama perusahaan, tagline, visi misi, alamat pool, dan kontak resmi.
                            </p>
                        </div>
                        <a href="{{ route('admin.company-profile.index') }}" class="btn btn-orange w-100 fw-semibold">
                            Edit Profil Perusahaan <i class="bi bi-arrow-right ms-1"></i>
                        </a>
                    </div>
                </div>
            </div>

            <div class="col-12 col-md-6 col-lg-4">
                <div class="card dash-card h-100">
                    <div class="card-body p-4 d-flex flex-column justify-content-between">
                        <div>
                            <div class="d-flex align-items-center gap-3 mb-3">
                                <div class="dash-icon"><i class="bi bi-bus-front"></i></div>
                                <div>
                                    <h6 class="fw-bold text-white mb-0">Web Publik</h6>
                                    <small class="dash-muted">Katalog armada & informasi</small>
                                </div>
                            </div>
                            <p class="small dash-muted mb-4">
                                Lihat tampilan katalog bus PO. 27 Trans, halaman tentang kami, dan kontak.
                            </p>
                        </div>
                        <div class="d-flex gap-2">
                            <a href="{{ route('buses.index') }}" class="btn btn-outline-light w-50 btn-sm py-2">Armada Bus</a>
                            <a href="{{ route('about') }}" class="btn btn-outline-light w-50 btn-sm py-2">Tentang Kami</a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

</div>
@endsection