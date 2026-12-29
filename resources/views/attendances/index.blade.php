@extends('layouts.app')

@section('title', 'Absensi Harian')
@section('heading', 'Absensi & Kunjungan Harian')

@section('content')
<div x-data="{
    tipe: '{{ old('tipe_kunjungan', 'member') }}',
    selectedMemberId: '{{ old('member_id', '') }}',
    members: {{ \Illuminate\Support\Js::from($membersJson) }},
    get selectedMember() {
        return this.members.find(m => String(m.id) === String(this.selectedMemberId)) || null;
    }
}">
    {{-- 4 Kartu Statistik Kunjungan Harian --}}
    <div class="grid grid-cols-2 lg:grid-cols-4 gap-4 mb-6">
        <div class="bg-pine text-white rounded-xl p-4">
            <p class="text-xs text-white/75">
                Total Kunjungan ({{ \Carbon\Carbon::parse($tanggal)->translatedFormat('d M Y') }})
            </p>
            <p class="font-mono font-semibold text-2xl mt-1 tabular-nums">{{ $stats['total'] }}</p>
            <p class="text-[11px] text-white/60 mt-1">Orang hadir pada tanggal ini</p>
        </div>
        <div class="bg-white border border-stoneborder rounded-xl p-4">
            <p class="text-xs text-neutral-500">Member vs Visit</p>
            <p class="font-mono font-semibold text-2xl text-ink mt-1 tabular-nums">
                {{ $stats['member'] }} <span class="text-sm font-normal text-neutral-400">/</span> {{ $stats['visit'] }}
            </p>
            <p class="text-[11px] text-neutral-400 mt-1">Member: {{ $stats['member'] }} · Visit: {{ $stats['visit'] }}</p>
        </div>
        <div class="bg-white border border-stoneborder rounded-xl p-4">
            <p class="text-xs text-neutral-500">Pengunjung Laki-laki</p>
            <p class="font-mono font-semibold text-2xl text-slate-700 mt-1 tabular-nums">{{ $stats['laki'] }}</p>
            <p class="text-[11px] text-neutral-400 mt-1">Sesi / pengunjung pria</p>
        </div>
        <div class="bg-white border border-stoneborder rounded-xl p-4">
            <p class="text-xs text-neutral-500">Pengunjung Perempuan</p>
            <p class="font-mono font-semibold text-2xl text-rose-700 mt-1 tabular-nums">{{ $stats['perempuan'] }}</p>
            <p class="text-[11px] text-neutral-400 mt-1">Sesi / pengunjung wanita</p>
        </div>
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
        {{-- Kolom Kiri: Form Input Absensi Cepat (Khusus Admin) --}}
        @if (auth()->user()->role === 'admin')
        <div class="lg:col-span-1">
            <div class="bg-white border border-stoneborder rounded-xl p-5 sticky top-6">
                <h2 class="font-display font-bold text-base text-ink mb-1">Catat Kehadiran</h2>
                <p class="text-xs text-neutral-500 mb-4">Cek status keanggotaan otomatis saat absen.</p>

                @if ($errors->any())
                    <div class="mb-4 px-3 py-2 rounded-lg bg-terracotta-light text-terracotta text-xs">
                        {{ $errors->first() }}
                    </div>
                @endif

                <form method="POST" action="{{ route('attendances.store') }}" class="space-y-4">
                    @csrf
                    <div>
                        <label class="block text-xs font-medium text-neutral-700 mb-1.5">Tipe Kunjungan</label>
                        <div class="grid grid-cols-2 gap-2">
                            <button type="button" @click="tipe = 'member'"
                                    :class="tipe === 'member' ? 'bg-pine text-white border-pine' : 'bg-white text-neutral-600 border-stoneborder hover:bg-alabaster'"
                                    class="py-2 px-3 rounded-lg border text-xs font-medium transition">
                                Anggota (Member)
                            </button>
                            <button type="button" @click="tipe = 'visit'"
                                    :class="tipe === 'visit' ? 'bg-pine text-white border-pine' : 'bg-white text-neutral-600 border-stoneborder hover:bg-alabaster'"
                                    class="py-2 px-3 rounded-lg border text-xs font-medium transition">
                                Tamu Visit
                            </button>
                        </div>
                        <input type="hidden" name="tipe_kunjungan" :value="tipe">
                    </div>

                    {{-- Jika Member --}}
                    <div x-show="tipe === 'member'" class="space-y-3">
                        <div>
                            <label class="block text-xs font-medium text-neutral-700 mb-1">Pilih Anggota</label>
                            <select name="member_id" x-model="selectedMemberId" :required="tipe === 'member'"
                                    class="w-full px-3 py-2 rounded-lg border border-stoneborder text-sm bg-white focus:outline-none focus:border-pine">
                                <option value="">-- Cari / Pilih Member --</option>
                                @foreach ($members as $m)
                                    <option value="{{ $m->id }}">{{ $m->kode_member }} — {{ $m->nama }}</option>
                                @endforeach
                            </select>
                        </div>

                        {{-- Kartu Cek Status Instan --}}
                        <template x-if="selectedMember">
                            <div class="rounded-xl p-3.5 border text-xs"
                                 :class="{
                                     'bg-pine-light border-pine/25 text-pine': selectedMember.status === 'aktif',
                                     'bg-mutedgold-light border-mutedgold/30 text-mutedgold': selectedMember.status === 'segera_habis',
                                     'bg-terracotta-light border-terracotta/30 text-terracotta': selectedMember.status === 'kedaluwarsa'
                                 }">
                                <div class="flex items-center justify-between gap-2 mb-1">
                                    <span class="font-semibold" x-text="selectedMember.nama"></span>
                                    <span class="font-mono text-[11px]" x-text="selectedMember.kode_member"></span>
                                </div>
                                <p class="text-[11px] opacity-90">
                                    Masa berlaku s/d: <strong class="font-mono" x-text="selectedMember.tanggal_berakhir"></strong>
                                </p>
                                <div class="mt-2 pt-2 border-t border-current/15 flex items-center justify-between gap-2">
                                    <span class="font-semibold uppercase tracking-wide text-[11px]"
                                          x-text="selectedMember.status === 'aktif'
                                              ? 'AKTIF (' + selectedMember.sisa_hari + ' hari lagi)'
                                              : (selectedMember.status === 'segera_habis'
                                                  ? 'SEGERA HABIS (' + selectedMember.sisa_hari + ' hari lagi)'
                                                  : 'KEDALUWARSA (' + Math.abs(selectedMember.sisa_hari) + ' hari lalu)')">
                                    </span>
                                    <template x-if="selectedMember.status !== 'aktif'">
                                        <a :href="selectedMember.renew_url"
                                           class="px-2.5 py-1 rounded-md bg-white text-ink font-semibold text-[11px] shadow-sm hover:bg-alabaster transition">
                                            Perpanjang →
                                        </a>
                                    </template>
                                </div>
                            </div>
                        </template>
                    </div>

                    {{-- Jika Visit --}}
                    <div x-show="tipe === 'visit'" x-cloak class="space-y-3">
                        <div>
                            <label class="block text-xs font-medium text-neutral-700 mb-1">Nama Pengunjung</label>
                            <input type="text" name="nama_pengunjung" value="{{ old('nama_pengunjung') }}"
                                   :required="tipe === 'visit'" placeholder="Nama tamu harian"
                                   class="w-full px-3 py-2 rounded-lg border border-stoneborder text-sm focus:outline-none focus:border-pine">
                        </div>
                        <div>
                            <label class="block text-xs font-medium text-neutral-700 mb-1">Jenis Kelamin</label>
                            <select name="jenis_kelamin" :required="tipe === 'visit'"
                                    class="w-full px-3 py-2 rounded-lg border border-stoneborder text-sm bg-white">
                                <option value="L" @selected(old('jenis_kelamin') === 'L')>Laki-laki</option>
                                <option value="P" @selected(old('jenis_kelamin') === 'P')>Perempuan</option>
                            </select>
                        </div>
                    </div>

                    <div class="grid grid-cols-2 gap-3">
                        <div>
                            <label class="block text-xs font-medium text-neutral-700 mb-1">Tanggal</label>
                            <input type="date" name="tanggal" value="{{ old('tanggal', $tanggal) }}" required
                                   class="w-full px-3 py-2 rounded-lg border border-stoneborder text-sm">
                        </div>
                        <div>
                            <label class="block text-xs font-medium text-neutral-700 mb-1">Jam Masuk</label>
                            <input type="time" name="jam_masuk" value="{{ old('jam_masuk', now()->format('H:i')) }}" required
                                   class="w-full px-3 py-2 rounded-lg border border-stoneborder text-sm font-mono">
                        </div>
                    </div>

                    <button type="submit"
                            class="w-full py-2.5 px-4 rounded-lg bg-pine hover:bg-pine-dark text-white text-sm font-medium transition flex items-center justify-center gap-2">
                        <i data-lucide="check-circle" class="w-4 h-4"></i>
                        Simpan Absensi
                    </button>
                </form>
            </div>
        </div>
        @endif

        {{-- Kolom Kanan: Filter & Daftar Kehadiran --}}
        <div class="{{ auth()->user()->role === 'admin' ? 'lg:col-span-2' : 'lg:col-span-3' }} space-y-4">
            {{-- Filter Tanggal & Tipe --}}
            <form method="GET" action="{{ route('attendances.index') }}"
                  class="bg-white border border-stoneborder rounded-xl p-4 flex flex-wrap items-center gap-2.5">
                <input type="date" name="tanggal" value="{{ $tanggal }}"
                       class="px-3 py-2 rounded-lg border border-stoneborder text-sm bg-alabaster/40">
                <select name="tipe_kunjungan" class="px-3 py-2 rounded-lg border border-stoneborder text-sm bg-white">
                    <option value="">Semua Tipe</option>
                    <option value="member" @selected($tipe === 'member')>Member</option>
                    <option value="visit" @selected($tipe === 'visit')>Visit</option>
                </select>
                <select name="jenis_kelamin" class="px-3 py-2 rounded-lg border border-stoneborder text-sm bg-white">
                    <option value="">Semua Gender</option>
                    <option value="L" @selected($gender === 'L')>Laki-laki</option>
                    <option value="P" @selected($gender === 'P')>Perempuan</option>
                </select>
                <button type="submit" class="px-4 py-2 rounded-lg bg-ink text-white text-sm font-medium hover:bg-neutral-800 transition">
                    Tampilkan
                </button>
                <a href="{{ route('attendances.index') }}"
                   class="px-3 py-2 rounded-lg border border-stoneborder text-sm text-neutral-600 hover:bg-alabaster">
                    Hari Ini
                </a>
            </form>

            {{-- Tabel Absensi --}}
            <div class="bg-white border border-stoneborder rounded-xl overflow-hidden">
                <div class="overflow-x-auto">
                    <table class="w-full text-sm text-left">
                        <thead class="bg-alabaster border-b border-stoneborder text-xs uppercase text-neutral-500">
                            <tr>
                                <th class="px-4 py-3 font-semibold">Jam</th>
                                <th class="px-4 py-3 font-semibold">Nama Pengunjung</th>
                                <th class="px-4 py-3 font-semibold">Gender</th>
                                <th class="px-4 py-3 font-semibold">Tipe</th>
                                <th class="px-4 py-3 font-semibold">Status Saat Absen</th>
                                @if (auth()->user()->role === 'admin')
                                    <th class="px-4 py-3 font-semibold text-right">Aksi</th>
                                @endif
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-stoneborder">
                            @forelse ($attendances as $item)
                                <tr class="hover:bg-alabaster/40 transition">
                                    <td class="px-4 py-3 font-mono text-xs font-semibold text-ink tabular-nums">
                                        {{ substr($item->jam_masuk, 0, 5) }}
                                    </td>
                                    <td class="px-4 py-3">
                                        <p class="font-medium text-ink">{{ $item->nama_pengunjung }}</p>
                                        @if ($item->member)
                                            <p class="text-[11px] font-mono text-neutral-400">{{ $item->member->kode_member }}</p>
                                        @endif
                                    </td>
                                    <td class="px-4 py-3">
                                        <span class="text-xs px-2 py-0.5 rounded-full {{ $item->jenis_kelamin === 'L' ? 'bg-slate-100 text-slate-700' : 'bg-rose-50 text-rose-700' }}">
                                            {{ $item->jenis_kelamin === 'L' ? 'Laki-laki' : 'Perempuan' }}
                                        </span>
                                    </td>
                                    <td class="px-4 py-3 text-xs font-medium text-neutral-600">
                                        {{ $item->tipe_kunjungan === 'member' ? 'Member' : 'Visit' }}
                                    </td>
                                    <td class="px-4 py-3">
                                        @if ($item->status_member_saat_absen === 'aktif')
                                            <span class="px-2.5 py-0.5 rounded-full text-xs font-medium bg-pine-light text-pine">Aktif</span>
                                        @elseif ($item->status_member_saat_absen === 'segera_habis')
                                            <span class="px-2.5 py-0.5 rounded-full text-xs font-medium bg-mutedgold-light text-mutedgold">Segera Habis</span>
                                        @elseif ($item->status_member_saat_absen === 'kedaluwarsa')
                                            <span class="px-2.5 py-0.5 rounded-full text-xs font-medium bg-terracotta-light text-terracotta">Kedaluwarsa</span>
                                        @else
                                            <span class="px-2.5 py-0.5 rounded-full text-xs font-medium bg-neutral-100 text-neutral-600">Visit Harian</span>
                                        @endif
                                    </td>
                                    @if (auth()->user()->role === 'admin')
                                        <td class="px-4 py-3 text-right whitespace-nowrap">
                                            <div class="inline-flex items-center gap-1.5">
                                                @if ($item->member && $item->status_member_saat_absen === 'kedaluwarsa')
                                                    <a href="{{ route('payments.index', ['member_id' => $item->member->id]) }}"
                                                       class="px-2.5 py-1 rounded-md text-xs font-medium bg-terracotta-light text-terracotta hover:bg-terracotta hover:text-white transition">
                                                        Perpanjang
                                                    </a>
                                                @endif
                                                <form method="POST" action="{{ route('attendances.destroy', $item) }}"
                                                      onsubmit="return confirm('Hapus catatan absensi ini?')">
                                                    @csrf
                                                    @method('DELETE')
                                                    <button type="submit"
                                                            class="p-1.5 rounded-md border border-stoneborder text-neutral-600 hover:border-terracotta hover:text-terracotta">
                                                        <i data-lucide="trash-2" class="w-3.5 h-3.5"></i>
                                                    </button>
                                                </form>
                                            </div>
                                        </td>
                                    @endif
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="{{ auth()->user()->role === 'admin' ? 6 : 5 }}" class="px-4 py-8 text-center text-neutral-400">
                                        Belum ada data kunjungan pada tanggal ini.
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
                @if ($attendances->hasPages())
                    <div class="px-4 py-3 border-t border-stoneborder">
                        {{ $attendances->links() }}
                    </div>
                @endif
            </div>
        </div>
    </div>
</div>
@endsection
