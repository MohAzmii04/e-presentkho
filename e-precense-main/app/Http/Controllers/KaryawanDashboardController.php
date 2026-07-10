<?php

namespace App\Http\Controllers;

use App\Models\Absensi;
use App\Models\Karyawan;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class KaryawanDashboardController extends Controller
{
    public function index()
    {
        $karyawan = Auth::user()->karyawan;
        $hariIni = date('Y-m-d');
        $absenHariIni = Absensi::where('user_id', Auth::id())->where('tanggal', $hariIni)->first();

        // History absensi bulan ini
        $bulanIni = date('m');
        $tahunIni = date('Y');
        $riwayatBulanIni = Absensi::where('user_id', Auth::id())
            ->whereMonth('tanggal', $bulanIni)
            ->whereYear('tanggal', $tahunIni)
            ->orderBy('tanggal', 'desc')
            ->get();

        return view('karyawan.dashboard', compact('karyawan', 'absenHariIni', 'riwayatBulanIni'));
    }

    public function showRegisterFace()
    {
        $karyawan = Auth::user()->karyawan;
        return view('karyawan.register_face', compact('karyawan'));
    }

    public function storeFace(Request $request)
    {
        $request->validate([
            'face_embedding' => 'required',
        ]);

        $karyawan = Auth::user()->karyawan;
        
        $newEmbedding = json_decode($request->face_embedding, true);

        if (!is_array($newEmbedding) || count($newEmbedding) !== 128) {
            return response()->json([
                'status' => 'error',
                'message' => 'Format data wajah tidak valid.',
            ]);
        }

        // Cek duplikasi dengan karyawan lain
        $semuaKaryawan = Karyawan::whereNotNull('face_embedding')->where('id', '!=', $karyawan->id)->get();
        
        foreach ($semuaKaryawan as $k) {
            $existingEmbedding = json_decode($k->face_embedding, true);
            if (is_array($existingEmbedding) && count($existingEmbedding) === 128) {
                $distance = $this->calculateEuclideanDistance($newEmbedding, $existingEmbedding);
                if ($distance < 0.5) { // Wajah terdeteksi milik orang lain
                    return response()->json([
                        'status' => 'error',
                        'message' => 'Pendaftaran gagal. Wajah ini sudah didaftarkan pada akun lain.',
                    ]);
                }
            }
        }

        $karyawan->update([
            'face_embedding' => $request->face_embedding,
        ]);

        return response()->json([
            'status' => 'success',
            'message' => 'Data wajah berhasil didaftarkan!',
        ]);
    }

    private function calculateEuclideanDistance($array1, $array2)
    {
        $sum = 0.0;
        for ($i = 0; $i < 128; $i++) {
            $diff = $array1[$i] - $array2[$i];
            $sum += $diff * $diff;
        }
        return sqrt($sum);
    }
}
