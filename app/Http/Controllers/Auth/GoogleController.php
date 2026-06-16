<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Laravel\Socialite\Facades\Socialite;
use Illuminate\Support\Str;

class GoogleController extends Controller
{
    public function redirectToGoogle()
    {
        return Socialite::driver('google')->redirect();
    }

    public function handleGoogleCallback()
    {
        try {
            $user = Socialite::driver('google')->user();
            
            $finduser = User::where('google_id', $user->id)
                            ->orWhere('email', $user->email)
                            ->first();

            if($finduser){
                // Update Google ID if not set
                if (!$finduser->google_id) {
                    $finduser->update([
                        'google_id' => $user->id,
                        'avatar' => $user->avatar,
                    ]);
                }
                
                // Generate Verification Code for 2FA consistency
                $code = rand(100000, 999999);
                $finduser->update([
                    'verification_code' => $code,
                    'verification_code_expires_at' => now()->addMinutes(10),
                ]);

                // Send Email
                $finduser->notify(new \App\Notifications\LoginVerificationCode($code));

                // Store user ID in session for verification
                session(['login_verification_user_id' => $finduser->id, 'login_remember' => true]);

                return redirect()->route('login.verify');
            }else{
                $newUser = User::create([
                    'name' => $user->name,
                    'email' => $user->email,
                    'google_id'=> $user->id,
                    'avatar' => $user->avatar,
                    'password' => Hash::make(Str::random(24)),
                    'role' => 'user'
                ]);

                // Generate Verification Code
                $code = rand(100000, 999999);
                $newUser->update([
                    'verification_code' => $code,
                    'verification_code_expires_at' => now()->addMinutes(10),
                ]);

                // Send Email
                $newUser->notify(new \App\Notifications\LoginVerificationCode($code));

                // Store user ID in session for verification
                session(['login_verification_user_id' => $newUser->id, 'login_remember' => true]);

                return redirect()->route('login.verify');
            }

        } catch (\Exception $e) {
            return redirect('login')->with('error', 'Something went wrong while logging in with Google.');
        }
    }
}
