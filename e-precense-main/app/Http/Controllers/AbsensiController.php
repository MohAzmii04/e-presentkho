<?php

namespace App\Http\Controllers;

use App\Models\Absensi;
use App\Models\Kantor;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;

class AbsensiController extends Controller
{
    public function create()
    {
        $hariIni = date('Y-m-d');
        $absenHariIni = Absensi::where('user_id', Auth::id())->where('tanggal', $hariIni)->first();
        $karyawan = Auth::user()->karyawan;

        // Siapkan data semua cabang untuk peta (dikirim ke view sebagai array sederhana)
        $kantorList = Kantor::all()->map(function ($k) {
            return [
                'lat'    => (float) $k->latitude,
                'lng'    => (float) $k->longitude,
                'radius' => (int) $k->radius,
                'nama'   => $k->nama_kantor,
            ];
        })->values()->toArray();

        return view('karyawan.absen', compact('absenHariIni', 'kantorList', 'karyawan'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'image' => 'required|string', // Base64 image
            'latitude' => 'required|numeric',
            'longitude' => 'required|numeric',
            'face_descriptor' => 'required|string', // JSON array of 128 floats
        ]);

        $karyawan = Auth::user()->karyawan;
        if (!$karyawan || !$karyawan->face_embedding) {
            return response()->json(['status' => 'error', 'message' => 'Anda belum mendaftarkan wajah.']);
        }

        // Verify face descriptor
        $clientDescriptor = json_decode($request->face_descriptor, true);
        $storedEmbedding = json_decode($karyawan->face_embedding, true);

        if (!is_array($clientDescriptor) || !is_array($storedEmbedding) || count($clientDescriptor) !== 128 || count($storedEmbedding) !== 128) {
            return response()->json(['status' => 'error', 'message' => 'Format data verifikasi wajah tidak valid.']);
        }

        $distance = $this->calculateEuclideanDistance($clientDescriptor, $storedEmbedding);
        if ($distance >= 0.5) {
            return response()->json([
                'status' => 'error',
                'message' => 'Verifikasi wajah gagal. Wajah tidak cocok dengan data terdaftar Anda.'
            ]);
        }

        // Ambil semua cabang kantor
        $kantors = Kantor::all();
        if ($kantors->isEmpty()) {
            return response()->json(['status' => 'error', 'message' => 'Lokasi kantor belum disetting oleh Admin.']);
        }

        // Cari kantor terdekat yang masih dalam radius
        $kantorValid = null;
        $jarakTerdekat = PHP_INT_MAX;

        foreach ($kantors as $k) {
            $distance = $this->haversineGreatCircleDistance(
                $request->latitude, $request->longitude,
                $k->latitude, $k->longitude
            );
            if ($distance <= $k->radius && $distance < $jarakTerdekat) {
                $jarakTerdekat = $distance;
                $kantorValid = $k;
            }
        }

        if (!$kantorValid) {
            // Hitung jarak ke kantor terdekat untuk pesan error informatif
            $jarakMin = PHP_INT_MAX;
            foreach ($kantors as $k) {
                $d = $this->haversineGreatCircleDistance(
                    $request->latitude, $request->longitude,
                    $k->latitude, $k->longitude
                );
                if ($d < $jarakMin) $jarakMin = $d;
            }
            return response()->json([
                'status' => 'error',
                'message' => 'Anda berada di luar jangkauan radius semua cabang. Jarak ke kantor terdekat: ' . round($jarakMin) . ' meter.'
            ]);
        }

        $hariIni = date('Y-m-d');
        $jamSekarang = date('H:i:s');
        $absen = Absensi::where('user_id', Auth::id())->where('tanggal', $hariIni)->first();
        
        // Save base64 image securely
        $imageParts = explode(";base64,", $request->image);
        $imageTypeAux = explode("image/", $imageParts[0]);
        $imageType = $imageTypeAux[1] ?? 'png';
        $imageBase64 = base64_decode($imageParts[1]);
        $fileName = 'absen/' . Auth::id() . '_' . time() . '.' . $imageType;
        
        // This will save to storage/app/public/absen
        Storage::disk('public')->put($fileName, $imageBase64);

        if (!$absen) {
            // Check in — gunakan jam_masuk dari kantor yang valid
            $statusAbsen = (strtotime($jamSekarang) > strtotime($kantorValid->jam_masuk)) ? 'telat' : 'hadir';
            
            Absensi::create([
                'user_id' => Auth::id(),
                'tanggal' => $hariIni,
                'jam_masuk' => $jamSekarang,
                'lat_masuk' => $request->latitude,
                'long_masuk' => $request->longitude,
                'foto_masuk' => $fileName,
                'status' => $statusAbsen
            ]);
            return response()->json(['status' => 'success', 'message' => 'Berhasil melakukan Absen Masuk di ' . $kantorValid->nama_kantor . '.']);
        } elseif (!$absen->jam_keluar) {
            // Check out
            $absen->update([
                'jam_keluar' => $jamSekarang,
                'lat_keluar' => $request->latitude,
                'long_keluar' => $request->longitude,
                'foto_keluar' => $fileName,
            ]);
            return response()->json(['status' => 'success', 'message' => 'Berhasil melakukan Absen Keluar dari ' . $kantorValid->nama_kantor . '. Hati-hati di jalan!']);
        } else {
            return response()->json(['status' => 'error', 'message' => 'Anda sudah melakukan absen masuk dan absen keluar hari ini.']);
        }
    }

    /**
     * Calculates the great-circle distance between two points, with
     * the Haversine formula.
     * @return float Distance in meters
     */
    private function haversineGreatCircleDistance($latitudeFrom, $longitudeFrom, $latitudeTo, $longitudeTo, $earthRadius = 6371000)
    {
        $latFrom = deg2rad($latitudeFrom);
        $lonFrom = deg2rad($longitudeFrom);
        $latTo = deg2rad($latitudeTo);
        $lonTo = deg2rad($longitudeTo);

        $latDelta = $latTo - $latFrom;
        $lonDelta = $lonTo - $lonFrom;

        $angle = 2 * asin(sqrt(pow(sin($latDelta / 2), 2) +
            cos($latFrom) * cos($latTo) * pow(sin($lonDelta / 2), 2)));
        return $angle * $earthRadius;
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
