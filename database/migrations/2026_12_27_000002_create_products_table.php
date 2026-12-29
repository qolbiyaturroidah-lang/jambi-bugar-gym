<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('products', function (Blueprint $table) {
            $table->id();
            $table->string('nama', 100);
            $table->enum('jenis', ['minuman', 'makanan'])->default('minuman');
            $table->unsignedInteger('harga');
            $table->boolean('is_active')->default(true);
            $table->timestamps();
        });

        // Item bawaan awal agar langsung siap dipakai setelah migrasi
        DB::table('products')->insert([
            [
                'nama'       => 'Air Mineral',
                'jenis'      => 'minuman',
                'harga'      => 5000,
                'is_active'  => true,
                'created_at' => now(),
                'updated_at' => now(),
            ],
        ]);
    }

    public function down(): void
    {
        Schema::dropIfExists('products');
    }
};
