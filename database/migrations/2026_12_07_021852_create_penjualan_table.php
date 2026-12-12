<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('penjualan', function (Blueprint $table) {
            $table->id();
            $table->date('tanggal');
            $table->foreignId('jenis_limbah_id')->constrained('jenis_limbah');
            $table->foreignId('pembeli_id')->constrained('pembeli');
            $table->decimal('jumlah', 10, 2);
            $table->unsignedBigInteger('harga_per_ton');
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('penjualan');
    }
};
