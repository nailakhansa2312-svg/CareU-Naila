-- Membuat Database
CREATE DATABASE IF NOT EXISTS `careu` DEFAULT CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci;
USE `careu`;

-- --------------------------------------------------------

--
-- Struktur dari tabel `artikel`
--

CREATE TABLE `artikel` (
  `id_artikel` int(11) NOT NULL,
  `judul` varchar(255) NOT NULL,
  `isi` text NOT NULL,
  `gambar_thumbnail` varchar(255) DEFAULT 'https://placehold.co/600x400/EFEFEF/AAAAAA&text=Artikel',
  `tanggal_publikasi` timestamp NOT NULL DEFAULT current_timestamp(),
  `id_penulis` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

--
-- Dumping data untuk tabel `artikel`
--

INSERT INTO `artikel` (`id_artikel`, `judul`, `isi`, `gambar_thumbnail`, `tanggal_publikasi`, `id_penulis`) VALUES
(1, 'Cara Mengatasi Stres Saat Ujian', 'Stres saat ujian adalah hal yang umum dialami oleh banyak siswa. Ada beberapa cara efektif untuk mengelolanya. Pertama, pastikan Anda cukup istirahat. Tidur yang cukup membantu otak berfungsi optimal. Kedua, buat jadwal belajar yang terstruktur dan realistis. Jangan menunda-nunda belajar hingga malam terakhir. Ketiga, luangkan waktu untuk relaksasi, seperti mendengarkan musik, berjalan-jalan singkat, atau melakukan hobi yang Anda sukai. Ingat, kesehatan mental Anda sama pentingnya dengan nilai Anda.', 'https://placehold.co/600x400/a2d2ff/ffffff&text=Stres+Ujian', '2025-10-12 17:00:00', 1),
(2, 'Menghadapi Perundungan (Bullying) di Sekolah', 'Perundungan adalah masalah serius. Jika Anda mengalaminya, jangan diam saja. Bicaralah kepada orang yang Anda percaya, seperti orang tua, guru, atau konselor sekolah. Mendokumentasikan kejadian juga bisa membantu. Yang terpenting, ketahuilah bahwa itu bukan salah Anda. Anda berharga dan berhak merasa aman di sekolah. Bergabung dengan kegiatan ekstrakurikuler juga dapat membantu membangun kepercayaan diri dan menemukan teman-teman yang mendukung.', 'https://placehold.co/600x400/ffc09f/ffffff&text=Anti-Bullying', '2025-10-11 17:00:00', 1),
(3, 'Cara Membangun Kepercayaan Diri di Sekolah', 'Kepercayaan diri adalah kunci untuk sukses di sekolah dan dalam kehidupan. Mulailah dengan mengenali kelebihan Anda. Setiap orang punya bakatnya masing-masing. Jangan takut membuat kesalahan, karena kesalahan adalah bagian dari proses belajar. Tetapkan tujuan kecil yang bisa Anda capai setiap hari untuk membangun momentum. Terakhir, kelilingi diri Anda dengan teman-teman yang positif dan mendukung.', 'https://placehold.co/600x400/d4a373/ffffff&text=Percaya+Diri', '2025-10-10 17:00:00', 1);

-- --------------------------------------------------------

--
-- Struktur dari tabel `chat`
--

CREATE TABLE `chat` (
  `id_chat` int(11) NOT NULL,
  `id_pengirim` int(11) NOT NULL,
  `id_penerima` int(11) NOT NULL,
  `pesan` text NOT NULL,
  `timestamp` timestamp NOT NULL DEFAULT current_timestamp(),
  `pengirim_role` enum('siswa','guru') NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

--
-- Dumping data untuk tabel `chat`
--

INSERT INTO `chat` (`id_chat`, `id_pengirim`, `id_penerima`, `pesan`, `timestamp`, `pengirim_role`) VALUES
(1, 1, 1, 'Selamat pagi, Pak. Saya ingin berkonsultasi.', '2025-10-13 02:30:15', 'siswa'),
(2, 1, 1, 'Tentu, Budi. Silakan ceritakan apa yang sedang kamu pikirkan.', '2025-10-13 02:31:00', 'guru'),
(3, 1, 1, 'Saya merasa cemas menjelang ujian akhir, Pak. Rasanya sulit untuk fokus belajar.', '2025-10-13 02:32:10', 'siswa');

-- --------------------------------------------------------

--
-- Struktur dari tabel `guru_bk`
--

CREATE TABLE `guru_bk` (
  `id_guru` int(11) NOT NULL,
  `nama_lengkap` varchar(100) NOT NULL,
  `email` varchar(100) NOT NULL,
  `password` varchar(255) NOT NULL,
  `status_online` enum('Online','Offline') NOT NULL DEFAULT 'Offline',
  `foto_profil` varchar(255) DEFAULT 'https://placehold.co/150x150/EFEFEF/AAAAAA&text=Guru'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

--
-- Dumping data untuk tabel `guru_bk`
--

INSERT INTO `guru_bk` (`id_guru`, `nama_lengkap`, `email`, `password`, `status_online`, `foto_profil`) VALUES
(1, 'Andi Wijaya, S.Pd.', 'andi.wijaya@sekolah.id', '$2y$10$DOc03vQIZvjJ5dDhC4e9/uBIT2jFvjO2AU.Rmu33dO5bA5iP2E7A2', 'Online', 'https://placehold.co/150x150/7b9fac/ffffff&text=Andi');

-- --------------------------------------------------------

--
-- Struktur dari tabel `jadwal_konseling`
--

CREATE TABLE `jadwal_konseling` (
  `id_jadwal` int(11) NOT NULL,
  `id_siswa` int(11) NOT NULL,
  `id_guru` int(11) NOT NULL,
  `waktu_mulai` datetime NOT NULL,
  `waktu_selesai` datetime NOT NULL,
  `status` enum('Dipesan','Dikonfirmasi','Selesai','Dibatalkan') NOT NULL DEFAULT 'Dipesan'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

--
-- Dumping data untuk tabel `jadwal_konseling`
--

INSERT INTO `jadwal_konseling` (`id_jadwal`, `id_siswa`, `id_guru`, `waktu_mulai`, `waktu_selesai`, `status`) VALUES
(1, 1, 1, '2025-10-15 14:00:00', '2025-10-15 15:00:00', 'Dikonfirmasi');

-- --------------------------------------------------------

--
-- Struktur dari tabel `kutipan_motivasi`
--

CREATE TABLE `kutipan_motivasi` (
  `id_kutipan` int(11) NOT NULL,
  `teks_kutipan` varchar(255) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

--
-- Dumping data untuk tabel `kutipan_motivasi`
--

INSERT INTO `kutipan_motivasi` (`id_kutipan`, `teks_kutipan`) VALUES
(1, 'Tidak apa-apa lelah, yang penting jangan menyerah 💪'),
(2, 'Percayalah pada dirimu sendiri, bahkan jika tidak ada orang lain yang melakukannya.'),
(3, 'Setiap langkah kecil adalah kemajuan.'),
(4, 'Kesalahan adalah bukti bahwa kamu sedang mencoba.'),
(5, 'Fokus pada kemajuan, bukan kesempurnaan.');

-- --------------------------------------------------------

--
-- Struktur dari tabel `siswa`
--

CREATE TABLE `siswa` (
  `id_siswa` int(11) NOT NULL,
  `nama_lengkap` varchar(100) NOT NULL,
  `kelas` varchar(20) NOT NULL,
  `usia` int(3) NOT NULL,
  `email` varchar(100) NOT NULL,
  `password` varchar(255) NOT NULL,
  `foto_profil` varchar(255) DEFAULT 'https://placehold.co/150x150/EFEFEF/AAAAAA&text=Siswa'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

--
-- Dumping data untuk tabel `siswa`
--

INSERT INTO `siswa` (`id_siswa`, `nama_lengkap`, `kelas`, `usia`, `email`, `password`, `foto_profil`) VALUES
(1, 'Budi Santoso', 'XI IPA 2', 16, 'budi.santoso@email.com', '$2y$10$V8.i./mRBY.dK9Kw8qj.a.2hXf.YgZws2fT.jVp5iOaJ2Q3jK7C2S', 'https://placehold.co/150x150/a2d2ff/ffffff&text=Budi');

--
-- Indexes for dumped tables
--

ALTER TABLE `artikel`
  ADD PRIMARY KEY (`id_artikel`),
  ADD KEY `id_penulis` (`id_penulis`);

ALTER TABLE `chat`
  ADD PRIMARY KEY (`id_chat`);

ALTER TABLE `guru_bk`
  ADD PRIMARY KEY (`id_guru`),
  ADD UNIQUE KEY `email` (`email`);

ALTER TABLE `jadwal_konseling`
  ADD PRIMARY KEY (`id_jadwal`),
  ADD KEY `id_siswa` (`id_siswa`),
  ADD KEY `id_guru` (`id_guru`);

ALTER TABLE `kutipan_motivasi`
  ADD PRIMARY KEY (`id_kutipan`);

ALTER TABLE `siswa`
  ADD PRIMARY KEY (`id_siswa`),
  ADD UNIQUE KEY `email` (`email`);

--
-- AUTO_INCREMENT for dumped tables
--

ALTER TABLE `artikel`
  MODIFY `id_artikel` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

ALTER TABLE `chat`
  MODIFY `id_chat` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

ALTER TABLE `guru_bk`
  MODIFY `id_guru` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

ALTER TABLE `jadwal_konseling`
  MODIFY `id_jadwal` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

ALTER TABLE `kutipan_motivasi`
  MODIFY `id_kutipan` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

ALTER TABLE `siswa`
  MODIFY `id_siswa` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- Ketidakleluasaan untuk tabel pelimpahan (Dumped Tables)
--

ALTER TABLE `artikel`
  ADD CONSTRAINT `artikel_ibfk_1` FOREIGN KEY (`id_penulis`) REFERENCES `guru_bk` (`id_guru`);

ALTER TABLE `jadwal_konseling`
  ADD CONSTRAINT `jadwal_konseling_ibfk_1` FOREIGN KEY (`id_siswa`) REFERENCES `siswa` (`id_siswa`),
  ADD CONSTRAINT `jadwal_konseling_ibfk_2` FOREIGN KEY (`id_guru`) REFERENCES `guru_bk` (`id_guru`);
COMMIT;

-- Catatan:
-- Password untuk siswa Budi Santoso (budi.santoso@email.com) adalah: password123
-- Password untuk guru Andi Wijaya (andi.wijaya@sekolah.id) adalah: admin123
