@extends('layouts.app')

@section('content')
<div class="container">
    <h2>Tambah Payment Method</h2>

    <form action="{{ route('payment-methods.store') }}" method="POST">
        @csrf

        <div class="mb-3">
            <label>Nama Payment</label>
            <input type="text" name="name" class="form-control" required>
        </div>

        <div class="mb-3">
            <label>Nomor Rekening</label>
            <input type="text" name="account_number" class="form-control" required>
        </div>

        <div class="mb-3">
            <label>Atas Nama</label>
            <input type="text" name="account_name" class="form-control" required>
        </div>

        <div class="mb-3">
            <label>Tipe</label>
            <select name="type" class="form-control" required>
                <option value="">-- Pilih Tipe --</option>
                <option value="bank">Bank</option>
                <option value="ewallet">E-Wallet</option>
                <option value="cash">Cash</option>
            </select>
        </div>

        <div class="mb-3 form-check">
            <input type="checkbox" name="is_active" class="form-check-input" checked>
            <label class="form-check-label">Aktif</label>
        </div>

        <button type="submit" class="btn btn-primary">Simpan</button>
        <a href="{{ route('payment-methods.index') }}" class="btn btn-secondary">Kembali</a>
    </form>
</div>
@endsection