@extends('layouts.admin')

@section('content')
<!-- Konten Dashboard -->
<div class="container-fluid pt-4 px-4">
    <div class="row g-4">
        <div class="col-12">
            <div class="bg-light rounded shadow-sm p-4">
                <div class="d-flex justify-content-between align-items-center mb-4 border-bottom pb-2">
                    <h5 class="text-primary mb-0">
                        <i class="fa fa-bed me-2"></i> Daftar Kamar
                    </h5>
                    <a href="{{ route('admin.kamar.create') }}" class="btn btn-primary btn-sm">
                        <i class="fa fa-plus me-1"></i> Tambah Kamar
                    </a>
                </div>

                {{-- Notifikasi sukses --}}
                @if(session('success'))
                    <div class="alert alert-success alert-dismissible fade show" role="alert">
                        <i class="fa fa-check-circle me-2"></i> {{ session('success') }}
                        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                    </div>
                @endif

                {{-- Tabel Data --}}
                <div class="table-responsive">
                    <table class="table table-hover align-middle text-center mb-0">
                        <thead class="bg-primary text-white">
                            <tr>
                                <th>#</th>
                                <th>Nama Kamar</th>
                                <th>Harga</th>
                                <th>Fasilitas</th>
                                <th>Kapasitas</th>
                                <th>Keterangan</th>
                                <th>Status</th>
                                <th>Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse ($kamar as $index => $item)
                                <tr>
                                    <td>{{ $index + 1 }}</td>
                                    <td class="fw-semibold text-start ps-3">{{ $item->nama_kamar }}</td>
                                    <td>Rp {{ number_format($item->harga, 0, ',', '.') }}</td>
                                    <td>{{ $item->fasilitas }}</td>
                                    <td>{{ $item->kapasitas }}</td>
                                    <td>{{ $item->keterangan }}</td>
                                    <td>
                                        @if($item->status == 'tersedia')
                                            <span class="badge bg-success px-3 py-2"><i class="fa fa-check me-1"></i> Tersedia</span>
                                        @else
                                            <span class="badge bg-danger px-3 py-2"><i class="fa fa-times me-1"></i> Terisi</span>
                                        @endif
                                    </td>
                                    <td>
                                        <div class="d-flex justify-content-center">
                                            <a href="{{ route('admin.kamar.edit', $item->id) }}" class="btn btn-warning btn-sm me-2">
                                                <i class="fa fa-edit"></i>
                                            </a>
                                            <form action="{{ route('admin.kamar.destroy', $item->id) }}" method="POST" onsubmit="return confirm('Yakin ingin menghapus kamar ini?');">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit" class="btn btn-danger btn-sm">
                                                    <i class="fa fa-trash"></i>
                                                </button>
                                            </form>
                                        </div>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="8" class="text-muted py-3">
                                        <i class="fa fa-info-circle me-1"></i> Belum ada data kamar.
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>

            </div>
        </div>
    </div>
</div>
<!-- /Konten Dashboard -->
@endsection
