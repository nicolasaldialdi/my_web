@extends('admin.template')

@section('title', 'Artikel & Berita - Admin 27 Trans')

@section('content')
<div class="container-fluid p-0">
    <div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-4">
        <div>
            <h3 class="fw-bold text-white mb-1">Artikel & Berita 27 Trans</h3>
            <p class="text-secondary mb-0">Kelola berita operasional, info rute, dan pengumuman PO. 27 Trans.</p>
        </div>
        <a href="{{ route('admin.articles.create') }}" class="btn btn-orange fw-semibold px-3">
            + Tambah Artikel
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
            <form method="GET" action="{{ route('admin.articles.index') }}" class="row g-2 mb-4">
                <div class="col-12 col-md-5">
                    <input type="text" name="search" value="{{ $search }}" class="form-control bg-dark text-white border-secondary" placeholder="Cari judul, kategori, atau isi artikel...">
                </div>
                <div class="col-auto">
                    <button type="submit" class="btn btn-orange fw-semibold px-4">Cari</button>
                </div>
                @if ($search !== '')
                    <div class="col-auto">
                        <a href="{{ route('admin.articles.index') }}" class="btn btn-outline-light">Reset</a>
                    </div>
                @endif
            </form>

            <div class="table-responsive">
                <table class="table table-dark table-bordered table-hover align-middle mb-0">
                    <thead>
                        <tr>
                            <th width="55" class="text-center">No</th>
                            <th width="95" class="text-center">Gambar</th>
                            <th>Judul</th>
                            <th width="140">Kategori</th>
                            <th>Ringkasan</th>
                            <th width="110" class="text-center">Status</th>
                            <th width="150" class="text-center">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($articles as $index => $article)
                            <tr>
                                <td class="text-center">{{ $articles->firstItem() + $index }}</td>
                                <td class="text-center">
                                    @if ($article->image)
                                        <img src="{{ asset('storage/' . $article->image) }}" alt="{{ $article->title }}" class="rounded" style="width: 68px; height: 44px; object-fit: cover;">
                                    @else
                                        <span class="badge bg-secondary">No Img</span>
                                    @endif
                                </td>
                                <td class="fw-semibold text-white">{{ $article->title }}</td>
                                <td><span class="badge bg-dark border border-secondary text-warning">{{ $article->category }}</span></td>
                                <td class="text-secondary small">{{ \Illuminate\Support\Str::limit($article->summary ?: strip_tags($article->content), 80) }}</td>
                                <td class="text-center">
                                    <span class="badge {{ $article->status === 'Published' ? 'bg-success' : 'bg-secondary' }}">{{ $article->status }}</span>
                                </td>
                                <td class="text-center">
                                    <a href="{{ route('admin.articles.edit', $article) }}" class="btn btn-sm btn-warning fw-semibold me-1">Edit</a>
                                    <form action="{{ route('admin.articles.destroy', $article) }}" method="POST" class="d-inline" onsubmit="return confirm('Hapus artikel ini?');">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="btn btn-sm btn-danger fw-semibold">Hapus</button>
                                    </form>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="7" class="text-center py-4 text-secondary">Belum ada data artikel/berita.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            <div class="mt-3">
                {{ $articles->links('pagination::bootstrap-5') }}
            </div>
        </div>
    </div>
</div>
@endsection