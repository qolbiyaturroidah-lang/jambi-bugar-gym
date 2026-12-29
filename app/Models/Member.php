<?php

namespace App\Models;

use Carbon\Carbon;
use Illuminate\Database\Eloquent\Model;

class Member extends Model
{
    protected $fillable = [
        'kode_member',
        'nama',
        'jenis_kelamin',
        'no_hp',
        'tanggal_daftar',
        'tanggal_berakhir',
    ];

    protected $casts = [
        'tanggal_daftar' => 'date',
        'tanggal_berakhir' => 'date',
    ];

    public function payments()
    {
        return $this->hasMany(Payment::class);
    }

    public function attendances()
    {
        return $this->hasMany(Attendance::class);
    }

    // Hitung sisa hari dari hari ini
    public function getSisaHariAttribute(): int
    {
        return (int) Carbon::today()->diffInDays($this->tanggal_berakhir, false);
    }

    // Status otomatis: aktif | segera_habis | kedaluwarsa
    public function getStatusAttribute(): string
    {
        $threshold = max(1, (int) Setting::getValue('expiring_days_threshold', 3));

        if ($this->sisa_hari < 0) {
            return 'kedaluwarsa';
        }
        if ($this->sisa_hari <= $threshold) {
            return 'segera_habis';
        }
        return 'aktif';
    }
}
