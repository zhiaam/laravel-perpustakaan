# Dokumentasi Perubahan Proyek Laravel Perpustakaan (LaravelPerpus)

Dokumen ini mencantumkan seluruh berkas yang telah ditambahkan atau dimodifikasi dari versi default (struktur bawaan yang dihasilan oleh Composer) pada proyek aplikasi Perpustakaan berbasis Laravel ini.

---

## 🛡️ Jaminan Keamanan & Pengujian Kode
Sebelum dokumentasi ini dibuat, seluruh sistem telah melalui pengujian menyeluruh:
1. **Analisis Sintaksis (PHP Lint)**: Berhasil dijalankan pada seluruh berkas pengendali (Controllers), model data (Models), rute (Routes), konfigurasi (Config), migrasi (Migrations), dan penyemai (Seeders) tanpa adanya kesalahan sintaksis atau error penulisan kode.
2. **Pengujian Fungsional (Unit/Feature Test)**: Tes otomatis bawaan (`php artisan test`) telah diperbarui dan berhasil dijalankan secara sukses (**100% PASS**), memastikan penanganan rute otentikasi bekerja dengan baik.

---

## 📂 Berkas yang Ditambahkan (NEW)

Berikut adalah daftar berkas baru yang ditambahkan untuk mendukung seluruh fitur manajemen perpustakaan:

