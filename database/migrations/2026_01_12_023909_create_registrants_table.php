<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('registrants', function (Blueprint $table) {
            $table->id();
            // Data Diri Pendaftar
            $table->string('nama_lengkap');
            $table->string('nisn')->unique();
            $table->enum('jenis_kelamin', ['L', 'P']);
            $table->string('tempat_lahir');
            $table->date('tanggal_lahir');
            $table->enum('agama', ['buddha', 'hindu', 'islam', 'kristen khatolik', 'kristen protestan', 'khonghucu']);

            // Kontak Pendaftar
            $table->string('nomor_wa');
            $table->string('nomor_wa_ortu');
            $table->string('email')->unique();

            // Asal Sekolah
            $table->string('asal_smp');
            $table->enum('kelas_diminati', ['plus', 'reguler']);
            $table->string('pas_foto_smp');

            // Bukti Pembayaran
            $table->string('nama_pemilik_rekening');
            $table->string('nomor_rekening');
            $table->string('bukti_pembayaran');

            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('registrant');
    }
};
