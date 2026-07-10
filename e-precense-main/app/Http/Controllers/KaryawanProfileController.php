<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Storage;

class KaryawanProfileController extends Controller
{
    /**
     * Tampilkan form edit profil
     */
    public function editProfile()
    {
        $user = Auth::user();
        $karyawan = $user->karyawan;
        return view('karyawan.profile', compact('user', 'karyawan'));
    }

    /**
     * Update profil karyawan
     */
    public function updateProfile(Request $request)
    {
        $user = Auth::user();
        $karyawan = $user->karyawan;

        $request->validate([
            'name'  => 'required|string|max:255',
            'no_hp' => 'nullable|string|max:20',
            'photo' => 'nullable|image|mimes:jpeg,png,jpg|max:2048',
        ]);

        // Update user name
        $user->name = $request->name;
        $user->save();

        // Update karyawan data
        if ($karyawan) {
            $karyawan->no_hp = $request->no_hp;

            if ($request->hasFile('photo')) {
                // Hapus foto lama jika ada
                if ($karyawan->photo && Storage::disk('public')->exists($karyawan->photo)) {
                    Storage::disk('public')->delete($karyawan->photo);
                }
                $path = $request->file('photo')->store('photos', 'public');
                $karyawan->photo = $path;
            }

            $karyawan->save();
        }

        return redirect()->route('karyawan.profile')->with('success', 'Profil berhasil diperbarui!');
    }

    /**
     * Tampilkan form ganti password
     */
    public function editPassword()
    {
        return view('karyawan.password');
    }

    /**
     * Update password karyawan
     */
    public function updatePassword(Request $request)
    {
        $request->validate([
            'current_password' => 'required',
            'password'         => 'required|string|min:6|confirmed',
        ], [
            'current_password.required' => 'Password lama wajib diisi.',
            'password.required'         => 'Password baru wajib diisi.',
            'password.min'              => 'Password baru minimal 6 karakter.',
            'password.confirmed'        => 'Konfirmasi password tidak cocok.',
        ]);

        $user = Auth::user();

        // Cek password lama
        if (!Hash::check($request->current_password, $user->password)) {
            return back()->with('error', 'Password lama tidak sesuai!');
        }

        $user->password = Hash::make($request->password);
        $user->save();

        return redirect()->route('karyawan.password')->with('success', 'Password berhasil diubah!');
    }
}
