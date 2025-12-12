@extends('layouts.admin')

@section('content')
<!-- Konten Reservasi -->
<div class="container-fluid pt-4 px-4">
    <div class="row g-4">
        <div class="col-12">
            <div class="bg-light rounded shadow-sm p-4">
                <div class="d-flex justify-content-between align-items-center mb-4 border-bottom pb-2">
                    <h5 class="text-primary mb-0">
                        <i class="fa fa-calendar-check me-2"></i> Daftar Reservasi
                    </h5>
                    <a href="{{ route('admin.reservasi.create') }}" class="btn btn-primary btn-sm">
                        <i class="fa fa-plus me-1"></i> Tambah Reservasi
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
                                <th>Nama User</th>
                                <th>Kamar</th>
                                <th>Tanggal Reservasi</th>
                                <th>Status</th>
                                <th>Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse ($reservasi as $index => $item)
                                <tr>
                                    <td>{{ $index + 1 }}</td>
                                    <td class="fw-semibold text-start ps-3">{{ $item->user->name }}</td>
                                    <td>{{ $item->kamar->nama_kamar }}</td>
                                    <td>{{ \Carbon\Carbon::parse($item->tanggal_reservasi)->format('d-m-Y') }}</td>
                                    <td>
                                        @if($item->status_reservasi == 'pending')
                                            <span class="badge bg-warning px-3 py-2"><i class="fa fa-hourglass-half me-1"></i> Pending</span>
                                        @elseif($item->status_reservasi == 'selesai')
                                            <span class="badge bg-success px-3 py-2"><i class="fa fa-check me-1"></i> Selesai</span>
                                        @else
                                            <span class="badge bg-danger px-3 py-2"><i class="fa fa-times me-1"></i> Batal</span>
                                        @endif
                                    </td>
                                    <td>
                                        <div class="d-flex justify-content-center">
                                            <a href="{{ route('admin.reservasi.edit', $item->id) }}" class="btn btn-warning btn-sm me-2">
                                                <i class="fa fa-edit"></i>
                                            </a>
                                            <form action="{{ route('admin.reservasi.destroy', $item->id) }}" method="POST" onsubmit="return confirm('Yakin ingin menghapus reservasi ini?');">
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
                                    <td colspan="6" class="text-muted py-3">
                                        <i class="fa fa-info-circle me-1"></i> Belum ada data reservasi.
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
<!-- /Konten Reservasi -->
@endsection
