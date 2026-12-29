<?php

namespace App\Http\Controllers;

use App\Models\Member;
use App\Models\Setting;
use Carbon\Carbon;
use Illuminate\Http\Request;

class MemberController extends Controller
{
    public function index(Request $request)
    {
        $query = Member::query();

        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function ($q) use ($search) {
                $q->where('nama', 'like', "%{$search}%")
                  ->orWhere('kode_member', 'like', "%{$search}%")
                  ->orWhere('no_hp', 'like', "%{$search}%");
            });
        }

        if ($request->filled('jenis_kelamin')) {
            $query->where('jenis_kelamin', $request->jenis_kelamin);
        }

        if ($request->filled('status')) {
            $today = Carbon::today();
            $threshold = max(1, (int) Setting::getValue('expiring_days_threshold', 3));

            if ($request->status === 'aktif') {
                $query->whereDate('tanggal_berakhir', '>', $today->copy()->addDays($threshold));
            } elseif ($request->status === 'segera_habis') {
                $query->whereBetween('tanggal_berakhir', [$today, $today->copy()->addDays($threshold)]);
            } elseif ($request->status === 'kedaluwarsa') {
                $query->whereDate('tanggal_berakhir', '<', $today);
            }
        }

        $members = $query->latest()->paginate(15)->withQueryString();

        $today = Carbon::today();
        $stats = [
            'total' => Member::count(),
            'aktif' => Member::whereDate('tanggal_berakhir', '>=', $today)->count(),
            'kedaluwarsa' => Member::whereDate('tanggal_berakhir', '<', $today)->count(),
            'laki' => Member::where('jenis_kelamin', 'L')->count(),
            'perempuan' => Member::where('jenis_kelamin', 'P')->count(),
        ];

        return view('members.index', compact('members', 'stats'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'nama' => ['required', 'string', 'max:100'],
            'jenis_kelamin' => ['required', 'in:L,P'],
            'no_hp' => ['required', 'string', 'max:20'],
            'tanggal_daftar' => ['required', 'date'],
            'tanggal_berakhir' => ['required', 'date', 'after_or_equal:tanggal_daftar'],
        ]);

        // Generate kode member otomatis (JBG-0001, JBG-0002, dst.)
        $nextNumber = (Member::max('id') ?? 0) + 1;
        do {
            $kode = 'JBG-' . str_pad((string) $nextNumber, 4, '0', STR_PAD_LEFT);
            $nextNumber++;
        } while (Member::where('kode_member', $kode)->exists());

        $validated['kode_member'] = $kode;

        Member::create($validated);

        return redirect()->route('members.index')
            ->with('success', "Anggota {$validated['nama']} ({$kode}) berhasil ditambahkan.");
    }

    public function update(Request $request, Member $member)
    {
        $validated = $request->validate([
            'nama' => ['required', 'string', 'max:100'],
            'jenis_kelamin' => ['required', 'in:L,P'],
            'no_hp' => ['required', 'string', 'max:20'],
            'tanggal_berakhir' => ['required', 'date'],
        ]);

        $member->update($validated);

        return redirect()->route('members.index')
            ->with('success', "Data anggota {$member->nama} berhasil diperbarui.");
    }

    public function destroy(Member $member)
    {
        $nama = $member->nama;
        $member->delete();

        return redirect()->route('members.index')
            ->with('success', "Data anggota {$nama} berhasil dihapus.");
    }
}
