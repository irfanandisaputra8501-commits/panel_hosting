<?php

namespace App\Http\Controllers\User;

use App\Http\Controllers\Controller;
use App\Models\Hosting;
use App\Models\Invoice;
use Illuminate\Http\Request;

class DashboardController extends Controller
{
    public function index()
    {
        $user = auth()->user();
        $stats = [
            'active_hostings' => Hosting::where('user_id', $user->id)->where('status', 'active')->count(),
            'pending_hostings' => Hosting::where('user_id', $user->id)->where('status', 'pending')->count(),
            'unpaid_invoices' => Invoice::where('user_id', $user->id)->where('status', 'pending')->count(),
        ];

        $recentInvoices = Invoice::where('user_id', $user->id)->latest()->take(5)->get();
        $recentHostings = Hosting::with('package')->where('user_id', $user->id)->latest()->take(5)->get();

        return view('dashboard', compact('stats', 'recentInvoices', 'recentHostings'));
    }
}
