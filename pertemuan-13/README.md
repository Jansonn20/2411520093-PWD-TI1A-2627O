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

## F.7 Pengujian Pengambilan Satu Record Menggunakan MySQLi Prepared Statement
### 1. Kueri SELECT
Kueri yang digunakan untuk mengambil satu record berdasarkan primary key:
```sql
SELECT * FROM tbl_kontak_2411520093 WHERE id = ?
```
### 2. Penggunaan MySQLi Prepared Statement
- `mysqli_prepare()`: menyiapkan statement SELECT.
- `mysqli_stmt_bind_param()`: mengikat parameter ID menggunakan tipe `i` (integer).
- `mysqli_stmt_execute()`: menjalankan statement.
- `mysqli_stmt_get_result()`: mengambil hasil kueri.
- `mysqli_fetch_assoc()`: mengambil satu record dalam bentuk larik asosiatif.
- `mysqli_free_result()`: melepaskan hasil kueri.
- `mysqli_stmt_close()`: menutup statement.
### 3. Penanganan Kondisi
| Kondisi | Pesan aplikasi |
| ------------------------- | ---------------------------------------- |
| Persiapan statement gagal | Kueri pengambilan data gagal disiapkan. |
| Eksekusi kueri gagal | Kueri pengambilan data gagal dijalankan. |
| Hasil kueri gagal dibaca | Hasil pengambilan data gagal dibaca. |
| Record tidak ditemukan | Data dengan ID tersebut tidak ditemukan. |
| Record ditemukan | Data berhasil ditemukan. |
### 4. Hasil Pengujian
| ID yang Diuji | Kondisi Record | Pesan Aktual | Hasil |
| ------------- | --------------------- | ---------------------------- | --------------------- |
| 9 | Record tersedia | Data berhasil ditemukan | sesuai|
| 122 | Record tidak tersedia | Data dengan ID tersebut tidak ditemukan | Sesuai |
### 5. Catatan Hasil Pengujian
ID yang memiliki record menghasilkan pesan Data berhasil ditemukan
ID positif yang tidak memiliki record menghasilkan pesan Data dengan ID tersebut tidak ditemukan
**Status pengujian:** Berhasil
**Catatan kendala:**
Tidak Ada

## G.1 Penentuan Sumber Nilai Formulir
**Variabel yang digunakan:**
| Variabel | Fungsi |
| ------------------ | ---------------------------------------------------------- |
| `$modeEdit` | Menentukan apakah URL memuat parameter `id` |
| `$recordDitemukan` | Menentukan apakah record berhasil diperoleh melalui SELECT |
| `$nilaiForm` | Menentukan sumber nilai awal formulir |
| `$oldInput` | Mempertahankan masukan sebelumnya pada formulir tambah |
**Hasil pemeriksaan kode:**
- Kode pengambilan `$oldInput` dari session: Tetap tersedia
- Deklarasi `$modeEdit`: Sesuai
- Deklarasi `$recordDitemukan`: Sesuai
- Penentuan `$nilaiForm`: Sesuai
**Catatan hasil pemeriksaan:**
tersebut, formulir tambah tetap dapat mempertahankan masukan sebelumnya, sedangkan
formulir edit dapat menggunakan data record hasil SELECT sebagai nilai awal.
**Status pemeriksaan:** [Sesuai/Belum sesuai]
**Catatan kendala:**
Tidak Ada

## G. 2 Pengolahan Data Minat untuk Checkbox
**Kode pengolahan:**
```php
$minatForm = $recordDitemukan
? array_map("trim", explode(",", $dataEdit["minat"]))
: ($oldInput["minat"] ?? []);
```
**Hasil pemeriksaan kode:**
- Sumber data mode edit: `$dataEdit["minat"]`
- Pemisah data: koma (`,`)
- Fungsi pemisah teks: `explode()`
- Fungsi penghapus spasi: `array_map("trim", ...)`
- Sumber data mode tambah: `$oldInput["minat"]`
**Contoh perubahan data:**
Data teks: `HTML, CSS`
Hasil larik: `["HTML", "CSS"]`
**Catatan hasil pemeriksaan:**
checkbox akan diperiksa setelah penerapan kode pada G.6
**Status pemeriksaan:** Sesuai
Tidak Ada

## G.3 Penerapan Nilai Awal pada Input dan Textarea
**Elemen formulir yang diperbarui:**
| Elemen | Sumber nilai | Pengamanan keluaran |
| -------- | ------------------------ | ------------------- |
| Nama | `$nilaiForm["nama"]` | `bersihkan()` |
| Email | `$nilaiForm["email"]` | `bersihkan()` |
| Semester | `$nilaiForm["semester"]` | `bersihkan()` |
| Tanggal | `$ nilaiForm["tanggal"]` | `bersihkan()` |
| Pesan | `$nilaiForm["pesan"]` | `bersihkan()` |
**Hasil pemeriksaan kode:**
- Input nama: Sesuai
- Input email: Sesuai
- Input semester: Sesuai
- Input tanggal: Sesuai
- Textarea pesan: Sesuai
**Catatan hasil pemeriksaan:**
[Tuliskan hasil pemeriksaan aktual terhadap penggunaan `$nilaiForm` dan `bersihkan()` pada kelima
elemen.]
**Status pemeriksaan:** Sesuai
**Catatan kendala:**
Tidak Ada

## G.4 Pengujian Prefill Radio, Checkbox, dan Select
**Data pilihan pada record yang diuji:**
- ID record: 1
- Jenis pesan: Saran
- Minat: 
- Program studi: Sistem Informasi
**Hasil pemeriksaan formulir edit:**
| Elemen | Data pada record | Hasil tampilan |
| -------------------- | ----------------------- | --------------------- |
| Radio jenis pesan | Sara |  Sesuai |
| Checkbox HTML | Dipilih | Sesuai |
| Checkbox CSS | Dipilih | Sesuai |
| Select program studi | TI | Sesuai |
**Pemeriksaan formulir tambah:**
- Radio jenis pesan: Sesuai
- Checkbox minat:Sesuai
- Select program studi: Sesuai
pilihan yang ditampilkan pada formulir edit sesuai dengan sdata record dan apakah mekanisme old input pada formulir tambah tetap berfungsi
**Status pengujian:** Berhasil
**Catatan kendala:**
Tidak Ada

## G.5 Pengujian Mode Formulir Tambah dan Edit
### 1. Mode Tambah
- Tombol Kirim: Ditampilkan
- Tombol Batal: Ditampilkan
- Validasi JavaScript: Berfungsi
### 2. Mode Edit
- Data awal formulir: Sesuai
- Tombol Kirim: Ditampilkan
- Tombol Batal: Ditampilkan
- Keterangan penyimpanan perubahan P14: Ditampilkan
- Pengiriman formulir edit: Dicegah
**Catatan hasil pengujian:**
 formulir tambah tetapn erfungsi dan formulir edit hanya digunakan untuk menampilkan data awal
**Batas implementasi P13:**
Formulir edit belum memiliki mekanisme penyimpanan perubahan. Operasi UPDATE akan dikembangkan
pada P14.
**Status pengujian:** Berhasil
**Catatan kendala:**
Tidak Ada