<?php
$nama  = $_GET['nama'] ?? '';
$harga = $_GET['harga'] ?? '';
?>
<!DOCTYPE html>
<html>
<head>
    <title>Bayar QRIS</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@4.4.1/dist/css/bootstrap.min.css">
</head>
<body class="text-center p-5 bg-light">
    <div class="container card shadow p-4" style="max-width: 500px; margin: auto;">
        <h3>Scan QRIS Untuk Pembayaran</h3>
        <p class="lead"><?= htmlspecialchars($nama) ?></p>
        <h4 class="text-danger font-weight-bold">Rp <?= number_format((float)$harga, 0, ',', '.') ?></h4>
        
        <img src="https://api.qrserver.com/v1/create-qr-code/?size=250x250&data=PEMBAYARAN_ZASKIA" class="border p-2 my-3">
        
        <form action="selesai.php" method="POST">
            <input type="hidden" name="nama" value="<?= $nama ?>">
            <input type="hidden" name="harga" value="<?= $harga ?>">
            <input type="hidden" name="metode" value="QRIS">
            <input type="hidden" name="bank_pengirim" value="QRIS SCAN">
            <input type="hidden" name="nominal" value="<?= $harga ?>"> 

            <button type="submit" class="btn btn-success btn-block mt-3">
                Saya Sudah Bayar
            </button>
        </form>
        
        <a href="index.php" class="btn btn-link btn-sm mt-2 text-muted">Batal</a>
    </div>
</body>
</html>