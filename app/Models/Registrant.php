<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Registrant extends Model
{
    protected $table = 'registrants';
    protected $fillable = [
        // Data Diri Pendaftar
        'nama_lengkap',
        'nisn',
        'jenis_kelamin',
        'tempat_lahir',
        'tanggal_lahir',
        'agama',

        // Kontak Pendaftar
        'nomor_wa',
        'nomor_wa_ortu',
        'email',

        // Asal Sekolah
        'asal_smp',
        'kelas_diminati',

        // Bukti Pembayaran
        'pas_foto_smp',
        'nama_pemilik_rekening',
        'nomor_rekening',
        'bukti_pembayaran',
    ];

    /**
     * Casting atribut
     */
    protected $casts = [
        'tanggal_lahir' => 'date',
    ];
}
