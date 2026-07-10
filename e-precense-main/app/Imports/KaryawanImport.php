<?php

namespace App\Imports;

use App\Models\Karyawan;
use App\Models\User;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\Hash;
use Maatwebsite\Excel\Concerns\ToCollection;
use Maatwebsite\Excel\Concerns\WithHeadingRow;

class KaryawanImport implements ToCollection, WithHeadingRow
{
    public int $importedCount = 0;
    public int $skippedCount  = 0;
    public array $importErrors = [];

    public function collection(Collection $rows)
    {
        foreach ($rows as $index => $row) {
            $rowNum = $index + 2; // baris 1 = heading

            // Skip baris kosong
            if (empty($row['nik']) || empty($row['nama']) || empty($row['email'])) {
                continue;
            }

            $nik   = trim($row['nik']);
            $email = trim($row['email']);
            $name  = trim($row['nama']);

            // Cek duplikasi NIK
            if (Karyawan::where('nik', $nik)->exists()) {
                $this->importErrors[] = "Baris $rowNum: NIK \"$nik\" sudah terdaftar, dilewati.";
                $this->skippedCount++;
                continue;
            }

            // Cek duplikasi email
            if (User::where('email', $email)->exists()) {
                $this->importErrors[] = "Baris $rowNum: Email \"$email\" sudah terdaftar, dilewati.";
                $this->skippedCount++;
                continue;
            }

            try {
                $password = !empty($row['password']) ? trim($row['password']) : 'karyawan123';

                $user = User::create([
                    'name'      => $name,
                    'email'     => $email,
                    'password'  => Hash::make($password),
                    'role'      => 'karyawan',
                    'is_active' => true,
                ]);

                Karyawan::create([
                    'user_id' => $user->id,
                    'nik'     => $nik,
                    'jabatan' => trim($row['jabatan'] ?? '-'),
                    'no_hp'   => trim($row['no_hp'] ?? '-'),
                ]);

                $this->importedCount++;
            } catch (\Exception $e) {
                $this->importErrors[] = "Baris $rowNum: Gagal import – " . $e->getMessage();
                $this->skippedCount++;
            }
        }
    }
}
