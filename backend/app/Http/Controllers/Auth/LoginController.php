<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Validation\ValidationException;

class LoginController extends Controller
{
    public function login(Request $request)
    {
        $credentials = $request->validate([
            'email' => ['required', 'email'],
            'password' => ['required', 'string'],
        ]);

        $rawEmail = trim((string) $credentials['email']);
        $normalizedEmail = strtolower($rawEmail);
        $remember = $request->boolean('remember');

        $authenticated = Auth::guard('web')->attempt([
            'email' => $normalizedEmail,
            'password' => $credentials['password'],
        ], $remember);

        if (! $authenticated && $normalizedEmail !== $rawEmail) {
            $authenticated = Auth::guard('web')->attempt([
                'email' => $rawEmail,
                'password' => $credentials['password'],
            ], $remember);
        }

        if (! $authenticated) {
            throw ValidationException::withMessages([
                'email' => 'Email atau password yang kamu masukkan salah.',
            ]);
        }

        $request->session()->regenerate();

        $user = Auth::guard('web')->user();

       return match ($user->role) {
    'admin' => redirect()->route('dashboard.admin'),
    'pemilik' => redirect()->route('dashboard.kamar'),
    'user' => redirect()->route('dashboard.user'),
    default => $this->logoutInvalidRole($request),
};
    }

    private function logoutInvalidRole(Request $request)
    {
        Auth::guard('web')->logout();

        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect('/')
            ->withErrors(['email' => 'Role akun tidak dikenali.']);
    }

    public function logout(Request $request)
    {
        Auth::guard('web')->logout();

        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('login');
    }
}
