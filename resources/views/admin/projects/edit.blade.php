@extends('admin.template')

@section('title', 'Edit Project 27 Trans - Admin')

@section('content')
<div class="container-fluid p-0">
    <div class="card admin-card shadow-sm">
        <div class="card-body p-4 p-md-5">
            <h3 class="fw-bold text-white mb-4">Edit Project / Konten 27 Trans</h3>

            @if ($errors->any())
                <div class="alert alert-danger">
                    <ul class="mb-0 small">
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <form action="{{ route('admin.projects.update', $project->id) }}" method="POST" enctype="multipart/form-data">
                @csrf
                @method('PUT')

                <div class="row g-3 mb-3">
                    <div class="col-12 col-md-6">
                        <label for="title" class="form-label text-white fw-semibold">Nama Project / Konten</label>
                        <input type="text"
                               id="title"
                               name="title"
                               value="{{ old('title', $project->title) }}"
                               class="form-control bg-dark text-white border-secondary"
                               required>
                    </div>

                    <div class="col-12 col-md-6">
                        <label for="technology" class="form-label text-white fw-semibold">Kategori / Layanan</label>
                        <input type="text"
                               id="technology"
                               name="technology"
                               value="{{ old('technology', $project->technology) }}"
                               class="form-control bg-dark text-white border-secondary">
                    </div>
                </div>

                <div class="row g-3 mb-3">
                    <div class="col-12 col-md-6">
                        <label for="status" class="form-label text-white fw-semibold">Status</label>
                        <select id="status" name="status" class="form-select bg-dark text-white border-secondary" required>
                            <option value="Aktif" {{ old('status', $project->status) === 'Aktif' ? 'selected' : '' }}>Aktif</option>
                            <option value="Selesai" {{ old('status', $project->status) === 'Selesai' ? 'selected' : '' }}>Selesai</option>
                            <option value="Proses" {{ old('status', $project->status) === 'Proses' ? 'selected' : '' }}>Proses</option>
                        </select>
                    </div>

                    <div class="col-12 col-md-6">
                        <label for="image" class="form-label text-white fw-semibold">Image (Opsional)</label>
                        <input type="file"
                               id="image"
                               name="image"
                               accept="image/*"
                               class="form-control bg-dark text-white border-secondary">
                        @if ($project->image)
                            <div class="mt-2">
                                <img src="{{ asset('storage/' . $project->image) }}"
                                     alt="{{ $project->title }}"
                                     class="rounded"
                                     style="height: 54px;">
                            </div>
                        @endif
                    </div>
                </div>

                <div class="mb-4">
                    <label for="description" class="form-label text-white fw-semibold">Description</label>
                    <textarea id="description"
                              name="description"
                              rows="4"
                              class="form-control bg-dark text-white border-secondary">{{ old('description', $project->description) }}</textarea>
                </div>

                <div class="d-flex gap-2">
                    <button type="submit" class="btn btn-orange fw-semibold px-4">Ubah</button>
                    <a href="{{ route('admin.projects.index') }}" class="btn btn-danger fw-semibold px-4">Batal</a>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection