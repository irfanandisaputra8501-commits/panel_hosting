<?php

namespace App\Http\Controllers\User;

use App\Http\Controllers\Controller;
use App\Models\HostingPackage;
use App\Models\Hosting;
use App\Models\Invoice;
use App\Models\PaymentMethod;
use Illuminate\Http\Request;

class OrderController extends Controller
{
    public function index()
    {
        $packages = HostingPackage::all();
        $paymentMethods = PaymentMethod::where('is_active', true)->get();
        return view('user.orders.index', compact('packages', 'paymentMethods'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'package_id' => 'required|exists:hosting_packages,id',
            'domain_input' => 'required|string|max:255',
            'payment_method_id' => 'required|exists:payment_methods,id',
            'duration_months' => 'required|integer|min:1|max:36',
        ]);

        $package = HostingPackage::find($validated['package_id']);
        $months = (int) $validated['duration_months'];
        $amount = $package->calculatePrice($months);
        
        // Create Invoice
        $invoice = Invoice::create([
            'user_id' => auth()->id(),
            'invoice_number' => 'INV-' . date('Ymd') . '-' . strtoupper(bin2hex(random_bytes(3))),
            'amount' => $amount,
            'duration_months' => $months,
            'status' => 'pending',
            'payment_method_id' => $validated['payment_method_id'],
            'expired_at' => now()->addDays(1),
        ]);

        // Create Hosting entry (pending)
        Hosting::create([
            'user_id' => auth()->id(),
            'package_id' => $package->id,
            'invoice_id' => $invoice->id,
            'domain_input' => $validated['domain_input'],
            'duration_months' => $months,
            'status' => 'pending',
        ]);

        return redirect()->route('invoices.show', $invoice)->with('success', 'Order created successfully. Please complete the payment.');
    }
}
