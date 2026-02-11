<?php include 'config/koneksi.php'; ?>
<!DOCTYPE html>
<html>
<head>
    <title>Admin - Tambah Produk</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@4.4.1/dist/css/bootstrap.min.css">
</head>
<body class="p-5">
    <div class="container">
        <h4>Tambah Produk Baru</h4>
        <hr>
        <form action="" method="POST" enctype="multipart/form-data">
            <div class="form-group">
                <label>Nama Produk</label>
                <input type="text" name="nama_produk" class="form-control" required>
            </div>
            <div class="form-group">
                <label>Harga</label>
                <input type="number" name="harga" class="form-control" required>
            </div>
            <div class="form-group">
                <label>Foto Produk</label>
                <input type="file" name="foto" class="form-control" required>
            </div>
            <button type="submit" name="simpan" class="btn btn-primary">Simpan Produk</button>
            <a href="index.php" class="btn btn-secondary">Lihat Toko</a>
        </form>

        <?php
        if(isset($_POST['simpan'])){
            $nama  = $_POST['nama_produk'];
            $harga = $_POST['harga'];
            
            // Urusan Upload Gambar
            $nama_file = $_FILES['foto']['name'];
            $source    = $_FILES['foto']['tmp_name'];
            $folder    = './assets/img/';

            move_uploaded_file($source, $folder.$nama_file);

            // Masukin ke Database
            $insert = mysqli_query($conn, "INSERT INTO produk VALUES (NULL, '$nama', '$harga', '$nama_file')");

            if($insert){
                echo "<script>alert('Produk Berhasil Ditambah!'); window.location='index.php';</script>";
            } else {
                echo "Gagal: " . mysqli_error($conn);
            }
        }
        ?>
    </div>
</body>
</html>