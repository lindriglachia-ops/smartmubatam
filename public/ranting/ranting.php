<?php
// Sample data - in real app this would come from database
$rantings = [
    ['id' => 'RNT-001', 'nama' => 'Ranting Al-Ikhlas', 'status' => 'AKTIF', 'id_cabang' => 'CAB-001'],
    ['id' => 'RNT-002', 'nama' => 'Ranting Nurul Iman', 'status' => 'NONAKTIF', 'id_cabang' => 'CAB-001'],
    ['id' => 'RNT-003', 'nama' => 'Ranting Baitul Makmur', 'status' => 'KURANG AKTIF', 'id_cabang' => 'CAB-002'],
    ['id' => 'RNT-004', 'nama' => 'Ranting Darul Falah', 'status' => 'AKTIF', 'id_cabang' => 'CAB-002'],
    ['id' => 'RNT-005', 'nama' => 'Ranting Al-Hidayah', 'status' => 'NONAKTIF', 'id_cabang' => 'CAB-003'],
    ['id' => 'RNT-006', 'nama' => 'Ranting Nurul Huda', 'status' => 'KURANG AKTIF', 'id_cabang' => 'CAB-003'],
    ['id' => 'RNT-007', 'nama' => 'Ranting Al-Furqon', 'status' => 'AKTIF', 'id_cabang' => 'CAB-004'],
    ['id' => 'RNT-008', 'nama' => 'Ranting Baitussalam', 'status' => 'NONAKTIF', 'id_cabang' => 'CAB-004'],
    ['id' => 'RNT-009', 'nama' => 'Ranting Annur', 'status' => 'KURANG AKTIF', 'id_cabang' => 'CAB-005'],
    ['id' => 'RNT-010', 'nama' => 'Ranting Al-Amin', 'status' => 'AKTIF', 'id_cabang' => 'CAB-005'],
];

$kecamatans = ['Batam Kota', 'Sekupang', 'Batu Aji', 'Nongsa', 'Sagulung', 'Batu Ampar', 'Lubuk Baja', 'Sei Datuk', 'Bengkong'];
$active_kecamatan = isset($_GET['kecamatan']) ? $_GET['kecamatan'] : 'Sekupang';
$sort = isset($_GET['sort']) ? $_GET['sort'] : 'baru ditambahkan';
$search = isset($_GET['search']) ? $_GET['search'] : '';

$total = count($rantings);
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>SMART - Manajemen Ranting</title>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
    <style>
        *, *::before, *::after { box-sizing: border-box; margin: 0; padding: 0; }

        :root {
            --green-primary: #1a9e5c;
            --green-dark: #157a47;
            --green-light: #e8f7ef;
            --green-sidebar: #0f7a3c;
            --green-sidebar-dark: #0a5c2c;
            --white: #ffffff;
            --gray-50: #f8fafb;
            --gray-100: #f1f4f6;
            --gray-200: #e2e8ed;
            --gray-400: #9aacb8;
            --gray-600: #5a6a75;
            --gray-800: #2c3a42;
            --status-aktif: #1ab563;
            --status-nonaktif: #e74c3c;
            --status-kurang: #f39c12;
            --shadow-sm: 0 1px 3px rgba(0,0,0,0.08);
            --shadow-md: 0 4px 16px rgba(0,0,0,0.10);
            --shadow-lg: 0 8px 32px rgba(0,0,0,0.13);
            --radius: 10px;
            --radius-sm: 6px;
            --font: 'Plus Jakarta Sans', sans-serif;
        }

        body {
            font-family: var(--font);
            background: var(--gray-100);
            color: var(--gray-800);
            min-height: 100vh;
            display: flex;
        }

        /* ── SIDEBAR ── */
        .sidebar {
            width: 72px;
            background: linear-gradient(180deg, var(--green-sidebar) 0%, var(--green-sidebar-dark) 100%);
            display: flex;
            flex-direction: column;
            align-items: center;
            padding: 18px 0;
            position: fixed;
            top: 0; left: 0; bottom: 0;
            z-index: 100;
            box-shadow: 2px 0 12px rgba(0,0,0,0.15);
        }

        .sidebar-logo {
            width: 44px; height: 44px;
            background: rgba(255,255,255,0.18);
            border-radius: 12px;
            display: flex; align-items: center; justify-content: center;
            margin-bottom: 8px;
        }

        .sidebar-logo svg { width: 26px; height: 26px; fill: white; }

        .sidebar-brand {
            font-size: 9px; font-weight: 800;
            color: rgba(255,255,255,0.9);
            letter-spacing: 2px;
            margin-bottom: 28px;
        }

        .sidebar-nav { display: flex; flex-direction: column; gap: 4px; flex: 1; width: 100%; padding: 0 10px; }

        .nav-item {
            width: 50px; height: 44px;
            border-radius: var(--radius-sm);
            display: flex; align-items: center; justify-content: center;
            color: rgba(255,255,255,0.6);
            cursor: pointer;
            transition: all .2s;
            font-size: 17px;
            margin: 0 auto;
        }

        .nav-item:hover { background: rgba(255,255,255,0.12); color: white; }
        .nav-item.active { background: rgba(255,255,255,0.22); color: white; }

        .sidebar-toggle {
            width: 28px; height: 28px;
            background: rgba(255,255,255,0.18);
            border-radius: 50%;
            display: flex; align-items: center; justify-content: center;
            cursor: pointer;
            color: white;
            font-size: 12px;
            margin-top: auto;
            margin-bottom: 10px;
        }

        /* ── MAIN ── */
        .main {
            margin-left: 72px;
            flex: 1;
            display: flex;
            flex-direction: column;
            min-height: 100vh;
        }

        /* ── TOPBAR ── */
        .topbar {
            background: white;
            height: 64px;
            display: flex; align-items: center; justify-content: space-between;
            padding: 0 28px;
            border-bottom: 1px solid var(--gray-200);
            position: sticky; top: 0; z-index: 50;
            box-shadow: var(--shadow-sm);
        }

        .topbar-title {
            font-size: 20px; font-weight: 800;
            color: var(--gray-800);
            display: flex; align-items: center; gap: 8px;
        }

        .topbar-title .breadcrumb-sep { color: var(--gray-400); font-weight: 400; }
        .topbar-title .breadcrumb-cur { color: var(--green-primary); }

        .topbar-user {
            display: flex; align-items: center; gap: 10px;
            cursor: pointer;
        }

        .user-name { font-size: 13px; font-weight: 600; color: var(--gray-600); }

        .user-avatar {
            width: 36px; height: 36px;
            border-radius: 50%;
            background: linear-gradient(135deg, var(--green-primary), var(--green-dark));
            display: flex; align-items: center; justify-content: center;
            color: white; font-size: 13px; font-weight: 700;
            border: 2px solid var(--green-light);
        }

        /* ── CONTENT ── */
        .content { padding: 24px 28px; flex: 1; }

        /* ── TOOLBAR ── */
        .toolbar {
            display: flex; align-items: center; justify-content: space-between;
            margin-bottom: 18px; flex-wrap: wrap; gap: 12px;
        }

        .sort-control {
            display: flex; align-items: center; gap: 8px;
            font-size: 13px; color: var(--gray-600);
        }

        .sort-select {
            border: 1px solid var(--gray-200);
            border-radius: var(--radius-sm);
            padding: 6px 10px;
            font-family: var(--font);
            font-size: 13px;
            color: var(--gray-800);
            background: white;
            cursor: pointer;
            outline: none;
        }

        .btn-group { display: flex; gap: 10px; }

        .btn {
            display: inline-flex; align-items: center; gap: 7px;
            padding: 9px 18px;
            border-radius: var(--radius-sm);
            font-family: var(--font);
            font-size: 13px; font-weight: 700;
            cursor: pointer;
            border: none;
            transition: all .18s;
            text-decoration: none;
        }

        .btn-primary {
            background: var(--green-primary);
            color: white;
        }
        .btn-primary:hover { background: var(--green-dark); transform: translateY(-1px); box-shadow: 0 4px 12px rgba(26,158,92,.3); }

        .btn-outline {
            background: white;
            color: var(--green-primary);
            border: 1.5px solid var(--green-primary);
        }
        .btn-outline:hover { background: var(--green-light); transform: translateY(-1px); }

        /* ── FILTER TABS ── */
        .filter-bar {
            display: flex; align-items: center; gap: 4px;
            margin-bottom: 18px; flex-wrap: wrap;
        }

        .filter-tab {
            padding: 6px 13px;
            border-radius: 20px;
            font-size: 12px; font-weight: 600;
            cursor: pointer;
            border: none;
            background: transparent;
            color: var(--gray-600);
            font-family: var(--font);
            transition: all .18s;
            text-decoration: none;
        }

        .filter-tab:hover { background: var(--green-light); color: var(--green-primary); }
        .filter-tab.active { background: var(--green-primary); color: white; }

        .search-input {
            margin-left: auto;
            display: flex; align-items: center;
            background: white;
            border: 1px solid var(--gray-200);
            border-radius: var(--radius-sm);
            padding: 6px 12px;
            gap: 7px;
        }

        .search-input input {
            border: none; outline: none;
            font-family: var(--font); font-size: 13px;
            color: var(--gray-800); background: transparent;
            width: 150px;
        }

        .search-input i { color: var(--gray-400); font-size: 13px; }

        /* ── TABLE ── */
        .table-card {
            background: white;
            border-radius: var(--radius);
            box-shadow: var(--shadow-sm);
            overflow: hidden;
        }

        table {
            width: 100%; border-collapse: collapse;
        }

        thead { background: var(--green-light); }

        thead th {
            padding: 14px 18px;
            font-size: 12px; font-weight: 700;
            color: var(--green-dark);
            text-align: left;
            letter-spacing: .5px;
            text-transform: uppercase;
        }

        tbody tr {
            border-bottom: 1px solid var(--gray-100);
            transition: background .15s;
        }

        tbody tr:last-child { border-bottom: none; }
        tbody tr:hover { background: var(--gray-50); }

        tbody td {
            padding: 13px 18px;
            font-size: 13.5px;
            color: var(--gray-800);
        }

        td.no { color: var(--gray-400); font-weight: 500; width: 50px; }

        /* STATUS BADGES */
        .badge {
            display: inline-block;
            padding: 4px 12px;
            border-radius: 20px;
            font-size: 11px; font-weight: 700;
            letter-spacing: .4px;
        }

        .badge-aktif { background: var(--status-aktif); color: white; }
        .badge-nonaktif { background: var(--status-nonaktif); color: white; }
        .badge-kurang { background: var(--status-kurang); color: white; }

        /* ACTION BUTTONS */
        .action-group { display: flex; gap: 6px; align-items: center; }

        .action-btn {
            width: 30px; height: 30px;
            border-radius: var(--radius-sm);
            border: none; cursor: pointer;
            display: flex; align-items: center; justify-content: center;
            font-size: 13px;
            transition: all .15s;
        }

        .action-view { background: var(--gray-200); color: var(--gray-600); }
        .action-view:hover { background: var(--gray-400); color: white; }

        .action-edit { background: #f39c12; color: white; }
        .action-edit:hover { background: #d68910; transform: scale(1.08); }

        .action-delete { background: #e74c3c; color: white; }
        .action-delete:hover { background: #c0392b; transform: scale(1.08); }

        /* ── PAGINATION ── */
        .table-footer {
            display: flex; align-items: center; justify-content: space-between;
            padding: 14px 18px;
            border-top: 1px solid var(--gray-100);
            font-size: 13px; color: var(--gray-600);
        }

        .pagination { display: flex; gap: 6px; align-items: center; }

        .page-btn {
            padding: 5px 14px;
            border-radius: var(--radius-sm);
            border: 1.5px solid var(--gray-200);
            background: white;
            font-family: var(--font); font-size: 13px;
            cursor: pointer;
            transition: all .15s;
            color: var(--gray-600);
        }

        .page-btn:hover { border-color: var(--green-primary); color: var(--green-primary); }
        .page-btn.active { background: var(--green-primary); color: white; border-color: var(--green-primary); font-weight: 700; }

        /* ── MODAL ── */
        .modal-overlay {
            display: none; position: fixed; inset: 0;
            background: rgba(0,0,0,0.4); z-index: 200;
            align-items: center; justify-content: center;
        }
        .modal-overlay.show { display: flex; }

        .modal {
            background: white;
            border-radius: 14px;
            width: 440px;
            padding: 28px;
            box-shadow: var(--shadow-lg);
            animation: modalIn .2s ease;
        }

        @keyframes modalIn {
            from { transform: translateY(20px) scale(.97); opacity: 0; }
            to { transform: none; opacity: 1; }
        }

        .modal-header {
            display: flex; align-items: center; justify-content: space-between;
            margin-bottom: 22px;
        }

        .modal-title { font-size: 17px; font-weight: 800; color: var(--gray-800); }

        .modal-close {
            width: 30px; height: 30px;
            border-radius: 50%; border: none;
            background: var(--gray-100); cursor: pointer;
            display: flex; align-items: center; justify-content: center;
            font-size: 14px; color: var(--gray-600);
        }
        .modal-close:hover { background: var(--gray-200); }

        .form-group { margin-bottom: 16px; }
        .form-label { font-size: 12px; font-weight: 700; color: var(--gray-600); margin-bottom: 6px; display: block; text-transform: uppercase; letter-spacing: .4px; }

        .form-control {
            width: 100%; padding: 10px 13px;
            border: 1.5px solid var(--gray-200);
            border-radius: var(--radius-sm);
            font-family: var(--font); font-size: 14px;
            color: var(--gray-800); outline: none;
            transition: border-color .15s;
        }
        .form-control:focus { border-color: var(--green-primary); }

        .form-actions { display: flex; gap: 10px; justify-content: flex-end; margin-top: 24px; }

        /* Responsive */
        @media (max-width: 768px) {
            .sidebar { width: 58px; }
            .main { margin-left: 58px; }
            .content { padding: 16px; }
            .topbar { padding: 0 16px; }
            .user-name { display: none; }
            table { font-size: 12px; }
            thead th, tbody td { padding: 10px 10px; }
        }
    </style>
</head>
<body>

<!-- SIDEBAR -->
<aside class="sidebar">
    <div class="sidebar-logo">
        <svg viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
            <path d="M12 2L2 7l10 5 10-5-10-5zM2 17l10 5 10-5M2 12l10 5 10-5"/>
        </svg>
    </div>
    <span class="sidebar-brand">SMART</span>

    <nav class="sidebar-nav">
        <div class="nav-item" title="Dashboard"><i class="fa-solid fa-mosque"></i></div>
        <div class="nav-item" title="Kalender"><i class="fa-solid fa-gauge-high"></i></div>
        <div class="nav-item active" title="Organisasi"><i class="fa-solid fa-table-cells"></i></div>
        <div class="nav-item" title="Keuangan"><i class="fa-solid fa-wallet"></i></div>
        <div class="nav-item" title="Inventaris"><i class="fa-solid fa-calendar-days"></i></div>
    </nav>

    <div class="sidebar-toggle"><i class="fa-solid fa-chevron-right"></i></div>
</aside>

<!-- MAIN -->
<div class="main">
    <!-- TOPBAR -->
    <header class="topbar">
        <div class="topbar-title">
            Manajemen Organisasi
            <span class="breadcrumb-sep">›</span>
            <span class="breadcrumb-cur">Ranting</span>
        </div>
        <div class="topbar-user">
            <span class="user-name">ALESER TARIKH OMAR</span>
            <div class="user-avatar">AO</div>
        </div>
    </header>

    <!-- CONTENT -->
    <main class="content">

        <!-- TOOLBAR -->
        <div class="toolbar">
            <div class="sort-control">
                Urut berdasarkan
                <select class="sort-select" name="sort" onchange="this.form && this.form.submit()">
                    <option value="baru ditambahkan" <?= $sort === 'baru ditambahkan' ? 'selected' : '' ?>>baru ditambahkan</option>
                    <option value="nama" <?= $sort === 'nama' ? 'selected' : '' ?>>nama</option>
                    <option value="status" <?= $sort === 'status' ? 'selected' : '' ?>>status</option>
                </select>
            </div>
            <div class="btn-group">
                <button class="btn btn-primary" onclick="openModal('modal-tambah')">
                    <i class="fas fa-plus"></i> TAMBAH DATA
                </button>
                <button class="btn btn-outline" onclick="window.print()">
                    <i class="fas fa-file-pdf"></i> CETAK PDF
                </button>
            </div>
        </div>

        <!-- FILTER BAR -->
        <div class="filter-bar">
            <?php foreach ($kecamatans as $kec): ?>
                <a href="?kecamatan=<?= urlencode($kec) ?>&sort=<?= urlencode($sort) ?>"
                   class="filter-tab <?= $active_kecamatan === $kec ? 'active' : '' ?>">
                    <?= htmlspecialchars($kec) ?>
                </a>
            <?php endforeach; ?>

            <div class="search-input">
                <i class="fas fa-search"></i>
                <input type="text" placeholder="Cari data :" value="<?= htmlspecialchars($search) ?>"
                       id="searchInput" oninput="filterTable(this.value)">
            </div>
        </div>

        <!-- TABLE -->
        <div class="table-card">
            <table id="rantingTable">
                <thead>
                    <tr>
                        <th>NO</th>
                        <th>ID</th>
                        <th>NAMA RANTING</th>
                        <th>STATUS</th>
                        <th>OPSI</th>
                        <th>ID CABANG</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($rantings as $i => $r):
                        $statusClass = match($r['status']) {
                            'AKTIF' => 'badge-aktif',
                            'NONAKTIF' => 'badge-nonaktif',
                            default => 'badge-kurang',
                        };
                    ?>
                    <tr>
                        <td class="no"><?= $i + 1 ?></td>
                        <td><?= htmlspecialchars($r['id']) ?></td>
                        <td><?= htmlspecialchars($r['nama']) ?></td>
                        <td>
                            <span class="badge <?= $statusClass ?>">
                                <?= htmlspecialchars($r['status']) ?>
                            </span>
                        </td>
                        <td>
                            <div class="action-group">
                                <button class="action-btn action-view" title="Lihat Detail" onclick="viewDetail('<?= htmlspecialchars($r['id']) ?>')">
                                    <i class="fas fa-eye"></i>
                                </button>
                                <button class="action-btn action-edit" title="Edit" onclick="editRanting('<?= htmlspecialchars($r['id']) ?>', '<?= htmlspecialchars($r['nama']) ?>', '<?= $r['status'] ?>', '<?= $r['id_cabang'] ?>')">
                                    <i class="fas fa-pencil-alt"></i>
                                </button>
                                <button class="action-btn action-delete" title="Hapus" onclick="confirmDelete('<?= htmlspecialchars($r['id']) ?>', '<?= htmlspecialchars($r['nama']) ?>')">
                                    <i class="fas fa-trash-alt"></i>
                                </button>
                            </div>
                        </td>
                        <td><?= htmlspecialchars($r['id_cabang']) ?></td>
                    </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>

            <!-- TABLE FOOTER / PAGINATION -->
            <div class="table-footer">
                <span>Menunjukan 1 sampai 10 dari <?= $total ?> entri</span>
                <div class="pagination">
                    <button class="page-btn">Sebelumnya</button>
                    <button class="page-btn active">1</button>
                    <button class="page-btn">2</button>
                    <button class="page-btn">3</button>
                    <button class="page-btn">Berikutnya</button>
                </div>
            </div>
        </div>

    </main>
</div>

<!-- ── MODAL TAMBAH ── -->
<div class="modal-overlay" id="modal-tambah">
    <div class="modal">
        <div class="modal-header">
            <span class="modal-title">Tambah Ranting Baru</span>
            <button class="modal-close" onclick="closeModal('modal-tambah')"><i class="fas fa-times"></i></button>
        </div>
        <div class="form-group">
            <label class="form-label">ID Ranting</label>
            <input type="text" class="form-control" placeholder="Contoh: RNT-011" name="id_ranting">
        </div>
        <div class="form-group">
            <label class="form-label">Nama Ranting</label>
            <input type="text" class="form-control" placeholder="Masukkan nama ranting" name="nama_ranting">
        </div>
        <div class="form-group">
            <label class="form-label">Status</label>
            <select class="form-control" name="status">
                <option value="AKTIF">AKTIF</option>
                <option value="NONAKTIF">NONAKTIF</option>
                <option value="KURANG AKTIF">KURANG AKTIF</option>
            </select>
        </div>
        <div class="form-group">
            <label class="form-label">ID Cabang</label>
            <input type="text" class="form-control" placeholder="Contoh: CAB-001" name="id_cabang">
        </div>
        <div class="form-actions">
            <button class="btn btn-outline" onclick="closeModal('modal-tambah')">Batal</button>
            <button class="btn btn-primary" onclick="submitForm('tambah')"><i class="fas fa-save"></i> Simpan</button>
        </div>
    </div>
</div>

<!-- ── MODAL EDIT ── -->
<div class="modal-overlay" id="modal-edit">
    <div class="modal">
        <div class="modal-header">
            <span class="modal-title">Edit Ranting</span>
            <button class="modal-close" onclick="closeModal('modal-edit')"><i class="fas fa-times"></i></button>
        </div>
        <div class="form-group">
            <label class="form-label">ID Ranting</label>
            <input type="text" class="form-control" id="edit-id" name="id_ranting" readonly style="background:var(--gray-100)">
        </div>
        <div class="form-group">
            <label class="form-label">Nama Ranting</label>
            <input type="text" class="form-control" id="edit-nama" name="nama_ranting">
        </div>
        <div class="form-group">
            <label class="form-label">Status</label>
            <select class="form-control" id="edit-status" name="status">
                <option value="AKTIF">AKTIF</option>
                <option value="NONAKTIF">NONAKTIF</option>
                <option value="KURANG AKTIF">KURANG AKTIF</option>
            </select>
        </div>
        <div class="form-group">
            <label class="form-label">ID Cabang</label>
            <input type="text" class="form-control" id="edit-cabang" name="id_cabang">
        </div>
        <div class="form-actions">
            <button class="btn btn-outline" onclick="closeModal('modal-edit')">Batal</button>
            <button class="btn btn-primary" onclick="submitForm('edit')"><i class="fas fa-save"></i> Perbarui</button>
        </div>
    </div>
</div>

<!-- ── MODAL DELETE ── -->
<div class="modal-overlay" id="modal-delete">
    <div class="modal" style="width:380px; text-align:center;">
        <div style="width:56px;height:56px;background:#fef0ee;border-radius:50%;display:flex;align-items:center;justify-content:center;margin:0 auto 16px;font-size:24px;color:#e74c3c;">
            <i class="fas fa-exclamation-triangle"></i>
        </div>
        <div class="modal-title" style="margin-bottom:10px;">Hapus Data Ranting</div>
        <p style="font-size:13.5px;color:var(--gray-600);line-height:1.6;" id="delete-confirm-text">
            Apakah Anda yakin ingin menghapus ranting ini? Tindakan ini tidak dapat dibatalkan.
        </p>
        <div class="form-actions" style="justify-content:center;margin-top:20px;">
            <button class="btn btn-outline" onclick="closeModal('modal-delete')">Batal</button>
            <button class="btn" style="background:#e74c3c;color:white;" onclick="submitForm('delete')">
                <i class="fas fa-trash-alt"></i> Hapus
            </button>
        </div>
    </div>
</div>

<script>
    // Modal helpers
    function openModal(id) {
        document.getElementById(id).classList.add('show');
    }
    function closeModal(id) {
        document.getElementById(id).classList.remove('show');
    }

    // Close on overlay click
    document.querySelectorAll('.modal-overlay').forEach(overlay => {
        overlay.addEventListener('click', function(e) {
            if (e.target === this) this.classList.remove('show');
        });
    });

    // Edit
    function editRanting(id, nama, status, cabang) {
        document.getElementById('edit-id').value = id;
        document.getElementById('edit-nama').value = nama;
        document.getElementById('edit-status').value = status;
        document.getElementById('edit-cabang').value = cabang;
        openModal('modal-edit');
    }

    // Delete
    let deleteTarget = null;
    function confirmDelete(id, nama) {
        deleteTarget = id;
        document.getElementById('delete-confirm-text').innerHTML =
            `Apakah Anda yakin ingin menghapus <strong>${nama}</strong>? Tindakan ini tidak dapat dibatalkan.`;
        openModal('modal-delete');
    }

    // View detail
    function viewDetail(id) {
        alert('Detail ranting: ' + id + '\n(Sambungkan ke halaman detail Anda di sini)');
    }

    // Submit
    function submitForm(action) {
        // In real app: submit via AJAX or form POST
        const messages = {
            tambah: 'Data ranting berhasil ditambahkan!',
            edit: 'Data ranting berhasil diperbarui!',
            delete: 'Data ranting berhasil dihapus!'
        };
        alert(messages[action]);
        closeModal('modal-tambah');
        closeModal('modal-edit');
        closeModal('modal-delete');
    }

    // Client-side search filter
    function filterTable(query) {
        const rows = document.querySelectorAll('#rantingTable tbody tr');
        query = query.toLowerCase();
        rows.forEach(row => {
            const text = row.textContent.toLowerCase();
            row.style.display = text.includes(query) ? '' : 'none';
        });
    }
</script>
</body>
</html>