<?php

namespace App\Http\Controllers\User;

use App\Http\Controllers\Controller;
use App\Models\Invoice;
use Illuminate\Http\Request;
use Barryvdh\DomPDF\Facade\Pdf;

use App\Helpers\QrisHelper;

class InvoiceController extends Controller
{
    public function index()
    {
        $invoices = Invoice::where('user_id', auth()->id())->latest()->paginate(10);
        return view('user.invoices.index', compact('invoices'));
    }

    public function show(Invoice $invoice)
    {
        if ($invoice->user_id !== auth()->id()) {
            abort(403);
        }
        $invoice->load(['paymentMethod', 'hosting.package']);

        $qrisData = $invoice->paymentMethod->qris_string ?? 'HMS-' . $invoice->invoice_number;
        
        // Use the new Hybrid approach (keeping it 11 but adding 54)
        if ($invoice->status === 'pending' && $invoice->paymentMethod->type === 'qris' && $invoice->paymentMethod->qris_string) {
            $qrisData = QrisHelper::generateDynamic($invoice->paymentMethod->qris_string, $invoice->amount);
        }

        return view('user.invoices.show', compact('invoice', 'qrisData'));
    }

    public function download(Invoice $invoice)
    {
        if ($invoice->user_id !== auth()->id()) {
            abort(403);
        }
        
        $invoice->load(['paymentMethod', 'hosting.package', 'user']);
        
        $pdf = Pdf::loadView('user.invoices.pdf', compact('invoice'));
        $filename = 'invoice-' . str_replace(['/', '\\'], '-', $invoice->invoice_number) . '.pdf';
        return $pdf->download($filename);
    }
}
