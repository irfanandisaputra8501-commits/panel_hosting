<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Hosting;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class HostingController extends Controller
{
    public function index(Request $request)
    {
        $search = $request->query('search');
        $perPage = $request->query('per_page', 10);

        $hostings = Hosting::with(['user', 'package', 'invoice'])
            ->when($search, function($query) use ($search) {
                $query->where('domain_input', 'like', "%{$search}%")
                      ->orWhereHas('user', function($q) use ($search) {
                          $q->where('name', 'like', "%{$search}%");
                      });
            })
            ->latest()
            ->paginate($perPage)
            ->withQueryString();

        return view('admin.hostings.index', compact('hostings', 'search', 'perPage'));
    }

    public function show(Hosting $hosting)
    {
        return view('admin.hostings.show', compact('hosting'));
    }

    public function activate(Hosting $hosting)
    {
        if ($hosting->status !== 'pending') {
            return back()->with('error', 'Only pending hostings can be activated.');
        }

        // Generate credentials
        $username = 'user' . rand(1000, 9999);
        $password = Str::random(12);
        $db_name = $username . '_db';
        $db_user = $username . '_u';
        $db_pass = Str::random(12);
        $setting = \App\Models\Setting::first();

        $hosting->update([
            'status' => 'active',
            'start_date' => now(),
            'expired_date' => $hosting->duration_months 
                ? now()->addMonths($hosting->duration_months) 
                : now()->addDays($hosting->package->duration),
            'hosting_username' => $username,
            'hosting_password' => $password,
            'db_name' => $db_name,
            'db_username' => $db_user,
            'db_password' => $db_pass,
            'login_url' => $setting->cpanel_link ?? 'https://cpanel.hms-hosting.com',
        ]);

        return back()->with('success', 'Hosting activated successfully.');
    }

    public function suspend(Hosting $hosting)
    {
        $newStatus = $hosting->status === 'suspended' ? 'active' : 'suspended';
        $hosting->update(['status' => $newStatus]);

        return back()->with('success', 'Hosting status updated to ' . $newStatus . '.');
    }

    public function bulkSuspend(Request $request)
    {
        $ids = $request->input('ids', []);
        if (empty($ids)) {
            return back()->with('error', 'No hostings selected.');
        }

        Hosting::whereIn('id', $ids)->where('status', 'active')->update(['status' => 'suspended']);
        return back()->with('success', count($ids) . ' hostings suspended.');
    }
}
