@extends('layouts.app')

@section('content')
<div class="container-fluid pt-4 px-4">
    <div class="row g-4">
        <!-- Daftar Kamar -->
        <div class="col-12">
            <div class="bg-light rounded shadow-sm p-4">
                <div class="d-flex justify-content-between align-items-center mb-4 border-bottom pb-2">
                    <h5 class="text-primary mb-0">
                        <i class="fa fa-bed me-2"></i> Kamar
                    </h5>
                </div>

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
                            @forelse ($kamars as $index => $item)
                                <tr>
                                    <td>{{ $index + 1 }}</td>
                                    <td class="fw-semibold text-start ps-3">{{ $item->nama_kamar }}</td>
                                    <td>Rp {{ number_format($item->harga, 0, ',', '.') }}</td>
                                    <td>{{ $item->fasilitas }}</td>
                                    <td>{{ $item->kapasitas }}</td>
                                    <td>{{ $item->keterangan }}</td>
                                    <td>
                                        @if($item->status == 'tersedia')
                                            <span class="badge bg-success px-3 py-2">Tersedia</span>
                                        @else
                                            <span class="badge bg-danger px-3 py-2">Terisi</span>
                                        @endif
                                    </td>
                                    <td>
                                        @if($item->status == 'tersedia')
                                            <a href="{{ route('reservasi.create', $item->id) }}" class="btn btn-primary btn-sm">
                                                <i class="fa fa-plus me-1"></i> Reservasi
                                            </a>
                                        @else
                                            <span class="text-muted">Tidak tersedia</span>
                                        @endif
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="8" class="text-muted py-3">Belum ada data kamar.</td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
