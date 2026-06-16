<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\User;
use App\Providers\RouteServiceProvider;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Validation\ValidationException;

class LoginVerificationController extends Controller
{
    public function show()
    {
        if (!session('login_verification_user_id')) {
            return redirect()->route('login');
        }

        return view('auth.verify-login');
    }

    public function store(Request $request)
    {
        $request->validate([
            'code' => 'required|string',
        ]);

        $userId = session('login_verification_user_id');
        if (!$userId) {
            return redirect()->route('login');
        }

        $user = User::find($userId);

        if (!$user || $user->verification_code !== $request->code || now()->gt($user->verification_code_expires_at)) {
            throw ValidationException::withMessages([
                'code' => 'The verification code is invalid or has expired.',
            ]);
        }

        // Clear verification data
        $user->update([
            'verification_code' => null,
            'verification_code_expires_at' => null,
        ]);

        // Login the user
        Auth::login($user, session('login_remember', false));
        
        session()->forget(['login_verification_user_id', 'login_remember']);
        session()->regenerate();

        if ($user->role === 'admin') {
            return redirect()->intended(route('admin.dashboard'));
        }

        return redirect()->intended(RouteServiceProvider::HOME);
    }

    public function resend()
    {
        $userId = session('login_verification_user_id');
        if (!$userId) {
            return redirect()->route('login');
        }

        $user = User::find($userId);
        
        $code = rand(100000, 999999);
        $user->update([
            'verification_code' => $code,
            'verification_code_expires_at' => now()->addMinutes(10),
        ]);

        $user->notify(new \App\Notifications\LoginVerificationCode($code));

        return back()->with('status', 'Verification code resent.');
    }
}
