<?php

namespace App\Http\Controllers;

use App\Models\Attendance;
use App\Models\Member;
use App\Models\Payment;
use App\Models\Setting;
use Carbon\Carbon;

class DashboardController extends Controller
{
    public function index()
    {
        $today = Carbon::today();
        $now = Carbon::now();
        $threshold = max(1, (int) Setting::getValue('expiring_days_threshold', 3));
        $chartDays = max(3, min(30, (int) Setting::getValue('attendance_chart_days', 7)));

        // 1. Statistik Anggota
        $memberStats = [
            'total' => Member::count(),
            'aktif' => Member::whereDate('tanggal_berakhir', '>', $today->copy()->addDays($threshold))->count(),
            'segera_habis' => Member::whereBetween('tanggal_berakhir', [$today, $today->copy()->addDays($threshold)])->count(),
            'kedaluwarsa' => Member::whereDate('tanggal_berakhir', '<', $today)->count(),
            'laki' => Member::where('jenis_kelamin', 'L')->count(),
            'perempuan' => Member::where('jenis_kelamin', 'P')->count(),
        ];

        // 2. Statistik Pemasukan Bulan Berjalan (dipisah 3 cabang)
        $paymentQuery = Payment::whereYear('tanggal_bayar', $now->year)
            ->whereMonth('tanggal_bayar', $now->month);

        $paymentStats = [
            'total' => (clone $paymentQuery)->sum('nominal'),
            'member' => (clone $paymentQuery)->where('kategori', 'member')->sum('nominal'),
            'visit' => (clone $paymentQuery)->where('kategori', 'visit')->sum('nominal'),
            'air_mineral' => (clone $paymentQuery)->where('kategori', 'air_mineral')->sum('nominal'),
        ];

        // 3. Statistik Absensi Hari Ini
        $attendanceQuery = Attendance::whereDate('tanggal', $today);
        $attendanceStats = [
            'total' => (clone $attendanceQuery)->count(),
            'member' => (clone $attendanceQuery)->where('tipe_kunjungan', 'member')->count(),
            'visit' => (clone $attendanceQuery)->where('tipe_kunjungan', 'visit')->count(),
            'laki' => (clone $attendanceQuery)->where('jenis_kelamin', 'L')->count(),
            'perempuan' => (clone $attendanceQuery)->where('jenis_kelamin', 'P')->count(),
        ];

        // 4. Data Grafik Kunjungan (dinamis sesuai pengaturan: 7/14/30 hari)
        $chartLabels = [];
        $chartMember = [];
        $chartVisit = [];
        for ($i = $chartDays - 1; $i >= 0; $i--) {
            $date = $today->copy()->subDays($i);
            $chartLabels[] = $date->translatedFormat('d M');
            $chartMember[] = Attendance::whereDate('tanggal', $date)->where('tipe_kunjungan', 'member')->count();
            $chartVisit[] = Attendance::whereDate('tanggal', $date)->where('tipe_kunjungan', 'visit')->count();
        }

        // 5. Anggota yang Perlu Perhatian (Segera Habis & Kedaluwarsa)
        $alertMembers = Member::whereDate('tanggal_berakhir', '<=', $today->copy()->addDays($threshold))
            ->orderBy('tanggal_berakhir', 'asc')
            ->limit(6)
            ->get();

        // 6. Kunjungan Terbaru Hari Ini
        $recentAttendances = Attendance::with('member')
            ->whereDate('tanggal', $today)
            ->orderByDesc('jam_masuk')
            ->orderByDesc('id')
            ->limit(6)
            ->get();

        return view('dashboard', compact(
            'memberStats',
            'paymentStats',
            'attendanceStats',
            'chartLabels',
            'chartMember',
            'chartVisit',
            'alertMembers',
            'recentAttendances',
            'chartDays',
            'threshold'
        ));
    }
}
