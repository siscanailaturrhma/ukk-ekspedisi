# Priangan Kilat Express – Sistem Ekspedisi (UKK RPL 2026/2027, Soal 2 Varian B)

## 1. Ringkasan
Sistem ini membantu Priang Kilat Express mencatat paket dari loket sampai diterima oleh pelanggan. Admin menginput paket, menugaskan kurir, dan mencatat setoran COD. Manajer mengatur tarif zona dan membaca laporan. Pelanggan bisa mengecek paket lewat halaman cek resi tanpa harus login dulu. Kurir memakai REST API (aplikasi Android-nya belum dibuat). Contoh kerangka: Sistem ini dipakai Admin (input paket, penugasan, setoran COD), Manajer (tarif dan laporan), Kurir (APK) dan publik (cek resi). Masalah utama klien: pencatatan manual yang menyebabkan resi ganda, ongkir tidak konsisten, status tanpa jejak, dan COD tidak tercatat. 
Alur: paket diinput di loket → resi otomatis dan ongkir dihitung → Transit → ditugaskan ke kurir (Dikirim) → Terkirim / Gagal Kirim (maks. 2×, lalu Retur) → setoran COD dicatat Admin.

## 2. Teknologi
| Bagian | Teknologi | Alasan |
|---|---|---|
| Server + web desktop | Laravel 12 (PHP), Blade, Tailwind CSS v4, Vite | Satu framework untuk web, validasi, hak akses per peran, dan REST API |
| Database relasional | MySQL/MariaDB (XAMPP) | Mendukung foreign key dan CHECK constraint yang dipakai di tabel `paket` |
| APK Kurir (native, bukan WebView) | Tidak dibuat; REST API kurir (Laravel Sanctum) sudah tersedia | Pengerjaan difokuskan pada web Admin, Manajer, dan cek resi publik |

## 3. Cara menjalankan server
Dibuat untuk perangkat: Windows (XAMPP)
1. Clone repositori, masuk ke foldernya, lalu `copy .env.example .env`.
2. Jalankan `composer install`, `npm install`, dan `php artisan key:generate`.
3. Nyalakan Apache dan MySQL di XAMPP. Buat database kosong lewat phpMyAdmin (misalnya bernama `ekspedisi`), lalu isi `DB_DATABASE`, `DB_USERNAME`, dan `DB_PASSWORD` di `.env` sesuai database tersebut.
4. Isi `PUSAT_WILAYAH_URL` dan `PUSAT_WILAYAH_API_KEY` di `.env` (jangan ditulis di kode).
5. Jalankan migrasi: `php artisan migrate`
6. Impor data awal CSV: `php artisan impor:data-awal`
7. Seeder akun staf: `php artisan db:seed --class=StafSeeder`
8. Seeder data demo (setelah impor CSV): `php artisan db:seed --class=DemoSeeder`
9. Jalankan `npm run build`, lalu `php artisan serve`, dan buka `http://127.0.0.1:8000`.

## 4. Aplikasi kurir (APK)
Aplikasi Android kurir tidak dibuat dalam pengerjaan ini. REST API kurir sudah tersedia (login, ganti password, daftar dan detail paket, Terkirim, Gagal Kirim, COD, profil) dan memakai token Laravel Sanctum. Daftar endpoint bisa dilihat dengan `php artisan route:list --path=api`.

## 5. Akun uji
| Peran | Username / Kode | Password |
|---|---|---|
| Admin | admin@priangankilat.test | admin12345 |
| Manajer | manajer@priangankilat.test | manajer12345 |
| Kurir (API) | KUR-01 | Kurir#2026 (sementara, wajib diganti saat login pertama) |
| Kurir demo (20 paket Dikirim) | KUR-02 | Kurir#2026 (sementara, wajib diganti saat login pertama) |

## 6. Letak berkas
- Migrasi: `database/migrations/`
- Seeder akun staf: `database/seeders/StafSeeder.php` → jalankan `php artisan db:seed --class=StafSeeder`
- Impor data awal CSV: perintah `impor:data-awal` (kode di `app/Console/Commands/`, file CSV di `database/data/`) → jalankan `php artisan impor:data-awal`
- Seeder data demo: `database/seeders/DemoSeeder.php` → jalankan `php artisan db:seed --class=DemoSeeder`. Seeder idempoten (dijalankan ulang tidak menggandakan data) dan hanya menyiapkan **satu kurir dengan tepat 20 paket berstatus Dikirim**; kurir yang disiapkan: KUR-02.
- Impor pelanggan lewat halaman web (menu Impor Data Awal, Admin): `app/Http/Controllers/ImporController.php`
- ERD: `docs/erd.png` · UML (state diagram paket): `docs/uml.png`

