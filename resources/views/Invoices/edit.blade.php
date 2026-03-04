@extends('layouts.app')

@section('title', 'Edit Invoice - ' . $invoice->invoice_number)

@section('content')
<div class="mb-4">
    <a href="{{ route('invoices.show', $invoice) }}" class="btn btn-outline-secondary">
        <i class="bi bi-arrow-left"></i> Kembali
    </a>
</div>

<div class="card">
    <div class="card-header">
        <h5 class="mb-0">Edit Invoice {{ $invoice->invoice_number }}</h5>
    </div>
    <div class="card-body">
        <form action="{{ route('invoices.update', $invoice) }}" method="POST" id="invoiceForm">
            @csrf
            @method('PUT')
            
            <div class="row mb-3">
                <div class="col-md-6">
                    <label class="form-label">Pelanggan <span class="text-danger">*</span></label>
                    <select name="customer_id" id="customer_id" class="form-select @error('customer_id') is-invalid @enderror" required>
                        <option value="">Pilih Pelanggan</option>
                        @foreach($customers as $customer)
                            <option value="{{ $customer->id }}" 
                                    data-package="{{ $customer->package_info }}" 
                                    data-price="{{ $customer->package_price }}"
                                    {{ old('customer_id', $invoice->customer_id) == $customer->id ? 'selected' : '' }}>
                                {{ $customer->name }} - {{ $customer->package_info }}
                            </option>
                        @endforeach
                    </select>
                    @error('customer_id')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>
                
                <div class="col-md-3">
                    <label class="form-label">Tanggal Invoice <span class="text-danger">*</span></label>
                    <input type="date" name="invoice_date" class="form-control @error('invoice_date') is-invalid @enderror" 
                           value="{{ old('invoice_date', $invoice->invoice_date->format('Y-m-d')) }}" required>
                    @error('invoice_date')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>
                
                <div class="col-md-3">
                    <label class="form-label">Jatuh Tempo <span class="text-danger">*</span></label>
                    <input type="date" name="due_date" class="form-control @error('due_date') is-invalid @enderror" 
                           value="{{ old('due_date', $invoice->due_date->format('Y-m-d')) }}" required>
                    @error('due_date')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>
            </div>

            <hr>

            <h6 class="mb-3">Item Invoice</h6>
            
            <div id="items-container">
                @foreach($invoice->items as $index => $item)
                    <div class="item-row mb-3">
                        <div class="row">
                            <div class="col-md-5">
                                @if($index === 0)
                                    <label class="form-label">Deskripsi <span class="text-danger">*</span></label>
                                @endif
                                <input type="text" name="items[{{ $index }}][description]" class="form-control" 
                                       value="{{ old('items.'.$index.'.description', $item->description) }}" 
                                       placeholder="Contoh: LANGGANAN INTERNET 15Mbps" required>
                            </div>
                            <div class="col-md-2">
                                @if($index === 0)
                                    <label class="form-label">Kuantitas <span class="text-danger">*</span></label>
                                @endif
                                <input type="number" name="items[{{ $index }}][quantity]" class="form-control item-quantity" 
                                       value="{{ old('items.'.$index.'.quantity', $item->quantity) }}" min="1" required>
                            </div>
                            <div class="col-md-3">
                                @if($index === 0)
                                    <label class="form-label">Harga Satuan <span class="text-danger">*</span></label>
                                @endif
                                <input type="number" name="items[{{ $index }}][unit_price]" class="form-control item-price" 
                                       value="{{ old('items.'.$index.'.unit_price', $item->unit_price) }}" 
                                       min="0" step="0.01" required>
                            </div>
                            <div class="col-md-{{ $index === 0 ? '2' : '1' }}">
                                @if($index === 0)
                                    <label class="form-label">Total</label>
                                @endif
                                <input type="text" class="form-control item-total" readonly value="Rp{{ number_format($item->total, 0, ',', '.') }}">
                            </div>
                            @if($index > 0)
                                <div class="col-md-1">
                                    <button type="button" class="btn btn-danger btn-sm w-100 remove-item">
                                        <i class="bi bi-trash"></i>
                                    </button>
                                </div>
                            @endif
                        </div>
                    </div>
                @endforeach
            </div>

            <button type="button" class="btn btn-outline-primary btn-sm mb-3" id="add-item">
                <i class="bi bi-plus-circle"></i> Tambah Item
            </button>

            <hr>

            <div class="row">
                <div class="col-md-8">
                    <label class="form-label">Catatan</label>
                    <textarea name="notes" class="form-control" rows="3" placeholder="Catatan tambahan (opsional)">{{ old('notes', $invoice->notes) }}</textarea>
                </div>
                <div class="col-md-4">
                    <table class="table">
                        <tr>
                            <td><strong>Subtotal:</strong></td>
                            <td class="text-end" id="subtotal-display">Rp{{ number_format($invoice->subtotal, 0, ',', '.') }}</td>
                        </tr>
                        <tr class="table-warning">
                            <td><strong>Total:</strong></td>
                            <td class="text-end" id="total-display"><strong>Rp{{ number_format($invoice->total, 0, ',', '.') }}</strong></td>
                        </tr>
                    </table>
                </div>
            </div>

            <div class="d-flex justify-content-end gap-2">
                <a href="{{ route('invoices.show', $invoice) }}" class="btn btn-secondary">Batal</a>
                <button type="submit" class="btn btn-primary">
                    <i class="bi bi-save"></i> Update Invoice
                </button>
            </div>
        </form>
    </div>
