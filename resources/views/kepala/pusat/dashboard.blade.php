<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard Kepala Dinas | PEMADIK</title>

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

        .nav-link.static {
            cursor: default;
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
            gap: 18px;
        }

        .card {
            min-width: 0;
            padding: 20px 22px 22px;
            border: 1px solid var(--border);
            border-radius: 14px;
            background: white;
            box-shadow: 0 2px 6px rgba(25, 35, 70, .06);
        }

        /* ---------- Judul halaman ---------- */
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
            max-width: 700px;
            color: var(--muted);
            font-size: 11px;
            line-height: 1.6;
        }

        .heading-tags {
            display: flex;
            align-items: center;
            flex-wrap: wrap;
            gap: 8px;
        }

        .tag {
            padding: 6px 12px;
            border-radius: 99px;
            background: var(--blue2);
            color: white;
            font-size: 10px;
            font-weight: 700;
        }

        .tag-light {
            padding: 6px 12px;
            border-radius: 99px;
            background: #eaf1ff;
            color: var(--blue2);
            font-size: 10px;
            font-weight: 600;
        }

        /* ---------- Statistik ---------- */
        .stats-grid {
            display: grid;
            grid-template-columns: repeat(4, minmax(0, 1fr));
            gap: 14px;
        }

        .stat-card {
            padding: 16px 18px 15px;
            border: 1px solid var(--border);
            border-radius: 14px;
            background: white;
            box-shadow: 0 2px 6px rgba(25, 35, 70, .06);
        }

        .stat-label {
            color: #7b8196;
            font-size: 9px;
            font-weight: 700;
            letter-spacing: .5px;
            text-transform: uppercase;
        }

        .stat-number {
            margin: 12px 0 8px;
            font-size: 28px;
            font-weight: 800;
        }

        .stat-description {
            color: var(--muted);
            font-size: 10px;
            line-height: 1.5;
        }

        .stat-link {
            display: inline-block;
            margin-top: 8px;
            color: var(--blue2);
            font-size: 10px;
            font-weight: 700;
        }

        .stat-card.primary {
            border-color: var(--blue2);
            background: var(--blue2);
            color: white;
            box-shadow: 0 4px 12px rgba(10, 86, 214, .2);
        }

        .stat-card.primary .stat-label,
        .stat-card.primary .stat-description,
        .stat-card.primary .stat-link {
            color: rgba(255, 255, 255, .92);
        }

        /* ---------- Dua kolom ---------- */
        .two-columns {
            display: grid;
            grid-template-columns: minmax(0, 1.65fr) minmax(0, 1fr);
            gap: 16px;
            align-items: start;
        }

        .section-title {
            margin: 0 0 5px;
            font-size: 13px;
            font-weight: 700;
        }

        .section-description {
            margin-bottom: 16px;
            color: var(--soft);
            font-size: 10px;
            line-height: 1.6;
        }

        .stage {
            margin-bottom: 16px;
        }

        .stage:last-child {
            margin-bottom: 0;
        }

        .stage-header {
            display: flex;
            justify-content: space-between;
            gap: 10px;
            margin-bottom: 7px;
            font-size: 11px;
        }

        .stage-count {
            color: var(--blue2);
            font-weight: 700;
        }

        .progress {
            height: 7px;
            overflow: hidden;
            border-radius: 20px;
            background: #eef1f6;
        }

        .progress-bar {
            height: 100%;
            border-radius: 20px;
            background: var(--blue2);
        }

        .progress-bar.light {
            background: #6fa0f4;
        }

        .stage-note {
            margin-top: 6px;
            color: #94a3b8;
            font-size: 9px;
        }

        .origin-row {
            margin-bottom: 14px;
        }

        .origin-row:last-child {
            margin-bottom: 0;
        }

        .origin-header {
            display: flex;
            justify-content: space-between;
            gap: 10px;
            margin-bottom: 7px;
            font-size: 11px;
        }

        .origin-header .count {
            color: var(--muted);
            font-size: 10px;
        }

        .origin-row.closed .origin-header span {
            color: #aab3c2;
        }

        .origin-row.closed .progress {
            background: #f3f5f9;
        }

        .closed-box {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 10px;
            padding: 11px 13px;
            margin: 14px 0;
            border-radius: 9px;
            background: #f1f3f7;
            color: #8992a5;
            font-size: 10px;
            font-weight: 600;
        }

        .badge-closed {
            padding: 4px 9px;
            border-radius: 99px;
            background: #fff1dc;
            color: var(--orange);
            font-size: 9px;
            font-weight: 700;
            white-space: nowrap;
        }

        .small-separator {
            border: 0;
            border-top: 1px solid #edf0f5;
            margin: 16px 0;
        }

        .sub-heading {
            margin-bottom: 12px;
            font-size: 11px;
            font-weight: 700;
        }

        /* ---------- Tabel ---------- */
        .table-heading {
            display: flex;
            align-items: flex-start;
            justify-content: space-between;
            gap: 12px;
        }

        .breadcrumb-trail {
            display: flex;
            align-items: center;
            flex-wrap: wrap;
            gap: 7px;
            margin-bottom: 8px;
            color: var(--soft);
            font-size: 10px;
        }

        .breadcrumb-trail strong {
            color: var(--text);
        }

        .filter-form {
            display: flex;
            align-items: center;
            flex-wrap: wrap;
            gap: 8px;
            margin-bottom: 10px;
        }

        .filter-form label {
            color: var(--soft);
            font-size: 10px;
        }

        select {
            height: 32px;
            padding: 0 12px;
            border: 1px solid var(--border);
            border-radius: 8px;
            outline: none;
            background: #fafbfe;
            color: #263445;
            font-family: inherit;
            font-size: 11px;
        }

        select:focus {
            border-color: var(--blue2);
            box-shadow: 0 0 0 3px rgba(10, 86, 214, .1);
        }

        .btn {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            height: 32px;
            padding: 0 14px;
            border: 1px solid var(--border);
            border-radius: 8px;
            background: white;
            color: #334155;
            font-family: inherit;
            font-size: 11px;
            font-weight: 600;
            text-decoration: none;
            cursor: pointer;
        }

        .btn:hover {
            background: #f5f7fb;
        }

        .btn-primary {
            border-color: var(--blue2);
            background: var(--blue2);
            color: white;
        }

        .btn-primary:hover {
            background: var(--blue);
        }

        .table-wrap {
            width: 100%;
            overflow-x: auto;
        }

        table {
            width: 100%;
            min-width: 600px;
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
        }

        td {
            padding: 14px 10px;
            border-bottom: 1px solid #edf0f5;
            font-size: 11px;
            vertical-align: middle;
        }

        tbody tr:last-child td {
            border-bottom: 0;
        }

        .number-blue {
            color: var(--blue2);
            font-weight: 700;
        }

        .status {
            display: inline-flex;
            align-items: center;
            gap: 6px;
            padding: 5px 10px;
            border-radius: 99px;
            font-size: 9px;
            font-weight: 700;
            white-space: nowrap;
        }

        .status::before {
            content: "";
            width: 5px;
            height: 5px;
            border-radius: 50%;
            background: currentColor;
        }

        .status.plain::before {
            display: none;
        }

        .status-green {
            background: #e3f5eb;
            color: var(--green);
        }

        .status-orange {
            background: #fff1dc;
            color: var(--orange);
        }

        .status-red {
            background: #fdecec;
            color: var(--red);
        }

        .status-gray {
            background: #eef0f5;
            color: #5b6478;
        }

        .status-blue {
            background: #eaf1ff;
            color: var(--blue2);
        }

        .period-pill {
            margin-left: 8px;
        }

        .person {
            display: flex;
            align-items: center;
            gap: 11px;
        }

        .person-avatar {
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

        .person-institution {
            margin-top: 3px;
            color: var(--soft);
            font-size: 9px;
        }

        .empty {
            padding: 28px 10px;
            color: var(--soft);
            font-size: 11px;
            text-align: center;
        }

        /* ---------- Simulasi ---------- */
        .simulation-grid {
            display: grid;
            grid-template-columns: repeat(2, minmax(0, 1fr));
            gap: 16px;
            margin-top: 4px;
        }

        .simulation-panel {
            padding: 16px;
            border: 1px solid var(--border);
            border-radius: 12px;
            background: #fafbfd;
        }

        .panel-label {
            margin-bottom: 14px;
            color: #7b8196;
            font-size: 9px;
            font-weight: 700;
            letter-spacing: .5px;
            text-transform: uppercase;
        }

        .field {
            margin-bottom: 13px;
        }

        .field > label {
            display: block;
            margin-bottom: 6px;
            font-size: 10px;
            color: #4a4e63;
        }

        .input-row {
            display: flex;
            align-items: center;
            gap: 8px;
            height: 40px;
            padding: 0 12px;
            border: 1px solid var(--border);
            border-radius: 9px;
            background: white;
        }

        .input-row.locked {
            background: #f4f6fa;
        }

        .input-row:focus-within {
            border-color: var(--blue2);
            box-shadow: 0 0 0 3px rgba(10, 86, 214, .1);
        }

        .input-row input {
            width: 64px;
            padding: 0;
            border: 0;
            outline: none;
            background: transparent;
            color: var(--text);
            font-family: inherit;
            font-size: 11px;
            font-weight: 700;
        }

        .input-row .unit {
            font-size: 11px;
            font-weight: 700;
        }

        .input-row .src {
            margin-left: auto;
            padding: 3px 8px;
            border-radius: 6px;
            font-size: 9px;
            font-weight: 700;
            white-space: nowrap;
        }

        .src-data {
            background: #eaf1ff;
            color: var(--blue2);
        }

        .src-assume {
            background: #eef0f5;
            color: #5b6478;
        }

        .field-help {
            margin-top: 5px;
            color: #94a3b8;
            font-size: 9px;
        }

        .sim-actions {
            display: flex;
            gap: 8px;
            margin-top: 4px;
        }

        .sim-actions .btn {
            height: 36px;
        }

        .projection-row {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 12px;
            padding: 12px 0;
            border-bottom: 1px solid #edf0f5;
        }

        .projection-name {
            font-size: 11px;
            font-weight: 700;
        }

        .projection-description {
            margin-top: 4px;
            color: #94a3b8;
            font-size: 9px;
        }

        .projection-value {
            font-size: 18px;
            font-weight: 800;
            white-space: nowrap;
        }

        .capacity-block {
            padding: 14px 0 4px;
        }

        .capacity-block .stage-header strong {
            font-size: 11px;
        }

        .sim-status {
            padding: 11px 13px;
            margin-top: 12px;
            border: 1px solid var(--border);
            border-radius: 9px;
            background: white;
            color: #4a4e63;
            font-size: 10px;
            line-height: 1.6;
        }

        /* ---------- Laporan ---------- */
        .report-grid {
            display: grid;
            grid-template-columns: repeat(4, minmax(0, 1fr));
            gap: 12px;
            margin-bottom: 20px;
        }

        .report-box {
            padding: 14px 16px;
            border: 1px solid var(--border);
            border-radius: 11px;
        }

        .report-label {
            color: #7b8196;
            font-size: 9px;
            font-weight: 700;
            letter-spacing: .4px;
            text-transform: uppercase;
        }

        .report-number {
            margin: 8px 0 6px;
            font-size: 24px;
            font-weight: 800;
        }

        .report-description {
            color: var(--soft);
            font-size: 10px;
        }

        .duration-title {
            display: flex;
            justify-content: space-between;
            gap: 10px;
            margin-bottom: 8px;
        }

        .duration-title span:first-child {
            color: #7b8196;
            font-size: 9px;
            font-weight: 700;
            letter-spacing: .4px;
            text-transform: uppercase;
        }

        .duration-title .total {
            color: var(--blue2);
            font-size: 10px;
            font-weight: 700;
        }

        .duration-row {
            display: grid;
            grid-template-columns: 150px minmax(0, 1fr) 60px;
            align-items: center;
            gap: 14px;
            margin: 13px 0;
            font-size: 11px;
        }

        .duration-value {
            font-weight: 700;
            text-align: right;
        }

        /* ---------- Catatan akses ---------- */
        .notice {
            padding: 14px 16px;
            border: 1px solid var(--border);
            border-radius: 12px;
            background: white;
            color: var(--muted);
            font-size: 10px;
            line-height: 1.7;
        }

        .notice strong {
            color: var(--blue2);
        }

        /* ================= RESPONSIVE ================= */
        @media (max-width: 1100px) {
            .stats-grid {
                grid-template-columns: repeat(2, minmax(0, 1fr));
            }

            .two-columns {
                grid-template-columns: 1fr;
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

            .page-heading {
                flex-direction: column;
            }

            .simulation-grid {
                grid-template-columns: 1fr;
            }

            .report-grid {
                grid-template-columns: repeat(2, minmax(0, 1fr));
            }
        }

        @media (max-width: 600px) {
            .topbar-title {
                font-size: 13px;
            }

            .user-info {
                display: none;
            }

            .page-heading h1 {
                font-size: 19px;
            }

            .card {
                padding: 16px;
            }

            .stats-grid {
                gap: 10px;
            }

            .stat-number {
                font-size: 23px;
            }

            .duration-row {
                grid-template-columns: 100px minmax(0, 1fr) 48px;
                gap: 8px;
                font-size: 10px;
            }
        }

        @media (max-width: 420px) {
            .stats-grid,
            .report-grid {
                grid-template-columns: 1fr;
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
    ];

    $svg = fn (string $name) =>
        '<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">'
        . ($icons[$name] ?? '') . '</svg>';

    $namaKepala = auth('petugas')->user()->nama ?? 'Kepala Dinas';

    $inisial = collect(preg_split('/\s+/', trim($namaKepala)))
        ->filter()
        ->take(2)
        ->map(fn ($kata) => mb_strtoupper(mb_substr($kata, 0, 1)))
        ->implode('');

    $namaPeriode = $periodeAktif?->nama_periode ?? 'Seluruh Periode';
    $periodeBerjalan = ($periodeAktif?->status_tampilan ?? null) === 'Berjalan';

    $formatAngka = fn ($angka) => number_format((float) $angka, 0, ',', '.');

    // 2 -> "2 hari", 2.5 -> "2,5 hari"
    $formatHari = fn ($angka) => $angka !== null
        ? rtrim(rtrim(number_format((float) $angka, 1, ',', '.'), '0'), ',') . ' hari'
        : 'Belum tersedia';

    $statusClass = function ($status) {
        return match ($status) {
            'Diterima' => 'status-green',
            'Ditolak' => 'status-red',
            'Menunggu keputusan' => 'status-orange',
            default => 'status-gray',
        };
    };

    $jumlahMahasiswa = (int) $komposisiPendidikan->get('MAHASISWA', 0);
    $jumlahSMK = (int) $komposisiPendidikan->get('SMK', 0);

    $persenMahasiswa = $totalDataPendidikan > 0 ? round($jumlahMahasiswa / $totalDataPendidikan * 100) : 0;
    $persenSMK = $totalDataPendidikan > 0 ? round($jumlahSMK / $totalDataPendidikan * 100) : 0;

    /*
     * Jumlah berkas yang diteruskan ke UPT TIKP, jumlah diterima, dan jumlah lolos verifikasi.
     * Jika controller mengirim $jumlahKeUPT / $jumlahDiterima / $jumlahLolosVerifikasi,
     * nilainya dipakai. Jika tidak, dipakai nilai cadangan dari data yang sudah ada.
     */
    $jumlahKeUPT = $jumlahKeUPT
        ?? (collect($tahapanPengajuan)
            ->first(fn ($t) => str_contains(mb_strtolower($t['nama']), 'upt'))['jumlah'] ?? 0);

    $jumlahDiterima = $jumlahDiterima ?? $totalSuratTerbit;
    $jumlahLolosVerifikasi = $jumlahLolosVerifikasi ?? $jumlahKeUPT;

    $persenKeUPT = $jumlahKeUPT > 0 ? 100 : 0;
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

            {{-- JUDUL DASHBOARD --}}
            <section class="page-heading">
                <div>
                    <h1>Dashboard Pemantauan</h1>
                    <div class="subtitle">
                        Ringkasan pendaftaran periode {{ $namaPeriode }}.
                        Anda dapat menelusuri data dan menjalankan simulasi tanpa mengubah data.
                    </div>
                </div>

                <div class="heading-tags">
                    <span class="tag">Kepala Dinas</span>
                    <span class="tag-light">&bull; Tanpa ubah data</span>
                </div>
            </section>

            {{-- STATISTIK UTAMA --}}
            <section class="stats-grid">

                <div class="stat-card">
                    <div class="stat-label">Total Pendaftar</div>
                    <div class="stat-number">{{ $formatAngka($totalPendaftar) }}</div>
                    <div class="stat-description">Seluruh pendaftar periode ini</div>
                    <a class="stat-link"
                    href="{{ route('kepala-dinas.monitoring', ['kategori' => 'semua']) }}">
                        Lihat rincian &rsaquo;
                    </a>
                </div>

                <div class="stat-card">
                    <div class="stat-label">Dalam Verifikasi</div>
                    <div class="stat-number">{{ $formatAngka($menungguVerifikasi) }}</div>
                    <div class="stat-description">Berkas diperiksa Admin Pusat</div>
                    <a class="stat-link"
                    href="{{ route('kepala-dinas.monitoring', ['kategori' => 'verifikasi']) }}">
                        Lihat rincian &rsaquo;
                    </a>
                </div>

                <div class="stat-card">
                    <div class="stat-label">Seleksi UPT TIKP</div>
                    <div class="stat-number">{{ $formatAngka($sedangDiprosesUPT) }}</div>
                    <div class="stat-description">Wawancara tatap muka berjalan</div>
                    <a class="stat-link"
                    href="{{ route('kepala-dinas.monitoring', ['kategori' => 'seleksi_upt']) }}">
                        Lihat rincian &rsaquo;
                    </a>
                </div>

                <div class="stat-card primary">
                    <div class="stat-label">Surat Penerimaan Terbit</div>
                    <div class="stat-number">{{ $formatAngka($totalSuratTerbit) }}</div>
                    <div class="stat-description">Peserta resmi diterima</div>
                    <a class="stat-link"
                    href="{{ route('kepala-dinas.monitoring', ['kategori' => 'surat_terbit']) }}">
                        Lihat rincian &rsaquo;
                    </a>
                </div>

            </section>

            {{-- TAHAPAN DAN TUJUAN MAGANG --}}
            <section class="two-columns">

                <div class="card">
                    <h2 class="section-title">Alur Tahapan Pendaftaran</h2>
                    <div class="section-description">
                        Jumlah peserta pada setiap tahap proses.
                    </div>

                    @foreach ($tahapanPengajuan as $tahap)
                        <div class="stage">
                            <div class="stage-header">
                                <strong>{{ $tahap['nama'] }}</strong>
                                <span class="stage-count">{{ $formatAngka($tahap['jumlah']) }} peserta</span>
                            </div>

                            <div class="progress">
                                <div class="progress-bar" style="width: {{ min(100, $tahap['persentase']) }}%"></div>
                            </div>

                            <div class="stage-note">{{ $tahap['persentase'] }}% dari total pendaftar</div>
                        </div>
                    @endforeach
                </div>

                <div class="card">
                    <h2 class="section-title">Tujuan Magang</h2>
                    <div class="section-description">
                        Dari {{ $formatAngka($jumlahLolosVerifikasi) }} peserta yang lolos verifikasi
                        (tujuan lain belum dibuka)
                    </div>

                    <div class="origin-row">
                        <div class="origin-header">
                            <strong>UPT TIKP</strong>
                            <span class="stage-count">{{ $formatAngka($jumlahKeUPT) }} peserta ({{ $persenKeUPT }}%)</span>
                        </div>
                        <div class="progress">
                            <div class="progress-bar" style="width: {{ $persenKeUPT }}%"></div>
                        </div>
                    </div>

                    <div class="origin-row closed">
                        <div class="origin-header">
                            <span>Dinas Pusat</span>
                            <span>Belum dibuka</span>
                        </div>
                        <div class="progress"></div>
                    </div>

                    <div class="closed-box">
                        <span>UPT PTKK</span>
                        <span class="badge-closed">&bull; Belum dibuka</span>
                    </div>

                    <hr class="small-separator">

                    <div class="sub-heading">Asal Peserta</div>

                    <div class="origin-row">
                        <div class="origin-header">
                            <span>Mahasiswa</span>
                            <span class="count">{{ $formatAngka($jumlahMahasiswa) }} ({{ $persenMahasiswa }}%)</span>
                        </div>
                        <div class="progress">
                            <div class="progress-bar light" style="width: {{ $persenMahasiswa }}%"></div>
                        </div>
                    </div>

                    <div class="origin-row">
                        <div class="origin-header">
                            <span>Siswa SMK</span>
                            <span class="count">{{ $formatAngka($jumlahSMK) }} ({{ $persenSMK }}%)</span>
                        </div>
                        <div class="progress">
                            <div class="progress-bar light" style="width: {{ $persenSMK }}%"></div>
                        </div>
                    </div>
                </div>

            </section>

            {{-- TELUSURI DATA --}}
            <section class="card">              
                <div class="table-heading">
                    <div>
                        <h2 class="section-title">Telusuri Data</h2>
                        <div class="section-description">
                            Jumlah pendaftar tiap periode (1 periode = {{ $jumlahBulanPeriode }} bulan).
                            Klik angka ringkasan di atas untuk melihat daftar pendaftarnya.
                        </div>
                    </div>

                    <a href="{{ route('kepala-dinas.riwayat-peserta-lolos') }}"
                    class="btn">
                        Riwayat Peserta Lolos &rsaquo;
                    </a>
                </div>

                <div class="breadcrumb-trail">
                    <span>Semua pendaftar ({{ $formatAngka($totalPendaftar) }})</span>
                    <span>&rsaquo;</span>
                    <strong>Per periode ({{ $jumlahBulanPeriode }} bulan)</strong>
                </div>

                <form action="{{ route('kepala-dinas.dashboard') }}" method="GET" class="filter-form">
                    <label for="periode">Filter periode:</label>

                    <select name="periode" id="periode">
                        <option value="">Semua periode</option>

                        @foreach ($daftarPeriode as $periode)
                            <option value="{{ $periode->id_periode }}"
                                @selected((string) $periodeTerpilih === (string) $periode->id_periode)>
                                {{ $periode->nama_periode }}
                            </option>
                        @endforeach
                    </select>

                    <button type="submit" class="btn btn-primary">Terapkan</button>
                    <a href="{{ route('kepala-dinas.dashboard') }}" class="btn">Atur ulang</a>
                </form>

                <div class="table-wrap">
                    <table>
                        <thead>
                            <tr>
                                <th>Periode ({{ $jumlahBulanPeriode }} bulan)</th>
                                <th>Pendaftar</th>
                                <th>Lolos verifikasi</th>
                                <th>Diterima</th>
                            </tr>
                        </thead>

                        <tbody>
                            @forelse ($riwayatPeriode as $periode)
                                <tr>
                                    <td>
                                        <strong>{{ $periode->nama_periode }}</strong>

                                        @if ($periode->status_tampilan === 'Berjalan')
                                            <span class="status status-blue plain period-pill">Berjalan</span>
                                        @elseif ($periode->status_tampilan === 'Akan Datang')
                                            <span class="status status-orange plain period-pill">Akan datang</span>
                                        @endif
                                    </td>

                                    <td>{{ $formatAngka($periode->total_pendaftar) }}</td>
                                    <td>{{ $formatAngka($periode->total_verifikasi) }}</td>
                                    <td class="number-blue">{{ $formatAngka($periode->total_diterima) }}</td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="4" class="empty">Belum ada data periode penerimaan.</td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>

            </section>

            {{-- SIMULASI KUOTA --}}
            <section class="card">

                <div class="table-heading">
                    <div>
                        <h2 class="section-title">Simulasi Kuota</h2>
                        <div class="section-description">
                            Perkiraan kebutuhan kuota periode berikutnya. Angka "Dari data" terisi otomatis
                            dari data pendaftar, angka "Asumsi" bisa Anda ubah.
                        </div>
                    </div>

                    <span class="status status-gray plain">Hanya simulasi, tidak mengubah data</span>
                </div>

                <div class="simulation-grid">

                    {{-- DATA DAN ASUMSI --}}
                    <div class="simulation-panel">
                        <div class="panel-label">Data dan asumsi</div>

                        <div class="field">
                            <label for="rataPendaftar">Rata-rata pendaftar per bulan</label>
                            <div class="input-row locked">
                                <input type="number" id="rataPendaftar" min="0" step="0.1"
                                       value="{{ $rataPendaftarPerBulan }}" readonly>
                                <span class="unit">pendaftar</span>
                                <span class="src src-data">Dari data</span>
                            </div>
                            <div class="field-help">Total pendaftar &divide; jumlah bulan berjalan</div>
                        </div>

                        <div class="field">
                            <label for="lamaPeriode">Lama satu periode</label>
                            <div class="input-row locked">
                                <input type="number" id="lamaPeriode" min="1" max="24"
                                       value="{{ $jumlahBulanPeriode }}" readonly>
                                <span class="unit">bulan</span>
                                <span class="src src-assume">Ketentuan</span>
                            </div>
                            <div class="field-help">Ketentuan periode magang</div>
                        </div>

                        <div class="field">
                            <label for="tingkatVerifikasi">Tingkat lolos verifikasi</label>
                            <div class="input-row locked">
                                <input type="number" id="tingkatVerifikasi" min="0" max="100"
                                       value="{{ $tingkatVerifikasi }}" readonly>
                                <span class="unit">%</span>
                                <span class="src src-data">Dari data</span>
                            </div>
                            <div class="field-help">Total lolos verifikasi &divide; total pendaftar</div>
                        </div>

                        <div class="field">
                            <label for="tingkatPenerimaan">Tingkat penerimaan</label>
                            <div class="input-row locked">
                                <input type="number" id="tingkatPenerimaan" min="0" max="100"
                                       value="{{ $tingkatPenerimaan }}" readonly>
                                <span class="unit">%</span>
                                <span class="src src-data">Dari data</span>
                            </div>
                            <div class="field-help">Total diterima &divide; total lolos verifikasi</div>
                        </div>

                        <div class="field">
                            <label for="pertumbuhan">Pertumbuhan pendaftar</label>
                            <div class="input-row">
                                <input type="number" id="pertumbuhan" min="-100" max="500" value="10">
                                <span class="unit">%</span>
                                <span class="src src-assume">Asumsi</span>
                            </div>
                            <div class="field-help">Perkiraan kenaikan pendaftar, bisa diubah</div>
                        </div>

                        <div class="field">
                            <label for="kapasitas">Kuota per periode</label>
                            <div class="input-row">
                                <input type="number" id="kapasitas" min="0" value="{{ $totalKuota }}">
                                <span class="unit">peserta</span>
                                <span class="src src-assume">Asumsi</span>
                            </div>
                            <div class="field-help">Kuota yang direncanakan, bisa diubah</div>
                        </div>

                        <div class="sim-actions">
                            <button type="button" class="btn btn-primary" onclick="jalankanSimulasi()">
                                Jalankan Simulasi
                            </button>
                            <button type="button" class="btn" onclick="aturUlangSimulasi()">
                                Atur ulang
                            </button>
                        </div>
                    </div>

                    {{-- HASIL PROYEKSI --}}
                    <div class="simulation-panel">
                        <div class="panel-label">Hasil proyeksi periode berikutnya</div>

                        <div class="projection-row">
                            <div>
                                <div class="projection-name">Proyeksi pendaftar</div>
                                <div class="projection-description">
                                    Rata-rata per bulan &times; lama periode &times; (1 + pertumbuhan)
                                </div>
                            </div>
                            <div class="projection-value" id="hasilPendaftar">0</div>
                        </div>

                        <div class="projection-row">
                            <div>
                                <div class="projection-name">Perkiraan lolos verifikasi</div>
                                <div class="projection-description">
                                    Proyeksi pendaftar &times; tingkat lolos verifikasi
                                </div>
                            </div>
                            <div class="projection-value" id="hasilVerifikasi">0</div>
                        </div>

                        <div class="projection-row">
                            <div>
                                <div class="projection-name">Perkiraan diterima</div>
                                <div class="projection-description">
                                    Perkiraan lolos verifikasi &times; tingkat penerimaan
                                </div>
                            </div>
                            <div class="projection-value" id="hasilDiterima">0</div>
                        </div>

                        <div class="capacity-block">
                            <div class="stage-header">
                                <strong>Kapasitas terpakai</strong>
                                <span class="stage-count" id="hasilKapasitas">0 dari 0 (0%)</span>
                            </div>

                            <div class="progress">
                                <div class="progress-bar" id="barKapasitas" style="width: 0%"></div>
                            </div>
                        </div>

                        <div class="sim-status" id="statusSimulasi">
                            Ubah asumsi, lalu klik Jalankan Simulasi.
                        </div>
                    </div>

                </div>

            </section>

            {{-- LAPORAN RINGKASAN --}}
            <section class="card">

                <h2 class="section-title">Laporan Ringkasan</h2>
                <div class="section-description">
                    Periode {{ $namaPeriode }}{{ $periodeBerjalan ? ' (berjalan)' : '' }}.
                    Data diambil dari basis data pendaftaran.
                </div>

                <div class="report-grid">

                    <div class="report-box">
                        <div class="report-label">Total pendaftar</div>
                        <div class="report-number">{{ $formatAngka($totalPendaftar) }}</div>
                        <div class="report-description">Seluruh pengajuan masuk</div>
                    </div>

                    <div class="report-box">
                        <div class="report-label">Tingkat kelulusan</div>
                        <div class="report-number">{{ $tingkatKelulusan }}%</div>
                        <div class="report-description">
                            {{ $formatAngka($jumlahDiterima) }} diterima dari
                            {{ $formatAngka($jumlahLolosVerifikasi) }} lolos verifikasi
                        </div>
                    </div>

                    <div class="report-box">
                        <div class="report-label">Waktu proses rata-rata</div>
                        <div class="report-number">
                            {{ $rataRataProses !== null ? $formatHari($rataRataProses) : '—' }}
                        </div>
                        <div class="report-description">Dari pengajuan sampai surat terbit</div>
                    </div>

                    <div class="report-box">
                        <div class="report-label">Surat penerimaan</div>
                        <div class="report-number">{{ $formatAngka($totalSuratTerbit) }}</div>
                        <div class="report-description">Sudah diterbitkan</div>
                    </div>

                </div>

                <div class="duration-title">
                    <span>Waktu proses rata-rata per tahap</span>
                    <span class="total">
                        {{ $rataRataProses !== null ? 'Total ' . $formatHari($rataRataProses) . ' kerja' : 'Belum tersedia' }}
                    </span>
                </div>

                @php
                    $durasiTahap = [
                        ['nama' => 'Verifikasi berkas', 'nilai' => $rataRataVerifikasi],
                        ['nama' => 'Seleksi UPT TIKP', 'nilai' => $rataRataSeleksi],
                        ['nama' => 'Keputusan dan surat', 'nilai' => $rataRataSurat],
                    ];

                    $durasiMaksimum = max(
                        1,
                        ...collect($durasiTahap)
                            ->pluck('nilai')
                            ->filter(fn ($nilai) => $nilai !== null)
                            ->all()
                    );
                @endphp

                @foreach ($durasiTahap as $tahap)
                    <div class="duration-row">
                        <strong>{{ $tahap['nama'] }}</strong>

                        <div class="progress">
                            <div class="progress-bar"
                                 style="width: {{ $tahap['nilai'] !== null
                                    ? min(100, $tahap['nilai'] / $durasiMaksimum * 100)
                                    : 0 }}%">
                            </div>
                        </div>

                        <div class="duration-value">
                            {{ $tahap['nilai'] !== null ? $formatHari($tahap['nilai']) : '—' }}
                        </div>
                    </div>
                @endforeach

            </section>

            {{-- KEPUTUSAN TERBARU --}}
            <section class="card">

                <div class="table-heading">
                    <div>
                        <h2 class="section-title">Keputusan Terbaru</h2>
                        <div class="section-description">
                            Keputusan seleksi berdasarkan catatan hasil seleksi yang tersimpan.
                        </div>
                    </div>
                </div>

                <div class="table-wrap">
                    <table>
                        <thead>
                            <tr>
                                <th>Nama &amp; institusi</th>
                                <th>Tujuan</th>
                                <th>Keputusan</th>
                                <th>Tanggal</th>
                            </tr>
                        </thead>

                        <tbody>
                            @forelse ($keputusanTerbaru as $hasil)
                                @php
                                    $peserta = $hasil->pengajuan?->peserta;
                                    $nama = $peserta?->nama ?? 'Peserta tidak tersedia';
                                    $institusi = $peserta?->nama_instansi ?? 'Institusi tidak tersedia';
                                    $keputusan = $hasil->keputusan_pimpinan
                                        ?: $hasil->status
                                        ?: 'Belum ditetapkan';

                                    $inisialPeserta = collect(preg_split('/\s+/', trim($nama)))
                                        ->filter()
                                        ->take(2)
                                        ->map(fn ($kata) => mb_strtoupper(mb_substr($kata, 0, 1)))
                                        ->implode('');
                                @endphp

                                <tr>
                                    <td>
                                        <div class="person">
                                            <div class="person-avatar">{{ $inisialPeserta ?: '?' }}</div>
                                            <div>
                                                <div class="person-name">{{ $nama }}</div>
                                                <div class="person-institution">{{ $institusi }}</div>
                                            </div>
                                        </div>
                                    </td>

                                    <td>{{ $hasil->pengajuan?->tujuan_magang ?? '—' }}</td>

                                    <td>
                                        <span class="status {{ $statusClass($keputusan) }}">{{ $keputusan }}</span>
                                    </td>

                                    <td>
                                        {{ $hasil->tanggal_penetapan
                                            ? $hasil->tanggal_penetapan->translatedFormat('j M Y')
                                            : '—' }}
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="4" class="empty">Belum ada keputusan seleksi pada periode ini.</td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>

            </section>

            {{-- CATATAN AKSES --}}
            <section class="notice">
                <strong>Akses pimpinan</strong><br>
                Anda dapat menelusuri data, menjalankan simulasi, dan melihat laporan.
                Keputusan Kepala Dinas dan catatan disposisi dimasukkan oleh Admin.
            </section>

        </main>

    </div>

</div>

<script>
    function angka(id) {
        return Math.max(0, Number(document.getElementById(id).value) || 0);
    }

    function formatAngka(nilai) {
        return Math.round(nilai).toLocaleString('id-ID');
    }

    function jalankanSimulasi() {
        const rataPendaftar = angka('rataPendaftar');
        const lamaPeriode = angka('lamaPeriode');
        const verifikasi = Math.min(100, angka('tingkatVerifikasi'));
        const penerimaan = Math.min(100, angka('tingkatPenerimaan'));
        const pertumbuhan = Number(document.getElementById('pertumbuhan').value) || 0;
        const kapasitas = Math.round(angka('kapasitas'));

        const pendaftar = Math.round(Math.max(0, rataPendaftar * lamaPeriode * (1 + pertumbuhan / 100)));
        const lolos = Math.round(pendaftar * verifikasi / 100);
        const diterima = Math.round(lolos * penerimaan / 100);

        const persen = kapasitas > 0
            ? diterima / kapasitas * 100
            : (diterima > 0 ? 100 : 0);

        document.getElementById('hasilPendaftar').textContent = formatAngka(pendaftar);
        document.getElementById('hasilVerifikasi').textContent = formatAngka(lolos);
        document.getElementById('hasilDiterima').textContent = formatAngka(diterima);

        document.getElementById('hasilKapasitas').textContent =
            formatAngka(diterima) + ' dari ' + formatAngka(kapasitas) + ' (' + Math.round(persen) + '%)';

        document.getElementById('barKapasitas').style.width = Math.min(100, persen) + '%';

        const status = document.getElementById('statusSimulasi');

        if (kapasitas <= 0 && diterima > 0) {
            status.textContent = 'Kuota belum ditentukan. Isi kuota per periode untuk menghitung kebutuhan.';
        } else if (diterima > kapasitas) {
            status.textContent = 'Kuota belum mencukupi, kekurangan ' +
                formatAngka(diterima - kapasitas) + ' tempat pada periode berikutnya.';
        } else {
            status.textContent = 'Kuota masih mencukupi, tersisa ' +
                formatAngka(kapasitas - diterima) + ' tempat pada periode berikutnya.';
        }
    }

    function aturUlangSimulasi() {
        document.getElementById('pertumbuhan').value = 10;
        document.getElementById('kapasitas').value = @json($totalKuota);
        jalankanSimulasi();
    }

    jalankanSimulasi();
</script>

</body>
</html>