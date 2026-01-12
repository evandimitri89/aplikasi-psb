<?php

namespace App\Http\Controllers;

use App\Models\Registrant;
use Illuminate\Http\Request;

class RegistrantController extends Controller
{
    public function store(Request $request)
    {
        // Validasi Data
        $validated = $request->validate([
            // Data Diri Pendaftar
            'nama_lengkap' => 'required|string|max:255',
            'nisn' => 'required|string|digits:10|unique:registrants,nisn',
            'jenis_kelamin' => 'required|in:L,P',
            'tempat_lahir' => 'required|string|max:100',
            'tanggal_lahir' => 'required|date',
            'agama' => 'required|in:buddha,hindu,islam,kristen khatolik,kristen protestan,khonghucu',

            // Kontak Pendaftar
            'nomor_wa' => 'required|string|max:15',
            'nomor_wa_ortu' => 'required|string|max:15',
            'email' => 'required|email|unique:registrants,email',

            // Asal Sekolah
            'asal_smp' => 'required|string|max:255',
            'kelas_diminati' => 'required|in:plus,reguler',

            // File
            'pas_foto_smp' => 'required|image|mimes:jpg,jpeg,png|max:2048',
            'bukti_pembayaran' => 'required|image|mimes:jpg,jpeg,png|max:2048',

            // Bukti Pembayaran
            'nama_pemilik_rekening' => 'required|string|max:255',
            'nomor_rekening' => 'required|string|max:50',
        ]);

        // Save File
        $validated['pas_foto_smp'] = $request->file('pas_foto_smp')
            ->store('pas-foto', 'public');

        $validated['bukti_pembayaran'] = $request->file('bukti_pembayaran')
            ->store('bukti-pembayaran', 'public');

        // Save ke database
        Registrant::create($validated);

        // Redirect
        return redirect()
            ->back()
            ->with('success', 'Pendaftaran berhasil! Data Anda telah tersimpan.');
        ;
    }
}
