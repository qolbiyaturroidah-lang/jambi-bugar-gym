<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('attendances', function (Blueprint $table) {
            $table->id();
            $table->foreignId('member_id')->nullable()->constrained('members')->nullOnDelete();
            $table->string('nama_pengunjung', 100);
            $table->enum('jenis_kelamin', ['L', 'P']);
            $table->enum('tipe_kunjungan', ['member', 'visit']);
            $table->date('tanggal');
            $table->time('jam_masuk');
            $table->string('status_member_saat_absen', 20)->nullable(); // aktif / segera_habis / kedaluwarsa / visit
            $table->foreignId('user_id')->constrained('users')->cascadeOnDelete();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('attendances');
    }
};