CREATE TABLE `pesanan` (
  `id_pesanan` int(11) NOT NULL AUTO_INCREMENT,
  `nama_pembeli` varchar(100) NOT NULL,
  `alamat` text NOT NULL,
  `produk` varchar(100) NOT NULL,
  `total_harga` int(11) NOT NULL,
  `metode_bayar` varchar(50) NOT NULL,
  `tgl_pesan` timestamp NOT NULL DEFAULT current_timestamp(),
  PRIMARY KEY (`id_pesanan`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;