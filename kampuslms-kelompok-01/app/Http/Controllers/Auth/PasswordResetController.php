<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\User;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;

class PasswordResetController extends Controller
{
    /**
     * Menampilkan form permohonan reset kata sandi.
     */
    public function showForgotPasswordForm()
    {
        return view('auth.forgot-password');
    }

    /**
     * Membuat token reset kata sandi.
     */
    public function sendResetLink(Request $request)
    {
        $request->validate([
            'email' => 'required|email',
        ], [
            'email.required' => 'Alamat email wajib diisi.',
            'email.email' => 'Format alamat email tidak valid.',
        ]);

        $user = User::where('email', $request->email)->first();

        $flashData = [
            'success' => 'Jika alamat email terdaftar di sistem KampusLMS, tautan pemulihan kata sandi telah disiapkan.',
        ];

        if ($user) {
            $plainToken = Str::random(60);

            DB::table('password_reset_tokens')->updateOrInsert(
                ['email' => $user->email],
                [
                    'token' => Hash::make($plainToken),
                    'created_at' => now(),
                ]
            );

            // Hanya tampilkan tautan simulasi saat APP_ENV=local (JANGAN di produksi/staging)
            if (app()->isLocal()) {
                $flashData['reset_url'] = route('password.reset', [
                    'token' => $plainToken,
                    'email' => $user->email,
                ]);
            }
        }

        return back()->with($flashData);
    }

    /**
     * Menampilkan form reset kata sandi baru.
     */
    public function showResetForm(Request $request, string $token)
    {
        return view('auth.reset-password', [
            'token' => $token,
            'email' => $request->query('email', ''),
        ]);
    }

    /**
     * Menyimpan pembaruan kata sandi baru pengguna.
     */
    public function resetPassword(Request $request)
    {
        $request->validate([
            'token' => 'required|string',
            'email' => 'required|email',
            'password' => 'required|string|min:8|confirmed',
        ], [
            'password.required' => 'Kata sandi baru wajib diisi.',
            'password.min' => 'Kata sandi baru minimal 8 karakter.',
            'password.confirmed' => 'Konfirmasi kata sandi tidak cocok.',
        ]);

        $record = DB::table('password_reset_tokens')->where('email', $request->email)->first();

        if (! $record || ! Hash::check($request->token, $record->token)) {
            return back()->withInput()->withErrors([
                'email' => 'Token reset kata sandi tidak valid atau telah kedaluwarsa.',
            ]);
        }

        if (Carbon::parse($record->created_at)->addMinutes(60)->isPast()) {
            DB::table('password_reset_tokens')->where('email', $request->email)->delete();

            return back()->withInput()->withErrors([
                'email' => 'Token reset kata sandi telah kedaluwarsa. Silakan ajukan kembali.',
            ]);
        }

        $user = User::where('email', $request->email)->first();
        if (! $user) {
            return back()->withInput()->withErrors([
                'email' => 'Token reset kata sandi tidak valid atau telah kedaluwarsa.',
            ]);
        }

        $user->password = $request->password;
        $user->save();

        DB::table('password_reset_tokens')->where('email', $request->email)->delete();

        return redirect()->route('login')->with('success', 'Kata sandi berhasil diperbarui! Silakan masuk dengan kata sandi baru Anda.');
    }
}
