<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\PaymentMethod;

class PaymentMethodController extends Controller
{
    public function index()
    {
        $paymentMethods = PaymentMethod::all();
        return view('payment_methods.index', compact('paymentMethods'));
    }

    public function create()
    {
        return view('payment_methods.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required',
            'account_number' => 'required',
            'account_name' => 'required',
            'type' => 'required',
        ]);

        PaymentMethod::create([
            'name' => $request->name,
            'account_number' => $request->account_number,
            'account_name' => $request->account_name,
            'type' => $request->type,
            'is_active' => $request->has('is_active'),
        ]);

        return redirect()->route('payment-methods.index')
                         ->with('success', 'Payment Method berhasil ditambahkan');
    }

    public function edit(PaymentMethod $payment_method)
{
    return view('payment_methods.edit', compact('payment_method'));
}

public function update(Request $request, PaymentMethod $payment_method)
{
    $request->validate([
        'name' => 'required',
        'account_number' => 'required',
        'account_name' => 'required',
        'type' => 'required',
    ]);

    $payment_method->update([
        'name' => $request->name,
        'account_number' => $request->account_number,
        'account_name' => $request->account_name,
        'type' => $request->type,
        'is_active' => $request->has('is_active'),
    ]);

    return redirect()->route('payment-methods.index')
                     ->with('success', 'Payment Method berhasil diupdate');
}

public function destroy(PaymentMethod $payment_method)
{
    $payment_method->delete();

    return redirect()->route('payment-methods.index')
                     ->with('success', 'Payment Method berhasil dihapus');
}
}