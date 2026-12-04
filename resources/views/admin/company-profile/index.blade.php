@extends('admin.template')

@section('title', 'Profil Perusahaan - Admin 27 Trans')

@section('content')
<div class="container-fluid p-0">
    <div class="mb-4">
        <h3 class="fw-bold text-white mb-1">Profil Perusahaan PO. 27 Trans</h3>
        <p class="text-secondary mb-0">Kelola informasi identitas, visi misi, dan kontak resmi perusahaan.</p>
    </div>

    @if (session('success'))
        <div class="alert alert-success alert-dismissible fade show" role="alert">
            {{ session('success') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    @endif

    <div class="card admin-card shadow-sm">
        <div class="card-body p-4">
            <form action="{{ route('admin.company-profile.update') }}" method="POST" enctype="multipart/form-data">
                @csrf
                @method('PUT')
                <div class="row g-3">
                    <div class="col-md-6">
                        <label class="form-label text-white">Nama Perusahaan</label>
                        <input type="text" name="company_name" value="{{ old('company_name', $profile->company_name) }}" class="form-control bg-dark text-white border-secondary" required>
                    </div>
                    <div class="col-md-6">
                        <label class="form-label text-white">Tagline</label>
                        <input type="text" name="tagline" value="{{ old('tagline', $profile->tagline) }}" class="form-control bg-dark text-white border-secondary">
                    </div>
                    <div class="col-md-4">
                        <label class="form-label text-white">Telepon / WhatsApp</label>
                        <input type="text" name="phone" value="{{ old('phone', $profile->phone) }}" class="form-control bg-dark text-white border-secondary">
                    </div>
                    <div class="col-md-4">
                        <label class="form-label text-white">Email Resmi</label>
                        <input type="email" name="email" value="{{ old('email', $profile->email) }}" class="form-control bg-dark text-white border-secondary">
                    </div>
                    <div class="col-md-4">
                        <label class="form-label text-white">Logo Perusahaan</label>
                        <input type="file" name="logo" accept="image/*" class="form-control bg-dark text-white border-secondary">
                    </div>
                    <div class="col-12">
                        <label class="form-label text-white">Alamat Kantor / Pool</label>
                        <input type="text" name="address" value="{{ old('address', $profile->address) }}" class="form-control bg-dark text-white border-secondary">
                    </div>
                    <div class="col-12">
                        <label class="form-label text-white">Tentang Perusahaan</label>
                        <textarea name="about" rows="3" class="form-control bg-dark text-white border-secondary">{{ old('about', $profile->about) }}</textarea>
                    </div>
                    <div class="col-md-6">
                        <label class="form-label text-white">Visi</label>
                        <textarea name="vision" rows="3" class="form-control bg-dark text-white border-secondary">{{ old('vision', $profile->vision) }}</textarea>
                    </div>
                    <div class="col-md-6">
                        <label class="form-label text-white">Misi</label>
                        <textarea name="mission" rows="3" class="form-control bg-dark text-white border-secondary">{{ old('mission', $profile->mission) }}</textarea>
                    </div>
                </div>

                @if ($profile->logo)
                    <div class="mt-3">
                        <img src="{{ asset('storage/' . $profile->logo) }}" alt="Logo" class="rounded" style="height: 56px;">
                    </div>
                @endif

                <div class="mt-4">
                    <button type="submit" class="btn btn-orange fw-semibold px-4">Simpan Profil Perusahaan</button>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection