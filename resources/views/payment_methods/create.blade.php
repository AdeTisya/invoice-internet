@extends('layouts.app')

@section('title', 'Tambah Payment Method')

@section('content')
<div class="card">
    <div class="card-header d-flex justify-content-between align-items-center">
        <span>
            <i class="bi bi-credit-card me-2"></i>
            Tambah Payment Method
        </span>
        <a href="{{ route('payment-methods.index') }}" class="btn btn-sm btn-secondary">
            <i class="bi bi-arrow-left"></i> Kembali
        </a>
    </div>

    <div class="card-body">
        <form action="{{ route('payment-methods.store') }}" method="POST">
            @csrf

            <div class="row">
                <!-- Nama Payment -->
                <div class="col-md-6 mb-3">
                    <label class="form-label">Nama Payment</label>
                    <input type="text" name="name" 
                           class="form-control @error('name') is-invalid @enderror"
                           value="{{ old('name') }}" required>
                    @error('name')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <!-- Tipe -->
                <div class="col-md-6 mb-3">
                    <label class="form-label">Tipe</label>
                    <select name="type" 
                            class="form-select @error('type') is-invalid @enderror" required>
                        <option value="">-- Pilih Tipe --</option>
                        <option value="bank">Bank</option>
                        <option value="ewallet">E-Wallet</option>
                        <option value="cash">Cash</option>
                    </select>
                    @error('type')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <!-- Nomor Rekening -->
                <div class="col-md-6 mb-3">
                    <label class="form-label">Nomor Rekening / No Akun</label>
                    <input type="text" name="account_number" 
                           class="form-control @error('account_number') is-invalid @enderror"
                           value="{{ old('account_number') }}" required>
                    @error('account_number')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <!-- Atas Nama -->
                <div class="col-md-6 mb-3">
                    <label class="form-label">Atas Nama</label>
                    <input type="text" name="account_name" 
                           class="form-control @error('account_name') is-invalid @enderror"
                           value="{{ old('account_name') }}" required>
                    @error('account_name')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <!-- Status Aktif -->
                <div class="col-12 mb-3">
                    <div class="form-check">
                        <input type="checkbox" name="is_active" 
                               class="form-check-input" checked>
                        <label class="form-check-label">
                            Aktifkan Payment Method
                        </label>
                    </div>
                </div>
            </div>

            <div class="text-end">
                <button type="submit" class="btn btn-primary">
                    <i class="bi bi-save me-1"></i> Simpan
                </button>
            </div>
        </form>
    </div>
</div>
@endsection