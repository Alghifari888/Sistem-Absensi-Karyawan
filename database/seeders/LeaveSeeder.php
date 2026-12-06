<?php

namespace Database\Seeders;

use App\Models\Leave;
use App\Models\User;
use Carbon\Carbon;
use Illuminate\Database\Seeder;

class LeaveSeeder extends Seeder
{
    public function run(): void
    {
        $atasan = User::where('role', 'atasan')->first();
        $karyawan = User::where('email', 'karyawan@gmail.com')->first();
        $dewi = User::where('email', 'dewi.lestari@gmail.com')->first();
        $siti = User::where('email', 'siti.rahma@gmail.com')->first();
        $andi = User::where('email', 'andi.pratama@gmail.com')->first();

        $today = Carbon::today();

        // 1. Cuti aktif hari ini (Dewi) agar tampil di metrik & pantauan Dashboard Admin
        if ($dewi) {
            Leave::firstOrCreate(
                [
                    'user_id' => $dewi->id,
                    'type' => 'cuti',
                    'start_date' => $today->toDateString(),
                    'end_date' => $today->copy()->addDay()->toDateString(),
                ],
                [
                    'reason' => 'Keperluan keluarga di luar kota',
                    'status' => 'approved',
                    'approved_by' => $atasan?->id,
                    'approver_notes' => 'Disetujui, selamat beristirahat.',
                    'is_read' => true,
                ]
            );
        }

        // 2. Pengajuan pending (untuk antrean Atasan & indikator tertunda di Admin)
        if ($karyawan) {
            $pendingOld = Leave::firstOrCreate(
                [
                    'user_id' => $karyawan->id,
                    'type' => 'izin',
                    'start_date' => $today->copy()->addDays(3)->toDateString(),
                    'end_date' => $today->copy()->addDays(3)->toDateString(),
                ],
                [
                    'reason' => 'Mengurus perpanjangan dokumen kendaraan',
                    'status' => 'pending',
                    'is_read' => true,
                ]
            );
            // Mundurkan created_at 3 hari jika baru dibuat agar indikator antrean tertunda terlihat
            if ($pendingOld->wasRecentlyCreated) {
                $pendingOld->forceFill(['created_at' => now()->subDays(3)])->saveQuietly();
            }
        }

        if ($siti) {
            Leave::firstOrCreate(
                [
                    'user_id' => $siti->id,
                    'type' => 'sakit',
                    'start_date' => $today->copy()->subDays(5)->toDateString(),
                    'end_date' => $today->copy()->subDays(5)->toDateString(),
                ],
                [
                    'reason' => 'Demam dan istirahat sesuai anjuran dokter',
                    'status' => 'approved',
                    'approved_by' => $atasan?->id,
                    'approver_notes' => 'Semoga lekas sembuh.',
                    'is_read' => false,
                ]
            );
        }

        if ($andi) {
            Leave::firstOrCreate(
                [
                    'user_id' => $andi->id,
                    'type' => 'cuti',
                    'start_date' => $today->copy()->addDays(7)->toDateString(),
                    'end_date' => $today->copy()->addDays(8)->toDateString(),
                ],
                [
                    'reason' => 'Acara keluarga',
                    'status' => 'rejected',
                    'approved_by' => $atasan?->id,
                    'approver_notes' => 'Jadwal bertepatan dengan deadline proyek.',
                    'is_read' => false,
                ]
            );
        }
    }
}
