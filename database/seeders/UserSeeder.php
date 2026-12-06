<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class UserSeeder extends Seeder
{
    public function run(): void
    {
        $sharedPassword = Hash::make('Karyawan1234!');

        $coreUsers = [
            [
                'name' => 'Admin User',
                'email' => 'admin@gmail.com',
                'password' => Hash::make('Admin1234!'),
                'role' => 'admin',
                'is_active' => true,
            ],
            [
                'name' => 'Atasan User',
                'email' => 'atasan@gmail.com',
                'password' => Hash::make('Atasan1234!'),
                'role' => 'atasan',
                'is_active' => true,
            ],
            [
                'name' => 'Atasan Operasional',
                'email' => 'atasan.ops@gmail.com',
                'password' => Hash::make('Atasan1234!'),
                'role' => 'atasan',
                'is_active' => true,
            ],
            [
                'name' => 'Karyawan User',
                'email' => 'karyawan@gmail.com',
                'password' => $sharedPassword,
                'role' => 'karyawan',
                'is_active' => true,
                'gaji_pokok' => 5500000,
                'tarif_lembur_per_jam' => 50000,
                'leave_quota' => 12,
                'employment_type' => 'tetap',
            ],
            [
                'name' => 'Budi Santoso',
                'email' => 'budi.santoso@gmail.com',
                'password' => $sharedPassword,
                'role' => 'karyawan',
                'is_active' => true,
                'gaji_pokok' => 6000000,
                'tarif_lembur_per_jam' => 55000,
                'leave_quota' => 12,
                'employment_type' => 'tetap',
            ],
            [
                'name' => 'Siti Rahmawati',
                'email' => 'siti.rahma@gmail.com',
                'password' => $sharedPassword,
                'role' => 'karyawan',
                'is_active' => true,
                'gaji_pokok' => 5000000,
                'tarif_lembur_per_jam' => 45000,
                'leave_quota' => 12,
                'employment_type' => 'kontrak',
                'contract_start_date' => now()->subMonths(6)->toDateString(),
                'contract_end_date' => now()->addDays(10)->toDateString(),
            ],
            [
                'name' => 'Andi Pratama',
                'email' => 'andi.pratama@gmail.com',
                'password' => $sharedPassword,
                'role' => 'karyawan',
                'is_active' => true,
                'gaji_pokok' => 4800000,
                'tarif_lembur_per_jam' => 40000,
                'leave_quota' => 12,
                'employment_type' => 'kontrak',
                'contract_start_date' => now()->subMonths(5)->toDateString(),
                'contract_end_date' => now()->addDays(22)->toDateString(),
            ],
            [
                'name' => 'Dewi Lestari',
                'email' => 'dewi.lestari@gmail.com',
                'password' => $sharedPassword,
                'role' => 'karyawan',
                'is_active' => true,
                'gaji_pokok' => 5200000,
                'tarif_lembur_per_jam' => 45000,
                'leave_quota' => 12,
                'employment_type' => 'tetap',
            ],
            [
                'name' => 'Rizky Hidayat',
                'email' => 'rizky.hidayat@gmail.com',
                'password' => $sharedPassword,
                'role' => 'karyawan',
                'is_active' => true,
                'gaji_pokok' => 4700000,
                'tarif_lembur_per_jam' => 40000,
                'leave_quota' => 12,
                'employment_type' => 'kontrak',
                'contract_start_date' => now()->subMonths(2)->toDateString(),
                'contract_end_date' => now()->addMonths(4)->toDateString(),
            ],
        ];

        foreach ($coreUsers as $data) {
            User::firstOrCreate(['email' => $data['email']], $data);
        }

        // Tambah 21 karyawan demo (total 30 user: 1 admin, 2 atasan, 27 karyawan)
        $extraNames = [
            'Agus Setiawan', 'Rina Wijaya', 'Dimas Saputra', 'Putri Ayu', 'Hendra Gunawan',
            'Maya Sari', 'Fajar Nugroho', 'Lestari Putri', 'Bagas Kurniawan', 'Nadia Permata',
            'Ilham Ramadhan', 'Fitri Handayani', 'Yoga Mahendra', 'Sari Puspita', 'Reza Pahlevi',
            'Indah Kusuma', 'Taufik Rahman', 'Wulan Dari', 'Arif Wibowo', 'Citra Kirana',
            'Deni Firmansyah',
        ];

        foreach ($extraNames as $i => $name) {
            $num = $i + 1;
            $isContract = $num % 3 === 0;
            $isInactive = $num >= 20; // 2 akun nonaktif sebagai contoh histori

            User::firstOrCreate(
                ['email' => "karyawan{$num}@gmail.com"],
                [
                    'name' => $name,
                    'password' => $sharedPassword,
                    'role' => 'karyawan',
                    'is_active' => !$isInactive,
                    'deactivated_reason' => $isInactive ? 'Masa kontrak selesai' : null,
                    'deactivated_at' => $isInactive ? now()->subDays(5) : null,
                    'gaji_pokok' => 4500000 + (($num % 5) * 400000),
                    'tarif_lembur_per_jam' => 35000 + (($num % 4) * 5000),
                    'leave_quota' => 12,
                    'employment_type' => $isContract ? 'kontrak' : 'tetap',
                    'contract_start_date' => $isContract ? now()->subMonths(4)->toDateString() : null,
                    'contract_end_date' => $isContract ? now()->addMonths(3 + ($num % 4))->toDateString() : null,
                ]
            );
        }
    }
}
