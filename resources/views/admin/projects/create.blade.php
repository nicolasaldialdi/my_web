@extends('admin.template')

@section('title', 'Tambah Project 27 Trans - Admin')

@section('content')
<div class="container-fluid p-0">
    <div class="card admin-card shadow-sm">
        <div class="card-body p-4 p-md-5">
            <h3 class="fw-bold text-white mb-4">Tambah Project / Konten 27 Trans</h3>

            @if ($errors->any())
                <div class="alert alert-danger">
                    <ul class="mb-0 small">
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <form action="{{ route('admin.projects.store') }}" method="POST" enctype="multipart/form-data">
                @csrf

                <div class="row g-3 mb-3">
                    <div class="col-12 col-md-6">
                        <label for="title" class="form-label text-white fw-semibold">Nama Project / Konten</label>
                        <input type="text"
                               id="title"
                               name="title"
                               value="{{ old('title') }}"
                               class="form-control bg-dark text-white border-secondary"
                               placeholder="Contoh: Armada Executive Jetbus 5"
                               required>
                    </div>

                    <div class="col-12 col-md-6">
                        <label for="technology" class="form-label text-white fw-semibold">Kategori / Layanan</label>
                        <input type="text"
                               id="technology"
                               name="technology"
                               value="{{ old('technology') }}"
                               class="form-control bg-dark text-white border-secondary"
                               placeholder="Contoh: AKAP, Pariwisata, Sleeper">
                    </div>
                </div>

                <div class="row g-3 mb-3">
                    <div class="col-12 col-md-6">
                        <label for="status" class="form-label text-white fw-semibold">Status</label>
                        <select id="status" name="status" class="form-select bg-dark text-white border-secondary" required>
                            <option value="">Pilih Status</option>
                            <option value="Aktif" {{ old('status') === 'Aktif' ? 'selected' : '' }}>Aktif</option>
                            <option value="Selesai" {{ old('status') === 'Selesai' ? 'selected' : '' }}>Selesai</option>
                            <option value="Proses" {{ old('status') === 'Proses' ? 'selected' : '' }}>Proses</option>
                        </select>
                    </div>

                    <div class="col-12 col-md-6">
                        <label for="image" class="form-label text-white fw-semibold">Image</label>
                        <input type="file"
                               id="image"
                               name="image"
                               accept="image/*"
                               class="form-control bg-dark text-white border-secondary">
                    </div>
                </div>

                <div class="mb-4">
                    <label for="description" class="form-label text-white fw-semibold">Description</label>
                    <textarea id="description"
                              name="description"
                              rows="4"
                              class="form-control bg-dark text-white border-secondary"
                              placeholder="Tulis detail layanan, rute, atau deskripsi konten PO. 27 Trans...">{{ old('description') }}</textarea>
                </div>

                <div class="d-flex gap-2">
                    <button type="submit" class="btn btn-orange fw-semibold px-4">Simpan</button>
                    <a href="{{ route('admin.projects.index') }}" class="btn btn-danger fw-semibold px-4">Batal</a>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection