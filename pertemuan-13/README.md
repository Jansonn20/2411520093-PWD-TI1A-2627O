## B.1 Pemeriksaan Artefak Baseline P12
- Direktori sumber: `pertemuan - 12/`
- Status aplikasi: Dapat dijalankan
- Tampilan profil dan navigasi: Berfungsi
- Formulir Kontak: Dapat ditampilkan
- Fitur READ: Data kontak berhasil ditampilkan
- Fitur CREATE: Data kontak baru berhasil disimpan
Catatan hasil pemeriksaan:
Aplikasi P12 dapat dijalankan melalui localhost. Data kontak dari tabel `tbl_kontak_2411520093` berhasil
ditampilkan. Formulir tambah juga dapat digunakan untuk menyimpan data kontak baru.
Status pemeriksaan: Berhasil
Catatan kendala:
Tidak Ada

**Lokasi direktori proyek:**
`C: \ laragon \ www\ pwd\ 2411520093 - PWD- TI1A - 2627O \ pertemuan - 13 \ `
**Hasil pemeriksaan struktur direktori:**
- `index.php`: Sesuai
- `fungsi.php`: Tersedia
- `koneksi.php`: Tersedia
- `script.js`: Tersedia
- `style.css`: Tersedi
- `README.md`: Tersedia
- `db_pwd_nim.sql`: Tersedia
- Direktori `img/` dan berkas `foto - profil.jpg`: Tersedia
**Hasil pemeriksaan layanan:**
- Apache: Berjalan
- MySQL: Berjalan
**Alamat aplikasi P13:**
`http://localhost/pwd/2411520093 - PWD- TI1A - 2627O/pertemuan - 13/`
**Hasil pengujian aplikasi:**
- Halaman utama: Dapat diakses
- Tampilan profil dan navigasi: Sesuai
- Formulir Kontak: Dapat ditampilkan
- Penyajian data kontak: Data berhasil ditampilkan
**Catatan hasil pemeriksaan:**
[Tuliskan hasil pemeriksaan aktual, termasuk kendala yang ditemukan. Jika seluruh pemeriksaan
berhasil, jelaskan bahwa aplikasi P13 dapat diakses melalui localhost dan data kontak dapat
ditampilkan.]
**Status pemeriksaan:** Berhasil
**Catatan kendala:**
Tidak Ada

## B.3 Pemeriksaan Basis Data dan Tabel Kontak
- Nama basis data: db_pwd_2411520093
- Nama tabel: tbl_kontak_2411520093
- Atribut primary key: id
- Tipe data id: INT
- AUTO_INCREMENT: Ya
- Jumlah record saat pemeriksaan: [isi jumlah aktual]
- Record yang tersedia untuk pengujian: [isi ID aktual]
Hasil pemeriksaan:
- Basis data tersedia: Ya
- Tabel kontak tersedia: Ya
- Primary key dan AUTO_INCREMENT sesuai: Ya
- Record kontak tersedia: Ya
Catatan: Tidak ada Kendala

## D.3 Pengujian Tautan Edit dan Pengiriman Primary Key
**Hasil pemeriksaan tautan Edit:**
| ID Record | Tautan Edit | Parameter ID pada URL | Hasil |
| --- | --- | --- | --- |
| 9 | Dipilih | `id=9` | Sesuai |
| 10 | Dipilih | `id=10` | Sesuai |
**Contoh URL yang dihasilkan:**
- Record ID 9: `index.php?id=9#contact`
- Record ID 10: `index.php?id=10#contact`
**Catatan hasil pengujian:**
[Tuliskan hasil pemeriksaan aktual. Pastikan nilai parameter ID pada URL sesuai dengan ID record
yang dipilih dan tampilan diarahkan ke bagian formulir Kontak.]
**Status pengujian:** Berhasil
**Catatan kendala:**
Tidak ada

## E.4 Pengujian Penerimaan dan Validasi Primary Key melalui GET
**Hasil pengujian:**
| Parameter ID | Kondisi yang Diuji | Hasil Aktual |
| ------------ | ------------------------ | ------------------------ |
| `9` | Bilangan bulat positif | Lolos validasi |
| `abc` | Bukan bilangan bulat | Ditolak |
| `0` | Di bawah batas minimal 1 | Ditolak |
**Contoh URL yang diuji:**
- ID valid: `index.php?id=9#contact`
- ID tidak valid: `index.php?id=abc#contact`
- ID tidak valid: `index.php?id=0#contact`
**Catatan hasil pengujian:**
ID valid hanya menunjukkan bahwa nilai parameter telah memenuhi ketentuan validasi.
Pengambilan record dan pemeriksaan keberadaan data belum dilakukan
**Status pengujian:** Berhasil/Belum berhasil
**Catatan kendala:**
Tidak Ada