### 1. Pengendali (Controllers)
Menangani logika bisnis, validasi form, pengolahan database, dan respon tampilan.
*   **[AnggotaController.php](file:///d:/CODING%20PORTOFOLIO/laravelperpus/laravelperpus/app/Http/Controllers/AnggotaController.php)**: Mengelola operasi CRUD data anggota perpustakaan (siswa) beserta pencarian dinamis berbasis nama, NIS, dan kelas.
*   **[AuthController.php](file:///d:/CODING%20PORTOFOLIO/laravelperpus/laravelperpus/app/Http/Controllers/AuthController.php)**: Menangani alur masuk (login), keluar (logout), validasi kredensial, dan regenerasi sesi keamanan pengguna.
*   **[BukuController.php](file:///d:/CODING%20PORTOFOLIO/laravelperpus/laravelperpus/app/Http/Controllers/BukuController.php)**: Mengelola CRUD data buku, pengarang, penerbit, nomor ISBN, kategori, dan stok buku.
*   **[DashboardController.php](file:///d:/CODING%20PORTOFOLIO/laravelperpus/laravelperpus/app/Http/Controllers/DashboardController.php)**: Mengagregasi data statistik perpustakaan (jumlah total buku, koleksi unik, jumlah anggota aktif, buku yang sedang dipinjam, dan keterlambatan) serta mendata peminjaman terbaru dan peminjaman yang akan segera jatuh tempo dalam 7 hari ke depan.
*   **[PeminjamanController.php](file:///d:/CODING%20PORTOFOLIO/laravelperpus/laravelperpus/app/Http/Controllers/PeminjamanController.php)**: Mengelola transaksi peminjaman dan pengembalian buku, penyesuaian otomatis stok buku (stok berkurang saat dipinjam, bertambah saat dikembalikan), pencatatan tanggal dikembalikan, serta pembaruan otomatis status keterlambatan jika tanggal kembali melewati batas hari ini.
*   **[PenggunaController.php](file:///d:/CODING%20PORTOFOLIO/laravelperpus/laravelperpus/app/Http/Controllers/PenggunaController.php)**: Mengelola hak akses admin untuk menambahkan, memperbarui, atau menghapus akun petugas dan administrator lainnya (dilengkapi proteksi agar akun yang sedang aktif tidak dapat menghapus dirinya sendiri).

### 2. Model Data (Models)
Representasi objek database serta relasi antartabel.
*   **[Anggota.php](file:///d:/CODING%20PORTOFOLIO/laravelperpus/laravelperpus/app/Models/Anggota.php)**: Model untuk tabel `anggota` dengan relasi One-to-Many (`hasMany`) ke transaksi peminjaman.
*   **[Buku.php](file:///d:/CODING%20PORTOFOLIO/laravelperpus/laravelperpus/app/Models/Buku.php)**: Model untuk tabel `buku` dengan relasi One-to-Many (`hasMany`) ke transaksi peminjaman.
*   **[Peminjaman.php](file:///d:/CODING%20PORTOFOLIO/laravelperpus/laravelperpus/app/Models/Peminjaman.php)**: Model untuk tabel `peminjaman` lengkap dengan konversi tipe data tanggal (`date casts`), relasi balik (`belongsTo`) ke `Anggota` dan `Buku`, serta metode utilitas `isTerlambat()` untuk mengecek keterlambatan.

### 3. Migrasi Database (Migrations)
Pendefinisian struktur dan relasi tabel pada basis data.
*   **[2026_06_09_052316_create_buku_table.php](file:///d:/CODING%20PORTOFOLIO/laravelperpus/laravelperpus/database/migrations/2026_06_09_052316_create_buku_table.php)**: Membuat struktur tabel `buku` beserta kolom judul, pengarang, penerbit, tahun terbit, kategori, isbn, dan stok default.
*   **[2026_06_09_052317_create_anggota_table.php](file:///d:/CODING%20PORTOFOLIO/laravelperpus/laravelperpus/database/migrations/2026_06_09_052317_create_anggota_table.php)**: Membuat struktur tabel `anggota` beserta kolom NIS (unik), nama, kelas, alamat, dan nomor telepon.
*   **[2026_06_09_052318_create_peminjaman_table.php](file:///d:/CODING%20PORTOFOLIO/laravelperpus/laravelperpus/database/migrations/2026_06_09_052318_create_peminjaman_table.php)**: Membuat struktur tabel transaksi `peminjaman` yang menghubungkan foreign key `anggota_id` dan `buku_id` menggunakan relasi constraint cascade, mencatat tanggal pinjam, batas kembali, tanggal dikembalikan, status enum (`dipinjam`, `dikembalikan`, `terlambat`), serta keterangan tambahan.
*   **[2026_06_09_052319_add_role_to_users_table.php](file:///d:/CODING%20PORTOFOLIO/laravelperpus/laravelperpus/database/migrations/2026_06_09_052319_add_role_to_users_table.php)**: Menambahkan kolom enum `role` (`admin`, `petugas`) dengan nilai bawaan `petugas` ke dalam tabel `users` bawaan Laravel.

### 4. Lembar Gaya CSS (Stylesheets)
Menghasilkan desain antarmuka modern yang estetik dengan transisi halus, palet warna elegan, dan dukungan responsif.
*   **[theme.css](file:///d:/CODING%20PORTOFOLIO/laravelperpus/laravelperpus/public/css/theme.css)**: Mendefinisikan variabel global CSS untuk warna tema premium (primer, sekunder, background, border, text), serta transisi animasi mikro.
*   **[login.css](file:///d:/CODING%20PORTOFOLIO/laravelperpus/laravelperpus/public/css/login.css)**: Gaya kartu login bergaya glassmorphism dengan background gradient yang interaktif dan memikat mata.
*   **[app-layout.css](file:///d:/CODING%20PORTOFOLIO/laravelperpus/laravelperpus/public/css/app-layout.css)**: Mengatur struktur layout dashboard, navigasi bilah sisi (sidebar) yang adaptif, desain tabel modern, kartu metrik statistik dengan indikator warna HSL, tombol aksi, formulir masukan, dan elemen responsif lainnya.

### 5. Halaman Tampilan (Blade Views)
Membangun struktur visual HTML dan komponen interaktif.
*   **[layouts/app.blade.php](file:///d:/CODING%20PORTOFOLIO/laravelperpus/laravelperpus/resources/views/layouts/app.blade.php)**: Berkas *master layout* utama yang menyajikan navigasi sidebar (Dashboard, Buku, Anggota, Transaksi, Pengguna/Petugas, Logout), notifikasi alert dinamis, serta header informasi user aktif.
*   **[auth/login.blade.php](file:///d:/CODING%20PORTOFOLIO/laravelperpus/laravelperpus/resources/views/auth/login.blade.php)**: Tampilan halaman login bagi admin/petugas perpustakaan.
*   **[dashboard/index.blade.php](file:///d:/CODING%20PORTOFOLIO/laravelperpus/laravelperpus/resources/views/dashboard/index.blade.php)**: Tampilan ringkasan eksekutif dengan statistik interaktif, daftar peminjaman terbaru, dan peringatan dini peminjaman yang mendekati tanggal jatuh tempo.
*   **Anggota**:
    *   **[anggota/index.blade.php](file:///d:/CODING%20PORTOFOLIO/laravelperpus/laravelperpus/resources/views/anggota/index.blade.php)**: Menampilkan tabel anggota perpustakaan, pagination, fitur pencarian, dan tombol aksi tambah/edit/hapus.
    *   **[anggota/create.blade.php](file:///d:/CODING%20PORTOFOLIO/laravelperpus/laravelperpus/resources/views/anggota/create.blade.php)**: Form tambah data anggota.
    *   **[anggota/edit.blade.php](file:///d:/CODING%20PORTOFOLIO/laravelperpus/laravelperpus/resources/views/anggota/edit.blade.php)**: Form ubah data anggota.
*   **Buku**:
    *   **[buku/index.blade.php](file:///d:/CODING%20PORTOFOLIO/laravelperpus/laravelperpus/resources/views/buku/index.blade.php)**: Menampilkan tabel daftar koleksi pustaka, pencarian, status stok, dan pagination.
    *   **[buku/create.blade.php](file:///d:/CODING%20PORTOFOLIO/laravelperpus/laravelperpus/resources/views/buku/create.blade.php)**: Form tambah data buku.
    *   **[buku/edit.blade.php](file:///d:/CODING%20PORTOFOLIO/laravelperpus/laravelperpus/resources/views/buku/edit.blade.php)**: Form ubah data buku.
*   **Peminjaman**:
    *   **[peminjaman/index.blade.php](file:///d:/CODING%20PORTOFOLIO/laravelperpus/laravelperpus/resources/views/peminjaman/index.blade.php)**: Tabel riwayat transaksi peminjaman lengkap dengan tag status berwarna (Dipinjam, Dikembalikan, Terlambat) dan filter status.
    *   **[peminjaman/create.blade.php](file:///d:/CODING%20PORTOFOLIO/laravelperpus/laravelperpus/resources/views/peminjaman/create.blade.php)**: Form input transaksi peminjaman dengan dropdown anggota dan buku yang stoknya tersedia.
    *   **[peminjaman/edit.blade.php](file:///d:/CODING%20PORTOFOLIO/laravelperpus/laravelperpus/resources/views/peminjaman/edit.blade.php)**: Form penyuntingan transaksi untuk memperbarui status peminjaman (misal: mengembalikan buku atau mencatat tanggal dikembalikan).
*   **Pengguna (Manajemen Petugas/Admin)**:
    *   **[pengguna/index.blade.php](file:///d:/CODING%20PORTOFOLIO/laravelperpus/laravelperpus/resources/views/pengguna/index.blade.php)**: Tabel pengelolaan daftar akun pengguna aplikasi (Admin & Petugas).
    *   **[pengguna/create.blade.php](file:///d:/CODING%20PORTOFOLIO/laravelperpus/laravelperpus/resources/views/pengguna/create.blade.php)**: Form tambah akun petugas baru.
    *   **[pengguna/edit.blade.php](file:///d:/CODING%20PORTOFOLIO/laravelperpus/laravelperpus/resources/views/pengguna/edit.blade.php)**: Form ubah akun petugas dan perannya.

---

## 🛠️ Berkas yang Dimodifikasi (MODIFIED)

Berkas-berkas bawaan Laravel yang diubah untuk diintegrasikan dengan fitur aplikasi Perpustakaan:

### 1. Model Utama Pengguna
*   **[User.php](file:///d:/CODING%20PORTOFOLIO/laravelperpus/laravelperpus/app/Models/User.php)**: Menambahkan atribut `'role'` ke properti `$fillable`.
    > [!IMPORTANT]
    > Penambahan `'role'` ke `$fillable` sangat krusial untuk mencegah kegagalan pengisian peran pengguna (*Mass Assignment Exception*) saat admin mendaftarkan petugas baru melalui formulir input aplikasi.

### 2. Penyemai Basis Data (Database Seeders)
*   **[DatabaseSeeder.php](file:///d:/CODING%20PORTOFOLIO/laravelperpus/laravelperpus/database/seeders/DatabaseSeeder.php)**: Menambahkan pembuatan akun default otomatis ke database dengan detail sebagai berikut:
    *   **Administrator**:
        *   Email: `admin@perpus.com`
        *   Password: `admin123`
        *   Peran: `admin`
    *   **Petugas**:
        *   Email: `petugas@perpus.com`
        *   Password: `petugas123`
        *   Peran: `petugas`

### 3. Konfigurasi Rute Aplikasi (Routing)
*   **[routes/web.php](file:///d:/CODING%20PORTOFOLIO/laravelperpus/laravelperpus/routes/web.php)**: Menambahkan deklarasi rute halaman login dan logout menggunakan `AuthController`. Semua halaman utama aplikasi (Dashboard, Buku, Anggota, Peminjaman, Pengguna) dimasukkan dalam kelompok rute (`Route::group`) yang dilindungi oleh middleware `'auth'`, menjamin bahwa tamu/pengguna luar tidak dapat mengakses sistem tanpa autentikasi yang valid.

### 4. Skenario Pengujian Otomatis (Feature Tests)
*   **[tests/Feature/ExampleTest.php](file:///d:/CODING%20PORTOFOLIO/laravelperpus/laravelperpus/tests/Feature/ExampleTest.php)**: Memperbarui tes default bawaan Laravel. Tes bawaan sebelumnya mengecek rute `/` langsung mengembalikan status 200. Karena rute `/` sekarang telah diproteksi oleh middleware `'auth'`, tes diperbarui menjadi:
    *   Memastikan rute `/` melakukan pengalihan (*redirect* dengan status `302`) ke `/login` bagi user yang belum login.
    *   Memastikan rute `/login` dapat dimuat dengan status sukses (`200`).

---

## 🚀 Cara Menyiapkan Proyek (Setup Guide)
Untuk menjalankan proyek ini di lingkungan lokal Anda, ikuti langkah-langkah berikut:

1.  **Instalasi Dependensi PHP**:
    ```bash
    composer install
    ```
2.  **Konfigurasi Environment**:
    Salin berkas `.env.example` menjadi `.env`, lalu konfigurasikan nama database Anda pada baris `DB_DATABASE`.
3.  **Membuat Kunci Aplikasi (App Key)**:
    ```bash
    php artisan key:generate
    ```
4.  **Menjalankan Migrasi & Pengisian Data Default**:
    Menjalankan pembuatan tabel-tabel perpustakaan baru beserta akun default admin dan petugas:
    ```bash
    php artisan migrate --seed
    ```
5.  **Menjalankan Server Lokal**:
    ```bash
    php artisan serve
    ```
    Buka peramban (browser) di alamat `http://127.0.0.1:8000` dan login menggunakan kredensial default di atas.
