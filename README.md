# Priangan Kilat Express – Sistem Ekspedisi (UKK RPL 2026/2027, Soal 2 Varian B)

## 1. Ringkasan
Sistem ini membantu Priangan Kilat Express mencatat paket dari loket sampai diterima pelanggan. Admin menginput paket, menugaskan kurir, dan mencatat setoran COD. Manajer mengatur tarif zona dan membaca laporan. Pelanggan mengecek paket lewat halaman cek resi tanpa login. Kurir memakai REST API (aplikasi Android-nya belum dibuat). Masalah utama klien: pencatatan manual yang menyebabkan resi ganda, ongkir tidak konsisten, status tanpa jejak, kurir membawa terlalu banyak paket, dan uang COD tidak tercatat.

Alur: paket diinput di loket → resi otomatis dan ongkir dihitung → Transit → ditugaskan ke kurir (Dikirim, maksimal 20 per kurir) → Terkirim / Gagal Kirim (maksimal 2×, lalu Retur oleh Admin) → setoran COD dicatat Admin. Setiap perubahan status tercatat (waktu, pelaku, catatan).

## 2. Teknologi
| Bagian | Teknologi | Alasan |
|---|---|---|
| Server + web desktop | Laravel 12 (PHP 8.2), Blade, Tailwind CSS v4, Vite | Satu framework untuk web, validasi, hak akses per peran, dan REST API |
| Database relasional | MySQL/MariaDB (XAMPP) | Mendukung foreign key dan CHECK constraint yang dipakai di tabel `paket` |
| APK Kurir (native, bukan WebView) | Tidak dibuat; REST API kurir (Laravel Sanctum) sudah tersedia | Pengerjaan difokuskan pada web Admin, Manajer, dan cek resi publik |

## 3. Cara menjalankan server
Dibuat untuk perangkat: **Windows (XAMPP)**. Dibutuhkan PHP 8.2 dan Composer.

1. Clone repositori, masuk ke foldernya, lalu `copy .env.example .env`.
2. Jalankan `composer install` dan `php artisan key:generate`.
3. Nyalakan Apache dan MySQL di XAMPP. Buat database kosong lewat phpMyAdmin (misalnya bernama `ekspedisi`), lalu isi `DB_DATABASE`, `DB_USERNAME`, dan `DB_PASSWORD` di `.env` sesuai database tersebut.
4. Isi `PUSAT_WILAYAH_URL` dan `PUSAT_WILAYAH_API_KEY` di `.env` (jangan ditulis di kode). Alamat layanan yang berfungsi memakai tanda hubung: `https://ukksmkn1katapang.next-it.co.id/ekspedisi`.
5. Jalankan migrasi: `php artisan migrate`
6. Seeder tarif zona: `php artisan db:seed --class=TarifZonaSeeder`
7. Impor data awal CSV: `php artisan impor:data-awal`
8. Seeder akun staf: `php artisan db:seed --class=StafSeeder`
9. Seeder data demo (setelah impor CSV): `php artisan db:seed --class=DemoSeeder`
10. Jalankan `php artisan serve`, lalu buka `http://127.0.0.1:8000`.

Catatan:
- Hasil build Tailwind sudah ada di `public/build`, sehingga Node.js tidak wajib. Untuk membangun ulang: `npm install` lalu `npm run build`.
- Zona waktu aplikasi diatur ke `Asia/Jakarta` lewat `APP_TIMEZONE`.
- Di Windows/XAMPP, bila pemanggilan layanan HTTPS gagal karena sertifikat (`cURL error 60`), pasang `cacert.pem` dan isi `curl.cainfo` serta `openssl.cafile` di `php.ini`.

**Mengembalikan ke keadaan demo yang bersih** (hanya data CSV, ditambah satu kurir dengan tepat 20 paket Dikirim): jalankan `php artisan migrate:fresh` (menghapus semua data), lalu ulangi langkah 6 sampai 9.

## 4. Aplikasi kurir (APK)
Aplikasi Android kurir tidak dibuat dalam pengerjaan ini, dan folder `/apk` tidak berisi berkas. REST API kurir sudah tersedia (login, ganti password, daftar dan detail paket, Terkirim, Gagal Kirim, COD, profil, logout) dan memakai token Laravel Sanctum. Daftar endpoint bisa dilihat dengan `php artisan route:list --path=api`.

## 5. Akun uji
| Peran | Username / Kode | Password |
|---|---|---|
| Admin | admin@priangankilat.test | admin12345 |
| Manajer | manajer@priangankilat.test | manajer12345 |
| Kurir (API) | KUR-01 | Kurir#2026 (sementara, wajib diganti saat login pertama) |
| Kurir demo (20 paket Dikirim) | KUR-02 | Kurir#2026 (sementara, wajib diganti saat login pertama) |

## 6. Letak berkas
- Migrasi: `database/migrations/`
- Seeder tarif zona dan akun staf: `database/seeders/TarifZonaSeeder.php` dan `database/seeders/StafSeeder.php`
- Impor data awal CSV: perintah `impor:data-awal` (kode di `app/Console/Commands/`, berkas CSV di `database/data/`) → jalankan `php artisan impor:data-awal`
- Seeder data demo: `database/seeders/DemoSeeder.php` → jalankan `php artisan db:seed --class=DemoSeeder`. Seeder idempoten (dijalankan ulang tidak menggandakan data) dan hanya menyiapkan **satu kurir dengan tepat 20 paket berstatus Dikirim**; kurir yang disiapkan: KUR-02.
- Impor pelanggan lewat halaman web (menu Impor Data Awal, Admin): `app/Http/Controllers/ImporController.php`
- Logika bisnis: `app/Services/` (`OngkirService`, `ResiService`, `TeleponService`, `WilayahService`, `StatusPaketService`)
- REST API kurir: `routes/api.php` dan `app/Http/Controllers/Api/KurirApiController.php`
- ERD: `docs/erd.png` (teks Mermaid: `docs/erd.md`) · UML state diagram paket: `docs/uml.png` (teks Mermaid: `docs/uml.md`)

### ERD
![ERD Priangan Kilat Express](docs/erd.png)

### UML – State diagram paket
![State diagram status paket](docs/uml.png)

## 7. Keputusan saya ("Anda tentukan sendiri")
**Penyimpanan harga.** Saat paket diinput, `tarif_per_kg` zona saat itu, `ongkir`, dan `biaya_cod` disalin ke tabel `paket` (snapshot). Struk dan laporan pendapatan membaca kolom tersebut, bukan tabel tarif, sehingga perubahan tarif tidak mengubah paket lama.

**Nomor resi.** Format `PKE-YYMMDD-0001`. Urutan diambil dari tabel `resi_counter` (satu baris per tanggal) di dalam transaksi database, ditambah `UNIQUE` pada `no_resi`, sehingga tidak ganda dan reset tiap hari.

**Validasi telepon.** Spasi, titik, tanda hubung, dan kurung dibuang; hanya angka (boleh diawali `+`) yang diterima, dan huruf ditolak. Awalan `+62` / `62` diubah menjadi `0`, awalan `0` dipakai apa adanya, dan awalan `8` ditambah `0` di depannya. Nomor dengan awalan lain ditolak. Panjang minimal 10 digit (dihitung dari angka yang diinput dan dihitung lagi setelah dirapikan) dan maksimal 13 digit. Disimpan dalam format lokal `08xxxxxxxxxx`.

**Penyamaran telepon (cek resi).** Dilakukan di server: 7 karakter pertama ditampilkan, sisanya diganti `*` (contoh `0812789****`). Nomor lengkap tidak pernah dikirim ke browser. Halaman cek resi hanya menampilkan riwayat status (waktu, status, catatan) dan telepon tersamar; kode kurir pada catatan disembunyikan, dan pencarian dibatasi 30 permintaan per menit.

**Pembulatan berat.** `berat_ditagih = max(1, ceil(round(berat, 2)))`. Berat dibulatkan ke dua desimal dulu supaya error pecahan desimal tidak menaikkan berat. Express: ongkir × 1,5 (dibulatkan ke rupiah terdekat).

