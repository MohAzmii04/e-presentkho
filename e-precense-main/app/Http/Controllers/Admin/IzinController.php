<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Izin;
use Illuminate\Http\Request;

class IzinController extends Controller
{
    public function index()
    {
        $izins = Izin::with('user.karyawan')->orderBy('created_at', 'desc')->get();
        return view('admin.izin.index', compact('izins'));
    }

    public function updateStatus(Request $request, Izin $izin)
    {
        $request->validate([
            'status' => 'required|in:disetujui,ditolak'
        ]);

        $izin->update(['status' => $request->status]);

        if ($request->status == 'disetujui') {
            // Create attendance record automatically for the date range
            $begin = new \DateTime($izin->tgl_mulai);
            $end = new \DateTime($izin->tgl_selesai);
            $end->modify('+1 day'); 

            $interval = \DateInterval::createFromDateString('1 day');
            $period = new \DatePeriod($begin, $interval, $end);

            foreach ($period as $dt) {
                \App\Models\Absensi::updateOrCreate(
                    [
                        'user_id' => $izin->user_id,
                        'tanggal' => $dt->format('Y-m-d')
                    ],
                    [
                        'status' => $izin->jenis, // 'izin' or 'sakit'
                        'jam_masuk' => null,
                        'jam_keluar' => null,
                    ]
                );
            }
        }

        return redirect()->back()->with('success', 'Status pengajuan izin berhasil diupdate.');
    }
}
