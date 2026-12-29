<?php

namespace Database\Seeders;

use App\Models\Member;
use App\Models\Product;
use App\Models\User;
use Carbon\Carbon;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

class RealisticDummySeeder extends Seeder
{
    public function run(): void
    {
        mt_srand(20261229);

        // 1. Pastikan ada user Admin untuk kolom user_id
        $admin = User::where('role', 'admin')->first() ?? User::first();
        if (! $admin) {
            $this->command?->error('User admin belum ada. Jalankan php artisan db:seed terlebih dahulu.');
            return;
        }

        // 2. Pastikan daftar menu Makanan & Minuman tersedia (tanpa menghapus menu yang sudah dibuat)
        $defaultProducts = [
            ['nama' => 'Air Mineral', 'jenis' => 'minuman', 'harga' => 5000],
            ['nama' => 'Pocari Sweat', 'jenis' => 'minuman', 'harga' => 8000],
            ['nama' => 'Isotonik Botol', 'jenis' => 'minuman', 'harga' => 6000],
            ['nama' => 'Fitbar', 'jenis' => 'makanan', 'harga' => 6000],
            ['nama' => 'Pisang Cavendish', 'jenis' => 'makanan', 'harga' => 5000],
            ['nama' => 'Telur Rebus (2 Butir)', 'jenis' => 'makanan', 'harga' => 6000],
        ];

        if (Schema::hasTable('products')) {
            foreach ($defaultProducts as $prod) {
                Product::firstOrCreate(
                    ['nama' => $prod['nama']],
                    [
                        'jenis'     => $prod['jenis'],
                        'harga'     => $prod['harga'],
                        'is_active' => true,
                    ]
                );
            }
            $products = Product::where('is_active', true)->get()->all();
        } else {
            $products = collect($defaultProducts)->map(fn($p) => (object) $p)->all();
        }

        // 3. Bersihkan data operasional lama (members, payments, attendances)
        DB::statement('SET FOREIGN_KEY_CHECKS=0;');
        DB::table('attendances')->truncate();
        DB::table('payments')->truncate();
        DB::table('members')->truncate();
        DB::statement('SET FOREIGN_KEY_CHECKS=1;');

        $today = Carbon::today();
        $now = Carbon::now();

        $femaleFirst = [
            'Aisyah', 'Siti', 'Nurul', 'Dewi', 'Putri', 'Rina', 'Lestari', 'Nadia', 'Fitri', 'Rahma',
            'Indah', 'Wulan', 'Maya', 'Intan', 'Yulia', 'Ratna', 'Kartika', 'Dian', 'Anisa', 'Salsabila',
            'Aulia', 'Zahra', 'Khairunnisa', 'Mutiara', 'Nabila', 'Tiara', 'Fadhilah', 'Amalia', 'Syifa', 'Hana',
        ];
        $femaleLast = [
            'Rahmawati', 'Safitri', 'Wulandari', 'Permata', 'Anggraini', 'Puspita', 'Handayani', 'Pratiwi',
            'Kusuma', 'Lestari', 'Ningsih', 'Azzahra', 'Hasanah', 'Ramadhani', 'Hidayah', 'Oktaviani',
        ];

        $maleFirst = [
            'Ahmad', 'Muhammad', 'Budi', 'Andi', 'Rizki', 'Fajar', 'Dimas', 'Arif', 'Hendra', 'Dedi',
            'Eko', 'Agus', 'Wahyu', 'Rendi', 'Ilham', 'Bayu', 'Yoga', 'Bagus', 'Reza', 'Farhan',
        ];
        $maleLast = [
            'Pratama', 'Saputra', 'Hidayat', 'Santoso', 'Wijaya', 'Setiawan', 'Kurniawan', 'Ramadhan',
            'Nugroho', 'Maulana', 'Fauzi', 'Hakim', 'Putra', 'Gunawan', 'Firmansyah', 'Permana',
        ];

        $prefixes = ['0812', '0813', '0821', '0822', '0852', '0853', '0895', '0896'];

        // 4. Generate 50 Anggota (30 Perempuan + 20 Laki-laki — proporsi realistis 60:40)
        $genders = array_merge(array_fill(0, 30, 'P'), array_fill(0, 20, 'L'));
        shuffle($genders);

        $membersRows = [];
        $usedNames = [];

        foreach ($genders as $idx => $jk) {
            $num = $idx + 1;

            do {
                if ($jk === 'P') {
                    $nama = $femaleFirst[array_rand($femaleFirst)] . ' ' . $femaleLast[array_rand($femaleLast)];
                } else {
                    $nama = $maleFirst[array_rand($maleFirst)] . ' ' . $maleLast[array_rand($maleLast)];
                }
            } while (isset($usedNames[$nama]));
            $usedNames[$nama] = true;

            $noHp = $prefixes[array_rand($prefixes)] . str_pad((string) mt_rand(10000000, 99999999), 8, '0', STR_PAD_LEFT);

            // Distribusi status realistis: 38 Aktif, 6 Segera Habis (0-3 hari), 6 Kedaluwarsa
            if ($num <= 38) {
                $sisaHari = mt_rand(5, 75);
            } elseif ($num <= 44) {
                $sisaHari = mt_rand(0, 3);
            } else {
                $sisaHari = -mt_rand(1, 25);
            }

            $tglBerakhir = $today->copy()->addDays($sisaHari);
            $tglDaftar = $tglBerakhir->copy()->subDays(mt_rand(30, 180));
            if ($tglDaftar->greaterThan($today)) {
                $tglDaftar = $today->copy()->subDays(mt_rand(1, 20));
            }

            $membersRows[] = [
                'kode_member'      => 'JBG-' . str_pad((string) $num, 4, '0', STR_PAD_LEFT),
                'nama'             => $nama,
                'jenis_kelamin'    => $jk,
                'no_hp'            => $noHp,
                'tanggal_daftar'   => $tglDaftar->toDateString(),
                'tanggal_berakhir' => $tglBerakhir->toDateString(),
                'created_at'       => $tglDaftar->copy()->setTime(mt_rand(8, 20), mt_rand(0, 59)),
                'updated_at'       => $now,
            ];
        }

        DB::table('members')->insert($membersRows);

        $allMembers = Member::all();
        $activeFemale = $allMembers->filter(fn($m) => $m->jenis_kelamin === 'P' && $m->tanggal_berakhir->greaterThanOrEqualTo($today))->values();
        $activeMale   = $allMembers->filter(fn($m) => $m->jenis_kelamin === 'L' && $m->tanggal_berakhir->greaterThanOrEqualTo($today))->values();

        // 5. Generate Absensi 14 Hari Terakhir (~15-22 kunjungan/hari, proporsional untuk 50 anggota)
        $hasAttUserId = Schema::hasColumn('attendances', 'user_id');
        $hasAttKet    = Schema::hasColumn('attendances', 'keterangan');

        $attendanceRows = [];
        $visitPaymentSeeds = [];

        for ($d = 13; $d >= 0; $d--) {
            $date = $today->copy()->subDays($d);

            $targetFemale = mt_rand(8, 12);
            $targetMale   = mt_rand(7, 11);

            $pickedFemaleIds = [];
            $pickedMaleIds   = [];

            // Sesi Perempuan (08:00 - 15:30)
            for ($i = 0; $i < $targetFemale; $i++) {
                $isMember = (mt_rand(1, 100) <= 78) && ($activeFemale->count() > count($pickedFemaleIds));
                $hour = mt_rand(8, 15);
                $min  = ($hour === 15) ? mt_rand(0, 30) : mt_rand(0, 59);
                $jam  = sprintf('%02d:%02d:00', $hour, $min);

                if ($isMember) {
                    $m = $activeFemale->random();
                    $pickedFemaleIds[$m->id] = true;
                    $memberId = $m->id;
                    $nama = $m->nama;
                    $tipe = 'member';
                } else {
                    $memberId = null;
                    $nama = $femaleFirst[array_rand($femaleFirst)] . ' ' . $femaleLast[array_rand($femaleLast)];
                    $tipe = 'visit';
                    $visitPaymentSeeds[] = [
                        'nama' => $nama,
                        'tanggal' => $date->toDateString(),
                    ];
                }

                $row = [
                    'member_id'       => $memberId,
                    'nama_pengunjung' => $nama,
                    'jenis_kelamin'   => 'P',
                    'tipe_kunjungan'  => $tipe,
                    'tanggal'         => $date->toDateString(),
                    'jam_masuk'       => $jam,
                    'created_at'      => $date->copy()->setTime($hour, $min),
                    'updated_at'      => $now,
                ];
                if ($hasAttUserId) {
                    $row['user_id'] = $admin->id;
                }
                if ($hasAttKet) {
                    $row['keterangan'] = $tipe === 'member' ? 'Sesi Wanita' : 'Tamu Harian (Sesi Wanita)';
                }
                $attendanceRows[] = $row;
            }

            // Sesi Laki-laki (16:00 - 21:30)
            for ($i = 0; $i < $targetMale; $i++) {
                $isMember = (mt_rand(1, 100) <= 76) && ($activeMale->count() > count($pickedMaleIds));
                $hour = mt_rand(16, 21);
                $min  = ($hour === 21) ? mt_rand(0, 30) : mt_rand(0, 59);
                $jam  = sprintf('%02d:%02d:00', $hour, $min);

                if ($isMember) {
                    $m = $activeMale->random();
                    $pickedMaleIds[$m->id] = true;
                    $memberId = $m->id;
                    $nama = $m->nama;
                    $tipe = 'member';
                } else {
                    $memberId = null;
                    $nama = $maleFirst[array_rand($maleFirst)] . ' ' . $maleLast[array_rand($maleLast)];
                    $tipe = 'visit';
                    $visitPaymentSeeds[] = [
                        'nama' => $nama,
                        'tanggal' => $date->toDateString(),
                    ];
                }

                $row = [
                    'member_id'       => $memberId,
                    'nama_pengunjung' => $nama,
                    'jenis_kelamin'   => 'L',
                    'tipe_kunjungan'  => $tipe,
                    'tanggal'         => $date->toDateString(),
                    'jam_masuk'       => $jam,
                    'created_at'      => $date->copy()->setTime($hour, $min),
                    'updated_at'      => $now,
                ];
                if ($hasAttUserId) {
                    $row['user_id'] = $admin->id;
                }
                if ($hasAttKet) {
                    $row['keterangan'] = $tipe === 'member' ? 'Sesi Pria' : 'Tamu Harian (Sesi Pria)';
                }
                $attendanceRows[] = $row;
            }
        }

        foreach (array_chunk($attendanceRows, 200) as $chunk) {
            DB::table('attendances')->insert($chunk);
        }

        // 6. Generate Pembayaran Bulan Berjalan (proporsional untuk 50 anggota)
        $paymentRows = [];
        $startOfMonth = $today->copy()->startOfMonth();
        $daysInCurrentMonthSoFar = max(1, $startOfMonth->diffInDays($today) + 1);

        // 6a. Iuran Member (28 transaksi bulan ini)
        $payingMembers = $allMembers->shuffle()->take(28);
        foreach ($payingMembers as $m) {
            $offsetDay = mt_rand(0, $daysInCurrentMonthSoFar - 1);
            $tglBayar = $startOfMonth->copy()->addDays($offsetDay);

            $roll = mt_rand(1, 100);
            if ($roll <= 75) {
                $durasi = 1;
                $nominal = 100000;
            } elseif ($roll <= 92) {
                $durasi = 2;
                $nominal = 200000;
            } else {
                $durasi = 3;
                $nominal = 300000;
            }

            $paymentRows[] = [
                'member_id'     => $m->id,
                'user_id'       => $admin->id,
                'nama_pembayar' => $m->nama,
                'kategori'      => 'member',
                'nominal'       => $nominal,
                'tanggal_bayar' => $tglBayar->toDateString(),
                'keterangan'    => "Perpanjangan {$durasi} bulan (+" . ($durasi * 30) . " hari)",
                'created_at'    => $tglBayar->copy()->setTime(mt_rand(8, 20), mt_rand(0, 59)),
                'updated_at'    => $now,
            ];
        }

        // 6b. Visit / Tamu Harian bulan ini
        foreach ($visitPaymentSeeds as $vs) {
            $tgl = Carbon::parse($vs['tanggal']);
            if ($tgl->month !== $today->month || $tgl->year !== $today->year) {
                continue;
            }
            $paymentRows[] = [
                'member_id'     => null,
                'user_id'       => $admin->id,
                'nama_pembayar' => $vs['nama'],
                'kategori'      => 'visit',
                'nominal'       => 20000,
                'tanggal_bayar' => $vs['tanggal'],
                'keterangan'    => 'Tiket kunjungan harian (Visit)',
                'created_at'    => $tgl->copy()->setTime(mt_rand(8, 20), mt_rand(0, 59)),
                'updated_at'    => $now,
            ];
        }

        // 6c. Makanan & Minuman (30 transaksi bulan ini)
        for ($i = 0; $i < 30; $i++) {
            $offsetDay = mt_rand(0, $daysInCurrentMonthSoFar - 1);
            $tglBayar = $startOfMonth->copy()->addDays($offsetDay);
            $prod = $products[array_rand($products)];
            $qty = mt_rand(1, 100) <= 75 ? 1 : mt_rand(2, 3);
            $nominal = ((int) $prod->harga) * $qty;

            $pembeli = mt_rand(1, 100) <= 60
                ? $allMembers->random()->nama
                : 'Pembeli Umum';

            $paymentRows[] = [
                'member_id'     => null,
                'user_id'       => $admin->id,
                'nama_pembayar' => $pembeli,
                'kategori'      => 'air_mineral',
                'nominal'       => $nominal,
                'tanggal_bayar' => $tglBayar->toDateString(),
                'keterangan'    => "{$prod->nama} x{$qty}",
                'created_at'    => $tglBayar->copy()->setTime(mt_rand(8, 21), mt_rand(0, 59)),
                'updated_at'    => $now,
            ];
        }

        foreach (array_chunk($paymentRows, 200) as $chunk) {
            DB::table('payments')->insert($chunk);
        }

        $this->command?->info('Data dummy ringan Jambi Bugar Gym berhasil dibuat:');
        $this->command?->info('- Anggota   : ' . count($membersRows) . ' orang (30 Perempuan, 20 Laki-laki)');
        $this->command?->info('- Absensi   : ' . count($attendanceRows) . ' catatan kunjungan (14 hari terakhir)');
        $this->command?->info('- Pembayaran: ' . count($paymentRows) . ' transaksi bulan berjalan');
    }
}
