<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;

class AuthController extends Controller
{
    /**
     * Daftar role yang boleh masuk ke area /admin
     */
    private array $adminRoles = [
        'super_admin',
        'admin',
        'fo_manager',
        'frontdesk',
        'accounting',
        'night_auditor',
        // tambahkan role lain di sini kalau perlu
    ];

    /**
     * Helper: cek apakah user boleh akses admin area
     */
    protected function canAccessAdmin($user): bool
    {
        // Kalau sudah pakai kolom 'role'
        if (! is_null($user->role ?? null)) {
            return in_array($user->role, $this->adminRoles, true);
        }

        // Fallback: kalau masih ada kolom is_admin (lama)
        return (bool) ($user->is_admin ?? false);
    }

    public function showLoginForm()
    {
        if (Auth::check() && $this->canAccessAdmin(Auth::user())) {
            // langsung ke dashboard admin kalau sudah login
            return redirect()->route('admin.dashboard');
        }

        return view('admin.auth.login');
    }

    public function login(Request $request)
    {
        $request->validate([
            'email'    => ['required', 'email'],
            'password' => ['required'],
        ]);

        $credentials = $request->only('email', 'password');

        if (Auth::attempt($credentials, $request->boolean('remember'))) {
            $user = Auth::user();

            // Cek role / hak akses
            if (! $this->canAccessAdmin($user)) {
                Auth::logout();

                return back()
                    ->withErrors(['email' => 'Anda tidak memiliki akses admin.'])
                    ->onlyInput('email');
            }

            $request->session()->regenerate();

            // Pakai intended supaya kalau akses /admin/... langsung diarahkan ke sana
            return redirect()->intended(route('admin.dashboard'));
        }

        return back()
            ->withErrors(['email' => 'Email atau password salah.'])
            ->onlyInput('email');
    }

    public function logout(Request $request)
    {
        Auth::logout();

        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('admin.login');
    }

    public function account()
    {
        $user = auth()->user();

        return view('admin.account', [
            'user' => $user,
        ]);
    }

    public function updateAccount(Request $request)
    {
        $user = auth()->user();

        $data = $request->validate([
            'name'  => ['required', 'string', 'max:255'],
            'email' => ['required', 'email', 'max:255', 'unique:users,email,' . $user->id],
            'password' => ['nullable', 'confirmed', 'min:6'],
        ]);

        $user->name  = $data['name'];
        $user->email = $data['email'];

        if (!empty($data['password'])) {
            $user->password = Hash::make($data['password']);
        }

        $user->save();

        return back()->with('success', 'Profil akun berhasil diperbarui.');
    }
}
