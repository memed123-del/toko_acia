<?php
session_start();
include 'config/koneksi.php';

// Fitur Tambah ke Keranjang
if (isset($_GET['aksi']) && $_GET['aksi'] == "tambah") {
    $id = $_GET['id'];
    $_SESSION['keranjang'][$id] = [
        'nama' => $_GET['nama'],
        'harga' => $_GET['harga'],
        'gambar' => $_GET['gambar']
    ];
    header("Location: keranjang.php");
}

// Fitur Hapus Item
if (isset($_GET['aksi']) && $_GET['aksi'] == "hapus") {
    $id = $_GET['id'];
    unset($_SESSION['keranjang'][$id]);
    header("Location: keranjang.php");
}
?>

<!doctype html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <title>Keranjang Belanja</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@4.4.1/dist/css/bootstrap.min.css">
    <link rel="stylesheet" href="assets/css/style.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.12.0/css/all.min.css">
</head>
<body class="bg-light">

<div class="container mt-5">
    <h4 class="mb-4 font-weight-bold"><i class="fas fa-shopping-basket text-primary"></i> Keranjang Belanja</h4>
    <div class="row">
        <div class="col-md-8">
            <div class="card shadow-sm border-0 rounded-lg">
                <div class="card-body">
                    <table class="table">
                        <thead>
                            <tr>
                                <th>Produk</th>
                                <th>Harga</th>
                                <th>Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php 
                            $total_bayar = 0;
                            if(!empty($_SESSION['keranjang'])):
                                foreach($_SESSION['keranjang'] as $id => $item): 
                                    $total_bayar += $item['harga'];
                            ?>
                            <tr>
                                <td>
                                    <img src="assets/img/<?= $item['gambar'] ?>" width="50" class="rounded mr-2">
                                    <?= $item['nama'] ?>
                                </td>
                                <td>Rp <?= number_format($item['harga'], 0, ',', '.') ?></td>
                                <td><a href="keranjang.php?aksi=hapus&id=<?= $id ?>" class="btn btn-sm btn-danger"><i class="fas fa-trash"></i></a></td>
                            </tr>
                            <?php endforeach; else: ?>
                            <tr><td colspan="3" class="text-center">Keranjang masih kosong nih.</td></tr>
                            <?php endif; ?>
                        </tbody>
                    </table>
                </div>
            </div>
            <a href="index.php" class="btn btn-link mt-3"><i class="fas fa-arrow-left"></i> Lanjut Belanja</a>
        </div>

        <div class="col-md-4">
            <div class="card shadow-sm border-0 rounded-lg">
                <div class="card-body">
                    <h5>Ringkasan Belanja</h5>
                    <hr>
                    <div class="d-flex justify-content-between">
                        <span>Total:</span>
                        <h5 class="text-danger font-weight-bold">Rp <?= number_format($total_bayar, 0, ',', '.') ?></h5>
                    </div>
                    <hr>
                    
                    <?php if(isset($_SESSION['login'])): ?>
                        <form action="checkout.php" method="POST">
                            <input type="hidden" name="total" value="<?= $total_bayar ?>">
                            <button class="btn btn-success btn-block btn-lg">Checkout Sekarang</button>
                        </form>
                    <?php else: ?>
                        <div class="alert alert-warning small">Kamu harus login dulu ya buat checkout.</div>
                        <a href="login.php" class="btn btn-primary btn-block">Login / Daftar</a>
                    <?php endif; ?>
                </div>
            </div>
        </div>
    </div>
</div>

</body>
</html>