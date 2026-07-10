<?php

namespace App\Http\Controllers;

use App\Models\Karyawan;
use App\Models\User;
use App\Imports\KaryawanImport;
use App\Exports\KaryawanTemplateExport;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Storage;
use Maatwebsite\Excel\Facades\Excel;

class KaryawanController extends Controller
{
    public function index()
    {
        $karyawans = Karyawan::with('user')->latest()->get();
        return view('admin.karyawan.index', compact('karyawans'));
    }

    public function create()
    {
        return view('admin.karyawan.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|string|email|unique:users,email',
            'password' => 'required|string|min:6',
            'nik' => 'required|string|unique:karyawans,nik',
            'jabatan' => 'required|string',
            'no_hp' => 'required|string',
            'photo' => 'nullable|image|mimes:jpeg,png,jpg|max:2048',
        ]);

        $user = User::create([
            'name' => $request->name,
            'email' => $request->email,
            'password' => Hash::make($request->password),
            'role' => 'karyawan',
            'is_active' => true, // Admin-created users are active by default
        ]);

        $karyawanData = [
            'user_id' => $user->id,
            'nik' => $request->nik,
            'jabatan' => $request->jabatan,
            'no_hp' => $request->no_hp,
        ];

        if ($request->hasFile('photo')) {
            $path = $request->file('photo')->store('photos', 'public');
            $karyawanData['photo'] = $path;
        }

        Karyawan::create($karyawanData);

        return redirect()->route('karyawan.index')->with('success', 'Data Karyawan berhasil ditambahkan!');
    }

    public function show(Karyawan $karyawan)
    {
        return view('admin.karyawan.show', compact('karyawan'));
    }

    public function edit(Karyawan $karyawan)
    {
        $karyawan->load('user');
        return view('admin.karyawan.edit', compact('karyawan'));
    }

    public function update(Request $request, Karyawan $karyawan)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|string|email|unique:users,email,' . $karyawan->user_id,
            'nik' => 'required|string|unique:karyawans,nik,' . $karyawan->id,
            'jabatan' => 'required|string',
            'no_hp' => 'required|string',
            'password' => 'nullable|string|min:6',
            'photo' => 'nullable|image|mimes:jpeg,png,jpg|max:2048',
        ]);

        $userData = [
            'name' => $request->name,
            'email' => $request->email,
        ];

        if ($request->filled('password')) {
            $userData['password'] = Hash::make($request->password);
        }

        $karyawan->user->update($userData);

        $karyawanData = [
            'nik' => $request->nik,
            'jabatan' => $request->jabatan,
            'no_hp' => $request->no_hp,
        ];

        if ($request->hasFile('photo')) {
            if ($karyawan->photo && Storage::disk('public')->exists($karyawan->photo)) {
                Storage::disk('public')->delete($karyawan->photo);
            }
            $path = $request->file('photo')->store('photos', 'public');
            $karyawanData['photo'] = $path;
        }

        $karyawan->update($karyawanData);

        return redirect()->route('karyawan.index')->with('success', 'Data Karyawan berhasil diperbarui!');
    }

    public function destroy(Karyawan $karyawan)
    {
        if ($karyawan->photo && Storage::disk('public')->exists($karyawan->photo)) {
            Storage::disk('public')->delete($karyawan->photo);
        }
        
        if ($karyawan->user) {
            $karyawan->user->delete();
        }

        return redirect()->route('karyawan.index')->with('success', 'Data Karyawan berhasil dihapus!');
    }

    public function toggleStatus(Karyawan $karyawan)
    {
        $user = $karyawan->user;
        $user->is_active = !$user->is_active;
        $user->save();

        $status = $user->is_active ? 'diaktifkan' : 'dinonaktifkan';
        return redirect()->back()->with('success', "Akun karyawan berhasil $status!");
    }

    public function import(Request $request)
    {
        $request->validate([
            'file_excel' => 'required|mimes:xlsx,xls,csv|max:5120',
        ], [
            'file_excel.required' => 'Pilih file Excel/CSV terlebih dahulu.',
            'file_excel.mimes'    => 'Format file harus xlsx, xls, atau csv.',
            'file_excel.max'      => 'Ukuran file maksimal 5 MB.',
        ]);

        $import = new KaryawanImport();
        Excel::import($import, $request->file('file_excel'));

        $msg = "Import selesai: {$import->importedCount} data berhasil ditambahkan";
        if ($import->skippedCount > 0) {
            $msg .= ", {$import->skippedCount} data dilewati (duplikat/error)";
        }
        $msg .= '.';

        $result = ['message' => $msg];
        if (!empty($import->importErrors)) {
            $result['import_errors'] = $import->importErrors;
        }

        return redirect()->route('karyawan.index')->with($result)->with('success', $msg);
    }

    public function downloadTemplate()
    {
        return Excel::download(new KaryawanTemplateExport(), 'template_import_karyawan.xlsx');
    }
}
