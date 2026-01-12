<!DOCTYPE html>
<html lang="id">

<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>{{ $title ?? 'Pendaftaran Siswa Baru' }}</title>

  {{-- Style CSS --}}
  <style>
    .bg-brown {
      background-color: #8b5a2b;
    }
  </style>

  {{-- Bootstrap CSS --}}
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet">

  {{-- SweetAlert2 --}}
  <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
</head>


<body class="bg-light">
  {{-- Wrapper --}}
  <div class="container align-items-center justify-content-center p-4">
    <div class="card shadow-sm mb-4">
      <div class="card-body">
        <div class="bg-brown text-white p-3 rounded mb-3 text-center">
          {{-- Title --}}
          <h4 class="text-center fw-bold mb-1">Formulir PSB SMA Gembala Baik Pontianak
          </h4>
          {{-- Subtitle --}}
          <p class="text-center text-white">
            {{ $subtitle ?? '' }}
          </p>
        </div>
        {{-- Information --}}
        <div class="">
          <p class="text-muted">
            GELOMBANG I
            <br>
            Pendaftaran dibuka mulai tanggal 1 Oktober - 12 Desember 2025
            <br>
            <br>
            GELOMBANG II
            <br>
            Pendaftaran dibuka mulai tanggal 5 Januari 2026 sampai kuota terpenuhi
            <br>
            <br>
            Biaya PPDB ditransfer ke:
            <br>
            Bank MANDIRI No. 146-00-2182200-7 a.n. YAYASAN PENDIDIKAN GEMBALA BAIK
            <br>
            (WAJIB menuliskan nama peserta didik pada berita transaksi pembayaran biaya pendaftaran)
          </p>
        </div>
      </div>
    </div>
    <div class="card shadow-sm">
      <div class="card-body p-4">

        {{-- Content Register --}}
        @yield('content')

      </div>
    </div>
  </div>
  {{-- Bootstrap JS --}}
  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js"></script>

  {{-- Sweet Alert --}}
  <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

</body>

</html>