</div>
@endsection

@push('scripts')
<script>
let itemCount = {{ $invoice->items->count() }};

// Auto-fill package info when customer selected
document.getElementById('customer_id').addEventListener('change', function() {
    const selectedOption = this.options[this.selectedIndex];
    const packageName = selectedOption.dataset.package;
    const packagePrice = selectedOption.dataset.price;
    
    if (packageName && packagePrice) {
        const firstDescInput = document.querySelector('input[name="items[0][description]"]');
        const firstPriceInput = document.querySelector('input[name="items[0][unit_price]"]');
        
        if (confirm('Ganti deskripsi item dengan paket pelanggan?')) {
            firstDescInput.value = packageName;
            firstPriceInput.value = packagePrice;
            calculateItemTotal(firstPriceInput);
        }
    }
});

// Add new item
document.getElementById('add-item').addEventListener('click', function() {
    const container = document.getElementById('items-container');
    const newItem = `
        <div class="item-row mb-3">
            <div class="row">
                <div class="col-md-5">
                    <input type="text" name="items[${itemCount}][description]" class="form-control" 
                           placeholder="Deskripsi item" required>
                </div>
                <div class="col-md-2">
                    <input type="number" name="items[${itemCount}][quantity]" class="form-control item-quantity" 
                           value="1" min="1" required>
                </div>
                <div class="col-md-3">
                    <input type="number" name="items[${itemCount}][unit_price]" class="form-control item-price" 
                           placeholder="0" min="0" step="0.01" required>
                </div>
                <div class="col-md-1">
                    <input type="text" class="form-control item-total" readonly value="Rp0">
                </div>
                <div class="col-md-1">
                    <button type="button" class="btn btn-danger btn-sm w-100 remove-item">
                        <i class="bi bi-trash"></i>
                    </button>
                </div>
            </div>
        </div>
    `;
    container.insertAdjacentHTML('beforeend', newItem);
    itemCount++;
    attachItemListeners();
});

// Calculate item total
function calculateItemTotal(input) {
    const row = input.closest('.item-row');
    const quantity = parseFloat(row.querySelector('.item-quantity').value) || 0;
    const price = parseFloat(row.querySelector('.item-price').value) || 0;
    const total = quantity * price;
    
    row.querySelector('.item-total').value = 'Rp' + formatNumber(total);
    calculateGrandTotal();
}

// Calculate grand total
function calculateGrandTotal() {
    let subtotal = 0;
    
    document.querySelectorAll('.item-row').forEach(row => {
        const quantity = parseFloat(row.querySelector('.item-quantity').value) || 0;
        const price = parseFloat(row.querySelector('.item-price').value) || 0;
        subtotal += quantity * price;
    });
    
    document.getElementById('subtotal-display').textContent = 'Rp' + formatNumber(subtotal);
    document.getElementById('total-display').textContent = 'Rp' + formatNumber(subtotal);
}

// Format number
function formatNumber(num) {
    return num.toFixed(0).replace(/\B(?=(\d{3})+(?!\d))/g, '.');
}

// Attach listeners to items
function attachItemListeners() {
    document.querySelectorAll('.item-quantity, .item-price').forEach(input => {
        input.removeEventListener('input', handleItemInput);
        input.addEventListener('input', handleItemInput);
    });
    
    document.querySelectorAll('.remove-item').forEach(btn => {
        btn.removeEventListener('click', handleRemoveItem);
        btn.addEventListener('click', handleRemoveItem);
    });
}

function handleItemInput(e) {
    calculateItemTotal(e.target);
}

function handleRemoveItem(e) {
    e.target.closest('.item-row').remove();
    calculateGrandTotal();
}

// Initialize
attachItemListeners();
</script>
@endpush