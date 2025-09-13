<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('transaksi', function (Blueprint $table) {
            $table->id();
            $table->string('kode_penitipan')->unique();
            $table->integer('id_hewan');
            $table->string('nama_hewan');
            $table->string('foto');
            $table->string('nama_pemilik');
            $table->string('no_telp');
            $table->string('email');
            $table->dateTime('waktu_penitipan');
            $table->dateTime('waktu_pengambilan')->nullable();
            $table->enum('status', ['Ongoing', 'Done', 'Cancel'])->default('ongoing');
            $table->decimal('tunai', 15, 0)->nullable();
            $table->decimal('kembali', 15, 0)->nullable();
            $table->decimal('biaya_penitipan', 15, 0)->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('transaksi');
    }
};
