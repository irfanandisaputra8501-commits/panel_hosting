<?php

namespace App\Http\Controllers;

use App\Models\Newsletter;
use Illuminate\Http\Request;

class NewsletterController extends Controller
{
    public function subscribe(Request $request)
    {
        $request->validate([
            'email' => 'required|email|unique:newsletters,email',
        ], [
            'email.unique' => 'Email ini sudah terdaftar di newsletter kami.',
            'email.required' => 'Mohon masukkan email Anda.',
            'email.email' => 'Format email tidak valid.',
        ]);

        Newsletter::create([
            'email' => $request->email,
        ]);

        return back()->with('success', 'Terima kasih! Anda telah terdaftar di newsletter kami.');
    }
}
