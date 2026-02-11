<?php
session_start();
include 'config/koneksi.php';
?>
<!doctype html>
<html lang="en">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@4.4.1/dist/css/bootstrap.min.css">
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.12.0/css/all.min.css">
  <title>Acia Accessories</title>
  <style>
    .custom-navbar { background-color: #ff0099 !important; }
    .sidebar-menu .nav-link { color: #333; padding: 15px 20px; border-bottom: 1px solid #eee; }
    .sidebar-menu .active { background-color: #ffecf7; color: #ff0099 !important; font-weight: bold; }
    .card-produk { border: none; border-radius: 15px; overflow: hidden; transition: 0.3s; }
    .card-produk:hover { transform: translateY(-5px); box-shadow: 0 10px 20px rgba(0,0,0,0.1) !important; }
  </style>
</head>
<body class="bg-light">

<nav class="navbar navbar-expand-lg navbar-dark custom-navbar sticky-top shadow-sm">
  <div class="container">
    <a class="navbar-brand font-weight-bold" href="index.php">ACIA ACCESSORIES</a>
    <div class="collapse navbar-collapse" id="navRes">
      <ul class="navbar-nav ml-auto align-items-center">
        <li class="nav-item"><a class="nav-link text-white" href="index.php">Home</a></li>
        <li class="nav-item">
            <a class="nav-link text-white" href="keranjang.php">
                <i class="fas fa-shopping-cart"></i>
                <span class="badge badge-pill badge-warning">
                    <?= isset($_SESSION['keranjang']) ? count($_SESSION['keranjang']) : 0; ?>
                </span>
            </a>
        </li>
        <?php if(isset($_SESSION['login'])): ?>
            <li class="nav-item"><span class="nav-link text-white font-weight-bold ml-2">Halo, <?= $_SESSION['nama']; ?></span></li>
            <li class="nav-item"><a class="nav-link btn btn-sm btn-light text-danger ml-2 px-3" href="logout.php">Logout</a></li>
        <?php else: ?>
            <li class="nav-item"><a class="nav-link text-white" href="login.php">Login</a></li>
        <?php endif; ?>
      </ul>
    </div>
  </div>
</nav>

<div class="container-fluid">
  <div class="row">
    <div class="col-md-2 p-0 min-vh-100 bg-white shadow-sm d-none d-md-block">
      <div class="sidebar-menu pt-2">
        <a class="nav-link active" href="index.php"><i class="fas fa-th-large mr-2"></i> Semua Produk</a>
        <a class="nav-link" href="#"><i class="fas fa-heart mr-2"></i> Favorit</a>
        <a class="nav-link" href="admin_pesanan.php"><i class="fas fa-shopping-bag mr-2"></i> Pesanan</a>
      </div>
    </div>

    <div class="col-md-10 p-4">
      <div class="mb-4 rounded shadow-sm overflow-hidden">
          <img src="assets/img/slider1.png" class="d-block w-100" style="height:300px; object-fit:cover;">
      </div>

      <h5 class="mb-4 font-weight-bold text-secondary">Koleksi Terbaru</h5>

      <div class="row">
        <?php
        $query = mysqli_query($conn, "SELECT * FROM produk");
        while($data = mysqli_fetch_array($query)){
            // KITA SIAPKAN VARIABEL BIAR TIDAK TABRAKAN TANDA PETIK
            $id    = $data['id'];
            $nama  = urlencode($data['nama_produk']);
            $harga = $data['harga'];
            $img   = $data['gambar'];
            
            // Link untuk tombol
            $url_keranjang = "keranjang.php?aksi=tambah&id=$id&nama=$nama&harga=$harga&gambar=$img";
            $url_beli      = "checkout.php?nama=$nama&harga=$harga";
        ?>
        <div class="col-6 col-md-3 mb-4">
          <div class="card card-produk shadow-sm h-100">
            <img src="assets/img/<?= $img ?>" class="card-img-top" style="height:200px; object-fit:cover;">
            <div class="card-body p-3 text-center">
              <p class="mb-1 text-muted small">AKSESORIS</p>
              <h6 class="font-weight-bold mb-2"><?= $data['nama_produk'] ?></h6>
              <p class="text-danger font-weight-bold mb-3">Rp <?= number_format($harga, 0, ',', '.') ?></p>
              
              <a href="<?= $url_keranjang ?>" class="btn btn-outline-primary btn-block btn-sm mb-2">
                  <i class="fas fa-cart-plus"></i> Keranjang
              </a>

              <a href="<?= $url_beli ?>" class="btn btn-primary btn-block btn-sm">
                  Beli Sekarang
              </a>
            </div>
          </div>
        </div>
        <?php } ?>
      </div>
    </div>
  </div>
</div>

<script src="https://code.jquery.com/jquery-3.4.1.slim.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@4.4.1/dist/js/bootstrap.min.js"></script>
</body>
</html>