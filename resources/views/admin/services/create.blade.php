@extends('admin.template')

@section('title', 'Tambah Layanan - Admin 27 Trans')

@section('content')
<div class="container-fluid p-0">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h3 class="fw-bold text-white mb-0">Tambah Produk / Layanan</h3>
        <a href="{{ route('admin.services.index') }}" class="btn btn-outline-light btn-sm">Kembali</a>
    </div>

    <div class="card admin-card shadow-sm">
        <div class="card-body p-4">
            <form action="{{ route('admin.services.store') }}" method="POST" enctype="multipart/form-data">
                @csrf
                <div class="row g-3">
                    <div class="col-md-6">
                        <label class="form-label text-white">Nama Produk / Layanan</label>
                        <input type="text" name="name" value="{{ old('name') }}" class="form-control bg-dark text-white border-secondary" required>
                    </div>
                    <div class="col-md-3">
                        <label class="form-label text-white">Jenis Layanan</label>
                        <input type="text" name="service_type" value="{{ old('service_type', 'Layanan Bus AKAP') }}" class="form-control bg-dark text-white border-secondary" required>
                    </div>
                    <div class="col-md-3">
                        <label class="form-label text-white">Harga / Tarif (Rp)</label>
                        <input type="number" name="price" value="{{ old('price') }}" class="form-control bg-dark text-white border-secondary">
                    </div>
                    <div class="col-md-8">
                        <label class="form-label text-white">Fasilitas Utama</label>
                        <input type="text" name="facilities" value="{{ old('facilities') }}" class="form-control bg-dark text-white border-secondary">
                    </div>
                    <div class="col-md-4">
                        <label class="form-label text-white">Status</label>
                        <select name="status" class="form-select bg-dark text-white border-secondary" required>
                            <option value="Aktif" @selected(old('status') === 'Aktif')>Aktif</option>
                            <option value="Nonaktif" @selected(old('status') === 'Nonaktif')>Nonaktif</option>
                        </select>
                    </div>
                    <div class="col-12">
                        <label class="form-label text-white">Deskripsi</label>
                        <textarea name="description" rows="4" class="form-control bg-dark text-white border-secondary">{{ old('description') }}</textarea>
                    </div>
                    <div class="col-12">
                        <label class="form-label text-white">Gambar</label>
                        <input type="file" name="image" accept="image/*" class="form-control bg-dark text-white border-secondary">
                    </div>
                </div>
                <div class="mt-4">
                    <button type="submit" class="btn btn-orange fw-semibold px-4">Simpan Layanan</button>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection