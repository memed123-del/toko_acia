<?php
$nama  = $_GET['nama'] ?? '';
$harga = $_GET['harga'] ?? '';
?>


<!doctype html>
<html lang="en">
<head>
  <meta charset="utf-8">
  <title>Pembelian</title>
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@4.4.1/dist/css/bootstrap.min.css">
</head>
<body class="bg-light">

<div class="container mt-5">
  <div class="card shadow">
    <div class="card-header bg-warning font-weight-bold">
      Form Pembelian & Pembayaran
    </div>

    <div class="card-body">
      <form action="proses_bayar.php" method="POST">

        <div class="form-group">
          <label>Nama Produk</label>
          <input type="text" name="nama" class="form-control" value="<?= $nama ?>" readonly>
        </div>

        <div class="form-group">
          <label>Harga</label>
          <input type="text" name="harga" class="form-control" value="<?= $harga ?>" readonly>
        </div>

        <div class="form-group">
          <label>Nama Pembeli</label>
          <input type="text" name="pembeli" class="form-control" required>
        </div>

        <div class="form-group">
          <label>Alamat</label>
          <textarea name="alamat" class="form-control" required></textarea>
        </div>

       

        <div class="form-group">
          <label>Metode Pembayaran</label>
          <select name="metode" class="form-control" required>
            <option value="">-- Pilih Metode --</option>
            <option>Transfer Bank</option>
            <option>E-Wallet</option>
            <option value="QRIS">QR / QRIS</option>
            <option>COD</option>
          </select>
        </div>

        <button type="submit" class="btn btn-success">
          Bayar Sekarang
        </button>
        <a href="index.php" class="btn btn-secondary">
          Kembali
        </a>

      </form>
    </div>
  </div>
</div>

</body>
</html>