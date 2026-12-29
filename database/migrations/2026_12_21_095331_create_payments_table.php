<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('payments', function (Blueprint $table) {
            $table->id();
            $table->foreignId('member_id')->nullable()->constrained('members')->nullOnDelete();
            $table->string('nama_pembayar', 100)->nullable(); // Dipakai untuk tamu Visit / pembeli Air Mineral
            $table->enum('kategori', ['member', 'visit', 'air_mineral']);
            $table->unsignedInteger('nominal');
            $table->date('tanggal_bayar');
            $table->string('keterangan', 255)->nullable();
            $table->foreignId('user_id')->constrained('users')->cascadeOnDelete();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('payments');
    }
};