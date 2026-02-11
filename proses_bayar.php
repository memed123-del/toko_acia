<?php
// Tangkap data dari URL (dikirim oleh proses_bayar.php)
$nama   = $_GET['nama'] ?? 'Produk';
$harga  = $_GET['harga'] ?? 0;
$metode = $_GET['metode'] ?? 'Transfer';
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Konfirmasi Pembayaran</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@4.4.1/dist/css/bootstrap.min.css">
    <link rel="stylesheet" href="assets/css/style.css">
</head>
<body class="bg-light">

<div class="container mt-5">
    <div class="row justify-content-center">
        <div class="col-md-6">
            <div class="card shadow border-0">
                <div class="card-header bg-primary text-white text-center font-weight-bold">
                    Langkah Terakhir Pembayaran
                </div>
                <div class="card-body p-4">
                    <div class="alert alert-info small">
                        Silakan transfer sesuai total ke rekening: <br>
                        <strong>Bank BCA: 123-456-7890 (A/N Acia Accessories)</strong>
                    </div>

                    <table class="table table-sm borderless mb-4">
                        <tr><td>Produk</td><td>: <strong><?= htmlspecialchars($nama) ?></strong></td></tr>
                        <tr><td>Total</td><td>: <strong class="text-danger">Rp <?= number_format($harga, 0, ',', '.') ?></strong></td></tr>
                        <tr><td>Metode</td><td>: <span class="badge badge-secondary"><?= htmlspecialchars($metode) ?></span></td></tr>
                    </table>

                    <form action="selesai.php" method="POST">
                        <input type="hidden" name="nama" value="<?= $nama ?>">
                        <input type="hidden" name="harga" value="<?= $harga ?>">
                        <input type="hidden" name="metode" value="<?= $metode ?>">

                        <div class="form-group">
                            <label><b>Bank/E-Wallet Pengirim</b></label>
                            <input type="text" name="bank_pengirim" class="form-control" placeholder="Contoh: BCA / Dana / Mandiri" required>
                        </div>

                        <div class="form-group">
                            <label><b>Jumlah yang Ditransfer</b></label>
                            <input type="number" name="nominal" class="form-control" placeholder="Masukkan angka saja" required>
                        </div>

                        <button type="submit" class="btn btn-success btn-block shadow-sm">
                            Konfirmasi Sekarang
                        </button>
                        <a href="index.php" class="btn btn-link btn-block btn-sm text-muted">Batal</a>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>

</body>
</html>