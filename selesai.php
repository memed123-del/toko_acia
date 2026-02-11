<?php
// Ambil data dari POST atau GET, kalau tidak ada kasih nilai default
$nama    = $_POST['nama'] ?? $_GET['nama'] ?? 'Produk';
$harga   = $_POST['harga'] ?? $_GET['harga'] ?? 0;
$metode  = $_POST['metode'] ?? $_GET['metode'] ?? 'COD';

// khusus transfer / QRIS
$bank    = $_POST['bank_pengirim'] ?? '-';

// SOLUSI ERROR: Paksa jadi float (angka). Kalau kosong, dia jadi 0.0
$nominal = (float)($_POST['nominal'] ?? 0);
?>

<!doctype html>
<html>
<head>
  <title>Transaksi Selesai</title>
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@4.4.1/dist/css/bootstrap.min.css">
</head>
<body class="bg-light">

<div class="container mt-5">

<?php if ($metode == "COD") { ?>
  <div class="card shadow border-success">
    <div class="card-header bg-success text-white font-weight-bold">
      Pesanan COD Berhasil ✅
    </div>
    <div class="card-body">
      <p><b>Produk:</b> <?= htmlspecialchars($nama) ?></p>
      <p><b>Total Bayar:</b> Rp. <?= number_format((float)$harga, 0, ',', '.') ?></p>
      <p><b>Metode:</b> COD (Bayar di Tempat)</p>
      <div class="alert alert-info mt-3">Silakan siapkan uang tunai saat barang diterima.</div>
      <a href="index.php" class="btn btn-primary">Kembali ke Toko</a>
    </div>
  </div>

<?php } else { ?>
  <div class="card shadow border-warning">
    <div class="card-header bg-warning font-weight-bold">
      Konfirmasi Pembayaran Berhasil 💳
    </div>
    <div class="card-body">
      <p><b>Produk:</b> <?= htmlspecialchars($nama) ?></p>
      <p><b>Total Seharusnya:</b> Rp. <?= number_format((float)$harga, 0, ',', '.') ?></p>
      <p><b>Metode:</b> <?= htmlspecialchars($metode) ?></p>
      <p><b>Bank/Provider:</b> <?= htmlspecialchars($bank) ?></p>
      <p><b>Nominal Ditransfer:</b> Rp. <?= number_format($nominal, 0, ',', '.') ?></p>

      <?php if ($nominal >= (float)$harga) { ?>
        <span class="badge badge-success p-2">Nominal Sesuai / Cukup</span>
      <?php } else { ?>
        <span class="badge badge-danger p-2">Nominal Kurang</span>
      <?php } ?>

      <div class="alert alert-info mt-4">
        Pesanan akan segera diproses setelah verifikasi admin.
      </div>
      <a href="index.php" class="btn btn-primary">Kembali ke Toko</a>
    </div>
  </div>
<?php } ?>

</div>
</body>
</html>