### ERD
![ERD Priangan Kilat Express](docs/erd.png)

### UML – State diagram paket
![State diagram status paket](docs/uml.png)

## 7. Keputusan saya ("Anda tentukan sendiri")
**Penyimpanan harga.** Saat paket diinput, `tarif_per_kg` zona saat itu, `ongkir`, `biaya_cod` disalin ke tabel `paket` (snapshot). Struk dan laporan pendapatan membaca kolom tersebut, bukan tabel tarif, sehingga perubahan tarif tidak mengubah paket lama.

**Nomor resi.** Format `PKE-YYMMDD-0001`. Urutan diambil dari tabel `resi_counter` (satu baris per tanggal) di dalam transaksi database, ditambah `UNIQUE` pada `no_resi`, sehingga tidak ganda dan reset tiap hari.

**Validasi telepon.** Spasi, titik, tanda hubung, dan kurung dibuang; hanya angka (boleh diawali `+`) yang diterima, dan huruf ditolak. Awalan `+62` / `62` diubah menjadi `0`, awalan `0` dipakai apa adanya, dan awalan `8` ditambah `0` di depannya. Nomor dengan awalan lain ditolak. Panjang minimal 10 digit (dihitung dari angka yang diinput dan dihitung lagi setelah dirapikan) dan maksimal 13 digit. Disimpan dalam format lokal `08xxxxxxxxxx`.

**Penyamaran telepon (cek resi).** Dilakukan di server: 7 karakter pertama ditampilkan, sisanya diganti `*` (contoh `0812789****`). Nomor lengkap tidak pernah dikirim ke browser.

**Pembulatan berat.** `berat_ditagih = max(1, ceil(round(berat, 2)))`. Berat dibulatkan ke dua desimal dulu supaya error pecahan desimal tidak menaikkan berat. Express: ongkir × 1,5 (dibulatkan ke rupiah terdekat).

**Biaya COD.** `max(2000, 2% × nilai_cod)`, dibulatkan ke rupiah. Biaya dibayar pengirim di loket, tidak dipotong dari setoran kurir.

**Setoran COD.** Tabel `setoran_cod` dengan `UNIQUE(paket_id)` sehingga satu paket tidak bisa disetor dua kali; hanya paket COD berstatus Terkirim. Paket historis Terkirim dianggap sudah disetor (dibuatkan baris setoran saat impor).

**Zona manual.** Jika Pusat Wilayah mati, API key ditolak, timeout, atau `"zona": null`, Admin mengisi zona manual dan paket ditandai `zona_manual = true`.

**Kurir.** Password disimpan sebagai hash; flag `wajib_ganti_password` bernilai true untuk akun baru dan setelah reset Admin. Hak akses diperiksa di server (middleware peran) pada web maupun REST API; kurir hanya bisa membuka paket dengan `kurir_id` miliknya.

**Penanganan data awal CSV.**
- `pelanggan.csv`: telepon dinormalisasi ke `08...`; nama dijadikan Title Case.
- `paket_historis.csv`: resi ganda digabung menjadi satu baris, dengan memakai baris yang pertama muncul di file dan melewati baris berikutnya yang resinya sama; berat kosong → `perlu_verifikasi = true`; telepon dan nama penerima dirapikan seperti di atas; `tanggal_masuk` = kolom `tanggal_terima`.
- Baris yang gagal divalidasi: dilewati, lalu ditampilkan sebagai peringatan di terminal (nama berkas, nomor baris, dan alasannya) dan dihitung di ringkasan "dilewati". Seluruh impor berjalan dalam satu transaksi database, sehingga kesalahan tak terduga membatalkan semuanya.

**Impor pelanggan lewat halaman web.** Menu Impor Data Awal (Admin) menerima CSV berkolom `nama, telepon, alamat`. Telepon dan nama dirapikan dengan aturan yang sama seperti form pelanggan. Nomor telepon yang sudah terdaftar dilewati, baris yang salah tidak ikut diimpor dan ditampilkan beserta alasannya, sedangkan baris yang valid tetap disimpan dalam satu transaksi.

## 8. Lembar self-check
Isi kolom klaim **sesuai kenyataan** (klaim berlebihan menurunkan nilai).

