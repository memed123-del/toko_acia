CREATE TABLE `produk` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `nama_produk` varchar(100) NOT NULL,
  `harga` int(11) NOT NULL,
  `gambar` varchar(255) NOT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- Masukin data awal biar gak kosong
INSERT INTO `produk` (`nama_produk`, `harga`, `gambar`) VALUES
('Jedai Bunga Kamboja', 15000, 'jedai.jpg'),
('Bandana Fashion', 20000, 'bandana.jpg'),
('Gelang', 10000, 'gelang.jpg'),
('Press On', 35000, 'press-on.jpg');