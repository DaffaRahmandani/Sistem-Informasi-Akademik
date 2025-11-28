<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('pendaftar', function (Blueprint $table) {
            $table->id();
            $table->string('nim')->unique();
            $table->string('nama_lengkap');
            $table->string('tempat_lahir')->nullable();
            $table->date('tanggal_lahir')->nullable();
            $table->string('jenis_kelamin')->nullable();
            $table->string('no_telp')->nullable();
            $table->text('alamat')->nullable();
            $table->string('password');
            $table->text('hobi')->nullable();
            $table->string('fakultas_pilihan')->nullable();
            $table->string('prodi_pilihan')->nullable();
            $table->string('path_pas_foto')->nullable();
            $table->string('path_ijazah')->nullable();
            $table->string('path_ktp')->nullable();
            $table->timestamp('waktu_pendaftaran')->useCurrent();

            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('pendaftar');
    }
};
