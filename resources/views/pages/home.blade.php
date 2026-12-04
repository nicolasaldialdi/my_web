@extends('layouts.app')

@section('title', 'Beranda - PO. 27 Trans Official')

@section('content')
<style>
    /* Keyframe Animasi Masuk Smooth */
    @keyframes slideUpIn {
        0% {
            opacity: 0;
            transform: translateY(40px);
        }
        100% {
            opacity: 1;
            transform: translateY(0);
        }
    }

    .anim-slide-up {
        animation: slideUpIn 0.9s cubic-bezier(0.16, 1, 0.3, 1) forwards;
    }

    .delay-1 { animation-delay: 0.15s; }
    .delay-2 { animation-delay: 0.3s; }
    .delay-3 { animation-delay: 0.45s; }
    .delay-4 { animation-delay: 0.6s; }

    /* Card Dark Aesthetic */
    .dark-card {
        background: #1a1a1a;
        border: 1px solid rgba(255, 102, 0, 0.25);
        transition: all 0.35s cubic-bezier(0.16, 1, 0.3, 1);
    }
    .dark-card:hover {
        transform: translateY(-8px);
        border-color: #ff6600;
        box-shadow: 0 12px 28px rgba(255, 102, 0, 0.2);
    }

    /* Hero Banner Gradient */
    .hero-banner {
        background: linear-gradient(135deg, #1f1f1f 0%, #0f0f0f 100%);
        border: 1px solid rgba(255, 102, 0, 0.35);
        box-shadow: 0 15px 35px rgba(0, 0, 0, 0.6);
        position: relative;
        overflow: hidden;
    }
</style>

<div class="container my-5">

    <!-- 1. HERO BANNER UTAMA (ANIMATED) -->
    <div class="hero-banner p-4 p-md-5 mb-5 rounded-4 text-white anim-slide-up">
        <div class="position-absolute top-0 start-0 h-100 bg-orange" style="width: 6px;"></div>

        <div class="row align-items-center position-relative z-1">
            <div class="col-lg-9 ps-lg-3">
                <span class="badge bg-orange text-white px-3 py-2 mb-3 fw-semibold rounded-pill shadow-sm">
                    <i class="bi bi-shield-check me-1"></i> Official Company Profile {{ $companyProfile->company_name ?? 'PO. 27 Trans' }}
                </span>
                <h1 class="display-5 fw-bold text-white mb-3 lh-sm">
                    Perjalanan Nyaman & Berkelas Bersama <span class="text-orange">{{ $companyProfile->company_name ?? 'PO. 27 Trans' }}</span>
                </h1>
                <p class="text-light opacity-80 mb-4 fs-6 lh-base" style="max-width: 700px;">
                    {{ $companyProfile->tagline ?? 'Solusi transportasi Antar Kota Antar Provinsi (AKAP) terdepan dengan armada super mewah mulai dari Executive Class hingga President Sleeper Double Decker untuk pengalaman perjalanan terbaik Anda.' }}
                </p>
                <div class="d-flex flex-wrap gap-3">
                    <a href="{{ route('buses.index') }}" class="btn btn-orange px-4 py-2.5 rounded-3 fw-bold">
                        <i class="bi bi-bus-front me-2"></i> Lihat Daftar Armada
                    </a>
                    <a href="{{ route('contact') }}" class="btn btn-outline-light px-4 py-2.5 rounded-3 fw-semibold">
                        <i class="bi bi-headset me-2"></i> Hubungi Kami
                    </a>
                </div>
            </div>
        </div>
    </div>

    <!-- 2. COUNTER STATISTIK PERUSAHAAN -->
    <div class="row g-4 mb-5 text-center">
        <div class="col-6 col-md-3 anim-slide-up delay-1">
            <div class="dark-card p-4 rounded-4 shadow-sm h-100 border-top border-warning border-3">
                <h2 class="fw-bold text-orange display-5 mb-1">15+</h2>
                <p class="text-secondary small fw-bold mb-0 text-uppercase tracking-wider">Armada Premium</p>
            </div>
        </div>
        <div class="col-6 col-md-3 anim-slide-up delay-2">
            <div class="dark-card p-4 rounded-4 shadow-sm h-100 border-top border-warning border-3">
                <h2 class="fw-bold text-orange display-5 mb-1">10+</h2>
                <p class="text-secondary small fw-bold mb-0 text-uppercase tracking-wider">Rute AKAP Utama</p>
            </div>
        </div>
        <div class="col-6 col-md-3 anim-slide-up delay-3">
            <div class="dark-card p-4 rounded-4 shadow-sm h-100 border-top border-warning border-3">
                <h2 class="fw-bold text-orange display-5 mb-1">24/7</h2>
                <p class="text-secondary small fw-bold mb-0 text-uppercase tracking-wider">Customer Service</p>
            </div>
        </div>
        <div class="col-6 col-md-3 anim-slide-up delay-4">
            <div class="dark-card p-4 rounded-4 shadow-sm h-100 border-top border-warning border-3">
                <h2 class="fw-bold text-orange display-5 mb-1">100%</h2>
                <p class="text-secondary small fw-bold mb-0 text-uppercase tracking-wider">Prioritas Aman</p>
            </div>
        </div>
    </div>

    <!-- 3. LAYANAN UNGGULAN -->
    <div class="mb-5 anim-slide-up delay-2">
        <div class="text-center mb-4">
            <span class="badge bg-dark text-orange px-3 py-2 border border-warning rounded-pill mb-2">Fasilitas Utama</span>
            <h2 class="fw-bold text-white">Standar Kenyamanan <span class="text-orange">Kelas Atas</span></h2>
            <p class="text-secondary small">Kemewahan dan keamanan adalah komitmen utama PO 27 Trans di setiap rute perjalanan.</p>
        </div>

        <div class="row g-4">
            <div class="col-md-4">
                <div class="dark-card p-4 rounded-4 h-100 text-center">
                    <div class="fs-1 text-orange mb-3"><i class="bi bi-moon-stars-fill"></i></div>
                    <h5 class="fw-bold text-white mb-2">President Sleeper & Suite</h5>
                    <p class="text-secondary small mb-0">Kabin pribadi eksklusif dengan AVOD layar sentuh, kursi recline elektrik, dan privasi penuh selama perjalanan malam.</p>
                </div>
            </div>
            <div class="col-md-4">
                <div class="dark-card p-4 rounded-4 h-100 text-center">
                    <div class="fs-1 text-orange mb-3"><i class="bi bi-geo-alt-fill"></i></div>
                    <h5 class="fw-bold text-white mb-2">Jaringan Rute Luas</h5>
                    <p class="text-secondary small mb-0">Menghubungkan kota-kota besar Jawa-Bali: Malang, Surabaya, Jakarta, Bandung, Tangerang, hingga Denpasar.</p>
                </div>
            </div>
            <div class="col-md-4">
                <div class="dark-card p-4 rounded-4 h-100 text-center">
                    <div class="fs-1 text-orange mb-3"><i class="bi bi-cup-hot-fill"></i></div>
                    <h5 class="fw-bold text-white mb-2">Fasilitas Service Complete</h5>
                    <p class="text-secondary small mb-0">Free snack box, servis makan di RM pilihan, bantal, selimut higienis, minibar, serta kru profesional berpengalaman.</p>
                </div>
            </div>
        </div>
    </div>

    <!-- 4. RUTE POPULER -->
    <div class="mb-5 p-4 p-md-5 dark-card rounded-4 anim-slide-up delay-3">
        <div class="d-flex flex-wrap justify-content-between align-items-center mb-4">
            <div>
                <h3 class="fw-bold text-white mb-1"><i class="bi bi-signpost-split text-orange me-2"></i>Rute Favorit Penumpang</h3>
                <p class="text-secondary small mb-0">Rute populer dengan jadwal keberangkatan setiap hari.</p>
            </div>
            <a href="{{ route('buses.index') }}" class="btn btn-outline-warning btn-sm fw-semibold rounded-pill px-3">
                Lihat Semua Rute <i class="bi bi-arrow-right ms-1"></i>
            </a>
        </div>

        <div class="row g-3">
            <div class="col-md-6 col-lg-3">
                <div class="p-3 bg-black rounded-3 border border-secondary">
                    <span class="badge bg-orange text-white mb-2">Jawa - Bali</span>
                    <h6 class="fw-bold mb-1 text-white">Malang ⇄ Denpasar</h6>
                    <small class="text-secondary">Executive & Sleeper Class</small>
                </div>
            </div>
            <div class="col-md-6 col-lg-3">
                <div class="p-3 bg-black rounded-3 border border-secondary">
                    <span class="badge bg-orange text-white mb-2">Jawa Timur - DKI</span>
                    <h6 class="fw-bold mb-1 text-white">Surabaya ⇄ Jakarta</h6>
                    <small class="text-secondary">Double Decker Sleeper</small>
                </div>
            </div>
            <div class="col-md-6 col-lg-3">
                <div class="p-3 bg-black rounded-3 border border-secondary">
                    <span class="badge bg-orange text-white mb-2">Jawa Timur - Jabar</span>
                    <h6 class="fw-bold mb-1 text-white">Malang ⇄ Bandung</h6>
                    <small class="text-secondary">Executive Suite Class</small>
                </div>
            </div>
            <div class="col-md-6 col-lg-3">
                <div class="p-3 bg-black rounded-3 border border-secondary">
                    <span class="badge bg-orange text-white mb-2">Jawa Timur - Banten</span>
                    <h6 class="fw-bold mb-1 text-white">Surabaya ⇄ Tangerang</h6>
                    <small class="text-secondary">President Class</small>
                </div>
            </div>
        </div>
    </div>

    <!-- 5. PROFIL PERUSAHAAN (DINAMIS DARI ADMIN) -->
    @if (!empty($companyProfile))
    <div class="mb-5 p-4 p-md-5 dark-card rounded-4 anim-slide-up delay-3">
        <div class="row g-4 align-items-stretch">
            <!-- Bagian Kiri: Identitas & Tentang -->
            <div class="col-lg-7 d-flex flex-column justify-content-between">
                <div>
                    <span class="badge bg-dark text-orange px-3 py-2 border border-warning rounded-pill mb-2">
                        <i class="bi bi-building me-1"></i> Profil Perusahaan
                    </span>
                    <h2 class="fw-bold text-white mb-1">{{ $companyProfile->company_name }}</h2>
                    @if ($companyProfile->tagline)
                        <p class="text-orange fw-semibold mb-3">{{ $companyProfile->tagline }}</p>
                    @endif
                    @if ($companyProfile->about)
                        <p class="text-secondary mb-0" style="line-height: 1.7;">
                            {{ $companyProfile->about }}
                        </p>
                    @endif
                </div>
            </div>

            <!-- Bagian Kanan: Informasi Kontak & Pool -->
            <div class="col-lg-5">
                <div class="p-4 bg-black rounded-3 border border-secondary border-opacity-75 h-100 d-flex flex-column justify-content-center">
                    <h6 class="fw-bold text-white mb-3">
                        <i class="bi bi-geo-alt-fill text-orange me-2"></i>Informasi Kontak & Pool
                    </h6>
                    <div class="d-flex flex-column gap-3 small">
                        @if ($companyProfile->address)
                            <div class="d-flex align-items-start gap-2 text-secondary">
                                <i class="bi bi-pin-map text-orange mt-1"></i>
                                <div>
                                    <span class="text-white fw-semibold d-block">Alamat</span>
                                    <span>{{ $companyProfile->address }}</span>
                                </div>
                            </div>
                        @endif
                        @if ($companyProfile->phone)
                            <div class="d-flex align-items-start gap-2 text-secondary">
                                <i class="bi bi-telephone text-orange mt-1"></i>
                                <div>
                                    <span class="text-white fw-semibold d-block">Telepon / WhatsApp</span>
                                    <span>{{ $companyProfile->phone }}</span>
                                </div>
                            </div>
                        @endif
                        @if ($companyProfile->email)
                            <div class="d-flex align-items-start gap-2 text-secondary">
                                <i class="bi bi-envelope text-orange mt-1"></i>
                                <div>
                                    <span class="text-white fw-semibold d-block">Email</span>
                                    <span>{{ $companyProfile->email }}</span>
                                </div>
                            </div>
                        @endif
                    </div>
                </div>
            </div>

            <!-- Bagian Bawah: Visi & Misi Lebar Sejajar -->
            @if ($companyProfile->vision || $companyProfile->mission)
                @if ($companyProfile->vision)
                    <div class="col-md-6">
                        <div class="p-4 bg-black rounded-3 border border-secondary border-opacity-75 h-100">
                            <div class="fw-bold text-white mb-2">
                                <i class="bi bi-eye text-orange me-2"></i>Visi Perusahaan
                            </div>
                            <p class="text-secondary small mb-0" style="line-height: 1.65;">
                                {{ $companyProfile->vision }}
                            </p>
                        </div>
                    </div>
                @endif
                @if ($companyProfile->mission)
                    <div class="col-md-6">
                        <div class="p-4 bg-black rounded-3 border border-secondary border-opacity-75 h-100">
                            <div class="fw-bold text-white mb-2">
                                <i class="bi bi-flag text-orange me-2"></i>Misi Perusahaan
                            </div>
                            <p class="text-secondary small mb-0" style="line-height: 1.65;">
                                {{ $companyProfile->mission }}
                            </p>
                        </div>
                    </div>
                @endif
            @endif
        </div>
    </div>
    @endif

    <!-- 6. PRODUK & LAYANAN (DINAMIS DARI ADMIN) -->
    <div class="mb-5 anim-slide-up delay-3">
        <div class="d-flex flex-wrap justify-content-between align-items-end gap-2 mb-4">
            <div>
                <span class="badge bg-dark text-orange px-3 py-2 border border-warning rounded-pill mb-2">Layanan Kami</span>
                <h2 class="fw-bold text-white mb-0">Produk & Layanan <span class="text-orange">27 Trans</span></h2>
            </div>
            <a href="{{ route('buses.index') }}" class="btn btn-outline-warning btn-sm fw-semibold rounded-pill px-3">
                Lihat Armada <i class="bi bi-arrow-right ms-1"></i>
            </a>
        </div>

        <div class="row g-4">
            @forelse ($services ?? [] as $service)
                <div class="col-12 col-md-6 col-lg-4">
                    <div class="dark-card rounded-4 h-100 overflow-hidden d-flex flex-column">
                        @if ($service->image)
                            <img src="{{ asset('storage/' . $service->image) }}"
                                 alt="{{ $service->name }}"
                                 class="w-100"
                                 style="height: 185px; object-fit: cover;">
                        @endif
                        <div class="p-4 d-flex flex-column flex-grow-1">
                            <span class="badge bg-orange text-white align-self-start mb-2">{{ $service->service_type }}</span>
                            <h5 class="fw-bold text-white mb-1">{{ $service->name }}</h5>
                            @if ($service->price)
                                <div class="fw-bold text-orange mb-2">Rp {{ number_format($service->price, 0, ',', '.') }}</div>
                            @endif
                            <p class="small text-secondary mb-0">
                                {{ $service->facilities ?: $service->description }}
                            </p>
                        </div>
                    </div>
                </div>
            @empty
                <div class="col-12">
                    <div class="dark-card p-4 rounded-4 text-center text-secondary small">
                        Belum ada produk/layanan aktif. Tambahkan melalui menu <strong>Produk / Layanan</strong> di panel admin.
                    </div>
                </div>
            @endforelse
        </div>
    </div>

    <!-- 7. ARTIKEL & BERITA TERBARU (DINAMIS DARI ADMIN) -->
    <div class="mb-5 anim-slide-up delay-3">
        <div class="mb-4">
            <span class="badge bg-dark text-orange px-3 py-2 border border-warning rounded-pill mb-2">Informasi & Update</span>
            <h2 class="fw-bold text-white mb-0">Artikel & Berita <span class="text-orange">Terbaru</span></h2>
        </div>

        <div class="row g-4">
            @forelse ($articles ?? [] as $article)
                <div class="col-12 col-md-6 col-lg-4">
                    <div class="dark-card rounded-4 h-100 overflow-hidden d-flex flex-column">
                        @if ($article->image)
                            <img src="{{ asset('storage/' . $article->image) }}"
                                 alt="{{ $article->title }}"
                                 class="w-100"
                                 style="height: 185px; object-fit: cover;">
                        @endif
                        <div class="p-4 d-flex flex-column flex-grow-1">
                            <span class="badge bg-dark border border-warning text-orange align-self-start mb-2">{{ $article->category }}</span>
                            <h5 class="fw-bold text-white mb-2">{{ $article->title }}</h5>
                            <p class="small text-secondary mb-0">
                                {{ $article->summary ?: \Illuminate\Support\Str::limit(strip_tags($article->content), 120) }}
                            </p>
                        </div>
                    </div>
                </div>
            @empty
                <div class="col-12">
                    <div class="dark-card p-4 rounded-4 text-center text-secondary small">
                        Belum ada artikel yang dipublikasikan. Tambahkan melalui menu <strong>Artikel / Berita</strong> di panel admin.
                    </div>
                </div>
            @endforelse
        </div>
    </div>

    <!-- 8. GALERI ARMADA (DINAMIS DARI ADMIN) -->
    <div class="mb-5 anim-slide-up delay-4">
        <div class="mb-4">
            <span class="badge bg-dark text-orange px-3 py-2 border border-warning rounded-pill mb-2">Dokumentasi</span>
            <h2 class="fw-bold text-white mb-0">Galeri <span class="text-orange">PO. 27 Trans</span></h2>
        </div>

        <div class="row g-3">
            @forelse ($galleries ?? [] as $gallery)
                @php
                    $galPath = $gallery->image ? ltrim($gallery->image, '/') : null;
                    if ($galPath) {
                        if (\Illuminate\Support\Str::startsWith($galPath, ['http://', 'https://'])) {
                            $galUrl = $galPath;
                        } elseif (\Illuminate\Support\Str::startsWith($galPath, 'galleries/')) {
                            $galUrl = asset('storage/' . $galPath);
                        } elseif (file_exists(public_path('images/' . $galPath))) {
                            $galUrl = asset('images/' . $galPath);
                        } else {
                            $galUrl = asset('storage/' . $galPath);
                        }
                    } else {
                        $galUrl = null;
                    }
                @endphp
                <div class="col-6 col-md-4 col-lg-3">
                    <div class="dark-card rounded-4 h-100 overflow-hidden">
                        @if ($galUrl)
                            <img src="{{ $galUrl }}"
                                 alt="{{ $gallery->title }}"
                                 class="w-100"
                                 style="height: 165px; object-fit: cover;">
                        @else
                            <div class="d-flex align-items-center justify-content-center bg-black text-secondary small" style="height: 165px;">
                                No Image
                            </div>
                        @endif
                        <div class="p-3">
                            <div class="fw-semibold small text-white">{{ $gallery->title }}</div>
                            @if ($gallery->caption)
                                <div class="small text-secondary mt-1">{{ \Illuminate\Support\Str::limit($gallery->caption, 65) }}</div>
                            @endif
                        </div>
                    </div>
                </div>
            @empty
                <div class="col-12">
                    <div class="dark-card p-4 rounded-4 text-center text-secondary small">
                        Belum ada foto galeri yang ditampilkan. Tambahkan melalui menu <strong>Galeri</strong> di panel admin.
                    </div>
                </div>
            @endforelse
        </div>
    </div>

    <!-- 9. CALL TO ACTION (CTA) BANNER -->
    <div class="hero-banner p-4 p-md-5 rounded-4 d-flex flex-wrap align-items-center justify-content-between gap-3 anim-slide-up delay-4 border-start border-warning border-5">
        <div>
            <h4 class="fw-bold text-white mb-1">Siap Merencanakan Perjalanan Anda?</h4>
            <p class="text-secondary small mb-0">Cek ketersediaan armada bus favorit Anda dan rasakan perjalanan kelas wahid bersama PO 27 Trans.</p>
        </div>
        <a href="{{ route('buses.index') }}" class="btn btn-orange px-4 py-2.5 rounded-3 fw-bold">
            <i class="bi bi-ticket-perforated me-1"></i> Pilih Armada Sekarang
        </a>
    </div>

</div>
@endsection