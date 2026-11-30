<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Riwayat Peserta Lolos | PEMADIK</title>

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

        .back-link {
            display: inline-flex;
            align-items: center;
            gap: 7px;
            color: var(--blue2);
            font-size: 10px;
            font-weight: 700;
            text-decoration: none;
        }

        .back-link svg {
            width: 13px;
            height: 13px;
        }

        .back-link:hover {
            text-decoration: underline;
        }

        .page-heading h1 {
            margin: 10px 0 6px;
            font-size: 22px;
            font-weight: 800;
        }

        .subtitle {
            max-width: 700px;
            color: var(--muted);
            font-size: 11px;
            line-height: 1.6;
        }

        .tag {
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

        .card {
            min-width: 0;
            padding: 20px 22px 18px;
            border: 1px solid var(--border);
            border-radius: 14px;
            background: white;
            box-shadow: 0 2px 6px rgba(25, 35, 70, .06);
        }

        .table-heading {
            display: flex;
            align-items: flex-start;
            justify-content: space-between;
            gap: 12px;
            margin-bottom: 14px;
        }

        .section-title {
            margin: 0 0 5px;
            font-size: 13px;
            font-weight: 700;
        }

        .section-description {
            color: var(--soft);
            font-size: 10px;
            line-height: 1.6;
        }

        .summary {
            display: flex;
            align-items: center;
            gap: 9px;
            padding: 9px 14px;
            border: 1px solid #d7e4ff;
            border-radius: 10px;
            background: #f5f8ff;
            color: var(--blue2);
            font-size: 10px;
            font-weight: 600;
            white-space: nowrap;
        }

        .summary strong {
            font-size: 16px;
            font-weight: 800;
        }

        .table-wrap {
            width: 100%;
            overflow-x: auto;
        }

        table {
            width: 100%;
            min-width: 900px;
            border-collapse: collapse;
        }

        th {
            padding: 11px 10px;
            border-bottom: 1px solid var(--border);
            color: var(--soft);
            font-size: 9px;
            font-weight: 600;
            letter-spacing: .6px;
            text-align: left;
            text-transform: uppercase;
            white-space: nowrap;
        }

        td {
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

        .number {
            color: var(--blue2);
            font-weight: 700;
        }

        .participant-name {
            font-size: 11px;
            font-weight: 700;
        }

        .participant-sub {
            margin-top: 3px;
            color: var(--soft);
            font-size: 9px;
        }

        .pill {
            display: inline-flex;
            align-items: center;
            gap: 6px;
            padding: 5px 10px;
            border-radius: 99px;
            background: #e3f5eb;
            color: var(--green);
            font-size: 9px;
            font-weight: 700;
            white-space: nowrap;
        }

        .pill::before {
            content: "";
            width: 5px;
            height: 5px;
            border-radius: 50%;
            background: currentColor;
        }

        .empty {
            padding: 42px 16px;
            color: var(--muted);
            font-size: 11px;
            line-height: 1.7;
            text-align: center;
        }

        .empty strong {
            display: block;
            margin-bottom: 5px;
            color: var(--text);
            font-size: 13px;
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

            .page-heading,
            .table-heading,
            .table-footer {
                align-items: flex-start;
                flex-direction: column;
            }

            .page-heading h1 {
                font-size: 19px;
            }

            .card {
                padding: 16px;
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
        'arrow-left' => '<path d="M19 12H5M12 19l-7-7 7-7"></path>',
    ];

    $svg = fn (string $name) =>
        '<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">'
        . ($icons[$name] ?? '') . '</svg>';

    $userKepala = auth('petugas')->user();
    $namaKepala = $userKepala->nama ?? 'Kepala Dinas';

    $inisial = collect(preg_split('/\s+/', trim($namaKepala)))
        ->filter()
        ->take(2)
        ->map(fn ($kata) => mb_strtoupper(mb_substr($kata, 0, 1)))
        ->implode('');

    // Nomor halaman yang ditampilkan: 1 2 3 ... terakhir
    $halamanSekarang = $daftarPeserta->currentPage();
    $halamanTerakhir = $daftarPeserta->lastPage();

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
            <a href="{{ route('kepala-dinas.dashboard') }}"
               class="nav-link {{ request()->routeIs('kepala-dinas.dashboard') ? 'active' : '' }}">
                {!! $svg('grid') !!} Dashboard
            </a>
            <a href="{{ route('kepala-dinas.monitoring') }}"
               class="nav-link {{ request()->routeIs('kepala-dinas.monitoring') ? 'active' : '' }}">
                {!! $svg('monitor') !!} Monitoring Seleksi
            </a>
            <a href="{{ route('kepala-dinas.keputusan-surat') }}"
               class="nav-link {{ request()->routeIs('kepala-dinas.keputusan-surat') ? 'active' : '' }}">
                {!! $svg('clipboard') !!} Keputusan &amp; Surat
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
                    <div class="avatar">{{ $inisial ?: 'KD' }}</div>
                </div>
            </div>
        </header>

        {{-- KONTEN --}}
        <main class="content">

            <section class="page-heading">
                <div>
                    <a href="{{ route('kepala-dinas.dashboard') }}" class="back-link">
                        {!! $svg('arrow-left') !!} Kembali ke Dashboard
                    </a>

                    <h1>Riwayat Peserta Lolos</h1>

                    <div class="subtitle">
                        Daftar peserta magang yang telah dinyatakan diterima oleh UPT TIKP
                        dari seluruh periode penerimaan.
                    </div>
                </div>

                <span class="tag">Kepala Dinas &middot; Read-only</span>
            </section>

            <section class="card">

                <div class="table-heading">
                    <div>
                        <h2 class="section-title">Daftar Peserta Diterima</h2>
                        <div class="section-description">
                            Data ditampilkan berdasarkan hasil seleksi akhir dengan status Diterima.
                        </div>
                    </div>

                    <div class="summary">
                        Total peserta diterima <strong>{{ $daftarPeserta->total() }}</strong>
                    </div>
                </div>

                <div class="table-wrap">
                    <table>
                        <thead>
                            <tr>
                                <th style="width:48px;">No.</th>
                                <th>Nama peserta</th>
                                <th>Jenjang</th>
                                <th>Asal instansi</th>
                                <th>Periode</th>
                                <th>Tanggal pengajuan</th>
                                <th>Tanggal diterima</th>
                                <th>Status</th>
                            </tr>
                        </thead>

                        <tbody>
                            @forelse ($daftarPeserta as $index => $pengajuan)
                                <tr>
                                    <td class="number">{{ $daftarPeserta->firstItem() + $index }}</td>

                                    <td>
                                        <div class="participant-name">
                                            {{ $pengajuan->peserta->nama ?? 'Nama tidak tersedia' }}
                                        </div>
                                        <div class="participant-sub">
                                            {{ $pengajuan->peserta->email ?? '-' }}
                                        </div>
                                    </td>

                                    <td>{{ $pengajuan->peserta->jenjang_pendidikan ?? '-' }}</td>
                                    <td>{{ $pengajuan->peserta->nama_instansi ?? '-' }}</td>
                                    <td>{{ $pengajuan->periode->nama_periode ?? '-' }}</td>

                                    <td>
                                        {{ $pengajuan->tanggal_pengajuan
                                            ? \Illuminate\Support\Carbon::parse($pengajuan->tanggal_pengajuan)->translatedFormat('j M Y')
                                            : '-' }}
                                    </td>

                                    <td>
                                        {{ $pengajuan->hasilSeleksi?->tanggal_penetapan
                                            ? \Illuminate\Support\Carbon::parse($pengajuan->hasilSeleksi->tanggal_penetapan)->translatedFormat('j M Y')
                                            : '-' }}
                                    </td>

                                    <td><span class="pill">Diterima</span></td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="8">
                                        <div class="empty">
                                            <strong>Belum ada peserta yang dinyatakan lolos</strong>
                                            Riwayat peserta dengan hasil seleksi Diterima akan muncul di halaman ini.
                                        </div>
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>

                @if ($daftarPeserta->hasPages())
                    <div class="table-footer">
                        <div>
                            Menampilkan {{ $daftarPeserta->firstItem() }}&ndash;{{ $daftarPeserta->lastItem() }}
                            dari {{ $daftarPeserta->total() }} peserta
                        </div>

                        <div class="pagination">

                            @if ($daftarPeserta->onFirstPage())
                                <span class="disabled" aria-disabled="true">&lsaquo;</span>
                            @else
                                <a href="{{ $daftarPeserta->previousPageUrl() }}" rel="prev">&lsaquo;</a>
                            @endif

                            @php $sebelumnya = 0; @endphp

                            @foreach ($daftarHalaman as $halaman)
                                @if ($halaman - $sebelumnya > 1)
                                    <span class="dots">&hellip;</span>
                                @endif

                                @if ($halaman === $halamanSekarang)
                                    <span class="current" aria-current="page">{{ $halaman }}</span>
                                @else
                                    <a href="{{ $daftarPeserta->url($halaman) }}">{{ $halaman }}</a>
                                @endif

                                @php $sebelumnya = $halaman; @endphp
                            @endforeach

                            @if ($daftarPeserta->hasMorePages())
                                <a href="{{ $daftarPeserta->nextPageUrl() }}" rel="next">&rsaquo;</a>
                            @else
                                <span class="disabled" aria-disabled="true">&rsaquo;</span>
                            @endif

                        </div>
                    </div>
                @endif

            </section>

        </main>

    </div>

</div>

</body>
</html>