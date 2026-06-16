<?php

namespace App\Http\Controllers\User;

use App\Http\Controllers\Controller;
use App\Models\Invoice;
use App\Models\Payment;
use Illuminate\Http\Request;

class PaymentController extends Controller
{
    public function store(Request $request, Invoice $invoice)
    {
        if ($invoice->user_id !== auth()->id()) {
            abort(403);
        }

        $request->validate([
            'proof' => 'required|image|mimes:jpeg,png,jpg|max:2048',
        ]);

        $path = $request->file('proof')->store('payments', 'public');

        $payment = Payment::create([
            'invoice_id' => $invoice->id,
            'method' => $invoice->paymentMethod->name,
            'status' => 'pending',
            'proof' => $path,
        ]);

        $invoice->update(['status' => 'waiting_verification']);

        return back()->with('success', 'Payment proof uploaded. Please wait for verification.');
    }

    // Admin Methods
    public function adminIndex(Request $request)
    {
        $search = $request->query('search');
        $perPage = $request->query('per_page', 10);

        $payments = Payment::with('invoice.user')
            ->when($search, function($query) use ($search) {
                $query->whereHas('invoice', function($q) use ($search) {
                    $q->where('invoice_number', 'like', "%{$search}%")
                      ->orWhereHas('user', function($qu) use ($search) {
                          $qu->where('name', 'like', "%{$search}%");
                      });
                });
            })
            ->latest()
            ->paginate($perPage)
            ->withQueryString();

        return view('admin.payments.index', compact('payments', 'search', 'perPage'));
    }

    public function verify(Request $request, Payment $payment)
    {
        $validated = $request->validate([
            'status' => 'required|in:completed,failed',
        ]);

        $payment->update([
            'status' => $validated['status'],
            'paid_at' => $validated['status'] === 'completed' ? now() : null,
        ]);

        if ($validated['status'] === 'completed') {
            $payment->invoice->update(['status' => 'paid']);
        } else {
            $payment->invoice->update(['status' => 'pending']);
        }

        return back()->with('success', 'Payment ' . $validated['status'] . '.');
    }

    public function bulkVerify(Request $request)
    {
        $ids = $request->input('ids', []);
        $status = $request->input('status', 'completed');

        if (empty($ids)) {
            return back()->with('error', 'No payments selected.');
        }

        $payments = Payment::whereIn('id', $ids)->get();
        foreach ($payments as $payment) {
            $payment->update([
                'status' => $status,
                'paid_at' => $status === 'completed' ? now() : null,
            ]);
            $payment->invoice->update(['status' => $status === 'completed' ? 'paid' : 'pending']);
        }

        return back()->with('success', count($ids) . ' payments ' . $status . '.');
    }
}