| No | Butir penerimaan | Klaim | Langkah uji singkat |
|---|---|---|---|
| 1 | Input paket, resi otomatis/unik/reset harian, telepon divalidasi | **[Ya]** | Admin input 2 paket → resi berurutan; input telepon `08abc` → ditolak |
| 2 | Ongkir otomatis, bulat ke atas min 1 kg, Express +50%, paket lama tetap saat tarif berubah (inti) | **[Ya]** | Input 1,2 kg Zona 2 Reguler → Rp24.000; Express → Rp36.000; Manajer ubah tarif → struk paket lama tetap |
| 3 | Status berjenjang, loncat ditolak, Terkirim & Retur final (inti) | **[Ya]** | Coba Diterima → Dikirim → ditolak; ubah status paket Terkirim → ditolak |
| 4 | Riwayat status (waktu, pelaku, catatan) | **[Ya]** | Buka riwayat paket setelah beberapa perubahan |
| 5 | Gagal kirim maks 2×, lalu hanya Retur oleh Admin | **[Ya]** | Gagalkan paket 2×, coba kirim ulang → ditolak, ubah ke Retur oleh Admin |
| 6 | Penugasan → Dikirim, batas 20, kurir nonaktif ditolak | **[Ya]** | Tugaskan paket ke-21 pada kurir demo → ditolak; tugaskan ke kurir nonaktif → ditolak |
| 7 | Cek resi publik, telepon disamarkan di server | **[Ya]** | Buka tanpa login; cek respons jaringan hanya berisi nomor tersamar |
| 8 | Biaya COD, setoran COD, rekap COD per kurir | **[Ya]** | COD Rp50.000 → biaya Rp2.000; catat setoran 2× → ditolak; cek rekap di laporan Manajer |
| 9 | Laporan, pendapatan per zona, hak akses | **[Ya]** | Admin buka `/laporan` lewat URL → ditolak; Admin ubah tarif → ditolak |
| 10 | Impor CSV: resi ganda, berat kosong, telepon rapi | **[Ya]** | Cek paket "perlu verifikasi", tidak ada resi ganda, format telepon seragam |
| 11 | Integrasi Pusat Wilayah + fallback | **[Ya]** | Ganti API key salah → input paket tetap bisa dengan zona manual |
| 12 | Akun kurir lengkap (APK) | **Sebagian** (API saja, tanpa APK) | Admin buat akun → login lewat `POST /api/login` → wajib ganti password → reset Admin → wajib ganti lagi |
| 13 | Kurir (APK) lihat & ubah paket Dikirim miliknya | **Sebagian** (API saja, tanpa APK) | `POST /api/paket/{id}/terkirim` dan `/gagal` (catatan wajib); buka paket kurir lain → ditolak |
| 14 | Kurir (APK) lihat COD Terkirim & total belum disetor | **Sebagian** (API saja, tanpa APK) | `GET /api/cod`, bandingkan totalnya dengan rekap Manajer |

**Fitur opsional dikerjakan:** O1 Tidak · O2 Tidak · O3 Tidak · O4 Tidak · O5 Tidak

## 9. Belum selesai / keterbatasan
- Aplikasi Android kurir (APK) tidak dibuat; yang tersedia hanya REST API-nya, sehingga butir 12 sampai 14 hanya teruji lewat API.
- Fitur opsional O1 sampai O5 tidak dikerjakan.
- Pada pengujian ulang, masih diperlukan verifikasi lanjutan untuk memastikan transaksi paket lama tetap menggunakan tarif saat transaksi dibuat, serta memastikan sistem menolak perpindahan status paket yang melompati tahapan wajib.

## 10. Referensi dan Bantuan
Saya memakai Claude (AI) untuk membantu membuat tampilan Blade/Tailwind (tarif, setoran COD, laporan, dan form kurir), halaman penugasan kurir, halaman impor CSV pelanggan, serta draf README, ERD, dan diagram status. Saya menyesuaikan tampilan dan fitur dengan kebutuhan sistem ekspedisi. Saya juga memahami alur input paket, penugasan kurir, perubahan status pengiriman, dan pencatatan COD.
Alat atau bantuan lain yang saya pakai: Visual Studio Code, XAMPP, phpMyAdmin, dan Git. Dokumentasi resmi Laravel dan Tailwind digunakan sebagai referensi untuk database, validasi, dan pembuatan tampilan.
