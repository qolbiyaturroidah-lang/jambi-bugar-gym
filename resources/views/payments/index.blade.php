@extends('layouts.app')

@section('title', 'Pembayaran')
@section('heading', 'Transaksi & Rekap Pembayaran')

@section('content')
@php
    $productMap = $activeProducts->mapWithKeys(fn($p) => [
        $p->id => ['nama' => $p->nama, 'harga' => $p->harga, 'jenis' => $p->jenis]
    ]);
@endphp

<div x-data="{
    addOpen: {{ ($errors->any() || !empty($preselectedMemberId)) && !request()->boolean('tab_menu') ? 'true' : 'false' }},
    menuOpen: {{ request()->boolean('tab_menu') ? 'true' : 'false' }},
    editingId: null,
    editNama: '',
    editJenis: 'minuman',
    editHarga: '',
    kategori: '{{ old('kategori', 'member') }}',
    productId: '{{ old('product_id', '') }}',
    qty: {{ (int) old('qty', 1) }},
    nominal: '{{ old('nominal', '') }}',
    products: @js($productMap),
    recalcProduct() {
        if (this.kategori === 'air_mineral' && this.productId && this.products[this.productId]) {
            const q = Math.max(1, parseInt(this.qty) || 1);
            this.qty = q;
            this.nominal = this.products[this.productId].harga * q;
        }
    },
    startEdit(id, nama, jenis, harga) {
        this.editingId = id;
        this.editNama = nama;
        this.editJenis = jenis;
        this.editHarga = harga;
    }
}">
    {{-- 4 Kartu Rekap Pemasukan Terpisah --}}
    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4 mb-6">
        <div class="relative overflow-hidden text-white rounded-xl p-4"
             style="background: linear-gradient(135deg, {{ $appSettings['color_primary'] }} 0%, {{ $appSettings['color_secondary'] }} 140%);">
            <div class="pointer-events-none absolute -right-5 -top-5 w-20 h-20 rounded-full" style="background: {{ $appSettings['color_accent'] }}33;"></div>
            <p class="relative text-xs text-white/75">
                Total Pemasukan {{ $bulan ? '(' . \Carbon\Carbon::createFromFormat('Y-m', $bulan)->translatedFormat('F Y') . ')' : '(Semua)' }}
            </p>
            <p class="relative font-mono font-semibold text-xl mt-1.5 tabular-nums">
                Rp {{ number_format($rekap['total_semua'], 0, ',', '.') }}
            </p>
            <p class="relative text-[11px] text-white/60 mt-1">Gabungan seluruh pos</p>
        </div>
        <div class="bg-white border border-stoneborder rounded-xl p-4">
            <p class="text-xs text-neutral-500">Iuran Member</p>
            <p class="font-mono font-semibold text-xl text-pine mt-1.5 tabular-nums">
                Rp {{ number_format($rekap['total_member'], 0, ',', '.') }}
            </p>
            <p class="text-[11px] text-neutral-400 mt-1">Daftar & perpanjangan</p>
        </div>
        <div class="bg-white border border-stoneborder rounded-xl p-4">
            <p class="text-xs text-neutral-500">Visit / Harian</p>
            <p class="font-mono font-semibold text-xl text-terracotta mt-1.5 tabular-nums">
                Rp {{ number_format($rekap['total_visit'], 0, ',', '.') }}
            </p>
            <p class="text-[11px] text-neutral-400 mt-1">Kunjungan non-member</p>
        </div>
        <div class="bg-white border border-stoneborder rounded-xl p-4">
            <p class="text-xs text-neutral-500">Makanan & Minuman</p>
            <p class="font-mono font-semibold text-xl text-mutedgold mt-1.5 tabular-nums">
                Rp {{ number_format($rekap['total_air'], 0, ',', '.') }}
            </p>
            <p class="text-[11px] text-neutral-400 mt-1">Penjualan kantin & minuman</p>
        </div>
    </div>

    {{-- Toolbar Filter & Tombol Aksi --}}
    <div class="bg-white border border-stoneborder rounded-xl p-4 mb-6 flex flex-col md:flex-row md:items-center justify-between gap-3">
        <form method="GET" action="{{ route('payments.index') }}" class="flex flex-wrap items-center gap-2.5">
            <input type="month" name="bulan" value="{{ $bulan }}"
                   class="px-3 py-2 rounded-lg border border-stoneborder text-sm bg-alabaster/40">
            <select name="kategori" class="px-3 py-2 rounded-lg border border-stoneborder text-sm bg-white">
                <option value="">Semua Kategori</option>
                <option value="member" @selected($kategori === 'member')>Iuran Member</option>
                <option value="visit" @selected($kategori === 'visit')>Visit / Harian</option>
                <option value="air_mineral" @selected($kategori === 'air_mineral')>Makanan & Minuman</option>
            </select>
            <button type="submit" class="px-4 py-2 rounded-lg bg-ink text-white text-sm font-medium hover:bg-neutral-800 transition">
                Tampilkan
            </button>
            <a href="{{ route('payments.index', ['bulan' => '']) }}"
               class="px-3 py-2 rounded-lg border border-stoneborder text-sm text-neutral-600 hover:bg-alabaster">
                Semua Waktu
            </a>
        </form>

        @if (auth()->user()->role === 'admin')
            <div class="flex flex-wrap items-center gap-2">
                <button @click="menuOpen = true"
                        class="inline-flex items-center justify-center gap-2 px-3.5 py-2 rounded-lg bg-white border border-stoneborder hover:border-pine text-ink text-sm font-medium transition">
                    <i data-lucide="cup-soda" class="w-4 h-4 text-mutedgold"></i>
                    Kelola Menu
                    <span class="px-1.5 py-0.5 rounded-md bg-alabaster text-[11px] font-mono text-neutral-500">{{ $products->count() }}</span>
                </button>
                <button @click="addOpen = true"
                        class="inline-flex items-center justify-center gap-2 px-4 py-2 rounded-lg bg-pine hover:bg-pine-dark text-white text-sm font-medium transition">
                    <i data-lucide="plus-circle" class="w-4 h-4"></i>
                    Catat Pembayaran
                </button>
            </div>
        @endif
    </div>

    {{-- Tabel Riwayat Pembayaran --}}
    <div class="bg-white border border-stoneborder rounded-xl overflow-hidden">
        <div class="overflow-x-auto">
            <table class="w-full text-sm text-left">
                <thead class="bg-alabaster border-b border-stoneborder text-xs uppercase text-neutral-500">
                    <tr>
                        <th class="px-4 py-3 font-semibold">Tanggal</th>
                        <th class="px-4 py-3 font-semibold">Pembayar</th>
                        <th class="px-4 py-3 font-semibold">Kategori</th>
                        <th class="px-4 py-3 font-semibold">Keterangan</th>
                        <th class="px-4 py-3 font-semibold text-right">Nominal</th>
                        <th class="px-4 py-3 font-semibold">Dicatat Oleh</th>
                        @if (auth()->user()->role === 'admin')
                            <th class="px-4 py-3 font-semibold text-right">Aksi</th>
                        @endif
                    </tr>
                </thead>
                <tbody class="divide-y divide-stoneborder">
                    @forelse ($payments as $payment)
                        <tr class="hover:bg-alabaster/40 transition">
                            <td class="px-4 py-3 font-mono text-xs tabular-nums">{{ $payment->tanggal_bayar->format('d/m/Y') }}</td>
                            <td class="px-4 py-3">
                                <p class="font-medium text-ink">{{ $payment->nama_pembayar }}</p>
                                @if ($payment->member)
                                    <p class="text-[11px] font-mono text-neutral-400">{{ $payment->member->kode_member }}</p>
                                @endif
                            </td>
                            <td class="px-4 py-3">
                                @if ($payment->kategori === 'member')
                                    <span class="px-2.5 py-0.5 rounded-full text-xs font-medium bg-pine-light text-pine">Iuran Member</span>
                                @elseif ($payment->kategori === 'visit')
                                    <span class="px-2.5 py-0.5 rounded-full text-xs font-medium bg-terracotta-light text-terracotta">Visit</span>
                                @else
                                    <span class="px-2.5 py-0.5 rounded-full text-xs font-medium bg-mutedgold-light text-mutedgold">Makanan & Minuman</span>
                                @endif
                            </td>
                            <td class="px-4 py-3 text-neutral-600 text-xs">{{ $payment->keterangan ?: '-' }}</td>
                            <td class="px-4 py-3 text-right font-mono font-semibold text-ink tabular-nums">
                                Rp {{ number_format($payment->nominal, 0, ',', '.') }}
                            </td>
                            <td class="px-4 py-3 text-xs text-neutral-500">{{ $payment->user->name ?? '-' }}</td>
                            @if (auth()->user()->role === 'admin')
                                <td class="px-4 py-3 text-right">
                                    <form method="POST" action="{{ route('payments.destroy', $payment) }}"
                                          onsubmit="return confirm('Hapus transaksi ini?')">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit"
                                                class="p-1.5 rounded-md border border-stoneborder text-neutral-600 hover:border-terracotta hover:text-terracotta">
                                            <i data-lucide="trash-2" class="w-3.5 h-3.5"></i>
                                        </button>
                                    </form>
                                </td>
                            @endif
                        </tr>
                    @empty
                        <tr>
                            <td colspan="{{ auth()->user()->role === 'admin' ? 7 : 6 }}" class="px-4 py-8 text-center text-neutral-400">
                                Belum ada transaksi pembayaran pada periode ini.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        @if ($payments->hasPages())
            <div class="px-4 py-3 border-t border-stoneborder">
                {{ $payments->links() }}
            </div>
        @endif
    </div>

    {{-- Modal Catat Pembayaran (Admin Only) --}}
    @if (auth()->user()->role === 'admin')
    <div x-show="addOpen" x-cloak class="fixed inset-0 z-50 flex items-center justify-center p-4 bg-ink/40">
        <div @click.away="addOpen = false" class="bg-white border border-stoneborder rounded-2xl w-full max-w-md p-6 max-h-[90vh] overflow-y-auto">
            <div class="flex items-center justify-between mb-4">
                <h2 class="font-display font-bold text-lg text-ink">Catat Transaksi Pembayaran</h2>
                <button @click="addOpen = false" class="text-neutral-400 hover:text-ink"><i data-lucide="x" class="w-5 h-5"></i></button>
            </div>

            @if ($errors->any())
                <div class="mb-4 px-3 py-2 rounded-lg bg-terracotta-light text-terracotta text-xs">
                    {{ $errors->first() }}
                </div>
            @endif

            <form method="POST" action="{{ route('payments.store') }}" class="space-y-4">
                @csrf
                <div>
                    <label class="block text-xs font-medium text-neutral-700 mb-1">Kategori Pemasukan</label>
                    <select name="kategori" x-model="kategori" @change="if(kategori !== 'air_mineral'){ productId = ''; } else { recalcProduct(); }" required
                            class="w-full px-3 py-2 rounded-lg border border-stoneborder text-sm bg-white focus:outline-none focus:border-pine">
                        <option value="member">Iuran Member (Perpanjang Otomatis)</option>
                        <option value="visit">Visit / Tamu Harian</option>
                        <option value="air_mineral">Makanan & Minuman</option>
                    </select>
                </div>

                {{-- Muncul jika kategori = member --}}
                <div x-show="kategori === 'member'" class="space-y-4">
                    <div>
                        <label class="block text-xs font-medium text-neutral-700 mb-1">Pilih Anggota</label>
                        <select name="member_id" :required="kategori === 'member'"
                                class="w-full px-3 py-2 rounded-lg border border-stoneborder text-sm bg-white">
                            <option value="">-- Pilih Member --</option>
                            @foreach ($members as $m)
                                <option value="{{ $m->id }}" @selected(old('member_id', $preselectedMemberId) == $m->id)>
                                    {{ $m->kode_member }} — {{ $m->nama }} (s/d {{ $m->tanggal_berakhir->format('d/m/Y') }})
                                </option>
                            @endforeach
                        </select>
                    </div>
                    <div>
                        <label class="block text-xs font-medium text-neutral-700 mb-1">Durasi Perpanjangan</label>
                        <select name="durasi_bulan" class="w-full px-3 py-2 rounded-lg border border-stoneborder text-sm bg-white">
                            <option value="1">1 Bulan (+30 hari)</option>
                            <option value="2">2 Bulan (+60 hari)</option>
                            <option value="3">3 Bulan (+90 hari)</option>
                            <option value="6">6 Bulan (+180 hari)</option>
                        </select>
                    </div>
                </div>

                {{-- Muncul jika kategori = air_mineral (Makanan & Minuman) --}}
                <div x-show="kategori === 'air_mineral'" class="space-y-3 p-3.5 rounded-xl bg-alabaster/70 border border-stoneborder">
                    <div class="flex items-center justify-between">
                        <label class="block text-xs font-semibold text-ink">Pilih Menu Makanan / Minuman</label>
                        <button type="button" @click="addOpen = false; menuOpen = true"
                                class="text-[11px] font-medium text-pine hover:underline">
                            + Tambah/Ubah Menu
                        </button>
                    </div>
                    <div class="grid grid-cols-3 gap-2.5">
                        <div class="col-span-2">
                            <select name="product_id" x-model="productId" @change="recalcProduct()"
                                    class="w-full px-3 py-2 rounded-lg border border-stoneborder text-sm bg-white focus:outline-none focus:border-pine">
                                <option value="">-- Input Manual --</option>
                                @foreach ($activeProducts as $p)
                                    <option value="{{ $p->id }}">
                                        {{ $p->nama }} (Rp {{ number_format($p->harga, 0, ',', '.') }})
                                    </option>
                                @endforeach
                            </select>
                        </div>
                        <div>
                            <input type="number" name="qty" x-model="qty" @input="recalcProduct()" min="1" max="100"
                                   placeholder="Qty"
                                   class="w-full px-3 py-2 rounded-lg border border-stoneborder text-sm font-mono bg-white focus:outline-none focus:border-pine">
                        </div>
                    </div>
                    <p class="text-[11px] text-neutral-500">
                        Total nominal terhitung otomatis saat item & jumlah dipilih, dan tetap bisa disesuaikan manual.
                    </p>
                </div>

                {{-- Muncul jika kategori = visit atau air_mineral --}}
                <div x-show="kategori !== 'member'">
                    <label class="block text-xs font-medium text-neutral-700 mb-1">Nama Pembayar (Opsional)</label>
                    <input type="text" name="nama_pembayar" value="{{ old('nama_pembayar') }}"
                           placeholder="Kosongkan jika pembeli umum"
                           class="w-full px-3 py-2 rounded-lg border border-stoneborder text-sm focus:outline-none focus:border-pine">
                </div>

                <div class="grid grid-cols-2 gap-3">
                    <div>
                        <label class="block text-xs font-medium text-neutral-700 mb-1">Nominal (Rp)</label>
                        <input type="number" name="nominal" x-model="nominal" required min="500" step="500"
                               placeholder="Contoh: 100000"
                               class="w-full px-3 py-2 rounded-lg border border-stoneborder text-sm font-mono focus:outline-none focus:border-pine">
                    </div>
                    <div>
                        <label class="block text-xs font-medium text-neutral-700 mb-1">Tanggal Bayar</label>
                        <input type="date" name="tanggal_bayar" value="{{ old('tanggal_bayar', now()->format('Y-m-d')) }}" required
                               class="w-full px-3 py-2 rounded-lg border border-stoneborder text-sm">
                    </div>
                </div>

                <div>
                    <label class="block text-xs font-medium text-neutral-700 mb-1">Keterangan (Opsional)</label>
                    <input type="text" name="keterangan" value="{{ old('keterangan') }}"
                           placeholder="Contoh: Bayar tunai / Catatan tambahan"
                           class="w-full px-3 py-2 rounded-lg border border-stoneborder text-sm focus:outline-none focus:border-pine">
                </div>

                <div class="flex justify-end gap-2 pt-2">
                    <button type="button" @click="addOpen = false" class="px-4 py-2 rounded-lg border border-stoneborder text-sm text-neutral-600">Batal</button>
                    <button type="submit" class="px-4 py-2 rounded-lg bg-pine hover:bg-pine-dark text-white text-sm font-medium">Simpan Transaksi</button>
                </div>
            </form>
        </div>
    </div>

    {{-- Modal Kelola Menu Makanan & Minuman (Admin Only) --}}
    <div x-show="menuOpen" x-cloak class="fixed inset-0 z-50 flex items-center justify-center p-4 bg-ink/40">
        <div @click.away="menuOpen = false" class="bg-white border border-stoneborder rounded-2xl w-full max-w-2xl p-6 max-h-[90vh] overflow-y-auto">
            <div class="flex items-center justify-between mb-4">
                <div>
                    <h2 class="font-display font-bold text-lg text-ink">Kelola Menu Makanan & Minuman</h2>
                    <p class="text-xs text-neutral-500">Tambah, ubah harga, atau nonaktifkan item langsung dari sini tanpa edit kode.</p>
                </div>
                <button @click="menuOpen = false" class="text-neutral-400 hover:text-ink"><i data-lucide="x" class="w-5 h-5"></i></button>
            </div>

            {{-- Form Tambah Menu Baru --}}
            <form method="POST" action="{{ route('products.store') }}" class="p-4 rounded-xl bg-alabaster/70 border border-stoneborder mb-5">
                @csrf
                <p class="text-xs font-semibold text-ink mb-3">Tambah Item Baru</p>
                <div class="grid grid-cols-1 sm:grid-cols-12 gap-2.5">
                    <div class="sm:col-span-5">
                        <input type="text" name="nama" required maxlength="100"
                               placeholder="Nama item (cth: Pocari Sweat)"
                               class="w-full px-3 py-2 rounded-lg border border-stoneborder bg-white text-sm focus:outline-none focus:border-pine">
                    </div>
                    <div class="sm:col-span-3">
                        <select name="jenis" required
                                class="w-full px-3 py-2 rounded-lg border border-stoneborder bg-white text-sm focus:outline-none focus:border-pine">
                            <option value="minuman">Minuman</option>
                            <option value="makanan">Makanan</option>
                        </select>
                    </div>
                    <div class="sm:col-span-2">
                        <input type="number" name="harga" required min="500" step="500"
                               placeholder="Harga"
                               class="w-full px-3 py-2 rounded-lg border border-stoneborder bg-white text-sm font-mono focus:outline-none focus:border-pine">
                    </div>
                    <div class="sm:col-span-2">
                        <button type="submit"
                                class="w-full px-3 py-2 rounded-lg bg-pine hover:bg-pine-dark text-white text-sm font-medium transition">
                            Tambah
                        </button>
                    </div>
                </div>
            </form>

            {{-- Daftar Menu Tersimpan --}}
            <div class="border border-stoneborder rounded-xl overflow-hidden">
                <table class="w-full text-sm text-left">
                    <thead class="bg-alabaster border-b border-stoneborder text-xs uppercase text-neutral-500">
                        <tr>
                            <th class="px-4 py-2.5 font-semibold">Nama Item</th>
                            <th class="px-4 py-2.5 font-semibold">Jenis</th>
                            <th class="px-4 py-2.5 font-semibold text-right">Harga</th>
                            <th class="px-4 py-2.5 font-semibold text-center">Status</th>
                            <th class="px-4 py-2.5 font-semibold text-right">Aksi</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-stoneborder">
                        @forelse ($products as $p)
                            <tr class="hover:bg-alabaster/40">
                                <td class="px-4 py-2.5 font-medium text-ink">
                                    <template x-if="editingId !== {{ $p->id }}">
                                        <span>{{ $p->nama }}</span>
                                    </template>
                                    <template x-if="editingId === {{ $p->id }}">
                                        <form id="edit-product-{{ $p->id }}" method="POST" action="{{ route('products.update', $p) }}" class="flex flex-wrap gap-2 items-center">
                                            @csrf
                                            @method('PUT')
                                            <input type="text" name="nama" x-model="editNama" required class="px-2 py-1 rounded border border-stoneborder text-xs w-36">
                                            <select name="jenis" x-model="editJenis" class="px-2 py-1 rounded border border-stoneborder text-xs bg-white">
                                                <option value="minuman">Minuman</option>
                                                <option value="makanan">Makanan</option>
                                            </select>
                                            <input type="number" name="harga" x-model="editHarga" required min="500" step="500" class="px-2 py-1 rounded border border-stoneborder text-xs font-mono w-24">
                                            <button type="submit" class="px-2.5 py-1 rounded bg-pine text-white text-xs font-medium">Simpan</button>
                                            <button type="button" @click="editingId = null" class="px-2 py-1 rounded border border-stoneborder text-xs text-neutral-600">Batal</button>
                                        </form>
                                    </template>
                                </td>
                                <td class="px-4 py-2.5 text-xs text-neutral-600 capitalize">{{ $p->jenis }}</td>
                                <td class="px-4 py-2.5 text-right font-mono text-xs font-semibold text-ink tabular-nums">
                                    Rp {{ number_format($p->harga, 0, ',', '.') }}
                                </td>
                                <td class="px-4 py-2.5 text-center">
                                    <form method="POST" action="{{ route('products.toggle', $p) }}" class="inline">
                                        @csrf
                                        @method('PATCH')
                                        <button type="submit"
                                                title="Klik untuk ubah status aktif/nonaktif"
                                                class="px-2.5 py-0.5 rounded-full text-[11px] font-medium transition {{ $p->is_active ? 'bg-pine-light text-pine hover:bg-pine hover:text-white' : 'bg-neutral-100 text-neutral-500 hover:bg-neutral-200' }}">
                                            {{ $p->is_active ? 'Aktif' : 'Nonaktif' }}
                                        </button>
                                    </form>
                                </td>
                                <td class="px-4 py-2.5 text-right whitespace-nowrap">
                                    <div class="inline-flex items-center gap-1.5">
                                        <button type="button"
                                                @click="startEdit({{ $p->id }}, @js($p->nama), @js($p->jenis), {{ $p->harga }})"
                                                class="p-1.5 rounded-md border border-stoneborder text-neutral-600 hover:border-pine hover:text-pine"
                                                title="Edit item">
                                            <i data-lucide="pencil" class="w-3.5 h-3.5"></i>
                                        </button>
                                        <form method="POST" action="{{ route('products.destroy', $p) }}"
                                              onsubmit="return confirm('Hapus menu {{ $p->nama }}? Transaksi lama tidak akan ikut terhapus.')">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit"
                                                    class="p-1.5 rounded-md border border-stoneborder text-neutral-600 hover:border-terracotta hover:text-terracotta"
                                                    title="Hapus item">
                                                <i data-lucide="trash-2" class="w-3.5 h-3.5"></i>
                                            </button>
                                        </form>
                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="5" class="px-4 py-6 text-center text-xs text-neutral-400">
                                    Belum ada item makanan/minuman. Tambahkan melalui form di atas.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
    @endif
</div>
@endsection
