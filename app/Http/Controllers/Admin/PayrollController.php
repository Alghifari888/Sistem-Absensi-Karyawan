<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\User;
use App\Models\Overtime;
use App\Models\Attendance;
use Illuminate\Http\Request;
use Carbon\Carbon;
use Barryvdh\DomPDF\Facade\Pdf;

class PayrollController extends Controller
{
    /**
     * Menampilkan halaman utama penggajian dengan filter.
     */
    public function index(Request $request)
    {
        $bulan = max(1, min(12, (int) $request->input('bulan', now()->month)));
        $tahun = max(2000, min(2100, (int) $request->input('tahun', now()->year)));

        $startDate = Carbon::createFromDate($tahun, $bulan, 1)->startOfMonth()->toDateString();
        $endDate = Carbon::createFromDate($tahun, $bulan, 1)->endOfMonth()->toDateString();

        $employees = User::where('role', 'karyawan')->get();
        $employeeIds = $employees->pluck('id');

        $attendanceCounts = Attendance::whereIn('user_id', $employeeIds)
            ->whereBetween('attendance_date', [$startDate, $endDate])
            ->selectRaw('user_id, COUNT(*) as total')
            ->groupBy('user_id')
            ->pluck('total', 'user_id');

        $overtimeByUser = Overtime::whereIn('user_id', $employeeIds)
            ->where('status', 'approved')
            ->whereBetween('overtime_date', [$startDate, $endDate])
            ->get(['user_id', 'start_time', 'end_time'])
            ->groupBy('user_id');

        $payrollData = $employees->map(function (User $employee) use ($attendanceCounts, $overtimeByUser) {
            $totalOvertimeHours = self::sumOvertimeHours($overtimeByUser->get($employee->id, collect()));
            $totalAttendanceDays = (int) ($attendanceCounts[$employee->id] ?? 0);

            return self::buildPayrollRow($employee, $totalAttendanceDays, $totalOvertimeHours);
        })->all();

        return view('admin.payroll.index', compact('payrollData', 'bulan', 'tahun'));
    }

    /**
     * Membuat dan men-download slip gaji dalam format PDF.
     */
    public function generatePayslip(Request $request, User $user)
    {
        $bulan = max(1, min(12, (int) $request->input('bulan', now()->month)));
        $tahun = max(2000, min(2100, (int) $request->input('tahun', now()->year)));

        return self::downloadPayslipForUser($user, $bulan, $tahun);
    }

    public static function calculateMonthlyPayroll(User $user, int $bulan, int $tahun): array
    {
        $startDate = Carbon::createFromDate($tahun, $bulan, 1)->startOfMonth()->toDateString();
        $endDate = Carbon::createFromDate($tahun, $bulan, 1)->endOfMonth()->toDateString();

        $overtimes = Overtime::where('user_id', $user->id)
            ->where('status', 'approved')
            ->whereBetween('overtime_date', [$startDate, $endDate])
            ->get(['start_time', 'end_time']);

        $totalOvertimeHours = self::sumOvertimeHours($overtimes);

        $totalAttendanceDays = Attendance::where('user_id', $user->id)
            ->whereBetween('attendance_date', [$startDate, $endDate])
            ->count();

        return self::buildPayrollRow($user, $totalAttendanceDays, $totalOvertimeHours);
    }

    private static function sumOvertimeHours($overtimes): float|int
    {
        return $overtimes->reduce(function ($carry, $item) {
            $start = Carbon::parse($item->start_time);
            $end = Carbon::parse($item->end_time);

            return $carry + max(0, $start->diffInHours($end, false));
        }, 0);
    }

    private static function buildPayrollRow(User $user, int $totalAttendanceDays, float|int $totalOvertimeHours): array
    {
        $gajiPokok = $user->gaji_pokok ?? 0;
        $upahLembur = $totalOvertimeHours * ($user->tarif_lembur_per_jam ?? 0);

        return [
            'user' => $user,
            'total_kehadiran' => $totalAttendanceDays,
            'total_jam_lembur' => $totalOvertimeHours,
            'gaji_pokok' => $gajiPokok,
            'upah_lembur' => $upahLembur,
            'gaji_total' => $gajiPokok + $upahLembur,
        ];
    }

    public static function downloadPayslipForUser(User $user, int $bulan, int $tahun)
    {
        $payroll = self::calculateMonthlyPayroll($user, $bulan, $tahun);
        $payroll['bulan'] = Carbon::create()->month($bulan)->translatedFormat('F');
        $payroll['tahun'] = $tahun;

        $pdf = Pdf::loadView('admin.payroll.payslip', $payroll);
        $safeName = \Illuminate\Support\Str::slug($user->name) ?: 'karyawan';

        return $pdf->download("slip-gaji-{$safeName}-{$bulan}-{$tahun}.pdf");
    }
}
