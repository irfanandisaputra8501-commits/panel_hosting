<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\User;
use App\Models\Hosting;
use App\Models\Invoice;
use Illuminate\Http\Request;

class DashboardController extends Controller
{
    public function index()
    {
        $stats = [
            'total_users' => User::where('role', 'user')->count(),
            'active_hostings' => Hosting::where('status', 'active')->count(),
            'pending_hostings' => Hosting::where('status', 'pending')->count(),
            'total_revenue' => Invoice::where('status', 'paid')->sum('amount'),
            'recent_invoices' => Invoice::with('user')->latest()->take(5)->get(),
        ];

        return view('admin.dashboard', compact('stats'));
    }
}
