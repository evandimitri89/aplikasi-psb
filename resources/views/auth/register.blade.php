@php
  $title = 'Form PSB SMA Gembala Baik';
  $subtitle = 'Tahun Ajaran 2026 / 2027';
@endphp

@extends('layouts.app')

@section('content')
  {{-- Global Error  --}}
  @if ($errors->any())
    <div class="alert alert-danger">
      <strong>Periksa kembali data yang Anda isi.</strong>
    </div>
  @endif
  <form method="POST" action="{{ route('register') }}" enctype="multipart/form-data">

    @csrf
    {{-- Data Diri Pendaftar --}}
    <h6 class="fw-bold mt-4">Data Diri Pendaftar</h6>
    <div class="row">
      {{-- Nama Lengkap --}}
      <div class="col-md-6 mb-3">
        <label class="form-label">Nama Lengkap</label>
        <input type="text" name="nama_lengkap" class="form-control @error('nama_lengkap') is-invalid @enderror"
          value="{{ old('nama_lengkap') }}">
        @error('nama_lengkap')
          <div class="invalid-feedback">{{ $message }}</div>
        @enderror
      </div>

      {{-- NISN --}}
      <div class="col-md-6 mb-3">
        <label class="form-label">NISN</label>
        <input type="text" name="nisn" class="form-control @error('nisn') is-invalid @enderror"
          value="{{ old('nisn') }}">
        @error('nisn')
          <div class="invalid-feedback">{{ $message }}</div>
        @enderror
      </div>

      {{-- Jenis Kelamin --}}
      <div class="col-md-6 mb-3">
        <label class="form-label">Jenis Kelamin</label>
        <select name="jenis_kelamin" class="form-select @error('jenis_kelamin') is-invalid @enderror">
          <option value="">-- Pilih --</option>
          <option value="L" {{ old('jenis_kelamin') == 'L' ? 'selected' : '' }}>Laki-laki</option>
          <option value="P" {{ old('jenis_kelamin') == 'P' ? 'selected' : '' }}>Perempuan</option>
        </select>
        @error('jenis_kelamin')
          <div class="invalid-feedback">{{ $message }}</div>
        @enderror
      </div>

      {{-- Agama --}}
      <div class="col-md-6 mb-3">
        <label class="form-label">Agama</label>
        <select name="agama" class="form-select @error('agama') is-invalid @enderror">
          <option value="">-- Pilih --</option>
          @foreach (['islam', 'kristen protestan', 'kristen khatolik', 'buddha', 'hindu', 'khonghucu'] as $agama)
            <option value="{{ $agama }}" {{ old('agama') == $agama ? 'selected' : '' }}>
              {{ ucfirst($agama) }}
            </option>
          @endforeach
        </select>
        @error('agama')
          <div class="invalid-feedback">{{ $message }}</div>
        @enderror
      </div>

      {{-- Tempat Lahir --}}
      <div class="col-md-6 mb-3">
        <label class="form-label">Tempat Lahir</label>
        <input type="text" name="tempat_lahir" class="form-control" value="{{ old('tempat_lahir') }}">
      </div>

      {{-- Tanggal Lahir --}}
      <div class="col-md-6 mb-3">
        <label class="form-label">Tanggal Lahir</label>
        <input type="date" name="tanggal_lahir" class="form-control" value="{{ old('tanggal_lahir') }}">
      </div>
    </div>

    {{-- Kontak Pendaftar --}}
    <h6 class="fw-bold mt-4">Kontak Pendaftar</h6>
    <div class="row">
      {{-- Nomor WA --}}
      <div class="col-md-6 mb-3">
        <label class="form-label">No. WhatsApp</label>
        <input type="text" name="nomor_wa" class="form-control @error('nomor_wa') is-invalid @enderror"
          value="{{ old('nomor_wa') }}">
        @error('nomor_wa')
          <div class="invalid-feedback">{{ $message }}</div>
        @enderror
      </div>

      {{-- Nomor WA Ortu --}}
      <div class="col-md-6 mb-3">
        <label class="form-label">No. WhatsApp Orang Tua</label>
        <input type="text" name="nomor_wa_ortu" class="form-control @error('nomor_wa_ortu') is-invalid @enderror"
          value="{{ old('nomor_wa_ortu') }}">
        @error('nomor_wa_ortu')
          <div class="invalid-feedback">{{ $message }}</div>
        @enderror
      </div>

      {{-- Email --}}
      <div class="col-md-12 mb-3">
        <label class="form-label">Email</label>
        <input type="email" name="email" class="form-control @error('email') is-invalid @enderror"
          value="{{ old('email') }}">
        @error('email')
          <div class="invalid-feedback">{{ $message }}</div>
        @enderror
      </div>
    </div>

    {{-- Data Sekolah Asal --}}
    <h6 class="fw-bold mt-4">Data Sekolah Asal</h6>
    <div class="row">
      {{-- Asal SMP --}}
      <div class="col-md-8 mb-3">
        <label class="form-label">Asal SMP</label>
        <input type="text" name="asal_smp" class="form-control @error('asal_smp') is-invalid @enderror"
          value="{{ old('asal_smp') }}">
        @error('asal_smp')
          <div class="invalid-feedback">{{ $message }}</div>
        @enderror
      </div>

      {{-- Kelas Diminati --}}
      <div class="col-md-4 mb-3">
        <label class="form-label">Kelas Diminati</label>
        <select name="kelas_diminati" class="form-select @error('kelas_diminati') is-invalid @enderror">
          <option value="">-- Pilih --</option>
          <option value="plus" {{ old('kelas_diminati') == 'plus' ? 'selected' : '' }}>Plus</option>
          <option value="reguler" {{ old('kelas_diminati') == 'reguler' ? 'selected' : '' }}>Reguler</option>
        </select>
        @error('kelas_diminati')
          <div class="invalid-feedback">{{ $message }}</div>
        @enderror
      </div>

      {{-- Pas Foto --}}
      <div class="col-md-12 mb-3">
        <label class="form-label">Pas Foto SMP</label>
        <input type="file" name="pas_foto_smp" class="form-control @error('pas_foto_smp') is-invalid @enderror">
        @error('pas_foto_smp')
          <div class="invalid-feedback">{{ $message }}</div>
        @enderror
      </div>
    </div>

    <h6 class="fw-bold mt-4">Data Sekolah Asal</h6>
    <div class="row">
      {{-- Nama Pemilik Rekening --}}
      <div class="col-md-6 mb-3">
        <label class="form-label">Nama Pemilik Rekening</label>
        <input type="text" name="nama_pemilik_rekening"
          class="form-control @error('nama_pemilik_rekening') is-invalid @enderror"
          value="{{ old('nama_pemilik_rekening') }}">

        @error('nama_pemilik_rekening')
          <div class="invalid-feedback">{{ $message }}</div>
        @enderror
      </div>

      {{-- Nomor Rekening --}}
      <div class="col-md-6 mb-3">
        <label class="form-label">Nomor Rekening</label>
        <input type="text" name="nomor_rekening" class="form-control @error('nomor_rekening') is-invalid @enderror"
          value="{{ old('nomor_rekening') }}">

        @error('nomor_rekening')
          <div class="invalid-feedback">{{ $message }}</div>
        @enderror
      </div>

      {{-- Bukti Pembayaran --}}
      <div class="col-md-12 mb-3">
        <label class="form-label">Bukti Pembayaran</label>
        <input type="file" name="bukti_pembayaran"
          class="form-control @error('bukti_pembayaran') is-invalid @enderror" accept="image/jpeg,image/png">

        <small class="text-muted">
          Upload bukti transfer (JPG / PNG, max 2MB)
        </small>

        @error('bukti_pembayaran')
          <div class="invalid-feedback">{{ $message }}</div>
        @enderror
      </div>
    </div>

    {{-- Submit Formulir --}}
    <div class="d-grid mt-4">
      <button type="submit" class="btn btn-primary btn-lg">
        Kirim Formulir
      </button>
    </div>
  </form>

  {{-- SweetAlert Show --}}
  @if (session('success'))
    <script>
      Swal.fire({
        icon: 'success',
        title: 'Berhasil!',
        text: "{{ session('success') }}",
        confirmButtonText: 'OK'
      });
    </script>
  @endif
@endsection
