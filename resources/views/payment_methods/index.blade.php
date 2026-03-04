@extends('layouts.app')

@section('content')
<div class="container">
    <h2>Data Payment Method</h2>

    <a href="{{ route('payment-methods.create') }}" class="btn btn-success mb-3">
        + Tambah Payment Method
    </a>

    @if(session('success'))
        <div class="alert alert-success">
            {{ session('success') }}
        </div>
    @endif

    <table class="table table-bordered">
        <thead>
            <tr>
                <th>No</th>
                <th>Nama</th>
                <th>No Rekening</th>
                <th>Atas Nama</th>
                <th>Tipe</th>
                <th>Status</th>
<th class="text-center">Aksi</th>
            </tr>
        </thead>
        <tbody>
            @foreach($paymentMethods as $index => $payment)
            <tr>
                <td>{{ $index + 1 }}</td>
                <td>{{ $payment->name }}</td>
                <td>{{ $payment->account_number }}</td>
                <td>{{ $payment->account_name }}</td>
                <td>{{ ucfirst($payment->type) }}</td>
                <td>
                    @if($payment->is_active)
                        <span class="badge bg-success">Aktif</span>
                    @else
                        <span class="badge bg-danger">Nonaktif</span>
                    @endif
                </td>
                <td class="text-center">
    <a href="{{ route('payment-methods.edit', $payment) }}" 
       class="btn btn-sm btn-warning">
        <i class="bi bi-pencil"></i>
    </a>

    <form action="{{ route('payment-methods.destroy', $payment) }}" 
          method="POST" 
          class="d-inline"
          onsubmit="return confirm('Yakin ingin menghapus?')">
        @csrf
        @method('DELETE')
        <button class="btn btn-sm btn-danger">
            <i class="bi bi-trash"></i>
        </button>
    </form>
</td>
            </tr>
            @endforeach
        </tbody>
    </table>
</div>
@endsection