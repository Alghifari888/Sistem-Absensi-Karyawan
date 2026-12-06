<x-app-layout>
    <x-slot name="header">
        <div class="flex flex-wrap items-center justify-between gap-3">
            <div>
                <h2 class="font-bold text-xl text-slate-900 leading-tight">
                    {{ __('Dashboard Admin') }}
                </h2>
                <p class="text-xs text-slate-500 mt-0.5">
                    {{ now()->translatedFormat('l, d F Y') }} · {{ $totalActiveKaryawan }} karyawan aktif ({{ $totalKaryawan }} total) · {{ $totalAtasan }} atasan
                </p>
            </div>
            <div class="flex items-center gap-2">
                <a href="{{ route('admin.qrcode.show') }}"
                   class="inline-flex items-center gap-1.5 px-3 py-1.5 rounded-lg text-xs font-semibold bg-slate-900 text-white hover:bg-slate-800 transition">
                    <x-heroicon-o-qr-code class="w-4 h-4" />
                    <span>QR Absensi</span>
                </a>
                <a href="{{ route('admin.users.create') }}"
                   class="inline-flex items-center gap-1.5 px-3 py-1.5 rounded-lg text-xs font-semibold bg-white border border-slate-300 text-slate-700 hover:bg-slate-50 transition">
                    <x-heroicon-o-user-plus class="w-4 h-4" />
                    <span>Tambah User</span>
                </a>
            </div>
        </div>
    </x-slot>

    <div class="py-6">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 space-y-6">

            {{-- Baris 1: 4 Kartu KPI Utama --}}
            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4">
                {{-- KPI 1: Kehadiran Hari Ini --}}
                <div class="bg-white border border-slate-200 rounded-xl p-5">
                    <div class="flex items-center justify-between">
                        <span class="text-sm font-medium text-slate-500">Kehadiran Hari Ini</span>
                        <span class="p-2 rounded-lg bg-emerald-50 text-emerald-600">
                            <x-heroicon-o-check-circle class="w-5 h-5" />
                        </span>
                    </div>
                    <div class="mt-3 flex items-baseline gap-2 tabular-nums">
                        <span class="text-2xl font-bold text-slate-900">{{ $hadirCount }}/{{ $totalActiveKaryawan }}</span>
                        <span class="text-xs font-semibold text-emerald-700 bg-emerald-50 px-2 py-0.5 rounded-full">{{ $attendanceRate }}%</span>
                    </div>
                    <div class="mt-3 w-full h-1.5 bg-slate-100 rounded-full overflow-hidden">
                        <div class="h-full bg-emerald-500 rounded-full" style="width: {{ min(100, $attendanceRate) }}%"></div>
                    </div>
                    <p class="mt-2 text-xs text-slate-500 tabular-nums">
                        {{ $onTimeCount }} tepat waktu · {{ $onLeaveCount }} cuti/izin
                    </p>
                </div>

                {{-- KPI 2: Terlambat & Belum Absen --}}
                <a href="{{ route('laporan.absensi.index') }}"
                   class="block bg-white border border-slate-200 hover:border-slate-300 rounded-xl p-5 transition">
                    <div class="flex items-center justify-between">
                        <span class="text-sm font-medium text-slate-500">Perlu Perhatian Hari Ini</span>
                        <span class="p-2 rounded-lg bg-amber-50 text-amber-600">
                            <x-heroicon-o-clock class="w-5 h-5" />
                        </span>
                    </div>
                    <div class="mt-3 flex items-baseline gap-3 tabular-nums">
                        <span class="text-2xl font-bold text-slate-900">{{ $lateCount }}</span>
                        <span class="text-sm text-slate-500">terlambat</span>
                    </div>
                    <p class="mt-3 text-xs text-slate-500 tabular-nums">
                        <span class="font-semibold text-rose-600">{{ $belumAbsenCount }} karyawan</span> belum check-in (non-cuti)
                    </p>
                    <p class="mt-1 text-xs font-medium text-indigo-600">Lihat laporan absensi →</p>
                </a>

                {{-- KPI 3: Antrean Persetujuan --}}
                <div class="bg-white border border-slate-200 rounded-xl p-5">
                    <div class="flex items-center justify-between">
                        <span class="text-sm font-medium text-slate-500">Antrean Persetujuan</span>
                        <span class="p-2 rounded-lg bg-indigo-50 text-indigo-600">
                            <x-heroicon-o-inbox-stack class="w-5 h-5" />
                        </span>
                    </div>
                    <div class="mt-3 flex items-baseline gap-2 tabular-nums">
                        <span class="text-2xl font-bold text-slate-900">{{ $pendingLeaves + $pendingOvertimes }}</span>
                        <span class="text-sm text-slate-500">menunggu atasan</span>
                    </div>
                    <p class="mt-3 text-xs text-slate-500 tabular-nums">
                        {{ $pendingLeaves }} cuti/izin · {{ $pendingOvertimes }} lembur
                    </p>
                    @php $totalStale = $stalePendingLeaves + $stalePendingOvertimes; @endphp
                    <p class="mt-1 text-xs {{ $totalStale > 0 ? 'font-semibold text-amber-700' : 'text-slate-400' }}">
                        {{ $totalStale > 0 ? "{$totalStale} pengajuan tertunda > 2 hari" : 'Tidak ada antrean tertunda' }}
                    </p>
                </div>

                {{-- KPI 4: Estimasi Payroll Bulan Ini --}}
                <a href="{{ route('admin.payroll.index') }}"
                   class="block bg-white border border-slate-200 hover:border-slate-300 rounded-xl p-5 transition">
                    <div class="flex items-center justify-between">
                        <span class="text-sm font-medium text-slate-500">Estimasi Payroll ({{ now()->translatedFormat('M') }})</span>
                        <span class="p-2 rounded-lg bg-blue-50 text-blue-600">
                            <x-heroicon-o-banknotes class="w-5 h-5" />
                        </span>
                    </div>
                    <div class="mt-3 tabular-nums">
                        <span class="text-xl font-bold text-slate-900">
                            Rp {{ number_format($estimatedPayrollTotal, 0, ',', '.') }}
                        </span>
                    </div>
                    <p class="mt-3 text-xs text-slate-500">
                        Gaji pokok + lembur disetujui bulan ini
                    </p>
                    <p class="mt-1 text-xs font-medium text-indigo-600">Kelola penggajian →</p>
                </a>
            </div>

            {{-- Baris 2: Grid Asimetris (8 Kolom Kiri / 4 Kolom Kanan) --}}
            <div class="grid grid-cols-1 lg:grid-cols-12 gap-6">

                {{-- KOLOM KIRI: Grafik Tren 7 Hari + Pantauan Kehadiran Hari Ini --}}
                <div class="lg:col-span-8 space-y-6">

                    {{-- Grafik Tren Kehadiran 7 Hari (Pure SVG/CSS) --}}
                    <div class="bg-white border border-slate-200 rounded-xl p-6">
                        <div class="flex flex-wrap items-center justify-between gap-3 mb-5">
                            <div>
                                <h3 class="text-base font-bold text-slate-900">Tren Kehadiran 7 Hari Terakhir</h3>
                                <p class="text-xs text-slate-500">Perbandingan karyawan tepat waktu, terlambat, dan tidak hadir</p>
                            </div>
                            <div class="flex items-center gap-4 text-xs text-slate-600">
                                <span class="inline-flex items-center gap-1.5">
                                    <span class="w-2.5 h-2.5 rounded-sm bg-emerald-500"></span> Tepat Waktu
                                </span>
                                <span class="inline-flex items-center gap-1.5">
                                    <span class="w-2.5 h-2.5 rounded-sm bg-amber-400"></span> Terlambat
                                </span>
                                <span class="inline-flex items-center gap-1.5">
                                    <span class="w-2.5 h-2.5 rounded-sm bg-slate-200"></span> Belum/Tidak Hadir
                                </span>
                            </div>
                        </div>

                        @php
                            $chartMax = max(1, $totalActiveKaryawan);
                            $svgWidth = 560;
                            $svgHeight = 190;
                            $plotTop = 12;
                            $plotHeight = 138;
                            $barWidth = 34;
                            $colStep = 76;
                            $startX = 36;
                        @endphp

                        <div class="w-full overflow-x-auto">
                            <svg viewBox="0 0 {{ $svgWidth }} {{ $svgHeight }}" class="w-full h-48 min-w-[440px]" role="img" aria-label="Grafik tren kehadiran 7 hari terakhir">
                                {{-- Garis grid horizontal --}}
                                @foreach ([0, 0.25, 0.5, 0.75, 1] as $tick)
                                    @php $y = $plotTop + ($plotHeight * (1 - $tick)); @endphp
                                    <line x1="28" y1="{{ $y }}" x2="{{ $svgWidth - 8 }}" y2="{{ $y }}" stroke="#e2e8f0" stroke-width="1" stroke-dasharray="{{ $tick > 0 ? '3 3' : '' }}" />
                                    <text x="22" y="{{ $y + 3 }}" text-anchor="end" font-size="10" fill="#94a3b8">{{ (int) round($chartMax * $tick) }}</text>
                                @endforeach

                                {{-- Batang per hari --}}
                                @foreach ($trend7Days as $idx => $day)
                                    @php
                                        $x = $startX + ($idx * $colStep);
                                        $hOnTime = ($day['on_time'] / $chartMax) * $plotHeight;
                                        $hLate = ($day['late'] / $chartMax) * $plotHeight;
                                        $hAbsent = ($day['absent'] / $chartMax) * $plotHeight;

                                        $yOnTime = $plotTop + $plotHeight - $hOnTime;
                                        $yLate = $yOnTime - $hLate;
                                        $yAbsent = $yLate - $hAbsent;
                                    @endphp
                                    <g>
                                        <title>{{ $day['label'] }} ({{ $day['date'] }}): {{ $day['on_time'] }} tepat waktu, {{ $day['late'] }} terlambat, {{ $day['absent'] }} tidak hadir</title>
                                        @if ($hAbsent > 0)
                                            <rect x="{{ $x }}" y="{{ $yAbsent }}" width="{{ $barWidth }}" height="{{ $hAbsent }}" rx="3" fill="{{ $day['is_weekend'] ? '#f1f5f9' : '#e2e8f0' }}" />
                                        @endif
                                        @if ($hLate > 0)
                                            <rect x="{{ $x }}" y="{{ $yLate }}" width="{{ $barWidth }}" height="{{ $hLate }}" fill="#fbbf24" />
                                        @endif
                                        @if ($hOnTime > 0)
                                            <rect x="{{ $x }}" y="{{ $yOnTime }}" width="{{ $barWidth }}" height="{{ $hOnTime }}" fill="#10b981" />
                                        @endif
                                        <text x="{{ $x + ($barWidth / 2) }}" y="{{ $plotTop + $plotHeight + 16 }}" text-anchor="middle" font-size="11" font-weight="600" fill="{{ $day['is_weekend'] ? '#94a3b8' : '#334155' }}">
                                            {{ $day['label'] }}
                                        </text>
                                        <text x="{{ $x + ($barWidth / 2) }}" y="{{ $plotTop + $plotHeight + 30 }}" text-anchor="middle" font-size="10" fill="#94a3b8">
                                            {{ $day['date'] }}
                                        </text>
                                    </g>
                                @endforeach
                            </svg>
                        </div>
                    </div>

                    {{-- Pantauan Kehadiran Hari Ini --}}
                    <div class="bg-white border border-slate-200 rounded-xl p-6">
                        <div class="flex items-center justify-between mb-4">
                            <h3 class="text-base font-bold text-slate-900">Pantauan Kehadiran Hari Ini</h3>
                            <a href="{{ route('laporan.absensi.index') }}" class="text-xs font-semibold text-indigo-600 hover:underline">
                                Buka Laporan Lengkap →
                            </a>
                        </div>

                        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                            {{-- Daftar Terlambat --}}
                            <div>
                                <div class="flex items-center justify-between pb-2 mb-3 border-b border-slate-100">
                                    <span class="text-xs font-semibold text-slate-700">Terlambat Masuk</span>
                                    <span class="text-xs font-semibold text-amber-700 bg-amber-50 px-2 py-0.5 rounded-full tabular-nums">{{ $lateCount }}</span>
                                </div>
                                <div class="space-y-2">
                                    @forelse (array_slice($lateToday, 0, 6) as $row)
                                        <div class="flex items-center justify-between text-sm py-1.5 px-2.5 rounded-lg bg-amber-50/50 border border-amber-100">
                                            <span class="font-medium text-slate-800 truncate">{{ $row['name'] }}</span>
                                            <span class="text-xs font-semibold text-amber-800 tabular-nums shrink-0 ml-2">
                                                {{ $row['check_in'] }} (+{{ $row['late_minutes'] }} mnt)
                                            </span>
                                        </div>
                                    @empty
                                        <p class="text-xs text-slate-400 py-4 text-center">Belum ada karyawan terlambat hari ini.</p>
                                    @endforelse
                                </div>
                            </div>

                            {{-- Daftar Belum Check-in / Cuti --}}
                            <div>
                                <div class="flex items-center justify-between pb-2 mb-3 border-b border-slate-100">
                                    <span class="text-xs font-semibold text-slate-700">Belum Check-in / Cuti</span>
                                    <span class="text-xs font-semibold text-slate-700 bg-slate-100 px-2 py-0.5 rounded-full tabular-nums">{{ $notCheckedIn->count() }}</span>
                                </div>
                                <div class="space-y-2">
                                    @forelse ($notCheckedIn->take(6) as $row)
                                        <div class="flex items-center justify-between text-sm py-1.5 px-2.5 rounded-lg bg-slate-50 border border-slate-100">
                                            <span class="font-medium text-slate-800 truncate">{{ $row['name'] }}</span>
                                            @if ($row['leave_type'])
                                                <span class="text-xs font-semibold text-blue-700 bg-blue-50 px-2 py-0.5 rounded-full shrink-0 ml-2">
                                                    {{ ucfirst($row['leave_type']) }}
                                                </span>
                                            @else
                                                <span class="text-xs font-semibold text-rose-700 bg-rose-50 px-2 py-0.5 rounded-full shrink-0 ml-2">
                                                    Belum Absen
                                                </span>
                                            @endif
                                        </div>
                                    @empty
                                        <p class="text-xs text-emerald-600 font-medium py-4 text-center">Seluruh karyawan aktif sudah absen hari ini.</p>
                                    @endforelse
                                </div>
                            </div>
                        </div>
                    </div>

                </div>

                {{-- KOLOM KANAN: Status Sistem & Aksi Cepat, Kontrak, Audit Log --}}
                <div class="lg:col-span-4 space-y-6">

                    {{-- Pusat Kendali & Status Sistem --}}
                    <div class="bg-white border border-slate-200 rounded-xl p-5">
                        <div class="flex items-center justify-between mb-4">
                            <h3 class="text-base font-bold text-slate-900">Status Sistem & Aksi Cepat</h3>
                            <a href="{{ route('admin.settings.index') }}" class="text-xs font-medium text-slate-500 hover:text-slate-800">Ubah</a>
                        </div>

                        <div class="space-y-2.5 text-xs border-b border-slate-100 pb-4 mb-4">
                            <div class="flex items-center justify-between">
                                <span class="text-slate-500">Jam Kerja</span>
                                <span class="font-semibold text-slate-800 tabular-nums">{{ substr($jamMasuk, 0, 5) }} – {{ substr($jamPulang, 0, 5) }}</span>
                            </div>
                            <div class="flex items-center justify-between">
                                <span class="text-slate-500">Radius GPS</span>
                                <span class="font-semibold text-slate-800 tabular-nums">{{ $radiusAbsensi }} meter</span>
                            </div>
                            <div class="flex items-center justify-between">
                                <span class="text-slate-500">Koordinat Kantor</span>
                                <span class="px-2 py-0.5 rounded-full font-semibold {{ $officeConfigured ? 'bg-emerald-50 text-emerald-700' : 'bg-rose-50 text-rose-700' }}">
                                    {{ $officeConfigured ? 'Terkonfigurasi' : 'Belum Diatur' }}
                                </span>
                            </div>
                            <div class="flex items-center justify-between">
                                <span class="text-slate-500">Token QR Hari Ini</span>
                                <span class="px-2 py-0.5 rounded-full font-semibold {{ $qrTokenToday ? 'bg-emerald-50 text-emerald-700' : 'bg-amber-50 text-amber-700' }}">
                                    {{ $qrTokenToday ? 'Aktif' : 'Belum Dibuat' }}
                                </span>
                            </div>
                        </div>

                        <div class="grid grid-cols-2 gap-2 text-xs">
                            <a href="{{ route('admin.qrcode.show') }}"
                               class="flex items-center justify-center gap-1.5 px-3 py-2 rounded-lg bg-slate-50 hover:bg-slate-100 border border-slate-200 font-semibold text-slate-700 transition">
                                <x-heroicon-o-qr-code class="w-4 h-4 text-slate-600" />
                                <span>Buka QR</span>
                            </a>
                            <a href="{{ route('admin.payroll.index') }}"
                               class="flex items-center justify-center gap-1.5 px-3 py-2 rounded-lg bg-slate-50 hover:bg-slate-100 border border-slate-200 font-semibold text-slate-700 transition">
                                <x-heroicon-o-currency-dollar class="w-4 h-4 text-slate-600" />
                                <span>Penggajian</span>
                            </a>
                            <a href="{{ route('admin.users.index') }}"
                               class="flex items-center justify-center gap-1.5 px-3 py-2 rounded-lg bg-slate-50 hover:bg-slate-100 border border-slate-200 font-semibold text-slate-700 transition">
                                <x-heroicon-o-users class="w-4 h-4 text-slate-600" />
                                <span>Kelola User</span>
                            </a>
                            <form method="POST" action="{{ route('admin.users.check-expired-contracts') }}">
                                @csrf
                                <button type="submit"
                                        class="w-full flex items-center justify-center gap-1.5 px-3 py-2 rounded-lg bg-slate-50 hover:bg-slate-100 border border-slate-200 font-semibold text-slate-700 transition">
                                    <x-heroicon-o-shield-exclamation class="w-4 h-4 text-slate-600" />
                                    <span>Cek Kontrak</span>
                                </button>
                            </form>
                        </div>
                    </div>

                    {{-- Status Kontrak Karyawan (30 Hari) --}}
                    <div class="bg-white border {{ $expiringContracts->isNotEmpty() ? 'border-amber-300' : 'border-slate-200' }} rounded-xl p-5">
                        <div class="flex items-center justify-between mb-3">
                            <h3 class="text-base font-bold text-slate-900">Kontrak Hampir Habis</h3>
                            @if ($expiringContracts->isNotEmpty())
                                <span class="text-xs font-semibold px-2 py-0.5 rounded-full bg-amber-100 text-amber-800 tabular-nums">
                                    {{ $expiringContracts->count() }}
                                </span>
                            @endif
                        </div>

                        @if ($expiringContracts->isNotEmpty())
                            <p class="text-xs font-semibold text-amber-800 mb-3">Peringatan Kontrak Hampir Habis ({{ $expiringContracts->count() }})</p>
                            <div class="space-y-2">
                                @foreach ($expiringContracts as $emp)
                                    @php $sisa = $emp->sisaHariKontrak(); @endphp
                                    <div class="flex items-center justify-between bg-amber-50/60 px-3 py-2 rounded-lg border border-amber-200 text-xs">
                                        <div class="min-w-0">
                                            <p class="font-semibold text-slate-900 truncate">{{ $emp->name }}</p>
                                            <p class="text-slate-500">Berakhir: {{ $emp->contract_end_date->format('d/m/Y') }}</p>
                                        </div>
                                        <div class="flex items-center gap-2 shrink-0 ml-2">
                                            <span class="px-2 py-0.5 rounded-full font-semibold {{ $sisa < 0 ? 'bg-rose-100 text-rose-800' : 'bg-amber-100 text-amber-800' }}">
                                                {{ $sisa < 0 ? 'Lewat ' . abs($sisa) . ' hr' : ($sisa === 0 ? 'Hari ini' : $sisa . ' hr lagi') }}
                                            </span>
                                            <a href="{{ route('admin.users.edit', $emp) }}" class="text-indigo-600 hover:underline font-semibold">Edit</a>
                                        </div>
                                    </div>
                                @endforeach
                            </div>
                        @else
                            <p class="text-xs text-slate-500">Semua kontrak aktif aman dalam 30 hari ke depan.</p>
                        @endif
                    </div>

                    {{-- Aktivitas Terbaru (Audit Log) --}}
                    <div class="bg-white border border-slate-200 rounded-xl p-5">
                        <div class="flex items-center justify-between mb-4">
                            <h3 class="text-base font-bold text-slate-900">Aktivitas Terbaru</h3>
                            <a href="{{ route('admin.audit-logs.index') }}" class="text-xs font-semibold text-indigo-600 hover:underline">Semua log →</a>
                        </div>

                        <div class="space-y-3">
                            @forelse ($recentLogs as $log)
                                @php
                                    $dotColor = match (true) {
                                        str_contains($log->activity, 'gagal') || str_contains($log->activity, 'menolak') || str_contains($log->activity, 'menghapus') => 'bg-rose-500',
                                        str_contains($log->activity, 'memperbarui') => 'bg-amber-500',
                                        str_contains($log->activity, 'menyetujui') || $log->activity === 'login' => 'bg-emerald-500',
                                        default => 'bg-indigo-500',
                                    };
                                @endphp
                                <div class="flex items-start gap-3 text-xs">
                                    <span class="mt-1.5 w-2 h-2 rounded-full shrink-0 {{ $dotColor }}"></span>
                                    <div class="min-w-0 flex-1">
                                        <p class="text-slate-700 leading-snug">
                                            <span class="font-semibold text-slate-900">{{ $log->user->name ?? 'Sistem' }}</span>
                                            {{ str_replace('_', ' ', $log->activity) }}
                                            <span class="font-medium text-indigo-600">#{{ $log->auditable_id }}</span>
                                            <span class="text-slate-400">({{ class_basename($log->auditable_type) }})</span>
                                        </p>
                                        <p class="text-slate-400 mt-0.5">{{ $log->created_at->diffForHumans() }}</p>
                                    </div>
                                </div>
                            @empty
                                <p class="text-center text-xs text-slate-400 py-3">Belum ada aktivitas tercatat.</p>
                            @endforelse
                        </div>
                    </div>

                </div>
            </div>

        </div>
    </div>
</x-app-layout>
