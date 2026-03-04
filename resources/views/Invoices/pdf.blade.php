<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Invoice {{ $invoice->invoice_number }}</title>
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }
        
        body {
            font-family: Arial, sans-serif;
            font-size: 12px;
            line-height: 1.6;
            color: #333;
        }
        
        .container {
            max-width: 800px;
            margin: 0 auto;
            padding: 20px;
        }
        
        .header {
            text-align: center;
            margin-bottom: 30px;
            border-bottom: 3px solid #2563eb;
            padding-bottom: 20px;
        }
        
        .header h1 {
            color: #2563eb;
            font-size: 28px;
            margin-bottom: 5px;
        }
        
        .header p {
            color: #666;
            font-size: 11px;
        }
        
        .invoice-info {
            margin-bottom: 30px;
        }
        
        .invoice-info table {
            width: 100%;
        }
        
        .invoice-info td {
            padding: 5px 0;
        }
        
        .company-info {
            width: 50%;
            float: left;
        }
        
        .customer-info {
            width: 50%;
            float: right;
            text-align: right;
        }
        
        .clearfix::after {
            content: "";
            display: table;
            clear: both;
        }
        
        .section-title {
            font-weight: bold;
            color: #666;
            font-size: 10px;
            text-transform: uppercase;
            margin-bottom: 5px;
        }
        
        .company-name, .customer-name {
            font-size: 16px;
            font-weight: bold;
            color: #2563eb;
            margin-bottom: 5px;
        }
        
        .items-table {
            width: 100%;
            border-collapse: collapse;
            margin: 20px 0;
        }
        
        .items-table thead {
            background-color: #2563eb;
            color: white;
        }
        
        .items-table th {
            padding: 10px;
            text-align: left;
            font-weight: bold;
        }
        
        .items-table td {
            padding: 10px;
            border-bottom: 1px solid #e2e8f0;
        }
        
        .items-table .text-right {
            text-align: right;
        }
        
        .items-table .text-center {
            text-align: center;
        }
        
        .totals {
            float: right;
            width: 300px;
            margin-top: 20px;
        }
        
        .totals table {
            width: 100%;
        }
        
        .totals td {
            padding: 8px;
            border-bottom: 1px solid #e2e8f0;
        }
        
        .totals .total-row {
            background-color: #fffbeb;
            font-weight: bold;
            font-size: 14px;
        }
        
        .payment-info {
            clear: both;
            margin-top: 40px;
            padding: 20px;
            background-color: #f8fafc;
            border-left: 4px solid #2563eb;
        }
        
        .payment-info h3 {
            color: #2563eb;
            margin-bottom: 10px;
            font-size: 14px;
        }
        
        .payment-method {
            margin-bottom: 10px;
        }
        
        .payment-method strong {
            display: block;
            color: #333;
        }
        
        .payment-method small {
            color: #666;
            font-size: 11px;
        }
        
        .footer {
            margin-top: 40px;
            padding-top: 20px;
            border-top: 1px solid #e2e8f0;
            text-align: center;
            color: #666;
            font-size: 10px;
        }
        
        .notes {
            margin: 20px 0;
            padding: 15px;
            background-color: #eff6ff;
            border-left: 4px solid #3b82f6;
        }
        
        .notes strong {
            color: #2563eb;
        }
    </style>
</head>
<body>
    <div class="container">
        <!-- Header -->
        <div class="header">
            <h1>FAKTUR</h1>
            <p>{{ config('app.company_name', 'PEMAIN BAYARAN NET') }}</p>
            <p>{{ config('app.company_address', 'Kalibobo kelapa 2') }}</p>
        </div>

        <!-- Invoice Info -->
        <div class="invoice-info clearfix">
            <div class="company-info">
                <div class="section-title">Tagih Kepada:</div>
                <div class="customer-name">{{ $invoice->customer->name }}</div>
                <p>
                    {{ $invoice->customer->address }}<br>
                    {{ $invoice->customer->phone }}
                </p>
            </div>
            
            <div class="customer-info">
                <table>
                    <tr>
                        <td><strong>Faktur:</strong></td>
                        <td>{{ $invoice->invoice_number }}</td>
                    </tr>
                    <tr>
                        <td><strong>Tanggal:</strong></td>
                        <td>{{ $invoice->invoice_date->format('d/m/Y') }}</td>
                    </tr>
                    <tr>
                        <td><strong>Jatuh Tempo:</strong></td>
                        <td>{{ $invoice->due_date->format('d/m/Y') }}</td>
                    </tr>
                </table>
            </div>
        </div>

        <!-- Items Table -->
        <table class="items-table">
            <thead>
                <tr>
                    <th style="width: 10%;">No</th>
                    <th style="width: 40%;">Deskripsi</th>
                    <th class="text-center" style="width: 15%;">Kuantitas</th>
                    <th class="text-right" style="width: 17.5%;">Harga Satuan</th>
                    <th class="text-right" style="width: 17.5%;">Total</th>
                </tr>
            </thead>
            <tbody>
                @foreach($invoice->items as $index => $item)
                    <tr>
                        <td class="text-center">{{ $index + 1 }}</td>
                        <td>{{ $item->description }}</td>
                        <td class="text-center">{{ $item->quantity }}</td>
                        <td class="text-right">Rp{{ number_format($item->unit_price, 2, ',', '.') }}</td>
                        <td class="text-right">Rp{{ number_format($item->total, 2, ',', '.') }}</td>
                    </tr>
                @endforeach
            </tbody>
        </table>

        <!-- Totals -->
        <div class="totals">
            <table>
                <tr>
                    <td>Subtotal</td>
                    <td class="text-right">Rp{{ number_format($invoice->subtotal, 2, ',', '.') }}</td>
                </tr>
                <tr>
                    <td><strong>Total</strong></td>
                    <td class="text-right"><strong>Rp{{ number_format($invoice->total, 2, ',', '.') }}</strong></td>
                </tr>
                <tr class="total-row">
                    <td><strong>Saldo Terutang</strong></td>
                    <td class="text-right"><strong>Rp{{ number_format($invoice->outstanding, 2, ',', '.') }}</strong></td>
                </tr>
            </table>
        </div>

        <!-- Notes -->
        @if($invoice->notes)
            <div class="notes" style="clear: both;">
                <strong>Catatan:</strong><br>
                {{ $invoice->notes }}
            </div>
        @endif

        <!-- Payment Info -->
        <div class="payment-info" style="clear: both;">
            <h3>Info Pembayaran</h3>
            <p style="margin-bottom: 15px;">Pembayaran dapat dilakukan melalui:</p>
            
            @foreach($paymentMethods as $method)
                <div class="payment-method">
                    <strong>{{ $method->name }}</strong>
                    <small>
                        @if($method->type === 'bank')
                            {{ $method->account_number }} ({{ $method->account_name }})<br>
                            a.n. {{ $method->account_name }}
                        @elseif($method->type === 'ewallet')
                            {{ $method->account_number }}
                        @endif
                    </small>
                </div>
            @endforeach
            
            <p style="margin-top: 15px; font-style: italic; color: #666;">
                Mohon konfirmasi setelah melakukan pembayaran.
            </p>
        </div>

        <!-- Footer -->
        <div class="footer">
            <p>Terima kasih atas kepercayaan Anda!</p>
            <p style="margin-top: 10px;">
                a.n. Muhammad Iqbal S
            </p>
        </div>
    </div>
</body>
</html>