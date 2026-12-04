<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rules\Password;

class AuthController extends Controller
{
    public function showLogin()
    {
        if (Auth::check()) {
            return Auth::user()->role === 'admin'
                ? redirect()->route('admin.dashboard')
                : redirect()->route('player.profile');
        }

        return view('auth.login');
    }

    public function login(Request $request)
    {
        $credentials = $request->validate([
            'email' => ['required', 'email'],
            'password' => ['required', 'string'],
        ], [
            'email.required' => 'Email wajib diisi.',
            'email.email' => 'Format email tidak valid.',
            'password.required' => 'Password wajib diisi.',
        ]);

        $remember = $request->boolean('remember');

        if (Auth::attempt($credentials, $remember)) {
            $request->session()->regenerate();
            $user = Auth::user();

            if (!($user instanceof User)) {
                throw new \LogicException('The authenticated user must be an application user.');
            }

            if ($user->role === 'admin') {
                return redirect()->intended(route('admin.dashboard'))->with('success', 'Selamat datang di Dashboard Admin WIKCUP!');
            }

            if (
                $user->isPlayer()
                && Cache::store('file')->has(User::passwordChangeRequiredCacheKey($user->id_user))
            ) {
                return redirect()->route('player.password.change');
            }

            return redirect()->intended(route('player.profile'))
                ->with('success', 'Selamat datang kembali, ' . $user->name . '!')
                ->with('just_logged_in', true);
        }

        return back()->withErrors([
            'email' => 'Kombinasi email dan password yang Anda masukkan tidak sesuai.',
        ])->onlyInput('email');
    }

    public function showRegister()
    {
        if (Auth::check()) {
            return redirect()->route('player.profile');
        }

        return view('auth.register');
    }

    public function register(Request $request)
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:100'],
            'email' => ['required', 'string', 'email', 'max:100', 'unique:ms_users,email'],
            'password' => [
                'required',
                'string',
                Password::min(8)
                    ->letters()
                    ->mixedCase()
                    ->numbers()
                    ->symbols(),
                'confirmed',
            ],
        ], [
            'name.required' => 'Nama lengkap wajib diisi.',
            'email.required' => 'Email wajib diisi.',
            'email.email' => 'Format email tidak valid.',
            'email.unique' => 'Email sudah terdaftar. Silakan login atau gunakan email lain.',
            'password.required' => 'Password wajib diisi.',
            'password.confirmed' => 'Konfirmasi password tidak cocok.',
        ]);

        User::create([
            'name' => $validated['name'],
            'email' => $validated['email'],
            'password' => Hash::make($validated['password']),
            'role' => 'pemain', // role otomatis pemain
        ]);

        return redirect()->route('login')->with('success', 'Akun berhasil dibuat! Silakan masuk dengan email dan password yang telah Anda daftarkan.');
    }

    public function showRequiredPasswordChange()
    {
        $user = Auth::user();
        if (!($user instanceof User)) {
            abort(403);
        }
        abort_unless($user->isPlayer(), 403);

        if (!Cache::store('file')->has(User::passwordChangeRequiredCacheKey($user->id_user))) {
            return redirect()->route('player.profile');
        }

        return view('auth.change-password');
    }

    public function updateRequiredPassword(Request $request)
    {
        $user = Auth::user();
        if (!($user instanceof User)) {
            abort(403);
        }
        abort_unless($user->isPlayer(), 403);

        $cacheKey = User::passwordChangeRequiredCacheKey($user->id_user);
        if (!Cache::store('file')->has($cacheKey)) {
            return redirect()->route('player.profile');
        }

        $validated = $request->validate([
            'password' => [
                'required',
                'string',
                Password::min(8)->letters()->mixedCase()->numbers()->symbols(),
                'confirmed',
            ],
        ], [
            'password.required' => 'Password baru wajib diisi.',
            'password.confirmed' => 'Konfirmasi password baru tidak cocok.',
        ]);

        $user->update([
            'password' => Hash::make($validated['password']),
        ]);

        Cache::store('file')->forget($cacheKey);

        return redirect()->route('player.profile')->with('success', 'Password berhasil diperbarui.');
    }

    public function logout(Request $request)
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('home')->with('info', 'Anda telah berhasil logout.');
    }
}
