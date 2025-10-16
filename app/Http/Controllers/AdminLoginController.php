<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Log;
use App\Models\Admin;

class AdminLoginController extends Controller
{
    /**
     * Menampilkan form login admin
     */
    public function showLoginForm()
    {
        return view('auth.login');
    }

    /**
     * Proses login admin
     */
    public function login(Request $request)
    {
        $request->validate([
            'email'    => 'required|email',
            'password' => 'required'
        ]);

        $admin = Admin::where('email', $request->email)->first();

        // Jika admin tidak ditemukan
        if (!$admin) {
            Log::warning('🔐 [LOGIN GAGAL] Email admin tidak ditemukan', [
                'email' => $request->email,
                'ip' => $request->ip(),
                'time' => now()->toDateTimeString(),
            ]);

            return back()->withErrors(['login' => 'Email tidak ditemukan.'])->withInput();
        }

        // Jika password salah
        if (!Hash::check($request->password, $admin->password)) {
            Log::warning('🔐 [LOGIN GAGAL] Password salah', [
                'email' => $request->email,
                'ip' => $request->ip(),
                'time' => now()->toDateTimeString(),
            ]);

            return back()->withErrors(['login' => 'Password salah.'])->withInput();
        }

        // Jika berhasil login
        Auth::guard('admin')->login($admin);

        Log::info('✅ [LOGIN SUKSES] Admin berhasil login', [
            'admin_id' => $admin->id,
            'email' => $admin->email,
            'ip' => $request->ip(),
            'time' => now()->toDateTimeString(),
        ]);

        return redirect()->route('admin.dashboard');
    }

    /**
     * Logout admin
     */
    public function logout(Request $request)
    {
        $admin = Auth::guard('admin')->user();

        Log::info('🚪 [LOGOUT] Admin keluar dari sistem', [
            'admin_id' => $admin?->id,
            'email' => $admin?->email,
            'ip' => $request->ip(),
            'time' => now()->toDateTimeString(),
        ]);

        Auth::guard('admin')->logout();

        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('login')->with('success', 'Anda berhasil logout.');
    }
}
