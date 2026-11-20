<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="utf-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
    <meta name="description" content="Sistem Informasi Pengelolaan Keuangan Koperasi — Master COA, Pinjaman, Akuntansi, Laporan Keuangan, Rincian SHU, dan Bendahara.">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>{{ config('app.name', 'E-Koperasi') }} — Sistem Keuangan Koperasi</title>
    <link rel="icon" type="image/png" href="{{ asset('assets/img/logo-koperasi.png') }}">

    <!-- Fonts & Ikon (aset SB Admin 2) -->
    <link href="{{ asset('assets/vendor/fontawesome-free/css/all.min.css') }}" rel="stylesheet" type="text/css">
    <link href="https://fonts.googleapis.com/css?family=Nunito:400,600,700,800,900&display=swap" rel="stylesheet">

    <!-- Core SB Admin 2 + Stylesheet khusus landing (scoped) -->
    <link href="{{ asset('assets/css/sb-admin-2.min.css') }}" rel="stylesheet">
    <link href="{{ asset('css/landing-koperasi.css') }}" rel="stylesheet">
</head>

<body class="landing-body" id="page-top">

    {{-- ============================================================
         1. NAVBAR (Sticky Adaptive)
         ============================================================ --}}
    <nav class="navbar navbar-expand-lg navbar-dark fixed-top landing-navbar" id="mainNav">
        <div class="container">
            <a class="navbar-brand d-flex align-items-center js-scroll-link" href="#page-top">
                <span class="brand-icon-wrap mr-2"><i class="fas fa-landmark" aria-hidden="true"></i></span>
                <span>{{ config('app.name', 'E-Koperasi') }}</span>
            </a>
            <button class="navbar-toggler" type="button" data-toggle="collapse" data-target="#navbarLanding"
                aria-controls="navbarLanding" aria-expanded="false" aria-label="Buka menu navigasi">
                <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse" id="navbarLanding">
                <ul class="navbar-nav ml-auto align-items-lg-center">
                    <li class="nav-item"><a class="nav-link js-scroll-link" href="#fitur-unggulan">Menu Unggulan</a></li>
                    <li class="nav-item"><a class="nav-link js-scroll-link" href="#eksplorasi-modul">Rincian Modul</a></li>
                    <li class="nav-item"><a class="nav-link js-scroll-link" href="#alur-integrasi">Alur Sistem</a></li>
                    <li class="nav-item ml-lg-3 mt-2 mt-lg-0">
                        <a class="btn btn-light btn-sm text-primary px-3 btn-nav-login js-focus-login" href="#login-card">
                            <i class="fas fa-sign-in-alt mr-1" aria-hidden="true"></i> Masuk Sistem
                        </a>
                    </li>
                </ul>
            </div>
        </div>
    </nav>

    {{-- ============================================================
         2. HERO + FORM LOGIN (Above the Fold)
         ============================================================ --}}
    <header class="hero-section">
        <div class="container">
            <div class="row align-items-center">

                {{-- Kolom Kiri: Proposisi Nilai --}}
                <div class="col-lg-7 mb-5 mb-lg-0 pr-lg-5">
                    <span class="hero-eyebrow">Portal Sistem Keuangan Koperasi</span>
                    <h1 class="hero-title">Kelola Data Keuangan Koperasi Secara Akurat, Transparan, dan Terintegrasi</h1>
                    <p class="hero-subtitle">
                        Satu platform terpadu untuk pencatatan Master COA, manajemen siklus Pinjaman, pembukuan
                        Akuntansi &amp; Rincian SHU, hingga arus kas Bendahara secara real-time.
                    </p>

                    {{-- Hero Highlights --}}
                    <div class="row hero-highlights">
                        <div class="col-sm-6 mb-3">
                            <div class="hero-highlight-item">
                                <span class="hero-highlight-icon"><i class="fas fa-sitemap" aria-hidden="true"></i></span>
                                <div>
                                    <p class="hero-highlight-title">Master COA</p>
                                    <p class="hero-highlight-text text-white-80">Struktur kode akun standar koperasi yang rapi.</p>
                                </div>
                            </div>
                        </div>
                        <div class="col-sm-6 mb-3">
                            <div class="hero-highlight-item">
                                <span class="hero-highlight-icon"><i class="fas fa-hand-holding-usd" aria-hidden="true"></i></span>
                                <div>
                                    <p class="hero-highlight-title">Siklus Pinjaman</p>
                                    <p class="hero-highlight-text text-white-80">Pengajuan, pencairan, dan pembayaran angsuran.</p>
                                </div>
                            </div>
                        </div>
                        <div class="col-sm-6 mb-3">
                            <div class="hero-highlight-item">
                                <span class="hero-highlight-icon"><i class="fas fa-balance-scale" aria-hidden="true"></i></span>
                                <div>
                                    <p class="hero-highlight-title">Akuntansi &amp; SHU</p>
                                    <p class="hero-highlight-text text-white-80">Jurnal, buku besar, neraca, laba rugi &amp; rincian SHU.</p>
                                </div>
                            </div>
                        </div>
                        <div class="col-sm-6 mb-3">
                            <div class="hero-highlight-item">
                                <span class="hero-highlight-icon"><i class="fas fa-wallet" aria-hidden="true"></i></span>
                                <div>
                                    <p class="hero-highlight-title">Kas Bendahara</p>
                                    <p class="hero-highlight-text text-white-80">Kendali penuh pemasukan dan pengeluaran dana.</p>
                                </div>
                            </div>
                        </div>
                    </div>

                    {{-- Hero Meta Strip --}}
                    <div class="hero-meta-strip text-white-80">
                        <span class="hero-meta-item"><i class="fas fa-check-circle text-success-soft" aria-hidden="true"></i> Pembukuan Berbasis Double-Entry</span>
                        <span class="hero-meta-item"><i class="fas fa-check-circle text-success-soft" aria-hidden="true"></i> Sinkronisasi Otomatis ke Jurnal</span>
                        <span class="hero-meta-item"><i class="fas fa-check-circle text-success-soft" aria-hidden="true"></i> Siap Audit &amp; RAT Tahunan</span>
                    </div>
                </div>

                {{-- Kolom Kanan: Kartu Login --}}
                <div class="col-lg-5" id="login-card">
                    <div class="card border-0 shadow-lg login-card-wrapper">
                        <div class="card-body p-4 p-md-5">
                            <div class="text-center mb-4">
                                <span class="login-emblem mb-3"><i class="fas fa-chart-area" aria-hidden="true"></i></span>
                                <h2 class="login-title mb-1">Masuk ke Dashboard</h2>
                                <p class="small text-gray-600 mb-0">Silakan masuk menggunakan email dan kata sandi terdaftar.</p>
                            </div>

                            {{-- Alert Feedback --}}
                            @if (session('status'))
                                <div class="alert alert-success alert-dismissible fade show small" role="alert">
                                    {{ session('status') }}
                                    <button type="button" class="close" data-dismiss="alert" aria-label="Tutup pemberitahuan">
                                        <span aria-hidden="true">&times;</span>
                                    </button>
                                </div>
                            @endif

                            @if (session('error'))
                                <div class="alert alert-danger alert-dismissible fade show small" role="alert">
                                    {{ session('error') }}
                                    <button type="button" class="close" data-dismiss="alert" aria-label="Tutup pemberitahuan">
                                        <span aria-hidden="true">&times;</span>
                                    </button>
                                </div>
                            @endif

                            <form method="POST" action="{{ route('login.attempt') }}" id="loginForm" novalidate>
                                @csrf
                                <input type="hidden" name="recaptcha_token" id="recaptcha_token">

                                {{-- Email --}}
                                <div class="form-group">
                                    <label for="email">Alamat Email</label>
                                    <div class="input-group input-group-clean">
                                        <div class="input-group-prepend">
                                            <span class="input-group-text"><i class="fas fa-envelope" aria-hidden="true"></i></span>
                                        </div>
                                        <input type="email" id="email" name="email"
                                            class="form-control @error('email') is-invalid @enderror"
                                            value="{{ old('email') }}" placeholder="Masukkan alamat email"
                                            autocomplete="email" required autofocus>
                                        @error('email')
                                            <span class="invalid-feedback" role="alert">{{ $message }}</span>
                                        @enderror
                                    </div>
                                </div>

                                {{-- Kata Sandi --}}
                                <div class="form-group">
                                    <div class="d-flex justify-content-between align-items-center">
                                        <label for="password">Kata Sandi</label>
                                        @if (Route::has('password.request'))
                                            <a class="small mb-2" href="{{ route('password.request') }}">Lupa kata sandi?</a>
                                        @endif
                                    </div>
                                    <div class="input-group input-group-clean">
                                        <div class="input-group-prepend">
                                            <span class="input-group-text"><i class="fas fa-key" aria-hidden="true"></i></span>
                                        </div>
                                        <input type="password" id="password" name="password"
                                            class="form-control @error('password') is-invalid @enderror"
                                            placeholder="Masukkan kata sandi" autocomplete="current-password" required>
                                        <div class="input-group-append">
                                            <button type="button" class="btn toggle-password" id="togglePasswordBtn"
                                                aria-label="Tampilkan kata sandi" aria-pressed="false">
                                                <i class="fas fa-eye" id="togglePasswordIcon" aria-hidden="true"></i>
                                            </button>
                                        </div>
                                    </div>
                                    @error('password')
                                        <span class="invalid-feedback d-block" role="alert">{{ $message }}</span>
                                    @enderror
                                </div>

                                {{-- Remember Me --}}
                                {{-- <div class="form-group">
                                    <div class="custom-control custom-checkbox small">
                                        <input type="checkbox" class="custom-control-input" id="remember" name="remember"
                                            value="1" {{ old('remember') ? 'checked' : '' }}>
                                        <label class="custom-control-label font-weight-normal" for="remember">Ingat sesi saya di perangkat ini</label>
                                    </div>
                                </div> --}}

                                <button type="submit" class="btn btn-primary btn-block font-weight-bold py-2 shadow-sm btn-login-submit"
                                    id="btnLoginSubmit">
                                    <i class="fas fa-sign-in-alt mr-1" aria-hidden="true"></i> Masuk ke Dashboard
                                </button>
                            </form>

                            <hr>
                            <p class="text-center text-gray-600 login-footnote mb-0">
                                Akses khusus pengurus, akuntan, dan bendahara koperasi.<br>
                                Hubungi Administrator bila terkendala login.
                            </p>
                        </div>
                    </div>
                </div>

            </div>
        </div>
    </header>

    {{-- ============================================================
         3. SECTION 1 — EMPAT MENU UNGGULAN
         ============================================================ --}}
    <section class="landing-section bg-light-surface" id="fitur-unggulan">
        <div class="container">
            <div class="text-center mb-5">
                <span class="section-label">Menu Unggulan Aplikasi</span>
                <h2 class="section-heading mb-3">Empat Pilar Utama Pengelolaan Keuangan Koperasi</h2>
                <p class="section-subtitle mb-0">
                    Dirancang khusus untuk kebutuhan operasional koperasi simpan pinjam maupun serba usaha, memastikan
                    setiap transaksi tercatat rapi hingga pelaporan akhir tahun.
                </p>
            </div>

            <div class="row">
                {{-- Master COA --}}
                <div class="col-md-6 col-lg-3 mb-4">
                    <div class="card feature-card border-0 shadow-sm h-100">
                        <div class="card-body p-4 d-flex flex-column">
                            <span class="feature-icon-box icon-primary mb-3"><i class="fas fa-sitemap" aria-hidden="true"></i></span>
                            <h3 class="feature-title mb-2">Master COA</h3>
                            <p class="small mb-3">Pengelolaan daftar kode akun (Chart of Accounts) terstruktur sebagai dasar pencatatan seluruh transaksi keuangan koperasi.</p>
                            <ul class="list-unstyled small text-gray-700 mt-auto mb-0 feature-list">
                                <li><i class="fas fa-check text-primary" aria-hidden="true"></i> Klasifikasi Aktiva, Kewajiban &amp; Ekuitas</li>
                                <li><i class="fas fa-check text-primary" aria-hidden="true"></i> Akun Pendapatan &amp; Beban Operasional</li>
                                <li><i class="fas fa-check text-primary" aria-hidden="true"></i> Pemetaan Otomatis ke Transaksi</li>
                            </ul>
                        </div>
                    </div>
                </div>

                {{-- Pinjaman --}}
                <div class="col-md-6 col-lg-3 mb-4">
                    <div class="card feature-card border-0 shadow-sm h-100">
                        <div class="card-body p-4 d-flex flex-column">
                            <span class="feature-icon-box icon-success mb-3"><i class="fas fa-hand-holding-usd" aria-hidden="true"></i></span>
                            <h3 class="feature-title mb-2">Pinjaman</h3>
                            <p class="small mb-3">Pantau seluruh alur kredit anggota secara tertib, mulai dari berkas pengajuan hingga pelunasan angsuran berkala.</p>
                            <ul class="list-unstyled small text-gray-700 mt-auto mb-0 feature-list">
                                <li><i class="fas fa-check text-success" aria-hidden="true"></i> Pengajuan &amp; Verifikasi Pinjaman</li>
                                <li><i class="fas fa-check text-success" aria-hidden="true"></i> Pencairan Dana &amp; Jadwal Tenor</li>
                                <li><i class="fas fa-check text-success" aria-hidden="true"></i> Pembayaran Pokok, Jasa &amp; Saldo Sisa</li>
                            </ul>
                        </div>
                    </div>
                </div>

                {{-- Akuntansi --}}
                <div class="col-md-6 col-lg-3 mb-4">
                    <div class="card feature-card border-0 shadow-sm h-100">
                        <div class="card-body p-4 d-flex flex-column">
                            <span class="feature-icon-box icon-info mb-3"><i class="fas fa-balance-scale" aria-hidden="true"></i></span>
                            <h3 class="feature-title mb-2">Akuntansi</h3>
                            <p class="small mb-3">Penyusunan laporan keuangan sesuai standar akuntansi koperasi secara otomatis tanpa rekap manual berulang.</p>
                            <ul class="list-unstyled small text-gray-700 mt-auto mb-0 feature-list">
                                <li><i class="fas fa-check text-info" aria-hidden="true"></i> Jurnal Transaksi &amp; Buku Besar</li>
                                <li><i class="fas fa-check text-info" aria-hidden="true"></i> Laporan Neraca &amp; Laba Rugi (PHU)</li>
                                <li><i class="fas fa-check text-info" aria-hidden="true"></i> Perhitungan Rincian SHU Anggota</li>
                            </ul>
                        </div>
                    </div>
                </div>

                {{-- Bendahara --}}
                <div class="col-md-6 col-lg-3 mb-4">
                    <div class="card feature-card border-0 shadow-sm h-100">
                        <div class="card-body p-4 d-flex flex-column">
                            <span class="feature-icon-box icon-warning mb-3"><i class="fas fa-wallet" aria-hidden="true"></i></span>
                            <h3 class="feature-title mb-2">Bendahara</h3>
                            <p class="small mb-3">Kontrol arus kas harian masuk dan keluar secara transparan, lengkap dengan kategori pos kas dan bukti transaksi.</p>
                            <ul class="list-unstyled small text-gray-700 mt-auto mb-0 feature-list">
                                <li><i class="fas fa-check text-warning" aria-hidden="true"></i> Pencatatan Data Pemasukan Kas</li>
                                <li><i class="fas fa-check text-warning" aria-hidden="true"></i> Pencatatan Data Pengeluaran Dana</li>
                                <li><i class="fas fa-check text-warning" aria-hidden="true"></i> Rekap Mutasi &amp; Posisi Kas Harian</li>
                            </ul>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    {{-- ============================================================
         4. SECTION 2 — EKSPLORASI MODUL INTERAKTIF (Tabs)
         ============================================================ --}}
    <section class="landing-section" id="eksplorasi-modul">
        <div class="container">
            <div class="text-center mb-4">
                <span class="section-label">Eksplorasi Modul</span>
                <h2 class="section-heading mb-0">Lihat Kemampuan Setiap Menu Sebelum Masuk</h2>
            </div>

            <ul class="nav nav-pills justify-content-center module-tabs mb-4" id="moduleTab" role="tablist">
                <li class="nav-item" role="presentation">
                    <a class="nav-link active" id="tab-coa" data-toggle="pill" href="#pane-coa" role="tab"
                        aria-controls="pane-coa" aria-selected="true"><i class="fas fa-sitemap" aria-hidden="true"></i>Master COA</a>
                </li>
                <li class="nav-item" role="presentation">
                    <a class="nav-link" id="tab-pinjaman" data-toggle="pill" href="#pane-pinjaman" role="tab"
                        aria-controls="pane-pinjaman" aria-selected="false"><i class="fas fa-hand-holding-usd" aria-hidden="true"></i>Pinjaman</a>
                </li>
                <li class="nav-item" role="presentation">
                    <a class="nav-link" id="tab-akuntansi" data-toggle="pill" href="#pane-akuntansi" role="tab"
                        aria-controls="pane-akuntansi" aria-selected="false"><i class="fas fa-balance-scale" aria-hidden="true"></i>Akuntansi &amp; SHU</a>
                </li>
                <li class="nav-item" role="presentation">
                    <a class="nav-link" id="tab-bendahara" data-toggle="pill" href="#pane-bendahara" role="tab"
                        aria-controls="pane-bendahara" aria-selected="false"><i class="fas fa-wallet" aria-hidden="true"></i>Bendahara</a>
                </li>
            </ul>

            <div class="tab-content" id="moduleTabContent">

                {{-- Tab 1: Master COA --}}
                <div class="tab-pane fade show active" id="pane-coa" role="tabpanel" aria-labelledby="tab-coa">
                    <div class="card border-0 shadow-sm module-detail-card">
                        <div class="card-body p-4 p-lg-5">
                            <div class="row align-items-center">
                                <div class="col-lg-5 mb-4 mb-lg-0">
                                    <h3 class="module-title mb-3">Master COA (Chart of Accounts)</h3>
                                    <p>Susun kode akun koperasi secara hierarkis untuk memastikan setiap transaksi pinjaman, simpanan, maupun pengeluaran bendahara masuk ke pos pembukuan yang tepat.</p>
                                    <ul class="list-unstyled module-points small mb-0">
                                        <li><i class="fas fa-check-circle text-primary" aria-hidden="true"></i> Penomoran akun terstruktur (1-xxxx s/d 5-xxxx)</li>
                                        <li><i class="fas fa-check-circle text-primary" aria-hidden="true"></i> Penentuan saldo normal (Debit / Kredit) &amp; kategori laporan</li>
                                        <li><i class="fas fa-check-circle text-primary" aria-hidden="true"></i> Validasi proteksi akun agar riwayat jurnal tetap terjaga</li>
                                    </ul>
                                </div>
                                <div class="col-lg-7">
                                    <div class="table-responsive rounded border">
                                        <table class="table table-sm table-hover mb-0 small">
                                            <thead>
                                                <tr>
                                                    <th scope="col" class="pl-3">Kode Akun</th>
                                                    <th scope="col">Nama Akun</th>
                                                    <th scope="col">Kategori</th>
                                                    <th scope="col" class="text-center pr-3">Saldo Normal</th>
                                                </tr>
                                            </thead>
                                            <tbody>
                                                <tr>
                                                    <td class="pl-3 font-weight-bold">1-1101</td>
                                                    <td>Kas Operasional Bendahara</td>
                                                    <td>Aktiva Lancar</td>
                                                    <td class="text-center pr-3"><span class="badge badge-primary">Debit</span></td>
                                                </tr>
                                                <tr>
                                                    <td class="pl-3 font-weight-bold">1-1201</td>
                                                    <td>Piutang Pinjaman Anggota</td>
                                                    <td>Aktiva Lancar</td>
                                                    <td class="text-center pr-3"><span class="badge badge-primary">Debit</span></td>
                                                </tr>
                                                <tr>
                                                    <td class="pl-3 font-weight-bold">3-1101</td>
                                                    <td>Simpanan Pokok &amp; Wajib</td>
                                                    <td>Ekuitas</td>
                                                    <td class="text-center pr-3"><span class="badge badge-success">Kredit</span></td>
                                                </tr>
                                                <tr>
                                                    <td class="pl-3 font-weight-bold">4-1101</td>
                                                    <td>Pendapatan Jasa Pinjaman</td>
                                                    <td>Pendapatan</td>
                                                    <td class="text-center pr-3"><span class="badge badge-success">Kredit</span></td>
                                                </tr>
                                            </tbody>
                                        </table>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                {{-- Tab 2: Pinjaman --}}
                <div class="tab-pane fade" id="pane-pinjaman" role="tabpanel" aria-labelledby="tab-pinjaman">
                    <div class="card border-0 shadow-sm module-detail-card">
                        <div class="card-body p-4 p-lg-5">
                            <div class="row align-items-center">
                                <div class="col-lg-5 mb-4 mb-lg-0">
                                    <h3 class="module-title mb-3">Manajemen Pinjaman Anggota</h3>
                                    <p>Kelola siklus pinjaman dari hulu ke hilir dengan jejak persetujuan yang jelas, perhitungan angsuran otomatis, serta pemantauan status pelunasan.</p>
                                    <ul class="list-unstyled module-points small mb-0">
                                        <li><i class="fas fa-check-circle text-success" aria-hidden="true"></i> <span><strong>Pengajuan:</strong> Input nominal, tenor, jasa, dan verifikasi pengurus</span></li>
                                        <li><i class="fas fa-check-circle text-success" aria-hidden="true"></i> <span><strong>Pencairan:</strong> Realisasi dana otomatis membentuk jadwal angsuran</span></li>
                                        <li><i class="fas fa-check-circle text-success" aria-hidden="true"></i> <span><strong>Pembayaran:</strong> Pencatatan cicilan pokok, jasa, denda &amp; cetak kwitansi</span></li>
                                    </ul>
                                </div>
                                <div class="col-lg-7">
                                    <div class="table-responsive rounded border">
                                        <table class="table table-sm table-hover mb-0 small">
                                            <thead>
                                                <tr>
                                                    <th scope="col" class="pl-3">Tahap</th>
                                                    <th scope="col">Aktivitas Utama</th>
                                                    <th scope="col" class="text-center pr-3">Status Alur</th>
                                                </tr>
                                            </thead>
                                            <tbody>
                                                <tr>
                                                    <td class="pl-3 font-weight-bold text-nowrap">1. Pengajuan</td>
                                                    <td>Simulasi plafon, tenor, dan persetujuan komite pinjaman</td>
                                                    <td class="text-center pr-3"><span class="badge badge-warning">Verifikasi</span></td>
                                                </tr>
                                                <tr>
                                                    <td class="pl-3 font-weight-bold text-nowrap">2. Pencairan</td>
                                                    <td>Transfer / kas keluar &amp; pembuatan kartu angsuran otomatis</td>
                                                    <td class="text-center pr-3"><span class="badge badge-info">Tercairkan</span></td>
                                                </tr>
                                                <tr>
                                                    <td class="pl-3 font-weight-bold text-nowrap">3. Pembayaran</td>
                                                    <td>Setoran angsuran berkala, pemisahan pokok &amp; jasa pinjaman</td>
                                                    <td class="text-center pr-3"><span class="badge badge-success">Terbukukan</span></td>
                                                </tr>
                                            </tbody>
                                        </table>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                {{-- Tab 3: Akuntansi & SHU --}}
                <div class="tab-pane fade" id="pane-akuntansi" role="tabpanel" aria-labelledby="tab-akuntansi">
                    <div class="card border-0 shadow-sm module-detail-card">
                        <div class="card-body p-4 p-lg-5">
                            <div class="row align-items-center">
                                <div class="col-lg-5 mb-4 mb-lg-0">
                                    <h3 class="module-title mb-3">Akuntansi &amp; Rincian SHU</h3>
                                    <p>Hasilkan laporan keuangan akurat kapan saja untuk rapat pengurus maupun Rapat Anggota Tahunan (RAT) tanpa perlu olah spreadsheet manual.</p>
                                    <ul class="list-unstyled module-points small mb-0">
                                        <li><i class="fas fa-check-circle text-info" aria-hidden="true"></i> Jurnal Umum &amp; Posting Buku Besar per akun COA</li>
                                        <li><i class="fas fa-check-circle text-info" aria-hidden="true"></i> Laporan Neraca &amp; Laporan Laba Rugi lintas periode</li>
                                        <li><i class="fas fa-check-circle text-info" aria-hidden="true"></i> Rincian pembagian SHU (Jasa Modal &amp; Jasa Usaha Anggota)</li>
                                    </ul>
                                </div>
                                <div class="col-lg-7">
                                    <div class="row">
                                        <div class="col-sm-6 mb-3">
                                            <div class="p-3 rounded border bg-light-surface h-100">
                                                <h4 class="module-report-title"><i class="fas fa-book text-info mr-2" aria-hidden="true"></i>Jurnal &amp; Buku Besar</h4>
                                                <p class="small mb-0">Rekam transaksi debit-kredit seimbang &amp; mutasi saldo tiap akun.</p>
                                            </div>
                                        </div>
                                        <div class="col-sm-6 mb-3">
                                            <div class="p-3 rounded border bg-light-surface h-100">
                                                <h4 class="module-report-title"><i class="fas fa-balance-scale text-info mr-2" aria-hidden="true"></i>Laporan Neraca</h4>
                                                <p class="small mb-0">Posisi Aktiva, Kewajiban, dan Ekuitas koperasi secara real-time.</p>
                                            </div>
                                        </div>
                                        <div class="col-sm-6 mb-3 mb-sm-0">
                                            <div class="p-3 rounded border bg-light-surface h-100">
                                                <h4 class="module-report-title"><i class="fas fa-chart-line text-info mr-2" aria-hidden="true"></i>Laporan Laba Rugi</h4>
                                                <p class="small mb-0">Perhitungan Hasil Usaha (Pendapatan dikurangi Beban periode).</p>
                                            </div>
                                        </div>
                                        <div class="col-sm-6">
                                            <div class="p-3 rounded border bg-light-surface h-100">
                                                <h4 class="module-report-title"><i class="fas fa-users text-info mr-2" aria-hidden="true"></i>Rincian SHU</h4>
                                                <p class="small mb-0">Distribusi Sisa Hasil Usaha transparan berdasarkan kontribusi anggota.</p>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                {{-- Tab 4: Bendahara --}}
                <div class="tab-pane fade" id="pane-bendahara" role="tabpanel" aria-labelledby="tab-bendahara">
                    <div class="card border-0 shadow-sm module-detail-card">
                        <div class="card-body p-4 p-lg-5">
                            <div class="row align-items-center">
                                <div class="col-lg-5 mb-4 mb-lg-0">
                                    <h3 class="module-title mb-3">Bendahara (Pemasukan &amp; Pengeluaran)</h3>
                                    <p>Catat setiap transaksi kas masuk dan kas keluar operasional harian dengan cepat, terklasifikasi, dan langsung terhubung ke jurnal akuntansi.</p>
                                    <ul class="list-unstyled module-points small mb-0">
                                        <li><i class="fas fa-check-circle text-warning" aria-hidden="true"></i> Pencatatan data pemasukan (simpanan, administrasi, pendapatan lain)</li>
                                        <li><i class="fas fa-check-circle text-warning" aria-hidden="true"></i> Pencatatan data pengeluaran (biaya operasional, honor, inventaris)</li>
                                        <li><i class="fas fa-check-circle text-warning" aria-hidden="true"></i> Pemantauan saldo kas tunai &amp; bank harian secara akurat</li>
                                    </ul>
                                </div>
                                <div class="col-lg-7">
                                    <div class="table-responsive rounded border">
                                        <table class="table table-sm table-hover mb-0 small">
                                            <thead>
                                                <tr>
                                                    <th scope="col" class="pl-3">Jenis Kas</th>
                                                    <th scope="col">Contoh Transaksi</th>
                                                    <th scope="col" class="text-center pr-3">Dampak Saldo</th>
                                                </tr>
                                            </thead>
                                            <tbody>
                                                <tr>
                                                    <td class="pl-3 font-weight-bold">Pemasukan</td>
                                                    <td>Setoran simpanan anggota &amp; penerimaan angsuran</td>
                                                    <td class="text-center pr-3"><span class="badge badge-success">+ Kas Bertambah</span></td>
                                                </tr>
                                                <tr>
                                                    <td class="pl-3 font-weight-bold">Pengeluaran</td>
                                                    <td>Pencairan pinjaman &amp; biaya operasional kantor</td>
                                                    <td class="text-center pr-3"><span class="badge badge-danger">- Kas Berkurang</span></td>
                                                </tr>
                                                <tr>
                                                    <td class="pl-3 font-weight-bold">Rekonsiliasi</td>
                                                    <td>Pencocokan saldo akhir bendahara dengan Buku Besar</td>
                                                    <td class="text-center pr-3"><span class="badge badge-info">Tersinkronisasi</span></td>
                                                </tr>
                                            </tbody>
                                        </table>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

            </div>
        </div>
    </section>

    {{-- ============================================================
         5. SECTION 3 — ALUR INTEGRASI 3 LANGKAH
         ============================================================ --}}
    <section class="landing-section bg-light-surface" id="alur-integrasi">
        <div class="container">
            <div class="text-center mb-5">
                <span class="section-label">Alur Kerja Terintegrasi</span>
                <h2 class="section-heading mb-0">Dari Input Transaksi Hingga Laporan SHU Dalam 3 Langkah</h2>
            </div>
            <div class="row text-center">
                <div class="col-md-4 mb-4 mb-md-0">
                    <div class="step-card px-3">
                        <div class="step-number mx-auto mb-3">01</div>
                        <h3 class="h6 font-weight-bold text-gray-900">Tetapkan Master COA</h3>
                        <p class="small text-gray-600 mb-0">Konfigurasi daftar kode akun koperasi satu kali sebagai referensi seluruh jurnal otomatis.</p>
                    </div>
                </div>
                <div class="col-md-4 mb-4 mb-md-0">
                    <div class="step-card px-3">
                        <div class="step-number mx-auto mb-3">02</div>
                        <h3 class="h6 font-weight-bold text-gray-900">Catat Pinjaman &amp; Kas Bendahara</h3>
                        <p class="small text-gray-600 mb-0">Petugas mencatat pengajuan, pencairan, pembayaran pinjaman, serta pemasukan dan pengeluaran harian.</p>
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="step-card px-3">
                        <div class="step-number mx-auto mb-3">03</div>
                        <h3 class="h6 font-weight-bold text-gray-900">Laporan Akuntansi &amp; SHU Siap</h3>
                        <p class="small text-gray-600 mb-0">Jurnal, Buku Besar, Neraca, Laba Rugi, dan Rincian SHU tersusun otomatis dan siap dicetak.</p>
                    </div>
                </div>
            </div>
        </div>
    </section>

    {{-- ============================================================
         6. FOOTER
         ============================================================ --}}
    <footer class="landing-footer text-white py-4">
        <div class="container">
            <div class="row align-items-center">
                <div class="col-md-6 text-center text-md-left mb-3 mb-md-0">
                    <div class="landing-footer-brand d-flex align-items-center justify-content-center justify-content-md-start mb-1">
                        <i class="fas fa-landmark mr-2" aria-hidden="true"></i>{{ config('app.name', 'E-Koperasi') }}
                    </div>
                    <small class="text-white-75">&copy; {{ date('Y') }} Sistem Informasi Pengelolaan Keuangan Koperasi - CMSTH. Seluruh hak cipta dilindungi.</small>
                </div>
                <div class="col-md-6 text-center text-md-right">
                    <a href="#login-card" class="btn btn-sm btn-outline-light js-focus-login">
                        <i class="fas fa-arrow-up mr-1" aria-hidden="true"></i> Kembali ke Form Login
                    </a>
                </div>
            </div>
        </div>
    </footer>

    {{-- ============================================================
         7. SCRIPTS (jQuery + Bootstrap 4 bawaan SB Admin 2)
         ============================================================ --}}
    <script src="{{ asset('assets/vendor/jquery/jquery.min.js') }}"></script>
    <script src="{{ asset('assets/vendor/bootstrap/js/bootstrap.bundle.min.js') }}"></script>
    <script src="{{ asset('assets/vendor/jquery-easing/jquery.easing.min.js') }}"></script>

    @if (config('services.recaptcha.enabled'))
        <script src="https://www.google.com/recaptcha/api.js?render={{ config('services.recaptcha.site_key') }}"></script>
    @endif

    <script>
        (function ($) {
            'use strict';

            var $nav = $('#mainNav');
            var NAV_OFFSET = 80;
            var recaptchaEnabled = @json((bool) config('services.recaptcha.enabled'));
            var recaptchaSiteKey = @json((string) config('services.recaptcha.site_key'));

            // Navbar adaptif saat scroll
            function toggleNavbar() {
                $nav.toggleClass('navbar-scrolled', $(window).scrollTop() > 36);
            }
            toggleNavbar();
            $(window).on('scroll', toggleNavbar);

            // Smooth scroll + fokus ke form login
            $('.js-scroll-link, .js-focus-login').on('click', function (e) {
                var target = $(this).attr('href');
                if (!target || target.charAt(0) !== '#' || !$(target).length) {
                    return;
                }
                e.preventDefault();

                var focusLogin = $(this).hasClass('js-focus-login');
                var top = target === '#page-top' ? 0 : Math.max($(target).offset().top - NAV_OFFSET, 0);

                $('html, body').stop().animate({ scrollTop: top }, 500, 'easeInOutExpo');
                $('#navbarLanding').collapse('hide');

                if (focusLogin) {
                    setTimeout(function () {
                        $('#email').trigger('focus');
                    }, 520);
                }
            });

            // Toggle tampilkan / sembunyikan kata sandi
            $('#togglePasswordBtn').on('click', function () {
                var $input = $('#password');
                var show = $input.attr('type') === 'password';

                $input.attr('type', show ? 'text' : 'password');
                $('#togglePasswordIcon').toggleClass('fa-eye', !show).toggleClass('fa-eye-slash', show);
                $(this)
                    .attr('aria-label', show ? 'Sembunyikan kata sandi' : 'Tampilkan kata sandi')
                    .attr('aria-pressed', show ? 'true' : 'false');
            });

            // Pencegahan submit ganda + integrasi reCAPTCHA (opsional)
            $('#loginForm').on('submit', function (e) {
                var form = this;
                var $btn = $('#btnLoginSubmit');

                if ($btn.prop('disabled')) {
                    e.preventDefault();
                    return;
                }

                if ($.trim($('#email').val()) === '' || $('#password').val() === '') {
                    return; // biarkan server mengembalikan pesan validasi
                }

                $btn.prop('disabled', true).html(
                    '<span class="spinner-border spinner-border-sm mr-2" role="status" aria-hidden="true"></span>Memproses...'
                );

                if (recaptchaEnabled && typeof grecaptcha !== 'undefined') {
                    e.preventDefault();
                    grecaptcha.ready(function () {
                        grecaptcha.execute(recaptchaSiteKey, { action: 'login' }).then(function (token) {
                            $('#recaptcha_token').val(token);
                            form.submit();
                        });
                    });
                }
            });
        })(jQuery);
    </script>
</body>

</html>
