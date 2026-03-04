@extends('layouts.app')

@section('content')
<div class="container">
    <h2>Edit Payment Method</h2>

    <form action="{{ route('payment-methods.update', $payment_method) }}" method="POST">
        @csrf
        @method('PUT')

        <div class="mb-3">
            <label>Nama Payment</label>
            <input type="text" name="name" 
                   value="{{ $payment_method->name }}" 
                   class="form-control" required>
        </div>

        <div class="mb-3">
            <label>Nomor Rekening</label>
            <input type="text" name="account_number" 
                   value="{{ $payment_method->account_number }}" 
                   class="form-control" required>
        </div>

        <div class="mb-3">
            <label>Atas Nama</label>
            <input type="text" name="account_name" 
                   value="{{ $payment_method->account_name }}" 
                   class="form-control" required>
        </div>

        <div class="mb-3">
            <label>Tipe</label>
            <select name="type" class="form-control" required>
                <option value="bank" {{ $payment_method->type == 'bank' ? 'selected' : '' }}>Bank</option>
                <option value="ewallet" {{ $payment_method->type == 'ewallet' ? 'selected' : '' }}>E-Wallet</option>
                <option value="cash" {{ $payment_method->type == 'cash' ? 'selected' : '' }}>Cash</option>
            </select>
        </div>

        <div class="mb-3 form-check">
            <input type="checkbox" name="is_active" 
                   class="form-check-input"
                   {{ $payment_method->is_active ? 'checked' : '' }}>
            <label class="form-check-label">Aktif</label>
        </div>

        <button type="submit" class="btn btn-primary">Update</button>
        <a href="{{ route('payment-methods.index') }}" class="btn btn-secondary">Kembali</a>
    </form>
</div>
@endsection