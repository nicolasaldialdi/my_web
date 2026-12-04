@extends('admin.template')

@section('title', 'Produk & Layanan - Admin 27 Trans')

@section('content')
<div class="container-fluid p-0">
    <div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-4">
        <div>
            <h3 class="fw-bold text-white mb-1">Produk & Layanan 27 Trans</h3>
            <p class="text-secondary mb-0">Kelola kelas layanan, paket perjalanan, dan fasilitas PO. 27 Trans.</p>
        </div>
        <a href="{{ route('admin.services.create') }}" class="btn btn-orange fw-semibold px-3">
            + Tambah Layanan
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
            <form method="GET" action="{{ route('admin.services.index') }}" class="row g-2 mb-4">
                <div class="col-12 col-md-5">
                    <input type="text" name="search" value="{{ $search }}" class="form-control bg-dark text-white border-secondary" placeholder="Cari nama layanan, tipe, atau fasilitas...">
                </div>
                <div class="col-auto">
                    <button type="submit" class="btn btn-orange fw-semibold px-4">Cari</button>
                </div>
                @if ($search !== '')
                    <div class="col-auto">
                        <a href="{{ route('admin.services.index') }}" class="btn btn-outline-light">Reset</a>
                    </div>
                @endif
            </form>

            <div class="table-responsive">
                <table class="table table-dark table-bordered table-hover align-middle mb-0">
                    <thead>
                        <tr>
                            <th width="55" class="text-center">No</th>
                            <th>Nama Layanan</th>
                            <th width="160">Jenis</th>
                            <th width="140">Tarif / Harga</th>
                            <th>Fasilitas</th>
                            <th width="110" class="text-center">Status</th>
                            <th width="150" class="text-center">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($services as $index => $service)
                            <tr>
                                <td class="text-center">{{ $services->firstItem() + $index }}</td>
                                <td class="fw-semibold text-white">{{ $service->name }}</td>
                                <td><span class="badge bg-dark border border-secondary text-warning">{{ $service->service_type }}</span></td>
                                <td>{{ $service->price ? 'Rp ' . number_format($service->price, 0, ',', '.') : '-' }}</td>
                                <td class="text-secondary small">{{ \Illuminate\Support\Str::limit($service->facilities ?: $service->description, 75) }}</td>
                                <td class="text-center">
                                    <span class="badge {{ $service->status === 'Aktif' ? 'bg-success' : 'bg-secondary' }}">{{ $service->status }}</span>
                                </td>
                                <td class="text-center">
                                    <a href="{{ route('admin.services.edit', $service) }}" class="btn btn-sm btn-warning fw-semibold me-1">Edit</a>
                                    <form action="{{ route('admin.services.destroy', $service) }}" method="POST" class="d-inline" onsubmit="return confirm('Hapus layanan ini?');">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="btn btn-sm btn-danger fw-semibold">Hapus</button>
                                    </form>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="7" class="text-center py-4 text-secondary">Belum ada data produk/layanan.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            <div class="mt-3">
                {{ $services->links('pagination::bootstrap-5') }}
            </div>
        </div>
    </div>
</div>
@endsection