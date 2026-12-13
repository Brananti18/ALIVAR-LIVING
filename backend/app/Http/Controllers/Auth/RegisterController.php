<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\ValidationException;
use Illuminate\View\View;

class RegisterController extends Controller
{
    /**
     * Menampilkan halaman registrasi khusus calon penyewa.
     */
    public function showRegistrationForm(): View
    {
        return view('auth.register');
    }

    /**
     * Memproses registrasi akun penyewa baru (1 email = 1 akun, role terkunci 'user').
     */
    public function register(Request $request): RedirectResponse
    {
        $request->merge([
            'name' => trim((string) $request->input('name')),
            'email' => strtolower(trim((string) $request->input('email'))),
        ]);

        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'string', 'email', 'max:255', 'unique:users,email'],
            'password' => ['required', 'string', 'min:8', 'confirmed'],
        ], [
            'name.required' => 'Nama lengkap wajib diisi.',
            'name.max' => 'Nama lengkap maksimal 255 karakter.',
            'email.required' => 'Email wajib diisi.',
            'email.email' => 'Format email tidak valid.',
            'email.max' => 'Email maksimal 255 karakter.',
            'email.unique' => 'Email ini sudah terdaftar. Setiap pengguna hanya dapat memiliki satu akun.',
            'password.required' => 'Password wajib diisi.',
            'password.min' => 'Password minimal 8 karakter.',
            'password.confirmed' => 'Konfirmasi password tidak cocok.',
        ]);

        // Pastikan uniqueness email bersifat case-insensitive lintas database (MySQL/SQLite).
        $alreadyExists = User::whereRaw('LOWER(email) = ?', [$validated['email']])->exists();

        if ($alreadyExists) {
            throw ValidationException::withMessages([
                'email' => 'Email ini sudah terdaftar. Setiap pengguna hanya dapat memiliki satu akun.',
            ]);
        }

        // Role selalu dikunci menjadi 'user' (Penyewa) demi keamanan.
        // Akun Admin dan Pemilik tidak dapat dibuat melalui registrasi mandiri.
        User::create([
            'name' => $validated['name'],
            'email' => $validated['email'],
            'password' => $validated['password'],
            'role' => 'user',
        ]);

        return redirect()
            ->route('login')
            ->withInput(['email' => $validated['email']])
            ->with('success', 'Registrasi akun penyewa berhasil! Silakan masuk menggunakan email dan password Anda.');
    }
}
