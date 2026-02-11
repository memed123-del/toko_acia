<?php include 'config/koneksi.php'; ?>
<!DOCTYPE html>
<html>
<head>
    <title>Dashboard Admin - Pesanan</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@4.4.1/dist/css/bootstrap.min.css">
</head>
<body class="p-5 bg-light">
    <div class="container card shadow p-4">
        <h3 class="mb-4">Daftar Pesanan Masuk</h3>
        <table class="table table-bordered table-striped">
            <thead class="thead-dark">
                <tr>
                    <th>No</th>
                    <th>Nama Pembeli</th>
                    <th>Produk</th>
                    <th>Total</th>
                    <th>Metode</th>
                    <th>Alamat</th>
                </tr>
            </thead>
            <tbody>
                <?php
                $no = 1;
                $query = mysqli_query($conn, "SELECT * FROM pesanan ORDER BY tgl_pesan DESC");
                while($row = mysqli_fetch_assoc($query)){
                ?>
                <tr>
                    <td><?= $no++; ?></td>
                    <td><?= $row['nama_pembeli']; ?></td>
                    <td><?= $row['produk']; ?></td>
                    <td>Rp <?= number_format($row['total_harga'],0,',','.'); ?></td>
                    <td><span class="badge badge-info"><?= $row['metode_bayar']; ?></span></td>
                    <td><?= $row['alamat']; ?></td>
                </tr>
                <?php } ?>
            </tbody>
        </table>
        <a href="index.php" class="btn btn-secondary mt-3">Lihat Toko</a>
    </div>
</body>
</html>