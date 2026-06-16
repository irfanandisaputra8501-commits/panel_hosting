<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Setting;
use Illuminate\Http\Request;

class SettingController extends Controller
{
    public function index()
    {
        $setting = Setting::first();
        return view('admin.settings.index', compact('setting'));
    }

    public function update(Request $request)
    {
        $setting = Setting::first();
        
        $validated = $request->validate([
            'site_name' => 'required|string|max:255',
            'logo' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
            'whatsapp_number' => 'required|string|max:20',
            'whatsapp_message' => 'required|string',
            'email' => 'required|email|max:255',
            'address' => 'required|string',
            'cpanel_link' => 'nullable|url|max:255',
            'phpmyadmin_link' => 'nullable|url|max:255',
        ]);

        if ($request->hasFile('logo')) {
            $path = $request->file('logo')->store('settings', 'public');
            $validated['logo'] = $path;
        }

        $setting->update($validated);

        return back()->with('success', 'Settings updated.');
    }
}
