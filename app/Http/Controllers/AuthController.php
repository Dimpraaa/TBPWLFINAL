<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;     // PENTING: Untuk register & reset password
use Illuminate\Support\Facades\Password; // PENTING: Untuk fitur lupa password
use Illuminate\Auth\Events\PasswordReset;
use Illuminate\Support\Str;
use App\Models\User;

class AuthController extends Controller
{
    // --- LOGIN ---
    public function showLogin()
    {
        return view('auth.login');
    }

    public function login(Request $request)
    {
        $credentials = $request->validate([
            'email' => 'required|email',
            'password' => 'required'
        ]);

        if (Auth::attempt($credentials)) {
            $request->session()->regenerate();

            /** @var \App\Models\User $user */
            $user = Auth::user();

            if ($user->isAdmin()) {
                return redirect()->intended('/admin/dashboard');
            }
            if ($user->isBarista()) {
                return redirect()->intended('/barista/dashboard');
            }
            return redirect()->intended('/menu');
        }

        return back()->withErrors(['email' => 'Kredensial salah!']);
    }

    // --- REGISTER ---
    public function showRegister()
    {
        return view('auth.register');
    }

    public function register(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|string|email|max:255|unique:users',
            'password' => 'required|string|min:8|confirmed',
        ]);

        User::create([
            'name' => $request->name,
            'email' => $request->email,
            'password' => Hash::make($request->password),
            'role' => 'customer'
        ]);

        return redirect('/login')->with('success', 'Registrasi berhasil! Silakan login.');
    }

    // --- LOGOUT ---
    public function logout(Request $request)
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();
        return redirect('/login');
    }

    // --- LUPA PASSWORD ---

    // 1. Form Input Email
    public function showForgotPassword()
    {
        return view('auth.forgot-password');
    }

    // 2. Kirim Email Reset
    // Ganti method sendResetLink yang lama dengan ini:
    public function sendResetLink(Request $request)
    {
        $request->validate(['email' => 'required|email']);

        // 1. Cari User berdasarkan email
        $user = User::where('email', $request->email)->first();

        // 2. Jika user tidak ditemukan
        if (!$user) {
            return back()->withErrors(['email' => "Kami tidak dapat menemukan pengguna dengan alamat email tersebut."]);
        }

        // 3. Buat Token Reset Password secara manual
        $token = Password::createToken($user);

        // 5. Ubah flow menjadi Direct Redirect
        // Langsung arahkan user ke halaman reset password tanpa halaman "Link Sent"
        return redirect()->route('password.reset', $token)->with('email', $request->email);
    }

    // 3. Form Reset Password
    public function showResetPassword($token)
    {
        return view('auth.reset-password', ['token' => $token]);
    }

    // 4. Proses Simpan Password Baru
    public function resetPassword(Request $request)
    {
        $request->validate([
            'token' => 'required',
            'email' => 'required|email',
            'password' => 'required|min:8|confirmed',
        ]);

        $status = Password::reset($request->only('email', 'password', 'password_confirmation', 'token'), function ($user, $password) {
            $user->forceFill([
                'password' => Hash::make($password)
            ])->setRememberToken(Str::random(60));

            $user->save();

            event(new PasswordReset($user));
        });

        if ($status === Password::PASSWORD_RESET) {
            return redirect()->route('login')->with('success', 'Password berhasil direset! Silakan login.');
        }

        return back()->withErrors(['email' => [__($status)]]);
    }
}
