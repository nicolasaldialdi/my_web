@extends('admin.template')

@section('title', 'Data Project 27 Trans - Admin')

@push('styles')
<style>
    .btn-orange {
        background-color: #ff6600;
        border-color: #ff6600;
        color: #ffffff;
    }

    .btn-orange:hover,
    .btn-orange:focus {
        background-color: #e65c00;
        border-color: #e65c00;
        color: #ffffff;
    }

    .table-project th.col-image,
    .table-project td.col-image {
        width: 105px;
        min-width: 105px;
        text-align: center;
        vertical-align: middle;
    }

    .table-project td.col-image img {
        width: 72px;
        height: 46px;
        object-fit: cover;
        border-radius: 6px;
        display: inline-block;
        font-size: 9px;
        line-height: 1.1;
    }

    /* Cegah ikon SVG pada pagination membesar */
    nav[role="navigation"] svg {
        width: 1rem;
        height: 1rem;
    }
</style>
@endpush

@section('content')
<div class="container-fluid p-0">

    <!-- Header -->
    <div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-4">
        <div>
            <h3 class="fw-bold text-white mb-1">Data Project & Konten 27 Trans</h3>
            <p class="text-secondary mb-0">Kelola daftar konten, program, dan informasi operasional PO. 27 Trans.</p>
        </div>
        <div class="d-flex flex-wrap gap-2">
            <a href="{{ route('admin.projects.export.pdf', ['search' => $search]) }}"
               target="_blank"
               class="btn btn-outline-warning fw-semibold px-3">
                <i class="bi bi-file-earmark-pdf me-1"></i> Export PDF
            </a>
            <a href="{{ route('admin.projects.create') }}" class="btn btn-orange fw-semibold px-3">
                <i class="bi bi-plus-lg me-1"></i> Tambah Project
            </a>
        </div>
    </div>

    @if (session('success'))
        <div class="alert alert-success alert-dismissible fade show" role="alert">
            <i class="bi bi-check-circle me-1"></i> {{ session('success') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    @endif

    <div class="card admin-card shadow-sm">
        <div class="card-body p-4">

            <!-- Form Pencarian -->
            <form method="GET" action="{{ route('admin.projects.index') }}" class="row g-2 mb-4">
                <div class="col-12 col-md-6 col-lg-5">
                    <input type="text"
                           name="search"
                           value="{{ $search }}"
                           class="form-control bg-dark text-white border-secondary"
                           placeholder="Cari judul, kategori/layanan, atau deskripsi...">
                </div>
                <div class="col-auto">
                    <button type="submit" class="btn btn-orange fw-semibold px-4">
                        <i class="bi bi-search me-1"></i> Cari
                    </button>
                </div>
                @if ($search !== '')
                    <div class="col-auto">
                        <a href="{{ route('admin.projects.index') }}" class="btn btn-outline-light">
                            Reset
                        </a>
                    </div>
                @endif
            </form>

            <!-- Tabel Data -->
            <div class="table-responsive">
                <table class="table table-dark table-bordered table-hover align-middle mb-0 table-project">
                    <thead>
                        <tr>
                            <th width="55" class="text-center">No</th>
                            <th class="col-image">Image</th>
                            <th>Title</th>
                            <th>Kategori / Layanan</th>
                            <th>Description</th>
                            <th width="110" class="text-center">Status</th>
                            <th width="150" class="text-center">Action</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($projects as $index => $project)
                            @php
                                $imgPath = $project->image ? ltrim($project->image, '/') : null;
                                if ($imgPath) {
                                    if (\Illuminate\Support\Str::startsWith($imgPath, ['http://', 'https://'])) {
                                        $imgUrl = $imgPath;
                                    } elseif (\Illuminate\Support\Str::startsWith($imgPath, 'projects/')) {
                                        $imgUrl = asset('storage/' . $imgPath);
                                    } elseif (file_exists(public_path('images/' . $imgPath))) {
                                        $imgUrl = asset('images/' . $imgPath);
                                    } elseif (file_exists(public_path($imgPath))) {
                                        $imgUrl = asset($imgPath);
                                    } else {
                                        $imgUrl = asset('storage/' . $imgPath);
                                    }
                                } else {
                                    $imgUrl = null;
                                }
                            @endphp
                            <tr>
                                <td class="text-center">{{ $projects->firstItem() + $index }}</td>
                                <td class="col-image">
                                    @if ($imgUrl)
                                        <img src="{{ $imgUrl }}" alt="{{ $project->title }}">
                                    @else
                                        <span class="badge bg-secondary">No Img</span>
                                    @endif
                                </td>
                                <td class="fw-semibold text-white">{{ $project->title }}</td>
                                <td>
                                    @if ($project->technology)
                                        <span class="badge bg-dark border border-secondary text-warning">
                                            {{ $project->technology }}
                                        </span>
                                    @else
                                        <span class="text-secondary">-</span>
                                    @endif
                                </td>
                                <td class="text-secondary small" style="max-width: 300px;">
                                    {{ \Illuminate\Support\Str::limit($project->description, 85) }}
                                </td>
                                <td class="text-center">
                                    @php
                                        $badgeClass = match($project->status) {
                                            'Aktif', 'Selesai' => 'bg-success',
                                            'Proses', 'OTW' => 'bg-warning text-dark',
                                            default => 'bg-secondary'
                                        };
                                    @endphp
                                    <span class="badge {{ $badgeClass }}">{{ $project->status }}</span>
                                </td>
                                <td class="text-center">
                                    <a href="{{ route('admin.projects.edit', $project->id) }}"
                                       class="btn btn-sm btn-warning fw-semibold me-1">
                                        Edit
                                    </a>
                                    <form action="{{ route('admin.projects.destroy', $project->id) }}"
                                          method="POST"
                                          class="d-inline"
                                          onsubmit="return confirm('Yakin ingin menghapus data ini?');">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="btn btn-sm btn-danger fw-semibold">
                                            Hapus
                                        </button>
                                    </form>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="7" class="text-center py-4 text-secondary">
                                    Belum ada data konten/project 27 Trans. Klik <strong>Tambah Project</strong> untuk menambahkan.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            <div class="mt-3">
                {{ $projects->links('pagination::bootstrap-5') }}
            </div>

        </div>
    </div>
</div>
@endsection