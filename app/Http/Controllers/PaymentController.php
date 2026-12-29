<?php

namespace App\Http\Controllers;

use App\Models\Member;
use App\Models\Payment;
use App\Models\Product;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

class PaymentController extends Controller
{
    public function index(Request $request)
    {
        $bulan = $request->has('bulan') ? (string) $request->query('bulan') : now()->format('Y-m');
        $kategori = (string) $request->query('kategori', '');
        $preselectedMemberId = $request->query('member_id');

        $baseQuery = Payment::query();
        if ($bulan !== '' && preg_match('/^\d{4}-\d{2}$/', $bulan)) {
            [$year, $month] = explode('-', $bulan);
            $baseQuery->whereYear('tanggal_bayar', (int) $year)
                      ->whereMonth('tanggal_bayar', (int) $month);
        } else {
            $bulan = '';
        }

        $rekap = [
            'total_semua'  => (clone $baseQuery)->sum('nominal'),
            'total_member' => (clone $baseQuery)->where('kategori', 'member')->sum('nominal'),
            'total_visit'  => (clone $baseQuery)->where('kategori', 'visit')->sum('nominal'),
            'total_air'    => (clone $baseQuery)->where('kategori', 'air_mineral')->sum('nominal'),
        ];

        $listQuery = (clone $baseQuery)->with(['member', 'user']);
        if (in_array($kategori, ['member', 'visit', 'air_mineral'], true)) {
            $listQuery->where('kategori', $kategori);
        } else {
            $kategori = '';
        }

        $payments = $listQuery->orderByDesc('tanggal_bayar')
            ->orderByDesc('id')
            ->paginate(15)
            ->withQueryString();

        $members = Member::orderBy('nama')->get();

        $products = Schema::hasTable('products')
            ? Product::orderByDesc('is_active')->orderBy('jenis')->orderBy('nama')->get()
            : collect();

        $activeProducts = $products->where('is_active', true)->values();

        return view('payments.index', compact(
            'payments',
            'rekap',
            'bulan',
            'kategori',
            'members',
            'preselectedMemberId',
            'products',
            'activeProducts'
        ));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'kategori'      => ['required', 'in:member,visit,air_mineral'],
            'member_id'     => ['required_if:kategori,member', 'nullable', 'exists:members,id'],
            'durasi_bulan'  => ['nullable', 'integer', 'in:1,2,3,6'],
            'product_id'    => ['nullable', 'integer'],
            'qty'           => ['nullable', 'integer', 'min:1', 'max:100'],
            'nama_pembayar' => ['nullable', 'string', 'max:120'],
            'nominal'       => ['required', 'integer', 'min:500'],
            'tanggal_bayar' => ['required', 'date'],
            'keterangan'    => ['nullable', 'string', 'max:255'],
        ], [
            'member_id.required_if' => 'Silakan pilih anggota untuk pembayaran Iuran Member.',
            'nominal.required'      => 'Nominal pembayaran wajib diisi.',
            'nominal.min'           => 'Nominal minimal Rp 500.',
        ]);

        DB::transaction(function () use ($validated) {
            $kategori = $validated['kategori'];
            $memberId = null;
            $namaPembayar = trim((string) ($validated['nama_pembayar'] ?? ''));
            $keterangan = trim((string) ($validated['keterangan'] ?? ''));

            if ($kategori === 'member') {
                $member = Member::lockForUpdate()->findOrFail($validated['member_id']);
                $durasi = (int) ($validated['durasi_bulan'] ?? 1);
                $hariTambahan = $durasi * 30;

                $today = Carbon::today();
                $basisTanggal = $member->tanggal_berakhir && $member->tanggal_berakhir->greaterThanOrEqualTo($today)
                    ? $member->tanggal_berakhir->copy()
                    : $today;

                $member->tanggal_berakhir = $basisTanggal->addDays($hariTambahan);
                $member->save();

                $memberId = $member->id;
                $namaPembayar = $member->nama;
                if ($keterangan === '') {
                    $keterangan = "Perpanjangan {$durasi} bulan (+{$hariTambahan} hari)";
                }
            } elseif ($kategori === 'visit') {
                $namaPembayar = $namaPembayar !== '' ? $namaPembayar : 'Tamu Harian (Visit)';
            } else {
                $namaPembayar = $namaPembayar !== '' ? $namaPembayar : 'Pembeli Umum';

                if (! empty($validated['product_id']) && Schema::hasTable('products')) {
                    $product = Product::find($validated['product_id']);
                    if ($product) {
                        $qty = max(1, (int) ($validated['qty'] ?? 1));
                        $prefix = "{$product->nama} x{$qty}";
                        if ($keterangan === '') {
                            $keterangan = $prefix;
                        } elseif (stripos($keterangan, $product->nama) === false) {
                            $keterangan = "{$prefix} — {$keterangan}";
                        }
                    }
                }
            }

            Payment::create([
                'member_id'     => $memberId,
                'user_id'       => auth()->id(),
                'nama_pembayar' => $namaPembayar,
                'kategori'      => $kategori,
                'nominal'       => (int) $validated['nominal'],
                'tanggal_bayar' => $validated['tanggal_bayar'],
                'keterangan'    => $keterangan !== '' ? $keterangan : null,
            ]);
        });

        return redirect()->route('payments.index')
            ->with('success', 'Transaksi pembayaran berhasil dicatat.');
    }

    public function destroy(Payment $payment)
    {
        $payment->delete();

        return redirect()->route('payments.index')
            ->with('success', 'Transaksi pembayaran berhasil dihapus.');
    }
}
