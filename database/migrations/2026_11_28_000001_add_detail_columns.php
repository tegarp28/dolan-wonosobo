<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('places', function (Blueprint $table) {
            $table->string('jenis')->nullable();       // filter kuliner
            $table->string('nama_usaha')->nullable();  // nama warung atau toko
            $table->string('fasilitas')->nullable();   // dipisah koma
        });

        Schema::table('events', function (Blueprint $table) {
            $table->string('jadwal')->nullable();      // dipakai jika tanggal pasti belum ada
            $table->string('jam')->nullable();
            $table->string('kegiatan')->nullable();    // dipisah koma
        });

        Schema::table('cultures', function (Blueprint $table) {
            $table->string('waktu_pementasan')->nullable();
        });
    }

    public function down(): void
    {
        Schema::table('places', fn (Blueprint $table) => $table->dropColumn(['jenis', 'nama_usaha', 'fasilitas']));
        Schema::table('events', fn (Blueprint $table) => $table->dropColumn(['jadwal', 'jam', 'kegiatan']));
        Schema::table('cultures', fn (Blueprint $table) => $table->dropColumn('waktu_pementasan'));
    }
};
