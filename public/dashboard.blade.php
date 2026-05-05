<?php
// Data simulasi
$jumlah_anggota = 578;
$jumlah_aum = 63;
$total_asset = "Rp72 Juta";
$jumlah_masjid = 28;
$jumlah_sekolah = 37;

$kegiatan = [
    ["tanggal" => "Okt 2", "nama" => "GOTONG ROYONG MINGGUAN", "hari" => "Minggu, 12 Oktober 2025", "waktu" => "07.00 - 10.00 WIB", "tempat" => "Masjid Istiqomah", "warna" => "merah"],
    ["tanggal" => "Sep 30", "nama" => "RAPAT RUTIN BULANAN", "hari" => "Minggu, 12 Oktober 2025", "waktu" => "07.00 - 10.00 WIB", "tempat" => "Meeting Room Hotel, Aston", "warna" => "biru"],
    ["tanggal" => "Sep 27", "nama" => "PENGAJIAN MINGGUAN", "hari" => "Minggu, 12 Oktober 2025", "waktu" => "07.00 - 10.00 WIB", "tempat" => "Masjid Agung", "warna" => "hijau"],
];

$pertumbuhan_warga = [
    "labels" => ["JAN","FEB","MAR","APR","MEI","JUN","JUL","AGT","SEP","OKT","NOV","DES"],
    "bertambah" => [20,35,28,45,30,55,40,60,35,50,42,38],
    "berkurang" => [10,15,12,18,20,10,15,12,8,20,10,14],
];

$siswa_per_tahun = [
    "labels" => ["2020","2021","2022","2023","2024"],
    "sman1" => [160,175,180,190,200],
    "sman2" => [150,165,170,185,195],
    "smkn1" => [130,145,160,175,185],
    "smkn2" => [120,135,150,165,180],
];

