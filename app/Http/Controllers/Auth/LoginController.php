<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Http\Requests\Auth\LoginRequest;
use App\Models\FailedLogin;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class LoginController extends Controller
{
    public function showLoginForm()
    {
        return view('auth.login');
    }

    public function login(LoginRequest $request)
    {
        $credentials = $request->only('email', 'password');

        // Cek lockout: 10 failed attempts dalam 15 menit
        $recentFails = FailedLogin::where('email', $credentials['email'])
            ->where('created_at', '>=', now()->subMinutes(15))
            ->count();

        if ($recentFails >= 10) {
            return back()
                ->withInput($request->only('email'))
                ->withErrors(['email' => 'Akun terkunci sementara. Coba lagi dalam 15 menit.']);
        }

        // Cek user aktif
        $user = User::where('email', $credentials['email'])->first();
        if ($user && ! $user->is_active) {
            return back()
                ->withInput($request->only('email'))
                ->withErrors(['email' => 'Akun Anda tidak aktif. Hubungi admin.']);
        }

        if (Auth::attempt($credentials, $request->boolean('remember'))) {
            $request->session()->regenerate();

            // Update last login
            $user = Auth::user();
            $user->update([
                'last_login_at' => now(),
                'last_login_ip' => $request->ip(),
            ]);

            // Redirect berdasar force_password_change
            if ($user->force_password_change) {
                return redirect()->route('password.change');
            }

            return redirect()->intended($this->redirectPath($user));
        }

        // Log failed login
        FailedLogin::create([
            'email' => $credentials['email'],
            'ip_address' => $request->ip(),
            'user_agent' => $request->userAgent(),
        ]);

        return back()
            ->withInput($request->only('email'))
            ->withErrors(['email' => 'Email atau password salah.']);
    }

    public function logout(Request $request)
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect('/');
    }

    /**
     * Redirect path berdasarkan role user.
     */
    protected function redirectPath(User $user): string
    {
        if ($user->hasRole('pemohon')) {
            return '/pemohon';
        }

        return '/admin';
    }
}
