<?php 
session_start(); // Wajib untuk menyimpan status login
include 'config/koneksi.php'; 
?>
<!doctype html>
<html lang="en">
<head>
  <title>Login - Toko Acia</title>
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@4.4.1/dist/css/bootstrap.min.css">
</head>
<body class="bg-light">
<div class="container mt-5">
  <div class="row justify-content-center">
    <div class="col-md-4 card shadow p-4">
      <h4 class="text-center mb-4">Login User</h4>
      <form action="" method="POST">
        <div class="form-group">
          <label>Email</label>
          <input type="email" name="email" class="form-control" required>
        </div>
        <div class="form-group">
          <label>Password</label>
          <input type="password" name="password" class="form-control" required>
        </div>
        <button type="submit" name="login" class="btn btn-success btn-block">Masuk</button>
        <p class="text-center mt-3 small">Belum punya akun? <a href="daftar.php">Daftar disini</a></p>
      </form>

      <?php
      if(isset($_POST['login'])){
          $email = $_POST['email'];
          $pass  = $_POST['password'];

          $cek = mysqli_query($conn, "SELECT * FROM users WHERE email = '$email'");
          
          if(mysqli_num_rows($cek) === 1){
              $data = mysqli_fetch_assoc($cek);
              // Cek apakah password yang diketik cocok dengan yang di database
              if(password_verify($pass, $data['password'])){
                  $_SESSION['login'] = true;
                  $_SESSION['nama']  = $data['nama_lengkap'];
                  echo "<script>alert('Login Berhasil!'); window.location='index.php';</script>";
              } else {
                  echo "<div class='alert alert-danger mt-2'>Password Salah!</div>";
              }
          } else {
              echo "<div class='alert alert-danger mt-2'>Email tidak ditemukan!</div>";
          }
      }
      ?>
    </div>
  </div>
</div>
</body>
</html>