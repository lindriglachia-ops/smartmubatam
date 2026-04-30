<?php
// Sample data - replace with actual database queries
$members = [
    ['nik' => '3171010101800001', 'nama' => 'Ahmad Fauzi', 'kelamin' => 'L', 'tgl_lahir' => '01/01/1980', 'alamat' => 'Jl. Merdeka No. 1', 'pekerjaan' => 'Wiraswasta', 'pendidikan' => 'S1', 'status' => 'AKTIF'],
    ['nik' => '3171010101800002', 'nama' => 'Siti Aminah', 'kelamin' => 'P', 'tgl_lahir' => '15/03/1985', 'alamat' => 'Jl. Sudirman No. 5', 'pekerjaan' => 'PNS', 'pendidikan' => 'S2', 'status' => 'NONAKTIF'],
    ['nik' => '3171010101800003', 'nama' => 'Budi Santoso', 'kelamin' => 'L', 'tgl_lahir' => '20/07/1990', 'alamat' => 'Jl. Ahmad Yani No. 12', 'pekerjaan' => 'Karyawan', 'pendidikan' => 'D3', 'status' => 'KURANG AKTIF'],
    ['nik' => '3171010101800004', 'nama' => 'Dewi Rahayu', 'kelamin' => 'P', 'tgl_lahir' => '05/11/1988', 'alamat' => 'Jl. Pahlawan No. 8', 'pekerjaan' => 'Guru', 'pendidikan' => 'S1', 'status' => 'AKTIF'],
    ['nik' => '3171010101800005', 'nama' => 'Rizky Pratama', 'kelamin' => 'L', 'tgl_lahir' => '12/04/1995', 'alamat' => 'Jl. Imam Bonjol No. 3', 'pekerjaan' => 'Mahasiswa', 'pendidikan' => 'SMA', 'status' => 'NONAKTIF'],
    ['nik' => '3171010101800006', 'nama' => 'Nur Halimah', 'kelamin' => 'P', 'tgl_lahir' => '28/09/1982', 'alamat' => 'Jl. Diponegoro No. 7', 'pekerjaan' => 'Pedagang', 'pendidikan' => 'SMP', 'status' => 'KURANG AKTIF'],
    ['nik' => '3171010101800007', 'nama' => 'Hendra Wijaya', 'kelamin' => 'L', 'tgl_lahir' => '17/06/1979', 'alamat' => 'Jl. Gatot Subroto No. 4', 'pekerjaan' => 'Dokter', 'pendidikan' => 'S2', 'status' => 'AKTIF'],
    ['nik' => '3171010101800008', 'nama' => 'Rina Susanti', 'kelamin' => 'P', 'tgl_lahir' => '03/02/1993', 'alamat' => 'Jl. Veteran No. 9', 'pekerjaan' => 'Perawat', 'pendidikan' => 'D3', 'status' => 'NONAKTIF'],
    ['nik' => '3171010101800009', 'nama' => 'Doni Kurniawan', 'kelamin' => 'L', 'tgl_lahir' => '22/08/1987', 'alamat' => 'Jl. Pemuda No. 11', 'pekerjaan' => 'Teknisi', 'pendidikan' => 'STM', 'status' => 'KURANG AKTIF'],
    ['nik' => '3171010101800010', 'nama' => 'Lina Marlina', 'kelamin' => 'P', 'tgl_lahir' => '10/12/1991', 'alamat' => 'Jl. Kartini No. 6', 'pekerjaan' => 'Bidan', 'pendidikan' => 'D3', 'status' => 'AKTIF'],
];

$kecamatan_list = ['Batam Kota', 'Sekupang', 'Batu Aji', 'Nongsa', 'Sagulung', 'Batu Ampar', 'Lubuk Baja', 'Sei Datuk', 'Bengkong'];
$kelurahan_list = ['Tanjung Riau', 'Tiban', 'Patam Lestari'];

