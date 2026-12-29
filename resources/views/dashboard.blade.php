@extends('layouts.app')

@section('title', 'Dashboard')
@section('heading', 'Ringkasan Operasional')

@push('head')
    <script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.3/dist/chart.umd.min.js"></script>
@endpush

@section('content')
@php
    $showAttChart   = ($appSettings['show_attendance_chart'] ?? '1') === '1';
    $showRevChart   = ($appSettings['show_revenue_chart'] ?? '1') === '1';
    $showAlerts     = ($appSettings['show_alert_members'] ?? '1') === '1';
    $showRecent     = ($appSettings['show_recent_attendances'] ?? '1') === '1';
@endphp

{{-- Header Sambutan Ringkas --}}
<div class="mb-6 flex flex-col sm:flex-row sm:items-center justify-between gap-3">
    <div>
        <h2 class="font-display font-bold text-xl text-ink">
            {{ $appSettings['dashboard_greeting'] }}, {{ auth()->user()->name }}
        </h2>
        <p class="text-xs text-neutral-500 mt-0.5">
            Pantauan langsung keanggotaan, pemasukan bulan {{ now()->translatedFormat('F Y') }}, dan kunjungan harian {{ $appSettings['gym_name'] }}.
        </p>
    </div>
    @if (auth()->user()->role === 'admin')
        <div class="flex flex-wrap gap-2">
            <a href="{{ route('attendances.index') }}"
               class="inline-flex items-center gap-1.5 px-3.5 py-2 rounded-lg bg-pine hover:bg-pine-dark text-white text-xs font-medium transition">
                <i data-lucide="clipboard-check" class="w-3.5 h-3.5"></i>
                Catat Absen
            </a>
            <a href="{{ route('payments.index') }}"
               class="inline-flex items-center gap-1.5 px-3.5 py-2 rounded-lg bg-white border border-stoneborder hover:border-pine text-ink text-xs font-medium transition">
                <i data-lucide="wallet" class="w-3.5 h-3.5"></i>
                Catat Bayar
            </a>
            <a href="{{ route('settings.index') }}"
               class="inline-flex items-center gap-1.5 px-3 py-2 rounded-lg bg-white border border-stoneborder hover:border-pine text-neutral-600 hover:text-pine text-xs font-medium transition"
               title="Pengaturan Tampilan & Sistem">
                <i data-lucide="sliders-horizontal" class="w-3.5 h-3.5"></i>
                Atur UI
            </a>
        </div>
    @endif
</div>

{{-- 4 KPI Utama --}}
<div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4 mb-6">
    <div class="relative overflow-hidden text-white rounded-xl p-5"
         style="background: linear-gradient(135deg, {{ $appSettings['color_primary'] }} 0%, {{ $appSettings['color_secondary'] }} 140%);">
        <div class="pointer-events-none absolute -right-6 -top-6 w-24 h-24 rounded-full" style="background: {{ $appSettings['color_accent'] }}33;"></div>
        <div class="pointer-events-none absolute -right-2 -bottom-8 w-20 h-20 rounded-full border border-white/10"></div>
        <div class="relative flex items-center justify-between">
            <p class="text-xs text-white/75">Pemasukan Bulan Ini</p>
            <i data-lucide="wallet" class="w-4 h-4 text-white/60"></i>
        </div>
        <p class="relative font-mono font-semibold text-2xl mt-2 tabular-nums">
            Rp {{ number_format($paymentStats['total'], 0, ',', '.') }}
        </p>
        <p class="relative text-[11px] text-white/70 mt-1.5">
            Member: Rp {{ number_format($paymentStats['member'], 0, ',', '.') }}
        </p>
    </div>

    <div class="bg-white border border-stoneborder rounded-xl p-5">
        <div class="flex items-center justify-between">
            <p class="text-xs text-neutral-500">Kunjungan Hari Ini</p>
            <i data-lucide="clipboard-check" class="w-4 h-4 text-pine"></i>
        </div>
        <p class="font-mono font-semibold text-2xl text-ink mt-2 tabular-nums">
            {{ $attendanceStats['total'] }} <span class="text-xs font-sans font-normal text-neutral-400">orang</span>
        </p>
        <p class="text-[11px] text-neutral-500 mt-1.5">
            L: {{ $attendanceStats['laki'] }} · P: {{ $attendanceStats['perempuan'] }} ({{ $attendanceStats['member'] }} Member, {{ $attendanceStats['visit'] }} Visit)
        </p>
    </div>

    <div class="bg-white border border-stoneborder rounded-xl p-5">
        <div class="flex items-center justify-between">
            <p class="text-xs text-neutral-500">Anggota Aktif</p>
            <i data-lucide="users" class="w-4 h-4 text-pine"></i>
        </div>
        <p class="font-mono font-semibold text-2xl text-pine mt-2 tabular-nums">
            {{ $memberStats['aktif'] + $memberStats['segera_habis'] }}
            <span class="text-xs font-sans font-normal text-neutral-400">/ {{ $memberStats['total'] }}</span>
        </p>
        <p class="text-[11px] text-neutral-500 mt-1.5">
            Laki-laki: {{ $memberStats['laki'] }} · Perempuan: {{ $memberStats['perempuan'] }}
        </p>
    </div>

    <div class="bg-white border border-stoneborder rounded-xl p-5">
        <div class="flex items-center justify-between">
            <p class="text-xs text-neutral-500">Perlu Perpanjangan</p>
            <i data-lucide="alert-circle" class="w-4 h-4 text-terracotta"></i>
        </div>
        <p class="font-mono font-semibold text-2xl text-terracotta mt-2 tabular-nums">
            {{ $memberStats['kedaluwarsa'] }}
        </p>
        <p class="text-[11px] text-mutedgold mt-1.5">
            + {{ $memberStats['segera_habis'] }} anggota segera habis (≤{{ $threshold }} hari)
        </p>
    </div>
