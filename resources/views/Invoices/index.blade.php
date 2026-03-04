@extends('layouts.app')

@section('title', 'Daftar Invoice')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <h2 class="mb-0"><i class="bi bi-receipt"></i> Daftar Invoice</h2>
    <a href="{{ route('invoices.create') }}" class="btn btn-primary">
        <i class="bi bi-plus-circle"></i> Buat Invoice Baru
    </a>
</div>

<!-- Statistics Cards -->
<div class="row mb-4">
    <div class="col-md-3">
        <div class="card stat-card">
            <div class="card-body">
                <div class="d-flex justify-content-between align-items-center">
                    <div>
                        <p class="text-muted mb-1 small">Total Invoice</p>
                        <h3 class="mb-0">{{ $stats['total'] }}</h3>
                    </div>
                    <div class="text-primary">
                        <i class="bi bi-receipt fs-1"></i>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <div class="col-md-3">
        <div class="card stat-card warning">
            <div class="card-body">
                <div class="d-flex justify-content-between align-items-center">
                    <div>
                        <p class="text-muted mb-1 small">Belum Dibayar</p>
                        <h3 class="mb-0">{{ $stats['unpaid'] }}</h3>
                    </div>
                    <div class="text-warning">
                        <i class="bi bi-clock-history fs-1"></i>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <div class="col-md-3">
        <div class="card stat-card success">
            <div class="card-body">
                <div class="d-flex justify-content-between align-items-center">
                    <div>
                        <p class="text-muted mb-1 small">Lunas</p>
                        <h3 class="mb-0">{{ $stats['paid'] }}</h3>
                    </div>
                    <div class="text-success">
                        <i class="bi bi-check-circle fs-1"></i>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <div class="col-md-3">
        <div class="card stat-card danger">
            <div class="card-body">
                <div class="d-flex justify-content-between align-items-center">
                    <div>
                        <p class="text-muted mb-1 small">Total Piutang</p>
                        <h3 class="mb-0 small">Rp{{ number_format($stats['total_unpaid_amount'], 0, ',', '.') }}</h3>
                    </div>
                    <div class="text-danger">
                        <i class="bi bi-currency-dollar fs-1"></i>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Filters -->
<div class="card mb-4">
    <div class="card-body">
        <form method="GET" action="{{ route('invoices.index') }}" class="row g-3">
            <div class="col-md-4">
                <input type="text" name="search" class="form-control" placeholder="Cari invoice atau nama pelanggan..." value="{{ request('search') }}">
            </div>
            <div class="col-md-3">
                <select name="status" class="form-select">
                    <option value="all">Semua Status</option>
                    <option value="unpaid" {{ request('status') === 'unpaid' ? 'selected' : '' }}>Belum Dibayar</option>
                    <option value="paid" {{ request('status') === 'paid' ? 'selected' : '' }}>Lunas</option>
                    <option value="overdue" {{ request('status') === 'overdue' ? 'selected' : '' }}>Jatuh Tempo</option>
                </select>
            </div>
            <div class="col-md-2">
                <button type="submit" class="btn btn-primary w-100">
                    <i class="bi bi-search"></i> Filter
                </button>
            </div>
            <div class="col-md-2">
                <a href="{{ route('invoices.index') }}" class="btn btn-secondary w-100">
                    <i class="bi bi-arrow-clockwise"></i> Reset
                </a>
            </div>
        </form>
    </div>
</div>

<!-- Invoice List -->
<div class="card">
    <div class="card-header">
        <h5 class="mb-0">Invoice</h5>
    </div>
    <div class="card-body p-0">
        <div class="table-responsive">
            <table class="table table-hover mb-0">
                <thead>
                    <tr>
                        <th>No. Invoice</th>
                        <th>Pelanggan</th>
                        <th>Tanggal</th>
                        <th>Jatuh Tempo</th>
                        <th>Total</th>
                        <th>Status</th>
                        <th class="text-end">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($invoices as $invoice)
                        <tr>
                            <td>
                                <strong>{{ $invoice->invoice_number }}</strong>
                            </td>
                            <td>
                                <div>{{ $invoice->customer->name }}</div>
                                <small class="text-muted">{{ $invoice->customer->phone }}</small>
                            </td>
                            <td>{{ $invoice->invoice_date->format('d/m/Y') }}</td>
                            <td>
                                {{ $invoice->due_date->format('d/m/Y') }}
                                @if($invoice->status === 'unpaid' && $invoice->days_until_due < 0)
                                    <br><small class="text-danger">Terlambat {{ abs($invoice->days_until_due) }} hari</small>
                                @elseif($invoice->status === 'unpaid' && $invoice->days_until_due <= 3)
                                    <br><small class="text-warning">{{ $invoice->days_until_due }} hari lagi</small>
                                @endif
                            </td>
                            <td><strong>Rp{{ number_format($invoice->total, 0, ',', '.') }}</strong></td>
                            <td>
                                @if($invoice->status === 'paid')
                                    <span class="badge bg-success">Lunas</span>
                                @elseif($invoice->status === 'overdue' || $invoice->isOverdue())
                                    <span class="badge bg-danger">Jatuh Tempo</span>
                                @else
                                    <span class="badge bg-warning">Belum Dibayar</span>
                                @endif
                            </td>
                            <td class="text-end">
                                <div class="btn-group">
                                    <a href="{{ route('invoices.show', $invoice) }}" class="btn btn-sm btn-outline-primary" title="Lihat">
                                        <i class="bi bi-eye"></i>
                                    </a>
                                    @if($invoice->status !== 'paid')
                                        <a href="{{ route('invoices.edit', $invoice) }}" class="btn btn-sm btn-outline-warning" title="Edit">
                                            <i class="bi bi-pencil"></i>
                                        </a>
                                        <form action="{{ route('invoices.destroy', $invoice) }}" method="POST" class="d-inline ms-1" onsubmit="return confirm('Hapus invoice ini?')">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="btn btn-sm btn-outline-danger" title="Hapus">
                                                <i class="bi bi-trash"></i>
                                            </button>
                                        </form>
                                    @endif
                                    <a href="{{ route('invoices.send-whatsapp-pdf', $invoice) }}" class="btn btn-sm btn-outline-success" title="Kirim WhatsApp + PDF" target="_blank">
                                        <i class="bi bi-file-earmark-pdf"></i>
                                    </a>
                                    <a href="{{ route('invoices.send-whatsapp', $invoice) }}" class="btn btn-sm btn-outline-success" title="Kirim WhatsApp" target="_blank">
                                        <i class="bi bi-whatsapp"></i>
                                    </a>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7" class="text-center py-4">
                                <i class="bi bi-inbox fs-1 text-muted"></i>
                                <p class="text-muted mb-0">Belum ada invoice</p>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
    @if($invoices->hasPages())
        <div class="card-footer">
            {{ $invoices->links() }}
        </div>
    @endif
</div>
@endsection