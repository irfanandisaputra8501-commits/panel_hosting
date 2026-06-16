<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\HostingPackage;
use Illuminate\Http\Request;

class PackageController extends Controller
{
    public function index(Request $request)
    {
        $search = $request->query('search');
        $perPage = $request->query('per_page', 10);

        $packages = HostingPackage::query()
            ->when($search, function($query) use ($search) {
                $query->where('name', 'like', "%{$search}%");
            })
            ->latest()
            ->paginate($perPage)
            ->withQueryString();

        return view('admin.packages.index', compact('packages', 'search', 'perPage'));
    }

    public function create()
    {
        return view('admin.packages.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'price' => 'nullable|numeric|min:0',
            'price_monthly' => 'required|numeric|min:0',
            'price_yearly' => 'required|numeric|min:0',
            'storage' => 'required|numeric|min:0',
            'storage_unit' => 'required|string|in:MB,GB,TB',
            'bandwidth' => 'required|string',
            'duration' => 'nullable|integer|min:1',
            'description' => 'nullable|string',
        ]);

        HostingPackage::create($validated);

        return redirect()->route('admin.packages.index')->with('success', 'Package created successfully.');
    }

    public function edit(HostingPackage $package)
    {
        return view('admin.packages.edit', compact('package'));
    }

    public function update(Request $request, HostingPackage $package)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'price' => 'nullable|numeric|min:0',
            'price_monthly' => 'required|numeric|min:0',
            'price_yearly' => 'required|numeric|min:0',
            'storage' => 'required|numeric|min:0',
            'storage_unit' => 'required|string|in:MB,GB,TB',
            'bandwidth' => 'required|string',
            'duration' => 'nullable|integer|min:1',
            'description' => 'nullable|string',
        ]);

        $package->update($validated);

        return redirect()->route('admin.packages.index')->with('success', 'Package updated successfully.');
    }

    public function destroy(HostingPackage $package)
    {
        $package->delete();
        return redirect()->route('admin.packages.index')->with('success', 'Package deleted successfully.');
    }

    public function bulkDestroy(Request $request)
    {
        $ids = $request->input('ids', []);
        if (empty($ids)) {
            return back()->with('error', 'No packages selected.');
        }

        HostingPackage::whereIn('id', $ids)->delete();
        return back()->with('success', count($ids) . ' packages deleted.');
    }
}
