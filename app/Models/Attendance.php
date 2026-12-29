<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Attendance extends Model
{
    protected $fillable = [
        'member_id',
        'nama_pengunjung',
        'jenis_kelamin',
        'tipe_kunjungan',
        'tanggal',
        'jam_masuk',
        'status_member_saat_absen',
        'user_id',
    ];

    protected $casts = [
        'tanggal' => 'date',
    ];

    public function member()
    {
        return $this->belongsTo(Member::class);
    }

    public function user()
    {
        return $this->belongsTo(User::class);
    }
}