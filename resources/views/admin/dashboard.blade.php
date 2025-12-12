@extends('layouts.admin')

@section('content')
<div class="container-fluid pt-4 px-4">
    <div class="row g-4">
        <!-- Total Kamar -->
        <div class="col-sm-6 col-xl-3">
            <div class="bg-light rounded d-flex align-items-center justify-content-between p-4">
                <i class="fa fa-bed fa-3x text-primary"></i>
                <div class="ms-3">
                    <p class="mb-2">Total Kamar</p>
                    <h6 class="mb-0">{{ $totalKamar }}</h6>
                </div>
            </div>
        </div>
        <!-- Kamar Tersedia -->
        <div class="col-sm-6 col-xl-3">
            <div class="bg-light rounded d-flex align-items-center justify-content-between p-4">
                <i class="fa fa-door-open fa-3x text-success"></i>
                <div class="ms-3">
                    <p class="mb-2">Kamar Tersedia</p>
                    <h6 class="mb-0">{{ $kamarTersedia }}</h6>
                </div>
            </div>
        </div>
        <!-- Kamar Terisi -->
        <div class="col-sm-6 col-xl-3">
            <div class="bg-light rounded d-flex align-items-center justify-content-between p-4">
                <i class="fa fa-times fa-3x text-danger"></i>
                <div class="ms-3">
                    <p class="mb-2">Kamar Terisi</p>
                    <h6 class="mb-0">{{ $kamarTerisi }}</h6>
                </div>
            </div>
        </div>
        <!-- Total Reservasi -->
        <div class="col-sm-6 col-xl-3">
            <div class="bg-light rounded d-flex align-items-center justify-content-between p-4">
                <i class="fa fa-calendar-check fa-3x text-warning"></i>
                <div class="ms-3">
                    <p class="mb-2">Total Reservasi</p>
                    <h6 class="mb-0">{{ $totalReservasi }}</h6>
                </div>
            </div>
        </div>
    </div>

    <!-- Statistik Reservasi -->
    <div class="row g-4 mt-4">
        <div class="col-sm-4">
            <div class="bg-light rounded p-4 text-center">
                <h6>Pending</h6>
                <p class="mb-0">{{ $reservasiPending }}</p>
            </div>
        </div>
        <div class="col-sm-4">
            <div class="bg-light rounded p-4 text-center">
                <h6>Selesai</h6>
                <p class="mb-0">{{ $reservasiSelesai }}</p>
            </div>
        </div>
        <div class="col-sm-4">
            <div class="bg-light rounded p-4 text-center">
                <h6>Batal</h6>
                <p class="mb-0">{{ $reservasiBatal }}</p>
            </div>
        </div>
    </div>

    <!-- 5 Reservasi Terbaru -->
    <div class="mt-5">
        <h5 class="mb-3">5 Reservasi Terbaru</h5>
        <div class="table-responsive">
            <table class="table table-bordered table-striped align-middle">
                <thead class="table-dark text-center">
                    <tr>
                        <th>User</th>
                        <th>Kamar</th>
                        <th>Tanggal Reservasi</th>
                        <th>Status</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($recentReservasi as $res)
                        <tr class="text-center">
                            <td>{{ $res->user->name }}</td>
                            <td>{{ $res->kamar->nama_kamar }}</td>
                            <td>{{ \Carbon\Carbon::parse($res->tanggal_reservasi)->format('d M Y') }}</td>
                            <td>
                                @if($res->status_reservasi == 'pending')
                                    <span class="badge bg-warning">Pending</span>
                                @elseif($res->status_reservasi == 'selesai')
                                    <span class="badge bg-success">Selesai</span>
                                @else
                                    <span class="badge bg-danger">Batal</span>
                                @endif
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="4" class="text-center text-muted py-3">
                                Belum ada reservasi.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection
