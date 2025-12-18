
CREATE DATABASE IF NOT EXISTS `pendidikan` DEFAULT CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci;
USE `pendidikan`;

CREATE TABLE `activity_log` (
  `id` int(11) NOT NULL,
  `admin_id` int(11) DEFAULT NULL,
  `action` varchar(100) NOT NULL,
  `details` text DEFAULT NULL,
  `ip_address` varchar(45) DEFAULT NULL,
  `user_agent` text DEFAULT NULL,
  `timestamp` datetime NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `berita`
--

CREATE TABLE `berita` (
  `id` int(11) NOT NULL,
  `judul` varchar(255) NOT NULL,
  `slug` varchar(255) NOT NULL,
  `konten` text NOT NULL,
  `gambar` varchar(255) DEFAULT NULL,
  `tanggal` datetime NOT NULL DEFAULT current_timestamp(),
  `updated_at` datetime DEFAULT NULL,
  `penulis` varchar(100) DEFAULT 'Admin',
  `status` enum('draft','publish') DEFAULT 'publish',
  `dilihat` int(11) DEFAULT 0
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `berita`
--

INSERT INTO `berita` (`id`, `judul`, `slug`, `konten`, `gambar`, `tanggal`, `updated_at`, `penulis`, `status`, `dilihat`) VALUES
(1, 'Penerimaan Siswa Baru Tahun Ajaran 2024', 'penerimaan-siswa-baru-2024', 'Penerimaan siswa baru untuk tahun ajaran 2024/2025 telah dibuka. Pendaftaran dapat dilakukan secara online melalui website resmi desa atau langsung datang ke sekolah. Persyaratan: 1. Fotokopi akta kelahiran 2. Fotokopi kartu keluarga 3. Pas foto 3x4 4. Surat keterangan sehat. Pendaftaran dibuka sampai 30 Juni 2024.', 'berita1.jpg', '2024-01-15 10:00:00', '2025-12-16 21:17:37', 'Admin', 'publish', 1),
(2, 'Workshop Peningkatan Kompetensi Guru', 'workshop-kompetensi-guru', 'Workshop untuk meningkatkan kompetensi guru dalam mengajar dengan metode modern telah sukses dilaksanakan selama 3 hari. Workshop ini diikuti oleh 50 guru dari berbagai sekolah di desa. Materi yang diberikan meliputi: pengajaran berbasis teknologi, penilaian autentik, dan manajemen kelas.', 'berita2.jpg', '2024-01-10 14:30:00', '2025-12-16 21:17:42', 'Tim Pendidikan', 'publish', 1),
(3, 'Lomba Cerdas Cermat Tingkat SD', 'lomba-cerdas-cermat-sd', 'Lomba cerdas cermat antar SD se-desa telah sukses dilaksanakan dengan partisipasi yang luar biasa. Juara 1 diraih oleh SD Negeri 1, juara 2 SD Negeri 2, dan juara 3 SD Swasta Mutiara. Lomba ini bertujuan untuk meningkatkan semangat belajar siswa dan mengasah kemampuan akademik.', 'berita3.jpg', '2024-01-05 09:00:00', '2025-12-16 21:17:45', 'Panitia Lomba', 'publish', 1);

--
-- Triggers `berita`
--
DELIMITER $$
CREATE TRIGGER `berita_before_update` BEFORE UPDATE ON `berita` FOR EACH ROW BEGIN
    SET NEW.updated_at = NOW();
END
$$
DELIMITER ;

-- --------------------------------------------------------

--
-- Table structure for table `galeri`
--

CREATE TABLE `galeri` (
  `id` int(11) NOT NULL,
  `judul` varchar(255) NOT NULL,
  `deskripsi` text DEFAULT NULL,
  `gambar` varchar(255) NOT NULL,
  `kategori` enum('kegiatan','prestasi','fasilitas','lainnya') DEFAULT 'kegiatan',
  `tanggal` date NOT NULL,
  `created_at` datetime DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `galeri`
--

INSERT INTO `galeri` (`id`, `judul`, `deskripsi`, `gambar`, `kategori`, `tanggal`, `created_at`) VALUES
(1, 'Upacara Bendera', 'Upacara bendera rutin di sekolah dasar yang dilaksanakan setiap hari Senin untuk menanamkan nilai-nilai patriotisme', 'galeri1.jpg', 'kegiatan', '2024-01-20', '2025-12-16 20:59:28'),
(2, 'Laboratorium Komputer', 'Fasilitas laboratorium komputer terbaru yang dilengkapi dengan 30 unit komputer untuk mendukung pembelajaran teknologi', 'galeri2.jpg', 'fasilitas', '2024-01-15', '2025-12-16 20:59:28'),
(3, 'Penyerahan Hadiah Lomba', 'Momen penyerahan hadiah kepada pemenang lomba cerdas cermat tingkat SD se-desa', 'galeri3.jpg', 'prestasi', '2024-01-12', '2025-12-16 20:59:28'),
(4, 'logo Desa Ofa Padang Mahondang', 'Desa Ofa Padang Mahondang', 'galeri_1765902160_6941875012366.jpeg', 'fasilitas', '2025-12-16', '2025-12-16 23:22:40');

-- --------------------------------------------------------

--
-- Table structure for table `informasi`
--

CREATE TABLE `informasi` (
  `id` int(11) NOT NULL,
  `judul` varchar(255) NOT NULL,
  `konten` text NOT NULL,
  `kategori` enum('akademik','non-akademik','beasiswa','event','pengumuman') DEFAULT 'pengumuman',
  `tanggal` date NOT NULL,
  `created_at` datetime DEFAULT current_timestamp(),
  `file` varchar(255) DEFAULT NULL,
  `status` enum('active','inactive') DEFAULT 'active'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `informasi`
--

INSERT INTO `informasi` (`id`, `judul`, `konten`, `kategori`, `tanggal`, `created_at`, `file`, `status`) VALUES
(1, 'Kalender Akademik 2024', 'Informasi lengkap mengenai kalender akademik tahun 2024 meliputi: awal tahun ajaran, ujian tengah semester, ujian akhir semester, libur semester, dan hari libur nasional.', 'akademik', '2024-01-01', '2025-12-16 20:59:28', 'kalender2024.pdf', 'active'),
(2, 'Beasiswa Untuk Siswa Berprestasi', 'Pendaftaran beasiswa untuk siswa berprestasi dengan ekonomi kurang mampu. Beasiswa mencakup biaya pendidikan, seragam, dan buku pelajaran. Pendaftaran dibuka sampai 31 Maret 2024.', 'beasiswa', '2024-01-10', '2025-12-16 20:59:28', 'formulir_beasiswa.pdf', 'active'),
(3, 'Seminar Pendidikan Karakter', 'Seminar pendidikan karakter untuk orang tua siswa akan dilaksanakan pada tanggal 25 Februari 2024. Seminar ini gratis dan terbuka untuk umum. Pendaftaran melalui website atau langsung di sekolah.', 'event', '2024-02-01', '2025-12-16 20:59:28', NULL, 'active');

-- --------------------------------------------------------

--
-- Table structure for table `kontak`
--

CREATE TABLE `kontak` (
  `id` int(11) NOT NULL,
  `nama` varchar(100) NOT NULL,
  `email` varchar(100) NOT NULL,
  `subjek` varchar(200) NOT NULL,
  `pesan` text NOT NULL,
  `tanggal` datetime NOT NULL DEFAULT current_timestamp(),
  `status` enum('unread','read','replied') DEFAULT 'unread'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `pengaturan`
--

CREATE TABLE `pengaturan` (
  `id` int(11) NOT NULL,
  `nama` varchar(100) NOT NULL,
  `nilai` text DEFAULT NULL,
  `keterangan` varchar(255) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `pengaturan`
--

INSERT INTO `pengaturan` (`id`, `nama`, `nilai`, `keterangan`) VALUES
(1, 'nama_desa', 'Ofa Padang Mahondang', 'Nama desa'),
(2, 'alamat_desa', 'Jl. Pendidikan No. 1, Desa Ofa Padang Mahondang', 'Alamat lengkap desa'),
(3, 'telepon_desa', '(0621) 123456', 'Nomor telepon desa'),
(4, 'email_desa', 'info@pendidikan-desa.id', 'Email resmi desa'),
(5, 'facebook_url', '#', 'Link Facebook'),
(6, 'twitter_url', '#', 'Link Twitter'),
(7, 'instagram_url', '#', 'Link Instagram'),
(8, 'youtube_url', '#', 'Link YouTube'),
(9, 'jam_operasional', 'Senin-Kamis: 08:00-16:00, Jumat: 08:00-11:30, Sabtu: 08:00-14:00', 'Jam operasional'),
(10, 'meta_description', 'Portal informasi pendidikan terpadu untuk masyarakat Desa Ofa Padang Mahondang', 'Deskripsi website'),
(11, 'meta_keywords', 'pendidikan, desa, informasi, sekolah, siswa, guru', 'Kata kunci website'),
(12, 'maintenance_mode', '0', 'Mode maintenance website'),
(13, 'items_per_page', '10', 'Jumlah item per halaman'),
(14, 'email_smtp_host', '', 'Host SMTP untuk email'),
(15, 'email_smtp_port', '', 'Port SMTP'),
(16, 'email_smtp_user', '', 'Username SMTP'),
(17, 'email_smtp_pass', '', 'Password SMTP'),
(18, 'backup_auto', '0', 'Backup otomatis'),
(19, 'backup_last', NULL, 'Backup terakhir');

-- --------------------------------------------------------

--
-- Table structure for table `pengguna`
--

CREATE TABLE `pengguna` (
  `id` int(11) NOT NULL,
  `username` varchar(50) NOT NULL,
  `password` varchar(255) NOT NULL,
  `nama_lengkap` varchar(100) NOT NULL,
  `email` varchar(100) NOT NULL,
  `level` enum('admin','operator') DEFAULT 'operator',
  `terakhir_login` datetime DEFAULT NULL,
  `created_at` datetime NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `pengguna`
--

INSERT INTO `pengguna` (`id`, `username`, `password`, `nama_lengkap`, `email`, `level`, `terakhir_login`, `created_at`) VALUES
(1, 'admin', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'Administrator', 'admin@desa.edu', 'admin', '2025-12-16 23:27:39', '2025-12-16 20:24:37');

-- --------------------------------------------------------

--
-- Table structure for table `prestasi`
--

CREATE TABLE `prestasi` (
  `id` int(11) NOT NULL,
  `judul` varchar(255) NOT NULL,
  `deskripsi` text NOT NULL,
  `penghargaan` varchar(100) DEFAULT NULL,
  `tingkat` enum('desa','kecamatan','kabupaten','provinsi','nasional','internasional') DEFAULT 'desa',
  `nama_pencapaian` varchar(100) DEFAULT NULL,
  `tanggal` date NOT NULL,
  `created_at` datetime DEFAULT current_timestamp(),
  `gambar` varchar(255) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `prestasi`
--

INSERT INTO `prestasi` (`id`, `judul`, `deskripsi`, `penghargaan`, `tingkat`, `nama_pencapaian`, `tanggal`, `created_at`, `gambar`) VALUES
(1, 'Juara 1 Olimpiade Matematika', 'Siswa SD Negeri 1 berhasil meraih juara 1 dalam olimpiade matematika tingkat kabupaten yang diikuti oleh 100 peserta dari berbagai sekolah. Prestasi ini membuktikan bahwa siswa desa mampu bersaing di tingkat kabupaten.', 'Piala dan Sertifikat', 'kabupaten', 'Ahmad Fauzi', '2024-01-20', '2025-12-16 20:59:28', 'prestasi1.jpg'),
(2, 'Juara 2 Lomba Pidato Bahasa Inggris', 'Siswa SMP Desa berhasil meraih juara 2 dalam lomba pidato bahasa Inggris tingkat provinsi. Dengan tema \"Education for All\", siswa ini berhasil menyampaikan pidato yang menginspirasi tentang pentingnya pendidikan untuk semua anak.', 'Piala dan Medali', 'provinsi', 'Siti Nurhaliza', '2024-01-18', '2025-12-16 20:59:28', 'prestasi2.jpg'),
(3, 'Juara 3 Lomba Menulis Cerpen', 'Siswa SMA berhasil meraih juara 3 dalam lomba menulis cerpen tingkat nasional. Cerpen dengan judul \"Impian dari Desa\" bercerita tentang perjuangan anak desa untuk mendapatkan pendidikan yang layak.', 'Piagam dan Uang Pembinaan', 'nasional', 'Budi Santoso', '2024-01-25', '2025-12-16 20:59:28', 'prestasi3.jpg'),
(4, 'juara 1 coding', 'juara 1 coding nasional', 'coding', 'nasional', 'juara 1', '2025-12-16', '2025-12-16 23:43:01', 'prestasi_1765903381_69418c157d342.jpeg');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `activity_log`
--
ALTER TABLE `activity_log`
  ADD PRIMARY KEY (`id`),
  ADD KEY `admin_id` (`admin_id`),
  ADD KEY `timestamp` (`timestamp`);

--
-- Indexes for table `berita`
--
ALTER TABLE `berita`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `slug` (`slug`),
  ADD KEY `status` (`status`),
  ADD KEY `tanggal` (`tanggal`),
  ADD KEY `idx_berita_status` (`status`),
  ADD KEY `idx_berita_tanggal` (`tanggal`);

--
-- Indexes for table `galeri`
--
ALTER TABLE `galeri`
  ADD PRIMARY KEY (`id`),
  ADD KEY `kategori` (`kategori`),
  ADD KEY `tanggal` (`tanggal`);

--
-- Indexes for table `informasi`
--
ALTER TABLE `informasi`
  ADD PRIMARY KEY (`id`),
  ADD KEY `kategori` (`kategori`),
  ADD KEY `status` (`status`),
  ADD KEY `tanggal` (`tanggal`),
  ADD KEY `idx_informasi_status` (`status`),
  ADD KEY `idx_informasi_kategori` (`kategori`);

--
-- Indexes for table `kontak`
--
ALTER TABLE `kontak`
  ADD PRIMARY KEY (`id`),
  ADD KEY `status` (`status`),
  ADD KEY `tanggal` (`tanggal`),
  ADD KEY `idx_kontak_status` (`status`),
  ADD KEY `idx_kontak_tanggal` (`tanggal`);

--
-- Indexes for table `pengaturan`
--
ALTER TABLE `pengaturan`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `nama` (`nama`);

--
-- Indexes for table `pengguna`
--
ALTER TABLE `pengguna`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `username` (`username`);

--
-- Indexes for table `prestasi`
--
ALTER TABLE `prestasi`
  ADD PRIMARY KEY (`id`),
  ADD KEY `tingkat` (`tingkat`),
  ADD KEY `tanggal` (`tanggal`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `activity_log`
--
ALTER TABLE `activity_log`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `berita`
--
ALTER TABLE `berita`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT for table `galeri`
--
ALTER TABLE `galeri`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- AUTO_INCREMENT for table `informasi`
--
ALTER TABLE `informasi`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT for table `kontak`
--
ALTER TABLE `kontak`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `pengaturan`
--
ALTER TABLE `pengaturan`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=20;

--
-- AUTO_INCREMENT for table `pengguna`
--
ALTER TABLE `pengguna`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `prestasi`
--
ALTER TABLE `prestasi`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `activity_log`
--
ALTER TABLE `activity_log`
  ADD CONSTRAINT `activity_log_ibfk_1` FOREIGN KEY (`admin_id`) REFERENCES `pengguna` (`id`) ON DELETE SET NULL;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
