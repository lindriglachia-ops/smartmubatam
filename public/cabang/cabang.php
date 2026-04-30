<?php
// Simulasi data cabang
$cabang_data = [
    ['id' => 'CB001', 'nama' => 'Cabang Jakarta Pusat', 'status' => 'AKTIF'],
    ['id' => 'CB002', 'nama' => 'Cabang Surabaya Timur', 'status' => 'NONAKTIF'],
    ['id' => 'CB003', 'nama' => 'Cabang Bandung Barat', 'status' => 'KURANG AKTIF'],
    ['id' => 'CB004', 'nama' => 'Cabang Medan Utara', 'status' => 'AKTIF'],
    ['id' => 'CB005', 'nama' => 'Cabang Makassar Selatan', 'status' => 'NONAKTIF'],
    ['id' => 'CB006', 'nama' => 'Cabang Yogyakarta', 'status' => 'KURANG AKTIF'],
    ['id' => 'CB007', 'nama' => 'Cabang Semarang', 'status' => 'AKTIF'],
    ['id' => 'CB008', 'nama' => 'Cabang Palembang', 'status' => 'NONAKTIF'],
    ['id' => 'CB009', 'nama' => 'Cabang Balikpapan', 'status' => 'KURANG AKTIF'],
    ['id' => 'CB010', 'nama' => 'Cabang Batam', 'status' => 'AKTIF'],
];

$per_page = 10;
$page = isset($_GET['page']) ? (int)$_GET['page'] : 1;
$search = isset($_GET['search']) ? strtolower($_GET['search']) : '';
$sort = isset($_GET['sort']) ? $_GET['sort'] : 'baru';

// Filter data
$filtered = array_filter($cabang_data, function($row) use ($search) {
    return empty($search) || 
        str_contains(strtolower($row['id']), $search) || 
        str_contains(strtolower($row['nama']), $search) ||
        str_contains(strtolower($row['status']), $search);
});

// Sort
if ($sort === 'nama') {
    usort($filtered, fn($a, $b) => strcmp($a['nama'], $b['nama']));
} elseif ($sort === 'status') {
    usort($filtered, fn($a, $b) => strcmp($a['status'], $b['status']));
}

$total = count($filtered);
$total_pages = max(1, ceil($total / $per_page));
$page = min($page, $total_pages);
$offset = ($page - 1) * $per_page;
$paged = array_slice(array_values($filtered), $offset, $per_page);

