@extends('layouts.app')

@section('title', 'Pengaturan Sistem')
@section('heading', 'Pengaturan Tampilan & Sistem')

@section('content')
<div class="max-w-4xl space-y-6" x-data="{
    primary: '{{ old('color_primary', $settings['color_primary']) }}',
    accent: '{{ old('color_accent', $settings['color_accent']) }}',
    secondary: '{{ old('color_secondary', $settings['color_secondary']) }}',
    clearModal: false,
    confirmText: ''
}">
    @if ($errors->any())
        <div class="px-4 py-3 rounded-xl bg-terracotta-light border border-terracotta/30 text-terracotta text-sm">
            {{ $errors->first() }}
        </div>
    @endif

    <form method="POST" action="{{ route('settings.update') }}" enctype="multipart/form-data" class="space-y-6">
        @csrf
        @method('PUT')

        {{-- Bagian 1: Identitas & Logo --}}
        <div class="bg-white border border-stoneborder rounded-xl p-6">
            <div class="mb-5 pb-3 border-b border-stoneborder">
                <h2 class="font-display font-bold text-base text-ink">1. Identitas & Logo Aplikasi</h2>
                <p class="text-xs text-neutral-500 mt-0.5">Ubah nama gym, subjudul, sapaan dashboard, atau ganti logo langsung tanpa membuka kode.</p>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                <div>
                    <label class="block text-xs font-medium text-neutral-700 mb-1.5">Nama Gym / Aplikasi</label>
                    <input type="text" name="gym_name" value="{{ old('gym_name', $settings['gym_name']) }}" required
                           class="w-full px-3.5 py-2 rounded-lg border border-stoneborder text-sm focus:outline-none focus:border-pine">
                </div>
                <div>
                    <label class="block text-xs font-medium text-neutral-700 mb-1.5">Subjudul Sidebar (Opsional)</label>
                    <input type="text" name="gym_subtitle" value="{{ old('gym_subtitle', $settings['gym_subtitle']) }}"
                           placeholder="Contoh: Sistem Manajemen"
                           class="w-full px-3.5 py-2 rounded-lg border border-stoneborder text-sm focus:outline-none focus:border-pine">
                </div>
                <div>
                    <label class="block text-xs font-medium text-neutral-700 mb-1.5">Teks Sapaan di Dashboard</label>
                    <input type="text" name="dashboard_greeting" value="{{ old('dashboard_greeting', $settings['dashboard_greeting']) }}" required
                           placeholder="Contoh: Selamat Datang / Halo"
                           class="w-full px-3.5 py-2 rounded-lg border border-stoneborder text-sm focus:outline-none focus:border-pine">
                    <p class="text-[11px] text-neutral-400 mt-1">Akan tampil sebagai: <strong>{{ $settings['dashboard_greeting'] }}, {{ auth()->user()->name }}</strong></p>
                </div>
                <div>
                    <label class="block text-xs font-medium text-neutral-700 mb-1.5">Ganti Logo (JPG/PNG/WEBP, maks 2MB)</label>
                    <div class="flex items-center gap-3">
                        <img src="{{ $settings['logo_url'] }}" alt="Logo saat ini"
                             class="w-11 h-11 rounded-xl object-contain bg-white border border-stoneborder p-0.5 shrink-0">
                        <input type="file" name="logo" accept="image/jpeg,image/png,image/webp"
                               class="block w-full text-xs text-neutral-600 file:mr-3 file:py-1.5 file:px-3 file:rounded-lg file:border file:border-stoneborder file:text-xs file:font-medium file:bg-alabaster file:text-ink hover:file:bg-pine-light">
                    </div>
                </div>
            </div>
        </div>

        {{-- Bagian 2: Warna Tema & Latar --}}
        <div class="bg-white border border-stoneborder rounded-xl p-6">
            <div class="mb-5 pb-3 border-b border-stoneborder">
                <h2 class="font-display font-bold text-base text-ink">2. Warna Tema & Aksen Latar</h2>
                <p class="text-xs text-neutral-500 mt-0.5">Perubahan warna otomatis berlaku untuk tombol, sidebar aktif, kartu utama, badge, dan grafik Chart.js.</p>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-3 gap-4 mb-5">
                <div class="p-3.5 rounded-xl border border-stoneborder bg-alabaster/40">
                    <label class="block text-xs font-semibold text-ink mb-2">Warna Utama (Primary)</label>
                    <div class="flex items-center gap-2.5">
                        <input type="color" x-model="primary"
                               class="w-10 h-10 rounded-lg border border-stoneborder cursor-pointer bg-white p-0.5">
                        <input type="text" name="color_primary" x-model="primary" required maxlength="7"
                               class="w-full px-3 py-2 rounded-lg border border-stoneborder bg-white font-mono text-xs uppercase">
                    </div>
                    <p class="text-[11px] text-neutral-400 mt-1.5">Sidebar aktif, tombol utama, Member</p>
                </div>

                <div class="p-3.5 rounded-xl border border-stoneborder bg-alabaster/40">
                    <label class="block text-xs font-semibold text-ink mb-2">Warna Aksen (Alert / Visit)</label>
                    <div class="flex items-center gap-2.5">
                        <input type="color" x-model="accent"
                               class="w-10 h-10 rounded-lg border border-stoneborder cursor-pointer bg-white p-0.5">
                        <input type="text" name="color_accent" x-model="accent" required maxlength="7"
                               class="w-full px-3 py-2 rounded-lg border border-stoneborder bg-white font-mono text-xs uppercase">
                    </div>
                    <p class="text-[11px] text-neutral-400 mt-1.5">Kedaluwarsa, Visit, aksen tombol</p>
                </div>

                <div class="p-3.5 rounded-xl border border-stoneborder bg-alabaster/40">
                    <label class="block text-xs font-semibold text-ink mb-2">Warna Sekunder</label>
                    <div class="flex items-center gap-2.5">
                        <input type="color" x-model="secondary"
                               class="w-10 h-10 rounded-lg border border-stoneborder cursor-pointer bg-white p-0.5">
                        <input type="text" name="color_secondary" x-model="secondary" required maxlength="7"
                               class="w-full px-3 py-2 rounded-lg border border-stoneborder bg-white font-mono text-xs uppercase">
                    </div>
                    <p class="text-[11px] text-neutral-400 mt-1.5">Air Mineral, Segera Habis, gradasi</p>
                </div>
            </div>

            <label class="inline-flex items-center gap-2.5 cursor-pointer select-none">
                <input type="checkbox" name="use_abstract_bg" value="1"
                       @checked(($settings['use_abstract_bg'] ?? '1') === '1')
                       class="w-4 h-4 rounded border-stoneborder accent-pine">
                <span class="text-sm text-ink font-medium">Aktifkan aksen latar belakang abstrak halus (pola titik & gradasi tipis)</span>
            </label>
        </div>

        {{-- Bagian 3: Elemen Dashboard & Aturan Status --}}
        <div class="bg-white border border-stoneborder rounded-xl p-6">
            <div class="mb-5 pb-3 border-b border-stoneborder">
                <h2 class="font-display font-bold text-base text-ink">3. Tata Letak Dashboard & Aturan Status</h2>
                <p class="text-xs text-neutral-500 mt-0.5">Aktifkan atau sembunyikan grafik/panel di Dashboard serta atur rentang hari secara instan.</p>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 gap-3 mb-5">
                <label class="flex items-start gap-3 p-3.5 rounded-xl border border-stoneborder hover:bg-alabaster/50 cursor-pointer">
                    <input type="checkbox" name="show_attendance_chart" value="1"
                           @checked(($settings['show_attendance_chart'] ?? '1') === '1')
                           class="mt-0.5 w-4 h-4 rounded border-stoneborder accent-pine">
                    <div>
                        <p class="text-sm font-medium text-ink">Grafik Tren Kunjungan (Batang)</p>
                        <p class="text-[11px] text-neutral-500">Menampilkan perbandingan Member vs Visit harian.</p>
                    </div>
                </label>

                <label class="flex items-start gap-3 p-3.5 rounded-xl border border-stoneborder hover:bg-alabaster/50 cursor-pointer">
                    <input type="checkbox" name="show_revenue_chart" value="1"
                           @checked(($settings['show_revenue_chart'] ?? '1') === '1')
                           class="mt-0.5 w-4 h-4 rounded border-stoneborder accent-pine">
                    <div>
                        <p class="text-sm font-medium text-ink">Grafik Komposisi Pemasukan (Donat)</p>
                        <p class="text-[11px] text-neutral-500">Menampilkan porsi Iuran Member, Visit, dan Makanan & Minuman.</p>
                    </div>
                </label>

                <label class="flex items-start gap-3 p-3.5 rounded-xl border border-stoneborder hover:bg-alabaster/50 cursor-pointer">
                    <input type="checkbox" name="show_alert_members" value="1"
                           @checked(($settings['show_alert_members'] ?? '1') === '1')
                           class="mt-0.5 w-4 h-4 rounded border-stoneborder accent-pine">
                    <div>
                        <p class="text-sm font-medium text-ink">Panel Peringatan Masa Aktif Anggota</p>
                        <p class="text-[11px] text-neutral-500">Daftar cepat anggota segera habis & kedaluwarsa.</p>
                    </div>
                </label>

                <label class="flex items-start gap-3 p-3.5 rounded-xl border border-stoneborder hover:bg-alabaster/50 cursor-pointer">
                    <input type="checkbox" name="show_recent_attendances" value="1"
                           @checked(($settings['show_recent_attendances'] ?? '1') === '1')
                           class="mt-0.5 w-4 h-4 rounded border-stoneborder accent-pine">
                    <div>
                        <p class="text-sm font-medium text-ink">Panel Kunjungan Terbaru Hari Ini</p>
                        <p class="text-[11px] text-neutral-500">Ringkasan daftar pengunjung yang baru masuk.</p>
                    </div>
                </label>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 gap-4 pt-2 border-t border-stoneborder">
                <div>
                    <label class="block text-xs font-medium text-neutral-700 mb-1.5">Rentang Grafik Tren Kunjungan</label>
                    <select name="attendance_chart_days"
                            class="w-full px-3.5 py-2 rounded-lg border border-stoneborder text-sm bg-white focus:outline-none focus:border-pine">
                        <option value="7" @selected((string) ($settings['attendance_chart_days'] ?? '7') === '7')>7 Hari Terakhir (Default)</option>
                        <option value="14" @selected((string) ($settings['attendance_chart_days'] ?? '7') === '14')>14 Hari Terakhir</option>
                        <option value="30" @selected((string) ($settings['attendance_chart_days'] ?? '7') === '30')>30 Hari Terakhir</option>
                    </select>
                </div>
                <div>
                    <label class="block text-xs font-medium text-neutral-700 mb-1.5">Batas Peringatan "Segera Habis" (Hari)</label>
                    <input type="number" name="expiring_days_threshold" min="1" max="30" required
                           value="{{ old('expiring_days_threshold', $settings['expiring_days_threshold']) }}"
                           class="w-full px-3.5 py-2 rounded-lg border border-stoneborder text-sm font-mono focus:outline-none focus:border-pine">
                    <p class="text-[11px] text-neutral-400 mt-1">Anggota dengan sisa masa aktif 0 s/d angka ini ditandai Segera Habis.</p>
                </div>
            </div>
        </div>

        {{-- Tombol Simpan --}}
        <div class="flex flex-wrap items-center justify-between gap-3">
            <button type="submit"
                    class="inline-flex items-center gap-2 px-5 py-2.5 rounded-lg bg-pine hover:bg-pine-dark text-white text-sm font-medium transition">
                <i data-lucide="save" class="w-4 h-4"></i>
                Simpan Pengaturan
            </button>

            <button type="button"
                    onclick="if(confirm('Kembalikan semua pengaturan ke tampilan default Jambi Bugar Gym?')) document.getElementById('reset-settings-form').submit();"
                    class="inline-flex items-center gap-2 px-4 py-2.5 rounded-lg bg-white border border-stoneborder hover:border-terracotta hover:text-terracotta text-neutral-600 text-xs font-medium transition">
                <i data-lucide="rotate-ccw" class="w-3.5 h-3.5"></i>
                Reset ke Default
            </button>
        </div>
    </form>

    <form id="reset-settings-form" method="POST" action="{{ route('settings.reset') }}" class="hidden">
        @csrf
    </form>

    {{-- Bagian 4: Manajemen Data Operasional (Isi Dummy 50 / Kosongkan ke 0) --}}
    <div class="bg-white border border-stoneborder rounded-xl p-6">
        <div class="mb-4 pb-3 border-b border-stoneborder flex flex-col sm:flex-row sm:items-center justify-between gap-2">
            <div>
                <h2 class="font-display font-bold text-base text-ink">4. Manajemen Data Operasional (Demo & Mulai dari 0)</h2>
                <p class="text-xs text-neutral-500 mt-0.5">
                    Gunakan untuk mengisi data simulasi (50 anggota) saat pengujian/demo, atau mengosongkan data ke 0 saat siap dipakai operasional asli.
                </p>
            </div>
        </div>

        {{-- Ringkasan Jumlah Data Saat Ini --}}
        <div class="grid grid-cols-3 gap-3 mb-5">
            <div class="p-3 rounded-xl bg-alabaster/70 border border-stoneborder text-center">
                <p class="text-[11px] text-neutral-500">Data Anggota</p>
                <p class="font-mono font-semibold text-lg text-ink tabular-nums mt-0.5">{{ number_format($dataCounts['members'] ?? 0) }}</p>
            </div>
            <div class="p-3 rounded-xl bg-alabaster/70 border border-stoneborder text-center">
                <p class="text-[11px] text-neutral-500">Transaksi Bayar</p>
                <p class="font-mono font-semibold text-lg text-ink tabular-nums mt-0.5">{{ number_format($dataCounts['payments'] ?? 0) }}</p>
            </div>
            <div class="p-3 rounded-xl bg-alabaster/70 border border-stoneborder text-center">
                <p class="text-[11px] text-neutral-500">Catatan Absensi</p>
                <p class="font-mono font-semibold text-lg text-ink tabular-nums mt-0.5">{{ number_format($dataCounts['attendances'] ?? 0) }}</p>
            </div>
        </div>

        <div class="flex flex-col sm:flex-row items-stretch sm:items-center justify-between gap-3">
            @if(\App\Models\Member::count() === 0)
