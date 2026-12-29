<?php

namespace App\Http\Controllers;

use App\Models\Attendance;
use App\Models\Member;
use Carbon\Carbon;
use Illuminate\Http\Request;

class AttendanceController extends Controller
{
    public function index(Request $request)
    {
        $tanggal = $request->filled('tanggal') ? $request->tanggal : Carbon::today()->format('Y-m-d');
        $tipe = $request->tipe_kunjungan;
        $gender = $request->jenis_kelamin;

        $baseQuery = Attendance::whereDate('tanggal', $tanggal);

        // Statistik Harian (Total, Member vs Visit, Laki-laki vs Perempuan)
        $stats = [
            'total' => (clone $baseQuery)->count(),
            'member' => (clone $baseQuery)->where('tipe_kunjungan', 'member')->count(),
            'visit' => (clone $baseQuery)->where('tipe_kunjungan', 'visit')->count(),
            'laki' => (clone $baseQuery)->where('jenis_kelamin', 'L')->count(),
            'perempuan' => (clone $baseQuery)->where('jenis_kelamin', 'P')->count(),
        ];

        $listQuery = (clone $baseQuery)->with(['member', 'user']);
        if (! empty($tipe)) {
            $listQuery->where('tipe_kunjungan', $tipe);
        }
        if (! empty($gender)) {
            $listQuery->where('jenis_kelamin', $gender);
        }

        $attendances = $listQuery->orderByDesc('jam_masuk')
            ->orderByDesc('id')
            ->paginate(20)
            ->withQueryString();

        // Data member untuk dropdown + cek status instan di sisi klien (Alpine.js)
        $members = Member::orderBy('nama')->get();
        $membersJson = $members->map(function ($m) {
            return [
                'id' => $m->id,
                'kode_member' => $m->kode_member,
                'nama' => $m->nama,
                'jenis_kelamin' => $m->jenis_kelamin,
                'tanggal_berakhir' => $m->tanggal_berakhir->format('d/m/Y'),
                'status' => $m->status,
                'sisa_hari' => $m->sisa_hari,
                'renew_url' => route('payments.index', ['member_id' => $m->id]),
            ];
        })->values();

        return view('attendances.index', compact(
            'attendances',
            'stats',
            'members',
            'membersJson',
            'tanggal',
            'tipe',
            'gender'
        ));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'tipe_kunjungan' => ['required', 'in:member,visit'],
            'member_id' => ['required_if:tipe_kunjungan,member', 'nullable', 'exists:members,id'],
            'nama_pengunjung' => ['required_if:tipe_kunjungan,visit', 'nullable', 'string', 'max:100'],
            'jenis_kelamin' => ['required_if:tipe_kunjungan,visit', 'nullable', 'in:L,P'],
            'tanggal' => ['required', 'date'],
            'jam_masuk' => ['required', 'date_format:H:i'],
        ], [
            'member_id.required_if' => 'Silakan pilih anggota untuk absensi Member.',
            'nama_pengunjung.required_if' => 'Nama pengunjung wajib diisi untuk kunjungan Visit.',
            'jenis_kelamin.required_if' => 'Jenis kelamin wajib dipilih untuk kunjungan Visit.',
        ]);

        if ($validated['tipe_kunjungan'] === 'member') {
            $member = Member::findOrFail($validated['member_id']);
            $namaPengunjung = $member->nama;
            $jenisKelamin = $member->jenis_kelamin;
            $statusSaatAbsen = $member->status;
            $memberId = $member->id;
        } else {
            $namaPengunjung = $validated['nama_pengunjung'];
            $jenisKelamin = $validated['jenis_kelamin'];
            $statusSaatAbsen = 'visit';
            $memberId = null;
        }

        Attendance::create([
            'member_id' => $memberId,
            'nama_pengunjung' => $namaPengunjung,
            'jenis_kelamin' => $jenisKelamin,
            'tipe_kunjungan' => $validated['tipe_kunjungan'],
            'tanggal' => $validated['tanggal'],
            'jam_masuk' => $validated['jam_masuk'],
            'status_member_saat_absen' => $statusSaatAbsen,
            'user_id' => $request->user()->id,
        ]);

        $redirect = redirect()->route('attendances.index', ['tanggal' => $validated['tanggal']]);

        if ($statusSaatAbsen === 'kedaluwarsa') {
            return $redirect->with('warning', "Absensi {$namaPengunjung} tercatat, namun status keanggotaannya KEDALUWARSA. Silakan arahkan ke menu Pembayaran untuk perpanjangan.");
        }

        return $redirect->with('success', "Absensi {$namaPengunjung} berhasil dicatat.");
    }

    public function destroy(Attendance $attendance)
    {
        $tanggal = $attendance->tanggal->format('Y-m-d');
        $attendance->delete();

        return redirect()->route('attendances.index', ['tanggal' => $tanggal])
            ->with('success', 'Data absensi berhasil dihapus.');
    }
}
