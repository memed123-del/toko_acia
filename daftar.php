<?php include 'config/koneksi.php'; ?>
<!doctype html>
<html lang="en">
<head>
  <title>Daftar Akun Baru</title>
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@4.4.1/dist/css/bootstrap.min.css">
</head>
<body class="bg-light">
<div class="container mt-5">
  <div class="row justify-content-center">
    <div class="col-md-4 card shadow p-4">
      <h4 class="text-center mb-4">Daftar Akun</h4>
      <form action="" method="POST">
        <div class="form-group">
          <label>Nama Lengkap</label>
          <input type="text" name="nama" class="form-control" required>
        </div>
        <div class="form-group">
          <label>Email</label>
          <input type="email" name="email" class="form-control" required>
        </div>
        <div class="form-group">
          <label>Password</label>
          <input type="password" name="password" class="form-control" required>
        </div>
        <button type="submit" name="daftar" class="btn btn-primary btn-block">Daftar Sekarang</button>
        <p class="text-center mt-3 small">Sudah punya akun? <a href="login.php">Login</a></p>
      </form>

      <?php
      if(isset($_POST['daftar'])){
          $nama  = $_POST['nama'];
          $email = $_POST['email'];
          // Gunakan password_hash agar password aman di database (tidak terlihat teks asli)
          $pass  = password_hash($_POST['password'], PASSWORD_DEFAULT);

          $query = mysqli_query($conn, "INSERT INTO users (nama_lengkap, email, password) VALUES ('$nama', '$email', '$pass')");

          if($query){
              echo "<script>alert('Pendaftaran Berhasil! Silakan Login'); window.location='login.php';</script>";
          } else {
              echo "<div class='alert alert-danger mt-2'>Email sudah terdaftar!</div>";
          }
      }
      ?>
    </div>
  </div>
</div>
</body>
</html>