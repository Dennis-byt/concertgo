<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Log;
use Laravel\Socialite\Facades\Socialite;

class GoogleController extends Controller
{
    /**
     * Redirect user ke halaman login Google.
     */
    public function redirectToGoogle()
    {
        // 🔹 Simpan halaman asal (misalnya halaman tiket)
        session(['url.intended' => url()->previous()]);

        return Socialite::driver('google')
            ->scopes(['openid', 'profile', 'email'])
            ->redirect();
    }

    /**
     * Handle callback dari Google setelah login.
     */
    public function handleGoogleCallback()
    {
        try {
            // Ambil data dari Google
            $googleUser = Socialite::driver('google')->stateless()->user();

            Log::info('Google user raw data', (array) $googleUser);

            // Simpan / update user ke database
            $user = User::updateOrCreate(
                ['email' => $googleUser->getEmail()],
                [
                    'name'       => $googleUser->getName(),
                    'google_id'  => $googleUser->getId(),
                    'provider'   => 'google',
                    'avatar'     => $googleUser->getAvatar(),
                    'password'   => null, // karena login lewat Google
                ]
            );

            // Login user
            Auth::login($user);

            Log::info('✅ Google login success', [
                'user_id'   => $user->id,
                'email'     => $user->email,
                'google_id' => $user->google_id,
                'name'      => $user->name,
            ]);

            // 🔹 Redirect ke halaman asal, atau ke '/' jika tidak ada
            return redirect()->intended('/')
                ->with('success', 'Berhasil login dengan Google!');
        } catch (\Exception $e) {
            Log::error('❌ Google login error: ' . $e->getMessage(), [
                'trace' => $e->getTraceAsString(),
            ]);

            return redirect('/')
                ->with('error', 'Gagal login dengan Google, silakan coba lagi.');
        }
    }

    /**
     * Logout user dari aplikasi.
     */
    public function logout()
    {
        try {
            $user = Auth::user();
            Auth::logout();

            // Hapus session & regenerate CSRF token
            request()->session()->invalidate();
            request()->session()->regenerateToken();

            Log::info('👋 User logged out successfully', [
                'email' => $user->email ?? 'unknown',
                'time'  => now()->toDateTimeString(),
            ]);

            // 🔹 Setelah logout, kembali ke halaman utama
            return redirect('/')
                ->with('success', 'Anda telah logout.');
        } catch (\Exception $e) {
            Log::error('❌ Logout error: ' . $e->getMessage());

            return redirect('/')
                ->with('error', 'Terjadi kesalahan saat logout.');
        }
    }
}
