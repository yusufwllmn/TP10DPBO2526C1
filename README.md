# MVVM

## Janji

Saya Yusuf Willman Hammam dengan NIM 2511185 mengerjakan Tugas Praktikum 10 dalam mata kuliah Desain Pemrograman Berorientasi Objek (DPBO) untuk keberkahan-Nya maka saya tidak melakukan kecurangan seperti yang telah dispesifikasikan. Aamiin.

## Tema

Website ini berbasis PHP Native untuk mengelola daftar tontonan anime (watchlist), yaitu data studio pembuat, genre, daftar anime, dan catatan tontonan pribadi berupa status, episode terakhir, serta rating. Aplikasi ini dibuat dengan arsitektur MVVM (Model, View, ViewModel) dengan View berupa template HTML murni.

## Desain

### Database: `anime_watchlist`

| Tabel | Kolom | Keterangan |
|---|---|---|
| `studio` | `id` (PK), `nama`, `negara` | Data studio pembuat anime |
| `genre` | `id` (PK), `nama` | Data genre anime |
| `anime` | `id` (PK), `judul`, `tahun_rilis`, `jumlah_episode`, `studio_id` (FK), `genre_id` (FK) | Data anime, terhubung ke studio dan genre |
| `watchlist` | `id` (PK), `anime_id` (FK), `status`, `episode_terakhir`, `rating`, `catatan` | Catatan tontonan untuk tiap anime |

### Relasi

| Relasi | Keterangan |
|---|---|
| `studio` 1 : N `anime` | Satu studio dapat membuat banyak anime (`anime.studio_id`) |
| `genre` 1 : N `anime` | Satu genre dapat dimiliki banyak anime (`anime.genre_id`) |
| `anime` 1 : N `watchlist` | Satu anime dapat memiliki banyak catatan tontonan (`watchlist.anime_id`, `ON DELETE CASCADE`) |

File SQL: `database/anime.sql`

### Class

| Class | Fungsi |
|---|---|
| `BaseModel` | Model dasar berisi operasi umum (`getAll`, `find`, `delete`) yang diwariskan ke semua model |
| `StudioModel` | Model tabel `studio`, berisi query tambah dan ubah studio |
| `GenreModel` | Model tabel `genre`, berisi query tambah dan ubah genre |
| `AnimeModel` | Model tabel `anime`, `getAll` memakai JOIN ke `studio` dan `genre` |
| `WatchlistModel` | Model tabel `watchlist`, `getAll` memakai JOIN ke `anime` |
| `BaseViewModel` | ViewModel dasar berisi helper `view()` untuk data binding, `e()` untuk sanitasi, `options()` untuk dropdown, dan `listPage()` untuk halaman daftar |
| `StudioViewModel` | ViewModel studio, menghubungkan `StudioModel` dengan template studio |
| `GenreViewModel` | ViewModel genre, menghubungkan `GenreModel` dengan template genre |
| `AnimeViewModel` | ViewModel anime, juga menyiapkan dropdown studio dan genre |
| `WatchlistViewModel` | ViewModel watchlist, juga menyiapkan dropdown anime dan status |

Seluruh query memakai PDO dengan Prepared Statement (`prepare()` + `execute()`).

### Prinsip MVVM pada Project Ini

- Model hanya berisi query ke database (CRUD) dan tidak mengenal View.
- View berupa file `.html` murni di folder `Views/`, tanpa tag `<?php ... ?>`, dan hanya berisi struktur tampilan serta placeholder `{{...}}`.
- ViewModel mengambil data dari Model, mengamankannya dengan `htmlspecialchars()`, membaca template dengan `file_get_contents()`, lalu mengikat data ke placeholder dengan `strtr()`.
- Baris tabel dan isi dropdown (`<option>`) dirakit oleh ViewModel dari template baris, lalu dimasukkan ke placeholder seperti `{{rows}}` dan `{{studio_options}}`.

### Struktur Folder

| Folder / File | Fungsi |
|---|---|
| `config/` | Konfigurasi koneksi database PDO (`database.php`) |
| `database/` | File SQL untuk membuat tabel dan data awal (`anime.sql`) |
| `Models/` | Class Model yang menangani query ke database |
| `ViewModels/` | Class ViewModel yang menjadi penghubung Model dan View |
| `Views/` | Template HTML murni berisi placeholder `{{...}}` |
| `index.php` | Pintu masuk aplikasi sekaligus router berdasarkan parameter `entity` dan `action` |

## Alur Program

1. User membuka `index.php`. File ini membaca parameter `entity` (`watchlist` sebagai default, atau `anime`, `studio`, `genre`) dan `action`, lalu membuat ViewModel yang sesuai beserta Model-nya.
2. Untuk halaman daftar, ViewModel mengambil data dari Model, merakit baris tabel dari template `*_row.html`, lalu memasukkannya ke `list.html`. Untuk halaman form, ViewModel mengisi template `*_form.html`, kosong untuk mode tambah dan terisi untuk mode ubah.
3. Hasil render dibungkus oleh `layout.html` (menu dan gaya halaman), lalu ditampilkan oleh `index.php`.
4. Saat user menekan **Simpan**, form mengirim request POST ke `action=save`. ViewModel membersihkan input (teks di-`trim`, angka diubah ke integer) dan memilih tambah atau ubah berdasarkan `id` yang dikirim.
5. Saat user menekan **Hapus**, link `action=delete` dijalankan setelah konfirmasi, lalu ViewModel meminta Model menghapus data.
6. Model menjalankan prepared statement ke database melalui PDO, lalu `index.php` me-redirect ke halaman daftar yang menampilkan data terbaru. Jika data masih dipakai tabel lain (foreign key), muncul pesan gagal.

## Dokumentasi
1. CRUD pada halaman Watchlist
   <img width="1280" height="720" alt="watchlist" src="https://github.com/user-attachments/assets/0aa5e6be-44f4-4d0b-82ba-2e86c944a939" />

2. CRUD pada halaman Anime
   <img width="1280" height="720" alt="anime" src="https://github.com/user-attachments/assets/499f015f-21b4-4af1-8ff1-ef26b6ef5c32" />

3. CRUD pada halaman Studio
   <img width="1280" height="720" alt="studio" src="https://github.com/user-attachments/assets/e879f7d5-0f8e-485a-af09-5ea6c639fb65" />

4. CRUD pada halaman Genre
   <img width="1280" height="720" alt="genre" src="https://github.com/user-attachments/assets/a259e8a3-65dc-4ff3-b36a-aad4052724cc" />
