<?php
require 'function.php';
require 'cek.php';

// Total barang
$total_barang = mysqli_fetch_array(mysqli_query($conn, "SELECT COUNT(*) as total FROM stokbarang"))['total'];
// Total stok
$total_stok = mysqli_fetch_array(mysqli_query($conn, "SELECT SUM(stok) as total FROM stokbarang"))['total'];
// Barang masuk hari ini
$today = date('Y-m-d');
$masuk_today = mysqli_fetch_array(mysqli_query($conn, "SELECT SUM(qty) as total FROM `barang masuk` WHERE DATE(tanggal) = '$today'"))['total'];
if($masuk_today === null) $masuk_today = 0;
// Barang keluar hari ini
$keluar_today = mysqli_fetch_array(mysqli_query($conn, "SELECT SUM(qty) as total FROM barangkeluar WHERE DATE(tanggal) = '$today'"))['total'];
if($keluar_today === null) $keluar_today = 0;

// Ambil data barang masuk per bulan (tahun berjalan)
$year = date('Y');
$barang_masuk_per_bulan = array_fill(1, 12, 0);
$q_masuk = mysqli_query($conn, "SELECT MONTH(tanggal) as bulan, SUM(qty) as total FROM `barang masuk` WHERE YEAR(tanggal) = '$year' GROUP BY bulan");
while($row = mysqli_fetch_assoc($q_masuk)) {
    $barang_masuk_per_bulan[(int)$row['bulan']] = (int)$row['total'];
}
// Ambil data barang keluar per bulan (tahun berjalan)
$barang_keluar_per_bulan = array_fill(1, 12, 0);
$q_keluar = mysqli_query($conn, "SELECT MONTH(tanggal) as bulan, SUM(qty) as total FROM barangkeluar WHERE YEAR(tanggal) = '$year' GROUP BY bulan");
while($row = mysqli_fetch_assoc($q_keluar)) {
    $barang_keluar_per_bulan[(int)$row['bulan']] = (int)$row['total'];
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8" />
    <meta http-equiv="X-UA-Compatible" content="IE=edge" />
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no" />
    <title>Dashboard</title>
    <link href="https://cdn.jsdelivr.net/npm/simple-datatables@7.1.2/dist/style.min.css" rel="stylesheet" />
    <link href="css/styles.css" rel="stylesheet" />
    <link href="https://fonts.googleapis.com/css2?family=Montserrat:wght@600;700&display=swap" rel="stylesheet">
    <script src="https://use.fontawesome.com/releases/v6.3.0/js/all.js" crossorigin="anonymous"></script>
    <style>
        .stat-card {
            border-radius: 1rem;
            box-shadow: 0 8px 32px 0 rgba(31, 38, 135, 0.15);
            padding: 2rem 1.5rem;
            background: #fff;
            text-align: center;
            margin-bottom: 2rem;
            transition: 0.2s;
        }
        .stat-card:hover {
            box-shadow: 0 12px 40px 0 rgba(31, 38, 135, 0.18);
            transform: translateY(-4px) scale(1.02);
        }
        .stat-title {
            font-size: 1.1rem;
            color: #6c757d;
            margin-bottom: 0.5rem;
        }
        .stat-value {
            font-size: 2.2rem;
            font-weight: 700;
            color: #224abe;
        }
        .stat-icon {
            font-size: 2.5rem;
            color: #4e73df;
            margin-bottom: 0.5rem;
        }
    </style>
</head>
<body class="sb-nav-fixed">
    <nav class="sb-topnav navbar navbar-expand navbar-dark bg-dark" style="padding-top: 18px; padding-bottom: 18px;">
        <a class="navbar-brand ps-3 d-flex align-items-center" href="index.php" style="gap: 12px;">
            
            <span style="font-size: 1.3rem; font-weight: 700;">UD Asrofi</span>
        </a>
        <button class="btn btn-link btn-sm order-1 order-lg-0 me-4 me-lg-0" id="sidebarToggle" href="#!"><i class="fas fa-bars"></i></button>
    </nav>
    <div id="layoutSidenav">
        <div id="layoutSidenav_nav">
            <nav class="sb-sidenav accordion sb-sidenav-dark" id="sidenavAccordion">
                <div class="sb-sidenav-menu">
                    <div class="nav">
                        <a class="nav-link active" href="dashboard.php">
                            <div class="sb-nav-link-icon"><i class="fas fa-tachometer-alt"></i></div>
                            Dashboard
                        </a>
                        <a class="nav-link" href="index.php">
                            <div class="sb-nav-link-icon"><i class="fas fa-tachometer-alt"></i></div>
                            Stock Barang
                        </a>
                        <a class="nav-link" href="masuk.php">
                            <div class="sb-nav-link-icon"><i class="fas fa-tachometer-alt"></i></div>
                            Barang Masuk
                        </a>
                        <a class="nav-link" href="keluar.php">
                            <div class="sb-nav-link-icon"><i class="fas fa-tachometer-alt"></i></div>
                            Barang Keluar
                        </a>
                        <a class="nav-link" href="logout.php">
                            <div class="sb-nav-link-icon"><i class="fa fa-sign-out-alt"></i></div>
                            Logout
                        </a>
                    </div>
                </div>
            </nav>
        </div>
        <div id="layoutSidenav_content">
            <main>
                <div class="container-fluid px-4">
                    <div class="dashboard-header mt-4 mb-4">
                        <!-- <img src="https://cdn-icons-png.flaticon.com/512/3135/3135715.png" class="header-logo" alt="Logo"> -->
                        <div>
                            <h1 class="dashboard-title">Dashboard</h1>
                            <div class="dashboard-desc">Statistik utama stok barang dan aktivitas hari ini.</div>
                        </div>
                    </div>
                    <div class="row">
                        <div class="col-md-3">
                            <div class="stat-card">
                                <div class="stat-icon"><i class="fas fa-boxes"></i></div>
                                <div class="stat-title">Total Jenis Barang</div>
                                <div class="stat-value"><?php echo $total_barang; ?></div>
                            </div>
                        </div>
                        <div class="col-md-3">
                            <div class="stat-card">
                                <div class="stat-icon"><i class="fas fa-warehouse"></i></div>
                                <div class="stat-title">Total Stok Barang</div>
                                <div class="stat-value"><?php echo $total_stok; ?></div>
                            </div>
                        </div>
                        <div class="col-md-3">
                            <div class="stat-card">
                                <div class="stat-icon"><i class="fas fa-arrow-down"></i></div>
                                <div class="stat-title">Barang Masuk Hari Ini</div>
                                <div class="stat-value"><?php echo $masuk_today; ?></div>
                            </div>
                        </div>
                        <div class="col-md-3">
                            <div class="stat-card">
                                <div class="stat-icon"><i class="fas fa-arrow-up"></i></div>
                                <div class="stat-title">Barang Keluar Hari Ini</div>
                                <div class="stat-value"><?php echo $keluar_today; ?></div>
                            </div>
                        </div>
                    </div>
                </div>
                <!-- Grafik Tahunan -->
                <div class="card mb-4">
                    <div class="card-header">
                        <h5 class="mb-0"><i class="fas fa-chart-bar me-2"></i>Grafik Barang Masuk & Keluar per Bulan (Tahun Ini)</h5>
                    </div>
                    <div class="card-body">
                        <canvas id="chartTahunan" height="80"></canvas>
                    </div>
                </div>
            </main>
            <footer class="py-4 bg-light mt-auto">
                <div class="container-fluid px-4">
                    <div class="d-flex align-items-center justify-content-between small">
                        <div class="text-muted">UD Asrofi</div>
                    </div>
                </div>
            </footer>
        </div>
    </div>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.2.3/dist/js/bootstrap.bundle.min.js" crossorigin="anonymous"></script>
    <script src="js/scripts.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.1/dist/chart.umd.min.js"></script>
    <script>
const bulan = ['Jan', 'Feb', 'Mar', 'Apr', 'Mei', 'Jun', 'Jul', 'Agu', 'Sep', 'Okt', 'Nov', 'Des'];
const barangMasuk = <?php echo json_encode(array_values($barang_masuk_per_bulan)); ?>;
const barangKeluar = <?php echo json_encode(array_values($barang_keluar_per_bulan)); ?>;
const ctx = document.getElementById('chartTahunan').getContext('2d');
new Chart(ctx, {
    type: 'bar',
    data: {
        labels: bulan,
        datasets: [
            {
                label: 'Barang Masuk',
                data: barangMasuk,
                backgroundColor: 'rgba(78, 115, 223, 0.7)',
                borderColor: 'rgba(78, 115, 223, 1)',
                borderWidth: 1
            },
            {
                label: 'Barang Keluar',
                data: barangKeluar,
                backgroundColor: 'rgba(231, 74, 59, 0.7)',
                borderColor: 'rgba(231, 74, 59, 1)',
                borderWidth: 1
            }
        ]
    },
    options: {
        responsive: true,
        plugins: {
            legend: { position: 'top' },
            title: { display: false }
        },
        scales: {
            y: { beginAtZero: true }
        }
    }
});
</script>
</body>
</html>
