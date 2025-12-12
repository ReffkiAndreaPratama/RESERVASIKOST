@extends('layouts.app')

@section('content')
<div class="container-fluid pt-4 px-4">
    <div class="row g-4">
        <div class="col-12">
            <div class="bg-light rounded shadow-sm p-4">
                <div class="d-flex justify-content-between align-items-center mb-4 border-bottom pb-2">
                    <h5 class="text-primary mb-0">
                        <i class="fa fa-calendar-plus me-2"></i> Buat Reservasi
                    </h5>
                    <a href="{{ route('reservasi.index') }}" class="btn btn-secondary btn-sm">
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

                {{-- Notifikasi error validasi --}}
                @if ($errors->any())
                    <div class="alert alert-danger">
                        <ul class="mb-0">
                            @foreach ($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif

                {{-- Form Reservasi --}}
                <form action="{{ route('reservasi.store') }}" method="POST">
                    @csrf
                    <input type="hidden" name="kamar_id" value="{{ $kamar->id }}">

                    <div class="mb-3">
                        <label class="form-label fw-semibold">Nama Kamar</label>
                        <input type="text" class="form-control" value="{{ $kamar->nama_kamar }}" readonly>
                    </div>

                    <div class="mb-3">
                        <label for="tanggal_reservasi" class="form-label fw-semibold">Tanggal Reservasi</label>
                        <input type="date" name="tanggal_reservasi" id="tanggal_reservasi"
                               class="form-control @error('tanggal_reservasi') is-invalid @enderror"
                               value="{{ old('tanggal_reservasi', date('Y-m-d')) }}" required>
                        @error('tanggal_reservasi')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="mb-3">
                        <label for="tanggal_mulai" class="form-label fw-semibold">Tanggal Check-in</label>
                        <input type="date" name="tanggal_mulai" id="tanggal_mulai"
                               class="form-control @error('tanggal_mulai') is-invalid @enderror"
                               value="{{ old('tanggal_mulai') }}" required>
                        @error('tanggal_mulai')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="mb-3">
                        <label for="tanggal_selesai" class="form-label fw-semibold">Tanggal Check-out</label>
                        <input type="date" name="tanggal_selesai" id="tanggal_selesai"
                               class="form-control @error('tanggal_selesai') is-invalid @enderror"
                               value="{{ old('tanggal_selesai') }}" required>
                        @error('tanggal_selesai')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="text-end">
                        <button type="submit" class="btn btn-primary">
                            <i class="fa fa-save me-1"></i> Konfirmasi Reservasi
                        </button>
                    </div>
                </form>

            </div>
        </div>
    </div>
</div>
@endsection
