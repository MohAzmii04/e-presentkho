<?php

namespace App\Exports;

use App\Models\Absensi;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithMapping;

class AbsensiExport implements FromCollection, WithHeadings, WithMapping
{
    protected $tanggal;
    protected $tanggal_awal;
    protected $tanggal_akhir;

    public function __construct($tanggal = null, $tanggal_awal = null, $tanggal_akhir = null)
    {
        $this->tanggal = $tanggal;
        $this->tanggal_awal = $tanggal_awal;
        $this->tanggal_akhir = $tanggal_akhir;
    }

    public function collection()
    {
        $query = Absensi::with('user.karyawan')->orderBy('jam_masuk', 'asc');

        if ($this->tanggal_awal && $this->tanggal_akhir) {
            $query->whereBetween('tanggal', [$this->tanggal_awal, $this->tanggal_akhir]);
        } elseif ($this->tanggal) {
            $query->where('tanggal', $this->tanggal);
        }

        return $query->get();
    }

    public function headings(): array
    {
        return [
            'No',
            'Nama Karyawan',
            'NIK',
            'Tanggal',
            'Jam Masuk',
            'Jam Keluar',
            'Status',
            'Lat Masuk',
            'Long Masuk',
            'Lat Keluar',
            'Long Keluar'
        ];
    }

    public function map($absen): array
    {
        static $no = 1;
        return [
            $no++,
            $absen->user->name ?? '-',
            $absen->user->karyawan->nik ?? '-',
            $absen->tanggal,
            $absen->jam_masuk,
            $absen->jam_keluar ?? '-',
            ucfirst($absen->status),
            $absen->lat_masuk,
            $absen->long_masuk,
            $absen->lat_keluar ?? '-',
            $absen->long_keluar ?? '-',
        ];
    }
}