<form method="POST" action="{{ route('settings.seed-dummy') }}"
                  onsubmit="return confirm('Isi ulang database dengan 50 anggota dummy, absensi 14 hari, dan transaksi contoh? Data operasional yang ada saat ini akan diganti.')">
                @csrf
                <button type="submit"
                        class="w-full sm:w-auto inline-flex items-center justify-center gap-2 px-4 py-2.5 rounded-lg bg-alabaster border border-stoneborder hover:border-pine hover:text-pine text-ink text-xs font-medium transition">
                    <i data-lucide="database" class="w-4 h-4"></i>
                    Muat Data Simulasi
                </button>
            </form>
@else
<div class="p-3.5 rounded-xl border border-slate-200 bg-slate-50 text-xs text-slate-600">Data operasional sudah terisi (<strong>{{ \App\Models\Member::count() }} anggota</strong>). Tombol <strong>Muat Data Simulasi</strong> disembunyikan otomatis untuk mencegah duplikasi data.</div>
@endif

            <button type="button" @click="clearModal = true; confirmText = ''"
                    class="w-full sm:w-auto inline-flex items-center justify-center gap-2 px-4 py-2.5 rounded-lg bg-terracotta-light border border-terracotta/30 hover:bg-terracotta hover:text-white text-terracotta text-xs font-semibold transition">
                <i data-lucide="trash-2" class="w-4 h-4"></i>
                Kosongkan Semua Data ke 0
            </button>
        </div>
        <p class="text-[11px] text-neutral-400 mt-3">
            Catatan: Kedua aksi di atas <strong>tidak menghapus</strong> akun Admin/Manajer, pengaturan tema/logo, maupun daftar menu Makanan & Minuman.
        </p>
    </div>

    {{-- Modal Konfirmasi Ganda Anti Salah Klik --}}
    <div x-show="clearModal" x-cloak class="fixed inset-0 z-50 flex items-center justify-center p-4 bg-ink/50">
        <div @click.away="clearModal = false" class="bg-white border border-stoneborder rounded-2xl w-full max-w-md p-6">
            <div class="flex items-center justify-between mb-3">
                <div class="flex items-center gap-2.5 text-terracotta">
                    <i data-lucide="alert-triangle" class="w-5 h-5"></i>
                    <h3 class="font-display font-bold text-base">Kosongkan Data Operasional ke 0?</h3>
                </div>
                <button type="button" @click="clearModal = false" class="text-neutral-400 hover:text-ink">
                    <i data-lucide="x" class="w-5 h-5"></i>
                </button>
            </div>

            <p class="text-xs text-neutral-600 leading-relaxed mb-4">
                Tindakan ini akan menghapus <strong>seluruh Data Anggota, Riwayat Pembayaran, dan Absensi Harian</strong> sehingga sistem kembali bersih dari 0. Akun login, pengaturan tema/logo, dan daftar menu konsumsi tetap tersimpan aman.
            </p>

            <form method="POST" action="{{ route('settings.clear-data') }}" class="space-y-4">
                @csrf
                <div>
                    <label class="block text-xs font-medium text-neutral-700 mb-1.5">
                        Ketik <span class="font-mono font-bold text-terracotta">HAPUS</span> untuk melanjutkan:
                    </label>
                    <input type="text" name="confirm_text" x-model="confirmText" required autocomplete="off"
                           placeholder="Ketik HAPUS di sini"
                           class="w-full px-3.5 py-2 rounded-lg border border-stoneborder text-sm font-mono uppercase focus:outline-none focus:border-terracotta">
                </div>

                <div class="flex justify-end gap-2 pt-1">
                    <button type="button" @click="clearModal = false"
                            class="px-4 py-2 rounded-lg border border-stoneborder text-xs font-medium text-neutral-600">
                        Batal
                    </button>
                    <button type="submit"
                            :disabled="confirmText.trim().toUpperCase() !== 'HAPUS'"
                            :class="confirmText.trim().toUpperCase() === 'HAPUS' ? 'bg-terracotta hover:opacity-90 text-white cursor-pointer' : 'bg-neutral-200 text-neutral-400 cursor-not-allowed'"
                            class="px-4 py-2 rounded-lg text-xs font-semibold transition">
                        Ya, Kosongkan ke 0
                    </button>
                </div>
            </form>
        </div>
    </div>

</div>
@endsection
