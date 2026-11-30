<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Monitoring Seleksi | PEMADIK</title>

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap" rel="stylesheet">

    <style>
        *,
        *::before,
        *::after {
            box-sizing: border-box;
        }

        :root {
            --blue: #0b3d9e;
            --blue2: #0a56d6;
            --text: #20212b;
            --muted: #606477;
            --soft: #8992a5;
            --border: #e1e5ee;
            --bg: #f7f6ff;
            --green: #16834a;
            --orange: #b45309;
            --red: #c52c2c;
        }

        body {
            margin: 0;
            background: var(--bg);
            color: var(--text);
            font-family: 'Inter', Arial, Helvetica, sans-serif;
        }

        .app {
            display: grid;
            grid-template-columns: 222px minmax(0, 1fr);
            min-height: 100vh;
        }

        /* ================= SIDEBAR (sama dengan dashboard lain) ================= */
        .sidebar {
            position: sticky;
            top: 0;
            display: flex;
            flex-direction: column;
            height: 100vh;
            padding: 14px 10px 18px;
            overflow: hidden;
            background: linear-gradient(180deg, #0a5be0 0%, #0050cf 100%);
            color: white;
        }

        .sidebar::before {
            content: "";
            position: absolute;
            top: 70px;
            right: -70px;
            width: 190px;
            height: 190px;
            border-radius: 50%;
            background: rgba(255, 255, 255, 0.07);
            pointer-events: none;
        }

        .sidebar::after {
            content: "";
            position: absolute;
            bottom: -60px;
            left: -60px;
            width: 300px;
            height: 300px;
            border-radius: 50%;
            background: rgba(255, 255, 255, 0.07);
            pointer-events: none;
        }

        .sidebar > * {
            position: relative;
            z-index: 1;
        }

        .brand {
            display: flex;
            align-items: center;
            gap: 10px;
            padding: 0 6px;
            margin-bottom: 22px;
        }

        .brand-logo {
            width: 40px;
            height: 56px;
            flex-shrink: 0;
            object-fit: contain;
        }

        .brand-title {
            font-size: 13px;
            font-weight: 700;
            line-height: 1.2;
        }

        .brand-sub {
            margin-top: 3px;
            color: rgba(255, 255, 255, 0.8);
            font-size: 10px;
            line-height: 1.4;
        }

        .nav {
            display: flex;
            flex-direction: column;
            gap: 6px;
        }

        .nav-link {
            display: flex;
            align-items: center;
            gap: 12px;
            padding: 11px 14px;
            border: 0;
            border-radius: 10px;
            background: none;
            color: white;
            font-family: inherit;
            font-size: 12px;
            font-weight: 600;
            text-decoration: none;
            text-align: left;
            cursor: pointer;
        }

        .nav-link svg {
            width: 16px;
            height: 16px;
            flex-shrink: 0;
        }

        .nav-link:hover {
            background: rgba(255, 255, 255, 0.12);
        }

        .nav-link.active {
            background: white;
            color: var(--blue2);
            font-weight: 700;
            box-shadow: 0 2px 6px rgba(0, 0, 0, 0.12);
        }

        .nav-bottom {
            display: flex;
            flex-direction: column;
            gap: 6px;
            margin-top: auto;
        }

        .nav-bottom form {
            margin: 0;
        }

        .nav-bottom .nav-link {
            width: 100%;
        }

        /* ================= MAIN & TOPBAR (sama dengan dashboard lain) ================= */
        .main {
            display: flex;
            flex-direction: column;
            min-width: 0;
            min-height: 100vh;
        }

        .topbar {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 12px;
            padding: 12px 28px;
            border-bottom: 1px solid #e3e8f5;
            background: linear-gradient(90deg, #fff 0%, #fff 55%, #eaf1ff 100%);
            box-shadow: 0 2px 4px rgba(25, 35, 70, 0.05);
        }

        .topbar-title {
            margin: 0;
            font-size: 15px;
            font-weight: 700;
            line-height: 1.2;
        }

        .topbar-sub {
            margin: 3px 0 0;
            color: var(--muted);
            font-size: 8px;
            font-weight: 600;
            letter-spacing: 1px;
        }

        .topbar-right {
            display: flex;
            align-items: center;
            gap: 16px;
        }

        .bell {
            display: flex;
            padding: 4px;
            border: 0;
            background: none;
            color: #4a4e63;
            cursor: pointer;
        }

        .bell svg {
            width: 17px;
            height: 17px;
        }

        .user {
            display: flex;
            align-items: center;
            gap: 10px;
        }

        .user-info {
            text-align: right;
            line-height: 1.35;
        }

        .user-name {
            font-size: 10px;
            font-weight: 700;
        }

        .user-role {
            color: var(--muted);
            font-size: 9px;
            font-weight: 500;
        }

        .avatar {
            display: flex;
            align-items: center;
            justify-content: center;
            width: 32px;
            height: 32px;
            border-radius: 50%;
            background: var(--blue2);
            color: white;
            font-size: 10px;
            font-weight: 700;
        }

        /* ================= CONTENT ================= */
        .content {
            flex: 1;
            width: 100%;
            max-width: 1250px;
            margin: 0 auto;
            padding: 24px 28px 36px;
            display: flex;
            flex-direction: column;
            gap: 16px;
        }

        .page-heading {
            display: flex;
            align-items: flex-start;
            justify-content: space-between;
            gap: 16px;
        }

        .page-heading h1 {
            margin: 0 0 6px;
            font-size: 22px;
            font-weight: 800;
        }

        .subtitle {
            color: var(--muted);
            font-size: 11px;
            line-height: 1.6;
        }

        .tag-light {
            display: inline-flex;
            align-items: center;
            padding: 6px 12px;
            border-radius: 99px;
            background: #eaf1ff;
            color: var(--blue2);
            font-size: 10px;
            font-weight: 600;
            white-space: nowrap;
        }

        /* ---------- Tab ---------- */
        .tabs {
            display: flex;
            flex-wrap: wrap;
            gap: 8px;
        }

        .tab {
            display: inline-flex;
            align-items: center;
            gap: 8px;
            padding: 8px 14px;
            border: 1px solid var(--border);
            border-radius: 99px;
            background: white;
            color: #334155;
            font-size: 11px;
            font-weight: 600;
            text-decoration: none;
        }

        .tab:hover {
            border-color: var(--blue2);
        }

        .tab .count {
            color: var(--soft);
            font-size: 10px;
            font-weight: 600;
        }

        .tab.active {
            border-color: var(--blue2);
            background: var(--blue2);
            color: white;
            font-weight: 700;
        }

        .tab.active .count {
            color: rgba(255, 255, 255, .85);
        }

        /* ---------- Filter ---------- */
        .filter-panel {
            display: grid;
            grid-template-columns: minmax(200px, 2fr) repeat(3, minmax(130px, 1fr));
            gap: 10px;
            padding: 12px;
            border: 1px solid var(--border);
            border-radius: 14px;
            background: white;
            box-shadow: 0 2px 6px rgba(25, 35, 70, .06);
        }

        .search-wrap {
            position: relative;
        }

        .search-wrap svg {
            position: absolute;
            top: 11px;
            left: 12px;
            width: 15px;
            height: 15px;
            color: #8992a5;
            pointer-events: none;
        }

        .filter-panel input,
        .filter-panel select {
            width: 100%;
            height: 36px;
            border: 1px solid var(--border);
            border-radius: 8px;
            outline: none;
            background-color: white;
            color: #334155;
            font-family: inherit;
            font-size: 11px;
        }

        .filter-panel input {
            padding: 0 12px 0 36px;
            background-color: #f4f6fa;
            border-color: #f4f6fa;
        }

        .filter-panel select {
            padding: 0 30px 0 12px;
            background-image: url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' width='14' height='14' viewBox='0 0 24 24' fill='none' stroke='%23606477' stroke-width='2' stroke-linecap='round' stroke-linejoin='round'%3E%3Cpath d='m6 9 6 6 6-6'/%3E%3C/svg%3E");
            background-repeat: no-repeat;
            background-position: right 10px center;
            appearance: none;
            -webkit-appearance: none;
            -moz-appearance: none;
            cursor: pointer;
        }

        .filter-panel input:focus,
        .filter-panel select:focus {
            border-color: var(--blue2);
            box-shadow: 0 0 0 3px rgba(10, 86, 214, .1);
        }

        /* ---------- Tabel ---------- */
        .table-card {
            padding: 20px 22px 18px;
            border: 1px solid var(--border);
            border-radius: 14px;
            background: white;
            box-shadow: 0 2px 6px rgba(25, 35, 70, .06);
            min-width: 0;
        }

        .table-head {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 12px;
            margin-bottom: 12px;
        }

        .table-head h2 {
            margin: 0;
            font-size: 13px;
            font-weight: 700;
        }

        .table-count {
            color: var(--soft);
            font-size: 10px;
        }

        .table-scroll {
            width: 100%;
            overflow-x: auto;
        }

        table {
            width: 100%;
            min-width: 720px;
            border-collapse: collapse;
        }

        thead th {
            padding: 11px 10px;
            border-bottom: 1px solid var(--border);
            color: var(--soft);
            font-size: 9px;
            font-weight: 600;
            letter-spacing: .6px;
            text-align: left;
            text-transform: uppercase;
        }

        tbody td {
            padding: 14px 10px;
            border-bottom: 1px solid #edf0f5;
            font-size: 11px;
            vertical-align: middle;
        }

        tbody tr:hover td {
            background: #f8faff;
        }

        tbody tr:last-child td {
            border-bottom: 0;
        }

        .person {
            display: flex;
            align-items: center;
            gap: 11px;
            min-width: 180px;
        }

        .initial {
            display: flex;
            align-items: center;
            justify-content: center;
            flex-shrink: 0;
            width: 30px;
            height: 30px;
            border-radius: 50%;
            background: #eef0f5;
            color: #3b4a66;
            font-size: 9px;
            font-weight: 700;
        }

        .person-name {
            font-size: 11px;
            font-weight: 700;
        }

        .person-inst {
            margin-top: 3px;
            color: var(--soft);
            font-size: 9px;
        }

        .badge {
            display: inline-flex;
            align-items: center;
            gap: 6px;
            padding: 5px 10px;
            border-radius: 99px;
            font-size: 9px;
            font-weight: 700;
            white-space: nowrap;
        }

        .badge::before {
            content: "";
            width: 5px;
            height: 5px;
            border-radius: 50%;
            background: currentColor;
        }

        .b-blue {
            background: #e8f0ff;
            color: var(--blue2);
        }

        .b-green {
            background: #e3f5eb;
            color: var(--green);
        }

        .b-orange {
            background: #fff1dc;
            color: var(--orange);
        }

        .b-red {
            background: #fdecec;
            color: var(--red);
        }

        .date {
            color: var(--muted);
            white-space: nowrap;
        }

        .empty {
            padding: 32px 12px !important;
            color: var(--soft);
            text-align: center;
        }

        /* ---------- Footer & pagination ---------- */
        .table-footer {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 12px;
            padding-top: 14px;
            margin-top: 4px;
            border-top: 1px solid #edf0f5;
            color: var(--soft);
            font-size: 10px;
        }

        .pagination {
            display: flex;
            align-items: center;
            gap: 6px;
        }

        .pagination a,
        .pagination span {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            min-width: 28px;
            height: 28px;
            padding: 0 8px;
            border-radius: 7px;
            color: #526987;
            font-size: 10px;
            font-weight: 600;
            text-decoration: none;
        }

        .pagination a:hover {
            background: #f1f5fb;
        }

        .pagination .current {
            background: var(--blue2);
            color: white;
            font-weight: 700;
        }

        .pagination .disabled {
            opacity: .4;
        }

        .pagination .dots {
            min-width: 18px;
            padding: 0;
        }

        /* ================= RESPONSIVE ================= */
        @media (max-width: 1000px) {
            .filter-panel {
                grid-template-columns: repeat(3, minmax(0, 1fr));
            }

            .search-wrap {
                grid-column: 1 / -1;
            }
        }

        @media (max-width: 900px) {
            .app {
                grid-template-columns: 1fr;
            }

            .sidebar {
                position: relative;
                height: auto;
                padding: 14px 12px;
            }

            .brand {
                margin-bottom: 14px;
            }

            .nav,
            .nav-bottom {
                flex-direction: row;
                flex-wrap: wrap;
            }

            .nav-bottom {
                margin-top: 10px;
            }

            .nav-bottom .nav-link {
                width: auto;
            }

            .topbar {
                padding: 12px 16px;
            }

            .content {
                padding: 16px;
            }
        }

        @media (max-width: 600px) {
            .topbar-title {
                font-size: 13px;
            }

            .user-info {
                display: none;
            }

            .page-heading {
                flex-direction: column;
            }

            .page-heading h1 {
                font-size: 19px;
            }

            .filter-panel {
                grid-template-columns: 1fr 1fr;
            }

            .table-card {
                padding: 16px;
            }

            .table-footer {
                align-items: flex-start;
                flex-direction: column;
            }
        }
    </style>
</head>

<body>

@php
    $icons = [
        'grid' => '<rect x="3" y="3" width="7" height="7" rx="1.5"></rect><rect x="14" y="3" width="7" height="7" rx="1.5"></rect><rect x="3" y="14" width="7" height="7" rx="1.5"></rect><rect x="14" y="14" width="7" height="7" rx="1.5"></rect>',
        'monitor' => '<rect x="3" y="5" width="18" height="14" rx="2"></rect><path d="M7 10h4M7 14h10"></path>',
        'clipboard' => '<rect x="5" y="4" width="14" height="17" rx="2"></rect><path d="M9 4V3h6v1M9 10h6M9 14h6M9 18h4"></path>',
        'help' => '<circle cx="12" cy="12" r="9"></circle><path d="M9.5 9.5a2.5 2.5 0 1 1 3.5 2.3c-.7.4-1 1-1 1.7"></path><circle cx="12" cy="17" r=".5"></circle>',
        'logout' => '<path d="M9 21H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h4"></path><path d="m16 17 5-5-5-5M21 12H9"></path>',
        'bell' => '<path d="M6 8a6 6 0 0 1 12 0c0 7 3 9 3 9H3s3-2 3-9"></path><path d="M10.3 21a1.94 1.94 0 0 0 3.4 0"></path>',
        'search' => '<circle cx="11" cy="11" r="7"></circle><path d="m20 20-4-4"></path>',
    ];

    $svg = fn (string $name) =>
        '<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">'
        . ($icons[$name] ?? '') . '</svg>';

    $userKepala = auth('petugas')->user();
    $namaKepala = $userKepala->nama ?? 'Kepala Dinas';

    $inisialKepala = collect(preg_split('/\s+/', trim($namaKepala)))
        ->filter()
        ->take(2)
        ->map(fn ($kata) => mb_strtoupper(mb_substr($kata, 0, 1)))
        ->implode('');

    // Nomor halaman yang ditampilkan: 1 2 3 ... terakhir
    $halamanSekarang = $daftarPengajuan->currentPage();
    $halamanTerakhir = $daftarPengajuan->lastPage();

    $daftarHalaman = collect([
        1,
        $halamanTerakhir,
        $halamanSekarang - 1,
        $halamanSekarang,
        $halamanSekarang + 1,
        $halamanSekarang + 2,
    ])
        ->filter(fn ($p) => $p >= 1 && $p <= $halamanTerakhir)
        ->unique()
        ->sort()
        ->values();
@endphp

<div class="app">

    {{-- ============ SIDEBAR ============ --}}
    <aside class="sidebar">

        <div class="brand">
            <img class="brand-logo"
                 src="{{ asset('images/logo.png') }}"
                 alt="Logo Dinas Pendidikan Jawa Timur"
                 onerror="this.style.display='none'">
            <div>
                <div class="brand-title">Dindik Jatim</div>
                <div class="brand-sub">Pimpinan</div>
            </div>
        </div>

        <nav class="nav" aria-label="Menu utama">
            <a href="{{ route('kepala-dinas.dashboard') }}" class="nav-link">
                {!! $svg('grid') !!} Dashboard
            </a>
            <a href="{{ route('kepala-dinas.monitoring') }}" class="nav-link active" aria-current="page">
                {!! $svg('monitor') !!} Monitoring Seleksi
            </a>
            <a href="{{ route('kepala-dinas.keputusan-surat') }}"
                class="nav-link">
                {!! $svg('clipboard') !!}
                Keputusan &amp; Surat
            </a>
        </nav>

        <div class="nav-bottom">
            <a href="#" class="nav-link">{!! $svg('help') !!} Bantuan</a>
            <form action="{{ route('logout') }}" method="POST">
                @csrf
                <button type="submit" class="nav-link">{!! $svg('logout') !!} Keluar</button>
            </form>
        </div>

    </aside>

    {{-- ============ MAIN ============ --}}
    <div class="main">

        {{-- TOPBAR --}}
        <header class="topbar">
            <div>
                <h2 class="topbar-title">Portal Magang Dinas Pendidikan</h2>
                <p class="topbar-sub">PROVINSI JAWA TIMUR</p>
            </div>

            <div class="topbar-right">
                <button type="button" class="bell" aria-label="Notifikasi">{!! $svg('bell') !!}</button>

                <div class="user">
                    <div class="user-info">
                        <div class="user-name">{{ $namaKepala }}</div>
                        <div class="user-role">Pimpinan</div>
                    </div>
                    <div class="avatar">{{ $inisialKepala ?: 'KD' }}</div>
                </div>
            </div>
        </header>

        {{-- KONTEN --}}
        <main class="content">

            <section class="page-heading">
                <div>
                    <h1>Monitoring Seleksi</h1>
                    <div class="subtitle">
                        Pantau tahap seleksi setiap pendaftar pada alur magang. Tidak ada aksi perubahan.
                    </div>
                </div>

                <span class="tag-light">&bull; Tanpa ubah data</span>
            </section>

            {{-- TAB --}}
            <nav class="tabs" aria-label="Filter tahap">
                <a class="tab {{ $tab === 'semua' ? 'active' : '' }}"
                   href="{{ route('kepala-dinas.monitoring', request()->except('page', 'tab') + ['tab' => 'semua']) }}">
                    Semua <span class="count">{{ $totalSemua }}</span>
                </a>

                <a class="tab {{ $tab === 'seleksi' ? 'active' : '' }}"
                   href="{{ route('kepala-dinas.monitoring', request()->except('page', 'tab') + ['tab' => 'seleksi']) }}">
                    Seleksi UPT TIKP <span class="count">{{ $totalSeleksi }}</span>
                </a>

                <a class="tab {{ $tab === 'selesai' ? 'active' : '' }}"
                   href="{{ route('kepala-dinas.monitoring', request()->except('page', 'tab') + ['tab' => 'selesai']) }}">
                    Selesai <span class="count">{{ $totalSelesai }}</span>
                </a>
            </nav>

            {{-- FILTER --}}
            <form class="filter-panel" method="GET" action="{{ route('kepala-dinas.monitoring') }}">
                <input type="hidden" name="tab" value="{{ $tab }}">
                <input type="hidden" name="kategori" value="{{ $kategoriFilter }}">

                <div class="search-wrap">
                    {!! $svg('search') !!}
                    <input type="search" name="cari" value="{{ $keyword }}"
                           placeholder="Cari nama pendaftar atau institusi...">
                </div>

                <select name="tujuan" aria-label="Filter tujuan" onchange="this.form.submit()">
                    <option value="semua" @selected($tujuanFilter === 'semua')>Semua tujuan</option>
                    <option value="UPT TIKP" @selected($tujuanFilter === 'UPT TIKP')>UPT TIKP</option>
                </select>

                <select name="status" aria-label="Filter status" onchange="this.form.submit()">
                    <option value="">Semua status</option>
                    @foreach ($daftarStatus as $status)
                        <option value="{{ $status }}" @selected($statusFilter === $status)>{{ $status }}</option>
                    @endforeach
                </select>

                <select name="periode" aria-label="Filter periode" onchange="this.form.submit()">
                    @foreach ($daftarPeriode as $periode)
                        <option value="{{ $periode->id_periode }}"
                            @selected((string) ($periodeTerpilih?->id_periode) === (string) $periode->id_periode)>
                            {{ $periode->nama_periode }}
                        </option>
                    @endforeach
                </select>

                <button type="submit" style="display:none">Terapkan</button>
            </form>

            {{-- TABEL --}}
            <section class="table-card">

                <div class="table-head">
                    <h2>Daftar Seleksi Pendaftar</h2>
                    <span class="table-count">{{ $daftarPengajuan->total() }} pendaftar</span>
                </div>

                <div class="table-scroll">
                    <table>
                        <thead>
                            <tr>
                                <th style="width:34%">Nama &amp; institusi</th>
                                <th>Tujuan</th>
                                <th>Tahap saat ini</th>
                                <th>Status</th>
                                <th>Tanggal daftar</th>
                            </tr>
                        </thead>

                        <tbody>
                            @forelse ($daftarPengajuan as $pengajuan)

                                @php
                                    $peserta = $pengajuan->peserta;
                                    $nama = $peserta->nama ?? 'Peserta tidak ditemukan';

                                    $inisial = collect(preg_split('/\s+/', trim($nama)))
                                        ->filter()
                                        ->take(2)
                                        ->map(fn ($kata) => mb_strtoupper(mb_substr($kata, 0, 1)))
                                        ->implode('');

                                    $status = $pengajuan->status_pengajuan;

                                    $tahap = match ($status) {
                                        'Diajukan' => 'Verifikasi berkas',
                                        'Terverifikasi' => 'Penerusan ke UPT TIKP',
                                        'Wawancara' => 'Seleksi UPT TIKP',
                                        'Diterima' => 'Penerbitan dokumen',
                                        'Ditolak' => 'Seleksi selesai',
                                        default => 'Belum diketahui',
                                    };

                                    if ($status === 'Diajukan') {
                                        $labelStatus = 'Menunggu verifikasi';
                                        $badgeClass = 'b-orange';
                                    } elseif ($status === 'Terverifikasi') {
                                        $labelStatus = 'Terverifikasi';
                                        $badgeClass = 'b-green';
                                    } elseif ($status === 'Wawancara') {
                                        $labelStatus = 'Wawancara terjadwal';
                                        $badgeClass = 'b-blue';
                                    } elseif ($status === 'Diterima' && $pengajuan->suratPenerimaan) {
                                        $labelStatus = 'Surat terbit';
                                        $badgeClass = 'b-green';
                                    } elseif ($status === 'Diterima') {
                                        $labelStatus = 'Surat diproses';
                                        $badgeClass = 'b-orange';
                                    } elseif ($status === 'Ditolak') {
                                        $labelStatus = 'Ditolak';
                                        $badgeClass = 'b-red';
                                    } else {
                                        $labelStatus = $status ?: 'Tidak diketahui';
                                        $badgeClass = 'b-orange';
                                    }
                                @endphp

                                <tr>
                                    <td>
                                        <div class="person">
                                            <div class="initial">{{ $inisial ?: 'P' }}</div>
                                            <div>
                                                <div class="person-name">{{ $nama }}</div>
                                                <div class="person-inst">{{ $peserta->nama_instansi ?? 'Institusi belum diisi' }}</div>
                                            </div>
                                        </div>
                                    </td>

                                    <td>{{ $pengajuan->tujuan_magang ?? '-' }}</td>

                                    <td>{{ $tahap }}</td>

                                    <td><span class="badge {{ $badgeClass }}">{{ $labelStatus }}</span></td>

                                    <td class="date">
                                        {{ $pengajuan->tanggal_pengajuan
                                            ? \Carbon\Carbon::parse($pengajuan->tanggal_pengajuan)->translatedFormat('j M Y')
                                            : '-' }}
                                    </td>
                                </tr>

                            @empty
                                <tr>
                                    <td colspan="5" class="empty">
                                        Belum ada data pendaftar pada filter yang dipilih.
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>

                <div class="table-footer">
                    <div>
                        Menampilkan {{ $daftarPengajuan->firstItem() ?? 0 }}&ndash;{{ $daftarPengajuan->lastItem() ?? 0 }}
                        dari {{ $daftarPengajuan->total() }} pendaftar
                    </div>

                    @if ($daftarPengajuan->hasPages())
                        <div class="pagination">

                            @if ($daftarPengajuan->onFirstPage())
                                <span class="disabled">&lsaquo;</span>
                            @else
                                <a href="{{ $daftarPengajuan->previousPageUrl() }}">&lsaquo;</a>
                            @endif

                            @php $sebelumnya = 0; @endphp

                            @foreach ($daftarHalaman as $halaman)
                                @if ($halaman - $sebelumnya > 1)
                                    <span class="dots">&hellip;</span>
                                @endif

                                @if ($halaman === $halamanSekarang)
                                    <span class="current">{{ $halaman }}</span>
                                @else
                                    <a href="{{ $daftarPengajuan->url($halaman) }}">{{ $halaman }}</a>
                                @endif

                                @php $sebelumnya = $halaman; @endphp
                            @endforeach

                            @if ($daftarPengajuan->hasMorePages())
                                <a href="{{ $daftarPengajuan->nextPageUrl() }}">&rsaquo;</a>
                            @else
                                <span class="disabled">&rsaquo;</span>
                            @endif

                        </div>
                    @endif
                </div>

            </section>

        </main>

    </div>

</div>

</body>
</html>