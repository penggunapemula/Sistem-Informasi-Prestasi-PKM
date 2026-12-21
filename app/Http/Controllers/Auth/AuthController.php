<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\RateLimiter;
use Illuminate\Support\Str;
use Illuminate\Validation\ValidationException;

class AuthController extends Controller
{
    public function showLogin()
    {
        return view(config('simak.mode') === 'simak' ? 'auth.simak-required' : 'auth.login');
    }

    public function login(Request $request)
    {
        abort_if(config('simak.mode') === 'simak', 404); // login dikelola SIMAK-NG

        $credentials = $request->validate(['email' => ['required', 'email'], 'password' => ['required', 'string']]);

        // Pembatasan percobaan masuk (per email + IP) untuk mencegah tebak kata sandi.
        $throttleKey = Str::lower($credentials['email']).'|'.$request->ip();
        if (RateLimiter::tooManyAttempts($throttleKey, 5)) {
            throw ValidationException::withMessages(['email' => 'Terlalu banyak percobaan masuk. Coba lagi dalam '.RateLimiter::availableIn($throttleKey).' detik.']);
        }

        // is_active => akun nonaktif tidak dapat masuk.
        if (! Auth::attempt($credentials + ['is_active' => true], $request->boolean('remember'))) {
            RateLimiter::hit($throttleKey, 60);
            throw ValidationException::withMessages(['email' => 'Email atau kata sandi salah, atau akun tidak aktif.']);
        }
        RateLimiter::clear($throttleKey);

        $request->session()->regenerate();

        return redirect()->intended(route(Auth::user()->role->dashboardRoute()));
    }

    public function logout(Request $request)
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        // Dalam mode SIMAK, sesi utama ada di SIMAK-NG: kembali ke portal.
        return config('simak.mode') === 'simak' ? redirect()->away(config('simak.portal_url')) : redirect()->route('login');
    }
}
