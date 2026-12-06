<?php

namespace Database\Seeders;

use App\Models\Attendance;
use App\Models\User;
use Carbon\Carbon;
use Illuminate\Database\Seeder;

class AttendanceSeeder extends Seeder
{
    public function run(): void
    {
        $employees = User::where('role', 'karyawan')->where('is_active', true)->orderBy('id')->get();
        if ($employees->isEmpty()) {
            return;
        }

        $today = Carbon::today();
        $officeLoc = '-6.200000,106.816666';

        // Seed 10 hari ke belakang (hari kerja) agar grafik tren 7 hari & laporan bulanan terisi
        for ($daysAgo = 9; $daysAgo >= 1; $daysAgo--) {
            $date = $today->copy()->subDays($daysAgo);
            if ($date->isWeekend()) {
                continue;
            }

            foreach ($employees as $idx => $employee) {
                // Variasi realistis: sesekali tidak masuk atau terlambat
                if (($idx + $daysAgo) % 11 === 0) {
                    continue;
                }

                $isLate = ($idx + $daysAgo) % 4 === 0;
                $checkIn = $isLate
                    ? sprintf('08:%02d:00', 10 + (($idx * 7 + $daysAgo) % 30))
                    : sprintf('07:%02d:00', 42 + (($idx * 5 + $daysAgo) % 16));

                Attendance::firstOrCreate(
                    [
                        'user_id' => $employee->id,
                        'attendance_date' => $date->toDateString(),
                    ],
                    [
                        'check_in_time' => $checkIn,
                        'check_in_location' => $officeLoc,
                        'check_out_time' => '17:05:00',
                        'check_out_location' => $officeLoc,
                    ]
                );
            }
        }

        // Hari ini: campuran tepat waktu, terlambat, cuti (Dewi), dan belum absen (Rizky)
        foreach ($employees as $employee) {
            if (in_array($employee->email, ['dewi.lestari@gmail.com', 'rizky.hidayat@gmail.com'], true)) {
                continue;
            }

            $isLateToday = in_array($employee->email, ['budi.santoso@gmail.com', 'andi.pratama@gmail.com'], true);
            $checkIn = $employee->email === 'budi.santoso@gmail.com'
                ? '08:22:00'
                : ($isLateToday ? '08:11:00' : '07:50:00');

            Attendance::firstOrCreate(
                [
                    'user_id' => $employee->id,
                    'attendance_date' => $today->toDateString(),
                ],
                [
                    'check_in_time' => $checkIn,
                    'check_in_location' => $officeLoc,
                ]
            );
        }
    }
}
