<?php

namespace App\Http\Controllers;

use App\Models\Invoice;
use App\Models\Customer;
use App\Models\InvoiceItem;
use App\Models\PaymentMethod;
use Illuminate\Http\Request;
use Barryvdh\DomPDF\Facade\Pdf;
use Carbon\Carbon;

class InvoiceController extends Controller
{
    /**
     * Display a listing of invoices
     */
    public function index(Request $request)
    {
        $query = Invoice::with('customer');

        // Filter by status
        if ($request->has('status') && $request->status !== 'all') {
            $query->where('status', $request->status);
        }

        // Search
        if ($request->has('search')) {
            $search = $request->search;
            $query->where(function($q) use ($search) {
                $q->where('invoice_number', 'like', "%{$search}%")
                  ->orWhereHas('customer', function($q) use ($search) {
                      $q->where('name', 'like', "%{$search}%");
                  });
            });
        }

        $invoices = $query->orderBy('created_at', 'desc')->paginate(15);

        // Summary statistics
        $stats = [
            'total' => Invoice::count(),
            'unpaid' => Invoice::where('status', 'unpaid')->count(),
            'paid' => Invoice::where('status', 'paid')->count(),
            'total_unpaid_amount' => Invoice::where('status', 'unpaid')->sum('total'),
        ];

        return view('invoices.index', compact('invoices', 'stats'));
    }

    /**
     * Show the form for creating a new invoice
     */
    public function create()
    {
        $customers = Customer::where('status', 'active')->get();
        return view('invoices.create', compact('customers'));
    }

    /**
     * Store a newly created invoice
     */
    public function store(Request $request)
    {
        $request->validate([
            'customer_id' => 'required|exists:customers,id',
            'invoice_date' => 'required|date',
            'due_date' => 'required|date|after_or_equal:invoice_date',
            'items' => 'required|array|min:1',
            'items.*.description' => 'required|string',
            'items.*.quantity' => 'required|integer|min:1',
            'items.*.unit_price' => 'required|numeric|min:0',
        ]);

        // Calculate totals
        $subtotal = 0;
        foreach ($request->items as $item) {
            $subtotal += $item['quantity'] * $item['unit_price'];
        }

        // Create invoice
        $invoice = Invoice::create([
            'customer_id' => $request->customer_id,
            'invoice_date' => $request->invoice_date,
            'due_date' => $request->due_date,
            'subtotal' => $subtotal,
            'total' => $subtotal,
            'outstanding' => $subtotal,
            'status' => 'unpaid',
            'notes' => $request->notes,
        ]);

        // Create invoice items
        foreach ($request->items as $item) {
            $total = $item['quantity'] * $item['unit_price'];
            InvoiceItem::create([
                'invoice_id' => $invoice->id,
                'description' => $item['description'],
                'quantity' => $item['quantity'],
                'unit_price' => $item['unit_price'],
                'total' => $total,
            ]);
        }

        return redirect()->route('invoices.show', $invoice->id)
            ->with('success', 'Invoice berhasil dibuat!');
    }

    /**
     * Display the specified invoice
     */
    public function show(Invoice $invoice)
    {
        $invoice->load('customer', 'items');
        $paymentMethods = PaymentMethod::active()->get();
        
        return view('invoices.show', compact('invoice', 'paymentMethods'));
    }

    /**
     * Show the form for editing the specified invoice
     */
    public function edit(Invoice $invoice)
    {
        if ($invoice->status === 'paid') {
            return redirect()->route('invoices.show', $invoice->id)
                ->with('error', 'Invoice yang sudah dibayar tidak dapat diedit!');
        }

        $customers = Customer::where('status', 'active')->get();
        $invoice->load('items');
        
        return view('invoices.edit', compact('invoice', 'customers'));
    }

    /**
     * Update the specified invoice
     */
    public function update(Request $request, Invoice $invoice)
    {
        if ($invoice->status === 'paid') {
            return redirect()->route('invoices.show', $invoice->id)
                ->with('error', 'Invoice yang sudah dibayar tidak dapat diedit!');
        }

        $request->validate([
            'customer_id' => 'required|exists:customers,id',
            'invoice_date' => 'required|date',
            'due_date' => 'required|date|after_or_equal:invoice_date',
            'items' => 'required|array|min:1',
            'items.*.description' => 'required|string',
            'items.*.quantity' => 'required|integer|min:1',
            'items.*.unit_price' => 'required|numeric|min:0',
        ]);

        // Calculate totals
        $subtotal = 0;
        foreach ($request->items as $item) {
            $subtotal += $item['quantity'] * $item['unit_price'];
        }

        // Update invoice
        $invoice->update([
            'customer_id' => $request->customer_id,
            'invoice_date' => $request->invoice_date,
            'due_date' => $request->due_date,
            'subtotal' => $subtotal,
            'total' => $subtotal,
            'outstanding' => $subtotal,
            'notes' => $request->notes,
        ]);

        // Delete old items and create new ones
        $invoice->items()->delete();
        foreach ($request->items as $item) {
            $total = $item['quantity'] * $item['unit_price'];
            InvoiceItem::create([
                'invoice_id' => $invoice->id,
                'description' => $item['description'],
                'quantity' => $item['quantity'],
                'unit_price' => $item['unit_price'],
                'total' => $total,
            ]);
        }

        return redirect()->route('invoices.show', $invoice->id)
            ->with('success', 'Invoice berhasil diupdate!');
    }

