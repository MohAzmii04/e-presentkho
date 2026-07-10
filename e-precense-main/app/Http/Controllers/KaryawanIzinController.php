<?php

namespace App\Http\Controllers;

use App\Models\Izin;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class KaryawanIzinController extends Controller
{
    public function index()
    {
        $riwayatIzin = Izin::where('user_id', Auth::id())->orderBy('created_at', 'desc')->get();
        return view('karyawan.izin', compact('riwayatIzin'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'tgl_mulai' => 'required|date',
            'tgl_selesai' => 'required|date|after_or_equal:tgl_mulai',
            'jenis' => 'required|in:izin,sakit',
            'keterangan' => 'required|string',
            'file_bukti' => 'nullable|file|mimes:pdf,jpg,jpeg,png|max:2048',
        ]);

        $data = [
            'user_id' => Auth::id(),
            'tgl_mulai' => $request->input('tgl_mulai'),
            'tgl_selesai' => $request->input('tgl_selesai'),
            'jenis' => $request->input('jenis'),
            'keterangan' => $request->input('keterangan'),
            'status' => 'pending',
        ];

        if ($request->hasFile('file_bukti')) {
            $data['file_bukti'] = $request->file('file_bukti')->store('izin_dokumen', 'public');
        }

        // Using create explicitly with mapped data
        Izin::create($data);

        return redirect()->route('karyawan.izin')->with('success', 'Pengajuan ' . strtoupper($request->jenis) . ' berhasil dikirim.');
    }
}
