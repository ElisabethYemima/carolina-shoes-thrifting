<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;

class ResetPasswordController extends Controller
{
    // Menampilkan form langsung di /password/reset
    public function showResetForm()
    {
        return view('auth.passwords.reset');
    }

    // Memproses kecocokan Email + Nomor HP dan menyimpan password baru
    public function reset(Request $request)
    {
        $request->validate([
            'email'    => ['required', 'email'],
            'mobile'   => ['required', 'string'],
            'password' => ['required', 'string', 'min:8', 'confirmed'],
        ], [
            'email.required'     => 'Email wajib diisi.',
            'mobile.required'    => 'Nomor HP wajib diisi.',
            'password.confirmed' => 'Konfirmasi password tidak cocok.',
            'password.min'       => 'Password minimal 8 karakter.',
        ]);

        // Cocokkan Email dan Nomor HP di database
        $user = User::where('email', $request->email)
                    ->where('mobile', $request->mobile)
                    ->first();

        if (!$user) {
            return back()
                ->withInput($request->only('email', 'mobile'))
                ->withErrors(['email' => 'Email dan Nomor HP tidak cocok dengan data kami.']);
        }

        // Langsung simpan password baru
        $user->password = Hash::make($request->password);
        $user->save();

        return redirect()->route('login')->with('status', 'Password berhasil diubah! Silakan login dengan password baru Anda.');
    }
}