**Biaya COD.** `max(2000, 2% × nilai_cod)`, dibulatkan ke rupiah. Biaya dibayar pengirim di loket, tidak dipotong dari setoran kurir.

**Setoran COD.** Tabel `setoran_cod` dengan `UNIQUE(paket_id)` sehingga satu paket tidak bisa disetor dua kali; hanya paket COD berstatus Terkirim. Jumlah setoran adalah seluruh nilai COD. Paket historis Terkirim dianggap sudah disetor (dibuatkan baris setoran saat impor).

**Zona.** Zona ditentukan otomatis dari layanan Pusat Wilayah. Jika layanan mati, API key ditolak, timeout, atau `"zona": null`, Admin mengisi zona manual dan paket ditandai `zona_manual = true`. Batas waktu koneksi 10 detik dan total 15 detik. Hasil zona tidak disimpan di cache supaya skenario layanan mati terbukti.

**Status dan penugasan.** Semua perubahan status melewati satu tempat (`StatusPaketService`) yang memeriksa alur, menyimpan, lalu mencatat riwayat dalam satu transaksi. Kirim ulang dilakukan dengan menugaskan ulang paket (boleh kurir yang sama atau berbeda), dan paket Gagal Kirim tetap menyimpan kurir terakhirnya sampai ditugaskan ulang. Batas 20 paket dijaga dengan mengunci baris kurir saat penugasan. Retur hanya bisa setelah dua kali gagal. Web Admin dan REST API kurir memakai service yang sama, sehingga aturannya tidak ditulis dua kali.

**Kurir.** Kode kurir dibuat otomatis (`KUR-01`, `KUR-02`, ...). Password sementara diisi Admin dan disimpan sebagai hash; flag `wajib_ganti_password` bernilai true untuk akun baru dan setelah reset Admin. Selama belum diganti, API menolak semua fitur selain ganti password. Hak akses diperiksa di server (middleware peran) pada web maupun REST API; kurir hanya bisa membuka paket dengan `kurir_id` miliknya. Kurir tidak dihapus, hanya dinonaktifkan, dan kurir yang masih membawa paket Dikirim tidak bisa dinonaktifkan.

**Keamanan dasar.** Password di-hash, semua form memakai CSRF, session diregenerasi setelah login, dan login dibatasi 5 percobaan per menit.

**Zona waktu.** `Asia/Jakarta`, supaya tanggal resi dan tanggal masuk mengikuti hari di Jakarta.

**Penanganan data awal CSV.**
- `pelanggan.csv`: telepon dinormalisasi ke `08...`; nama dijadikan Title Case.
- `paket_historis.csv`: resi ganda digabung menjadi satu baris, dengan memakai baris yang pertama muncul di file dan melewati baris berikutnya yang resinya sama; berat kosong → `perlu_verifikasi = true`; telepon dan nama penerima dirapikan seperti di atas; `tanggal_masuk` = kolom `tanggal_terima`.
- Baris yang gagal divalidasi: dilewati, lalu ditampilkan sebagai peringatan di terminal (nama berkas, nomor baris, dan alasannya) dan dihitung di ringkasan "dilewati". Seluruh impor berjalan dalam satu transaksi database, sehingga kesalahan tak terduga membatalkan semuanya.

**Impor pelanggan lewat halaman web.** Menu Impor Data Awal (Admin) menerima CSV berkolom `nama, telepon, alamat`. Telepon dan nama dirapikan dengan aturan yang sama seperti form pelanggan. Nomor telepon yang sudah terdaftar dilewati, baris yang salah tidak ikut diimpor dan ditampilkan beserta alasannya, sedangkan baris yang valid tetap disimpan dalam satu transaksi.

## 8. Lembar self-check
| No | Butir penerimaan | Klaim | Langkah uji singkat |
|---|---|---|---|
| 1 | Input paket, resi otomatis/unik/reset harian, telepon divalidasi | Ya | Admin input 2 paket → resi berurutan; input telepon `08abc` → ditolak |
| 2 | Ongkir otomatis, bulat ke atas min 1 kg, Express +50%, paket lama tetap saat tarif berubah (inti) | Ya | Input 1,2 kg Zona 2 Reguler → Rp24.000; Express → Rp36.000; Manajer ubah tarif → struk paket lama tetap |
| 3 | Status berjenjang, loncat ditolak, Terkirim & Retur final (inti) | Ya | Coba Diterima → Dikirim → ditolak; ubah status paket Terkirim → ditolak |
| 4 | Riwayat status (waktu, pelaku, catatan) | Ya | Buka riwayat paket setelah beberapa perubahan |
| 5 | Gagal kirim maks 2×, lalu hanya Retur oleh Admin | Ya | Gagalkan paket 2×, coba kirim ulang → ditolak, ubah ke Retur oleh Admin |
| 6 | Penugasan → Dikirim, batas 20, kurir nonaktif ditolak | Ya | Tugaskan paket ke KUR-02 (sudah 20) → ditolak; tugaskan ke kurir nonaktif → ditolak |
| 7 | Cek resi publik, telepon disamarkan di server | Ya | Buka `/cek-resi` tanpa login; View source hanya memuat nomor tersamar |
| 8 | Biaya COD, setoran COD, rekap COD per kurir | Ya | COD Rp50.000 → biaya Rp2.000; catat setoran 2× → ditolak; cek rekap di laporan Manajer |
| 9 | Laporan, pendapatan per zona, hak akses | Ya | Admin buka `/laporan` lewat URL → 403; Manajer mengubah tarif |
| 10 | Impor CSV: resi ganda, berat kosong, telepon rapi | Ya | Cek paket "perlu verifikasi", tidak ada resi ganda, format telepon seragam |
| 11 | Integrasi Pusat Wilayah + fallback | Ya | Ganti API key salah → input paket tetap bisa dengan zona manual |
| 12 | Akun kurir lengkap (APK) | Tidak | APK tidak dibuat; API tersedia (`POST /api/login`, ganti password wajib, reset Admin) |
| 13 | Kurir (APK) lihat & ubah paket Dikirim miliknya | Tidak | APK tidak dibuat; API tersedia (`/api/paket`, `/terkirim`, `/gagal`) |
| 14 | Kurir (APK) lihat COD Terkirim & total belum disetor | Tidak | APK tidak dibuat; API tersedia (`GET /api/cod`) |

**Fitur opsional dikerjakan:** O1 Tidak · O2 Tidak · O3 Tidak · O4 Tidak · O5 Tidak

## 9. Belum selesai / keterbatasan
- Aplikasi Android kurir (APK) tidak dibuat; yang tersedia hanya REST API-nya, sehingga butir 12 sampai 14 tidak diklaim.
- Fitur opsional O1 sampai O5 tidak dikerjakan.
- Pemanggilan layanan Pusat Wilayah bergantung pada jaringan. Bila layanan tidak terjangkau, sistem memakai zona manual, dan di Windows/XAMPP perlu pengaturan sertifikat bila terjadi `cURL error 60`.

## 10. Referensi dan Bantuan
Saya memakai Claude (AI buatan Anthropic), dalam beberapa percakapan, sebagai asisten untuk hampir seluruh bagian sistem: rancangan database dan ERD, migrasi, seeder, logika bisnis di `app/Services` (ongkir, nomor resi, validasi telepon, perubahan status dan penugasan, layanan Pusat Wilayah), login dan hak akses per peran, input paket dan perubahan status, data pelanggan dan kurir, cek resi publik, setoran COD, laporan, tarif, impor CSV, REST API kurir, tampilan Blade dan Tailwind, serta draf README, ERD, dan diagram status. Saya menjalankan dan menguji hasilnya sendiri lewat browser, phpMyAdmin, tinker, dan skrip PowerShell, lalu menyesuaikannya dengan kebutuhan sistem ekspedisi dan mempelajari alur input paket, penugasan kurir, perubahan status, dan pencatatan COD.

Alat dan sumber lain: Visual Studio Code, XAMPP, phpMyAdmin, dan Git. Dokumentasi resmi Laravel dan Tailwind CSS digunakan sebagai referensi untuk database, validasi, hak akses, dan tampilan, serta dokumen layanan Pusat Wilayah dari panitia untuk integrasi zona.