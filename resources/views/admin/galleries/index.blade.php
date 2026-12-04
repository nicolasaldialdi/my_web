@extends('admin.template')

@section('title', 'Galeri - Admin 27 Trans')

@section('content')
<div class="container-fluid p-0">
    <div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-4">
        <div>
            <h3 class="fw-bold text-white mb-1">Galeri PO. 27 Trans</h3>
            <p class="text-secondary mb-0">Kelola dokumentasi foto unit armada, kabin, dan kegiatan operasional.</p>
        </div>
        <a href="{{ route('admin.galleries.create') }}" class="btn btn-orange fw-semibold px-3">
            + Tambah Foto
        </a>
    </div>

    @if (session('success'))
        <div class="alert alert-success alert-dismissible fade show" role="alert">
            {{ session('success') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    @endif

    <div class="card admin-card shadow-sm">
        <div class="card-body p-4">
            <form method="GET" action="{{ route('admin.galleries.index') }}" class="row g-2 mb-4">
                <div class="col-12 col-md-5">
                    <input type="text" name="search" value="{{ $search }}" class="form-control bg-dark text-white border-secondary" placeholder="Cari judul foto, kategori, atau keterangan...">
                </div>
                <div class="col-auto">
                    <button type="submit" class="btn btn-orange fw-semibold px-4">Cari</button>
                </div>
                @if ($search !== '')
                    <div class="col-auto">
                        <a href="{{ route('admin.galleries.index') }}" class="btn btn-outline-light">Reset</a>
                    </div>
                @endif
            </form>

            <div class="row g-3">
                @forelse ($galleries as $gallery)
                    @php
                        $galPath = $gallery->image ? ltrim($gallery->image, '/') : null;
                        if ($galPath) {
                            if (\Illuminate\Support\Str::startsWith($galPath, ['http://', 'https://'])) {
                                $galUrl = $galPath;
                            } elseif (\Illuminate\Support\Str::startsWith($galPath, 'galleries/')) {
                                $galUrl = asset('storage/' . $galPath);
                            } elseif (file_exists(public_path('images/' . $galPath))) {
                                $galUrl = asset('images/' . $galPath);
                            } elseif (file_exists(public_path($galPath))) {
                                $galUrl = asset($galPath);
                            } else {
                                $galUrl = asset('storage/' . $galPath);
                            }
                        } else {
                            $galUrl = null;
                        }
                    @endphp
                    <div class="col-12 col-sm-6 col-md-4 col-lg-3">
                        <div class="card bg-dark border-secondary h-100">
                            @if ($galUrl)
                                <img src="{{ $galUrl }}"
                                     alt="{{ $gallery->title }}"
                                     class="card-img-top"
                                     style="height: 160px; object-fit: cover;">
                            @else
                                <div class="d-flex align-items-center justify-content-center bg-black text-secondary small" style="height: 160px;">
                                    No Image
                                </div>
                            @endif
                            <div class="card-body d-flex flex-column">
                                <span class="badge bg-dark border border-secondary text-warning align-self-start mb-2">{{ $gallery->category }}</span>
                                <h6 class="text-white fw-semibold mb-1">{{ $gallery->title }}</h6>
                                <p class="text-secondary small mb-3">{{ \Illuminate\Support\Str::limit($gallery->caption, 60) }}</p>
                                <div class="mt-auto d-flex justify-content-between align-items-center">
                                    <span class="badge {{ $gallery->status === 'Tampil' ? 'bg-success' : 'bg-secondary' }}">{{ $gallery->status }}</span>
                                    <div>
                                        <a href="{{ route('admin.galleries.edit', $gallery) }}" class="btn btn-sm btn-warning fw-semibold">Edit</a>
                                        <form action="{{ route('admin.galleries.destroy', $gallery) }}" method="POST" class="d-inline" onsubmit="return confirm('Hapus foto galeri ini?');">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="btn btn-sm btn-danger fw-semibold">Hapus</button>
                                        </form>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                @empty
                    <div class="col-12 text-center py-4 text-secondary">Belum ada foto di galeri.</div>
                @endforelse
            </div>

            <div class="mt-4">
                {{ $galleries->links('pagination::bootstrap-5') }}
            </div>
        </div>
    </div>
</div>
@endsection