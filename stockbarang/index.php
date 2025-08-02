<?php
require 'function.php';
require 'cek.php';
?>
<!DOCTYPE html>
<html lang="en">
    <head>
        <meta charset="utf-8" />
        <meta http-equiv="X-UA-Compatible" content="IE=edge" />
        <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no" />
        <meta name="description" content="Dashboard stok barang" />
        <meta name="author" content="" />
        <title>Dashboard - Stock Barang</title>
        <link href="https://cdn.jsdelivr.net/npm/simple-datatables@7.1.2/dist/style.min.css" rel="stylesheet" />
        <link href="css/styles.css" rel="stylesheet" />
        <link href="https://fonts.googleapis.com/css2?family=Montserrat:wght@600;700&display=swap" rel="stylesheet">
        <style>
            body {
                font-family: 'Montserrat', sans-serif;
                background: linear-gradient(135deg, #4e73df 0%, #224abe 100%);
                min-height: 100vh;
            }
            .header-logo {
                width: 60px;
                margin-right: 15px;
            }
            .dashboard-header {
                display: flex;
                align-items: center;
                margin-bottom: 10px;
            }
            .dashboard-title {
                font-size: 2.2rem;
                font-weight: 700;
                color: #224abe;
                margin-bottom: 0;
            }
            .dashboard-desc {
                color: #6c757d;
                margin-bottom: 25px;
                font-size: 1.1rem;
            }
            .card {
                border-radius: 1rem;
                box-shadow: 0 8px 32px 0 rgba(31, 38, 135, 0.15);
                animation: fadeIn 1s;
            }
            @keyframes fadeIn {
                from { opacity: 0; transform: translateY(30px); }
                to { opacity: 1; transform: translateY(0); }
            }
            .btn-primary, .btn-info {
                font-weight: 600;
                border-radius: 0.5rem;
                transition: 0.2s;
            }
            .btn-primary:hover, .btn-info:hover {
                filter: brightness(0.95);
                transform: translateY(-2px) scale(1.03);
            }
            .table {
                border-radius: 0.7rem !important;
                overflow: hidden !important;
                background: #fff !important;
            }
            .table thead {
                background: #224abe !important;
                color: #fff !important;
            }
            .table-striped tbody tr:nth-of-type(odd) {
                background-color: #f2f6fc !important;
            }
            .table-hover tbody tr:hover {
                background-color: #e9ecef !important;
            }
            .table td, .table th {
                vertical-align: middle !important;
            }
            .btn-warning, .btn-danger {
                font-weight: 600;
                border-radius: 0.4rem;
            }
            .btn-warning i, .btn-danger i {
                margin-right: 4px;
            }
        </style>
        <script src="https://use.fontawesome.com/releases/v6.3.0/js/all.js" crossorigin="anonymous"></script>
    </head>
    <body class="sb-nav-fixed">
        <nav class="sb-topnav navbar navbar-expand navbar-dark bg-dark" style="padding-top: 18px; padding-bottom: 18px;">
            <a class="navbar-brand ps-3 d-flex align-items-center" href="index.php" style="gap: 12px;">
                <img src="https://cdn-icons-png.flaticon.com/512/3135/3135715.png" class="header-logo" alt="Logo">
                <span style="font-size: 1.3rem; font-weight: 700;">UD Asrofi</span>
            </a>
            <button class="btn btn-link btn-sm order-1 order-lg-0 me-4 me-lg-0" id="sidebarToggle" href="#!"><i class="fas fa-bars"></i></button>
        </nav>
        <div id="layoutSidenav">
            <div id="layoutSidenav_nav">
                <nav class="sb-sidenav accordion sb-sidenav-dark" id="sidenavAccordion">
                    <div class="sb-sidenav-menu">
                        <div class="nav">
                             <a class="nav-link" href="dashboard.php">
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
                        <div class="dashboard-header mt-4 mb-2">
                            <img src="https://cdn-icons-png.flaticon.com/512/3135/3135715.png" class="header-logo" alt="Logo">
                            <div>
                                <h1 class="dashboard-title">Stock Barang</h1>
                            </div>
                        </div>
                        <div class="card mb-4">
                            <div class="card-header d-flex justify-content-between align-items-center">
                                <div>
                                    <button type="button" class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#myModal">
                                        <i class="fas fa-plus"></i> Tambah Barang
                                    </button>
                                    <a href="export.php" class="btn btn-info ms-2"><i class="fas fa-file-export"></i> Export Stok Barang</a>
                                </div>
                            </div>
                            <div class="card-body">
                                <hr style="border: 2px solid #224abe; margin-bottom: 20px;">
                                <div class="table-responsive">
                                    <table class="table table-bordered table-striped table-hover" id="datatablesSimple" width="100%" cellspacing="0">
                                        <thead>
                                            <tr>
                                                <th>ID Barang</th>
                                                <th>Nama Barang</th>
                                                <th>Deskripsi</th>
                                                <th>Stok</th>
                                                <th>Aksi</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            <?php
                                            $ambilsemuadatastok = mysqli_query($conn,"select * from stokbarang");
                                            while($data=mysqli_fetch_array($ambilsemuadatastok)){
                                                $namabarang = $data['namabarang'];
                                                $deskripsi = $data['deskripsi'];
                                                $stok = $data['stok'];
                                                $idb = $data['idbarang'];
                                            ?>
                                            <tr>
                                                <td><?=$idb;?></td>
                                                <td><?=$namabarang;?></td>
                                                <td><?=$deskripsi;?></td>
                                                <td><?=$stok;?></td>
                                                <td>
                                                    <button type="button" class="btn btn-warning btn-sm" data-bs-toggle="modal" data-bs-target="#edit<?=$idb;?>">
                                                        <i class="fas fa-edit"></i> Edit
                                                    </button>
                                                    <button type="button" class="btn btn-danger btn-sm" data-bs-toggle="modal" data-bs-target="#delete<?=$idb;?>">
                                                        <i class="fas fa-trash"></i> Delete
                                                    </button>
                                                </td>
                                            </tr>
                                            <!-- Modal Delete -->
                                            <div class="modal fade" id="delete<?=$idb;?>">
                                                <div class="modal-dialog">
                                                    <div class="modal-content">
                                                        <div class="modal-header">
                                                            <h4 class="modal-title">Hapus Barang</h4>
                                                            <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                                                        </div>
                                                        <form method="post">
                                                            <div class="modal-body">
                                                                Apakah Anda yakin ingin menghapus <b><?=$namabarang;?></b>?
                                                                <input type="hidden" name="idb" value="<?=$idb;?>">
                                                                <br><br>
                                                                <button type="submit" class="btn btn-danger" name="hapusbarang">Hapus</button>
                                                            </div>
                                                        </form>
                                                    </div>
                                                </div>
                                            </div>
                                            <!-- Modal Edit -->
                                            <div class="modal fade" id="edit<?=$idb;?>">
                                                <div class="modal-dialog">
                                                    <div class="modal-content">
                                                        <div class="modal-header">
                                                            <h4 class="modal-title">Edit Barang</h4>
                                                            <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                                                        </div>
                                                        <form method="post">
                                                            <div class="modal-body">
                                                                <input type="text" name="namabarang" value="<?=$namabarang;?>" class="form-control mb-2" required>
                                                                <input type="text" name="deskripsi" value="<?=$deskripsi;?>" class="form-control mb-2" required>
                                                                <input type="number" name="stok" value="<?=$stok;?>" class="form-control mb-2" required>
                                                                <input type="hidden" name="idb" value="<?=$idb;?>">
                                                                <button type="submit" class="btn btn-primary" name="updatebarang">Submit</button>
                                                            </div>
                                                        </form>
                                                    </div>
                                                </div>
                                            </div>
                                            <?php } ?>
                                        </tbody>
                                    </table>
                                </div>
                            </div>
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
        <script src="https://cdnjs.cloudflare.com/ajax/libs/Chart.js/2.8.0/Chart.min.js" crossorigin="anonymous"></script>
        <script src="assets/demo/chart-area-demo.js"></script>
        <script src="assets/demo/chart-bar-demo.js"></script>
        <script src="https://cdn.jsdelivr.net/npm/simple-datatables@7.1.2/dist/umd/simple-datatables.min.js" crossorigin="anonymous"></script>
        <script src="js/datatables-simple-demo.js"></script>
    </body>

<div class="modal fade" id="myModal">
  <div class="modal-dialog">
    <div class="modal-content">

      <!-- Modal Header -->
      <div class="modal-header">
        <h4 class="modal-title">Tambah Barang</h4>
        <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
      </div>

      <!-- Modal body -->
      <form method="post">
      <div class="modal-body">
      <input type="text" name="namabarang" placeholder="Nama Barang" class="form-control" required>
      <br>
      <input type="text" name="deskripsi" placeholder="Deskripsi Barang" class="form-control" required>
      <br>
      <input type="number" name="stok" placeholder="stok" class="form-control" required>
      <br>
      <button type="submit" class="btn btn-primary" name="addnewbarang">Submit</button>
      </div>
      </form>

    </div>
  </div>
</div>
</html>
