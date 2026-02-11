<form action="selesai.php" method="POST" class="mt-4">
  <input type="hidden" name="nama" value="<?= $nama ?>">
  <input type="hidden" name="harga" value="<?= $harga ?>">
  <input type="hidden" name="metode" value="<?= $metode ?>">

  <div class="form-group">
    <label><b>Nama Bank/E-Wallet Pengirim</b></label>
    <input type="text" name="bank_pengirim" class="form-control" required>
  </div>

  <div class="form-group">
    <label><b>Jumlah Nominal yang Ditransfer</b></label>
    <input type="number" name="nominal" class="form-control" required>
  </div>

  <button type="submit" class="btn btn-success btn-block">Konfirmasi Sekarang</button>
</form>