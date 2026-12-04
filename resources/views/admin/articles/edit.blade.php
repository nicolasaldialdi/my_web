@extends('admin.template')

@section('title', 'Edit Artikel - Admin 27 Trans')

@section('content')
<div class="container-fluid p-0">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h3 class="fw-bold text-white mb-0">Edit Artikel / Berita</h3>
        <a href="{{ route('admin.articles.index') }}" class="btn btn-outline-light btn-sm">Kembali</a>
    </div>

    <div class="card admin-card shadow-sm">
        <div class="card-body p-4">
            <form action="{{ route('admin.articles.update', $article) }}" method="POST" enctype="multipart/form-data">
                @csrf
                @method('PUT')
                <div class="row g-3">
                    <div class="col-md-8">
                        <label class="form-label text-white">Judul Artikel</label>
                        <input type="text" name="title" value="{{ old('title', $article->title) }}" class="form-control bg-dark text-white border-secondary" required>
                    </div>
                    <div class="col-md-4">
                        <label class="form-label text-white">Kategori</label>
                        <input type="text" name="category" value="{{ old('category', $article->category) }}" class="form-control bg-dark text-white border-secondary" required>
                    </div>
                    <div class="col-md-8">
                        <label class="form-label text-white">Ringkasan Singkat</label>
                        <input type="text" name="summary" value="{{ old('summary', $article->summary) }}" class="form-control bg-dark text-white border-secondary">
                    </div>
                    <div class="col-md-4">
                        <label class="form-label text-white">Status</label>
                        <select name="status" class="form-select bg-dark text-white border-secondary" required>
                            <option value="Published" @selected(old('status', $article->status) === 'Published')>Published</option>
                            <option value="Draft" @selected(old('status', $article->status) === 'Draft')>Draft</option>
                        </select>
                    </div>
                    <div class="col-12">
                        <label class="form-label text-white">Isi Konten</label>
                        <textarea name="content" rows="5" class="form-control bg-dark text-white border-secondary" required>{{ old('content', $article->content) }}</textarea>
                    </div>
                    <div class="col-12">
                        <label class="form-label text-white">Ganti Gambar</label>
                        <input type="file" name="image" accept="image/*" class="form-control bg-dark text-white border-secondary">
                        @if ($article->image)
                            <img src="{{ asset('storage/' . $article->image) }}" alt="{{ $article->title }}" class="mt-2 rounded" style="height: 64px;">
                        @endif
                    </div>
                </div>
                <div class="mt-4">
                    <button type="submit" class="btn btn-orange fw-semibold px-4">Update Artikel</button>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection