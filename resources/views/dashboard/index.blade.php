<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1" />
    <title>Dashboard</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet" />
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    <style>
        /* Styling sederhana sesuai gambar */
        body { background-color: #f9fdfb; }
        .sidebar { background-color: #3bb77e; height: 100vh; }
        .card { margin-bottom: 20px; }
        .donut-chart {
            width: 150px;
            height: 150px;
            margin: auto;
        }
    </style>
</head>
<body>

<div class="d-flex">
  <div class="sidebar p-3 text-white" style="width: 80px;">
    <!-- Sidebar icons hanya sebagai placeholder -->
    <div class="mb-4">🏠</div>
    <div class="mb-4">📊</div>
    <div class="mb-4">👥</div>
    <div class="mb-4">🏫</div>
    <div class="mb-4">?</div>
  </div>

  <div class="container-fluid p-3">
    <h2>Dashboard</h2>

    <!-- Cards data utama -->
    <div class="row mb-4">
      <div class="col-md-2">
        <div class="card p-3">
          <small class="text-success">JUMLAH ANGGOTA</small>
          <h4>{{ $data['jumlah_anggota'] }}</h4>
        </div>
      </div>
      <div class="col-md-2">
        <div class="card p-3">
          <small class="text-primary">JUMLAH AUM</small>
          <h4>{{ $data['jumlah_aum'] }}</h4>
        </div>
      </div>
      <div class="col-md-2">
        <div class="card p-3">
          <small class="text-warning">TOTAL ASSET</small>
          <h4>{{ $data['total_asset'] }}</h4>
        </div>
      </div>
      <div class="col-md-2">
        <div class="card p-3">
          <small class="text-info">JUMLAH MASJID</small>
          <h4>{{ $data['jumlah_masjid'] }}</h4>
        </div>
      </div>
      <div class="col-md-2">
        <div class="card p-3">
          <small class="text-danger">JUMLAH SEKOLAH</small>
          <h4>{{ $data['jumlah_sekolah'] }}</h4>
        </div>
      </div>
    </div>

<div class="row mb-4 g-3">
    <!-- 1. Growth Chart (35%) -->
    <div class="col-xl-4 col-lg-5 col-md-12">
        <div class="card p-3 dashboard-card">
            <h6 class="mb-3 fw-bold text-primary">Pertumbuhan Warga</h6>
            <div style="height: 260px;">
                <canvas id="growthChart"></canvas>
            </div>
        </div>
    </div>

    <!-- 2. Guru Murid (20%) -->
    <div class="col-xl-2 col-lg-3 col-md-6">
        <div class="card p-3 dashboard-card text-center">
            <h6 class="mb-3 fw-bold text-success">Rasio Guru Murid</h6>
            <canvas id="guruMuridChart" class="donut-chart"></canvas>
            <div class="mt-2">
                <span class="badge bg-primary w-100 mb-1 d-block fs-6 py-1">Guru: {{ $data['rasio_guru_murid']['guru'] }}</span>
                <span class="badge bg-success w-100 d-block fs-6 py-1">Murid: {{ $data['rasio_guru_murid']['murid'] }}</span>
            </div>
        </div>
    </div>

   
     <!-- 3. Kegiatan Terdekat (25%) -->
    <div class="col-xl-3 col-lg-4 col-md-6">
        <div class="card p-3" style="height: 320px;">
            <h6 class="mb-3 fw-bold text-info">Kegiatan Terdekat</h6>
            <ul class="list-unstyled">
                @foreach ($data['kegiatan_terdekat'] as $kegiatan)
                    <li class="mb-3 p-2 border-bottom border-light">
                        <div class="fw-bold text-primary small">{{ $kegiatan['date'] }}</div>
                        <div class="fw-semibold small">{{ $kegiatan['title'] }}</div>
                        <small class="text-muted">{{ $kegiatan['desc'] }}</small>
                    </li>
                @endforeach
            </ul>
        </div>
    </div>

    <!-- 4. RASIO KE AKTIFAN (20%) - FIXED! -->
    <div class="col-xl-3 col-lg-4 col-md-6 col-sm-12">
        <div class="card p-3 dashboard-card text-center">
            <h6 class="mb-3 fw-bold text-warning">Rasio Keaktifan Anggota</h6>
            <canvas id="keaktifanChart" class="donut-chart"></canvas>
            <div class="mt-3">
                <span class="badge bg-success mb-1 w-100 fs-6 py-1 d-block">Aktif {{ $data['rasio_keaktifan_anggota']['aktif'] }}%</span>
                <span class="badge bg-secondary mb-1 w-100 fs-6 py-1 d-block">Vakum {{ $data['rasio_keaktifan_anggota']['vakum'] }}%</span>
                <span class="badge bg-danger w-100 fs-6 py-1 d-block">Tidak Aktif {{ $data['rasio_keaktifan_anggota']['tidak_aktif'] }}%</span>
            </div>
        </div>
    </div>
</div>
<!-- Row 3: Siswa | Pencapaian | Pemasukan - SEJAJAR! -->
<div class="row mb-3 g-2">
    <!-- 1. Grafik Siswa (40%) -->
    <div class="col-xl-4 col-lg-5 col-md-10">
        <div class="card p-3 dashboard-card">
            <h6 class="mb-3 fw-bold text-primary">Jumlah Siswa Pertahun</h6>
            <div style="height: 280px;">
                <canvas id="siswaChart"></canvas>
            </div>
        </div>
    </div>

    <!-- 2. Pencapaian Program (25%) -->
    <div class="col-xl-3 col-lg-3 col-md-6">
        <div class="card p-3 dashboard-card text-center">
            <h6 class="mb-3 fw-bold text-success">Pencapaian Program</h6>
            <canvas id="pencapaianChart" class="donut-chart"></canvas>
            <h4 class="text-success mt-3">{{ $data['persentase_pencapaian'] }}%</h4>
            <small class="text-muted">Progress</small>
        </div>
    </div>

    <!-- 3. Pemasukan vs Pengeluaran (35%) - BARU SEJAJAR! -->
    <div class="col-xl-4 col-lg-6 col-md-12">
        <div class="card p-3 dashboard-card">
            <h6 class="mb-3 fw-bold text-info">Pemasukan vs Pengeluaran</h6>
            <div style="height: 280px;">
                <canvas id="pemasukanChart"></canvas>
            </div>
        </div>
    </div>
</div>

<script>
    // Chart Grafik Pertumbuhan Warga
    const ctxGrowth = document.getElementById('growthChart').getContext('2d');
    const growthChart = new Chart(ctxGrowth, {
        type: 'line',
        data: {
            labels: @json($data['grafik_pertumbuhan_warga']['dates']),
            datasets: [{
                label: 'Masuk',
                data: @json($data['grafik_pertumbuhan_warga']['masuk']),
                borderColor: '#3bb77e',
                fill: false,
                tension: 0.3
            },{
                label: 'Keluar',
                data: @json($data['grafik_pertumbuhan_warga']['keluar']),
                borderColor: '#e74c3c',
                fill: false,
                tension: 0.3
            }],
        },
        options: {responsive:true, interaction:{mode:'index'}}
    });

    // Donut Guru vs Murid
    const ctxGuruMurid = document.getElementById('guruMuridChart').getContext('2d');
    const guruMuridChart = new Chart(ctxGuruMurid, {
        type: 'doughnut',
        data: {
            labels: ['Guru', 'Murid'],
            datasets: [{
                data: [{{ $data['rasio_guru_murid']['guru'] }}, {{ $data['rasio_guru_murid']['murid'] }}],
                backgroundColor: ['#007bff', '#28a745'],
            }],
        },
        options: {responsive:true, cutout:'70%'}
    });

    // Donut Rasio Keaktifan Anggota
    const ctxKeaktifan = document.getElementById('keaktifanChart').getContext('2d');
    const keaktifanChart = new Chart(ctxKeaktifan, {
        type: 'doughnut',
        data: {
            labels: ['Aktif', 'Vakum', 'Tidak Aktif'],
            datasets: [{
                data: [{{ $data['rasio_keaktifan_anggota']['aktif'] }}, {{ $data['rasio_keaktifan_anggota']['vakum'] }}, {{ $data['rasio_keaktifan_anggota']['tidak_aktif'] }}],
                backgroundColor: ['#28a745', '#6c757d', '#dc3545'],
            }],
        },
        options: {responsive:true, cutout:'70%'}
    });

    // Grafik Jumlah Siswa
    const ctxSiswa = document.getElementById('siswaChart').getContext('2d');
    const siswaChart = new Chart(ctxSiswa, {
        type: 'line',
        data: {
            labels: @json($data['grafik_jumlah_siswa']['years']),
            datasets: [
                {
                    label: 'SMP',
                    data: @json($data['grafik_jumlah_siswa']['smp']),
                    borderColor: '#007bff',
                    fill: false,
                    tension: 0.4
                }, {
                    label: 'SMA',
                    data: @json($data['grafik_jumlah_siswa']['sma']),
                    borderColor: '#28a745',
                    fill: false,
                    tension: 0.4
                }, {
                    label: 'SMK',
                    data: @json($data['grafik_jumlah_siswa']['smk']),
                    borderColor: '#ffc107',
                    fill: false,
                    tension: 0.4
                }, {
                    label: 'Umum',
                    data: @json($data['grafik_jumlah_siswa']['umum']),
                    borderColor: '#dc3545',
                    fill: false,
                    tension: 0.4
                }
            ]
        },
        options: {responsive:true, interaction:{mode:'index'}}
    });

    // Persentase Pencapaian Program Kerja (Doughnut chart)
    const ctxPencapaian = document.getElementById('pencapaianChart').getContext('2d');
    const pencapaianChart = new Chart(ctxPencapaian, {
        type: 'doughnut',
        data: {
            labels: ['Progress', 'Remaining'],
            datasets: [{
                data: [{{ $data['persentase_pencapaian'] }}, 100-{{ $data['persentase_pencapaian'] }}],
                backgroundColor: ['#28a745', '#e9ecef'],
            }],
        },
        options: {responsive:true, cutout:'80%', circumference: 180, rotation: 270}
    });

    // Grafik Pemasukan vs Pengeluaran Asset
    const ctxPemasukan = document.getElementById('pemasukanChart').getContext('2d');
    const pemasukanChart = new Chart(ctxPemasukan, {
        type: 'line',
        data: {
            labels: @json($data['grafik_pemasukan_pengeluaran']['months']),
            datasets: [
                {
                    label: 'Pemasukan',
                    data: @json($data['grafik_pemasukan_pengeluaran']['pemasukan']),
                    borderColor: '#28a745',
                    fill: false,
                    tension: 0.4
                },
                {
                    label: 'Pengeluaran',
                    data: @json($data['grafik_pemasukan_pengeluaran']['pengeluaran']),
                    borderColor: '#dc3545',
                    fill: false,
                    tension: 0.4
                }
            ]
        },
        options: {responsive:true, interaction:{mode:'index'}}
    });
</script>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>