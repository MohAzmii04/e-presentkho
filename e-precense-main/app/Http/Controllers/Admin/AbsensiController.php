<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Absensi;
use App\Exports\AbsensiExport;
use Maatwebsite\Excel\Facades\Excel;
use Illuminate\Http\Request;

class AbsensiController extends Controller
{
    public function index(Request $request)
    {
        $tanggal = $request->tanggal ?? date('Y-m-d');
        
        $absensis = Absensi::with('user.karyawan')
                    ->where('tanggal', $tanggal)
                    ->orderBy('jam_masuk', 'asc')
                    ->get();
                    
        return view('admin.absensi.index', compact('absensis', 'tanggal'));
    }

    public function export(Request $request)
    {
        if ($request->has('tanggal_awal') && $request->has('tanggal_akhir')) {
            $tanggal_awal = $request->tanggal_awal;
            $tanggal_akhir = $request->tanggal_akhir;
            return Excel::download(new AbsensiExport(null, $tanggal_awal, $tanggal_akhir), 'Laporan_Absensi_' . $tanggal_awal . '_sampai_' . $tanggal_akhir . '.xlsx');
        }

        $tanggal = $request->tanggal ?? date('Y-m-d');
        return Excel::download(new AbsensiExport($tanggal), 'Laporan_Absensi_'.$tanggal.'.xlsx');
    }
}