</div>

{{-- Grafik (Chart.js) — Tampil sesuai Pengaturan Admin --}}
@if ($showAttChart || $showRevChart)
<div class="grid grid-cols-1 lg:grid-cols-3 gap-6 mb-6">
    @if ($showAttChart)
    <div class="{{ $showRevChart ? 'lg:col-span-2' : 'lg:col-span-3' }} bg-white border border-stoneborder rounded-xl p-5">
        <div class="flex items-center justify-between mb-4">
            <div>
                <h3 class="font-display font-bold text-sm text-ink">Tren Kunjungan {{ $chartDays }} Hari Terakhir</h3>
                <p class="text-xs text-neutral-400">Perbandingan kehadiran Member vs Visit harian</p>
            </div>
        </div>
        <div class="h-60">
            <canvas id="attendanceChart"></canvas>
        </div>
    </div>
    @endif

    @if ($showRevChart)
    <div class="{{ $showAttChart ? '' : 'lg:col-span-3' }} bg-white border border-stoneborder rounded-xl p-5 flex flex-col justify-between">
        <div>
            <h3 class="font-display font-bold text-sm text-ink">Komposisi Pemasukan</h3>
            <p class="text-xs text-neutral-400 mb-4">Bulan {{ now()->translatedFormat('F Y') }}</p>
            <div class="h-44 flex items-center justify-center">
                <canvas id="revenueChart"></canvas>
            </div>
        </div>
        <div class="mt-4 pt-3 border-t border-stoneborder space-y-1.5 text-xs">
            <div class="flex justify-between items-center">
                <span class="inline-flex items-center gap-1.5 text-neutral-600">
                    <span class="w-2 h-2 rounded-full bg-pine"></span>
                    Iuran Member
                </span>
                <span class="font-mono font-semibold text-pine tabular-nums">Rp {{ number_format($paymentStats['member'], 0, ',', '.') }}</span>
            </div>
            <div class="flex justify-between items-center">
                <span class="inline-flex items-center gap-1.5 text-neutral-600">
                    <span class="w-2 h-2 rounded-full bg-terracotta"></span>
                    Visit / Harian
                </span>
                <span class="font-mono font-semibold text-terracotta tabular-nums">Rp {{ number_format($paymentStats['visit'], 0, ',', '.') }}</span>
            </div>
            <div class="flex justify-between items-center">
                <span class="inline-flex items-center gap-1.5 text-neutral-600">
                    <span class="w-2 h-2 rounded-full bg-mutedgold"></span>
                    Makanan & Minuman
                </span>
                <span class="font-mono font-semibold text-mutedgold tabular-nums">Rp {{ number_format($paymentStats['air_mineral'], 0, ',', '.') }}</span>
            </div>
        </div>
    </div>
    @endif
</div>
@endif