function statusClass($status) {
    return match($status) {
        'AKTIF' => 'badge-aktif',
        'NONAKTIF' => 'badge-nonaktif',
        default => 'badge-kurang',
    };
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Manajemen Organisasi - Cabang</title>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css" rel="stylesheet">
    <style>
        *, *::before, *::after { box-sizing: border-box; margin: 0; padding: 0; }

        :root {
            --green-primary: #22a96a;
            --green-dark: #1a8a55;
            --green-light: #e8f8f1;
            --green-sidebar: #1e8c5c;
            --green-sidebar-dark: #156b46;
            --red: #e74c3c;
            --orange: #f39c12;
            --white: #ffffff;
            --bg: #f0faf5;
            --text: #1a2e25;
            --text-muted: #6b8a7a;
            --border: #d1ead9;
            --shadow: 0 4px 24px rgba(34,169,106,0.10);
            --radius: 14px;
            --radius-sm: 8px;
        }

        body {
            font-family: 'Plus Jakarta Sans', sans-serif;
            background: var(--bg);
            color: var(--text);
            display: flex;
            min-height: 100vh;
        }

        /* ── SIDEBAR ── */
        .sidebar {
            width: 72px;
            background: linear-gradient(180deg, var(--green-sidebar) 0%, var(--green-sidebar-dark) 100%);
            display: flex;
            flex-direction: column;
            align-items: center;
            padding: 18px 0 24px;
            gap: 8px;
            position: fixed;
            top: 0; left: 0; bottom: 0;
            z-index: 100;
            box-shadow: 2px 0 16px rgba(0,0,0,0.10);
        }

        .sidebar-logo {
            width: 44px; height: 44px;
            background: rgba(255,255,255,0.18);
            border-radius: 12px;
            display: flex; align-items: center; justify-content: center;
            margin-bottom: 12px;
        }
        .sidebar-logo i { color: #fff; font-size: 20px; }

        .sidebar-nav {
            display: flex; flex-direction: column;
            align-items: center; gap: 4px; width: 100%;
        }

        .nav-item {
            width: 46px; height: 46px;
            border-radius: 12px;
            display: flex; align-items: center; justify-content: center;
            color: rgba(255,255,255,0.65);
            cursor: pointer;
            transition: background .2s, color .2s;
            text-decoration: none;
        }
        .nav-item:hover, .nav-item.active {
            background: rgba(255,255,255,0.18);
            color: #fff;
        }
        .nav-item i { font-size: 18px; }

        .sidebar-toggle {
            margin-top: auto;
            width: 34px; height: 34px;
            background: rgba(255,255,255,0.15);
            border-radius: 50%;
            display: flex; align-items: center; justify-content: center;
            cursor: pointer;
            color: #fff;
        }

        /* ── MAIN ── */
        .main {
            margin-left: 72px;
            flex: 1;
            display: flex;
            flex-direction: column;
        }

        /* ── HEADER ── */
        .header {
            background: var(--white);
            padding: 0 36px;
            height: 70px;
            display: flex; align-items: center;
            justify-content: space-between;
            border-bottom: 1px solid var(--border);
            box-shadow: 0 2px 12px rgba(34,169,106,0.06);
            position: sticky; top: 0; z-index: 50;
        }

        .header-title {
            font-size: 22px;
            font-weight: 800;
            color: var(--text);
            letter-spacing: -0.5px;
        }

        .header-user {
            display: flex; align-items: center; gap: 12px;
        }
        .user-name {
            font-size: 13px; font-weight: 700;
            color: var(--text); letter-spacing: 0.5px;
            text-transform: uppercase;
        }
        .user-avatar {
            width: 40px; height: 40px; border-radius: 50%;
            background: linear-gradient(135deg, var(--green-primary), var(--green-dark));
            display: flex; align-items: center; justify-content: center;
            color: #fff; font-weight: 700; font-size: 14px;
            border: 2px solid var(--green-light);
        }

        /* ── CONTENT ── */
        .content {
            padding: 32px 36px;
            flex: 1;
        }

        /* ── TOOLBAR ── */
        .toolbar {
            display: flex;
            align-items: center;
            justify-content: space-between;
            margin-bottom: 18px;
            flex-wrap: wrap;
            gap: 14px;
        }

        .toolbar-left {
            display: flex; align-items: center; gap: 10px;
        }
        .sort-label {
            font-size: 13px; font-weight: 600; color: var(--text-muted);
        }
        .sort-select {
            padding: 7px 14px;
            border-radius: var(--radius-sm);
            border: 1.5px solid var(--border);
            font-family: inherit; font-size: 13px; font-weight: 600;
            color: var(--text);
            background: var(--white);
            cursor: pointer;
            outline: none;
            transition: border .2s;
        }
        .sort-select:focus { border-color: var(--green-primary); }

        .toolbar-right {
            display: flex; align-items: center; gap: 12px;
        }

        .search-wrap {
            display: flex; align-items: center; gap: 8px;
        }
        .search-label {
            font-size: 13px; font-weight: 600; color: var(--text-muted);
        }
        .search-input {
            padding: 8px 14px;
            border-radius: var(--radius-sm);
            border: 1.5px solid var(--border);
            font-family: inherit; font-size: 13px;
            background: var(--white);
            outline: none; width: 200px;
            transition: border .2s, box-shadow .2s;
        }
        .search-input:focus {
            border-color: var(--green-primary);
            box-shadow: 0 0 0 3px rgba(34,169,106,.12);
        }

        .btn {
            display: inline-flex; align-items: center; gap: 8px;
            padding: 9px 20px;
            border-radius: var(--radius-sm);
            font-family: inherit; font-size: 13px; font-weight: 700;
            cursor: pointer; border: none;
            transition: opacity .2s, transform .15s;
            text-decoration: none;
        }
        .btn:hover { opacity: .88; transform: translateY(-1px); }
        .btn:active { transform: scale(.97); }

        .btn-primary {
            background: linear-gradient(135deg, var(--green-primary), var(--green-dark));
            color: #fff;
            box-shadow: 0 4px 14px rgba(34,169,106,.3);
        }
        .btn-outline {
            background: var(--white);
            color: var(--green-primary);
            border: 2px solid var(--green-primary);
        }

        /* ── TABLE CARD ── */
        .table-card {
            background: var(--white);
            border-radius: var(--radius);
            box-shadow: var(--shadow);
            overflow: hidden;
            border: 1px solid var(--border);
        }

        table {
            width: 100%; border-collapse: collapse;
        }

        thead tr {
            background: linear-gradient(90deg, var(--green-primary) 0%, #29c97e 100%);
        }
        thead th {
            padding: 14px 16px;
            font-size: 12px; font-weight: 800;
            color: #fff; text-align: center;
            letter-spacing: 0.8px; text-transform: uppercase;
        }
        thead th:first-child { border-radius: 0; }

        tbody tr {
            border-bottom: 1px solid var(--border);
            transition: background .18s;
        }
        tbody tr:last-child { border-bottom: none; }
        tbody tr:hover { background: var(--green-light); }

        tbody td {
            padding: 13px 16px;
            font-size: 14px; font-weight: 500;
            color: var(--text); text-align: center;
        }

        /* ── BADGES ── */
        .badge {
            display: inline-block;
            padding: 5px 14px;
            border-radius: 999px;
            font-size: 11px; font-weight: 800;
            letter-spacing: 0.7px;
        }
        .badge-aktif { background: var(--green-primary); color: #fff; }
        .badge-nonaktif { background: var(--red); color: #fff; }
        .badge-kurang { background: var(--orange); color: #fff; }

        /* ── ACTION BUTTONS ── */
        .actions { display: flex; align-items: center; justify-content: center; gap: 7px; }

        .act-btn {
            width: 33px; height: 33px;
            border-radius: var(--radius-sm);
            border: none; cursor: pointer;
            display: flex; align-items: center; justify-content: center;
            font-size: 14px;
            transition: transform .15s, opacity .2s;
        }
        .act-btn:hover { transform: scale(1.12); opacity: .85; }

        .act-view  { background: #e2e8f0; color: #475569; }
        .act-edit  { background: #fef08a; color: #854d0e; }
        .act-delete{ background: #fecaca; color: #b91c1c; }

        /* ── FOOTER / PAGINATION ── */
        .table-footer {
            display: flex; align-items: center;
            justify-content: space-between;
            padding: 14px 22px;
            border-top: 1px solid var(--border);
            background: #f9fdfb;
            flex-wrap: wrap; gap: 10px;
        }
        .showing-text { font-size: 13px; color: var(--green-primary); font-weight: 600; }

        .pagination { display: flex; align-items: center; gap: 6px; }
        .page-btn {
            padding: 7px 15px;
            border-radius: var(--radius-sm);
            border: 1.5px solid var(--border);
            background: var(--white);
            font-size: 13px; font-weight: 700;
            color: var(--text); cursor: pointer;
            text-decoration: none;
            transition: background .18s, border-color .18s;
        }
        .page-btn:hover { border-color: var(--green-primary); color: var(--green-primary); }
        .page-btn.active {
            background: var(--green-primary);
            border-color: var(--green-primary);
            color: #fff;
        }
        .page-btn.disabled {
            opacity: .45; pointer-events: none;
        }
    </style>
</head>
<body>

<!-- SIDEBAR -->
<aside class="sidebar">
    <div class="sidebar-logo"><i class="fa-solid fa-mosque"></i></div>
    <nav class="sidebar-nav">
        <a href="#" class="nav-item"><i class="fa-solid fa-gauge-high"></i></a>
        <a href="#" class="nav-item"><i class="fa-solid fa-table-cells"></i></a>
        <a href="#" class="nav-item active"><i class="fa-solid fa-building"></i></a>
        <a href="#" class="nav-item"><i class="fa-solid fa-piggy-bank"></i></a>
        <a href="#" class="nav-item"><i class="fa-solid fa-calendar-days"></i></a>
    </nav>
    <div class="sidebar-toggle"><i class="fa-solid fa-chevron-right"></i></div>
</aside>

<!-- MAIN -->
<div class="main">

    <!-- HEADER -->
    <header class="header">
        <h1 class="header-title">Manajemen Organisasi &rsaquo; Cabang</h1>
        <div class="header-user">
            <span class="user-name">Aleser Tarikh Omar</span>
            <div class="user-avatar">AT</div>
        </div>
    </header>

    <!-- CONTENT -->
    <div class="content">

        <!-- TOOLBAR -->
        <form method="GET" id="filterForm">
            <div class="toolbar">
                <div class="toolbar-left">
                    <span class="sort-label">Urut berdasarkan</span>
                    <select name="sort" class="sort-select" onchange="document.getElementById('filterForm').submit()">
                        <option value="baru" <?= $sort==='baru'?'selected':'' ?>>baru ditambahkan</option>
                        <option value="nama" <?= $sort==='nama'?'selected':'' ?>>nama</option>
                        <option value="status" <?= $sort==='status'?'selected':'' ?>>status</option>
                    </select>
                </div>
                <div class="toolbar-right">
                    <div class="search-wrap">
                        <label class="search-label">Cari data :</label>
                        <input 
                            type="text" 
                            name="search" 
                            class="search-input" 
                            value="<?= htmlspecialchars($search) ?>"
                            placeholder="Ketik untuk mencari..."
                            onkeyup="this.form.submit()"
                        >
                    </div>
                    <a href="#" class="btn btn-primary"><i class="fa-solid fa-plus"></i> TAMBAH DATA</a>
                    <a href="#" class="btn btn-outline"><i class="fa-solid fa-file-pdf"></i> CETAK PDF</a>
                </div>
            </div>
            <input type="hidden" name="page" value="1">
        </form>

        <!-- TABLE -->
        <div class="table-card">
            <table>
                <thead>
                    <tr>
                        <th>NO</th>
                        <th>ID</th>
                        <th>NAMA CABANG</th>
                        <th>STATUS</th>
                        <th>OPSI</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if (empty($paged)): ?>
                    <tr>
                        <td colspan="5" style="padding:32px;color:var(--text-muted);font-style:italic;">
                            Tidak ada data ditemukan.
                        </td>
                    </tr>
                    <?php else: ?>
                    <?php foreach ($paged as $i => $row): $no = $offset + $i + 1; ?>
                    <tr>
                        <td><?= $no ?></td>
                        <td><?= htmlspecialchars($row['id']) ?></td>
                        <td><?= htmlspecialchars($row['nama']) ?></td>
                        <td>
                            <span class="badge <?= statusClass($row['status']) ?>">
                                <?= htmlspecialchars($row['status']) ?>
                            </span>
                        </td>
                        <td>
                            <div class="actions">
                                <button class="act-btn act-view" title="Lihat"><i class="fa-solid fa-eye"></i></button>
                                <button class="act-btn act-edit" title="Edit"><i class="fa-solid fa-pen"></i></button>
                                <button class="act-btn act-delete" title="Hapus" onclick="return confirm('Hapus cabang ini?')"><i class="fa-solid fa-trash"></i></button>
                            </div>
                        </td>
                    </tr>
                    <?php endforeach; ?>
                    <?php endif; ?>
                </tbody>
            </table>

            <!-- FOOTER PAGINATION -->
            <div class="table-footer">
                <span class="showing-text">
                    Menunjukan <?= $total > 0 ? $offset+1 : 0 ?> sampai <?= min($offset+$per_page, $total) ?> dari <?= $total ?> entri
                </span>
                <div class="pagination">
                    <a href="?page=<?= $page-1 ?>&search=<?= urlencode($search) ?>&sort=<?= $sort ?>" 
                       class="page-btn <?= $page<=1 ? 'disabled' : '' ?>">Sebelumnya</a>
                    <?php for ($p = 1; $p <= $total_pages; $p++): ?>
                    <a href="?page=<?= $p ?>&search=<?= urlencode($search) ?>&sort=<?= $sort ?>"
                       class="page-btn <?= $p===$page ? 'active' : '' ?>"><?= $p ?></a>
                    <?php endfor; ?>
                    <a href="?page=<?= $page+1 ?>&search=<?= urlencode($search) ?>&sort=<?= $sort ?>" 
                       class="page-btn <?= $page>=$total_pages ? 'disabled' : '' ?>">Berikutnya</a>
                </div>
            </div>
        </div><!-- /table-card -->

    </div><!-- /content -->
</div><!-- /main -->

</body>
</html>