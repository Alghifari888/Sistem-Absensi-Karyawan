<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Attendance;
use App\Models\AuditLog;
use App\Models\Leave;
use App\Models\Overtime;
use App\Models\Setting;
use App\Models\User;
use Carbon\Carbon;

class DashboardController extends Controller
{
    public function __invoke()
    {
        $today = Carbon::today();
        $todayStr = $today->toDateString();
        $sevenDaysAgoStr = $today->copy()->subDays(6)->toDateString();
        $monthStartStr = $today->copy()->startOfMonth()->toDateString();
        $monthEndStr = $today->copy()->endOfMonth()->toDateString();

        // 1. Pengaturan aktif dari cache
        $settings = Setting::allCached();
        $jamMasuk = $settings->get('jam_masuk')?->value ?? '08:00:00';
        $jamPulang = $settings->get('jam_pulang')?->value ?? '17:00:00';
        $radiusAbsensi = (int) ($settings->get('radius_absensi')?->value ?? 100);
        $qrTokenToday = (bool) $settings->get('qr_token_' . $todayStr)?->value;
        $officeConfigured = is_numeric($settings->get('lokasi_kantor_lat')?->value)
            && is_numeric($settings->get('lokasi_kantor_lon')?->value);

        // 2. Data user (1 query untuk karyawan + 1 count untuk atasan)
        $employees = User::where('role', 'karyawan')
            ->get(['id', 'name', 'is_active', 'gaji_pokok', 'tarif_lembur_per_jam', 'employment_type', 'contract_end_date']);

        $activeEmployees = $employees->where('is_active', true)->values();
        $activeEmployeeIds = $activeEmployees->pluck('id');
        $totalKaryawan = $employees->count();
        $totalActiveKaryawan = $activeEmployees->count();
        $totalAtasan = User::where('role', 'atasan')->count();

        $expiringThreshold = $today->copy()->addDays(30)->toDateString();
        $expiringContracts = $activeEmployees
            ->filter(fn (User $u) => $u->employment_type === 'kontrak'
                && $u->contract_end_date !== null
                && $u->contract_end_date->toDateString() <= $expiringThreshold)
            ->sortBy('contract_end_date')
            ->values();

        // 3. Presensi 7 hari terakhir dalam 1 query (dipakai untuk hari ini + grafik tren 7 hari)
        $attendances7Days = $activeEmployeeIds->isEmpty()
            ? collect()
            : Attendance::whereIn('user_id', $activeEmployeeIds)
                ->whereBetween('attendance_date', [$sevenDaysAgoStr, $todayStr])
                ->get(['user_id', 'attendance_date', 'check_in_time']);

        $jamMasukCutoff = Carbon::parse($jamMasuk)->format('H:i:s');
        $jamMasukToday = Carbon::today()->setTimeFromTimeString($jamMasuk);
        $employeeMap = $activeEmployees->keyBy('id');

        $todayAttendances = $attendances7Days->where('attendance_date', $todayStr);
        $checkedInIds = $todayAttendances->pluck('user_id')->all();

        $lateToday = [];
        $onTimeCount = 0;

        foreach ($todayAttendances as $att) {
            if ($att->check_in_time && $att->check_in_time > $jamMasukCutoff) {
                $emp = $employeeMap->get($att->user_id);
                if ($emp) {
                    $checkInAt = Carbon::today()->setTimeFromTimeString($att->check_in_time);
                    $lateToday[] = [
                        'name' => $emp->name,
                        'check_in' => substr($att->check_in_time, 0, 5),
                        'late_minutes' => (int) $jamMasukToday->diffInMinutes($checkInAt),
                    ];
                }
            } else {
                $onTimeCount++;
            }
        }

        usort($lateToday, fn ($a, $b) => $b['late_minutes'] <=> $a['late_minutes']);
        $lateCount = count($lateToday);
        $hadirCount = $onTimeCount + $lateCount;

        // 4. Cuti/izin hari ini & antrean pending
        $pendingLeaves = Leave::where('status', 'pending')->count();
        $stalePendingLeaves = Leave::where('status', 'pending')
            ->where('created_at', '<=', $today->copy()->subDays(2))
            ->count();

        $todayApprovedLeaves = $activeEmployeeIds->isEmpty()
            ? collect()
            : Leave::whereIn('user_id', $activeEmployeeIds)
                ->where('status', 'approved')
                ->whereDate('start_date', '<=', $todayStr)
                ->whereDate('end_date', '>=', $todayStr)
                ->get(['user_id', 'type'])
                ->keyBy('user_id');

        $onLeaveCount = $todayApprovedLeaves->count();

        $notCheckedIn = $activeEmployees
            ->reject(fn (User $u) => in_array($u->id, $checkedInIds, true))
            ->map(function (User $u) use ($todayApprovedLeaves) {
                $leave = $todayApprovedLeaves->get($u->id);

                return [
                    'name' => $u->name,
                    'leave_type' => $leave?->type,
                ];
            })
            ->values();

        $belumAbsenCount = $notCheckedIn->whereNull('leave_type')->count();
        $attendanceRate = $totalActiveKaryawan > 0
            ? (int) round(($hadirCount / $totalActiveKaryawan) * 100)
            : 0;

        // 5. Lembur pending + estimasi payroll bulan berjalan (1 query)
        $pendingOvertimes = Overtime::where('status', 'pending')->count();
        $stalePendingOvertimes = Overtime::where('status', 'pending')
            ->where('created_at', '<=', $today->copy()->subDays(2))
            ->count();

        $approvedOvertimesMonth = $employees->isEmpty()
            ? collect()
            : Overtime::whereIn('user_id', $employees->pluck('id'))
                ->where('status', 'approved')
                ->whereBetween('overtime_date', [$monthStartStr, $monthEndStr])
                ->get(['user_id', 'start_time', 'end_time'])
                ->groupBy('user_id');

        $estimatedPayrollTotal = $employees->sum(function (User $emp) use ($approvedOvertimesMonth) {
            $hours = $approvedOvertimesMonth->get($emp->id, collect())->reduce(function ($carry, $item) {
                return $carry + max(0, Carbon::parse($item->start_time)->diffInHours(Carbon::parse($item->end_time), false));
            }, 0);

            return ($emp->gaji_pokok ?? 0) + ($hours * ($emp->tarif_lembur_per_jam ?? 0));
        });

        // 6. Data grafik tren 7 hari terakhir (pure SVG/CSS)
        $attendancesByDate = $attendances7Days->groupBy('attendance_date');
        $trend7Days = [];
        for ($i = 6; $i >= 0; $i--) {
            $date = $today->copy()->subDays($i);
            $dateStr = $date->toDateString();
            $dayRows = $attendancesByDate->get($dateStr, collect());

            $dayLate = $dayRows->filter(fn ($a) => $a->check_in_time && $a->check_in_time > $jamMasukCutoff)->count();
            $dayOnTime = $dayRows->count() - $dayLate;
            $dayAbsent = max(0, $totalActiveKaryawan - $dayRows->count());

            $trend7Days[] = [
                'label' => $date->translatedFormat('D'),
                'date' => $date->format('d/m'),
                'on_time' => $dayOnTime,
                'late' => $dayLate,
                'absent' => $dayAbsent,
                'is_weekend' => $date->isWeekend(),
            ];
        }

        // 7. Audit log terbaru
        $recentLogs = AuditLog::with('user:id,name')->latest()->take(6)->get();

        return view('admin.dashboard', compact(
            'totalKaryawan',
            'totalActiveKaryawan',
            'totalAtasan',
            'hadirCount',
            'onTimeCount',
            'lateCount',
            'onLeaveCount',
            'belumAbsenCount',
            'attendanceRate',
            'lateToday',
            'notCheckedIn',
            'pendingLeaves',
            'pendingOvertimes',
            'stalePendingLeaves',
            'stalePendingOvertimes',
            'estimatedPayrollTotal',
            'expiringContracts',
            'trend7Days',
            'recentLogs',
            'jamMasuk',
            'jamPulang',
            'radiusAbsensi',
            'qrTokenToday',
            'officeConfigured',
        ));
    }
}