{{-- 2 Panel Bawah: Peringatan Masa Aktif & Absensi Hari Ini --}}
@if ($showAlerts || $showRecent)
<div class="grid grid-cols-1 {{ ($showAlerts && $showRecent) ? 'lg:grid-cols-2' : '' }} gap-6">
    @if ($showAlerts)
    <div class="bg-white border border-stoneborder rounded-xl overflow-hidden">
        <div class="px-5 py-4 border-b border-stoneborder flex items-center justify-between">
            <div>
                <h3 class="font-display font-bold text-sm text-ink">Peringatan Masa Aktif Anggota</h3>
                <p class="text-xs text-neutral-400">Segera habis (≤{{ $threshold }} hari) & kedaluwarsa</p>
            </div>
            <a href="{{ route('members.index', ['status' => 'kedaluwarsa']) }}" class="text-xs font-medium text-pine hover:underline">
                Lihat Semua
            </a>
        </div>
        <div class="divide-y divide-stoneborder">
            @forelse ($alertMembers as $m)
                <div class="px-5 py-3 flex items-center justify-between gap-3">
                    <div class="min-w-0">
                        <p class="text-sm font-medium text-ink truncate">{{ $m->nama }}</p>
                        <p class="text-[11px] font-mono text-neutral-400">
                            {{ $m->kode_member }} · s/d {{ $m->tanggal_berakhir->format('d/m/Y') }}
                        </p>
                    </div>
                    <div class="flex items-center gap-2 shrink-0">
                        @if ($m->status === 'kedaluwarsa')
                            <span class="px-2 py-0.5 rounded-full text-[11px] font-medium bg-terracotta-light text-terracotta">Kedaluwarsa</span>
                        @else
                            <span class="px-2 py-0.5 rounded-full text-[11px] font-medium bg-mutedgold-light text-mutedgold">{{ $m->sisa_hari }} hr lagi</span>
                        @endif
                        @if (auth()->user()->role === 'admin')
                            <a href="{{ route('payments.index', ['member_id' => $m->id]) }}"
                               class="px-2.5 py-1 rounded-md text-xs font-medium bg-pine-light text-pine hover:bg-pine hover:text-white transition">
                                Perpanjang
                            </a>
                        @endif
                    </div>
                </div>
            @empty
                <div class="px-5 py-8 text-center text-xs text-neutral-400">
                    Semua anggota dalam kondisi aktif.
                </div>
            @endforelse
        </div>
    </div>
    @endif

    @if ($showRecent)
    <div class="bg-white border border-stoneborder rounded-xl overflow-hidden">
        <div class="px-5 py-4 border-b border-stoneborder flex items-center justify-between">
            <div>
                <h3 class="font-display font-bold text-sm text-ink">Kunjungan Terbaru Hari Ini</h3>
                <p class="text-xs text-neutral-400">{{ now()->translatedFormat('d F Y') }}</p>
            </div>
            <a href="{{ route('attendances.index') }}" class="text-xs font-medium text-pine hover:underline">
                Lihat Semua
            </a>
        </div>
        <div class="divide-y divide-stoneborder">
            @forelse ($recentAttendances as $att)
                <div class="px-5 py-3 flex items-center justify-between gap-3">
                    <div class="min-w-0">
                        <p class="text-sm font-medium text-ink truncate">{{ $att->nama_pengunjung }}</p>
                        <p class="text-[11px] text-neutral-400">
                            {{ $att->tipe_kunjungan === 'member' ? 'Member' : 'Visit' }} · {{ $att->jenis_kelamin === 'L' ? 'Laki-laki' : 'Perempuan' }}
                        </p>
                    </div>
                    <span class="font-mono text-xs text-neutral-600 tabular-nums shrink-0">
                        {{ substr($att->jam_masuk, 0, 5) }}
                    </span>
                </div>
            @empty
                <div class="px-5 py-8 text-center text-xs text-neutral-400">
                    Belum ada pengunjung yang tercatat hari ini.
                </div>
            @endforelse
        </div>
    </div>
    @endif
</div>
@endif
@endsection

@push('scripts')
<script>
    const colorPrimary   = @json($appSettings['color_primary']);
    const colorAccent    = @json($appSettings['color_accent']);
    const colorSecondary = @json($appSettings['color_secondary']);

    const attendanceCtx = document.getElementById('attendanceChart');
    if (attendanceCtx) {
        new Chart(attendanceCtx, {
            type: 'bar',
            data: {
                labels: @json($chartLabels),
                datasets: [
                    {
                        label: 'Member',
                        data: @json($chartMember),
                        backgroundColor: colorPrimary,
                        borderRadius: 6,
                    },
                    {
                        label: 'Visit',
                        data: @json($chartVisit),
                        backgroundColor: colorAccent,
                        borderRadius: 6,
                    }
                ]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                plugins: {
                    legend: { position: 'bottom', labels: { boxWidth: 12, font: { family: 'DM Sans', size: 11 } } }
                },
                scales: {
                    y: { beginAtZero: true, ticks: { precision: 0, font: { family: 'JetBrains Mono', size: 11 } }, grid: { color: '#E6E3EC' } },
                    x: { ticks: { font: { family: 'DM Sans', size: 11 } }, grid: { display: false } }
                }
            }
        });
    }

    const revenueCtx = document.getElementById('revenueChart');
    if (revenueCtx) {
        const revData = [{{ $paymentStats['member'] }}, {{ $paymentStats['visit'] }}, {{ $paymentStats['air_mineral'] }}];
        const hasRevenue = revData.some(v => v > 0);
        new Chart(revenueCtx, {
            type: 'doughnut',
            data: {
                labels: ['Iuran Member', 'Visit', 'Makanan & Minuman'],
                datasets: [{
                    data: hasRevenue ? revData : [1],
                    backgroundColor: hasRevenue ? [colorPrimary, colorAccent, colorSecondary] : ['#E6E3EC'],
                    borderWidth: 0
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                cutout: '68%',
                plugins: {
                    legend: { display: false }
                }
            }
        });
    }
</script>
@endpush
