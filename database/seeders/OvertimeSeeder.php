<?php

namespace Database\Seeders;

use App\Models\Overtime;
use App\Models\User;
use Carbon\Carbon;
use Illuminate\Database\Seeder;

class OvertimeSeeder extends Seeder
{
    public function run(): void
    {
        $atasan = User::where('role', 'atasan')->first();
        $karyawan = User::where('email', 'karyawan@gmail.com')->first();
        $budi = User::where('email', 'budi.santoso@gmail.com')->first();
        $andi = User::where('email', 'andi.pratama@gmail.com')->first();

        $today = Carbon::today();
        // Pastikan tanggal lembur approved berada di bulan berjalan agar masuk hitungan payroll
        $approvedDate1 = $today->day > 2 ? $today->copy()->subDays(2) : $today->copy();
        $approvedDate2 = $today->day > 4 ? $today->copy()->subDays(4) : $today->copy();

        if ($karyawan) {
            Overtime::firstOrCreate(
                [
                    'user_id' => $karyawan->id,
                    'overtime_date' => $approvedDate1->toDateString(),
                    'start_time' => '18:00:00',
                ],
                [
                    'end_time' => '20:00:00',
                    'reason' => 'Penyelesaian laporan bulanan tim',
                    'status' => 'approved',
                    'approved_by' => $atasan?->id,
                    'approver_notes' => 'Terima kasih atas bantuannya.',
                    'is_read' => false,
                ]
            );
        }

        if ($budi) {
            Overtime::firstOrCreate(
                [
                    'user_id' => $budi->id,
                    'overtime_date' => $approvedDate2->toDateString(),
                    'start_time' => '18:00:00',
                ],
                [
                    'end_time' => '21:00:00',
                    'reason' => 'Maintenance sistem dan backup data',
                    'status' => 'approved',
                    'approved_by' => $atasan?->id,
                    'approver_notes' => 'Disetujui.',
                    'is_read' => true,
                ]
            );
        }

        if ($andi) {
            Overtime::firstOrCreate(
                [
                    'user_id' => $andi->id,
                    'overtime_date' => $today->toDateString(),
                    'start_time' => '18:00:00',
                ],
                [
                    'end_time' => '20:00:00',
                    'reason' => 'Persiapan presentasi klien besok pagi',
                    'status' => 'pending',
                    'is_read' => true,
                ]
            );
        }
    }
}
