@extends('layouts.app')

@section('title', 'Detail Invoice - ' . $invoice->invoice_number)

@section('content')
<div class="mb-4">
    <a href="{{ route('invoices.index') }}" class="btn btn-outline-secondary">
        <i class="bi bi-arrow-left"></i> Kembali
    </a>
</div>

<div class="row">
    <div class="col-md-8">
        <div class="card">
            <div class="card-header d-flex justify-content-between align-items-center">
                <h5 class="mb-0">Invoice {{ $invoice->invoice_number }}</h5>
                <div>
                    @if($invoice->status === 'paid')
                        <span class="badge bg-success">Lunas</span>
                    @elseif($invoice->isOverdue())
                        <span class="badge bg-danger">Jatuh Tempo</span>
                    @else
                        <span class="badge bg-warning">Belum Dibayar</span>
                    @endif
                </div>
            </div>
            <div class="card-body">
                <!-- Company Info -->
                <div class="row mb-4">
                    <div class="col-md-6">
                        <h6 class="text-muted mb-2">DARI:</h6>
                        <h5 class="mb-1">{{ config('app.company_name', 'PEMAIN BAYARAN NET') }}</h5>
                        <p class="mb-0 text-muted">
                            {{ config('app.company_address', 'Kalibobo kelapa 2') }}<br>
                            {{ config('app.company_phone', '+62-821-9871-4613') }}
                        </p>
                    </div>
                    <div class="col-md-6 text-md-end">
                        <h6 class="text-muted mb-2">KEPADA:</h6>
                        <h5 class="mb-1">{{ $invoice->customer->name }}</h5>
                        <p class="mb-0 text-muted">
                            {{ $invoice->customer->address }}<br>
                            {{ $invoice->customer->phone }}
                        </p>
                    </div>
                </div>

                <hr>

                <!-- Invoice Details -->
                <div class="row mb-4">
                    <div class="col-md-6">
                        <table class="table table-sm table-borderless">
                            <tr>
                                <td class="text-muted">Nomor Invoice:</td>
                                <td><strong>{{ $invoice->invoice_number }}</strong></td>
                            </tr>
                            <tr>
                                <td class="text-muted">Tanggal:</td>
                                <td>{{ $invoice->invoice_date->format('d/m/Y') }}</td>
                            </tr>
                        </table>
                    </div>
                    <div class="col-md-6">
                        <table class="table table-sm table-borderless">
                            <tr>
                                <td class="text-muted">Jatuh Tempo:</td>
                                <td>{{ $invoice->due_date->format('d/m/Y') }}</td>
                            </tr>
                            <tr>
                                <td class="text-muted">Status:</td>
                                <td>
                                    @if($invoice->status === 'paid')
                                        <span class="badge bg-success">Lunas</span>
                                    @else
                                        @if($invoice->days_until_due < 0)
                                            <span class="text-danger">Terlambat {{ abs($invoice->days_until_due) }} hari</span>
                                        @else
                                            <span class="text-warning">{{ $invoice->days_until_due }} hari lagi</span>
                                        @endif
                                    @endif
                                </td>
                            </tr>
                        </table>
                    </div>
                </div>

                <!-- Items -->
                <div class="table-responsive mb-4">
                    <table class="table">
                        <thead class="table-light">
                            <tr>
                                <th>Deskripsi</th>
                                <th class="text-center">Kuantitas</th>
                                <th class="text-end">Harga Satuan</th>
                                <th class="text-end">Total</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($invoice->items as $item)
                                <tr>
                                    <td>{{ $item->description }}</td>
                                    <td class="text-center">{{ $item->quantity }}</td>
                                    <td class="text-end">Rp{{ number_format($item->unit_price, 0, ',', '.') }}</td>
                                    <td class="text-end">Rp{{ number_format($item->total, 0, ',', '.') }}</td>
                                </tr>
                            @endforeach
                        </tbody>
                        <tfoot>
                            <tr>
                                <td colspan="3" class="text-end"><strong>Subtotal:</strong></td>
                                <td class="text-end"><strong>Rp{{ number_format($invoice->subtotal, 0, ',', '.') }}</strong></td>
                            </tr>
                            <tr>
                                <td colspan="3" class="text-end"><strong>Total:</strong></td>
                                <td class="text-end"><strong>Rp{{ number_format($invoice->total, 0, ',', '.') }}</strong></td>
                            </tr>
                            <tr class="table-warning">
                                <td colspan="3" class="text-end"><strong>Saldo Terutang:</strong></td>
                                <td class="text-end"><strong>Rp{{ number_format($invoice->outstanding, 0, ',', '.') }}</strong></td>
                            </tr>
                        </tfoot>
                    </table>
                </div>

                @if($invoice->notes)
                    <div class="alert alert-info">
                        <strong>Catatan:</strong><br>
                        {{ $invoice->notes }}
                    </div>
                @endif
            </div>
        </div>
    </div>

    <!-- Sidebar Actions -->
    <div class="col-md-4">
        <!-- Quick Actions -->
        <div class="card mb-3">
            <div class="card-header">
                <h6 class="mb-0">Aksi Cepat</h6>
            </div>
            <div class="card-body">
                <!-- Send WhatsApp Button -->
                <a href="{{ route('invoices.send-whatsapp', $invoice) }}" class="btn btn-success w-100 mb-2" target="_blank">
                    <i class="bi bi-whatsapp"></i> Kirim ke WhatsApp
                </a>

                <!-- Download PDF Button -->
                <a href="{{ route('invoices.pdf', $invoice) }}" class="btn btn-danger w-100 mb-2">
                    <i class="bi bi-file-pdf"></i> Download PDF
                </a>

                @if($invoice->status !== 'paid')
                    <!-- Edit Button -->
                    <a href="{{ route('invoices.edit', $invoice) }}" class="btn btn-warning w-100 mb-2">
                        <i class="bi bi-pencil"></i> Edit Invoice
                    </a>

                    <!-- Mark as Paid Button -->
                    <form action="{{ route('invoices.mark-paid', $invoice) }}" method="POST" onsubmit="return confirm('Tandai invoice ini sebagai lunas?')">
                        @csrf
                        <button type="submit" class="btn btn-primary w-100">
                            <i class="bi bi-check-circle"></i> Tandai Lunas
                        </button>
                    </form>
                @endif
            </div>
        </div>

        <!-- Payment Info -->
        <div class="card">
            <div class="card-header">
                <h6 class="mb-0">Informasi Pembayaran</h6>
            </div>
            <div class="card-body">
                @foreach($paymentMethods as $method)
                    <div class="mb-3">
                        <strong>{{ $method->name }}</strong><br>
                        <small class="text-muted">
                            @if($method->type === 'bank')
                                {{ $method->account_number }}<br>
                                a.n. {{ $method->account_name }}
                            @elseif($method->type === 'ewallet')
                                {{ $method->account_number }}
                            @endif
                        </small>
                    </div>
                @endforeach
            </div>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
    // Auto-copy WhatsApp message
    function copyWhatsAppMessage() {
        fetch('{{ route("invoices.whatsapp-message", $invoice) }}')
            .then(response => response.json())
            .then(data => {
                navigator.clipboard.writeText(data.message);
                alert('Pesan WhatsApp berhasil disalin!');
            });
    }
</script>
@endpush