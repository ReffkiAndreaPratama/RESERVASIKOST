@extends('layouts.admin')

@section('content')
<div class="container-fluid pt-4 px-4">
    <div class="row g-4">
        <div class="col-12">
            <div class="bg-light rounded shadow-sm p-4">
                <div class="d-flex justify-content-between align-items-center mb-4 border-bottom pb-2">
                    <h5 class="text-primary mb-0">
                        <i class="fa fa-calendar-alt me-2"></i> Edit Reservasi
                    </h5>
                    <a href="{{ route('admin.reservasi.index') }}" class="btn btn-secondary btn-sm">
                        <i class="fa fa-arrow-left me-1"></i> Kembali
                    </a>
                </div>

                {{-- Notifikasi sukses --}}
                @if(session('success'))
                    <div class="alert alert-success alert-dismissible fade show" role="alert">
                        <i class="fa fa-check-circle me-2"></i> {{ session('success') }}
                        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                    </div>
                @endif

                {{-- Form Edit --}}
                <form action="{{ route('admin.reservasi.update', $reservasi->id) }}" method="POST">
                    @csrf
                    @method('PUT')

                    <div class="mb-3">
                        <label for="user_id" class="form-label">Nama User</label>
                        <select name="user_id" id="user_id" class="form-select" required>
                            <option value="" disabled>-- Pilih User --</option>
                            @foreach($users as $user)
                                <option value="{{ $user->id }}" 
                                    {{ $reservasi->user_id == $user->id ? 'selected' : '' }}>
                                    {{ $user->name }}
                                </option>
                            @endforeach
                        </select>
                    </div>

                    <div class="mb-3">
                        <label for="kamar_id" class="form-label">Nama Kamar</label>
                        <select name="kamar_id" id="kamar_id" class="form-select" required>
                            <option value="" disabled>-- Pilih Kamar --</option>
                            @foreach($kamar as $item)
                                <option value="{{ $item->id }}" 
                                    {{ $reservasi->kamar_id == $item->id ? 'selected' : '' }}>
                                    {{ $item->nama_kamar }} - 
                                    {{ $item->status == 'tersedia' ? 'Tersedia' : 'Terisi' }}
                                </option>
                            @endforeach
                        </select>
                    </div>

                    <div class="mb-3">
                        <label for="tanggal_reservasi" class="form-label">Tanggal Reservasi</label>
                        <input type="date" name="tanggal_reservasi" id="tanggal_reservasi" 
                               class="form-control" 
                               value="{{ $reservasi->tanggal_reservasi->format('Y-m-d') }}" required>
                    </div>

                    <div class="mb-3">
                        <label for="status_reservasi" class="form-label">Status Reservasi</label>
                        <select name="status_reservasi" id="status_reservasi" class="form-select" required>
                            <option value="pending" {{ $reservasi->status_reservasi == 'pending' ? 'selected' : '' }}>Pending</option>
                            <option value="selesai" {{ $reservasi->status_reservasi == 'selesai' ? 'selected' : '' }}>Selesai</option>
                            <option value="batal" {{ $reservasi->status_reservasi == 'batal' ? 'selected' : '' }}>Batal</option>
                        </select>
                    </div>

                    <button type="submit" class="btn btn-primary">
                        <i class="fa fa-save me-1"></i> Update Reservasi
                    </button>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection
