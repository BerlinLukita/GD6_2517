## Unguided Soal 1 — Filter Konser Berdasarkan Kota

**Implementasi:**
Endpoint GET `/api/konser` sekarang mendukung parameter opsional `kota`.

**Hasil Pengujian:**

1. Tanpa filter kota: berhasil menampilkan seluruh konser.
2. Filter kota Bandung: hanya menampilkan konser dari Bandung.
3. Filter kota tidak tersedia: berhasil mengembalikan data kosong (`data: []`) dengan status 200 OK.

**Jawaban Pertanyaan:**

Filter ini aman dari SQL Injection karena Laravel Query Builder menggunakan parameter binding pada method `where()`. Input pengguna diperlakukan sebagai data, bukan perintah SQL.

**Bukti Pengujian:**

### 1. Tanpa Filter Kota
![Tanpa Filter](tiketwarnew/docs/bukti/soal1-tanpa-filter.png)

### 2. Filter Kota Bandung
![Filter Bandung](tiketwarnew/docs/bukti/soal1-filter-bandung.png)

### 3. Kota Tidak Tersedia
![Kota Tidak Tersedia](tiketwarnew/docs/bukti/soal1-kota-tidak-ada.png)



## Unguided Soal 2 — Token dengan Hak Akses Terbatas

**Implementasi:**

Login API membuat token Sanctum dengan ability `pesanan:baca`. Endpoint GET `/api/admin/pesanan` dilindungi middleware `auth:sanctum` dan `abilities:pesanan:baca`.

**Hasil Pengujian:**

1. Tanpa token: menghasilkan 401 Unauthorized.
2. Token dengan ability `pesanan:baca`: menghasilkan 200 OK dan berhasil menampilkan daftar pesanan.
3. Token dengan ability `konser:baca`: menghasilkan 403 Forbidden karena tidak memiliki izin membaca pesanan.

**Jawaban Pertanyaan:**

Perbedaan HTTP 401 dan 403 adalah:
- **401 Unauthorized:** Pengguna belum terautentikasi atau tidak memberikan token yang valid.
- **403 Forbidden:** Pengguna sudah terautentikasi, tetapi token tidak memiliki hak akses (ability) yang diperlukan.

Token tanpa autentikasi menghasilkan 401, sedangkan token dengan ability `konser:baca` menghasilkan 403 ketika mengakses endpoint yang membutuhkan `pesanan:baca`.

Bukti Pengujian:

### 1. Tanpa Token
![Tanpa Token](tiketwarnew/docs/bukti/soal2-tanpa-token.png)

### 2. Token dengan Ability Benar
![Ability Benar](tiketwarnew/docs/bukti/soal2-token-ability-benar.png)

### 3. Token dengan Ability Salah
![Ability Salah](tiketwarnew/docs/bukti/soal2-token-ability-salah.png)



## Unguided Soal 3 — Token dengan Masa Berlaku

Implementasi:

Token Sanctum dibuat dengan masa berlaku selama satu jam menggunakan argumen ketiga pada method `createToken()`, yaitu `now()->addHour()`.

Untuk pengujian, masa berlaku token sementara diubah menjadi 20 detik menggunakan `now()->addSeconds(20)`.

Hasil Pengujian:

1. Sebelum token kedaluwarsa: request GET `/api/admin/pesanan` berhasil dengan status 200 OK.
2. Setelah token kedaluwarsa: request ditolak dengan status 401 Unauthorized.
3. Masa berlaku token dikembalikan menjadi satu jam setelah pengujian.

Jawaban Pertanyaan:

Token yang tidak memiliki masa berlaku berbahaya apabila bocor karena token tersebut dapat terus digunakan oleh pihak yang tidak berwenang selama belum dicabut. Dengan memberikan masa berlaku, risiko penyalahgunaan token dapat dibatasi karena token otomatis tidak berlaku setelah waktu yang ditentukan.

Bukti Pengujian:

### 1. Token Sebelum Kedaluwarsa
![Token Aktif](tiketwarnew/docs/bukti/soal3-token-aktif.png)

### 2. Token Setelah Kedaluwarsa
![Token Kedaluwarsa](tiketwarnew/docs/bukti/soal3-token-kedaluwarsa.png)



## Unguided Soal 4 — Ganti Kata Sandi Admin

Implementasi:

Fitur ganti kata sandi admin dibuat melalui halaman GET `/akun/password` dan PUT `/akun/password`. Kedua route dilindungi middleware `auth`.

Form menyediakan tiga input, yaitu kata sandi saat ini, kata sandi baru, dan konfirmasi kata sandi baru.

Validasi menggunakan:
- `current_password`: memastikan kata sandi lama benar.
- `min:8`: memastikan kata sandi baru minimal 8 karakter.
- `confirmed`: memastikan konfirmasi sama dengan kata sandi baru.

Password disimpan menggunakan `$request->user()->update()`. Model User menggunakan cast `hashed` sehingga password otomatis di-hash.

Hasil Pengujian:

1. Password lama salah: ditolak dengan pesan `The password is incorrect.`
2. Password baru kurang dari 8 karakter: ditolak dengan pesan validasi minimal 8 karakter.
3. Password baru berhasil diubah: diarahkan kembali ke halaman `/pesanan` dengan pesan sukses.
4. Password baru digunakan untuk login kembali: berhasil.

Jawaban Pertanyaan:

Setelah kata sandi admin diganti, nilai `ADMIN_PASSWORD` di file `.env` menjadi tidak sesuai dengan password terbaru di database. Jika `php artisan migrate:fresh --seed` dijalankan kembali, seluruh tabel akan dihapus dan dibuat ulang, kemudian data admin akan dimasukkan kembali menggunakan nilai `ADMIN_PASSWORD` dari `.env`. Akibatnya, password admin akan kembali menggunakan password lama dari `.env`, bukan password yang baru saja diubah.

Bukti Pengujian:

### 1. Password Lama Salah
![Password Lama Salah](tiketwarnew/docs/bukti/soal4-password-lama-salah.png)

### 2. Password Berhasil Diubah
![Password Berhasil](tiketwarnew/docs/bukti/soal4-password-berhasil.png)

### 3. Password Kurang dari 8 Karakter
![Password Minimal](tiketwarnew/docs/bukti/soal4-password-minimal-8.png)



## Unguided Soal 5 — API CRUD Konser untuk Admin

Implementasi:

API CRUD konser untuk admin dibuat menggunakan tiga endpoint, yaitu POST `/api/konser` untuk menambahkan konser, PUT `/api/konser/{konser}` untuk memperbarui konser, dan DELETE `/api/konser/{konser}` untuk menghapus konser.

Ketiga endpoint dilindungi middleware `auth:sanctum`, sehingga hanya pengguna yang memiliki token autentikasi valid yang dapat mengaksesnya.

Validasi data menggunakan `$request->validate()` dengan aturan:
- `nama`: wajib diisi dan berupa string.
- `kota`: wajib diisi dan berupa string.
- `harga`: wajib diisi, berupa integer, dan minimal 0.
- `sisa`: wajib diisi, berupa integer, dan minimal 0.
- `tanggal`: wajib diisi dengan tanggal yang valid.
- `promotor_id`: wajib diisi dan harus terdaftar pada tabel promotor.

Data yang digunakan untuk menyimpan dan memperbarui konser berasal dari `$data` hasil validasi, bukan `$request->all()`.

Pada proses DELETE, sistem memeriksa apakah konser sudah memiliki pesanan menggunakan `$konser->pesanans()->exists()`. Jika sudah memiliki pesanan, penghapusan ditolak dengan status 409 Conflict. Jika belum memiliki pesanan, data konser berhasil dihapus dengan status 204 No Content.

Hasil Pengujian:

1. Menambahkan konser dengan data valid: berhasil dengan status `201 Created`.
2. Menambahkan konser dengan `promotor_id` tidak valid: ditolak dengan status `422 Unprocessable Entity`.
3. Memperbarui data konser: berhasil dengan status `200 OK`.
4. Menghapus konser tanpa pesanan: berhasil dengan status `204 No Content`.
5. Menghapus konser yang memiliki pesanan: ditolak dengan status `409 Conflict`.

Jawaban Pertanyaan:

HTTP 204 No Content digunakan pada proses DELETE karena data berhasil dihapus dan server tidak perlu mengembalikan isi respons tambahan. Sedangkan HTTP 200 OK biasanya digunakan ketika server mengembalikan respons yang berisi data atau informasi.

Konser yang sudah memiliki pesanan tidak boleh dihapus karena data pesanan memiliki hubungan dengan data konser. Jika konser dihapus, hubungan dan konsistensi data pesanan dapat terganggu. Oleh karena itu, sistem melakukan pemeriksaan terlebih dahulu dan menolak penghapusan konser yang masih memiliki pesanan menggunakan status 409 Conflict.

**Bukti Pengujian:**

### 1. POST Tambah Konser Berhasil
![POST Tambah Konser](tiketwarnew/docs/bukti/soal5-post-berhasil.png)

### 2. POST Promotor Tidak Valid
![Validasi Promotor](tiketwarnew/docs/bukti/soal5-post-promotor-invalid.png)

### 3. PUT Update Konser
![PUT Update Konser](tiketwarnew/docs/bukti/soal5-put-update.png)

### 4. DELETE Konser Tanpa Pesanan
![DELETE Tanpa Pesanan](tiketwarnew/docs/bukti/soal5-delete-tanpa-pesanan.png)

### 5. DELETE Konser Dengan Pesanan
![DELETE Dengan Pesanan](tiketwarnew/docs/bukti/soal5-delete-dengan-pesanan.png)



## Unguided Soal 6 — API Bayar dan Batal Pesanan

**Implementasi:**

Fitur pembayaran dan pembatalan pesanan dibuat menggunakan dua endpoint API, yaitu PATCH `/api/pesanan/{pesanan}/bayar` untuk membayar pesanan dan PATCH `/api/pesanan/{pesanan}/batal` untuk membatalkan pesanan.

Kedua endpoint dilindungi middleware `auth:sanctum`, sehingga hanya pengguna dengan token autentikasi yang valid yang dapat mengaksesnya.

Pada proses pembayaran, sistem memeriksa apakah status pesanan masih `menunggu_bayar`. Jika sesuai, status pesanan diubah menjadi `lunas`. Jika status bukan `menunggu_bayar`, sistem mengembalikan HTTP 409 Conflict.

Pada proses pembatalan, sistem menggunakan `DB::transaction()` dan `lockForUpdate()` untuk menjaga konsistensi data. Jika pesanan masih `menunggu_bayar`, status diubah menjadi `batal` dan stok tiket konser dikembalikan sesuai jumlah tiket yang dipesan menggunakan `increment()`.

Jika status pesanan bukan `menunggu_bayar`, pembatalan ditolak dengan HTTP 409 Conflict.

**Hasil Pengujian:**

1. Membayar pesanan dengan status `menunggu_bayar`: berhasil, status berubah menjadi `lunas` dengan HTTP 200 OK.
2. Membayar kembali pesanan yang sudah `lunas`: ditolak dengan HTTP 409 Conflict.
3. Membatalkan pesanan dengan status `menunggu_bayar`: berhasil, status berubah menjadi `batal` dengan HTTP 200 OK.
4. Mengembalikan stok tiket setelah pembatalan: berhasil, stok bertambah dari 22 menjadi 23 tiket.
5. Membatalkan kembali pesanan yang sudah `batal`: ditolak dengan HTTP 409 Conflict.

**Jawaban Pertanyaan:**

Pengecekan status pesanan dilakukan di dalam transaksi setelah `lockForUpdate()` karena proses tersebut memastikan data pesanan dikunci sementara agar tidak diubah secara bersamaan oleh proses lain.

Dengan demikian, sistem dapat memeriksa status pesanan terbaru sebelum melakukan pembayaran atau pembatalan. Hal ini mencegah terjadinya pembayaran atau pembatalan ganda serta menjaga konsistensi antara data pesanan dan stok tiket konser.

**Bukti Pengujian:**

### 1. Bayar Pesanan Berhasil (200 OK)
![Bayar Pesanan](tiketwarnew/docs/bukti/soal6-bayar-berhasil.png)

### 2. Bayar Ulang Pesanan yang Sudah Lunas (409 Conflict)
![Bayar Pesanan Lunas](tiketwarnew/docs/bukti/soal6-bayar-sudah-lunas.png)

### 3. Batalkan Pesanan Berhasil (200 OK)
![Batal Pesanan](tiketwarnew/docs/bukti/soal6-batal-berhasil.png)

### 4. Stok Tiket Berhasil Dikembalikan
![Stok Dikembalikan](tiketwarnew/docs/bukti/soal6-stok-dikembalikan.png)

### 5. Batalkan Ulang Pesanan yang Sudah Batal (409 Conflict)
![Batal Pesanan Ulang](tiketwarnew/docs/bukti/soal6-batal-sudah-batal.png)



## Unguided Soal 7 — API Laporan Ringkasan untuk Admin

**Implementasi:**

Membuat endpoint `GET /api/admin/laporan` untuk menampilkan laporan ringkasan pesanan khusus admin. Endpoint dilindungi middleware `auth:sanctum`, sehingga hanya pengguna yang memiliki token autentikasi valid yang dapat mengaksesnya.

Laporan menggunakan agregasi database untuk menghitung jumlah seluruh pesanan (`COUNT`), total pendapatan dari pesanan berstatus lunas (`SUM`), dan jumlah pesanan berdasarkan status (`GROUP BY`).

**Hasil Pengujian:**

1. Mengakses endpoint menggunakan Bearer Token admin berhasil dengan status `200 OK`.
2. API menampilkan jumlah pesanan sebanyak 6.
3. Total pendapatan dari pesanan lunas sebesar Rp6.450.000.
4. Jumlah pesanan berdasarkan status: 2 batal dan 4 lunas.
5. Mengakses endpoint tanpa token menghasilkan `401 Unauthorized` dengan pesan `Unauthenticated.`

**Jawaban Pertanyaan:**

Agregasi database lebih efisien karena proses perhitungan seperti `COUNT`, `SUM`, dan `GROUP BY` dilakukan langsung oleh database. Dengan demikian, aplikasi tidak perlu mengambil seluruh data pesanan ke PHP untuk dihitung satu per satu. Hal ini mengurangi transfer data dan penggunaan memori sehingga lebih efisien, terutama ketika jumlah pesanan semakin banyak.

**Bukti Pengujian:**

![Pengujian API laporan menggunakan token admin](tiketwarnew/docs/bukti/soal7-laporan-token-valid.png)

![Pengujian API laporan tanpa token](tiketwarnew/docs/bukti/soal7-laporan-tanpa-token.png)




## Catatan artisan serve dan composer run dev

Modul ini cukup memakai php artisan serve karena tidak memerlukan proses build frontend.

## Versi Tools

- PHP: 8.2.12
- Composer: 2.8.12
- Laravel Installer: 5.20.0

## Cara Menjalankan Proyek TiketWar

1.Nyalakan Apache dan MySQL melalui XAMPP.

2.Buat database tiketwarnew2 melalui phpMyAdmin.

3.Dari folder repository, masuk ke folder proyek Laravel dengan perintah cd tiketwarnew.

4.Install dependensi Composer dengan perintah composer install.

5.Salin file .env.example menjadi .env menggunakan perintah copy .env.example .env pada Windows.

6.Atur konfigurasi database pada file .env sesuai database lokal.

7.Jalankan perintah php artisan key:generate.

8.Jalankan migration dan seeder menggunakan php artisan migrate:fresh --seed untuk membuat tabel dan mengisi data awal.

9.Jalankan aplikasi dengan php artisan serve.

10.Buka alamat http://127.0.0.1:8000 melalui browser.

## Latihan Debugging Modul 8

1.Latihan Debugging : PHP Lama Masih Terpakai

Penyebab: PHP yang digunakan terminal masih mengarah ke versi lama karena urutan PATH di Windows memprioritaskan folder PHP lama.

Solusi:

- Jalankan where php untuk melihat lokasi PHP yang digunakan.

- Atur Environment Variables (PATH) agar folder PHP versi baru berada di urutan paling atas.

- Tutup dan buka kembali terminal.

- Jalankan php -v untuk memastikan versi PHP sudah berubah.

2.Latihan Debugging: artisan Tidak Ditemukan

Penyebab: Perintah dijalankan bukan dari folder utama project Laravel, sehingga file artisan tidak ditemukan.

Solusi: Masuk ke folder project terlebih dahulu dengan cd tiketwar, lalu jalankan php artisan serve.

3.Latihan Debugging: composer run dev Menampilkan Error

Penyebab: Perintah composer run dev menjalankan Vite yang membutuhkan dependensi Node.js, tetapi npm install belum dijalankan.

Solusi: Cukup jalankan php artisan serve karena belum membutuhkan Vite. Jika memang ingin menggunakan Vite, jalankan npm install terlebih dahulu.

4.Latihan Debugging: Ribuan File Muncul di Git

Penyebab: Folder /vendor berisi ribuan file dependensi Composer. Karena baris /vendor di .gitignore dihapus, Git menganggap file tersebut sebagai file baru yang perlu dilacak.

Solusi:
- Tambahkan kembali /vendor ke file .gitignore.
- Jika sudah terlanjur dilacak Git, jalankan git rm -r --cached vendor.
- Jalankan git status untuk memastikan folder vendor tidak lagi muncul sebagai file baru.

5.Latihan Debugging: Tanda Titik Koma

Penyebab: Kurang tanda titik koma (;) setelah perintah return, sehingga menyebabkan syntax error pada PHP.

Solusi: Tambahkan titik koma di akhir baris:

Route::get('/halo', function () {
    return 'Halo, selamat datang di TiketWar!';
});

6.Latihan Debugging: Variabel Tidak Terdefinisi

Penyebab: Variabel $id belum didefinisikan di dalam function karena parameter {id} dari URL belum diteruskan ke function.

Solusi: Tambahkan $id sebagai parameter function:
Route::get('/konser/{id}', function ($id) {
    return 'Detail konser nomor ' . $id;
});

7.Latihan Debugging: View Tidak Ditemukan

Penyebab: Laravel menggunakan Blade sebagai template engine. File view seharusnya menggunakan ekstensi .blade.php, bukan hanya .php.

Solusi: Ubah nama file konser.php menjadi konser.blade.php dan simpan di folder resources/views/.

8.Latihan Debugging: Variabel Tidak Terkirim

Penyebab: Variabel $daftarKonser belum didefinisikan sebelum dipanggil menggunakan compact(), sehingga Laravel tidak menemukan variabel tersebut.

Solusi: Definisikan variabel $daftarKonser terlebih dahulu sebelum mengirimkannya ke view.

9.Latihan Debugging: Penutup yang Lupa

Penyebab: Direktif Blade @if belum ditutup dengan @endif, sehingga menyebabkan error saat halaman dibuka.

Solusi: Tambahkan @endif di bagian akhir kode.
@if ($konser['sisa'] > 0)
    <span class="badge bg-success">Tersedia</span>
@else
    <span class="badge bg-danger">Sold Out</span>
@endif

10.Latihan Debugging: Layout Tidak Ditemukan

Penyebab: Nama folder tidak sesuai dengan yang dipanggil pada @extends('layouts.main'). Laravel mencari folder layouts, tetapi file berada di folder layout.

Solusi: Ubah nama folder layout menjadi layouts agar sesuai dengan pemanggilan pada Blade.

Struktur yang benar:
resources/
└── views/
    └── layouts/
        └── main.blade.php

11.Latihan Debugging: Route Tidak Terdefinisi

Penyebab: Route /tentang belum diberi nama, sehingga Laravel tidak mengenali nama route tentang saat dipanggil menggunakan route('tentang').

Solusi: Tambahkan ->name('tentang') pada route.
Route::view('/tentang', 'about')->name('tentang');

12.Latihan Debugging: Kunci Array Tidak Ada

Penyebab: Route tidak memeriksa apakah $id tersedia di dalam array $daftarKonser sebelum mengakses datanya.

Solusi: Tambahkan isset() dan abort_unless() untuk menampilkan halaman 404 jika ID tidak ditemukan.
Route::get('/konser/{id}', function ($id) use ($daftarKonser) {
    abort_unless(isset($daftarKonser[$id]), 404);

    return view('konser-detail', [
        'id' => $id,
        'konser' => $daftarKonser[$id]
    ]);
});

13.Latihan Debugging: CSS Hilang di Halaman Detail

Penyebab: Path CSS menggunakan alamat relatif (css/style.css). Saat dibuka melalui /konser/1, browser mencari file CSS di lokasi yang salah.

Solusi: Gunakan helper asset() Laravel agar path CSS selalu mengarah ke folder public.
<link rel="stylesheet" href="{{ asset('css/style.css') }}">

## Latihan Debugging Modul 9

1. Lathan Debugging : Koneksi Ditolak

   Penyebab: MySQL belum berjalan atau konfigurasi koneksi database pada file `.env` tidak sesuai, misalnya DB_HOST atau DB_PORT salah.

   Solusi: Pastikan MySQL di XAMPP sudah berjalan. Periksa konfigurasi DB_CONNECTION, DB_HOST, DB_PORT, DB_DATABASE, DB_USERNAME, dan DB_PASSWORD pada file `.env`.

2. Lathan Debugging : Model Belum Punya $fillable

   Penyebab: Model belum memiliki properti `$fillable`, sehingga Laravel menolak proses mass assignment dan menghasilkan MassAssignmentException.

   Solusi: Tambahkan properti `$fillable` pada model Konser dengan mendaftarkan kolom yang boleh diisi. Jika `$fillable` sudah ada tetapi kolom `tanggal` tidak didaftarkan, kolom tersebut akan diabaikan oleh Laravel.

3. Lathan Debugging : 419 Page Expired

   Penyebab: Form menggunakan metode POST tetapi tidak menyertakan token CSRF.

   Solusi: Tambahkan direktif `@csrf` di dalam form agar Laravel dapat memverifikasi permintaan yang dikirim.

4. Lathan Debugging : 405 Method Not Allowed

   Penyebab: Form mengirim metode POST, sedangkan route update menggunakan metode PUT.

   Solusi: Tambahkan `@method('PUT')` setelah `@csrf` di dalam form agar Laravel mengenali permintaan sebagai PUT.


## Latihan Debugging – Modul 10: Transaksi Pesanan

### 1. Debugging 1 – Total dari Form

**Kesalahan:**

Kesalahannya adalah mengambil nilai `total` dari input form menggunakan `$request->total`. Nilai tersebut berasal dari browser sehingga pengguna dapat mengubahnya sendiri melalui Developer Tools (F12), meskipun input menggunakan tipe `hidden`.

**Mengapa berbahaya:**

Pengguna dapat memanipulasi nilai total pembayaran. Contohnya, harga tiket sebenarnya Rp1.500.000, tetapi pengguna mengubah nilai total menjadi Rp1. Dengan demikian, sistem dapat menyimpan total pembayaran yang tidak sesuai dengan harga sebenarnya.

**Perbaikan:**

Nilai total harus dihitung langsung di sisi server berdasarkan harga konser dan jumlah tiket yang dipesan. Jangan mengambil nilai total dari input pengguna.

Contoh perbaikan:

```php
Pesanan::create([
    'konser_id' => $terkunci->id,
    'nama_pemesan' => $data['nama_pemesan'],
    'email' => $data['email'],
    'jumlah' => $data['jumlah'],
    'harga_satuan' => $terkunci->harga,
    'total' => $terkunci->harga * $data['jumlah'],
    'status' => Pesanan::MENUNGGU_BAYAR,
]);
```

Dengan cara ini, total pembayaran selalu dihitung oleh server berdasarkan harga tiket yang berlaku dan jumlah tiket yang dipesan.

### 2. Debugging 2 – Pengecekan Stok Tanpa Kunci

**Kesalahan:**

Kesalahannya adalah melakukan pengecekan stok menggunakan `$konser->sisa` tanpa mengunci baris data konser terlebih dahulu. Pengecekan dan pengurangan stok juga tidak dilindungi dengan transaksi database.

**Mengapa berbahaya:**

Kesalahan ini dapat menyebabkan *overselling*, yaitu tiket terjual melebihi stok yang tersedia.

Contohnya, stok tiket hanya tersisa 1. Dua pembeli melakukan pemesanan hampir bersamaan. Keduanya dapat membaca stok yang sama, yaitu 1, sehingga keduanya lolos pengecekan dan berhasil membuat pesanan. Akibatnya, satu tiket dapat terjual kepada dua pembeli.

**Perbaikan:**

Gunakan `DB::transaction()` untuk memastikan seluruh proses pemesanan berhasil atau dibatalkan bersama-sama. Gunakan `lockForUpdate()` sebelum membaca dan mengecek stok agar pembeli lain harus menunggu sampai transaksi pertama selesai.

Contoh perbaikan:

```php
$berhasil = DB::transaction(function () use ($konser, $data) {
    $terkunci = Konser::lockForUpdate()->findOrFail($konser->id);

    if ($data['jumlah'] > $terkunci->sisa) {
        throw ValidationException::withMessages([
            'jumlah' => 'Sisa tiket hanya ' . $terkunci->sisa . '.',
        ]);
    }

    Pesanan::create([
        'konser_id' => $terkunci->id,
        'nama_pemesan' => $data['nama_pemesan'],
        'email' => $data['email'],
        'jumlah' => $data['jumlah'],
        'harga_satuan' => $terkunci->harga,
        'total' => $terkunci->harga * $data['jumlah'],
        'status' => Pesanan::MENUNGGU_BAYAR,
    ]);

    $terkunci->decrement('sisa', $data['jumlah']);

    return true;
});
```

Dengan menggunakan transaksi database dan `lockForUpdate()`, pengecekan stok, pembuatan pesanan, serta pengurangan stok dilakukan secara aman. Jika terjadi kesalahan, perubahan dalam transaksi akan dibatalkan (*rollback*).

---


   ## Jawaban Pertanyaan Seeder

    Jumlah data tetap 3 promotor dan 5 konser karena perintah php artisan migrate:fresh --seed akan menghapus seluruh tabel terlebih dahulu, menjalankan ulang semua migration, kemudian menjalankan DatabaseSeeder.

    DatabaseSeeder memasukkan data yang sama setiap kali dijalankan, yaitu 3 promotor dan 5 konser. Oleh karena itu, data tidak bertambah menjadi dua kali lipat karena data sebelumnya sudah dihapus sebelum proses seeding dilakukan.


   ## Latihan Debugging - Laporan dan Eskpor PDF


### Debugging 3: Tanggal Sampai yang Hilang

**Permasalahan:**

Filter tanggal menggunakan kode berikut:

```php
->when($request->query('sampai'), function ($query, $sampai) {
    $query->where('created_at', '<=', $sampai);
})
```

Ketika pengguna memilih tanggal sampai hari ini, pesanan yang dibuat hari ini pukul 14.30 tidak muncul.

**Penyebab:**

Kolom `created_at` menyimpan tanggal sekaligus waktu (datetime). Ketika membandingkan `created_at` dengan tanggal seperti `2026-11-09`, database menganggap tanggal tersebut sebagai `2026-11-09 00:00:00`.

Akibatnya, pesanan yang dibuat pada pukul 14.30 dianggap lebih besar daripada batas waktu tersebut sehingga tidak ditampilkan.

**Solusi:**

Menggunakan `whereDate()` agar perbandingan hanya berdasarkan tanggal dan mengabaikan waktu.

```php
->when($request->query('sampai'), function ($query, $sampai) {
    $query->whereDate('created_at', '<=', $sampai);
})
```

**Kesimpulan:**

Penggunaan `whereDate()` memastikan seluruh pesanan pada tanggal yang dipilih tetap ditampilkan, tanpa terpengaruh jam pembuatannya.

---

### Debugging 4: PDF Berantakan

**Permasalahan:**

Mahasiswa menyalin halaman laporan biasa (`laporan.blade.php`) menjadi `laporan-pdf.blade.php`, tetapi masih menggunakan:

```php
@extends('layouts.main')

@section('title', 'Laporan Penjualan')

@section('content')
    ...
@endsection
```

Akibatnya, hasil PDF menampilkan navbar dan footer yang tidak sesuai, tampilan Bootstrap tidak berfungsi, serta kolom tabel menjadi tidak rapi.

**Penyebab:**

File `layouts.main` merupakan layout untuk halaman web yang menggunakan Bootstrap melalui CDN. Sementara itu, Dompdf membuat PDF di server dan tidak menjalankan browser seperti Chrome.

Dompdf tidak dapat diandalkan untuk mengambil CSS eksternal dari CDN, tidak menjalankan JavaScript, serta memiliki keterbatasan dukungan CSS.

**Solusi:**

Membuat file `laporan-pdf.blade.php` sebagai dokumen HTML mandiri tanpa menggunakan `@extends('layouts.main')`, kemudian menambahkan CSS langsung di dalam tag `<style>`.

Contoh perbaikannya:

```html
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Laporan Pesanan TiketWar</title>

    <style>
        body {
            font-family: DejaVu Sans, sans-serif;
            font-size: 11px;
            color: #222;
        }

        h1 {
            font-size: 18px;
            margin-bottom: 4px;
        }

        table {
            width: 100%;
            border-collapse: collapse;
        }

        th, td {
            border: 1px solid #999;
            padding: 5px 6px;
            text-align: left;
        }

        th {
            background: #e5e7eb;
        }
    </style>
</head>
<body>

    <h1>Laporan Pesanan TiketWar</h1>

    <!-- Isi tabel laporan -->

</body>
</html>
```

**Kesimpulan:**

View PDF harus dibuat secara mandiri menggunakan HTML dan CSS sederhana. CSS ditulis langsung di dalam file agar Dompdf dapat memproses tampilan laporan dengan baik tanpa bergantung pada Bootstrap CDN.

---

### Debugging Tambahan: Namespace Declaration Error

**Permasalahan:**

Saat membuka halaman `/laporan`, Laravel menampilkan error:

```text
Symfony\Component\ErrorHandler\Error\FatalError

Namespace declaration statement has to be the very first
statement or after any declare call in the script.
```

**Penyebab:**

Deklarasi `namespace` harus menjadi pernyataan pertama di dalam file PHP setelah tag pembuka `<?php`. Adanya karakter, output HTML, atau BOM sebelum deklarasi namespace dapat menyebabkan error.

**Solusi:**

Memastikan file `LaporanController.php` dimulai langsung dengan `<?php`, tanpa karakter atau baris kosong di luarnya.

```php
<?php

namespace App\Http\Controllers;

use App\Models\Pesanan;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;


## Latihan Debugging - Modul 8 API dan Auntentikasi

# Jawaban Latihan Debugging – Modul 8 API dan Autentikasi

Repository: GD6_2517

## 1. Debugging 1: Pesanan dari Semua Isian

**Kesalahan:**

Kode berikut menggunakan `$request->all()` secara langsung untuk membuat pesanan:

```php
Pesanan::create($request->all());
```

Cara ini berbahaya karena semua data yang dikirim pengguna dari Postman langsung diteruskan ke proses penyimpanan tanpa validasi dan pembatasan yang jelas.

**Mengapa berbahaya:**

Pengguna dapat memanipulasi data yang seharusnya ditentukan oleh server, seperti `harga_satuan`, `total`, dan `status`. Contohnya, pengguna dapat mengirim status `lunas` atau mengubah harga tiket menjadi lebih murah.

Laravel memang memiliki perlindungan mass assignment melalui `$fillable` pada model. Kolom yang tidak diizinkan dalam `$fillable` tidak akan diisi melalui `create()`. Namun, apabila kolom sensitif dimasukkan ke `$fillable`, pengguna tetap berpotensi memanipulasinya.

**Perbaikan:**

Gunakan validasi untuk membatasi data yang boleh dikirim pengguna. Nilai harga, total pembayaran, dan status pesanan harus dihitung atau ditentukan oleh server.

Contoh:

```php
$data = $request->validate([
    'nama_pemesan' => ['required', 'string', 'max:255'],
    'email'        => ['required', 'email'],
    'jumlah'       => ['required', 'integer', 'min:1'],
]);

$hargaSatuan = $konser->harga;
$total = $hargaSatuan * $data['jumlah'];

$pesanan = Pesanan::create([
    'nama_pemesan' => $data['nama_pemesan'],
    'email'        => $data['email'],
    'jumlah'       => $data['jumlah'],
    'konser_id'    => $konser->id,
    'harga_satuan' => $hargaSatuan,
    'total'        => $total,
    'status'       => 'menunggu_bayar',
]);
```

Dengan demikian, pengguna hanya dapat mengirim data yang diperlukan, sedangkan informasi penting lainnya ditentukan oleh server.

## 2. Debugging 2: Postman Menerima HTML

**Kesalahan:**

Request Postman yang digunakan adalah:

```http
GET http://127.0.0.1:8000/api/user
```

Request tersebut tidak memiliki header `Accept: application/json`.

Akibatnya, Laravel dapat menganggap permintaan berasal dari browser sehingga ketika pengguna belum login, middleware `auth` mengarahkan pengguna ke halaman login berbentuk HTML.

**Mengapa berbahaya:**

API seharusnya memberikan respons dalam format JSON kepada aplikasi atau klien seperti Postman. Jika respons berupa halaman HTML, aplikasi yang menggunakan API akan kesulitan membaca dan mengolah respons autentikasi.

Sebelum route login dibuat, Laravel juga dapat menampilkan error `Route [login] not defined` ketika middleware mencoba mengarahkan pengguna ke route login yang belum tersedia.

**Perbaikan:**

Tambahkan header berikut pada request Postman:

```http
Accept: application/json
```

Contoh request:

```http
GET http://127.0.0.1:8000/api/user

Headers:
Accept: application/json
```

Dengan header tersebut, Laravel mengetahui bahwa klien mengharapkan JSON. Jika belum login, respons yang diberikan adalah status `401 Unauthorized` dalam format JSON, bukan halaman login HTML.

## 3. Debugging 3: Login yang Selalu 419

**Kesalahan:**

Form login menggunakan metode `POST`, tetapi tidak menyertakan direktif `@csrf`.

Kode yang salah:

```html
<form action="{{ route('login.proses') }}" method="POST">
    <input type="email" name="email">
    <input type="password" name="password">
    <button type="submit">Masuk</button>
</form>
```

**Mengapa berbahaya:**

Laravel menggunakan perlindungan CSRF (Cross-Site Request Forgery) untuk memeriksa apakah permintaan yang dikirim melalui form berasal dari aplikasi yang sah.

Setiap form yang mengirim permintaan POST melalui web harus menyertakan token CSRF. Jika token tidak tersedia atau tidak valid, Laravel menolak permintaan dan menampilkan error `419 Page Expired`.

Mematikan middleware CSRF bukan solusi yang benar karena dapat membuat aplikasi rentan terhadap serangan CSRF.

**Perbaikan:**

Tambahkan `@csrf` di dalam form login.

```html
<form action="{{ route('login.proses') }}" method="POST">
    @csrf

    <input type="email" name="email">
    <input type="password" name="password">

    <button type="submit">Masuk</button>
</form>
```

Dengan adanya `@csrf`, Laravel akan menyertakan token CSRF secara otomatis sehingga permintaan POST dapat diproses apabila token tersebut valid.

## 4. Debugging 4: Login Buatan Sendiri

**Kesalahan:**

Kode login membandingkan password dari pengguna secara langsung dengan password yang tersimpan di database:

```php
if ($user->password !== $request->password) {
    return back()->withErrors([
        'password' => 'Kata sandi salah.'
    ]);
}
```

Cara tersebut salah karena password pengguna seharusnya disimpan dalam bentuk hash, bukan teks biasa.

Selain itu, kode tersebut tidak melakukan validasi input, tidak menggunakan `Auth::attempt()`, dan tidak memperbarui session setelah login berhasil.

**Mengapa berbahaya:**

1. Password yang disimpan dalam bentuk teks biasa dapat diketahui apabila database bocor.
2. Perbandingan langsung password tidak dapat memverifikasi password yang telah di-hash dengan benar.
3. Tanpa validasi, data yang masuk tidak diperiksa terlebih dahulu.
4. Tanpa regenerasi session, aplikasi lebih rentan terhadap session fixation, yaitu penggunaan ID session lama oleh pihak yang tidak berwenang.

**Perbaikan:**

Gunakan `Auth::attempt()` untuk memeriksa email dan password. Laravel akan membandingkan password yang diberikan dengan hash password yang tersimpan di database.

Contoh kode yang benar:

```php
public function login(Request $request)
{
    $credentials = $request->validate([
        'email' => ['required', 'email'],
        'password' => ['required'],
    ]);

    if (!Auth::attempt($credentials)) {
        return back()
            ->withErrors([
                'email' => 'Email atau kata sandi salah.'
            ])
            ->onlyInput('email');
    }

    $request->session()->regenerate();

    return redirect()->intended(route('pesanan.index'));
}
```

Perbaikan tersebut memiliki tiga hal penting:

1. Validasi input menggunakan `$request->validate()`.
2. Autentikasi menggunakan `Auth::attempt()` untuk memverifikasi email dan password.
3. Regenerasi session menggunakan `$request->session()->regenerate()` setelah login berhasil untuk mencegah session fixation.

Selain itu, password admin harus disimpan menggunakan hashing, bukan teks biasa. Laravel dapat menangani hashing password melalui fitur hashed cast pada model User.

## 5. Debugging 5: Tombol Hilang, Halaman Tetap Terbuka

**Kesalahan:**

Tombol Tambah Konser sudah disembunyikan menggunakan `@auth`, tetapi route untuk menambahkan konser belum dilindungi middleware `auth`.

Kode view:

```php
@auth
    <a href="{{ route('konser.create') }}"
       class="btn btn-primary">
        Tambah Konser
    </a>
@endauth
```

Kode route yang salah:

```php
Route::get('/konser/create', [KonserController::class, 'create'])
    ->name('konser.create');

Route::post('/konser', [KonserController::class, 'store'])
    ->name('konser.store');
```

**Mengapa berbahaya:**

Direktif `@auth` hanya mengatur tampilan tombol berdasarkan status login pengguna. Direktif tersebut tidak memberikan perlindungan terhadap route.

Pengunjung yang belum login memang tidak melihat tombol Tambah Konser, tetapi masih dapat mengetik alamat `/konser/create` secara langsung di browser.

Karena route tidak menggunakan middleware `auth`, pengunjung tetap dapat membuka form dan menyimpan konser baru.

**Perbaikan:**

Lindungi route admin menggunakan middleware `auth`.

```php
Route::middleware('auth')->group(function () {

    Route::get('/konser/create', [KonserController::class, 'create'])
        ->name('konser.create');

    Route::post('/konser', [KonserController::class, 'store'])
        ->name('konser.store');

});
```

Dengan menggunakan middleware `auth`, pengguna yang belum login akan diarahkan ke halaman login ketika mencoba mengakses route tersebut secara langsung.

Direktif `@auth` tetap digunakan pada view untuk menyembunyikan tombol dari pengunjung.

**Kesimpulan:**

Perlindungan aplikasi harus menggunakan dua lapisan:

1. Middleware `auth` pada route untuk mencegah pengguna yang belum login mengakses halaman admin.
2. Direktif `@auth` pada Blade untuk menyembunyikan menu dan tombol admin dari pengunjung.

Keduanya memiliki fungsi berbeda dan harus digunakan bersama agar halaman admin TiketWar terlindungi dengan baik.

---

## Kesimpulan Umum

Dari kelima latihan debugging tersebut, dapat disimpulkan bahwa keamanan aplikasi Laravel perlu memperhatikan beberapa hal penting:

1. Hindari penggunaan `$request->all()` secara langsung untuk menyimpan data penting. Gunakan validasi dan batasi data yang dapat diterima.
2. Gunakan header `Accept: application/json` ketika mengakses API melalui Postman agar respons sesuai format yang diharapkan.
3. Sertakan `@csrf` pada setiap form POST untuk melindungi aplikasi dari serangan CSRF.
4. Gunakan `Auth::attempt()` untuk autentikasi dan simpan password dalam bentuk hash.
5. Gunakan middleware `auth` untuk melindungi route admin dan `@auth` untuk mengatur tampilan menu serta tombol.

Dengan menerapkan langkah-langkah tersebut, aplikasi TiketWar menjadi lebih aman dan pengelolaan autentikasi dapat berjalan sesuai dengan mekanisme Laravel.


# Jawaban Latihan Debugging Modul 9
**Mata Kuliah:** Pemrograman Aplikasi Web  
**Proyek:** TiketWar – React dan Integrasi Laravel

## Debugging 1: Kotak Pencarian Tidak Bisa Diketik

**Masalah:**

Input pencarian menggunakan atribut `value={kataKunci}` tetapi tidak memiliki `onChange`. Akibatnya, nilai input dikendalikan oleh state React dan tidak dapat berubah ketika pengguna mengetik.

**Penyebab:**

React menganggap input tersebut sebagai controlled input. Karena tidak ada fungsi `onChange` untuk memperbarui state, nilai input akan tetap kosong.

**Perbaikan:**

Tambahkan `onChange` yang memanggil fungsi setter state.

```jsx
<input
  type="search"
  className="cari"
  placeholder="Cari nama konser"
  value={kataKunci}
  onChange={(e) => setKataKunci(e.target.value)}
/>
```

## Debugging 2: Alamat API Tidak Terbaca

**Masalah:**

Variabel pada file `.env` ditulis sebagai `API_URL`, sehingga alamat API tidak terbaca oleh aplikasi React Vite.

**Penyebab:**

Vite hanya mengekspos variabel environment yang memiliki awalan `VITE_` ke kode frontend. Akibatnya, `import.meta.env.API_URL` menghasilkan `undefined`. Permintaan fetch kemudian menuju alamat yang salah dan dapat menerima halaman HTML dari Vite, bukan JSON API.

**Perbaikan:**

Ubah nama variabel di `.env` dan `.env.example` menjadi:

```env
VITE_API_URL=http://127.0.0.1:8000/api
```

Kemudian akses menggunakan:

```javascript
const API_URL = import.meta.env.VITE_API_URL;
```

Setelah itu, restart server Vite dengan menghentikannya menggunakan `Ctrl + C`, lalu jalankan kembali `npm run dev`.

## Debugging 3: Permintaan Tanpa Henti

**Masalah:**

Kode `useEffect` tidak memiliki argumen kedua berupa dependency array. Akibatnya, permintaan API terus dikirim berulang kali.

**Penyebab:**

Tanpa dependency array, `useEffect` dijalankan setiap kali komponen melakukan render. Ketika data berhasil diambil, `setDaftar()` memperbarui state dan menyebabkan render ulang. Hal tersebut membuat efek dijalankan kembali sehingga terjadi perulangan permintaan.

**Perbaikan:**

Tambahkan dependency array kosong `[]` agar efek dijalankan satu kali setelah komponen pertama kali ditampilkan.

```jsx
useEffect(() => {
  getDaftarKonser().then((data) => setDaftar(data));
}, []);
```

## Debugging 4: Detail Selalu Tidak Ditemukan

**Masalah:**

Route detail menggunakan parameter `:konserId`, sedangkan komponen `DetailKonser.jsx` membaca parameter dengan `const { id } = useParams()`.

**Penyebab:**

Nama parameter pada route tidak sama dengan nama parameter yang dibaca menggunakan `useParams()`. Akibatnya, nilai `id` menjadi `undefined` dan permintaan API menggunakan ID yang salah.

**Perbaikan:**

Samakan nama parameter pada route menjadi `:id`.

```jsx
<Route path="/konser/:id" element={<DetailKonser />} />
```

Dengan demikian, `useParams()` dapat membaca ID konser dengan benar.

## Debugging 5: Semua Isian Dianggap Kosong

**Masalah:**

Semua isian formulir dianggap kosong oleh Laravel dan menghasilkan status HTTP 422, meskipun data sudah terisi dan terlihat benar pada tab Payload.

**Penyebab:**

Header `Content-Type: application/json` dihapus dari fungsi `request()` pada `api.js`. Akibatnya, Laravel tidak mengetahui bahwa isi permintaan dikirim dalam format JSON sehingga data tidak dibaca sebagai input JSON.

**Perbaikan:**

Tambahkan kembali header `Content-Type: application/json` ketika request memiliki body.

```javascript
headers: {
  Accept: 'application/json',
  ...(options.body
    ? { 'Content-Type': 'application/json' }
    : {}),
},
```

Pastikan data juga dikirim menggunakan `JSON.stringify(data)` agar isi request berbentuk teks JSON yang valid.

## Debugging 6: Server Hidup, tetapi React Tidak Bisa Terhubung

**Masalah:**

React tidak dapat mengambil data dari Laravel meskipun server Laravel berjalan dan API dapat dibuka melalui browser maupun Postman.

**Penyebab:**

Konfigurasi `allowed_origins` menggunakan `http://localhost:3000`, sedangkan aplikasi React berjalan pada `http://localhost:5173`.

Origin tersebut berbeda sehingga browser memblokir respons API karena tidak diizinkan oleh kebijakan CORS. Postman tetap dapat mengakses API karena Postman tidak menerapkan pembatasan CORS seperti browser.

**Perbaikan:**

Ubah konfigurasi `allowed_origins` di `config/cors.php` menjadi:

```php
'allowed_origins' => [
    'http://localhost:5173',
    'http://127.0.0.1:5173',
],
```

Kemudian bersihkan konfigurasi Laravel menggunakan:

```bash
php artisan config:clear
```

Restart server Laravel agar perubahan diterapkan.

---

## Kesimpulan

Dari latihan debugging Modul 9, dapat disimpulkan bahwa pengembangan aplikasi React yang terintegrasi dengan Laravel memerlukan pengelolaan state, penggunaan `useEffect` yang tepat, konfigurasi environment variable, routing yang konsisten, pengiriman data JSON dengan header yang benar, serta pengaturan CORS.

Dengan memahami penyebab dan perbaikan dari setiap permasalahan tersebut, proses integrasi React dengan Laravel dapat berjalan lebih baik dan kesalahan aplikasi lebih mudah ditemukan.
