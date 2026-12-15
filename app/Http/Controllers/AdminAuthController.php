<?php
namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\Support\Facades\Auth;

class AdminAuthController extends \App\Http\Controllers\Controller
{
    public function showLogin(Request $request)
    {
        if ($request->user('web')?->is_admin) {
            return redirect()->route('admin.dashboard');
        }

        return response()->view('admin.login')->header('Cache-Control', 'private, no-store');
    }
    public function login(Request $request)
    {
        $credentials = $request->validate([
            'email' => ['required', 'string', 'email', 'max:255'],
            'password' => ['required', 'string', 'max:255'],
        ]);
        $guard = Auth::guard('web');
        if ($guard->attempt($credentials + ['is_admin' => true])) {
            $request->session()->regenerate(true);
            $request->session()->put('admin.password_fingerprint', $guard->hashPasswordForCookie($guard->user()->getAuthPassword()));
            return redirect()->route('admin.dashboard');
        }
        return back()->withErrors(['email'=>'Email atau password tidak sesuai.'])->onlyInput('email');
    }
    public function updateProfile(Request $request)
    {
        $admin = $request->user('web');
        $data = $request->validate([
            'current_password' => ['required', 'string', 'current_password:web'],
            'username' => ['nullable', 'required_without:password', 'string', 'min:4', 'max:50',
                'regex:/^[a-zA-Z0-9][a-zA-Z0-9._-]*$/', Rule::unique('users')->ignore($admin),
                Rule::unique('student_accounts', 'username')],
            'password' => ['nullable', 'string', 'min:12', 'max:72', 'confirmed', 'different:current_password'],
        ], [
            'current_password.current_password' => 'Kata sandi saat ini salah.',
            'username.required_without' => 'Isi username atau kata sandi baru.',
            'username.unique' => 'Username sudah digunakan.',
            'username.regex' => 'Awali dengan huruf atau angka. Gunakan huruf, angka, titik, garis bawah atau tanda hubung.',
            'password.confirmed' => 'Konfirmasi kata sandi belum cocok.',
            'password.min' => 'Kata sandi baru minimal 12 karakter.',
        ]);

        if ($request->filled('username')) $admin->username = $data['username'];
        if ($request->filled('password')) $admin->password = $data['password'];
        $admin->save();
        $request->session()->regenerate(true);
        $request->session()->put('admin.password_fingerprint', Auth::guard('web')->hashPasswordForCookie($admin->getAuthPassword()));

        return back()->with('success', 'Akun administrator berhasil diperbarui.');
    }

    public function logout(Request $request)
    {
        Auth::guard('web')->logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();


        return redirect()->route('login');
    }
}