    /**
     * Mark invoice as paid
     */
    public function markAsPaid(Invoice $invoice)
    {
        $invoice->update([
            'status' => 'paid',
            'outstanding' => 0,
        ]);

        return redirect()->route('invoices.show', $invoice->id)
            ->with('success', 'Invoice berhasil ditandai sebagai lunas!');
    }

    /**
     * Delete the specified invoice
     */
    public function destroy(Invoice $invoice)
    {
        if ($invoice->status === 'paid') {
            return redirect()->route('invoices.index')
                ->with('error', 'Invoice yang sudah dibayar tidak dapat dihapus!');
        }

        $invoice->delete();

        return redirect()->route('invoices.index')
            ->with('success', 'Invoice berhasil dihapus!');
    }

    /**
     * Generate PDF
     */
    public function generatePdf(Invoice $invoice)
    {
        $invoice->load('customer', 'items');
        $paymentMethods = PaymentMethod::active()->get();

        $pdf = Pdf::loadView('invoices.pdf', compact('invoice', 'paymentMethods'));
        
        return $pdf->download('Invoice-' . $invoice->invoice_number . '.pdf');
    }

    /**
     * Get WhatsApp message
     */
    public function getWhatsAppMessage(Invoice $invoice)
    {
        $invoice->load('customer');
        
        $message = $this->generateWhatsAppMessage($invoice);
        $phone = $invoice->customer->whatsapp_number;
        
        // URL untuk membuka WhatsApp
        $whatsappUrl = "https://wa.me/{$phone}?text=" . urlencode($message);
        
        return response()->json([
            'url' => $whatsappUrl,
            'message' => $message,
        ]);
    }

    /**
 * Generate WhatsApp message text
 */
private function generateWhatsAppMessage(Invoice $invoice)
{
    $dueDate = Carbon::parse($invoice->due_date)->format('d/m/Y');
    $total = number_format($invoice->total, 0, ',', '.');
    
    $message = "*TAGIHAN INTERNET*\n\n";
    $message .= "Yth. Bapak/Ibu *{$invoice->customer->name}*\n\n";
    $message .= "Berikut adalah tagihan internet Anda:\n\n";
    $message .= "📋 *Detail Tagihan*\n";
    $message .= "━━━━━━━━━━━━━━━━━━━━\n";
    $message .= "No. Invoice: *{$invoice->invoice_number}*\n";
    $message .= "Tanggal: " . Carbon::parse($invoice->invoice_date)->format('d/m/Y') . "\n";
    $message .= "Jatuh Tempo: *{$dueDate}*\n\n";
    
    $message .= "📦 *Layanan*\n";
    foreach ($invoice->items as $item) {
        $itemTotal = number_format($item->total, 0, ',', '.');
        $message .= "• {$item->description}\n";
        $message .= "  {$item->quantity} x Rp" . number_format($item->unit_price, 0, ',', '.') . " = Rp{$itemTotal}\n";
    }
    
    $message .= "\n━━━━━━━━━━━━━━━━━━━━\n";
    $message .= "💰 *Total Tagihan: Rp{$total}*\n";
    $message .= "━━━━━━━━━━━━━━━━━━━━\n\n";
    
    $message .= "📱 *Informasi Pembayaran*\n";
    $paymentMethods = PaymentMethod::active()->get();
    
    foreach ($paymentMethods as $method) {
        if ($method->type === 'bank') { 
            $message .= "• {$method->name}: {$method->account_number}\n";
        } elseif ($method->type === 'ewallet') {
            $message .= "• {$method->name}: {$method->account_number}\n";
        }
    }
    
    // Account name ditampilkan sekali di bawah
    $accountName = $paymentMethods->first()->account_name ?? 'Muhammad Iqbal S';
    $message .= "\n*a.n. {$accountName}*\n";
    
    $message .= "\n_Mohon konfirmasi setelah melakukan pembayaran._\n";
    $message .= "_Terima kasih atas kepercayaan Anda!_\n\n";
    $message .= "Hormat kami,\n";
    $message .= "*" . config('app.company_name', 'PEMAIN BAYARAN NET') . "*";
    
    return $message;
}

    /**
     * Send invoice via WhatsApp
     */
    public function sendWhatsApp(Invoice $invoice)
    {
        $invoice->load('customer');
        $message = $this->generateWhatsAppMessage($invoice);
        $phone = $invoice->customer->whatsapp_number;
        
        // Redirect langsung ke WhatsApp
        $whatsappUrl = "https://wa.me/{$phone}?text=" . urlencode($message);
        
        return redirect($whatsappUrl);
    }
}