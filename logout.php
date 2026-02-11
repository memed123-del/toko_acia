<?php
// 1. Mulai session agar PHP tahu session mana yang mau dihapus
session_start();

// 2. Hapus semua variabel session
$_SESSION = array();

// 3. Hancurkan session secara total dari server
session_destroy();

// 4. Hapus data di localStorage (opsional, tapi bagus buat keamanan tambahan)
echo "<script>
    localStorage.removeItem('login');
    alert('Logout berhasil! Sampai jumpa lagi.');
    window.location.href = 'index.php';
</script>";
?>