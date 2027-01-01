<?php

namespace App\Http\Controllers;

use App\Models\Attendance;
use App\Models\Member;
use App\Models\Payment;
use App\Models\Setting;
use Database\Seeders\RealisticDummySeeder;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class SettingController extends Controller
{
    public function index()
    {
        $settings = Setting::allMap();
        $dataCounts = [
            'members'     => Member::count(),
            'payments'    => Payment::count(),
            'attendances' => Attendance::count(),
        ];

        return view('settings.index', compact('settings', 'dataCounts'));
    }

    public function update(Request $request)
    {
        $validated = $request->validate([
            'gym_name'                => ['required', 'string', 'max:80'],
            'gym_subtitle'            => ['nullable', 'string', 'max:80'],
            'dashboard_greeting'      => ['required', 'string', 'max:60'],
            'color_primary'           => ['required', 'regex:/^#[0-9A-Fa-f]{6}$/'],
            'color_accent'            => ['required', 'regex:/^#[0-9A-Fa-f]{6}$/'],
            'color_secondary'         => ['required', 'regex:/^#[0-9A-Fa-f]{6}$/'],
            'attendance_chart_days'   => ['required', 'integer', 'in:7,14,30'],
            'expiring_days_threshold' => ['required', 'integer', 'min:1', 'max:30'],
            'logo'                    => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:2048'],
        ], [
            'color_primary.regex'   => 'Format warna utama harus berupa kode Hex valid (contoh: #1B1432).',
            'color_accent.regex'    => 'Format warna aksen harus berupa kode Hex valid (contoh: #D56E44).',
            'color_secondary.regex' => 'Format warna sekunder harus berupa kode Hex valid (contoh: #753F56).',
            'logo.image'            => 'File logo harus berupa gambar (JPG, PNG, atau WEBP).',
            'logo.max'              => 'Ukuran file logo maksimal 2 MB.',
        ]);

        $primary = strtoupper($validated['color_primary']);
        $accent = strtoupper($validated['color_accent']);
        $secondary = strtoupper($validated['color_secondary']);

        $payload = [
            'gym_name'                => trim($validated['gym_name']),
            'gym_subtitle'            => trim((string) ($validated['gym_subtitle'] ?? '')),
            'dashboard_greeting'      => trim($validated['dashboard_greeting']),
            'color_primary'           => $primary,
            'color_primary_dark'      => Setting::darkenHex($primary, 0.72),
            'color_primary_light'     => Setting::tintHex($primary, 0.89),
            'color_accent'            => $accent,
            'color_accent_light'      => Setting::tintHex($accent, 0.90),
            'color_secondary'         => $secondary,
            'color_secondary_light'   => Setting::tintHex($secondary, 0.90),
            'use_abstract_bg'         => $request->boolean('use_abstract_bg') ? '1' : '0',
            'show_attendance_chart'   => $request->boolean('show_attendance_chart') ? '1' : '0',
            'show_revenue_chart'      => $request->boolean('show_revenue_chart') ? '1' : '0',
            'show_alert_members'      => $request->boolean('show_alert_members') ? '1' : '0',
            'show_recent_attendances' => $request->boolean('show_recent_attendances') ? '1' : '0',
            'attendance_chart_days'   => (string) $validated['attendance_chart_days'],
            'expiring_days_threshold' => (string) $validated['expiring_days_threshold'],
        ];

        if ($request->hasFile('logo')) {
            $file = $request->file('logo');
            $mime = $file->getMimeType() ?: 'image/png';
            $raw  = file_get_contents($file->getRealPath());
            $payload['logo_path'] = 'data:' . $mime . ';base64,' . base64_encode($raw);
        }

        Setting::setMany($payload);

        return redirect()->route('settings.index')
            ->with('success', 'Pengaturan tampilan dan sistem berhasil diperbarui.');
    }

    public function reset()
    {
        Setting::query()->delete();
        Setting::clearCache();

        return redirect()->route('settings.index')
            ->with('success', 'Pengaturan berhasil dikembalikan ke setelan awal (default Jambi Bugar Gym).');
    }

    public function clearData(Request $request)
    {
        $request->validate([
            'confirm_text' => ['required', 'string'],
        ]);

        if (strtoupper(trim($request->input('confirm_text'))) !== 'HAPUS') {
            return redirect()->route('settings.index')
                ->with('error', 'Konfirmasi gagal. Ketik kata HAPUS dengan benar untuk mengosongkan data operasional ke 0.');
        }

        DB::statement('SET FOREIGN_KEY_CHECKS=0;');
        DB::table('attendances')->truncate();
        DB::table('payments')->truncate();
        DB::table('members')->truncate();
        DB::statement('SET FOREIGN_KEY_CHECKS=1;');

        return redirect()->route('settings.index')
            ->with('success', 'Seluruh data Anggota, Pembayaran, dan Absensi berhasil dikosongkan ke 0. Akun, pengaturan tema, dan menu konsumsi tetap aman.');
    }

    public function seedDummy()
    {
        if (\App\Models\Member::count() > 0) {
            return back()->with('error', 'Data operasional sudah terisi. Muat data simulasi hanya tersedia saat data masih kosong.');
        }

        $seeder = new RealisticDummySeeder();
        $seeder->run();

        return redirect()->route('settings.index')
            ->with('success', 'Data simulasi demo (50 anggota, riwayat absensi 14 hari, dan transaksi bulan berjalan) berhasil diisi.');
    }
}
