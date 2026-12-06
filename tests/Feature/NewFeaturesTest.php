<?php

use App\Models\Attendance;
use App\Models\User;

test('karyawan can view attendance history and download own payslip pdf', function () {
    $karyawan = User::factory()->create([
        'role' => 'karyawan',
        'is_active' => true,
        'gaji_pokok' => 5000000,
        'tarif_lembur_per_jam' => 50000,
    ]);
    $atasan = User::factory()->create(['role' => 'atasan', 'is_active' => true]);

    Attendance::create([
        'user_id' => $karyawan->id,
        'attendance_date' => now()->toDateString(),
        'check_in_time' => '07:55:00',
        'check_in_location' => '-6.2,106.8',
    ]);

    $this->actingAs($karyawan)
        ->get(route('karyawan.attendance.index'))
        ->assertOk()
        ->assertSee('Tepat Waktu')
        ->assertSee('5.000.000');

    $pdfResponse = $this->actingAs($karyawan)
        ->get(route('karyawan.payslip', ['bulan' => now()->month, 'tahun' => now()->year]));

    $pdfResponse->assertOk();
    expect($pdfResponse->headers->get('content-type'))->toContain('application/pdf');

    $this->actingAs($atasan)->get(route('karyawan.attendance.index'))->assertForbidden();
    $this->actingAs($atasan)->get(route('karyawan.payslip'))->assertForbidden();
});

test('admin dashboard shows expiring contracts within 30 days only', function () {
    $admin = User::factory()->create(['role' => 'admin', 'is_active' => true]);

    User::factory()->create([
        'name' => 'Kontrak Segera Habis',
        'role' => 'karyawan',
        'is_active' => true,
        'employment_type' => 'kontrak',
        'contract_start_date' => now()->subMonths(6)->toDateString(),
        'contract_end_date' => now()->addDays(10)->toDateString(),
    ]);

    $longContract = User::factory()->create([
        'name' => 'Kontrak Masih Lama',
        'role' => 'karyawan',
        'is_active' => true,
        'employment_type' => 'kontrak',
        'contract_start_date' => now()->subMonth()->toDateString(),
        'contract_end_date' => now()->addDays(60)->toDateString(),
    ]);

    Attendance::create([
        'user_id' => $longContract->id,
        'attendance_date' => now()->toDateString(),
        'check_in_time' => '07:55:00',
        'check_in_location' => '-6.2,106.8',
    ]);

    $this->actingAs($admin)
        ->get(route('admin.dashboard'))
        ->assertOk()
        ->assertSee('Peringatan Kontrak Hampir Habis')
        ->assertSee('Kontrak Segera Habis')
        ->assertDontSee('Kontrak Masih Lama');
});

test('payroll calculation adds positive overtime pay for approved overtime', function () {
    $admin = User::factory()->create(['role' => 'admin', 'is_active' => true]);
    $karyawan = User::factory()->create([
        'role' => 'karyawan',
        'is_active' => true,
        'gaji_pokok' => 5000000,
        'tarif_lembur_per_jam' => 50000,
    ]);

    \App\Models\Overtime::create([
        'user_id' => $karyawan->id,
        'overtime_date' => now()->toDateString(),
        'start_time' => '18:00',
        'end_time' => '20:00',
        'reason' => 'Lembur rilis',
        'status' => 'approved',
    ]);

    $payroll = \App\Http\Controllers\Admin\PayrollController::calculateMonthlyPayroll(
        $karyawan,
        now()->month,
        now()->year
    );

    expect((float) $payroll['total_jam_lembur'])->toBe(2.0);
    expect((float) $payroll['upah_lembur'])->toBe(100000.0);
    expect((float) $payroll['gaji_total'])->toBe(5100000.0);

    $this->actingAs($admin)
        ->get(route('admin.payroll.index', ['bulan' => now()->month, 'tahun' => now()->year]))
        ->assertOk()
        ->assertSee('5.100.000');
});

test('admin dashboard renders live attendance metrics, 7-day svg chart, and system status', function () {
    $admin = User::factory()->create(['role' => 'admin', 'is_active' => true]);
    $lateUser = User::factory()->create([
        'name' => 'Budi Terlambat',
        'role' => 'karyawan',
        'is_active' => true,
        'gaji_pokok' => 4000000,
    ]);
    $absentUser = User::factory()->create([
        'name' => 'Siti Belum Hadir',
        'role' => 'karyawan',
        'is_active' => true,
        'gaji_pokok' => 4000000,
    ]);

    \App\Models\Setting::create(['key' => 'jam_masuk', 'value' => '08:00:00']);
    \App\Models\Setting::create(['key' => 'jam_pulang', 'value' => '17:00:00']);
    \App\Models\Setting::create(['key' => 'qr_token_' . now()->toDateString(), 'value' => 'token-hari-ini']);

    Attendance::create([
        'user_id' => $lateUser->id,
        'attendance_date' => now()->toDateString(),
        'check_in_time' => '08:25:00',
        'check_in_location' => '-6.2,106.8',
    ]);

    $this->actingAs($admin)
        ->get(route('admin.dashboard'))
        ->assertOk()
        ->assertSee('Kehadiran Hari Ini')
        ->assertSee('1/2')
        ->assertSee('Tren Kehadiran 7 Hari Terakhir')
        ->assertSee('Budi Terlambat')
        ->assertSee('Siti Belum Hadir')
        ->assertSee('8.000.000')
        ->assertSee('Aktif');
});
