@extends('layouts.app')

@section('title', 'Data Anggota')
@section('heading', 'Data Anggota')

@section('content')
<div x-data="{
    addOpen: {{ $errors->any() && old('_method') !== 'PUT' ? 'true' : 'false' }},
    editOpen: false,
    editAction: '',
    editForm: { nama: '', jenis_kelamin: 'L', no_hp: '', tanggal_berakhir: '' },
    openEdit(member, url) {
        this.editForm = member;
        this.editAction = url;
        this.editOpen = true;
    }
}">
    {{-- Ringkasan Statistik Anggota --}}
    <div class="grid grid-cols-2 lg:grid-cols-4 gap-4 mb-6">
        <div class="bg-white border border-stoneborder rounded-xl p-4">
            <p class="text-xs text-neutral-500">Total Anggota</p>
            <p class="font-mono font-semibold text-2xl text-ink mt-1 tabular-nums">{{ $stats['total'] }}</p>
            <p class="text-[11px] text-neutral-400 mt-1">L: {{ $stats['laki'] }} · P: {{ $stats['perempuan'] }}</p>
        </div>
        <div class="bg-white border border-stoneborder rounded-xl p-4">
            <p class="text-xs text-neutral-500">Member Aktif</p>
            <p class="font-mono font-semibold text-2xl text-pine mt-1 tabular-nums">{{ $stats['aktif'] }}</p>
            <p class="text-[11px] text-neutral-400 mt-1">Masa berlaku aktif</p>
        </div>
        <div class="bg-white border border-stoneborder rounded-xl p-4">
            <p class="text-xs text-neutral-500">Kedaluwarsa</p>
            <p class="font-mono font-semibold text-2xl text-terracotta mt-1 tabular-nums">{{ $stats['kedaluwarsa'] }}</p>
            <p class="text-[11px] text-neutral-400 mt-1">Perlu perpanjangan</p>
        </div>
        <div class="bg-white border border-stoneborder rounded-xl p-4 flex flex-col justify-between">
            <p class="text-xs text-neutral-500">Aksi Cepat</p>
            @if (auth()->user()->role === 'admin')
                <button @click="addOpen = true"
                        class="mt-2 w-full inline-flex items-center justify-center gap-2 px-3.5 py-2 rounded-lg bg-pine hover:bg-pine-dark text-white text-sm font-medium transition">
                    <i data-lucide="user-plus" class="w-4 h-4"></i>
                    Tambah Anggota
                </button>
            @else
                <p class="text-xs text-mutedgold mt-2 font-medium">Mode Pantau (Read-Only)</p>
            @endif
        </div>
    </div>

    {{-- Filter & Pencarian --}}
    <form method="GET" action="{{ route('members.index') }}"
          class="bg-white border border-stoneborder rounded-xl p-4 mb-6 flex flex-col md:flex-row gap-3">
        <div class="flex-1">
            <input type="text" name="search" value="{{ request('search') }}"
                   placeholder="Cari nama, kode member (JBG-...), atau no. HP..."
                   class="w-full px-3.5 py-2 rounded-lg border border-stoneborder bg-alabaster/40 text-sm focus:outline-none focus:border-pine focus:bg-white">
        </div>
        <select name="jenis_kelamin"
                class="px-3 py-2 rounded-lg border border-stoneborder bg-white text-sm focus:outline-none focus:border-pine">
            <option value="">Semua Gender</option>
            <option value="L" @selected(request('jenis_kelamin') === 'L')>Laki-laki</option>
            <option value="P" @selected(request('jenis_kelamin') === 'P')>Perempuan</option>
        </select>
        <select name="status"
                class="px-3 py-2 rounded-lg border border-stoneborder bg-white text-sm focus:outline-none focus:border-pine">
            <option value="">Semua Status</option>
            <option value="aktif" @selected(request('status') === 'aktif')>Aktif</option>
            <option value="segera_habis" @selected(request('status') === 'segera_habis')>Segera Habis (≤3 hari)</option>
            <option value="kedaluwarsa" @selected(request('status') === 'kedaluwarsa')>Kedaluwarsa</option>
        </select>
        <div class="flex gap-2">
            <button type="submit" class="px-4 py-2 rounded-lg bg-ink text-white text-sm font-medium hover:bg-neutral-800 transition">
                Filter
            </button>
            @if (request()->hasAny(['search', 'jenis_kelamin', 'status']))
                <a href="{{ route('members.index') }}" class="px-3 py-2 rounded-lg border border-stoneborder text-sm text-neutral-600 hover:bg-alabaster">
                    Reset
                </a>
            @endif
        </div>
    </form>

    {{-- Tabel Data Anggota --}}
    <div class="bg-white border border-stoneborder rounded-xl overflow-hidden">
        <div class="overflow-x-auto">
            <table class="w-full text-sm text-left">
                <thead class="bg-alabaster border-b border-stoneborder text-xs uppercase text-neutral-500">
                    <tr>
                        <th class="px-4 py-3 font-semibold">Kode</th>
                        <th class="px-4 py-3 font-semibold">Nama Anggota</th>
                        <th class="px-4 py-3 font-semibold">Gender</th>
                        <th class="px-4 py-3 font-semibold">No. HP</th>
                        <th class="px-4 py-3 font-semibold">Berlaku s/d</th>
                        <th class="px-4 py-3 font-semibold">Status</th>
                        @if (auth()->user()->role === 'admin')
                            <th class="px-4 py-3 font-semibold text-right">Aksi</th>
                        @endif
                    </tr>
                </thead>
                <tbody class="divide-y divide-stoneborder">
                    @forelse ($members as $member)
                        <tr class="hover:bg-alabaster/40 transition">
                            <td class="px-4 py-3 font-mono text-xs font-semibold text-pine">{{ $member->kode_member }}</td>
                            <td class="px-4 py-3 font-medium text-ink">{{ $member->nama }}</td>
                            <td class="px-4 py-3">
                                <span class="text-xs px-2 py-0.5 rounded-full {{ $member->jenis_kelamin === 'L' ? 'bg-slate-100 text-slate-700' : 'bg-rose-50 text-rose-700' }}">
                                    {{ $member->jenis_kelamin === 'L' ? 'Laki-laki' : 'Perempuan' }}
                                </span>
                            </td>
                            <td class="px-4 py-3 font-mono text-xs text-neutral-600">{{ $member->no_hp }}</td>
                            <td class="px-4 py-3 font-mono text-xs tabular-nums">{{ $member->tanggal_berakhir->format('d/m/Y') }}</td>
                            <td class="px-4 py-3">
                                @if ($member->status === 'aktif')
                                    <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-pine-light text-pine">
                                        Aktif ({{ $member->sisa_hari }} hr)
                                    </span>
                                @elseif ($member->status === 'segera_habis')
                                    <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-mutedgold-light text-mutedgold">
                                        Segera Habis ({{ $member->sisa_hari }} hr)
                                    </span>
                                @else
                                    <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-terracotta-light text-terracotta">
                                        Kedaluwarsa
                                    </span>
                                @endif
                            </td>
                            @if (auth()->user()->role === 'admin')
                                <td class="px-4 py-3 text-right whitespace-nowrap">
                                    <div class="inline-flex items-center gap-1.5">
                                        <a href="{{ route('payments.index', ['member_id' => $member->id]) }}"
                                           title="Perpanjang Iuran"
                                           class="px-2.5 py-1 rounded-md text-xs font-medium bg-pine-light text-pine hover:bg-pine hover:text-white transition">
                                            Perpanjang
                                        </a>
                                        <button type="button"
                                                @click="openEdit({{ \Illuminate\Support\Js::from([
                                                    'nama' => $member->nama,
                                                    'jenis_kelamin' => $member->jenis_kelamin,
                                                    'no_hp' => $member->no_hp,
                                                    'tanggal_berakhir' => $member->tanggal_berakhir->format('Y-m-d'),
                                                ]) }}, '{{ route('members.update', $member) }}')"
                                                class="p-1.5 rounded-md border border-stoneborder text-neutral-600 hover:border-pine hover:text-pine">
                                            <i data-lucide="pencil" class="w-3.5 h-3.5"></i>
                                        </button>
                                        <form method="POST" action="{{ route('members.destroy', $member) }}"
                                              onsubmit="return confirm('Hapus anggota {{ $member->nama }}?')">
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
                            <td colspan="{{ auth()->user()->role === 'admin' ? 7 : 6 }}" class="px-4 py-8 text-center text-neutral-400">
                                Belum ada data anggota yang sesuai.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        @if ($members->hasPages())
            <div class="px-4 py-3 border-t border-stoneborder">
                {{ $members->links() }}
            </div>
        @endif
    </div>

    {{-- Modal Tambah Anggota (Admin Only) --}}
    @if (auth()->user()->role === 'admin')
    <div x-show="addOpen" x-cloak class="fixed inset-0 z-50 flex items-center justify-center p-4 bg-ink/40">
        <div @click.away="addOpen = false" class="bg-white border border-stoneborder rounded-2xl w-full max-w-md p-6">
            <div class="flex items-center justify-between mb-4">
                <h2 class="font-display font-bold text-lg text-ink">Tambah Anggota Baru</h2>
                <button @click="addOpen = false" class="text-neutral-400 hover:text-ink"><i data-lucide="x" class="w-5 h-5"></i></button>
            </div>

            @if ($errors->any())
                <div class="mb-4 px-3 py-2 rounded-lg bg-terracotta-light text-terracotta text-xs">
                    {{ $errors->first() }}
                </div>
            @endif

            <form method="POST" action="{{ route('members.store') }}" class="space-y-4">
                @csrf
                <div>
                    <label class="block text-xs font-medium text-neutral-700 mb-1">Nama Lengkap</label>
                    <input type="text" name="nama" value="{{ old('nama') }}" required
                           class="w-full px-3 py-2 rounded-lg border border-stoneborder text-sm focus:outline-none focus:border-pine">
                </div>
                <div class="grid grid-cols-2 gap-3">
                    <div>
                        <label class="block text-xs font-medium text-neutral-700 mb-1">Jenis Kelamin</label>
                        <select name="jenis_kelamin" required class="w-full px-3 py-2 rounded-lg border border-stoneborder text-sm bg-white">
                            <option value="L" @selected(old('jenis_kelamin') === 'L')>Laki-laki</option>
                            <option value="P" @selected(old('jenis_kelamin') === 'P')>Perempuan</option>
                        </select>
                    </div>
                    <div>
                        <label class="block text-xs font-medium text-neutral-700 mb-1">Nomor HP / WA</label>
                        <input type="text" name="no_hp" value="{{ old('no_hp') }}" required placeholder="08..."
                               class="w-full px-3 py-2 rounded-lg border border-stoneborder text-sm focus:outline-none focus:border-pine">
                    </div>
                </div>
                <div class="grid grid-cols-2 gap-3">
                    <div>
                        <label class="block text-xs font-medium text-neutral-700 mb-1">Tanggal Daftar</label>
                        <input type="date" name="tanggal_daftar" value="{{ old('tanggal_daftar', now()->format('Y-m-d')) }}" required
                               class="w-full px-3 py-2 rounded-lg border border-stoneborder text-sm">
                    </div>
                    <div>
                        <label class="block text-xs font-medium text-neutral-700 mb-1">Berlaku Sampai</label>
                        <input type="date" name="tanggal_berakhir" value="{{ old('tanggal_berakhir', now()->addDays(30)->format('Y-m-d')) }}" required
                               class="w-full px-3 py-2 rounded-lg border border-stoneborder text-sm">
                    </div>
                </div>
                <div class="flex justify-end gap-2 pt-2">
                    <button type="button" @click="addOpen = false" class="px-4 py-2 rounded-lg border border-stoneborder text-sm text-neutral-600">Batal</button>
                    <button type="submit" class="px-4 py-2 rounded-lg bg-pine hover:bg-pine-dark text-white text-sm font-medium">Simpan Anggota</button>
                </div>
            </form>
        </div>
    </div>

    {{-- Modal Edit Anggota (Admin Only) --}}
    <div x-show="editOpen" x-cloak class="fixed inset-0 z-50 flex items-center justify-center p-4 bg-ink/40">
        <div @click.away="editOpen = false" class="bg-white border border-stoneborder rounded-2xl w-full max-w-md p-6">
            <div class="flex items-center justify-between mb-4">
                <h2 class="font-display font-bold text-lg text-ink">Edit Data Anggota</h2>
                <button @click="editOpen = false" class="text-neutral-400 hover:text-ink"><i data-lucide="x" class="w-5 h-5"></i></button>
            </div>
            <form method="POST" :action="editAction" class="space-y-4">
                @csrf
                @method('PUT')
                <div>
                    <label class="block text-xs font-medium text-neutral-700 mb-1">Nama Lengkap</label>
                    <input type="text" name="nama" x-model="editForm.nama" required
                           class="w-full px-3 py-2 rounded-lg border border-stoneborder text-sm focus:outline-none focus:border-pine">
                </div>
                <div class="grid grid-cols-2 gap-3">
                    <div>
                        <label class="block text-xs font-medium text-neutral-700 mb-1">Jenis Kelamin</label>
                        <select name="jenis_kelamin" x-model="editForm.jenis_kelamin" required class="w-full px-3 py-2 rounded-lg border border-stoneborder text-sm bg-white">
                            <option value="L">Laki-laki</option>
                            <option value="P">Perempuan</option>
                        </select>
                    </div>
                    <div>
                        <label class="block text-xs font-medium text-neutral-700 mb-1">Nomor HP / WA</label>
                        <input type="text" name="no_hp" x-model="editForm.no_hp" required
                               class="w-full px-3 py-2 rounded-lg border border-stoneborder text-sm focus:outline-none focus:border-pine">
                    </div>
                </div>
                <div>
                    <label class="block text-xs font-medium text-neutral-700 mb-1">Berlaku Sampai</label>
                    <input type="date" name="tanggal_berakhir" x-model="editForm.tanggal_berakhir" required
                           class="w-full px-3 py-2 rounded-lg border border-stoneborder text-sm">
                </div>
                <div class="flex justify-end gap-2 pt-2">
                    <button type="button" @click="editOpen = false" class="px-4 py-2 rounded-lg border border-stoneborder text-sm text-neutral-600">Batal</button>
                    <button type="submit" class="px-4 py-2 rounded-lg bg-pine hover:bg-pine-dark text-white text-sm font-medium">Simpan Perubahan</button>
                </div>
            </form>
        </div>
    </div>
    @endif
</div>
@endsection