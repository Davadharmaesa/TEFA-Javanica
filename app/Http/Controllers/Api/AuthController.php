<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Auth;
use PragmaRX\Google2FALaravel\Facade as Google2FA;

class AuthController extends Controller
{
    public function login(Request $request)
    {
        $request->validate([
            'email' => 'required|email',
            'password' => 'required'
        ]);

        $user = User::where('email', $request->email)->first();

        // 1. Cek User & Password
        if (!$user || !Hash::check($request->password, $user->password)) {
            return response()->json(['message' => 'Email atau Password Salah!'], 422);
        }

        // 2. Jika Operator/PIC/Local tanpa MFA (VIP), login langsung dan masuk
        if (app()->isLocal() || strtolower($user->role) === 'operator' || strtolower($user->role) === 'pic') {
            Auth::login($user);
            if ($request->hasSession()) {
                $request->session()->regenerate();
            }
            $user->update(["two_factor_confirmed_at" => now()]);
            return response()->json([
                'requires_2fa' => false,
                'redirect_url' => '/dashboard'
            ], 200);
        }

        // 3. Skenario A: Belum setup 2FA atau belum pernah konfirmasi scan QR (belum verifikasi OTP)
        // Jangan login dulu sebelum 2FA terverifikasi, dan jangan kunci secret di DB sebelum dikonfirmasi.
        if (empty($user->two_factor_secret) || is_null($user->two_factor_confirmed_at)) {
            $sessionKey = '2fa_pending_secret_' . $user->id;
            $secret = $user->two_factor_secret;

            if (empty($secret) && $request->hasSession()) {
                $secret = $request->session()->get($sessionKey);
            }

            if (empty($secret)) {
                $secret = Google2FA::generateSecretKey();
            }

            if ($request->hasSession()) {
                $request->session()->put($sessionKey, $secret);
            }

            $qrCodeInline = Google2FA::getQRCodeInline(
                config('app.name'),
                $user->email,
                $secret
            );

            return response()->json([
                'requires_2fa_setup' => true,
                'qr_code_url' => $qrCodeInline,
                'secret_key' => $secret,
                'user_id' => $user->id
            ]);
        }

        // 4. Skenario B: Sudah setup & terkonfirmasi, minta kode OTP 6 digit
        return response()->json([
            'requires_2fa' => true,
            'user_id' => $user->id
        ]);
    }

    public function verify2fa(Request $request)
    {
        // Validasi input
        $request->validate([
            'otp' => 'required|digits:6',
            'user_id' => 'required'
        ]);

        // Ambil user berdasarkan ID yang dikirim Alpine
        $user = User::find($request->user_id);

        if (!$user) {
            return response()->json(['message' => 'User tidak ditemukan!'], 404);
        }

        // Ambil secret dari DB atau dari sesi pending setup
        $sessionKey = '2fa_pending_secret_' . $user->id;
        $secret = $user->two_factor_secret;
        if (empty($secret) && $request->hasSession()) {
            $secret = $request->session()->get($sessionKey);
        }

        if (empty($secret)) {
            return response()->json(['message' => 'Setup 2FA belum dimulai atau sesi kadaluarsa, silakan login ulang.'], 422);
        }

        // Cek OTP pakai Google2FA
        $valid = Google2FA::verifyKey($secret, $request->otp);

        if ($valid) {
            // Simpan secret & tandai sudah dikonfirmasi secara resmi setelah OTP valid
            $user->update([
                'two_factor_secret' => $secret,
                'two_factor_confirmed_at' => now(),
            ]);

            if ($request->hasSession()) {
                $request->session()->forget($sessionKey);
            }

            // LOGIN KAN SECARA RESMI DI SINI
            Auth::login($user);
            if ($request->hasSession()) {
                $request->session()->regenerate();
            }

            // KIRIM RESPONS JSON (Ini yang bikin Alpine seneng)
            return response()->json([
                'message' => 'Login Berhasil!',
                'redirect_url' => route('dashboard')
            ], 200);
        }

        // Jika salah
        return response()->json(['message' => 'Kode OTP Salah atau Kadaluarsa!'], 422);
    }

    public function logout(Request $request)
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        if ($request->wantsJson()) {
            return response()->json(['message' => 'Logout Berhasil  !']);
        }

        return redirect()->route('login');
    }
}