$asset_data = [
    "labels" => ["JAN","FEB","MAR","APR","MEI","JUN","JUL","AGT","SEP","OKT","NOV","DES"],
    "pemasukan" => [15000000,20000000,18000000,25000000,30000000,28000000,35000000,40000000,38000000,45000000,42000000,50000000],
    "pengeluaran" => [10000000,12000000,15000000,18000000,20000000,22000000,25000000,28000000,30000000,32000000,35000000,38000000],
];
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard SMART</title>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.0/dist/chart.umd.min.js"></script>
    <style>
        *, *::before, *::after { box-sizing: border-box; margin: 0; padding: 0; }

        :root {
            --green-primary: #16a34a;
            --green-light: #22c55e;
            --green-bg: #f0fdf4;
            --green-sidebar: #15803d;
            --green-sidebar-dark: #14532d;
            --blue: #3b82f6;
            --red: #ef4444;
            --yellow: #f59e0b;
            --text-dark: #1e293b;
            --text-mid: #475569;
            --text-light: #94a3b8;
            --white: #ffffff;
            --card-shadow: 0 2px 12px rgba(0,0,0,0.07);
            --border: #e2e8f0;
        }

        body {
            font-family: 'Plus Jakarta Sans', sans-serif;
            background: var(--green-bg);
            color: var(--text-dark);
            display: flex;
            min-height: 100vh;
        }

        /* SIDEBAR */
        .sidebar {
            width: 70px;
            background: linear-gradient(180deg, var(--green-primary) 0%, var(--green-sidebar-dark) 100%);
            display: flex;
            flex-direction: column;
            align-items: center;
            padding: 18px 0;
            gap: 6px;
            position: fixed;
            top: 0; left: 0; bottom: 0;
            z-index: 100;
        }

        .sidebar-logo {
            width: 46px; height: 46px;
            background: var(--white);
            border-radius: 12px;
            display: flex; align-items: center; justify-content: center;
            margin-bottom: 16px;
            box-shadow: 0 4px 12px rgba(0,0,0,0.2);
        }
        .sidebar-logo svg { width: 28px; height: 28px; }

        .nav-item {
            width: 44px; height: 44px;
            border-radius: 10px;
            display: flex; align-items: center; justify-content: center;
            cursor: pointer;
            transition: background 0.2s;
            color: rgba(255,255,255,0.65);
        }
        .nav-item:hover, .nav-item.active {
            background: rgba(255,255,255,0.18);
            color: white;
        }
        .nav-item svg { width: 20px; height: 20px; }

        .sidebar-bottom {
            margin-top: auto;
        }
        .sidebar-arrow {
            width: 28px; height: 56px;
            background: var(--white);
            border-radius: 0 8px 8px 0;
            position: absolute;
            right: -28px;
            top: 50%;
            transform: translateY(-50%);
            display: flex; align-items: center; justify-content: center;
            cursor: pointer;
            box-shadow: 3px 0 8px rgba(0,0,0,0.1);
            color: var(--green-primary);
        }

        /* MAIN */
        .main {
            margin-left: 70px;
            flex: 1;
            display: flex;
            flex-direction: column;
            min-height: 100vh;
        }

        /* TOPBAR */
        .topbar {
            background: var(--white);
            padding: 16px 28px;
            display: flex;
            align-items: center;
            justify-content: space-between;
            border-bottom: 1px solid var(--border);
            position: sticky; top: 0; z-index: 50;
        }
        .topbar h1 {
            font-size: 26px;
            font-weight: 800;
            color: var(--text-dark);
            letter-spacing: -0.5px;
        }
        .topbar-user {
            display: flex; align-items: center; gap: 10px;
            font-size: 13px; font-weight: 600; color: var(--text-mid);
        }
        .user-avatar {
            width: 38px; height: 38px;
            background: linear-gradient(135deg, var(--green-light), var(--green-primary));
            border-radius: 50%;
            display: flex; align-items: center; justify-content: center;
            color: white; font-weight: 700; font-size: 14px;
            box-shadow: 0 2px 8px rgba(22,163,74,0.3);
        }

        /* CONTENT */
        .content {
            padding: 24px 28px;
            flex: 1;
        }

        /* STAT CARDS */
        .stat-cards {
            display: grid;
            grid-template-columns: repeat(5, 1fr);
            gap: 14px;
            margin-bottom: 20px;
        }

        .stat-card {
            background: var(--white);
            border-radius: 14px;
            padding: 18px 20px;
            box-shadow: var(--card-shadow);
            border-top: 3px solid transparent;
            transition: transform 0.2s, box-shadow 0.2s;
        }
        .stat-card:hover { transform: translateY(-2px); box-shadow: 0 6px 20px rgba(0,0,0,0.1); }

        .stat-card.green  { border-top-color: var(--green-primary); }
        .stat-card.blue   { border-top-color: var(--blue); }
        .stat-card.yellow { border-top-color: var(--yellow); }
        .stat-card.teal   { border-top-color: #14b8a6; }
        .stat-card.red    { border-top-color: var(--red); }

        .stat-label {
            font-size: 10px;
            font-weight: 700;
            text-transform: uppercase;
            letter-spacing: 0.8px;
            margin-bottom: 6px;
        }
        .stat-card.green  .stat-label { color: var(--green-primary); }
        .stat-card.blue   .stat-label { color: var(--blue); }
        .stat-card.yellow .stat-label { color: var(--yellow); }
        .stat-card.teal   .stat-label { color: #14b8a6; }
        .stat-card.red    .stat-label { color: var(--red); }

        .stat-row {
            display: flex; align-items: center; justify-content: space-between;
        }
        .stat-value {
            font-size: 28px;
            font-weight: 800;
            color: var(--text-dark);
            line-height: 1;
        }
        .stat-icon {
            width: 36px; height: 36px; border-radius: 10px;
            display: flex; align-items: center; justify-content: center;
            opacity: 0.15;
        }
        .stat-card.green  .stat-icon { background: var(--green-primary); }
        .stat-card.blue   .stat-icon { background: var(--blue); }
        .stat-card.yellow .stat-icon { background: var(--yellow); }
        .stat-card.teal   .stat-icon { background: #14b8a6; }
        .stat-card.red    .stat-icon { background: var(--red); }
        .stat-icon svg { width: 20px; height: 20px; }

        /* CHART GRID */
        .chart-row {
            display: grid;
            gap: 14px;
            margin-bottom: 14px;
        }
        .chart-row-1 { grid-template-columns: 2fr 1fr 1.5fr 1fr; }
        .chart-row-2 { grid-template-columns: 2fr 1fr 2fr; }

        .chart-card {
            background: var(--white);
            border-radius: 14px;
            padding: 16px 18px;
            box-shadow: var(--card-shadow);
        }
        .chart-title {
            font-size: 10px;
            font-weight: 700;
            text-transform: uppercase;
            letter-spacing: 0.8px;
            color: var(--text-mid);
            margin-bottom: 12px;
        }
        .chart-wrap { position: relative; }

        /* KEGIATAN */
        .kegiatan-list { display: flex; flex-direction: column; gap: 8px; }
        .kegiatan-item {
            display: flex; gap: 10px; align-items: flex-start;
        }
        .kegiatan-date {
            font-size: 10px; font-weight: 700; color: var(--text-light);
            min-width: 38px; text-align: right; padding-top: 2px;
        }
        .kegiatan-body { flex: 1; }
        .kegiatan-name {
            font-size: 10px; font-weight: 700; color: var(--text-dark);
            margin-bottom: 3px;
        }
        .kegiatan-badge {
            border-radius: 5px; padding: 4px 8px;
            font-size: 9px; font-weight: 600; color: white;
            margin-bottom: 2px;
        }
        .badge-red   { background: var(--red); }
        .badge-blue  { background: var(--blue); }
        .badge-green { background: var(--green-primary); }
        .kegiatan-detail { font-size: 9px; color: var(--text-light); line-height: 1.6; }

        /* LEGEND */
        .legend {
            display: flex; gap: 12px; flex-wrap: wrap;
            margin-top: 8px;
        }
        .legend-item {
            display: flex; align-items: center; gap: 5px;
            font-size: 9px; font-weight: 600; color: var(--text-mid);
        }
        .legend-dot {
            width: 8px; height: 8px; border-radius: 50%;
        }

        /* PROGRESS */
        .progress-center {
            display: flex; flex-direction: column;
            align-items: center; justify-content: center;
            height: 100%;
            padding: 10px 0;
        }
        .progress-wrap {
            position: relative; width: 140px; height: 140px;
        }
        .progress-label {
            position: absolute; top: 50%; left: 50%;
            transform: translate(-50%, -50%);
            text-align: center;
        }
        .progress-pct {
            font-size: 22px; font-weight: 800; color: var(--green-primary);
        }
        .progress-text {
            font-size: 9px; font-weight: 700; color: var(--text-mid);
            text-transform: uppercase; letter-spacing: 0.5px;
        }
    </style>
</head>
<body>

<!-- SIDEBAR -->
<aside class="sidebar">
    <div class="sidebar-logo">
        <svg viewBox="0 0 32 32" fill="none">
            <path d="M16 2L4 10v20h8v-8h8v8h8V10L16 2z" fill="#16a34a"/>
            <path d="M13 14h6v4h-6z" fill="#22c55e"/>
            <circle cx="16" cy="8" r="2" fill="#22c55e"/>
        </svg>
    </div>

    <!-- Nav Icons -->
    <div class="nav-item active">
        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><rect x="3" y="3" width="7" height="7" rx="1"/><rect x="14" y="3" width="7" height="7" rx="1"/><rect x="3" y="14" width="7" height="7" rx="1"/><rect x="14" y="14" width="7" height="7" rx="1"/></svg>
    </div>
    <div class="nav-item">
        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><rect x="3" y="3" width="18" height="18" rx="2"/><line x1="3" y1="9" x2="21" y2="9"/><line x1="9" y1="9" x2="9" y2="21"/></svg>
    </div>
    <div class="nav-item">
        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M17 21v-2a4 4 0 00-4-4H5a4 4 0 00-4 4v2"/><circle cx="9" cy="7" r="4"/><path d="M23 21v-2a4 4 0 00-3-3.87"/><path d="M16 3.13a4 4 0 010 7.75"/></svg>
    </div>
    <div class="nav-item">
        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><line x1="12" y1="1" x2="12" y2="23"/><path d="M17 5H9.5a3.5 3.5 0 000 7h5a3.5 3.5 0 010 7H6"/></svg>
    </div>
    <div class="nav-item">
        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><rect x="3" y="4" width="18" height="18" rx="2"/><line x1="16" y1="2" x2="16" y2="6"/><line x1="8" y1="2" x2="8" y2="6"/><line x1="3" y1="10" x2="21" y2="10"/></svg>
    </div>

    <div class="sidebar-bottom">
        <div class="nav-item">
            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><circle cx="12" cy="12" r="3"/><path d="M19.07 4.93a10 10 0 010 14.14M4.93 4.93a10 10 0 000 14.14"/></svg>
        </div>
    </div>

    <div class="sidebar-arrow">
        <svg width="12" height="12" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><polyline points="9 18 15 12 9 6"/></svg>
    </div>
</aside>

<!-- MAIN -->
<div class="main">
    <!-- TOPBAR -->
    <div class="topbar">
        <h1>Dashboard</h1>
        <div class="topbar-user">
            <span>ALESER TARIKH OMAR</span>
            <div class="user-avatar">AT</div>
        </div>
    </div>

    <!-- CONTENT -->
    <div class="content">

        <!-- STAT CARDS -->
        <div class="stat-cards">
            <div class="stat-card green">
                <div class="stat-label">Jumlah Anggota</div>
                <div class="stat-row">
                    <div class="stat-value"><?= $jumlah_anggota ?></div>
                    <div class="stat-icon">
                        <svg viewBox="0 0 24 24" fill="currentColor"><path d="M17 21v-2a4 4 0 00-4-4H5a4 4 0 00-4 4v2h16zm-5-10a4 4 0 100-8 4 4 0 000 8z"/></svg>
                    </div>
                </div>
            </div>
            <div class="stat-card blue">
                <div class="stat-label">Jumlah AUM</div>
                <div class="stat-row">
                    <div class="stat-value"><?= $jumlah_aum ?></div>
                    <div class="stat-icon">
                        <svg viewBox="0 0 24 24" fill="currentColor"><path d="M12 2C6.48 2 2 6.48 2 12s4.48 10 10 10 10-4.48 10-10S17.52 2 12 2zm-1 14H9V8h2v8zm4 0h-2V8h2v8z"/></svg>
                    </div>
                </div>
            </div>
            <div class="stat-card yellow">
                <div class="stat-label">Total Asset</div>
                <div class="stat-row">
                    <div class="stat-value" style="font-size:20px"><?= $total_asset ?></div>
                    <div class="stat-icon">
                        <svg viewBox="0 0 24 24" fill="currentColor"><path d="M20 4H4c-1.11 0-2 .89-2 2v12c0 1.11.89 2 2 2h16c1.11 0 2-.89 2-2V6c0-1.11-.89-2-2-2zm0 14H4v-6h16v6zm0-10H4V6h16v2z"/></svg>
                    </div>
                </div>
            </div>
            <div class="stat-card teal">
                <div class="stat-label">Jumlah Masjid</div>
                <div class="stat-row">
                    <div class="stat-value"><?= $jumlah_masjid ?></div>
                    <div class="stat-icon">
                        <svg viewBox="0 0 24 24" fill="currentColor"><path d="M12 2L2 7v15h20V7L12 2zm0 13a2 2 0 110-4 2 2 0 010 4z"/></svg>
                    </div>
                </div>
            </div>
            <div class="stat-card red">
                <div class="stat-label">Jumlah Sekolah</div>
                <div class="stat-row">
                    <div class="stat-value"><?= $jumlah_sekolah ?></div>
                    <div class="stat-icon">
                        <svg viewBox="0 0 24 24" fill="currentColor"><path d="M12 3L1 9l11 6 9-4.91V17h2V9L12 3zm-7 9.16V15l7 3.84 7-3.84v-2.84L12 15l-7-2.84z"/></svg>
                    </div>
                </div>
            </div>
        </div>

        <!-- CHART ROW 1 -->
        <div class="chart-row chart-row-1">

            <!-- Grafik Pertumbuhan Warga -->
            <div class="chart-card">
                <div class="chart-title">Grafik Pertumbuhan Warga</div>
                <div class="chart-wrap" style="height:140px">
                    <canvas id="chartWarga"></canvas>
                </div>
                <div class="legend">
                    <div class="legend-item"><div class="legend-dot" style="background:#16a34a"></div> Bertambah</div>
                    <div class="legend-item"><div class="legend-dot" style="background:#ef4444"></div> Berkurang</div>
                </div>
            </div>

            <!-- Rasio Guru vs Murid -->
            <div class="chart-card">
                <div class="chart-title">Rasio Guru vs Murid</div>
                <div class="chart-wrap" style="height:140px">
                    <canvas id="chartGuru"></canvas>
                </div>
                <div class="legend">
                    <div class="legend-item"><div class="legend-dot" style="background:#3b82f6"></div> Guru</div>
                    <div class="legend-item"><div class="legend-dot" style="background:#16a34a"></div> Murid</div>
                </div>
            </div>

            <!-- Kegiatan Terdekat -->
            <div class="chart-card">
                <div class="chart-title">Kegiatan Terdekat</div>
                <div class="kegiatan-list">
                    <?php foreach ($kegiatan as $k): ?>
                    <div class="kegiatan-item">
                        <div class="kegiatan-date"><?= $k['tanggal'] ?></div>
                        <div class="kegiatan-body">
                            <div class="kegiatan-name"><?= $k['nama'] ?></div>
                            <div class="kegiatan-badge badge-<?= $k['warna'] ?>">
                                TANGGAL : <?= $k['hari'] ?><br>
                                WAKTU &nbsp;&nbsp;&nbsp;: <?= $k['waktu'] ?><br>
                                TEMPAT : <?= $k['tempat'] ?>
                            </div>
                        </div>
                    </div>
                    <?php endforeach; ?>
                </div>
            </div>

            <!-- Rasio Keaktifan Anggota -->
            <div class="chart-card">
                <div class="chart-title">Rasio Keaktifan Anggota</div>
                <div class="chart-wrap" style="height:140px">
                    <canvas id="chartKeaktifan"></canvas>
                </div>
                <div class="legend">
                    <div class="legend-item"><div class="legend-dot" style="background:#16a34a"></div> Aktif</div>
                    <div class="legend-item"><div class="legend-dot" style="background:#3b82f6"></div> Vakum</div>
                    <div class="legend-item"><div class="legend-dot" style="background:#ef4444"></div> Tidak Aktif</div>
                </div>
            </div>
        </div>

        <!-- CHART ROW 2 -->
        <div class="chart-row chart-row-2">

            <!-- Grafik Jumlah Siswa Per Tahun -->
            <div class="chart-card">
                <div class="chart-title">Grafik Jumlah Siswa Pertahun</div>
                <div class="chart-wrap" style="height:150px">
                    <canvas id="chartSiswa"></canvas>
                </div>
                <div class="legend">
                    <div class="legend-item"><div class="legend-dot" style="background:#16a34a"></div> SMAN 1</div>
                    <div class="legend-item"><div class="legend-dot" style="background:#3b82f6"></div> SMAN 2</div>
                    <div class="legend-item"><div class="legend-dot" style="background:#f59e0b"></div> SMKN 1</div>
                    <div class="legend-item"><div class="legend-dot" style="background:#ef4444"></div> SMKN 2</div>
                </div>
            </div>

            <!-- Persentase Pencapaian Program Kerja -->
            <div class="chart-card">
                <div class="chart-title">Persentase Pencapaian Program Kerja</div>
                <div class="progress-center">
                    <div class="progress-wrap">
                        <canvas id="chartProgress"></canvas>
                        <div class="progress-label">
                            <div class="progress-pct">80%</div>
                            <div class="progress-text">Progress</div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Grafik Pemasukan vs Pengeluaran -->
            <div class="chart-card">
                <div class="chart-title">Grafik Pemasukan vs Pengeluaran Asset</div>
                <div class="chart-wrap" style="height:150px">
                    <canvas id="chartAsset"></canvas>
                </div>
                <div class="legend">
                    <div class="legend-item"><div class="legend-dot" style="background:#16a34a"></div> Pemasukan</div>
                    <div class="legend-item"><div class="legend-dot" style="background:#ef4444"></div> Pengeluaran</div>
                </div>
            </div>

        </div><!-- end chart-row-2 -->

    </div><!-- end content -->
</div><!-- end main -->

<script>
const chartDefaults = {
    responsive: true,
    maintainAspectRatio: false,
    plugins: { legend: { display: false } },
};

// --- Grafik Pertumbuhan Warga ---
new Chart(document.getElementById('chartWarga'), {
    type: 'line',
    data: {
        labels: <?= json_encode($pertumbuhan_warga['labels']) ?>,
        datasets: [
            {
                data: <?= json_encode($pertumbuhan_warga['bertambah']) ?>,
                borderColor: '#16a34a', borderWidth: 2,
                pointRadius: 2, tension: 0.4, fill: false
            },
            {
                data: <?= json_encode($pertumbuhan_warga['berkurang']) ?>,
                borderColor: '#ef4444', borderWidth: 2,
                pointRadius: 2, tension: 0.4, fill: false
            }
        ]
    },
    options: {
        ...chartDefaults,
        scales: {
            x: { ticks: { font: { size: 8 }, color: '#94a3b8' }, grid: { display: false } },
            y: { ticks: { font: { size: 8 }, color: '#94a3b8' }, grid: { color: '#f1f5f9' } }
        }
    }
});

// --- Rasio Guru vs Murid (Donut) ---
new Chart(document.getElementById('chartGuru'), {
    type: 'doughnut',
    data: {
        labels: ['Guru', 'Murid'],
        datasets: [{
            data: [54, 218],
            backgroundColor: ['#3b82f6', '#16a34a'],
            borderWidth: 3, borderColor: '#fff'
        }]
    },
    options: {
        ...chartDefaults,
        cutout: '65%',
        plugins: {
            legend: { display: false },
            tooltip: { callbacks: { label: ctx => ` ${ctx.label}: ${ctx.raw}` } }
        }
    }
});

// --- Rasio Keaktifan (Donut) ---
new Chart(document.getElementById('chartKeaktifan'), {
    type: 'doughnut',
    data: {
        labels: ['Aktif', 'Vakum', 'Tidak Aktif'],
        datasets: [{
            data: [80, 15, 5],
            backgroundColor: ['#16a34a', '#3b82f6', '#ef4444'],
            borderWidth: 3, borderColor: '#fff'
        }]
    },
    options: {
        ...chartDefaults,
        cutout: '65%',
        plugins: { legend: { display: false } }
    }
});

// --- Grafik Siswa Per Tahun ---
new Chart(document.getElementById('chartSiswa'), {
    type: 'line',
    data: {
        labels: <?= json_encode($siswa_per_tahun['labels']) ?>,
        datasets: [
            { data: <?= json_encode($siswa_per_tahun['sman1']) ?>, borderColor: '#16a34a', borderWidth: 2, pointRadius: 3, tension: 0.4, fill: false },
            { data: <?= json_encode($siswa_per_tahun['sman2']) ?>, borderColor: '#3b82f6', borderWidth: 2, pointRadius: 3, tension: 0.4, fill: false },
            { data: <?= json_encode($siswa_per_tahun['smkn1']) ?>, borderColor: '#f59e0b', borderWidth: 2, pointRadius: 3, tension: 0.4, fill: false },
            { data: <?= json_encode($siswa_per_tahun['smkn2']) ?>, borderColor: '#ef4444', borderWidth: 2, pointRadius: 3, tension: 0.4, fill: false },
        ]
    },
    options: {
        ...chartDefaults,
        scales: {
            x: { ticks: { font: { size: 9 }, color: '#94a3b8' }, grid: { display: false } },
            y: { ticks: { font: { size: 9 }, color: '#94a3b8' }, grid: { color: '#f1f5f9' } }
        }
    }
});

// --- Progress Circle ---
new Chart(document.getElementById('chartProgress'), {
    type: 'doughnut',
    data: {
        datasets: [{
            data: [80, 20],
            backgroundColor: ['#16a34a', '#e2e8f0'],
            borderWidth: 0
        }]
    },
    options: {
        ...chartDefaults,
        cutout: '75%',
        plugins: { legend: { display: false }, tooltip: { enabled: false } }
    }
});

// --- Grafik Pemasukan vs Pengeluaran ---
new Chart(document.getElementById('chartAsset'), {
    type: 'line',
    data: {
        labels: <?= json_encode($asset_data['labels']) ?>,
        datasets: [
            {
                data: <?= json_encode($asset_data['pemasukan']) ?>,
                borderColor: '#16a34a', borderWidth: 2,
                pointRadius: 2, tension: 0.4,
                fill: true,
                backgroundColor: 'rgba(22,163,74,0.06)'
            },
            {
                data: <?= json_encode($asset_data['pengeluaran']) ?>,
                borderColor: '#ef4444', borderWidth: 2,
                pointRadius: 2, tension: 0.4,
                fill: true,
                backgroundColor: 'rgba(239,68,68,0.06)'
            }
        ]
    },
    options: {
        ...chartDefaults,
        scales: {
            x: { ticks: { font: { size: 8 }, color: '#94a3b8' }, grid: { display: false } },
            y: {
                ticks: {
                    font: { size: 8 }, color: '#94a3b8',
                    callback: v => v >= 1000000 ? (v/1000000)+'jt' : v
                },
                grid: { color: '#f1f5f9' }
            }
        }
    }
});
</script>
</body>
</html>