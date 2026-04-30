<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Manajemen Organisasi > Cabang</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        .status-aktif {
            background-color: #28a745;
            color: white;
            padding: 5px 10px;
            border-radius: 10px;
        }
        .status-nonaktif {
            background-color: #dc3545;
            color: white;
            padding: 5px 10px;
            border-radius: 10px;
        }
        .status-kurangaktif {
            background-color: #17a2b8;
            color: white;
            padding: 5px 10px;
            border-radius: 10px;
        }
        .btn-icon {
            width: 32px;
            height: 32px;
            padding: 4px 8px;
        }
        .sidebar {
            width: 60px;
            background: #2ecc71;
            height: 100vh;
            position: fixed;
            top: 0;
            left: 0;
            padding-top: 20px;
            color: white;
            display: flex;
            flex-direction: column;
            align-items: center;
            gap: 20px;
        }
        .sidebar i {
            font-size: 24px;
        }
        .main-content {
            margin-left: 70px;
            padding: 20px;
        }
    </style>
    <script src="https://kit.fontawesome.com/a81368914c.js" crossorigin="anonymous"></script>
</head>
<body>

    <div class="sidebar">
        <div><i class="fas fa-apple-alt"></i></div>
        <div><i class="fas fa-th-large"></i></div>
        <div><i class="fas fa-book"></i></div>
        <div><i class="fas fa-users"></i></div>
        <div><i class="fas fa-stopwatch"></i></div>
        <div><i class="fas fa-envelope"></i></div>
        <div><i class="fas fa-power-off"></i></div>
    </div>

    <div class="main-content">
        <div class="d-flex justify-content-between align-items-center mb-3">
            <h4><b>Manajemen Organisasi</b> &gt; Cabang</h4>
            <div class="d-flex align-items-center gap-3">
                <div>ALESER TARIKH OMAR <img src="https://ui-avatars.com/api/?name=A+T+O&background=007bff&color=fff" class="rounded-circle" width="40" height="40"></div>
            </div>
        </div>

        <div class="d-flex justify-content-between align-items-center mb-3">
            <div>
                <label for="sort" class="me-2">Urut berdasarkan:</label>
                <select id="sort" class="form-select d-inline-block" style="width: 200px;">
                    <option value="baru_ditambahkan">baru ditambahkan</option>
                    <option value="nama">Nama Cabang</option>
                    <option value="status">Status</option>
                </select>
            </div>
            <div class="d-flex align-items-center gap-2">
                <button class="btn btn-success"><i class="fas fa-plus"></i> TAMBAH DATA</button>
                <button class="btn btn-primary"><i class="fas fa-file-pdf"></i> CETAK PDF</button>
                <input type="text" id="search" placeholder="Cari data..." class="form-control ms-2" style="width: 180px;">
            </div>
        </div>

        <table class="table table-striped table-bordered align-middle text-center">
            <thead style="background-color: #7bcfca;">
                <tr>
                    <th>NO</th>
                    <th>ID</th>
                    <th>NAMA CABANG</th>
                    <th>STATUS</th>
                    <th>OPSI</th>
                </tr>
            </thead>
            <tbody id="tableBody">
                @foreach ($data as $item)
                    <tr>
                        <td>{{ $item['no'] }}</td>
                        <td>{{ $item['id'] }}</td>
                        <td>{{ $item['nama_cabang'] }}</td>
                        <td>
                            @if($item['status'] == 'AKTIF')
                                <span class="status-aktif">AKTIF</span>
                            @elseif($item['status'] == 'NONAKTIF')
                                <span class="status-nonaktif">NONAKTIF</span>
                            @else
                                <span class="status-kurangaktif">KURANG AKTIF</span>
                            @endif
                        </td>
                        <td>
                            <button class="btn btn-secondary btn-icon" title="View"><i class="fas fa-eye"></i></button>
                            <button class="btn btn-warning btn-icon" title="Edit"><i class="fas fa-pencil-alt"></i></button>
                            <button class="btn btn-danger btn-icon" title="Delete"><i class="fas fa-trash-alt"></i></button>
                        </td>
                    </tr>
                @endforeach
            </tbody>
        </table>

        <div class="d-flex justify-content-between">
            <div>Menunjukan 1 sampai 10 dari 10 entri</div>
            <div>
                <button class="btn btn-light btn-sm">Sebelumnya</button>
                <button class="btn btn-success btn-sm">Berikutnya</button>
            </div>
        </div>
    </div>

</body>
</html>