$active_kecamatan = isset($_GET['kecamatan']) ? $_GET['kecamatan'] : 'Sekupang';
$active_kelurahan = isset($_GET['kelurahan']) ? $_GET['kelurahan'] : 'Patam Lestari';
$search = isset($_GET['search']) ? $_GET['search'] : '';
$sort = isset($_GET['sort']) ? $_GET['sort'] : 'baru ditambahkan';

$total_entries = count($members);
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Manajemen Organisasi - Anggota</title>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
    <style>
        *, *::before, *::after { box-sizing: border-box; margin: 0; padding: 0; }

        :root {
            --green-dark: #1a7a4a;
            --green-main: #22a05a;
            --green-light: #27b862;
            --green-pale: #e8f7ef;
            --green-sidebar: #1e8c52;
            --white: #ffffff;
            --gray-50: #f9fafb;
            --gray-100: #f3f4f6;
            --gray-200: #e5e7eb;
            --gray-400: #9ca3af;
            --gray-600: #4b5563;
            --gray-800: #1f2937;
            --red: #ef4444;
            --orange: #f97316;
            --yellow: #eab308;
            --shadow-sm: 0 1px 3px rgba(0,0,0,0.08);
            --shadow-md: 0 4px 12px rgba(0,0,0,0.10);
            --radius: 8px;
        }

        body {
            font-family: 'Plus Jakarta Sans', sans-serif;
            background: var(--gray-100);
            display: flex;
            min-height: 100vh;
            color: var(--gray-800);
        }

        /* ── SIDEBAR ── */
        .sidebar {
            width: 68px;
            background: linear-gradient(180deg, var(--green-main) 0%, var(--green-dark) 100%);
            display: flex;
            flex-direction: column;
            align-items: center;
            padding: 16px 0;
            gap: 6px;
            position: fixed;
            top: 0; left: 0;
            height: 100vh;
            z-index: 100;
            box-shadow: 2px 0 8px rgba(0,0,0,0.15);
        }

        .sidebar-logo {
            width: 44px; height: 44px;
            background: rgba(255,255,255,0.2);
            border-radius: 10px;
            display: flex; align-items: center; justify-content: center;
            margin-bottom: 12px;
        }

        .sidebar-logo img, .sidebar-logo span {
            color: white; font-size: 18px; font-weight: 800;
        }

        .nav-icon {
            width: 42px; height: 42px;
            border-radius: 10px;
            display: flex; align-items: center; justify-content: center;
            color: rgba(255,255,255,0.7);
            cursor: pointer;
            transition: all .2s;
            font-size: 16px;
        }

        .nav-icon:hover, .nav-icon.active {
            background: rgba(255,255,255,0.2);
            color: white;
        }

        .nav-icon.active {
            background: rgba(255,255,255,0.25);
            box-shadow: 0 2px 8px rgba(0,0,0,0.15);
        }

        .sidebar-toggle {
            margin-top: auto;
            width: 28px; height: 28px;
            background: rgba(255,255,255,0.15);
            border-radius: 50%;
            display: flex; align-items: center; justify-content: center;
            color: white; font-size: 12px;
            cursor: pointer;
        }

        /* ── MAIN CONTENT ── */
        .main {
            margin-left: 68px;
            flex: 1;
            display: flex;
            flex-direction: column;
            min-height: 100vh;
        }

        /* ── TOPBAR ── */
        .topbar {
            background: white;
            padding: 0 24px;
            height: 60px;
            display: flex;
            align-items: center;
            justify-content: space-between;
            border-bottom: 1px solid var(--gray-200);
            box-shadow: var(--shadow-sm);
            position: sticky; top: 0; z-index: 50;
        }

        .topbar-title {
            font-size: 20px; font-weight: 700;
            color: var(--gray-800);
            display: flex; align-items: center; gap: 6px;
        }

        .topbar-title span {
            color: var(--gray-400);
            font-weight: 400;
        }

        .topbar-user {
            display: flex; align-items: center; gap: 10px;
        }

        .topbar-user-name {
            font-size: 13px; font-weight: 600;
            color: var(--gray-600);
            letter-spacing: 0.3px;
        }

        .user-avatar {
            width: 36px; height: 36px;
            border-radius: 50%;
            background: linear-gradient(135deg, var(--green-main), var(--green-dark));
            display: flex; align-items: center; justify-content: center;
            color: white; font-weight: 700; font-size: 14px;
            overflow: hidden;
        }

        /* ── CONTENT AREA ── */
        .content {
            padding: 24px;
            flex: 1;
        }

        .card {
            background: white;
            border-radius: 12px;
            box-shadow: var(--shadow-sm);
            border: 1px solid var(--gray-200);
            overflow: hidden;
        }

        /* ── FILTER BAR ── */
        .filter-bar {
            padding: 16px 20px;
            border-bottom: 1px solid var(--gray-100);
            display: flex;
            flex-direction: column;
            gap: 10px;
        }

        .filter-row {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 12px;
            flex-wrap: wrap;
        }

        .sort-wrapper {
            display: flex; align-items: center; gap: 8px;
            font-size: 13px; color: var(--gray-600);
        }

        .sort-select {
            border: 1px solid var(--gray-200);
            border-radius: 6px;
            padding: 5px 10px;
            font-size: 13px;
            font-family: inherit;
            color: var(--gray-800);
            background: white;
            cursor: pointer;
        }

        .action-buttons {
            display: flex; gap: 8px;
        }

        .btn {
            display: inline-flex; align-items: center; gap: 6px;
            padding: 8px 16px;
            border-radius: 7px;
            font-size: 13px; font-weight: 600;
            cursor: pointer;
            border: none;
            transition: all .2s;
            text-decoration: none;
            font-family: inherit;
        }

        .btn-primary {
            background: var(--green-main);
            color: white;
        }

        .btn-primary:hover { background: var(--green-dark); transform: translateY(-1px); }

        .btn-outline {
            background: white;
            border: 1.5px solid var(--green-main);
            color: var(--green-main);
        }

        .btn-outline:hover { background: var(--green-pale); }

        /* ── TABS ── */
        .tabs-row {
            display: flex; align-items: center; gap: 6px;
            flex-wrap: wrap;
        }

        .tab {
            padding: 5px 12px;
            border-radius: 20px;
            font-size: 12.5px; font-weight: 500;
            cursor: pointer;
            border: 1.5px solid transparent;
            background: var(--gray-100);
            color: var(--gray-600);
            transition: all .18s;
            text-decoration: none;
        }

        .tab:hover { background: var(--green-pale); color: var(--green-main); }

        .tab.active {
            background: var(--green-main);
            color: white;
            border-color: var(--green-main);
        }

        .sub-tabs-row {
            display: flex; align-items: center; justify-content: space-between;
            flex-wrap: wrap; gap: 8px;
        }

        .sub-tabs {
            display: flex; gap: 4px;
        }

        .sub-tab {
            padding: 4px 12px;
            border-radius: 4px;
            font-size: 12px; font-weight: 500;
            cursor: pointer;
            border: 1.5px solid var(--gray-200);
            background: white;
            color: var(--gray-600);
            transition: all .18s;
        }

        .sub-tab:hover { border-color: var(--green-main); color: var(--green-main); }

        .sub-tab.active {
            background: var(--green-pale);
            border-color: var(--green-main);
            color: var(--green-main);
            font-weight: 600;
        }

        .search-wrapper {
            display: flex; align-items: center; gap: 6px;
            font-size: 13px; color: var(--gray-600);
        }

        .search-input {
            border: 1px solid var(--gray-200);
            border-radius: 6px;
            padding: 5px 12px 5px 30px;
            font-size: 13px;
            font-family: inherit;
            width: 200px;
            background: var(--gray-50) url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' width='14' height='14' viewBox='0 0 24 24' fill='none' stroke='%239ca3af' stroke-width='2.5'%3E%3Ccircle cx='11' cy='11' r='8'/%3E%3Cpath d='m21 21-4.35-4.35'/%3E%3C/svg%3E") no-repeat 8px center;
            outline: none;
            transition: border-color .2s;
        }

        .search-input:focus { border-color: var(--green-main); }

        /* ── TABLE ── */
        .table-wrapper { overflow-x: auto; }

        table {
            width: 100%;
            border-collapse: collapse;
            font-size: 13.5px;
        }

        thead tr {
            background: var(--green-main);
        }

        thead th {
            padding: 12px 14px;
            text-align: left;
            color: white;
            font-weight: 600;
            font-size: 12.5px;
            letter-spacing: 0.4px;
            white-space: nowrap;
        }

        thead th:first-child { border-radius: 0; }

        tbody tr {
            border-bottom: 1px solid var(--gray-100);
            transition: background .15s;
        }

        tbody tr:hover { background: var(--gray-50); }

        tbody td {
            padding: 11px 14px;
            color: var(--gray-600);
            font-size: 13px;
            white-space: nowrap;
        }

        /* ── STATUS BADGES ── */
        .badge {
            display: inline-block;
            padding: 3px 10px;
            border-radius: 20px;
            font-size: 11px; font-weight: 700;
            letter-spacing: 0.3px;
            white-space: nowrap;
        }

        .badge-aktif { background: #dcfce7; color: #16a34a; }
        .badge-nonaktif { background: #fee2e2; color: #dc2626; }
        .badge-kurang { background: #fef9c3; color: #b45309; }

        /* ── ACTION BUTTONS ── */
        .action-group { display: flex; gap: 4px; }

        .btn-action {
            width: 28px; height: 28px;
            border-radius: 6px;
            border: none;
            display: flex; align-items: center; justify-content: center;
            cursor: pointer;
            font-size: 12px;
            transition: all .15s;
        }

        .btn-view { background: #dbeafe; color: #2563eb; }
        .btn-view:hover { background: #bfdbfe; }
        .btn-edit { background: #fef9c3; color: #b45309; }
        .btn-edit:hover { background: #fde68a; }
        .btn-delete { background: #fee2e2; color: #dc2626; }
        .btn-delete:hover { background: #fecaca; }

        /* ── PAGINATION ── */
        .pagination-bar {
            padding: 14px 20px;
            display: flex;
            align-items: center;
            justify-content: space-between;
            border-top: 1px solid var(--gray-100);
            font-size: 13px;
            color: var(--gray-400);
        }

        .pagination {
            display: flex; gap: 4px; align-items: center;
        }

        .page-btn {
            padding: 5px 10px;
            border-radius: 6px;
            border: 1px solid var(--gray-200);
            background: white;
            color: var(--gray-600);
            font-size: 13px;
            cursor: pointer;
            transition: all .15s;
            font-family: inherit;
        }

        .page-btn:hover { border-color: var(--green-main); color: var(--green-main); }

        .page-btn.active {
            background: var(--green-main);
            color: white;
            border-color: var(--green-main);
        }

        /* ── MODAL ── */
        .modal-overlay {
            display: none;
            position: fixed; inset: 0;
            background: rgba(0,0,0,0.4);
            z-index: 200;
            align-items: center; justify-content: center;
        }

        .modal-overlay.open { display: flex; }

        .modal {
            background: white;
            border-radius: 14px;
            width: 520px;
            max-width: 95vw;
            box-shadow: 0 20px 60px rgba(0,0,0,0.2);
            overflow: hidden;
            animation: modalIn .2s ease;
        }

        @keyframes modalIn {
            from { opacity: 0; transform: translateY(-20px) scale(.97); }
            to   { opacity: 1; transform: none; }
        }

        .modal-header {
            background: linear-gradient(135deg, var(--green-main), var(--green-dark));
            padding: 18px 22px;
            display: flex; align-items: center; justify-content: space-between;
        }

        .modal-title { color: white; font-weight: 700; font-size: 16px; }

        .modal-close {
            background: rgba(255,255,255,.2);
            border: none; border-radius: 6px;
            color: white; width: 28px; height: 28px;
            display: flex; align-items: center; justify-content: center;
            cursor: pointer; font-size: 14px;
        }

        .modal-body { padding: 22px; }

        .form-grid { display: grid; grid-template-columns: 1fr 1fr; gap: 14px; }

        .form-group { display: flex; flex-direction: column; gap: 5px; }
        .form-group.full { grid-column: 1/-1; }

        label { font-size: 12.5px; font-weight: 600; color: var(--gray-600); }

        input[type=text], input[type=date], select, textarea {
            border: 1.5px solid var(--gray-200);
            border-radius: 7px;
            padding: 8px 12px;
            font-size: 13px;
            font-family: inherit;
            outline: none;
            transition: border-color .2s;
            background: var(--gray-50);
        }

        input:focus, select:focus, textarea:focus { border-color: var(--green-main); background: white; }

        .modal-footer {
            padding: 16px 22px;
            border-top: 1px solid var(--gray-100);
            display: flex; justify-content: flex-end; gap: 8px;
        }

        .btn-secondary {
            background: var(--gray-100);
            color: var(--gray-600);
            border: none;
        }

        .btn-secondary:hover { background: var(--gray-200); }

        /* Toast */
        .toast {
            position: fixed; bottom: 24px; right: 24px;
            background: var(--green-dark); color: white;
            padding: 12px 20px; border-radius: 10px;
            font-size: 14px; font-weight: 500;
            box-shadow: 0 8px 24px rgba(0,0,0,.15);
            transform: translateY(80px); opacity: 0;
            transition: all .3s ease;
            z-index: 999;
        }

        .toast.show { transform: none; opacity: 1; }
    </style>
</head>
<body>

<!-- SIDEBAR -->
<aside class="sidebar">
    <div class="sidebar-logo">
        <span>A</span>
    </div>
    <div class="nav-icon" title="Dashboard"><i class="fas fa-th-large"></i></div>
    <div class="nav-icon active" title="Anggota"><i class="fas fa-table"></i></div>
    <div class="nav-icon" title="Kelola"><i class="fas fa-users"></i></div>
    <div class="nav-icon" title="Keuangan"><i class="fas fa-dollar-sign"></i></div>
    <div class="nav-icon" title="Laporan"><i class="fas fa-chart-bar"></i></div>
    <div class="sidebar-toggle"><i class="fas fa-chevron-right"></i></div>
</aside>

<!-- MAIN -->
<div class="main">
    <!-- TOPBAR -->
    <header class="topbar">
        <div class="topbar-title">
            Manajemen Organisasi <span>&gt;</span> Anggota
        </div>
        <div class="topbar-user">
            <span class="topbar-user-name">ALESER TARIKH OMAR</span>
            <div class="user-avatar">AT</div>
        </div>
    </header>

    <!-- CONTENT -->
    <div class="content">
        <div class="card">
            <!-- FILTER BAR -->
            <div class="filter-bar">
                <!-- Row 1: Sort + Buttons -->
                <div class="filter-row">
                    <div class="sort-wrapper">
                        <span>Urut berdasarkan</span>
                        <select class="sort-select" name="sort" onchange="this.form && this.form.submit()">
                            <option value="baru ditambahkan" <?= $sort === 'baru ditambahkan' ? 'selected' : '' ?>>baru ditambahkan</option>
                            <option value="nama" <?= $sort === 'nama' ? 'selected' : '' ?>>nama</option>
                            <option value="nik" <?= $sort === 'nik' ? 'selected' : '' ?>>NIK</option>
                        </select>
                    </div>
                    <div class="action-buttons">
                        <button class="btn btn-primary" onclick="openModal()">
                            <i class="fas fa-plus"></i> TAMBAH DATA
                        </button>
                        <button class="btn btn-outline" onclick="cetakPDF()">
                            <i class="fas fa-file-pdf"></i> CETAK PDF
                        </button>
                    </div>
                </div>

                <!-- Row 2: Kecamatan Tabs -->
                <div class="tabs-row">
                    <?php foreach ($kecamatan_list as $kec): ?>
                        <a href="?kecamatan=<?= urlencode($kec) ?>&kelurahan=<?= urlencode($active_kelurahan) ?>&search=<?= urlencode($search) ?>"
                           class="tab <?= $active_kecamatan === $kec ? 'active' : '' ?>">
                            <?= htmlspecialchars($kec) ?>
                        </a>
                    <?php endforeach; ?>
                </div>

                <!-- Row 3: Kelurahan Sub-tabs + Search -->
                <div class="sub-tabs-row">
                    <div class="sub-tabs">
                        <?php foreach ($kelurahan_list as $kel): ?>
                            <a href="?kecamatan=<?= urlencode($active_kecamatan) ?>&kelurahan=<?= urlencode($kel) ?>&search=<?= urlencode($search) ?>"
                               class="sub-tab <?= $active_kelurahan === $kel ? 'active' : '' ?>">
                                <?= htmlspecialchars($kel) ?>
                            </a>
                        <?php endforeach; ?>
                    </div>
                    <div class="search-wrapper">
                        <span>Cari data :</span>
                        <input type="text" class="search-input" placeholder=""
                               value="<?= htmlspecialchars($search) ?>"
                               oninput="filterTable(this.value)">
                    </div>
                </div>
            </div>

            <!-- TABLE -->
            <div class="table-wrapper">
                <table id="memberTable">
                    <thead>
                        <tr>
                            <th>NIK</th>
                            <th>NAMA</th>
                            <th>KELAMIN</th>
                            <th>Tgl. LAHIR</th>
                            <th>ALAMAT</th>
                            <th>PEKERJAAN</th>
                            <th>PENDIDIKAN</th>
                            <th>STATUS</th>
                            <th>OPSI</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($members as $m): ?>
                        <tr>
                            <td><?= htmlspecialchars($m['nik']) ?></td>
                            <td><?= htmlspecialchars($m['nama']) ?></td>
                            <td><?= $m['kelamin'] === 'L' ? 'Laki-laki' : 'Perempuan' ?></td>
                            <td><?= htmlspecialchars($m['tgl_lahir']) ?></td>
                            <td><?= htmlspecialchars($m['alamat']) ?></td>
                            <td><?= htmlspecialchars($m['pekerjaan']) ?></td>
                            <td><?= htmlspecialchars($m['pendidikan']) ?></td>
                            <td>
                                <?php
                                $s = strtolower($m['status']);
                                $cls = $s === 'aktif' ? 'aktif' : ($s === 'nonaktif' ? 'nonaktif' : 'kurang');
                                ?>
                                <span class="badge badge-<?= $cls ?>"><?= htmlspecialchars($m['status']) ?></span>
                            </td>
                            <td>
                                <div class="action-group">
                                    <button class="btn-action btn-view" title="Lihat" onclick="viewMember('<?= htmlspecialchars($m['nama']) ?>')">
                                        <i class="fas fa-eye"></i>
                                    </button>
                                    <button class="btn-action btn-edit" title="Edit" onclick="editMember('<?= htmlspecialchars($m['nama']) ?>')">
                                        <i class="fas fa-pen"></i>
                                    </button>
                                    <button class="btn-action btn-delete" title="Hapus" onclick="deleteMember(this)">
                                        <i class="fas fa-trash"></i>
                                    </button>
                                </div>
                            </td>
                        </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>

            <!-- PAGINATION -->
            <div class="pagination-bar">
                <span>Menunjukan 1 sampai 10 dari <?= $total_entries ?> entri</span>
                <div class="pagination">
                    <button class="page-btn">Sebelumnya</button>
                    <button class="page-btn active">1</button>
                    <button class="page-btn">Berikutnya</button>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- MODAL TAMBAH DATA -->
<div class="modal-overlay" id="modalOverlay" onclick="closeModalOutside(event)">
    <div class="modal">
        <div class="modal-header">
            <span class="modal-title" id="modalTitle">Tambah Data Anggota</span>
            <button class="modal-close" onclick="closeModal()"><i class="fas fa-times"></i></button>
        </div>
        <div class="modal-body">
            <div class="form-grid">
                <div class="form-group">
                    <label>NIK</label>
                    <input type="text" id="f_nik" placeholder="Nomor Induk Kependudukan">
                </div>
                <div class="form-group">
                    <label>Nama Lengkap</label>
                    <input type="text" id="f_nama" placeholder="Nama anggota">
                </div>
                <div class="form-group">
                    <label>Jenis Kelamin</label>
                    <select id="f_kelamin">
                        <option value="">-- Pilih --</option>
                        <option value="L">Laki-laki</option>
                        <option value="P">Perempuan</option>
                    </select>
                </div>
                <div class="form-group">
                    <label>Tanggal Lahir</label>
                    <input type="date" id="f_tgl">
                </div>
                <div class="form-group full">
                    <label>Alamat</label>
                    <input type="text" id="f_alamat" placeholder="Alamat lengkap">
                </div>
                <div class="form-group">
                    <label>Pekerjaan</label>
                    <input type="text" id="f_pekerjaan" placeholder="Pekerjaan">
                </div>
                <div class="form-group">
                    <label>Pendidikan</label>
                    <select id="f_pendidikan">
                        <option value="">-- Pilih --</option>
                        <option>SD</option><option>SMP</option><option>SMA</option>
                        <option>STM</option><option>D3</option><option>S1</option><option>S2</option>
                    </select>
                </div>
                <div class="form-group">
                    <label>Status</label>
                    <select id="f_status">
                        <option value="">-- Pilih --</option>
                        <option value="AKTIF">Aktif</option>
                        <option value="NONAKTIF">Nonaktif</option>
                        <option value="KURANG AKTIF">Kurang Aktif</option>
                    </select>
                </div>
            </div>
        </div>
        <div class="modal-footer">
            <button class="btn btn-secondary" onclick="closeModal()">Batal</button>
            <button class="btn btn-primary" onclick="saveData()"><i class="fas fa-save"></i> Simpan</button>
        </div>
    </div>
</div>

<!-- TOAST -->
<div class="toast" id="toast"></div>

<script>
function openModal(title = 'Tambah Data Anggota') {
    document.getElementById('modalTitle').textContent = title;
    document.getElementById('modalOverlay').classList.add('open');
}

function closeModal() {
    document.getElementById('modalOverlay').classList.remove('open');
}

function closeModalOutside(e) {
    if (e.target === document.getElementById('modalOverlay')) closeModal();
}

function showToast(msg) {
    const t = document.getElementById('toast');
    t.textContent = msg;
    t.classList.add('show');
    setTimeout(() => t.classList.remove('show'), 3000);
}

function saveData() {
    const nik = document.getElementById('f_nik').value.trim();
    const nama = document.getElementById('f_nama').value.trim();
    if (!nik || !nama) { showToast('NIK dan Nama wajib diisi!'); return; }
    closeModal();
    showToast('Data berhasil disimpan!');
}

function viewMember(nama) { showToast('Melihat detail: ' + nama); }
function editMember(nama) { openModal('Edit Data: ' + nama); }
function deleteMember(btn) {
    if (confirm('Yakin ingin menghapus data ini?')) {
        btn.closest('tr').remove();
        showToast('Data berhasil dihapus.');
    }
}

function filterTable(q) {
    q = q.toLowerCase();
    document.querySelectorAll('#memberTable tbody tr').forEach(row => {
        row.style.display = row.textContent.toLowerCase().includes(q) ? '' : 'none';
    });
}

function cetakPDF() { showToast('Menyiapkan PDF...'); window.print(); }
</script>
</body>
</html>