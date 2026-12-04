@extends('admin.template')

@section('title', 'Edit Foto Galeri - Admin 27 Trans')

@section('content')
<div class="container-fluid p-0">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h3 class="fw-bold text-white mb-0">Edit Foto Galeri</h3>
        <a href="{{ route('admin.galleries.index') }}" class="btn btn-outline-light btn-sm">Kembali</a>
    </div>

    <div class="card admin-card shadow-sm">
        <div class="card-body p-4">
            <form action="{{ route('admin.galleries.update', $gallery) }}" method="POST" enctype="multipart/form-data">
                @csrf
                @method('PUT')
                <div class="row g-3">
                    <div class="col-md-6">
                        <label class="form-label text-white">Judul Foto</label>
                        <input type="text" name="title" value="{{ old('title', $gallery->title) }}" class="form-control bg-dark text-white border-secondary" required>
                    </div>
                    <div class="col-md-3">
                        <label class="form-label text-white">Kategori</label>
                        <input type="text" name="category" value="{{ old('category', $gallery->category) }}" class="form-control bg-dark text-white border-secondary" required>
                    </div>
                    <div class="col-md-3">
                        <label class="form-label text-white">Status</label>
                        <select name="status" class="form-select bg-dark text-white border-secondary" required>
                            <option value="Tampil" @selected(old('status', $gallery->status) === 'Tampil')>Tampil</option>
                            <option value="Sembunyi" @selected(old('status', $gallery->status) === 'Sembunyi')>Sembunyi</option>
                        </select>
                    </div>
                    <div class="col-12">
                        <label class="form-label text-white">Keterangan / Caption</label>
                        <textarea name="caption" rows="3" class="form-control bg-dark text-white border-secondary">{{ old('caption', $gallery->caption) }}</textarea>
                    </div>
                    <div class="col-12">
                        <label class="form-label text-white">Ganti Foto</label>
                        <input type="file" name="image" accept="image/*" class="form-control bg-dark text-white border-secondary">
                        <img src="{{ asset('storage/' . $gallery->image) }}" alt="{{ $gallery->title }}" class="mt-2 rounded" style="height: 64px;">
                    </div>
                </div>
                <div class="mt-4">
                    <button type="submit" class="btn btn-orange fw-semibold px-4">Update Foto</button>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection