@extends('layouts.app')

@section('title', 'Detail Pelanggan - ' . $customer->name)

@section('content')
<div class="mb-4">
    <a href="{{ route('customers.index') }}" class="btn btn-outline-secondary">
        <i class="bi bi-arrow-left"></i> Kembali
    </a>
</div>

<div class="row">
    <div class="col-md-8">
        <div class="card">
            <div class="card-header d-flex justify-content-between align-items-center">
                <h5 class="mb-0">Informasi Pelanggan</h5>
                @if($customer->status === 'active')
                    <span class="badge bg-success">Aktif</span>
                @else
                    <span class="badge bg-secondary">Tidak Aktif</span>
                @endif
            </div>
            <div class="card-body">
                <div class="row mb-3">
                    <div class="col-md-6">
                        <h6 class="text-muted mb-2">Nama Lengkap</h6>
                        <p class="mb-0">{{ $customer->name }}</p>
                    </div>
                    <div class="col-md-6">
                        <h6 class="text-muted mb-2">Nomor HP</h6>
                        <p class="mb-0">
                            <i class="bi bi-telephone"></i> {{ $customer->phone }}
                            <a href="https://wa.me/{{ $customer->whatsapp_number }}" target="_blank" class="btn btn-sm btn-success ms-2">
                                <i class="bi bi-whatsapp"></i>
                            </a>
                        </p>
                    </div>
                </div>

                <div class="row mb-3">
                    <div class="col-md-12">
                        <h6 class="text-muted mb-2">Alamat</h6>
                        <p class="mb-0">{{ $customer->address ?: '-' }}</p>
                    </div>
                </div>

                <hr>

                <h6 class="mb-3">Paket Internet</h6>

                <div class="row">
                    <div class="col-md-4">
                        <h6 class="text-muted mb-2">Nama Paket</h6>
                        <p class="mb-0">{{ $customer->package_name }}</p>
                    </div>
                    <div class="col-md-4">
                        <h6 class="text-muted mb-2">Kecepatan</h6>
                        <p class="mb-0">{{ $customer->package_speed }} Mbps</p>
                    </div>
                    <div class="col-md-4">
                        <h6 class="text-muted mb-2">Harga</h6>
                        <p class="mb-0"><strong>Rp{{ number_format($customer->package_price, 0, ',', '.') }}</strong></p>
                    </div>
                </div>
            </div>
        </div>

        <!-- Invoice History -->
        <div class="card mt-3">
            <div class="card-header">
                <h5 class="mb-0">Riwayat Invoice</h5>
            </div>
            <div class="card-body p-0">
                <div class="table-responsive">
                    <table class="table table-hover mb-0">
                        <thead>
                            <tr>
                                <th>No. Invoice</th>
                                <th>Tanggal</th>
                                <th>Jatuh Tempo</th>
                                <th>Total</th>
                                <th>Status</th>
                                <th class="text-end">Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($customer->invoices as $invoice)
                                <tr>
                                    <td><strong>{{ $invoice->invoice_number }}</strong></td>
                                    <td>{{ $invoice->invoice_date->format('d/m/Y') }}</td>
                                    <td>{{ $invoice->due_date->format('d/m/Y') }}</td>
                                    <td>Rp{{ number_format($invoice->total, 0, ',', '.') }}</td>
                                    <td>
                                        @if($invoice->status === 'paid')
                                            <span class="badge bg-success">Lunas</span>
                                        @elseif($invoice->isOverdue())
                                            <span class="badge bg-danger">Jatuh Tempo</span>
                                        @else
                                            <span class="badge bg-warning">Belum Dibayar</span>
                                        @endif
                                    </td>
                                    <td class="text-end">
                                        <a href="{{ route('invoices.show', $invoice) }}" class="btn btn-sm btn-outline-primary">
                                            <i class="bi bi-eye"></i>
                                        </a>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="6" class="text-center py-3">
                                        <p class="text-muted mb-0">Belum ada invoice</p>
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>

    <!-- Sidebar Actions -->
    <div class="col-md-4">
        <div class="card">
            <div class="card-header">
                <h6 class="mb-0">Aksi</h6>
            </div>
            <div class="card-body">
                <a href="{{ route('invoices.create') }}?customer_id={{ $customer->id }}" class="btn btn-primary w-100 mb-2">
                    <i class="bi bi-receipt"></i> Buat Invoice Baru
                </a>

                <a href="{{ route('customers.edit', $customer) }}" class="btn btn-warning w-100 mb-2">
                    <i class="bi bi-pencil"></i> Edit Pelanggan
                </a>

                <a href="https://wa.me/{{ $customer->whatsapp_number }}" target="_blank" class="btn btn-success w-100 mb-2">
                    <i class="bi bi-whatsapp"></i> Hubungi via WhatsApp
                </a>

                <form action="{{ route('customers.destroy', $customer) }}" method="POST" onsubmit="return confirm('Hapus pelanggan ini?')">
                    @csrf
                    @method('DELETE')
                    <button type="submit" class="btn btn-danger w-100">
                        <i class="bi bi-trash"></i> Hapus Pelanggan
                    </button>
                </form>
            </div>
        </div>

        <!-- Statistics -->
        <div class="card mt-3">
            <div class="card-header">
                <h6 class="mb-0">Statistik</h6>
            </div>
            <div class="card-body">
                <div class="mb-3">
                    <small class="text-muted">Total Invoice</small>
                    <h4 class="mb-0">{{ $customer->invoices->count() }}</h4>
                </div>
                <div class="mb-3">
                    <small class="text-muted">Lunas</small>
                    <h4 class="mb-0 text-success">{{ $customer->invoices->where('status', 'paid')->count() }}</h4>
                </div>
                <div>
                    <small class="text-muted">Belum Dibayar</small>
                    <h4 class="mb-0 text-warning">{{ $customer->invoices->where('status', 'unpaid')->count() }}</h4>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection