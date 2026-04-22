<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;
use Laravel\Socialite\Facades\Socialite;

class SocialAuthController extends Controller
{
    public function redirect(string $provider)
    {
        return Socialite::driver($provider)->redirect();
    }

    public function callback(string $provider)
    {
        try {
            $socialUser = Socialite::driver($provider)->user();
        } catch (\Exception $e) {
            return redirect()->route('login')->with('error', 'Authentication failed');
        }

        $user = User::where($provider . '_id', $socialUser->id)
            ->orWhere('email', $socialUser->email)
            ->first();

        if ($user) {
            // Update social ID if not set
            if (!$user->{$provider . '_id'}) {
                $user->update([
                    $provider . '_id' => $socialUser->id,
                    'avatar' => $socialUser->avatar,
                ]);
            }
            
            // Auto-verify if logging in via social
            if (!$user->email_verified_at) {
                $user->forceFill(['email_verified_at' => now()])->save();
            }
        } else {
            // Create new user
            $user = User::create([
                'name' => $socialUser->name ?? $socialUser->nickname,
                'email' => $socialUser->email,
                'password' => Hash::make(Str::random(24)),
                'role' => User::ROLE_USER,
                $provider . '_id' => $socialUser->id,
                'avatar' => $socialUser->avatar,
                'email_verified_at' => now(), // Auto-verify
            ]);
        }

        Auth::login($user);

        return redirect()->intended(route('dashboard', absolute: false));
    }
}
