<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\User;
use Illuminate\Support\Facades\Auth;
use App\Providers\RouteServiceProvider;

use App\Notifications\VerificationCodeNotification;

class VerifyEmailCodeController extends Controller
{
    public function show()
    {
        return view('auth.verify-code');
    }

    public function resend(Request $request)
    {
        $user = Auth::user();
        $code = rand(100000, 999999);
        
        $user->verification_code = $code;
        $user->verification_code_expires_at = now()->addMinutes(3);
        $user->save();

        $user->notify(new VerificationCodeNotification($code));

        return back()->with('status', 'Kode verifikasi baru telah dikirim ke email Anda.');
    }

    public function verify(Request $request)
    {
        $request->validate([
            'code' => 'required|numeric',
        ]);

        $user = Auth::user();

        if ($user->verification_code_expires_at && now()->gt($user->verification_code_expires_at)) {
            return back()->withErrors(['code' => 'Kode verifikasi telah kedaluwarsa. Silakan kirim ulang kode baru.']);
        }

        if ($request->code == $user->verification_code) {
            $user->email_verified_at = now();
            $user->verification_code = null;
            $user->verification_code_expires_at = null;
            $user->save();

            return redirect()->intended(RouteServiceProvider::HOME);
        }

        return back()->withErrors(['code' => 'Kode verifikasi tidak cocok.']);
    }
}
