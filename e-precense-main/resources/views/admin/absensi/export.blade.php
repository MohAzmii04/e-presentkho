<table>
    <thead>
        <tr>
            <th colspan="6" style="text-align: center; font-weight: bold; font-size: 14pt;">LAPORAN KEHADIRAN KARYAWAN E-PRESENSI</th>
        </tr>
        <tr>
            <th colspan="6" style="text-align: center;">Tanggal: {{ \Carbon\Carbon::parse($tanggal)->translatedFormat('l, d F Y') }}</th>
        </tr>
        <tr>
            <th colspan="6"></th>
        </tr>
        <tr>
            <th style="font-weight: bold; border: 1px solid #000;">No</th>
            <th style="font-weight: bold; border: 1px solid #000;">NIK</th>
            <th style="font-weight: bold; border: 1px solid #000;">Nama Karyawan</th>
            <th style="font-weight: bold; border: 1px solid #000;">Jam Masuk</th>
            <th style="font-weight: bold; border: 1px solid #000;">Jam Keluar</th>
            <th style="font-weight: bold; border: 1px solid #000;">Status</th>
        </tr>
    </thead>
    <tbody>
        @foreach($absensis as $absen)
            <tr>
                <td style="border: 1px solid #000;">{{ $loop->iteration }}</td>
                <td style="border: 1px solid #000;">{{ $absen->user->karyawan ? $absen->user->karyawan->nik : '-' }}</td>
                <td style="border: 1px solid #000;">{{ $absen->user->name }}</td>
                <td style="border: 1px solid #000;">{{ $absen->jam_masuk }}</td>
                <td style="border: 1px solid #000;">{{ $absen->jam_keluar ?? 'Belum Keluar' }}</td>
                <td style="border: 1px solid #000;">{{ ucfirst($absen->status) }}</td>
            </tr>
        @endforeach
    </tbody>
</table>
