# PWD – Pertemuan 14 (UPDATE II)
## Identitas Pengembangan
- Mata kuliah: Pemrograman Web Dasar
- Pertemuan: 14
- Topik: CRUD – UPDATE II: Validasi dan Penyimpanan Perubahan Data
- Direktori pengembangan: `pertemuan - 14/`
- Baseline: Kode final P13
## Ruang Lingkup P14
Pengembangan P14 melanjutkan aplikasi P13 dengan menambahkan proses validasi dan penyimpanan
perubahan data melalui operasi UPDATE pada tabel `tbl_kontak_nim`.
Ruang lingkup pengembangan meliputi:
1. Pemrosesan formulir edit menggunakan metode POST.
2. Validasi primary key dan data masukan di sisi peladen.
3. Normalisasi masukan sebelum penyimpanan.
4. Penyimpanan perubahan menggunakan MySQLi Prepared Statement.
5. Penerapan PRG dan flash message berbasis session.
6. Pemertahanan nilai masukan ketika validasi atau UPDATE tidak berhasil.
7. Pengujian UPDATE dan verifikasi hasil melalui READ.
8. Dokumentasi dan pengelolaan perkembangan kode menggunakan Git/GitHub.
Operasi CREATE dan READ dari P13 tetap dipertahankan. Operasi DELETE tidak termasuk dalam pembahasan
P14.
## Catatan Tahapan Pengembangan
**Tahap A – Pendahuluan**
- Posisi P14: Melanjutkan proses UPDATE dari pemilihan data dan formulir edit pada P13.
- Fokus pengembangan: Validasi dan penyimpanan perubahan data.
- Status: Ruang lingkup pengembangan telah dipahami.
- Perubahan kode: Belum dilakukan pada tahap ini.

## B.1 Pemeriksaan Artefak P13
- Direktori sumber: `pertemuan - 13/`
- Status aplikasi: Dapat dijalankan
- Tampilan profil dan navigasi: Berfungsi
- Fitur READ: Data berhasil ditampilkan
- Formulir edit: Data record berhasil ditampilkan
- Fitur CREATE: Berhasil
**Catatan hasil pemeriksaan:**
aplikasi P13 dapat diakses, data kontak dapat ditampilkan, formulir edit dapat menyajikan data record yang dipilih, dan fitur CREATE tetapberfungsi.
**Status pemeriksaan:** Berhasil
**Catatan kendala:**
Tidak ada

## B.2 Pemeriksaan Struktur Direktori dan Lingkungan Pengembangan
**Lokasi direktori proyek:**
`C: \ laragon \ www\ pwd\ [direktori - proyek] \ pertemuan - 14 \ `
**Hasil pemeriksaan struktur direktori:**
- `index.php`: Tersedia
- `fungsi.php`: Tersedia
- `koneksi.php`: Tersedia/
- `script.js`: Tersedia 
- `style.css`: Tersedia
- `README.md`:Tersedia
- `database p13.sql`: Tersedia
- Direktori `img/` dan berkas `foto - profil.jpg`: Tersedia
- Apache: Berjalan
- MySQL: Berjalan
**Alamat aplikasi P14:**
http://localhost/PWD/2627o/ti1a/2411520093-PWD-TI1A-2627O/pertemuan-14/index.php
**Hasil pengujian aplikasi:**
- Halaman utama: Dapat diakses
- Tampilan profil dan navigasi: Sesuai
- Penyajian data kontak: Data berhasil ditampilkan
**Catatan hasil pemeriksaan:**
[Tuliskan hasil pemeriksaan aktual struktur direktori, layanan, dan akses aplikasi.]
**Status pemeriksaan:** Berhasil
**Catatan kendala:**
Tidak Ada

## B.3 Pemeriksaan Basis Data dan Tabel Kontak
- Nama basis data: `db_pwd_2411520093`
- Nama tabel: `tbl_kontak_2411520093`
- Atribut primary key: `id`
- Tipe data `id`: `INT`
- `AUTO_INCREMENT`: YA
- Jumlah record saat pemeriksaan: 4
- Record yang tersedia untuk pengujian: 4
**Hasil pemeriksaan:**
- Basis data tersedia: YA
- Tabel kontak tersedia: [YA]
- Struktur atribut sesuai: YA
- Primary key dan `AUTO_INCREMENT` sesuai: YA
- Record kontak tersedia : YA
**Catatan hasil pemeriksaan:**
[Tuliskan hasil pemeriksaan aktual basis data, struktur tabel, dan record yang tersedia.]
**Status pemeriksaan:** [Berhasil/Belum berhasil]
**Catatan kendala:**

'
## C. Pemahaman Alur Validasi dan Penyimpanan Perubahan Data
Materi yang telah dipelajari:
1. Alur UPDATE tahap kedua.
2. Pengiriman data formulir edit menggunakan POST.
3. Pemeriksaan metode permintaan dan aksi formulir.
4. Validasi primary key sebelum UPDATE.
5. Normalisasi dan validasi data masukan.
6. Penyimpanan perubahan menggunakan MySQLi Prepared Statement.
7. Pola Post - Redirect - Get (PRG) dan flash message.
8. Pemertahanan nilai masukan menggunakan session.
9. Verifikasi perubahan melalui operasi READ.
**Hasil pemahaman:**

**Status pembelajaran:** Selesai
**Perubahan kode:** Belum ada. Pembahasan bagian C berfokus pada pemahaman konsep dan alur
pengembangan P14.

## D.2 Mengaktifkan Pengiriman Formulir Edit
- Berkas: `index.php`
- Lokasi perubahan: Elemen pembuka `#contactForm`
- Metode pengiriman: `POST`
- Atribut `onsubmit="return false;"`: udah dihapus
**Hasil pemeriksaan aktual:**

**Status:** Selesai
**Catatan:** Pengiriman formulir telah diaktifkan. Informasi aksi dan primary key akan ditambahkan
pada tahap berikutnya.

## D.3 Menambahkan Aksi Formulir dan Primary Key
- Berkas: `index.php`
- Lokasi penambahan: Setelah elemen pembuka `<form>` dan sebelum `form - feedback`.
- Input tersembunyi `aksi`: [Sudah ditambahkan/Belum ditambahkan]
- Input tersembunyi `id` pada mode edit: Sudah ditambahkan
**Hasil pemeriksaan formulir edit:**
- Nilai `aksi`: update
- Nilai `id`: 
**Hasil pemeriksaan formulir tambah:**
- Nilai `aksi`: tambah
**Status:** Selesai
**Catatan kendala:**

## D.4 Pemisahan Tombol Formulir Tambah dan Edit
**Hasil pemeriksaan formulir tambah:**
- Tombol Kirim: [Ditampilkan/Tidak ditampilkan]
- Tombol Batal: [Ditampilkan/Tidak ditampilkan]
**Hasil pemeriksaan formulir edit:**
- Tombol Simpan Perubahan: [Ditampilkan/Tidak ditampilkan]
- Tautan Batal: [Ditampilkan/Tidak ditampilkan]
- Tujuan tautan Batal: [Sesuai/Tidak sesuai]
**Hasil pemeriksaan record tidak ditemukan:**
- Tombol pengiriman formulir: [Tidak ditampilkan/Masih ditampilkan]
**Catatan hasil pengujian:**
[Tuliskan hasil aktual pemeriksaan mode tambah dan edit.]
**Status:** [Selesai/Belum selesai]
**Catatan kendala:**

## E.3 Validasi Primary Key
- Berkas: `index.php`
- Variabel masukan: `$idInput`
- Variabel hasil validasi: `$idUpdate`
- Sumber nilai: `$_POST["id"]`
- Fungsi validasi: `FILTER_VALIDATE_INT`
- Batas minimum: `1`
- Penanganan primary key tidak valid: Session, redirect, dan `exit`.
**Hasil pemeriksaan aktual:**
[Tuliskan hasil pemeriksaan kode dan posisi validasi primary key.]
**Status:** [Selesai/Belum selesai]

## F.1 Pengambilan Data Masukan Formulir
- Berkas: `index.php`
- Sumber data: `$_POST`
- Data teks: nama, email, semester, tanggal, jenis pesan, program studi, dan pesan.
- Data checkbox: `minat`
- Pemeriksaan tipe data: `is_string()` dan `is_array()`
- Pembatasan pilihan checkbox: `HTML` dan `CSS`
- Penghapusan pilihan ganda: `array_unique()`
**Hasil pemeriksaan aktual:**
[Tuliskan hasil pemeriksaan kode pengambilan data formulir.]
**Status:** [Selesai/Belum selesai]
**Catatan kendala:**
[Tuliskan kendala yang ditemukan atau "Tidak ada".]

## F.3 Validasi Data Masukan
Validasi sisi peladen telah disesuaikan untuk memeriksa nama, email, semester, tanggal, jenis
pesan, minat, program studi, dan pesan.
**Hasil pemeriksaan aktual:**
- Nama: [Sesuai/Belum sesuai]
- Email: [Sesuai/Belum sesuai]
- Semester: [Sesuai/Belum sesuai]
- Tanggal: [Sesuai/Belum sesuai]
- Jenis pesan: [Sesuai/Belum sesuai]
- Minat: [Sesuai/Belum sesuai]
- Program studi: [Sesuai/Belum sesuai]
- Pesan: [Sesuai/Belum sesuai]
**Status:** [Selesai/Belum selesai]
**Catatan kendala:**

## G.1 Pemeriksaan Keberadaan Record
- Berkas: `index.php`
- Variabel kueri: `$sqlCek`
- Tabel: `tbl_kontak_nim`
- Kondisi pencarian: `WHERE id = ?`
- Variabel statement: `$stmtCek`
- Variabel hasil pemeriksaan: `$recordAda`
- Tipe parameter: `i`
**Hasil pemeriksaan aktual:**
[Tuliskan hasil pemeriksaan kode SELECT dan pengikatan primary key.]
**Status:** [Selesai/Belum selesai]
**Catatan kendala:**
[Tuliskan kendala yang ditemukan atau "Tidak ada".]

## G.2 Penyusunan Kueri UPDATE
- Nama tabel: `tbl_kontak_nim`
- Variabel kueri: `$sqlUpdate`
- Jumlah atribut yang diperbarui: 8
- Kondisi record: `WHERE id = ?`
- Penggabungan pilihan minat: `implode(", ", $minatValid)`
**Hasil pemeriksaan aktual:**
[Tuliskan hasil pemeriksaan kueri UPDATE dan kesesuaian atributnya dengan struktur tabel.]
**Status:** [Selesai/Belum selesai]

## G.4 Pengikatan Parameter UPDATE
- Fungsi: `mysqli_stmt_bind_param()`
- Statement: `$stmtUpdate`
- String tipe: `ssisssssi`
- Jumlah parameter: 9
- Primary key: `$idUpdate`
**Hasil pemeriksaan aktual:**
[Tuliskan hasil pemeriksaan jumlah placeholder, urutan variabel, dan tipe parameter.]
**Status:** [Selesai/Belum selesai]
## G.5 Eksekusi Kueri UPDATE
- Fungsi eksekusi: `mysqli_stmt_execute()`
- Statement: `$stmtUpdate`
- Pesan keberhasilan: `$_SESSION["status_validasi"]`
- Pesan kegagalan: `$_SESSION["form_errors"]`
- Pemertahanan nilai masukan: `$_SESSION["old_input"]`
- Penutupan statement: `mysqli_stmt_close()`
**Hasil pemeriksaan aktual:**
[Tuliskan hasil pemeriksaan struktur eksekusi dan penanganan hasil UPDATE.]
**Status:** [Selesai/Belum selesai]

## G.6 Penanganan Hasil dan Kegagalan UPDATE
**Hasil pemeriksaan kode:**
- Record tidak ditemukan atau tidak dapat diperiksa: [Ditangani/Belum ditangani]
- Kueri UPDATE gagal disiapkan: [Ditangani/Belum ditangani]
- Eksekusi UPDATE gagal: [Ditangani/Belum ditangani]
- Eksekusi UPDATE berhasil: [Ditangani/Belum ditangani]
- Nilai masukan dipertahankan ketika gagal: [Ya/Tidak]
- Statement ditutup: [Ya/Tidak]
- Kode CREATE P13 tetap dipertahankan: [Ya/Tidak]
**Catatan hasil pemeriksaan:**
[Tuliskan hasil pemeriksaan aktual struktur cabang UPDATE dan CREATE.]
**Status:** [Selesai/Belum selesai]
**Catatan kendala:**
[Tuliskan kendala yang ditemukan atau "Tidak ada".]

## J.4 Memverifikasi Hasil UPDATE melalui READ
**Data record yang diuji:**
- ID record: [Isi ID record]
- Nama sebelum UPDATE: [Isi nama awal]
- Nama setelah UPDATE: [Isi nama hasil perubahan]
**Hasil pengujian:**
- Proses UPDATE: [Berhasil/Belum berhasil]
- Pesan keberhasilan: [Ditampilkan/Tidak ditampilkan]
- Data terbaru pada READ: [Ditampilkan/Tidak ditampilkan]
- Kesesuaian data hasil READ: [Sesuai/Tidak sesuai]
**Catatan hasil pengujian:**
[Tuliskan hasil aktual dan atribut yang berhasil diperbarui.]
**Status:** [Berhasil/Belum berhasil]
**Catatan kendala:**
[Tuliskan kendala yang ditemukan atau "Tidak ada".]